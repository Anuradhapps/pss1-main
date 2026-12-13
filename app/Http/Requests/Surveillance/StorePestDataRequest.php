<?php

declare(strict_types=1);

namespace App\Http\Requests\Surveillance;

use Illuminate\Foundation\Http\FormRequest;

class StorePestDataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'date_collected' => ['required', 'date_format:d-m-Y'],
            'growth_s_c' => ['required'],
            'numbrer_r_day' => ['required', 'numeric', 'min:0'],
            'temperature' => ['nullable', 'numeric'],
            'otherinfo' => ['nullable', 'string', 'max:2000'],
        ];

        for ($i = 1; $i <= 10; $i++) {
            $rules["Number_Of_Tillers_location_{$i}"] = ['required', 'numeric', 'min:0'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'date_collected.date_format' => 'The collection date must follow the DD-MM-YYYY format.',
            'numbrer_r_day.required' => 'Please enter the number of rainy days.',
            'growth_s_c.required' => 'Please select the crop growth stage code.',
        ];
    }
}
