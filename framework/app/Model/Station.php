<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    protected $fillable = [ 
        'name',
        'location_code',
        'location_id',
        'distance',
        'customer_id',
        'station_contact_number',
        'station_type_id',
        'premise_type_id',
        'route_id',
        'mission_allowance',
     ];

    protected $casts = [
        'mission_allowance' => 'integer'
    ];

    public  function customer_locations(){
        return $this->hasMany("App\Model\CustomerLocation");
    }

    public function station_types(){
        return $this->belongsToMany(StationType::class, 'selected_station_types');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function station_type()
    {
        return $this->belongsTo(StationType::class, 'station_type_id');
    }

    public function route()
    {
        return $this->belongsTo(Direction::class, 'route_id');
    }

    public function location()
    {
        return $this->belongsTo(Location::class, 'location_id');
    }

    public function storages()
    {
        return $this->hasMany(StationProductStorage::class, 'station_id');
    }

    public function main_route()
    {
        return $this->hasOneThrough(
            MainRoute::class, 
            Direction::class,
            'id',
            'id',
            'route_id',
            'main_route_id'
        );
    }
}
