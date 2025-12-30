<?php

namespace App\Classes;


class VacationInput
{
    public int $id;

    public array $label;

    public array $placeholder;

    public bool $required = false;

    public string $keyboard;

    public string $type;

    /** @var VacationOption[] */
    public array $options;

    public function __construct()
    {
        $this->type     = static::TEXT;
        $this->keyboard = static::NUMBERS_LETTERS;
    }

    // Types
    public const TEXT = 'text';
    public const TEXTAREA = 'textarea';
    public const SELECT = 'select';
    public const DATE = 'date';
    public const FILE = 'file';
    public const FILES = 'files';

    // Keybord types
    public const NUMBERS = 'numbers';
    public const NUMBERS_LETTERS = 'numbers_letters';
    public const NONE = 'none';

    /** Methods */

    public function setLabel(array $label): VacationInput
    {
        $this->label = $label;

        return $this;
    }

    public function setPlaceholder(array $placeholder): VacationInput
    {
        if (in_array($this->type, [static::FILE, static::FILES])) {
            unset($this->placeholder);
            return $this;
        }
        $this->placeholder = $placeholder;

        return $this;
    }

    public function required(bool $required = true): VacationInput
    {
        $this->required = $required;

        return $this;
    }

    public function setKeyboard(string $keyboard): VacationInput
    {
        $this->keyboard = $keyboard;

        return $this;
    }

    public function setType(string $type): VacationInput
    {
        $this->type = $type;

        if (in_array($type, [static::SELECT, static::DATE, static::FILE, static::FILES])) {
            $this->setKeyboard(static::NONE);
        }

        if (!in_array($type, [static::SELECT])) {
            unset($this->options);
        }

        if (in_array($type, [static::FILE, static::FILES])) {
            unset($this->placeholder);
        }

        return $this;
    }

    public function setOptions(array $options)
    {
        $this->options = $options;

        return $this;
    }

    public function setId(int $id)
    {
        $this->id = $id;
    }

    public function addOption(VacationOption $option)
    {
        array_push($this->options, $option);
    }

    public function setAttributes(array $input)
    {
        if (isset($input['label'])) {
            $this->setLabel($input['label']);
        }

        if (isset($input['placeholder'])) {
            $this->setPlaceholder($input['placeholder']);
        }

        if (isset($input['required'])) {
            $this->required($input['required']);
        }

        if (isset($input['keyboard'])) {
            $this->setKeyboard($input['keyboard']);
        }

        if (isset($input['type'])) {
            $this->setType($input['type']);
        }

        if (isset($input['options'])) {
            $this->setOptions($input['options']);
        }

        if (isset($input['id'])) {
            $this->setId($input['id']);
        }

        if (isset($input['only_numbers']) and (bool)$input['only_numbers']) {
            $this->setKeyboard(static::NUMBERS);
        }

        return $this;
    }

    public static function make(): VacationInput
    {
        return new VacationInput;
    }
}
