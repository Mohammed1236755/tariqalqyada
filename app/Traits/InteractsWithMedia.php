<?php

namespace App\Traits;

use Spatie\MediaLibrary\MediaCollections\Models\Media;

trait InteractsWithMedia
{
    use \Spatie\MediaLibrary\InteractsWithMedia;

    /** Methods */

    /**
     * get image from polymporfic realationship
     */
    public function thumbnail()
    {
        return optional($this->getMedia('main')->first())->getFullUrl('thumbnail');
    }


    /**
     * get image from polymporfic realationship
     */
    public function medium_thumbnail()
    {
        return optional($this->getMedia('main')->first())->getFullUrl('medium_thumbnail');
    }


    /**
     * Get Original Image.
     */
    public function image($converstion = null): ?string
    {
        if ($converstion) {
            return optional($this->getMedia('main')->first())->getFullUrl($converstion);
        }
        return optional($this->getMedia('main')->first())->getFullUrl();
    }

    /**
     * Get Original Image.
     */
    public function file(): ?string
    {
        return optional($this->getMedia('main')->first())->getFullUrl();
    }

    /**
     * Get Original Image.
     */
    public function cover()
    {
        return optional($this->getMedia('cover')->first())->getFullUrl();
    }

    /**
     * Get Original Image.
     */
    public function file_upload_url()
    {
        return optional($this->getMedia('file_upload')->first())->getFullUrl();
    }


    /**
     * Get Original Image.
     */
    public function file_upload()
    {
        return optional($this->getMedia('file_upload')->first());
    }


    /**
     * Get Original Image.
     */
    public function file_upload_preview()
    {
        if ($this->file_upload()) {
            if ($this->file_upload()->getTypeFromExtension() == 'image') {
                return $this->file_upload_url();
            } else if ($this->file_upload() && $this->file_upload()->getTypeFromExtension() == 'pdf') {
                return asset('/dashboard_assets/assets/images/files-type/icon-pdf.svg');
            } else {
                return asset('/dashboard_assets/assets/images/files-type/icon-doc.svg');
            }
        }
        return null;
    }


    /**
     * Get Original Image.
     */
    public function getMediaUrl($collection = 'main')
    {
        return optional($this->getMedia($collection)->first())->getFullUrl();
    }


    /**
     * Get Original Image.
     */
    public function video()
    {
        return $this->image();
    }

    /** Media */

    public function registerMediaConversions(?Media $media = null): void
    {
        try {
            $this->addMediaConversion('webp')
                ->performOnCollections('main', 'gallery')
                ->format('webp')
                ->optimize();
        } catch (\Throwable $th) {
            //throw $th;
            // Log::error('InteractsWithMedia@registerMediaConversions webp ' . $th->getMessage());

        }

        $this->addMediaConversion('thumbnail')
            ->performOnCollections('main', 'gallery')
            ->width(150)
            ->format('webp')
            ->nonQueued();

        $this->addMediaConversion('medium_thumbnail')
            ->performOnCollections('main', 'gallery')
            ->width(600)
            ->format('webp')
            ->nonQueued();
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('main')->singleFile();
        $this->addMediaCollection('cover')->singleFile();
        $this->addMediaCollection('file_upload')->singleFile();
        $this->addMediaCollection('wallet')->singleFile();
        $this->addMediaCollection('gallery');


        if (method_exists(static::class, 'newMediaCollections')) {
            $this->newMediaCollections();
        }
    }
}
