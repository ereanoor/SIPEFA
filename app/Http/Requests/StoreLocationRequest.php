<?php

namespace App\Http\Requests;

class StoreLocationRequest extends BaseLocationRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return $this->locationRules();
    }
}
