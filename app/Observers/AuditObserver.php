<?php

namespace App\Observers;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class AuditObserver
{
    protected function log(string $action, Model $model, ?array $before = null, ?array $after = null): void
    {
        // Prevent recursive logging
        if ($model instanceof AuditLog) {
            return;
        }
        $user = Auth::user();
        $request = request();
        AuditLog::create([
            'request_id' => app()->has('request_id') ? app('request_id') : null,
            'user_id' => $user?->getKey(),
            'user_role' => $user?->role ?? null,
            'action' => $action,
            'model_type' => get_class($model),
            'model_id' => method_exists($model, 'getKey') ? $model->getKey() : null,
            'before' => $before,
            'after' => $after,
            'ip' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }

    public function created(Model $model): void
    {
        $this->log('created', $model, null, $model->getAttributes());
    }

    public function updated(Model $model): void
    {
        $before = [];
        $after = [];
        foreach ($model->getChanges() as $key => $value) {
            $after[$key] = $value;
            $before[$key] = $model->getOriginal($key);
        }
        $this->log('updated', $model, $before, $after);
    }

    public function deleted(Model $model): void
    {
        $this->log('deleted', $model, $model->getAttributes(), null);
    }
}
