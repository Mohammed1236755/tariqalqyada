<?php

namespace App\Models;

use App\Traits\InteractsWithMedia;
use Spatie\MediaLibrary\HasMedia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Notice extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia,\App\Traits\PermissionsTrait;

    protected $guarded = ['id'];

    public function send()
    {
        // defer(function () {
        $data = [
            'model'     => class_basename($this),
            'model_id'  => $this->id,
        ];

        $this->load('media');

        app(\App\Services\FCMService::class)->sendToTopic(
            topic: allUsersTopic(),
            title: $this->title,
            body: $this->content,
            data: $data,
            imageUrl: $this->image()
        );

        $this->update([
            'sent_at'  => now()
        ]);
        // });
    }

    public static function getCrudPermissions(): array
    {
        return [
            'view',
            'create',
            'delete',
        ];
    }
}
