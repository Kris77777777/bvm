<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TripIssue extends Model
{
    protected $fillable = [
        'name',
        'icon',
        'description',
        'status',
        'approved_by',
        'created_by',
        'updated_by'
    ];

    /*
    |--------------------------------------------------------------------------
    | Boot
    |--------------------------------------------------------------------------
    */

    public static function boot()
    {
        parent::boot();

        static::creating(function ($table) {
            $table->status = 'pending';
            $table->created_by = auth()->user()->id ?? null;
        });

        static::updating(function ($table) {
            $table->updated_by = auth()->user()->id ?? null;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }
}
