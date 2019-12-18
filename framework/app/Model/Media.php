<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;


/**
* @SWG\Definition(definition="Media", type="object",
*      required={},
*      @SWG\Property(property="files", type="array",  @SWG\Items(ref="#/definitions/File"))
* )
*/

/**
* @SWG\Definition(definition="File", type="object",
*      required={},
*      @SWG\Property(property="file_url", type="string", example="http://localhost:8000/public/uploads/small/1504600992.jpg"),
*      @SWG\Property(property="size", type="string", example="small")
* )
*/

class Media extends Model
{
    protected $fillable = [
        'media_type', 'created_at', 'updated_at'
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'created_at', 'updated_at'
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationship 
    |--------------------------------------------------------------------------
    */
    
    public function file()
    {
        return $this->hasMany(MediaFile::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Database Access Function 
    |--------------------------------------------------------------------------
    */
    public static function getMediaById($id)
    {
         return Media::where('media_id', $id)->with('file')->first();
    }

    /**
     * get media id
     *
     * @param $id
     * @return mixed
     */
    public static function ID($id = null)
    {
        if ($id != null) {
            return Media::find($id)->id;
        }

        return null;
    }
}
