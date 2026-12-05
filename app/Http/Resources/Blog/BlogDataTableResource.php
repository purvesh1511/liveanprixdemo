<?php

namespace App\Http\Resources\Blog;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BlogDataTableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'category' => $this->category?->name,
            'author' => $this->author,
            'is_published' => (bool) $this->is_published,
            'published_at' => $this->published_at?->format('M d, Y'),
            'views' => (int) $this->views,
            'edit_url' => route('admin.blog.edit', $this->resource),
            'delete_url' => route('admin.blog.destroy', $this->resource),
        ];
    }
}
