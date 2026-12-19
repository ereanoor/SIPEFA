<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPetugas() ?? false;
    }

    /**
     * Aturan dasar validasi akun pengguna.
     *
     * @return array<string, mixed>
     */
    protected function baseUserRules(?User $targetUser = null): array
    {
        $emailUnique = Rule::unique('users', 'email');
        if ($targetUser !== null) {
            $emailUnique->ignore($targetUser->id);
        }

        return [
            'name' => ['required', 'string', 'min:3', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', $emailUnique],
            'role' => [
                'required',
                Rule::in(User::ROLES),
                function (string $attribute, mixed $value, \Closure $fail) use ($targetUser): void {
                    if (
                        $targetUser !== null
                        && $targetUser->id === $this->user()?->id
                        && $value !== User::ROLE_PETUGAS
                    ) {
                        $fail('Anda tidak dapat menurunkan peran akun Anda sendiri.');
                    }
                },
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.min' => 'Nama lengkap minimal :min karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email tersebut sudah terdaftar.',
            'role.required' => 'Peran pengguna wajib dipilih.',
            'role.in' => 'Peran pengguna tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }
}
