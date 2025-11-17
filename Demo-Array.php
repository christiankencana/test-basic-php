<?php

class DemoArray
{
    // 1. Find duplicate numbers
    public static function findDuplicates(array $arr): array
    {
        $counts = array_count_values($arr);
        return array_keys(array_filter($counts, fn($count) => $count > 1));
    }

    // 2. Two Sum Problem
    public static function twoSum(array $nums, int $target): ?array
    {
        $dict = [];
        
        foreach ($nums as $i => $num) {
            $complement = $target - $num;
            if (isset($dict[$complement])) {
                return [$dict[$complement], $i];
            }
            $dict[$num] = $i;
        }
        
        return null;
    }

    // 3. Find missing number (1 to n)
    public static function findMissingNumber(array $arr, int $n): int
    {
        $expectedSum = $n * ($n + 1) / 2;
        $actualSum = array_sum($arr);
        return $expectedSum - $actualSum;
    }

    // 4. Rotate array
    public static function rotateArray(array &$arr, int $k): void
    {
        $k = $k % count($arr);
        self::reverse($arr, 0, count($arr) - 1);
        self::reverse($arr, 0, $k - 1);
        self::reverse($arr, $k, count($arr) - 1);
    }

    private static function reverse(array &$arr, int $start, int $end): void
    {
        while ($start < $end) {
            $temp = $arr[$start];
            $arr[$start] = $arr[$end];
            $arr[$end] = $temp;
            $start++;
            $end--;
        }
    }

    // 5. Maximum subarray sum (Kadane's Algorithm)
    public static function maxSubarraySum(array $arr): int
    {
        $maxSoFar = $arr[0];
        $maxEndingHere = $arr[0];

        for ($i = 1; $i < count($arr); $i++) {
            $maxEndingHere = max($arr[$i], $maxEndingHere + $arr[$i]);
            $maxSoFar = max($maxSoFar, $maxEndingHere);
        }

        return $maxSoFar;
    }
}