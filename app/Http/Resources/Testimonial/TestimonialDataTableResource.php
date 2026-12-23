<?php

namespace App\Http\Resources\Testimonial;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TestimonialDataTableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'role' => $this->role,
            'stars' => (int) $this->stars,
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            'edit_url' => route('admin.testimonials.edit', $this->resource),
            'delete_url' => route('admin.testimonials.destroy', $this->resource),
        ];
    }
}
