<?php

namespace App\Livewire\Attributes;

use Livewire\Features\SupportPageComponents\BaseTitle;

#[\Attribute]
class TranslatedTitle extends BaseTitle
{
    function __construct(
        public $content,
    ) {
        $this->content = __($this->content);
    }
}
