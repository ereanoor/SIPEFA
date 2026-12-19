<?php

namespace App\Http\Requests;

use App\Models\Report;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MarkDuplicateReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var Report|null $report */
        $report = $this->route('report');

        return $report !== null && ($this->user()?->can('markDuplicate', $report) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Report|null $report */
        $report = $this->route('report');

        return [
            'duplicate_of' => [
                'required',
                'integer',
                Rule::exists('reports', 'id'),
                function (string $attribute, mixed $value, \Closure $fail) use ($report): void {
                    if ($report === null) {
                        return;
                    }

                    if ((int) $value === $report->id) {
                        $fail('Laporan tidak dapat digabung ke dirinya sendiri.');

                        return;
                    }

                    if ($report->isFinalStatus()) {
                        $fail('Laporan berstatus selesai tidak dapat ditandai sebagai duplikat.');

                        return;
                    }

                    $target = Report::find((int) $value);
                    if ($target !== null && $target->duplicate_of === $report->id) {
                        $fail('Laporan tujuan sudah merujuk ke laporan ini sebagai duplikat.');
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
            'duplicate_of.required' => 'Laporan induk tujuan penggabungan wajib dipilih.',
            'duplicate_of.integer' => 'ID laporan induk tidak valid.',
            'duplicate_of.exists' => 'Laporan induk tidak ditemukan.',
        ];
    }
}
