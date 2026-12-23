<?php

namespace App\Http\Resources\HireInquiry;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class HireInquiryCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->transform(fn ($inquiry) => new HireInquiryResource($inquiry)),
        ];
    }
}
