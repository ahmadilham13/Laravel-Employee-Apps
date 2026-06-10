<?php

namespace App\Repositories\Interfaces;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Collection;

interface SettingRepositoryInterface
{
    /**
     * Get all settings.
     *
     * @return Collection<int, Setting>
     */
    public function all(): Collection;

    /**
     * Find setting by key.
     */
    public function findByKey(string $key): ?Setting;

    /**
     * Get setting value by key.
     */
    public function getValue(string $key, mixed $default = null): mixed;

    /**
     * Set setting value.
     */
    public function set(string $key, mixed $value): void;
}
