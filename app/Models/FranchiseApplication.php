<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class FranchiseApplication extends Model
{
    use HasFactory;

    public const STATUSES = ['new', 'under_review', 'contacted', 'approved', 'onboarded', 'rejected'];

    public const INVESTMENT_RANGES = ['10L-20L', '20L-30L', '30L+'];

    protected $fillable = [
        'branch_id',
        'assigned_manager_id',
        'city_id',
        'name',
        'phone',
        'email',
        'city',
        'state',
        'investment_range',
        'shop_size',
        'status',
        'lead_score',
        'latitude',
        'longitude',
        'location_address',
        'message',
        'submitted_at',
        'last_contacted_at',
    ];

    protected function casts(): array
    {
        return [
            'submitted_at' => 'datetime',
            'last_contacted_at' => 'datetime',
        ];
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function assignedManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_manager_id');
    }

    public function cityModel(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }

    public function notes(): HasMany
    {
        return $this->hasMany(FranchiseNote::class)->latest();
    }

    public function documents(): HasMany
    {
        return $this->hasMany(FranchiseDocument::class)->latest();
    }

    public function communicationLogs(): MorphMany
    {
        return $this->morphMany(CommunicationLog::class, 'subject')->latest('communicated_at');
    }
}
