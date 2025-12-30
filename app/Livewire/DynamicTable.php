<?php

namespace App\Livewire;

use Livewire\Component;

class DynamicTable extends Component
{
    public $tableHeaders;
    public $tableData;
    public $rowActions;
    public $title;
    public $moreLink;

    // public function __construct($tableHeaders, $tableData, $rowActions, $title = null, $moreLink = null)
    // {
    //     $this->tableHeaders = $tableHeaders;
    //     $this->tableData = $tableData;
    //     $this->rowActions = $rowActions;
    //     $this->title = $title;
    //     $this->moreLink = $moreLink;
    // }

    public function render()
    {
        return view('livewire.dynamic-table');
    }
}
