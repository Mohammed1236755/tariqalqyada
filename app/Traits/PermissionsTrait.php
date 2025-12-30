<?php

namespace App\Traits;

trait PermissionsTrait
{

    public static function getCrudPermissions(): array
    {
        return [
            'view',
            'create',
            'edit',
            'delete',
        ];
    }

}
