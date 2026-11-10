<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
       'user_id', 'image',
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

    return rtrim(config('app.url'), '/') . '/storage/sliders/' . $image;
}
}