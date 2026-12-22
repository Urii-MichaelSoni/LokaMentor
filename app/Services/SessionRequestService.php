<?php

namespace App\Services;

use App\Enums\ProfileStatus;
use App\Enums\SessionRequestStatus;
use App\Enums\SlotStatus;
use App\Exceptions\SessionRequestException;
use App\Models\AvailabilitySlot;
use App\Models\SessionRequest;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Seluruh perubahan status pengajuan sesi dan status jadwal terjadi di sini,
 * di dalam transaksi dengan penguncian baris, supaya satu jadwal tidak pernah
 * diambil dua murid sekaligus.
 *
 * Alur: murid mengajukan -> mentor wajib merespons (terima/tawar/tolak)
 *       -> murid menyetujui atau menarik. Tahap pembayaran menyusul.
 */
class SessionRequestService
{
    public function submit(User $murid, AvailabilitySlot $slot, ?Subject $subject = null, ?string $note = null): SessionRequest
    {
        if (! $murid->isMurid()) {
            throw new SessionRequestException('Hanya murid yang dapat mengajukan sesi.');
        }

        return DB::transaction(function () use ($murid, $slot, $subject, $note) {
            $slot = AvailabilitySlot::query()
                ->with('mentorProfile')
                ->whereKey($slot->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            if ($slot->status !== SlotStatus::Terbuka) {
                throw new SessionRequestException('Jadwal ini sudah tidak tersedia.');
            }

            if ($slot->starts_at->isPast()) {
                throw new SessionRequestException('Jadwal ini sudah lewat.');
            }

            if ($slot->mentorProfile->status !== ProfileStatus::Terbit) {
                throw new SessionRequestException('Mentor ini sedang tidak menerima pengajuan.');
            }

            $slot->forceFill(['status' => SlotStatus::Ditahan])->save();

            return SessionRequest::create([
                'availability_slot_id' => $slot->id,
                'mentor_profile_id' => $slot->mentor_profile_id,
                'murid_id' => $murid->id,
                'subject_id' => $subject?->id,
                'status' => SessionRequestStatus::Diajukan,
                'murid_note' => $note,
                'expires_at' => now()->addHours((int) config('lokamentor.mentor_response_hours')),
            ]);
        });
    }

    public function accept(SessionRequest $request, User $mentor, ?string $note = null): SessionRequest
    {
        return $this->transition($request, SessionRequestStatus::Diterima, function (SessionRequest $r) use ($mentor, $note) {
            $this->assertMentorOwns($r, $mentor);

            $r->mentor_note = $note;
            $r->responded_at = now();
            $r->expires_at = now()->addHours((int) config('lokamentor.murid_confirmation_hours'));
        });
    }

    public function reject(SessionRequest $request, User $mentor, ?string $note = null): SessionRequest
    {
        return $this->transition($request, SessionRequestStatus::Ditolak, function (SessionRequest $r) use ($mentor, $note) {
            $this->assertMentorOwns($r, $mentor);

            $r->mentor_note = $note;
            $r->responded_at = now();
            $this->close($r);
        });
    }

    /**
     * Mentor menawarkan jadwal lain. Jadwal lama dilepas, jadwal baru ditahan.
     */
    public function counter(SessionRequest $request, User $mentor, AvailabilitySlot $newSlot, ?string $note = null): SessionRequest
    {
        return $this->transition($request, SessionRequestStatus::Ditawar, function (SessionRequest $r) use ($mentor, $newSlot, $note) {
            $this->assertMentorOwns($r, $mentor);

            if ((int) $newSlot->getKey() === (int) $r->availability_slot_id) {
                throw new SessionRequestException('Pilih jadwal yang berbeda dari jadwal yang diajukan.');
            }

            $new = AvailabilitySlot::query()->whereKey($newSlot->getKey())->lockForUpdate()->firstOrFail();

            if ((int) $new->mentor_profile_id !== (int) $r->mentor_profile_id) {
                throw new SessionRequestException('Jadwal pengganti harus milik mentor yang sama.');
            }
            if ($new->status !== SlotStatus::Terbuka || $new->starts_at->isPast()) {
                throw new SessionRequestException('Jadwal pengganti sudah tidak tersedia.');
            }

            $this->releaseSlot($r->availability_slot_id);
            $new->forceFill(['status' => SlotStatus::Ditahan])->save();

            $r->original_slot_id = $r->availability_slot_id;
            $r->availability_slot_id = $new->id;
            $r->mentor_note = $note;
            $r->responded_at = now();
            $r->expires_at = now()->addHours((int) config('lokamentor.murid_confirmation_hours'));
        });
    }

    public function confirm(SessionRequest $request, User $murid): SessionRequest
    {
        return $this->transition($request, SessionRequestStatus::Disetujui, function (SessionRequest $r) use ($murid) {
            $this->assertMuridOwns($r, $murid);

            AvailabilitySlot::query()
                ->whereKey($r->availability_slot_id)
                ->update(['status' => SlotStatus::Terpesan->value]);

            $r->confirmed_at = now();
            $r->expires_at = null;
        });
    }

    /**
     * Murid menarik jadwal (mengajukan ulang atau berganti mentor).
     */
    public function withdraw(SessionRequest $request, User $murid): SessionRequest
    {
        return $this->transition($request, SessionRequestStatus::Ditarik, function (SessionRequest $r) use ($murid) {
            $this->assertMuridOwns($r, $murid);
            $this->close($r);
        });
    }

    /**
     * Menutup pengajuan yang lewat batas waktu. Dipanggil oleh jadwal otomatis.
     *
     * @return int jumlah pengajuan yang ditutup
     */
    public function expireDue(): int
    {
        $ids = SessionRequest::query()
            ->whereIn('status', array_map(fn (SessionRequestStatus $s) => $s->value, SessionRequestStatus::pending()))
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->pluck('id');

        $count = 0;

        foreach ($ids as $id) {
            try {
                $this->transition(
                    SessionRequest::query()->findOrFail($id),
                    SessionRequestStatus::Kedaluwarsa,
                    fn (SessionRequest $r) => $this->close($r),
                );
                $count++;
            } catch (SessionRequestException) {
                // Sudah berubah status di antara pengecekan dan penguncian; lewati.
            }
        }

        return $count;
    }

    /**
     * Mengunci baris pengajuan, memastikan perpindahan status sah, menjalankan
     * perubahan, lalu menyimpan status baru, semuanya dalam satu transaksi.
     */
    private function transition(SessionRequest $request, SessionRequestStatus $to, callable $apply): SessionRequest
    {
        return DB::transaction(function () use ($request, $to, $apply) {
            $locked = SessionRequest::query()->whereKey($request->getKey())->lockForUpdate()->firstOrFail();

            if (! $locked->status->canTransitionTo($to)) {
                throw new SessionRequestException(
                    "Pengajuan ini sudah berstatus \"{$locked->status->label()}\" dan tidak dapat diubah lagi."
                );
            }

            $menutup = in_array($to, [SessionRequestStatus::Ditarik, SessionRequestStatus::Kedaluwarsa], true);

            if (! $menutup && $locked->expires_at !== null && $locked->expires_at->isPast()) {
                throw new SessionRequestException('Batas waktu pengajuan ini sudah lewat.');
            }

            $apply($locked);

            $locked->status = $to;
            $locked->save();

            return $locked;
        });
    }

    private function close(SessionRequest $request): void
    {
        $this->releaseSlot($request->availability_slot_id);

        $request->expires_at = null;
        $request->closed_at = now();
    }

    private function releaseSlot(int $slotId): void
    {
        $slot = AvailabilitySlot::query()->whereKey($slotId)->lockForUpdate()->first();

        if ($slot === null) {
            return;
        }

        $slot->forceFill([
            'status' => $slot->starts_at->isFuture() ? SlotStatus::Terbuka : SlotStatus::Dibatalkan,
        ])->save();
    }

    private function assertMentorOwns(SessionRequest $request, User $mentor): void
    {
        if (! $mentor->isMentor() || (int) $request->mentorProfile->user_id !== (int) $mentor->id) {
            throw new SessionRequestException('Pengajuan ini bukan milik Anda.');
        }
    }

    private function assertMuridOwns(SessionRequest $request, User $murid): void
    {
        if ((int) $request->murid_id !== (int) $murid->id) {
            throw new SessionRequestException('Pengajuan ini bukan milik Anda.');
        }
    }
}
