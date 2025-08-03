<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Image;
use Illuminate\Database\Eloquent\Relations\MorphToMany;


class Book extends Model
{
    protected $fillable = ['title', 'isbn', 'author_id', 'description', 'published_at'];

    public function author()
    {
        return $this->belongsTo(Author::class);
    }
    // public function image(){
    //     return $this->morphToMany(Image::class,'imageables','imageable_id','image_id');
    // }
}
