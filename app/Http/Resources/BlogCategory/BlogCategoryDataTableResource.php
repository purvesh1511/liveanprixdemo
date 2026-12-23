<?php

namespace App\Http\Resources\BlogCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogCategoryDataTableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'slug' => $this->slug,
            'posts_count' => (int) ($this->posts_count ?? 0),
            'is_active' => (bool) $this->is_active,
            'edit_url' => route('admin.blog-categories.edit', $this->resource),
            'delete_url' => route('admin.blog-categories.destroy', $this->resource),
        ];
    }
}
