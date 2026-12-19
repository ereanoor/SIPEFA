<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ContactPetugasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $user = $this->user();

        return [
            'channel' => ['required', Rule::in(['chat', 'telepon'])],
            'phone' => [
                'nullable',
                'required_if:channel,telepon',
                'string',
                'min:8',
                'max:25',
                'regex:/^[0-9+\-\s()]+$/',
            ],
            'report_id' => [
                'nullable',
                'integer',
                Rule::exists('reports', 'id')->where(function ($query) use ($user): void {
                    if ($user !== null && ! $user->isPetugas()) {
                        $query->where('user_id', $user->id);
                    }
                }),
            ],
            'subject' => ['required', 'string', 'min:5', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'channel.required' => 'Metode kontak wajib dipilih.',
            'channel.in' => 'Metode kontak harus berupa Chat atau Telepon.',
            'phone.required_if' => 'Nomor telepon wajib diisi jika memilih metode Telepon.',
            'phone.min' => 'Nomor telepon minimal :min karakter.',
            'phone.regex' => 'Format nomor telepon hanya boleh berisi angka, spasi, +, -, atau tanda kurung.',
            'report_id.exists' => 'Tiket laporan yang dipilih tidak ditemukan.',
            'subject.required' => 'Subjek pesan wajib diisi.',
            'subject.min' => 'Subjek minimal :min karakter.',
            'message.required' => 'Isi pesan wajib diisi.',
            'message.min' => 'Isi pesan minimal :min karakter.',
        ];
    }
}
