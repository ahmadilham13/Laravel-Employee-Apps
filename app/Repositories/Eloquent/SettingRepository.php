<?php

namespace App\Repositories\Eloquent;

use App\Models\Setting;
use App\Repositories\Interfaces\SettingRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class SettingRepository implements SettingRepositoryInterface
{
    /**
     * Get all settings.
     */
    public function all(): Collection
    {
        return Setting::all();
    }

    /**
     * Find setting by key.
     */
    public function findByKey(string $key): ?Setting
    {
        return Setting::where('key', $key)->first();
    }

    /**
     * Get setting value by key.
     */
    public function getValue(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }

    /**
     * Set setting value.
     */
    public function set(string $key, mixed $value): void
    {
        Setting::set($key, $value);
    }
}
