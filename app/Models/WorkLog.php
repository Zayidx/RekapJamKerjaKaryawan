<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id', 'operator_id', 'customer_project_id', 'work_date',
        'work_hours', 'created_by', 'edited_by',
    ];

    protected function casts(): array
    {
        return [
            'work_date' => 'date',
            'work_hours' => 'integer',
        ];
    }

    public function equipment(): BelongsTo
    {
        return $this->belongsTo(Equipment::class);
    }

    public function operator(): BelongsTo
    {
        return $this->belongsTo(Operator::class);
    }

    public function customerProject(): BelongsTo
    {
        return $this->belongsTo(CustomerProject::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'edited_by');
    }

    public function audits(): HasMany
    {
        return $this->hasMany(WorkLogAudit::class)->latest('changed_at');
    }
}
