<?php

use Illuminate\Support\Str;

if (!function_exists('json')) {
    function json($data)
    {
        return json_encode($data);
    }
}

if (!function_exists('lang')) {
    function lang()
    {
        return app()->getLocale();
    }
}

if (!function_exists('localized')) {
    function localized($property)
    {
        return $property . '_' . app()->getLocale();
    }
}

if (!function_exists('slug')) {
    function slug($string, $separator = '-')
    {

        if (is_null($string)) {
            return "";
        }

        $string = trim($string);

        $string = mb_strtolower($string, "UTF-8");

        $string = preg_replace("/[^a-z0-9_\sءاأإآؤئبتثجحخدذرزسشصضطظعغفقكلمنهويةى]#u/", "", $string);

        $string = preg_replace("/[\s-]+/", " ", $string);

        $string = preg_replace("/[\s_]/", $separator, $string);

        return $string;
    }
}

if (!function_exists('tags')){
    function tags($data) {
        // create tags
        $tags = "";
        $tagsToArray = json_decode($data);
        foreach ($tagsToArray as $key => $tag) {

            if ($key + 1 !== count($tagsToArray)) {
                $tags .= $tag->value . ',';
            } else {
                $tags .= $tag->value;
            }
        }

        return $tags;
    }
}

if(!function_exists('image_upload')) {

    function image_upload($upload , $folder) {
        $file = $upload;

        $extension = $file->getClientOriginalExtension();

        $fileName = Str::random() . ".{$extension}";

        $currentYear = date('Y');

        $currentMonth = date('M');

        $file->storeAs("public/uploads/{$currentYear}/{$currentMonth}/{$folder}", $fileName);

        return "/uploads/{$currentYear}/{$currentMonth}/{$folder}/{$fileName}";
    }
}
