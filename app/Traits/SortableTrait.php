<?php

namespace App\Traits;

use Spatie\EloquentSortable\SortableTrait as SpatieSortableTrait;

trait SortableTrait
{
    use SpatieSortableTrait;

    public function setHighestOrderNumber(): void
    {
        $orderColumnName = $this->determineOrderColumnName();

        $this->$orderColumnName = $this->getLowestOrderNumber() - 1;
    }
}
