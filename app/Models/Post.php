<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Cviebrock\EloquentSluggable\Sluggable;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;

class Post extends Model implements HasMedia
{
    use HasTranslations;
    use Sluggable;
    use InteractsWithMedia;

    public array $translatable = ['title', 'content'];

    public function sluggable(): array
    {
        return [
            'slug' => [
                'source' => 'title'
            ]
        ];
    }

    public function getRouteKeyName()
    {
        return 'slug';
    }

    protected function casts(): array
    {
        return ['published' => 'boolean'];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('attachment_en')
            ->acceptsMimeTypes(['application/pdf'])
            ->singleFile();
        $this->addMediaCollection('attachment_ru')
            ->acceptsMimeTypes(['application/pdf'])
            ->singleFile();
    }
}
