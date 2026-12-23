<?php

namespace App\Services\Setting;

use Illuminate\Database\Eloquent\Collection;

interface SettingServiceInterface
{
    public function getGroup(string $group): Collection;

    public function getGrouped(): array;

    public function updateGroup(string $group, array $data): void;
}
