<?php


namespace Modules\ModuleMake\Core\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class MakeCommandRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'arguments' => ['sometimes', 'array', 'max:10'],
            'arguments.*' => ['required', 'string', 'max:128'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            foreach (array_keys($this->all()) as $key) {
                if (! in_array($key, ['arguments', '_token', '_method'], true)) {
                    $validator->errors()->add($key, 'Unsupported request field.');
                }
            }
        });
    }
}
