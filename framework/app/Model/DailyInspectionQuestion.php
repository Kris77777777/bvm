<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DailyInspectionQuestion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'group_id', 
        'sort',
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

    public function scopeWhenSearch($query, $search)
    {
        $query->when(filled($search), function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }

    public function group()
    {
        return $this->belongsTo(InspectionQuestionGroup::class, 'group_id');
    }
}
