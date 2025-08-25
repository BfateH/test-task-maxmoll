<?php

namespace App\Traits;
use Illuminate\Support\Str;

trait HasSlug
{
    public static function bootHasSlug()
    {
        static::creating(function ($model) {
            $model->generateSlug();
        });

        static::updating(function ($model) {
            $model->generateSlug();
        });
    }

    protected function generateSlug()
    {
        if (empty($this->slug)) {
            $slug = Str::slug($this->name);
            $count = static::query()->where('slug', $slug)
                ->when($this->exists, function ($query) {
                    $query->where('id', '!=', $this->id);
                })
                ->count();

            if ($count > 0) {
                $slug = $slug . '-' . ($count + 1);
            }

            $this->slug = $slug;
        } else {
            $this->slug = Str::slug($this->slug);
        }
    }
}
