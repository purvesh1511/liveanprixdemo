<?php

namespace App\Services\Subscriber;

use App\Models\NewsletterSubscriber;
use App\Support\DataTables\DataTableRequest;
use Illuminate\Database\Eloquent\Collection;

interface SubscriberServiceInterface
{
    public function getForDataTable(DataTableRequest $request): array;

    public function getAll(): Collection;

    public function findOrFail(int $id): NewsletterSubscriber;

    public function delete(int $id): bool;

    public function activeCount(): int;
}
