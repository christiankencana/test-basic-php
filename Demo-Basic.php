<?php

class Person
{
    public string $name;
    public int $age;
    
    public function __construct(string $name = '', int $age = 0)
    {
        $this->name = $name;
        $this->age = $age;
    }
}

class DemoBasic
{
    public static function run(): void
    {
        //  Example using the Person class
        // $p = new Person("Andi", 25);
        // echo "{$p->name}, umur {$p->age}" . PHP_EOL;

        echo "=== DEMO BASIC PROGRAMMING ===" . PHP_EOL . "\n";
        
        self::demoVariablesAndDataTypes();
        // self::demoArithmetic();
        // self::demoLogical();
        // self::demoComparison();
        // self::demoConditional();
        // self::demoLoops();
        // self::demoArrays();
        // self::demoFunctions();
        // self::demoOOP();
    }
    
    // 1. Variables & Data Types
    private static function demoVariablesAndDataTypes(): void
    {
        echo "1. VARIABLES & DATA TYPES" . PHP_EOL;
        echo str_repeat("-", 40) . PHP_EOL;
        
        // Integer
        $age = 25;
        echo "Integer: age = $age" . PHP_EOL;
        
        // Float/Double
        $price = 19.99;
        echo "Float: price = $price" . PHP_EOL;
        
        // String
        $name = "John Doe";
        echo "String: name = $name" . PHP_EOL;
        
        // Boolean
        $isActive = true;
        echo "Boolean: isActive = " . ($isActive ? 'true' : 'false') . PHP_EOL;
        
        // Null
        $nothing = null;
        echo "Null: nothing = " . ($nothing ?? 'null') . PHP_EOL;
        
        echo PHP_EOL;
    }
    
    // 2. Arithmetic Operations
    private static function demoArithmetic(): void
    {
        echo "2. ARITHMETIC OPERATIONS" . PHP_EOL;
        echo str_repeat("-", 40) . PHP_EOL;
        
        $a = 10;
        $b = 3;
        
        echo "a = $a, b = $b" . PHP_EOL;
        echo "Addition (a + b): " . ($a + $b) . PHP_EOL;
        echo "Subtraction (a - b): " . ($a - $b) . PHP_EOL;
        echo "Multiplication (a * b): " . ($a * $b) . PHP_EOL;
        echo "Division (a / b): " . ($a / $b) . PHP_EOL;
        echo "Modulus (a % b): " . ($a % $b) . PHP_EOL;
        echo "Exponentiation (a ** b): " . ($a ** $b) . PHP_EOL;
        
        // Increment & Decrement
        $c = 5;
        echo "Original c = $c" . PHP_EOL;
        echo "Pre-increment (++c): " . (++$c) . PHP_EOL;
        echo "Post-increment (c++): " . ($c++) . PHP_EOL;
        echo "After post-increment c = $c" . PHP_EOL;
        
        echo PHP_EOL;
    }
    
    // 3. Logical Operations
    private static function demoLogical(): void
    {
        echo "3. LOGICAL OPERATIONS" . PHP_EOL;
        echo str_repeat("-", 40) . PHP_EOL;
        
        $x = true;
        $y = false;
        
        echo "x = " . ($x ? 'true' : 'false') . ", y = " . ($y ? 'true' : 'false') . PHP_EOL;
        echo "AND (x && y): " . (($x && $y) ? 'true' : 'false') . PHP_EOL;
        echo "OR (x || y): " . (($x || $y) ? 'true' : 'false') . PHP_EOL;
        echo "NOT (!x): " . ((!$x) ? 'true' : 'false') . PHP_EOL;
        echo "XOR (x xor y): " . (($x xor $y) ? 'true' : 'false') . PHP_EOL;
        
        echo PHP_EOL;
    }
    
    // 4. Comparison Operations
    private static function demoComparison(): void
    {
        echo "4. COMPARISON OPERATIONS" . PHP_EOL;
        echo str_repeat("-", 40) . PHP_EOL;
        
        $a = 10;
        $b = 5;
        $c = "10";
        
        echo "a = $a, b = $b, c = '$c'" . PHP_EOL;
        echo "Equal (a == c): " . (($a == $c) ? 'true' : 'false') . PHP_EOL;
        echo "Identical (a === c): " . (($a === $c) ? 'true' : 'false') . PHP_EOL;
        echo "Not equal (a != b): " . (($a != $b) ? 'true' : 'false') . PHP_EOL;
        echo "Not identical (a !== c): " . (($a !== $c) ? 'true' : 'false') . PHP_EOL;
        echo "Greater than (a > b): " . (($a > $b) ? 'true' : 'false') . PHP_EOL;
        echo "Less than (a < b): " . (($a < $b) ? 'true' : 'false') . PHP_EOL;
        echo "Greater or equal (a >= b): " . (($a >= $b) ? 'true' : 'false') . PHP_EOL;
        echo "Less or equal (a <= b): " . (($a <= $b) ? 'true' : 'false') . PHP_EOL;
        
        echo PHP_EOL;
    }
    
    // 5. Conditional Statements
    private static function demoConditional(): void
    {
        echo "5. CONDITIONAL STATEMENTS" . PHP_EOL;
        echo str_repeat("-", 40) . PHP_EOL;
        
        // If-Else
        $score = 85;
        echo "Score: $score" . PHP_EOL;
        
        if ($score >= 90) {
            echo "Grade: A (Excellent)" . PHP_EOL;
        } elseif ($score >= 80) {
            echo "Grade: B (Good)" . PHP_EOL;
        } elseif ($score >= 70) {
            echo "Grade: C (Average)" . PHP_EOL;
        } elseif ($score >= 60) {
            echo "Grade: D (Below Average)" . PHP_EOL;
        } else {
            echo "Grade: F (Fail)" . PHP_EOL;
        }
        
        // Switch-Case
        $day = 3;
        echo "Day number: $day" . PHP_EOL;
        echo "Day name: ";
        
        switch ($day) {
            case 1:
                echo "Monday";
                break;
            case 2:
                echo "Tuesday";
                break;
            case 3:
                echo "Wednesday";
                break;
            case 4:
                echo "Thursday";
                break;
            case 5:
                echo "Friday";
                break;
            case 6:
                echo "Saturday";
                break;
            case 7:
                echo "Sunday";
                break;
            default:
                echo "Invalid day";
        }
        echo PHP_EOL;
        
        // Ternary Operator
        $age = 20;
        $status = ($age >= 18) ? "Adult" : "Minor";
        echo "Age: $age, Status: $status" . PHP_EOL;
        
        echo PHP_EOL;
    }
    
    // 6. Loop Statements
    private static function demoLoops(): void
    {
        echo "6. LOOP STATEMENTS" . PHP_EOL;
        echo str_repeat("-", 40) . PHP_EOL;
        
        // For Loop
        echo "For loop (1 to 5): ";
        for ($i = 1; $i <= 5; $i++) {
            echo "$i ";
        }
        echo PHP_EOL;
        
        // While Loop
        echo "While loop (1 to 5): ";
        $j = 1;
        while ($j <= 5) {
            echo "$j ";
            $j++;
        }
        echo PHP_EOL;
        
        // Do-While Loop
        echo "Do-While loop (1 to 5): ";
        $k = 1;
        do {
            echo "$k ";
            $k++;
        } while ($k <= 5);
        echo PHP_EOL;
        
        // Foreach Loop
        echo "Foreach loop: ";
        $colors = ["Red", "Green", "Blue"];
        foreach ($colors as $color) {
            echo "$color ";
        }
        echo PHP_EOL;
        
        // Break and Continue
        echo "Loop with break at 3: ";
        for ($i = 1; $i <= 5; $i++) {
            if ($i == 3) break;
            echo "$i ";
        }
        echo PHP_EOL;
        
        echo "Loop with continue at 3: ";
        for ($i = 1; $i <= 5; $i++) {
            if ($i == 3) continue;
            echo "$i ";
        }
        echo PHP_EOL;
        
        // Nested Loop
        echo "Nested loop (multiplication table 2x2):" . PHP_EOL;
        for ($i = 1; $i <= 2; $i++) {
            for ($j = 1; $j <= 2; $j++) {
                echo "$i x $j = " . ($i * $j) . "  ";
            }
            echo PHP_EOL;
        }
        
        echo PHP_EOL;
    }
    
    // 7. Arrays
    private static function demoArrays(): void
    {
        echo "7. ARRAYS" . PHP_EOL;
        echo str_repeat("-", 40) . PHP_EOL;
        
        // Indexed Array
        $numbers = [1, 2, 3, 4, 5];
        echo "Indexed array: " . implode(", ", $numbers) . PHP_EOL;
        echo "First element: " . $numbers[0] . PHP_EOL;
        echo "Array length: " . count($numbers) . PHP_EOL;
        
        // Associative Array
        $person = [
            "name" => "John",
            "age" => 30,
            "city" => "Jakarta"
        ];
        echo "Associative array:" . PHP_EOL;
        foreach ($person as $key => $value) {
            echo "  $key: $value" . PHP_EOL;
        }
        
        // Multi-dimensional Array
        $matrix = [
            [1, 2, 3],
            [4, 5, 6],
            [7, 8, 9]
        ];
        echo "Multi-dimensional array:" . PHP_EOL;
        foreach ($matrix as $row) {
            echo "  " . implode(" ", $row) . PHP_EOL;
        }
        
        // Array Functions
        $fruits = ["Apple", "Banana", "Orange"];
        echo "Original fruits: " . implode(", ", $fruits) . PHP_EOL;
        
        array_push($fruits, "Mango");
        echo "After push: " . implode(", ", $fruits) . PHP_EOL;
        
        $lastFruit = array_pop($fruits);
        echo "After pop: " . implode(", ", $fruits) . " (removed: $lastFruit)" . PHP_EOL;
        
        echo PHP_EOL;
    }
    
    // 8. Functions
    private static function demoFunctions(): void
    {
        echo "8. FUNCTIONS" . PHP_EOL;
        echo str_repeat("-", 40) . PHP_EOL;
        
        // Simple Function
        $sum = self::add(5, 3);
        echo "add(5, 3) = $sum" . PHP_EOL;
        
        // Function with Default Parameters
        $greeting1 = self::greet("Alice");
        $greeting2 = self::greet("Bob", "Good evening");
        echo "$greeting1" . PHP_EOL;
        echo "$greeting2" . PHP_EOL;
        
        // Function with Return Type
        $isEven = self::isEven(4);
        echo "isEven(4): " . ($isEven ? 'true' : 'false') . PHP_EOL;
        
        // Function with Variable Arguments
        $total = self::sum(1, 2, 3, 4, 5);
        echo "sum(1, 2, 3, 4, 5) = $total" . PHP_EOL;
        
        // Recursive Function
        $factorial = self::factorial(5);
        echo "factorial(5) = $factorial" . PHP_EOL;
        
        echo PHP_EOL;
    }
    
    // Helper Functions
    private static function add(int $a, int $b): int
    {
        return $a + $b;
    }
    
    private static function greet(string $name, string $message = "Hello"): string
    {
        return "$message, $name!";
    }
    
    private static function isEven(int $number): bool
    {
        return $number % 2 == 0;
    }
    
    private static function sum(int ...$numbers): int
    {
        return array_sum($numbers);
    }
    
    private static function factorial(int $n): int
    {
        if ($n <= 1) {
            return 1;
        }
        return $n * self::factorial($n - 1);
    }
    
    // 9. Object-Oriented Programming
    private static function demoOOP(): void
    {
        echo "9. OBJECT-ORIENTED PROGRAMMING" . PHP_EOL;
        echo str_repeat("-", 40) . PHP_EOL;
        
        // Creating Objects
        $person1 = new Person("Alice", 25);
        $person2 = new Person("Bob", 30);
        
        echo "Person 1: {$person1->name}, age {$person1->age}" . PHP_EOL;
        echo "Person 2: {$person2->name}, age {$person2->age}" . PHP_EOL;
        
        echo PHP_EOL;
    }
}