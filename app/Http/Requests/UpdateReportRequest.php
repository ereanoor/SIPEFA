<?php

namespace App\Http\Requests;

use App\Models\Report;

class UpdateReportRequest extends BaseReportRequest
{
    public function authorize(): bool
    {
        /** @var Report|null $report */
        $report = $this->route('report');

        return $report !== null && ($this->user()?->can('update', $report) ?? false);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }
}
