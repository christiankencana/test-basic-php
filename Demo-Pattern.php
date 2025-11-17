<?php

class DemoPattern
{
    // Pola naik
    public static function printAscending(int $n): void
    {
        for ($i = 1; $i <= $n; $i++) {
            echo str_repeat('+', $i) . PHP_EOL;
        }
    }

    // Pola turun
    public static function printDescending(int $n): void
    {
        for ($i = $n; $i >= 1; $i--) {
            echo str_repeat('+', $i) . PHP_EOL;
        }
    }
}