<?php

namespace App\Http\Requests;

use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReportStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Report|null $report */
        $report = $this->route('report');

        return $report !== null && ($this->user()?->can('updateStatus', $report) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Report|null $report */
        $report = $this->route('report');

        return [
            'status' => [
                'required',
                Rule::in(Report::STATUSES),
                function (string $attribute, mixed $value, \Closure $fail) use ($report): void {
                    if ($report !== null && ! $report->canTransitionTo((string) $value)) {
                        $fail('Transisi status tidak valid: laporan berstatus selesai tidak boleh mundur.');
                    }
                },
            ],
            'priority' => ['required', Rule::in(Report::PRIORITIES)],
            'note' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'status.required' => 'Status laporan wajib dipilih.',
            'status.in' => 'Status laporan tidak valid.',
            'priority.required' => 'Prioritas laporan wajib dipilih.',
            'priority.in' => 'Prioritas laporan tidak valid.',
            'note.max' => 'Catatan tindak lanjut maksimal :max karakter.',
        ];
    }
}
