<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Scopes\TenantScope;

class Task extends Model
{

    protected static function booted()
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function ($task) {
            $task->tenant_id = auth()->id()
                ? auth()->user()->tenant_id
                : $task->tenant_id;

            $task->user_id = auth()->id()
                ?: $task->user_id;
        });
    }

    protected $fillable = [
        'tenant_id',
        'user_id',
        'title',
        'description',
        'status',
        'due_date'
    ];

    protected $casts = [
        'due_date' => 'date'
    ];

    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
