<?php

if (!function_exists('zmw')) {
    function zmw(float $amount): string
    {
        return 'ZMW ' . number_format($amount, 2);
    }
}
