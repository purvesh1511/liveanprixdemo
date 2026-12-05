<?php

namespace App\Services\Setting;

use App\Repositories\Setting\SettingRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class SettingService implements SettingServiceInterface
{
    public const GROUPS = [
        'general' => [
            'site_name', 'site_tagline', 'site_description', 'site_email',
            'site_email_support', 'site_phone', 'site_phone_alt', 'site_address',
            'site_country', 'whatsapp_number', 'gtm_id', 'office_hours_weekday',
            'office_hours_saturday', 'office_hours_sunday', 'site_og_image',
            'site_twitter_handle',
        ],
        'social' => [
            'social_facebook', 'social_twitter', 'social_linkedin',
            'social_instagram', 'social_github', 'social_youtube',
        ],
        'mail' => [
            'mail_host', 'mail_port', 'mail_username', 'mail_password',
            'mail_encryption', 'mail_from_address', 'mail_from_name', 'admin_email',
        ],
    ];

    public function __construct(
        protected SettingRepositoryInterface $repository
    ) {}

    public function getGroup(string $group): Collection
    {
        return $this->repository->getGroup($group);
    }

    public function getGrouped(): array
    {
        return [
            'general' => $this->repository->getGroup('general'),
            'social' => $this->repository->getGroup('social'),
            'mail' => $this->repository->getGroup('mail'),
        ];
    }

    public function updateGroup(string $group, array $data): void
    {
        DB::transaction(function () use ($group, $data) {
            foreach (self::GROUPS[$group] ?? [] as $key) {
                if (array_key_exists($key, $data)) {
                    $this->repository->set($key, $data[$key] ?? '', $group);
                }
            }
        });
    }
}
