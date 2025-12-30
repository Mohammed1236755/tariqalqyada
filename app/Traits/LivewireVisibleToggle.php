<?php

namespace App\Traits;

use Spatie\ResponseCache\Facades\ResponseCache;

trait LivewireVisibleToggle
{
    public bool $visibility;

    public function setVisible(bool $visible = false)
    {
        $this->isModelsSelected();

        $this->visibility = $visible;
    }

    public function confirmAction()
    {
        $this->classModel::whereIn('id', $this->models)
            ->update([
                ($this->visibleField ?? 'visible')  => $this->visibility
            ]);


        if (property_exists($this->classModel, 'CACHE_TAGS')) {

            ResponseCache::clear($this->classModel::getTags());
        }


        $this->reset('models');

        $this->selectAll = false;

        $this->dispatch('success', message: __(key: 'The operation was completed successfully'));
    }
}
