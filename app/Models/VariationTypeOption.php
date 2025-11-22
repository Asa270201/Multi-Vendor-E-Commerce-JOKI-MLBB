<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VariationTypeOption extends Model implements HasMedia
{  
    use InteractsWithMedia;

    public $timestamps = false;

    protected $table = 'variations_types_options';

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(100)
            ->nonQueued(); // 👈 ini wajib agar conversion langsung dibuat

        $this->addMediaConversion('small')
            ->width(480)
            ->nonQueued();

        $this->addMediaConversion('large')
            ->width(1200)
            ->nonQueued();
    }
}
