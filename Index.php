<?php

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
$arr1 = [64, 34, 25, 12, 22, 11, 90];
DemoSorting::bubbleSortAsc($arr1);
$arr1 = [64, 34, 25, 12, 22, 11, 90];
DemoSorting::bubbleSortDesc($arr1);

$arr2 = [64, 34, 25, 12, 22, 11, 90];
DemoSorting::quickSortAsc($arr2, 0, count($arr2) - 1);
echo "Sort Asc: " . implode(", ", $arr2) . PHP_EOL;
$arr2 = [64, 34, 25, 12, 22, 11, 90];
DemoSorting::quickSortDesc($arr2, 0, count($arr2) - 1);
echo "Sort Desc: " . implode(", ", $arr2) . PHP_EOL;

$arr3 = [64, 34, 25, 12, 22, 11, 90];
DemoSorting::mergeSortAsc($arr3, 0, count($arr3) - 1);
echo "Sort Asc: " . implode(", ", $arr3) . PHP_EOL;
$arr3 = [64, 34, 25, 12, 22, 11, 90];
DemoSorting::mergeSortDesc($arr3, 0, count($arr3) - 1);
echo "Sort Desc: " . implode(", ", $arr3) . PHP_EOL;

$arr4 = [64, 34, 25, 12, 22, 11, 90];
DemoSorting::insertionSortAsc($arr4);
$arr4 = [64, 34, 25, 12, 22, 11, 90];
DemoSorting::insertionSortDesc($arr4);

$arr5 = [64, 34, 25, 12, 22, 11, 90];
DemoSorting::selectionSortAsc($arr5);
$arr5 = [64, 34, 25, 12, 22, 11, 90];
DemoSorting::selectionSortDesc($arr5);

echo PHP_EOL;

// Demo 6: OOP
// DemoOOP::run();
// echo PHP_EOL;

// Demo 7: Menu Login
// DemoExampleApp::run();