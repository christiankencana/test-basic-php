<?php
// filepath: index.php

// Autoload classes
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/' . $class . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// Demo 1: Basic
// DemoBasic::run();
// echo PHP_EOL;

// Demo 2: Pattern
// DemoPattern::printAscending(3);
// echo PHP_EOL;
// DemoPattern::printDescending(3);
// echo PHP_EOL;

// Demo 3: String
// echo "Word - Reverse: " . DemoString::reverseString("hello") . PHP_EOL;
// echo "Word - Palindrome: " . (DemoString::isPalindrome("madam") ? 'true' : 'false') . PHP_EOL;
// echo "Word - Vowels: " . DemoString::countVowels("programming") . PHP_EOL;
// echo PHP_EOL;

// Demo 4: Array
// $nums = [2, 7, 11, 15];
// $result = DemoArray::twoSum($nums, 9);
// echo "Two Sum indices: [" . implode(", ", $result) . "]" . PHP_EOL;
// echo PHP_EOL;
// $arr = [-2, 1, -3, 4, -1, 2, 1, -5, 4];
// echo "Max subarray sum: " . DemoArray::maxSubarraySum($arr) . PHP_EOL;
// echo PHP_EOL;

// Demo 5: Sorting
// $arr1 = [64, 34, 25, 12, 22, 11, 90];
// DemoSorting::bubbleSortAsc($arr1);
// echo "Sort Asc: " . implode(", ", $arr1) . PHP_EOL;
// echo PHP_EOL;

// Demo 6: OOP
// DemoOOP::run();
// echo PHP_EOL;

// Demo 7: Menu Login
DemoExampleApp::run();