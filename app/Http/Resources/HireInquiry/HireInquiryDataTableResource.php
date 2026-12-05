<?php

namespace App\Http\Resources\HireInquiry;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class HireInquiryDataTableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'service_type' => $this->service_type,
            'is_read' => (bool) $this->is_read,
            'created_at' => $this->created_at?->format('M d, Y'),
            'view_url' => route('admin.hire-inquiries.show', $this->id),
            'read_url' => route('admin.hire-inquiries.read', $this->id),
            'delete_url' => route('admin.hire-inquiries.destroy', $this->id),
        ];
    }
}
