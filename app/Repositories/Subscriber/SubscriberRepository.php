<?php

namespace App\Repositories\Subscriber;

use App\Models\NewsletterSubscriber;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class SubscriberRepository extends BaseRepository implements SubscriberRepositoryInterface
{
    public function __construct(NewsletterSubscriber $model)
    {
        parent::__construct($model);
    }

    public function getAll(): Collection
    {
        return $this->model->latest()->get();
    }

    public function activeCount(): int
    {
        return $this->model->where('is_active', true)->count();
    }
}
