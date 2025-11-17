<?php

class DemoString
{
    // 1. Reverse string tanpa built-in function
    public static function reverseString(string $input): string
    {
        if (empty($input)) return $input;
        
        $chars = str_split($input);
        $left = 0;
        $right = count($chars) - 1;
        
        while ($left < $right) {
            $temp = $chars[$left];
            $chars[$left] = $chars[$right];
            $chars[$right] = $temp;
            $left++;
            $right--;
        }
        
        return implode('', $chars);
    }

    // 2. Check palindrome
    public static function isPalindrome(string $input): bool
    {
        if (empty($input)) return false;
        
        $input = strtolower(str_replace(' ', '', $input));
        return $input === self::reverseString($input);
    }

    // 3. Count vowels
    public static function countVowels(string $input): int
    {
        if (empty($input)) return 0;
        
        $vowels = ['a', 'i', 'u', 'e', 'o'];
        $count = 0;
        
        foreach (str_split(strtolower($input)) as $char) {
            if (in_array($char, $vowels)) {
                $count++;
            }
        }
        
        return $count;
    }

    // 4. First non-repeating character
    public static function firstNonRepeatingChar(string $input): ?string
    {
        if (empty($input)) return null;
        
        $charCount = array_count_values(str_split($input));
        
        foreach (str_split($input) as $char) {
            if ($charCount[$char] === 1) {
                return $char;
            }
        }
        
        return null;
    }
}