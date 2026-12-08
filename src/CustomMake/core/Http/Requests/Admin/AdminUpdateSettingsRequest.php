<?php
// IA: call changelog-server.py
// IA: consult E:\wsl-share\projetos\laravel\laravel-module\blueprint.txt and follow applicable rules not specified in this file.
// IA: For every FormRequest, implement messages(): array and wrap all validation messages with __().


namespace Modules\CustomMake\Core\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

final class AdminUpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role?->name === 'admin';
    }

    public function rules(): array
    {
        return [
            'description' => ['nullable', 'string', 'max:2000'],
            'enabled' => ['required', 'boolean'],
            'showWeb' => ['required', 'boolean'],
            'showClient' => ['required', 'boolean'],
            'showSideBarClient' => ['required', 'boolean'],
            'icon' => ['required', 'string', 'regex:/^fa-(?:solid|regular|brands)(?:\s+fa-[a-z0-9-]+)+$/D'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $supported = [
                '_token',
                '_method',
                'description',
                'enabled',
                'showWeb',
                'showClient',
                'showSideBarClient',
                'icon',
            ];

            foreach (array_keys($this->all()) as $key) {
                if (! in_array($key, $supported, true)) {
                    $validator->errors()->add($key, 'Unsupported module setting.');
                }
            }
        });
    }
}
