<?php

namespace App\Utils;

class Parser
{
    public static function parse(): string {
        return $_POST['html'] ?? '';
    }
}