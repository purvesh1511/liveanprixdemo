<?php

namespace App\Http\Resources\Faq;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FaqDataTableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'question' => $this->question,
            'page' => $this->page,
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            'edit_url' => route('admin.faqs.edit', $this->resource),
            'delete_url' => route('admin.faqs.destroy', $this->resource),
        ];
    }
}
