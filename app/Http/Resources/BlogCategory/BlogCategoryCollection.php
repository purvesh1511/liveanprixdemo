<?php

namespace App\Http\Resources\BlogCategory;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class BlogCategoryCollection extends ResourceCollection
{
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection->transform(fn ($category) => new BlogCategoryResource($category)),
        ];
    }
}
