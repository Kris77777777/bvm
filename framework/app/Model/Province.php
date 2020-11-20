<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    protected $fillable=[
        'code',
        'name',
        'noted',
        'name_kh',
        'is_approve',
        'created_by',
        'updated_by',
        'approved_by'
    ];
    /*
    |--------------------------------------------------------------------------
    | Boot
    |--------------------------------------------------------------------------
    */

    public static function boot()
    {
        parent::boot();

        static::updating(function ($table) {
            $table->updated_by = auth()->user()->id ?? null;
        });

        static::creating(function ($table) {
            $table->created_by = auth()->user()->id ?? null;
        });

    }

    public function scopeApproved($q)
    {
        return $q->where('is_approve', 1);
    }

    public function creator(){
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function approver(){
        return $this->belongsTo(User::class, 'approved_by')->withTrashed();
    }

    public  function customer_locations(){
        return $this->hasMany("App\Model\CustomerLocation");
    }
}
