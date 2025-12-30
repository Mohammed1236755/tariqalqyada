<?php

namespace App\Settings;

use Spatie\LaravelSettings\Settings;

class VacationSettings extends Settings
{
    public null|array $structure;

    public int $inputs_count;

    public function getStructure()
    {
        return static::formatStructure($this->structure, $this->inputs_count);
    }

    public static function formatStructure(array $payload, $inputs_count)
    {
        $locale = app()->getLocale();

        $fallbackLocale = 'ar';

        foreach ($payload as $index => $item) {

            $item = static::localizeItem($item, $locale, $fallbackLocale);

            if (!empty($item['options'])) {
                foreach ($item['options'] as $key => $option) {
                    $item['options'][$key] = static::localizeContent($option, $locale, $fallbackLocale);
                }
            }

            $payload[$index] = $item;
        }

        return collect($payload)
            ->chunk($inputs_count)
            ->map(function ($group) {
                return collect($group)->map(function ($item, $key) {
                    if (!isset($item['id'])) {
                        return array_merge($item, ['id' => $key]);
                    }
                    return $item;
                })
                    ->values()
                    ->toArray();
            })
            ->toArray();
    }

    private static function localizeItem(array $item, string $locale, string $fallbackLocale): array
    {
        foreach (['label', 'placeholder'] as $field) {
            if (isset($item[$field])) {
                $item[$field] = $item[$field][$locale] ?? $item[$field][$fallbackLocale] ?? null;
            }
        }
        return $item;
    }

    private static function localizeContent(array $content, string $locale, string $fallbackLocale): array
    {
        if (isset($content['content'])) {
            $content['content'] = $content['content'][$locale] ?? $content['content'][$fallbackLocale] ?? null;
        }
        return $content;
    }

    public static function group(): string
    {
        return 'vacation';
    }
}
