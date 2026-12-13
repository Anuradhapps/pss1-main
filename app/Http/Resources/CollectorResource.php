<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Serializes a Collector record and its eager-loaded surveillance data
 * while preventing raw User model leakage.
 */
class CollectorResource extends JsonResource
{
    /**
     * @param  \Illuminate\Http\Request  $request
     * @return array<string, mixed>
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'rice_season_id' => $this->rice_season_id,
            'phone_no' => $this->phone_no,
            'region_id' => $this->region_id,
            'province' => $this->province,
            'district' => $this->district,
            'asc' => $this->asc,
            'ai_range' => $this->ai_range,
            'village' => $this->village,
            'gps_lati' => $this->gps_lati,
            'gps_long' => $this->gps_long,
            'rice_variety' => $this->rice_variety,
            'date_establish' => $this->date_establish,
            'established_method' => $this->established_method,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user' => new UserResource($this->whenLoaded('user')),
            'common_data_collect' => $this->whenLoaded('commonDataCollect'),
        ];
    }
}
