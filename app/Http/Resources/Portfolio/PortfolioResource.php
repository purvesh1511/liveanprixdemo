<?php

namespace App\Http\Resources\Portfolio;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PortfolioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->category,
            'type' => $this->type,
            'type_color' => $this->type_color,
            'subtitle' => $this->subtitle,
            'description' => $this->description,
            'technology' => $this->technology,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'image_path' => $this->image,
            'link' => $this->link,
            'features' => $this->features ?? [],
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
        ];
    }
}