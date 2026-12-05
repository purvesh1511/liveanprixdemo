<?php

namespace App\Http\Resources\Team;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TeamDataTableResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'role' => $this->role,
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            'edit_url' => route('admin.team.edit', $this->resource),
            'delete_url' => route('admin.team.destroy', $this->resource),
        ];
    }
}
