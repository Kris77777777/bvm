<?php

namespace App\Http\Traits;

trait BuilderWhenHelperTrait
{
    public function scopeWhenWhere($query, $key, $value)
    {
        $query->when(filled($value), function ($query) use ($key, $value) {
            $query->where($key, $value);
        });
    }

    public function scopeWhenWhereDate($query, $key, $comparison, $value)
    {
        $query->when(filled($value), function ($query) use ($key, $comparison, $value) {
            $query->whereDate($key, $comparison, $value);
        });
    }

    public function scopeWhenWhereIn($query, $when, $key, $values)
    {
        $query->when(filled($when), function ($query) use ($key, $values) {
            $query->whereIn($key, $values);
        });
    }
}
