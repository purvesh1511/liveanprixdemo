<?php

namespace App\Repositories\Setting;

use App\Repositories\RepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

interface SettingRepositoryInterface extends RepositoryInterface
{
    public function getGroup(string $group): Collection;

    public function set(string $key, mixed $value, string $group = 'general'): void;
}
