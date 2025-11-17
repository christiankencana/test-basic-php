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
        echo "Ini file 2" . PHP_EOL;

        $p = new Person("Andi", 25);

        echo "{$p->name}, umur {$p->age}" . PHP_EOL;
    }
}