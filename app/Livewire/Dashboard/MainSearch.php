<?php

namespace App\Livewire\Dashboard;

use Livewire\Component;
use Spatie\Searchable\Search;

class MainSearch extends Component
{
    public string $search_bar = '';

    public function render()
    {
        return view('livewire.dashboard.main-search', [
            'searchResults' =>  $this->search()
        ]);
    }

    protected function search()
    {
        if (!$this->search_bar) {
            return null;
        }
        
        return  app(Search::class)
        ->registerAspect(\App\Aspect\ClientAspect::class)
        ->registerAspect(\App\Aspect\OrderAspect::class)
        ->registerAspect(\App\Aspect\SubscriptionAspect::class)
        ->registerAspect(\App\Aspect\BookingAspect::class)
        ->search($this->search_bar);
    }
}
