<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: For every FormRequest, implement messages(): array and wrap all validation messages with __().


namespace Modules\CustomMake\Core\Http\Requests\Admin;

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
