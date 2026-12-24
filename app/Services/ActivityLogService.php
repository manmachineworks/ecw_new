<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityLogService
{
    public function log(?User $causer, Model $subject, string $event, string $description, array $properties = []): ActivityLog
    {
        return $subject->morphMany(ActivityLog::class, 'subject')->create([
            'causer_id' => $causer?->id,
            'event' => $event,
            'description' => $description,
            'properties' => $properties,
        ]);
    }
}
