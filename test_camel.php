<?php
namespace App\Helpers;

class Str {
    public static function camel(string $value): string
    {
        return str_replace(' ', '', ucwords(str_replace(['-', '_'], ' ', $value)));
    }
}

// Test the conversion
echo "Input: tg_messages\n";
echo "Output: " . Str::camel('tg_messages') . "Command\n";
echo "Expected: TgMessagesCommand\n";
