<?php

declare(strict_types=1);

namespace App\Http\Requests;

use App\Enums\Enums\WorkUnitWeight;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WorkRequest extends FormRequest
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
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'isbn' => ['required', 'string', 'min:13', 'max:13'],
            'institution_id' => ['required', 'integer', 'exists:institutions,id'],
            'title' => ['required', 'string'],
            'description' => ['required', 'string'],
            'publisher' => ['required', 'string'],
            'origin_country' => ['required', 'string'],
            'gross_weight' => ['required', 'decimal:0,3'],
            'net_weight' => ['required', 'decimal:0,3'],
            'unit_weight' => ['required', Rule::enum(WorkUnitWeight::class)],
        ];
    }
}
