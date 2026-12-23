<?php

namespace App\Repositories\Setting;

use App\Models\Setting;
use App\Repositories\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class SettingRepository extends BaseRepository implements SettingRepositoryInterface
{
    public function __construct(Setting $model)
    {
        parent::__construct($model);
    }

    public function getGroup(string $group): Collection
    {
        return $this->model->where('group', $group)->get();
    }

    public function set(string $key, mixed $value, string $group = 'general'): void
    {
        $this->model->updateOrCreate(['key' => $key], [
            'value' => $value,
            'group' => $group,
        ]);
    }
}
