<?php

if (!function_exists('setting')) {
    function setting($key, $default = null)
    {
        return \App\Models\Setting::get($key, $default);
    }
}

if (!function_exists('formatPhone')) {
    function formatPhone($phone)
    {
        // Format: 6281219752227 -> 0812-1975-2227
        if (str_starts_with($phone, '62')) {
            $phone = '0' . substr($phone, 2);
        }
        return preg_replace('/(\d{4})(\d{4})(\d{4})/', '$1-$2-$3', $phone);
    }
}
