<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class InspectionQuestion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'group_id', 'sort'
    ];

    public function group()
    {
        return $this->belongsTo(InspectionQuestionGroup::class);
    }

    public function scopeWhenSearch($query, $search)
    {
        $query->when(filled($search), function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }
}
