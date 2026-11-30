<?php

namespace App\Http\Requests;

use App\Enums\ClickType;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreClickEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'type' => ['required', Rule::enum(ClickType::class)],
            'label' => ['nullable', 'string', 'max:120'],
            'target' => ['nullable', 'string', 'max:500'],
            'path' => ['required', 'string', 'max:255'],
        ];
    }
}
