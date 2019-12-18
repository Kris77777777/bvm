<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Kodeine\Metable\Metable;

class Customer extends Model
{
    use Metable;
    use SoftDeletes;
    use Notifiable;

    protected $dates = ['deleted_at'];

    protected $metaTable = 'customer_metas'; //optional.

    protected $fillable = [
        'name', 'email', 'password',
    ];

    protected $hidden = ['password'];

    protected function getMetaKeyName() {
        return 'customer_id'; // The parent foreign key
    }

    public function customer_data() {
        return $this->hasMany("App\Model\CustomerMeta", 'customer_id', 'id')->withTrashed();
    }
}
