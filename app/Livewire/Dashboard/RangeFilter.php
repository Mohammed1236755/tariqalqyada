<?php

namespace App\Livewire\Dashboard;

use App\Traits\DateFilter;
use Livewire\Component;

class RangeFilter extends Component
{
    use DateFilter;
    
    public function render()
    {
        return view('livewire.dashboard.range-filter');
    }
}
