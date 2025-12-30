<?php

namespace App\Classes;

class VacationOption
{
    public array $content;

    public null|string $image;

    public function setContent(array $content = ['ar' => '', 'en' => ''])
    {
        $this->content = $content;

        return $this;
    }

    public function setImage(string $image)
    {
        $this->image = $image;
    }

    public function toArray()
    {
        return get_object_vars($this);
    }

    public static function make(): VacationOption
    {
        return new static;
    }
}
