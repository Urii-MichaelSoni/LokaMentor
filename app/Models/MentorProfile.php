<?php

namespace App\Models;

use App\Enums\ProfileStatus;
use Database\Factories\MentorProfileFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Profil publik mentor.
 *
 * Kolom yang boleh diisi mentor hanya yang ada di #[Fillable]. Status, slug,
 * dan data moderasi diatur oleh sistem/admin, bukan lewat form mentor.
 *
 * @property int $id
 * @property int $user_id
 * @property string $slug
 * @property string|null $headline
 * @property string|null $bio
 * @property string|null $photo_path
 * @property int|null $profile_layout_id
 * @property string $accent_color
 * @property array<int, string>|null $visible_sections
 * @property int|null $province_id
 * @property int|null $regency_id
 * @property int|null $district_id
 * @property bool $teaches_online
 * @property bool $teaches_offline
 * @property int|null $session_rate
 * @property int $session_duration_minutes
 * @property ProfileStatus $status
 * @property Carbon|null $published_at
 * @property int|null $reviewed_by
 * @property Carbon|null $reviewed_at
 */
#[Fillable([
    'headline', 'bio', 'photo_path',
    'profile_layout_id', 'accent_color', 'visible_sections',
    'province_id', 'regency_id', 'district_id',
    'teaches_online', 'teaches_offline',
    'session_rate', 'session_duration_minutes',
])]
class MentorProfile extends Model
{
    /** @use HasFactory<MentorProfileFactory> */
    use HasFactory;

    /**
     * Bagian profil yang bisa ditampilkan atau disembunyikan mentor.
     * Urutan array ini dipakai sebagai urutan bawaan.
     *
     * @var array<string, string>
     */
    public const SECTIONS = [
        'tentang' => 'Tentang saya',
        'mata_pelajaran' => 'Mata pelajaran',
        'pendidikan' => 'Pendidikan',
        'pengalaman' => 'Pengalaman',
        'sertifikasi' => 'Sertifikasi',
        'prestasi' => 'Prestasi',
        'jadwal' => 'Jadwal tersedia',
    ];

    /**
     * Warna aksen yang boleh dipilih mentor.
     *
     * @var array<int, string>
     */
    public const ACCENT_COLORS = ['teal', 'sky', 'violet', 'amber', 'rose'];

    protected $attributes = [
        'status' => 'draf',
        'accent_color' => 'teal',
    ];

    protected function casts(): array
    {
        return [
            'status' => ProfileStatus::class,
            'visible_sections' => 'array',
            'teaches_online' => 'boolean',
            'teaches_offline' => 'boolean',
            'published_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public static function uniqueSlugFor(string $name): string
    {
        $base = Str::slug($name) ?: 'mentor';
        $slug = $base;
        $suffix = 2;

        while (static::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }

    public function scopeTerbit(Builder $query): void
    {
        $query->where('status', ProfileStatus::Terbit->value);
    }

    /**
     * Bagian profil yang tampil, sesuai pilihan mentor dan urutannya.
     * Jika mentor belum memilih, semua bagian tampil.
     *
     * @return array<int, string>
     */
    public function visibleSections(): array
    {
        $allowed = array_keys(self::SECTIONS);

        if (! is_array($this->visible_sections)) {
            return $allowed;
        }

        return array_values(array_intersect($this->visible_sections, $allowed));
    }

    /**
     * Hal yang masih kurang sebelum profil boleh diajukan untuk dipublikasikan.
     *
     * @return array<int, string>
     */
    public function missingForPublish(): array
    {
        $missing = [];

        if (blank($this->headline)) {
            $missing[] = 'Judul singkat profil';
        }
        if (blank($this->bio)) {
            $missing[] = 'Tentang saya';
        }
        if (blank($this->photo_path)) {
            $missing[] = 'Foto profil';
        }
        if (! $this->regency_id) {
            $missing[] = 'Kabupaten/kota';
        }
        if (! $this->teaches_online && ! $this->teaches_offline) {
            $missing[] = 'Metode mengajar (daring atau luring)';
        }
        if (! $this->session_rate) {
            $missing[] = 'Tarif per sesi';
        }
        if (! $this->exists || $this->subjects()->doesntExist()) {
            $missing[] = 'Minimal satu mata pelajaran';
        }

        return $missing;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function layout(): BelongsTo
    {
        return $this->belongsTo(ProfileLayout::class, 'profile_layout_id');
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function regency(): BelongsTo
    {
        return $this->belongsTo(Regency::class);
    }

    public function district(): BelongsTo
    {
        return $this->belongsTo(District::class);
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'mentor_profile_subject');
    }

    public function cvEntries(): HasMany
    {
        return $this->hasMany(MentorCvEntry::class)->orderBy('sort_order');
    }

    public function slots(): HasMany
    {
        return $this->hasMany(AvailabilitySlot::class);
    }

    public function sessionRequests(): HasMany
    {
        return $this->hasMany(SessionRequest::class);
    }
}
