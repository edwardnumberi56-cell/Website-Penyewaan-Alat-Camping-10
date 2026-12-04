<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        $targetUser = $this->route('user');
        $admin = $this->user();

        return $admin?->role === 'admin'
            && $targetUser instanceof User
            && $targetUser->id !== $admin->id;
    }

    public function rules(): array
    {
        return [
            'role' => ['required', Rule::in(User::ROLES)],
        ];
    }
}
