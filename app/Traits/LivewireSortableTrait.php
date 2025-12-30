<?php

namespace App\Traits;

trait LivewireSortableTrait
{
    public function updateOrder($items)
    {
        $values = collect($items)->pluck('value');

        $orders =  $this->classModel::whereIn('id', $values)->select('order')->pluck('order')->sort()->values()->toArray();

        foreach ($items as $index => $item) {
            $this->classModel::find($item['value'])->update([
                'order' => $orders[$index]  
            ]);
        }

        $this->dispatch('success', message: __('Updated Successfully'));
    }
}
