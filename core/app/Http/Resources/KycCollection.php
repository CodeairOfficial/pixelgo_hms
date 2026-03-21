<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class KycCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @param Request $request
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->transform(function ($guest) use ($request) {
                return new KycResource($guest);
            }),
            'summary' => [
                'total_records' => $this->collection->count(),
                'complete_kyc' => $this->collection->where('kyc_status', 'Complete')->count(),
                'incomplete_kyc' => $this->collection->where('kyc_status', 'Incomplete')->count(),
                'id_proof_types' => $this->collection->whereNotNull('id_proof_type')
                    ->groupBy('id_proof_type')
                    ->map->count()
                    ->toArray(),
            ],
        ];
    }

    /**
     * Get additional data that should be returned with the resource array.
     *
     * @param Request $request
     * @return array<string, mixed>
     */
    public function with(Request $request): array
    {
        return [
            'links' => [
                'self' => $request->url(),
            ],
        ];
    }
}