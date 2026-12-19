<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rules;

class StoreUserRequest extends BaseUserRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...$this->baseUserRules(),
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ];
    }
}
