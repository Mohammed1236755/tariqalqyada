<?php

namespace App\Models;

use App\Services\FCMService;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Alert extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    public static function booted()
    {
        static::created(function ($model) {
            if ($model->fresh()->with_fcm) {

                $model->load('client');

                app(FCMService::class)->sendNotification(
                    tokens: $model->client->routeNotificationForFcm(),
                    title: $model->title,
                    body: $model->content,
                    data: [
                        'alert_id' => $model->id,
                        'badge'    => $model->client->FCMBadgeCount(),
                        'model'    => $model->model,
                        'model_id' => $model->model_id
                    ]
                );
            }
        });
    }


    /** Relations */

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }
}
