<?php

use Carbon\Carbon;
use Illuminate\Support\Collection;

if (!function_exists('convertMinutesToTime')) {
    function convertMinutesToTime($minutes): string
    {
        $seconds = $minutes * 60; // Convert minutes to total seconds
        $hours   = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $seconds = $seconds % 60;

        return sprintf("%02d:%02d:%02d", $hours, $minutes, $seconds);
    }
}

if (!function_exists('convertSecondsToTime')) {
    function convertSecondsToTime($seconds): string
    {
        $hours   = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $seconds = $seconds % 60;

        return sprintf("%d:%02d:%02d", $hours, $minutes, $seconds);
    }
}
if (!function_exists('convertTimeToSeconds')) {
    function convertTimeToSeconds($time): int
    {
        $timeParts = explode(':', $time);
        if (count($timeParts) == 3) {
            // If the time format is HH:MM:SS
            list($hours, $minutes, $seconds) = $timeParts;
        } elseif (count($timeParts) == 2) {
            // If the time format is MM:SS
            list($minutes, $seconds) = $timeParts;
            $hours = 0;
        } else {
            return 0; // Invalid format
        }

        return ($hours * 3600) + ($minutes * 60) + (int)$seconds;
    }
}
if (!function_exists('formatDuration')) {
    function formatDuration($seconds): string
    {
        $hours   = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);

        $formatted = '';
        if ($hours > 0) {
            $formatted .= $hours . 'h ';
        }
        if ($minutes > 0 || $hours == 0) {
            $formatted .= $minutes . 'm';
        }

        return trim($formatted);
    }
}
