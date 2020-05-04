<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DailyInspectionQuestion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'sort'
    ];

    public function scopeWhenSearch($query, $search)
    {
        $query->when(filled($search), function ($query) use ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        });
    }
}
