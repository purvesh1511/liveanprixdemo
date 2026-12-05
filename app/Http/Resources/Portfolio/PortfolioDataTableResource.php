<?php

namespace App\Http\Resources\Portfolio;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PortfolioDataTableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->category,
            'type' => $this->type,
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            'edit_url' => route('admin.portfolios.edit', $this->resource),
            'delete_url' => route('admin.portfolios.destroy', $this->resource),
        ];
    }
}
