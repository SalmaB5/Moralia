<?php

namespace App\Services;

class ContentService
{
    private static $content;

    public static function getContent()
    {
        if (!self::$content) {
            $jsonPath = storage_path('app/content.json');
            self::$content = json_decode(file_get_contents($jsonPath), true);
        }

        return self::$content;
    }

    public static function getCategory($category)
    {
        $content = self::getContent();
        return $content[$category] ?? [];
    }

    public static function getItem($category, $id)
    {
        $items = self::getCategory($category);
        return collect($items)->firstWhere('id', $id);
    }
}