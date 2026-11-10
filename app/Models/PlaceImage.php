<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlaceImage extends Model
{
    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'place_id', 'image'
    ];

    /**
     * getImageAttribute
     *
     * @param  mixed $image
     * @return void
     */
public function getImageAttribute($image)
{
    if (!$image) {
        return null;
    }

    return rtrim(config('app.url'), '/') . '/storage/places/' . $image;
}
}