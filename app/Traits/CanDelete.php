<?php

namespace App\Traits;

trait CanDelete
{
    public function canDelete()
    {
        foreach (static::$relatedRelations as $value) {

            if (is_array($value)) {
                foreach ($value as $relation => $table) {
                    if (self::$relation()->count()) {
                        return false;
                    }
                }
            } else {
                if (self::$value()->count()) {
                    return false;
                }
            }
        }

        return true;
    }
}
