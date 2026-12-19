<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

abstract class BaseLocationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPetugas() ?? false;
    }

    /**
     * Aturan validasi bersama untuk pembuatan dan pembaruan lokasi.
     *
     * @return array<string, mixed>
     */
    protected function locationRules(?int $ignoreLocationId = null): array
    {
        $roomUnique = Rule::unique('locations', 'room')
            ->where(fn ($query) => $query->where('building', $this->input('building')));

        if ($ignoreLocationId !== null) {
            $roomUnique->ignore($ignoreLocationId);
        }

        return [
            'building' => ['required', 'string', 'min:3', 'max:100'],
            'room' => ['required', 'string', 'min:2', 'max:100', $roomUnique],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'building.required' => 'Nama gedung wajib diisi.',
            'building.min' => 'Nama gedung minimal :min karakter.',
            'room.required' => 'Nama ruangan wajib diisi.',
            'room.min' => 'Nama ruangan minimal :min karakter.',
            'room.unique' => 'Kombinasi gedung dan ruangan tersebut sudah terdaftar.',
        ];
    }
}
