<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use App\Support\Audit\AuditContext;

trait Auditable
{
    public static function bootAuditable(): void
    {
        static::created(function ($model): void {
            $newValues = $model->auditValues($model->getAttributes());

            AuditLog::create([
                'business_id' => $model->business_id ?? null,
                'actor_user_id' => auth()->id(),
                'action' => 'created',
                'auditable_type' => $model->getMorphClass(),
                'auditable_id' => $model->getKey(),
                'old_values' => null,
                'new_values' => $newValues !== [] ? $newValues : null,
                ...$model->auditContextColumns(),
            ]);
        });

        static::updated(function ($model): void {
            $dirty = $model->getDirty();
            if ($dirty === []) {
                return;
            }

            $old = [];
            foreach (array_keys($dirty) as $key) {
                $old[$key] = $model->getOriginal($key);
            }

            $oldValues = $model->auditValues($old);
            $newValues = $model->auditValues($dirty);

            if ($oldValues === [] && $newValues === []) {
                return;
            }

            AuditLog::create([
                'business_id' => $model->business_id ?? null,
                'actor_user_id' => auth()->id(),
                'action' => 'updated',
                'auditable_type' => $model->getMorphClass(),
                'auditable_id' => $model->getKey(),
                'old_values' => $oldValues !== [] ? $oldValues : null,
                'new_values' => $newValues !== [] ? $newValues : null,
                ...$model->auditContextColumns(),
            ]);
        });

        static::deleted(function ($model): void {
            $oldValues = $model->auditValues($model->getOriginal());

            AuditLog::create([
                'business_id' => $model->business_id ?? null,
                'actor_user_id' => auth()->id(),
                'action' => 'deleted',
                'auditable_type' => $model->getMorphClass(),
                'auditable_id' => $model->getKey(),
                'old_values' => $oldValues !== [] ? $oldValues : null,
                'new_values' => null,
                ...$model->auditContextColumns(),
            ]);
        });
    }

    /**
     * @return array<int, string>
     */
    protected function auditIgnoreAttributes(): array
    {
        return [
            'created_at',
            'updated_at',
        ];
    }

    /**
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    protected function auditValues(array $values): array
    {
        $ignore = array_fill_keys($this->auditIgnoreAttributes(), true);
        $filtered = [];

        foreach ($values as $key => $value) {
            if (isset($ignore[$key])) {
                continue;
            }

            $filtered[$key] = $value;
        }

        return $filtered;
    }

    /**
     * @return array<string, mixed>
     */
    protected function auditContextColumns(): array
    {
        $context = AuditContext::get();

        return [
            'meta' => [],
            'route' => $context['route'] ?? null,
            'method' => $context['method'] ?? null,
            'url' => $context['url'] ?? null,
            'ip' => $context['ip'] ?? null,
            'user_agent' => $context['user_agent'] ?? null,
            'request_id' => $context['request_id'] ?? null,
        ];
    }
}
