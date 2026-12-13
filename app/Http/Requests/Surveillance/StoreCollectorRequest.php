<?php

declare(strict_types=1);

namespace App\Http\Requests\Surveillance;

use Illuminate\Foundation\Http\FormRequest;

class StoreCollectorRequest extends FormRequest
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
        return [
            'phone_no' => ['required', 'string', 'max:30'],
            'region' => ['required'],
            'province' => ['required'],
            'district' => ['required'],
            'as_center' => ['required'],
            'ai_range' => ['required'],
            'village' => ['required', 'string', 'max:255'],
            'gps_lati' => ['nullable', 'numeric', 'between:-90,90'],
            'gps_long' => ['nullable', 'numeric', 'between:-180,180'],
            'rice_variety' => ['required', 'string', 'max:255'],
            'date_establish' => ['required', 'date_format:d-m-Y'],
            'established_method' => ['required', 'string', 'max:255'],
        ];
    }
}
