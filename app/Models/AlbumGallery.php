<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class AlbumGallery extends Model
{
    use HasFactory;

    protected $table = 'album_galleries';

    protected $casts = [
        'sub_images' => 'array',
    ];

    protected $fillable = [
        'title',
        'slug',
        'main_image',
        'sub_images',
        'date',
        'status',
        'category_id',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    protected static function booted()
    {
        static::creating(function ($news) {
            if (empty($news->slug)) {
                $news->slug = Str::slug($news->title);
            }
        });
    }

}
