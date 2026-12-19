<?php

namespace App\Http\Requests;

use App\Models\Location;

class UpdateLocationRequest extends BaseLocationRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Location|null $location */
        $location = $this->route('location');

        return $this->locationRules($location?->id);
    }
}
