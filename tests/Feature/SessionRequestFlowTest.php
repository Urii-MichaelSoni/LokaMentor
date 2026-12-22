<?php

use App\Enums\SessionRequestStatus;
use App\Enums\SlotStatus;
use App\Exceptions\SessionRequestException;
use App\Models\AvailabilitySlot;
use App\Models\MentorProfile;
use App\Models\SessionRequest;
use App\Models\User;
use App\Services\SessionRequestService;

beforeEach(function () {
    $this->service = app(SessionRequestService::class);
    $this->profile = MentorProfile::factory()->create();
    $this->mentor = $this->profile->user;
    $this->murid = User::factory()->murid()->create();
    $this->slot = AvailabilitySlot::factory()->for($this->profile, 'mentorProfile')->create();
});

test('submitting a request holds the slot', function () {
    $request = $this->service->submit($this->murid, $this->slot);

    expect($request->status)->toBe(SessionRequestStatus::Diajukan);
    expect($request->expires_at)->not->toBeNull();
    expect($this->slot->fresh()->status)->toBe(SlotStatus::Ditahan);
});

test('a slot cannot be requested twice', function () {
    $this->service->submit($this->murid, $this->slot);

    $lain = User::factory()->murid()->create();

    expect(fn () => $this->service->submit($lain, $this->slot))
        ->toThrow(SessionRequestException::class, 'tidak tersedia');
});

test('only murid can submit requests', function () {
    expect(fn () => $this->service->submit($this->mentor, $this->slot))
        ->toThrow(SessionRequestException::class);
});

test('unpublished mentors cannot receive requests', function () {
    $draf = MentorProfile::factory()->draf()->create();
    $slot = AvailabilitySlot::factory()->for($draf, 'mentorProfile')->create();

    expect(fn () => $this->service->submit($this->murid, $slot))
        ->toThrow(SessionRequestException::class);
});

test('mentor accepts and murid confirms, booking the slot', function () {
    $request = $this->service->submit($this->murid, $this->slot);

    $request = $this->service->accept($request, $this->mentor, 'Siap, sampai ketemu.');
    expect($request->status)->toBe(SessionRequestStatus::Diterima);

    $request = $this->service->confirm($request, $this->murid);
    expect($request->status)->toBe(SessionRequestStatus::Disetujui);
    expect($request->expires_at)->toBeNull();
    expect($this->slot->fresh()->status)->toBe(SlotStatus::Terpesan);
});

test('rejecting releases the slot', function () {
    $request = $this->service->submit($this->murid, $this->slot);

    $this->service->reject($request, $this->mentor, 'Jadwal bentrok.');

    expect($request->fresh()->status)->toBe(SessionRequestStatus::Ditolak);
    expect($this->slot->fresh()->status)->toBe(SlotStatus::Terbuka);
});

test('counter offer swaps the held slot', function () {
    $request = $this->service->submit($this->murid, $this->slot);
    $lain = AvailabilitySlot::factory()->for($this->profile, 'mentorProfile')->create([
        'starts_at' => now()->addDays(3)->startOfHour(),
        'ends_at' => now()->addDays(3)->startOfHour()->addHour(),
    ]);

    $request = $this->service->counter($request, $this->mentor, $lain, 'Bagaimana kalau hari ini?');

    expect($request->status)->toBe(SessionRequestStatus::Ditawar);
    expect($request->availability_slot_id)->toBe($lain->id);
    expect($request->original_slot_id)->toBe($this->slot->id);
    expect($this->slot->fresh()->status)->toBe(SlotStatus::Terbuka);
    expect($lain->fresh()->status)->toBe(SlotStatus::Ditahan);

    $this->service->confirm($request, $this->murid);
    expect($lain->fresh()->status)->toBe(SlotStatus::Terpesan);
});

test('counter offer must come from the same mentor', function () {
    $request = $this->service->submit($this->murid, $this->slot);
    $slotLain = AvailabilitySlot::factory()->create();

    expect(fn () => $this->service->counter($request, $this->mentor, $slotLain))
        ->toThrow(SessionRequestException::class, 'mentor yang sama');
});

test('murid can withdraw before and after approval, releasing the slot', function () {
    $request = $this->service->submit($this->murid, $this->slot);
    $this->service->withdraw($request, $this->murid);
    expect($this->slot->fresh()->status)->toBe(SlotStatus::Terbuka);

    $baru = $this->service->submit($this->murid, $this->slot->fresh());
    $baru = $this->service->accept($baru, $this->mentor);
    $baru = $this->service->confirm($baru, $this->murid);
    $this->service->withdraw($baru, $this->murid);

    expect($baru->fresh()->status)->toBe(SessionRequestStatus::Ditarik);
    expect($this->slot->fresh()->status)->toBe(SlotStatus::Terbuka);
});

test('a mentor cannot act on another mentors request', function () {
    $request = $this->service->submit($this->murid, $this->slot);
    $mentorLain = MentorProfile::factory()->create()->user;

    expect(fn () => $this->service->accept($request, $mentorLain))
        ->toThrow(SessionRequestException::class, 'bukan milik Anda');
});

test('a murid cannot act on another murids request', function () {
    $request = $this->service->submit($this->murid, $this->slot);
    $this->service->accept($request, $this->mentor);
    $lain = User::factory()->murid()->create();

    expect(fn () => $this->service->confirm($request, $lain))
        ->toThrow(SessionRequestException::class, 'bukan milik Anda');
});

test('closed requests cannot be changed again', function () {
    $request = $this->service->submit($this->murid, $this->slot);
    $this->service->reject($request, $this->mentor);

    expect(fn () => $this->service->accept($request, $this->mentor))
        ->toThrow(SessionRequestException::class, 'tidak dapat diubah');
});

test('requests past their deadline cannot be answered and are expired by the command', function () {
    $request = $this->service->submit($this->murid, $this->slot);
    $request->forceFill(['expires_at' => now()->subMinute()])->save();

    expect(fn () => $this->service->accept($request, $this->mentor))
        ->toThrow(SessionRequestException::class, 'Batas waktu');

    $this->artisan('sessions:expire-requests')->assertSuccessful();

    expect(SessionRequest::find($request->id)->status)->toBe(SessionRequestStatus::Kedaluwarsa);
    expect($this->slot->fresh()->status)->toBe(SlotStatus::Terbuka);
});
