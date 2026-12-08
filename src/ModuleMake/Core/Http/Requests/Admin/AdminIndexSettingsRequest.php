<?php


namespace Modules\ModuleMake\Core\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

final class AdminIndexSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role?->name === 'admin';
    }

    public function rules(): array
    {
        return [];
    }
}
