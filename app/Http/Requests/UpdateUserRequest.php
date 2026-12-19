<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Validation\Rules;

class UpdateUserRequest extends BaseUserRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var User|null $targetUser */
        $targetUser = $this->route('user');

        return [
            ...$this->baseUserRules($targetUser),
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
        ];
    }
}
