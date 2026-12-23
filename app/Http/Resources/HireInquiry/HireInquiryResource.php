<?php

namespace App\Http\Resources\HireInquiry;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HireInquiryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'company' => $this->company,
            'service_type' => $this->service_type,
            'budget' => $this->budget,
            'budget_label' => $this->budget_label,
            'timeline' => $this->timeline,
            'timeline_label' => $this->timeline_label,
            'message' => $this->message,
            'is_read' => $this->is_read,
            'ip_address' => $this->ip_address,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}
