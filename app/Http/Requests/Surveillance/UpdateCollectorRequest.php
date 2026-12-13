<?php

declare(strict_types=1);

namespace App\Http\Requests\Surveillance;

class UpdateCollectorRequest extends StoreCollectorRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return array_merge(parent::rules(), [
            'season' => ['nullable', 'integer'],
        ]);
    }
}
