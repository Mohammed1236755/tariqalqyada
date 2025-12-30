<?php

namespace App\Traits;

trait WithTranslate
{
    public function updateAttribute($value, $name)
    {
        if ($this->$name || $this->$name == null) {
            $this->$name = $value;
        }
    }

    public function getListeners()
    {
        return $this->listeners + [
            'updateAttribute',
        ];
    }

    public function sendErrors(array $attributes = [])
    {

        $errors = $this->getErrorBag()->getMessages();

        if (!count($attributes)) {
            $attributes = (new $this->classModel)->translatable;
        }

        $filteredErrors = [];

        // Loop through the errors array
        foreach ($errors as $key => $value) {
            // Check if any attribute name is a prefix of the key
            if ($attributes) {

                foreach ($attributes as $attribute) {
                    if (strpos($key, $attribute) === 0) {
                        // Add the matching key and value to the filtered array
                        $filteredErrors[$key] = $value;
                        break; // Stop the inner loop if a match is found
                    }
                }
            }
        }

        if (count($this->getErrorBag()->getMessages())) {
            $this->dispatch('send-errors', $filteredErrors);
        };
    }
}
