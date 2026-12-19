<?php

namespace App\Http\Requests;

use App\Models\Report;

class StoreReportRequest extends BaseReportRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Report::class) ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'force_submit' => ['nullable', 'boolean'],
        ];
    }
}
