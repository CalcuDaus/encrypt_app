<?php

if (!function_exists('url')) {
    function url(string $path = '/'): string
    {
        $path = '/' . ltrim($path, '/');
        $base = defined('BASE_URL') ? BASE_URL : '';
        
        if ($path === '/') {
            return $base ? $base . '/index.php?r=/' : '/index.php?r=/';
        }
        
        return $base . '/index.php?r=' . $path;
    }
}
