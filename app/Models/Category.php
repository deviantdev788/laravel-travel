<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    /**
     * fillable
     *
     * @var array
     */
    protected $fillable = [
        'name', 'slug', 'image'
    ];

    /**
     * places
     *
     * @return void
     */
    public function places()
    {
        return $this->hasMany(Place::class);
    }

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

    return rtrim(config('app.url'), '/') . '/storage/categories/' . $image;
}
}