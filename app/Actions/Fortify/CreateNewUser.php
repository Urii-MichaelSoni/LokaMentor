<?php

namespace App\Actions\Fortify;

use App\Concerns\PasswordValidationRules;
use App\Concerns\ProfileValidationRules;
use App\Enums\UserRole;
use App\Models\MentorProfile;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules, ProfileValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            ...$this->profileRules(),
            'role' => ['required', 'string', Rule::in(UserRole::registrable())],
            'password' => $this->passwordRules(),
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'role.required' => 'Pilih dulu kamu mendaftar sebagai mentor atau murid.',
            'role.in' => 'Pilihan peran tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ])->validate();

        return DB::transaction(function () use ($input) {
            // Peran sengaja tidak masuk #[Fillable] agar tidak bisa diisi massal.
            // Hanya "mentor" atau "murid" yang lolos validasi di atas; admin dibuat manual.
            $user = new User([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => $input['password'],
            ]);
            $user->role = UserRole::from($input['role']);
            $user->save();

            // Mentor langsung punya draf profil yang bisa dilengkapi dari dasbor.
            // Profil baru tampil publik setelah lengkap dan disetujui admin.
            if ($user->isMentor()) {
                $profile = new MentorProfile;
                $profile->user_id = $user->id;
                $profile->slug = MentorProfile::uniqueSlugFor($user->name);
                $profile->save();
            }

            return $user;
        });
    }
}
