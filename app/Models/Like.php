<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Like extends \Conner\Likeable\Like
{
    use \App\Traits\PermissionsTrait;
    /** Relations */

    public function user(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Client::class, 'user_id');
    }


    public static function getCrudPermissions(): array
    {
        return [
            'view',
            'delete',
        ];
    }
}
