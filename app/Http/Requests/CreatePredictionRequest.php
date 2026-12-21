<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreatePredictionRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'conditionA' => ['required', 'string', 'different:conditionB'],
            'conditionB' => ['required', 'string', 'different:conditionA'],
            'deadline' => ['required', 'date', 'after:now'],
        ];
    }

    public function messages(): array
    {
        return [
            'conditionA.different' => 'The two outcomes must be different from each other.',
            'conditionB.different' => 'The two outcomes must be different from each other.',
            'deadline.after' => 'The deadline must be set in the future',
        ];
    }
}
