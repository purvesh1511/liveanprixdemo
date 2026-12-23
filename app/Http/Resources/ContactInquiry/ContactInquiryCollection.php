<?php

namespace App\Http\Resources\ContactInquiry;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class ContactInquiryCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->transform(fn ($inquiry) => new ContactInquiryResource($inquiry)),
        ];
    }
}
