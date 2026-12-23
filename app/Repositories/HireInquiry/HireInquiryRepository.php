<?php

namespace App\Repositories\HireInquiry;

use App\Models\HireInquiry;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class HireInquiryRepository extends BaseRepository implements HireInquiryRepositoryInterface
{
    public function __construct(HireInquiry $model)
    {
        parent::__construct($model);
    }

    public function getAll(): Collection
    {
        return $this->model->latest()->get();
    }

    public function unreadCount(): int
    {
        return $this->model->where('is_read', false)->count();
    }

    public function markRead(int $id): bool
    {
        return $this->model->whereKey($id)->update(['is_read' => true]) > 0;
    }
}
