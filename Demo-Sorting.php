<?php

class DemoSorting
{
    // Binary Search
    public static function binarySearch(array $arr, int $target): int
    {
        $left = 0;
        $right = count($arr) - 1;

        while ($left <= $right) {
            $mid = $left + intdiv($right - $left, 2);

            if ($arr[$mid] === $target) {
                return $mid;
            }

            if ($arr[$mid] < $target) {
                $left = $mid + 1;
            } else {
                $right = $mid - 1;
            }
        }

        return -1;
    }

    // 1. Bubble Sort
    public static function bubbleSortAsc(array &$arr): void
    {
        $n = count($arr);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($arr[$j] > $arr[$j + 1]) { //changed here
                    $temp = $arr[$j];
                    $arr[$j] = $arr[$j + 1];
                    $arr[$j + 1] = $temp;
                }
            }
        }
        echo "Sort Asc: " . implode(", ", $arr) . PHP_EOL;
    }

    public static function bubbleSortDesc(array &$arr): void
    {
        $n = count($arr);
        for ($i = 0; $i < $n - 1; $i++) {
            for ($j = 0; $j < $n - $i - 1; $j++) {
                if ($arr[$j] < $arr[$j + 1]) { //changed here
                    $temp = $arr[$j];
                    $arr[$j] = $arr[$j + 1];
                    $arr[$j + 1] = $temp;
                }
            }
        }
        echo "Sort Desc: " . implode(", ", $arr) . PHP_EOL;
    }

    // 2. Quick Sort
    public static function quickSortAsc(array &$arr, int $low, int $high): void
    {
        if ($low < $high) {
            $pi = self::partitionAsc($arr, $low, $high);
            self::quickSortAsc($arr, $low, $pi - 1);
            self::quickSortAsc($arr, $pi + 1, $high);
        }
    }

    private static function partitionAsc(array &$arr, int $low, int $high): int
    {
        $pivot = $arr[$high];
        $i = $low - 1;

        for ($j = $low; $j < $high; $j++) {
            if ($arr[$j] < $pivot) {
                $i++;
                $temp = $arr[$i];
                $arr[$i] = $arr[$j];
                $arr[$j] = $temp;
            }
        }

        $temp = $arr[$i + 1];
        $arr[$i + 1] = $arr[$high];
        $arr[$high] = $temp;

        return $i + 1;
    }

    public static function quickSortDesc(array &$arr, int $low, int $high): void
    {
        if ($low < $high) {
            $pi = self::partitionDesc($arr, $low, $high);
            self::quickSortDesc($arr, $low, $pi - 1);
            self::quickSortDesc($arr, $pi + 1, $high);
        }
    }

    private static function partitionDesc(array &$arr, int $low, int $high): int
    {
        $pivot = $arr[$high];
        $i = $low - 1;

        for ($j = $low; $j < $high; $j++) {
            if ($arr[$j] > $pivot) {
                $i++;
                $temp = $arr[$i];
                $arr[$i] = $arr[$j];
                $arr[$j] = $temp;
            }
        }

        $temp = $arr[$i + 1];
        $arr[$i + 1] = $arr[$high];
        $arr[$high] = $temp;

        return $i + 1;
    }

    // 3. Merge Sort
    public static function mergeSortAsc(array &$arr, int $left, int $right): void
    {
        if ($left < $right) {
            $mid = $left + intdiv($right - $left, 2);
            self::mergeSortAsc($arr, $left, $mid);
            self::mergeSortAsc($arr, $mid + 1, $right);
            self::mergeAsc($arr, $left, $mid, $right);
        }
    }

    private static function mergeAsc(array &$arr, int $left, int $mid, int $right): void
    {
        $n1 = $mid - $left + 1;
        $n2 = $right - $mid;

        $L = array_slice($arr, $left, $n1);
        $R = array_slice($arr, $mid + 1, $n2);

        $i = 0;
        $j = 0;
        $k = $left;

        while ($i < $n1 && $j < $n2) {
            if ($L[$i] <= $R[$j]) {
                $arr[$k++] = $L[$i++];
            } else {
                $arr[$k++] = $R[$j++];
            }
        }

        while ($i < $n1) {
            $arr[$k++] = $L[$i++];
        }

        while ($j < $n2) {
            $arr[$k++] = $R[$j++];
        }
    }

    public static function mergeSortDesc(array &$arr, int $left, int $right): void
    {
        if ($left < $right) {
            $mid = $left + intdiv($right - $left, 2);
            self::mergeSortDesc($arr, $left, $mid);
            self::mergeSortDesc($arr, $mid + 1, $right);
            self::mergeDesc($arr, $left, $mid, $right);
        }
    }

    private static function mergeDesc(array &$arr, int $left, int $mid, int $right): void
    {
        $n1 = $mid - $left + 1;
        $n2 = $right - $mid;

        $L = array_slice($arr, $left, $n1);
        $R = array_slice($arr, $mid + 1, $n2);

        $i = 0;
        $j = 0;
        $k = $left;

        while ($i < $n1 && $j < $n2) {
            if ($L[$i] >= $R[$j]) {
                $arr[$k++] = $L[$i++];
            } else {
                $arr[$k++] = $R[$j++];
            }
        }

        while ($i < $n1) {
            $arr[$k++] = $L[$i++];
        }

        while ($j < $n2) {
            $arr[$k++] = $R[$j++];
        }
    }

    // 4. Insertion Sort
    public static function insertionSortAsc(array &$arr): void
    {
        $n = count($arr);
        for ($i = 1; $i < $n; $i++) {
            $key = $arr[$i];
            $j = $i - 1;

            while ($j >= 0 && $arr[$j] > $key) {
                $arr[$j + 1] = $arr[$j];
                $j--;
            }
            $arr[$j + 1] = $key;
        }
        echo "Sort Asc: " . implode(", ", $arr) . PHP_EOL;
    }

    public static function insertionSortDesc(array &$arr): void
    {
        $n = count($arr);
        for ($i = 1; $i < $n; $i++) {
            $key = $arr[$i];
            $j = $i - 1;

            while ($j >= 0 && $arr[$j] < $key) {
                $arr[$j + 1] = $arr[$j];
                $j--;
            }
            $arr[$j + 1] = $key;
        }
        echo "Sort Desc: " . implode(", ", $arr) . PHP_EOL;
    }

    // 5. Selection Sort
    public static function selectionSortAsc(array &$arr): void
    {
        $n = count($arr);
        for ($i = 0; $i < $n - 1; $i++) {
            $minIdx = $i;
            for ($j = $i + 1; $j < $n; $j++) {
                if ($arr[$j] < $arr[$minIdx]) {
                    $minIdx = $j;
                }
            }

            $temp = $arr[$minIdx];
            $arr[$minIdx] = $arr[$i];
            $arr[$i] = $temp;
        }
        echo "Sort Asc: " . implode(", ", $arr) . PHP_EOL;
    }

    public static function selectionSortDesc(array &$arr): void
    {
        $n = count($arr);
        for ($i = 0; $i < $n - 1; $i++) {
            $maxIdx = $i;
            for ($j = $i + 1; $j < $n; $j++) {
                if ($arr[$j] > $arr[$maxIdx]) {
                    $maxIdx = $j;
                }
            }

            $temp = $arr[$maxIdx];
            $arr[$maxIdx] = $arr[$i];
            $arr[$i] = $temp;
        }
        echo "Sort Desc: " . implode(", ", $arr) . PHP_EOL;
    }
}