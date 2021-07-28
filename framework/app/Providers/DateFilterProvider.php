<?php

namespace App\Providers;

use Carbon\Carbon;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\ServiceProvider;

class DateFilterProvider extends ServiceProvider
{
    private $model;
    private $field;

    // public function __construct($model, $field)
    // {
    //     $this->model = $model;
    //     $this->field = $field;
    // }
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        Builder::macro('period', function($field, $period) {
            if($period == 'this_week') {
                return $this->whereBetween($field, [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
            }
            if($period == 'last_week') {
                return $this->whereBetween($field, [Carbon::now()->subWeek()->startOfWeek(), Carbon::now()->subWeek()->endOfWeek()]);
            }
            if($period == 'this_month') {
                return $this->whereBetween($field, [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
            }
            if($period == 'last_month') {
                return $this->whereBetween($field, [Carbon::now()->subMonth()->startOfMonth(), Carbon::now()->subMonth()->endOfMonth()]);
            }
            if($period == 'this_year') {
                return $this->whereBetween($field, [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()]);
            }
            if($period == 'last_year') {
                return $this->whereBetween($field, [Carbon::now()->subMonths(12)->startOfMonth(), Carbon::now()->subMonths(12)->endOfMonth()]);
            }
            if($period == 'all') {
                return $this->whereNotNull($field);
            }

            return $this->where($field, Carbon::today()); 
        });
    }
}
