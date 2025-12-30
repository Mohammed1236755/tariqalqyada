<?php

namespace App\Models\Mongodb;

use App\Models\Client;
use MongoDB\Laravel\Eloquent\Model;
use MongoDB\Laravel\Relations\HasMany;
use MongoDB\Laravel\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Chat extends Model
{
    use SoftDeletes;

    protected $guarded = [];

    protected $connection = 'mongodb';

    public static function getCrudPermissions(): array
    {
        return [
            'view',
            'create',
        ];
    }

    public static function unreadMessages()
    {
        return once(function () {
            return static::sum('messages_count_dashboard');
        });
    }

    /** Relations */

    public function client(): BelongsTo
    {
        return $this->setConnection('mysql')->belongsTo(Client::class)->withTrashed();
    }

    public function latestMessage(): BelongsTo
    {
        return $this->belongsTo(Message::class, 'message_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}
