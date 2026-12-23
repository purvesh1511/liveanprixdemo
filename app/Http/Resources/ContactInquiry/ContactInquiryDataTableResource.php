<?php

namespace App\Http\Resources\ContactInquiry;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactInquiryDataTableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'is_read' => (bool) $this->is_read,
            'created_at' => $this->created_at?->format('M d, Y'),
            'view_url' => route('admin.contact-inquiries.show', $this->id),
            'read_url' => route('admin.contact-inquiries.read', $this->id),
            'delete_url' => route('admin.contact-inquiries.destroy', $this->id),
        ];
    }
}
