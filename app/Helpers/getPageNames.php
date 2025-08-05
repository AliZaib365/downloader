<?php

use App\Models\PagePermission;

/**
 * Get the names of all pages from the PagePermission model.
 *
 * @return array
 */

function getPageNames()
{
    // Fetch all page names from the PagePermission model
    $pageNames = PagePermission::where('view_permission', 1)->pluck('page_name')->toArray();

    // Return the array of page names
    return $pageNames;
}

function arrayToString()
{
    $array = getPageNames();
    if (is_array($array)) {

        // Capitalize the first character of each element
        $array = array_map(function ($name) {
            return ucfirst($name);
        }, $array);

        $names = implode(', ', $array);
        if (count($array) > 1) {
            $lastElement = array_pop($array);
            $names = implode(', ', $array) . ' and ' . $lastElement;
        }
        return $names;
    }
}

function getImageName($pageName)
{
    $imagesName = [
        'youtube' => 'youtube_1.webp',
        'tiktok' => 'tiktok--v1_1.webp',
        'facebook' => 'facebook.webp',
        'instagram' => 'instagram-new.webp',
        'twitter' => 'twitter-main.webp',
        'universal' => 'universal.webp',
    ];

    return $imagesName[$pageName] ?? 'default.webp';
}
