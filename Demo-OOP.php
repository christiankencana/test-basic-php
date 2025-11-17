<?php

// 1. Inheritance & Polymorphism
abstract class Animal
{
    protected string $name;
    
    public function __construct(string $name)
    {
        $this->name = $name;
    }
    
    public function eat(): void
    {
        echo "{$this->name} is eating" . PHP_EOL;
    }
    
    abstract public function makeSound(): void;
}

class Dog extends Animal
{
    public function makeSound(): void
    {
        echo "{$this->name} says: Woof!" . PHP_EOL;
    }
    
    public function fetch(): void
    {
        echo "{$this->name} is fetching the ball" . PHP_EOL;
    }
}

class Cat extends Animal
{
    public function makeSound(): void
    {
        echo "{$this->name} says: Meow!" . PHP_EOL;
    }
    
    public function climb(): void
    {
        echo "{$this->name} is climbing the tree" . PHP_EOL;
    }
}

// 2. Encapsulation
class BankAccount
{
    private float $balance;
    private string $accountNumber;
    
    public function __construct(string $accountNumber, float $initialBalance = 0)
    {
        $this->accountNumber = $accountNumber;
        $this->balance = $initialBalance >= 0 ? $initialBalance : 0;
    }
    
    public function getBalance(): float
    {
        return $this->balance;
    }
    
    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }
    
    public function deposit(float $amount): bool
    {
        if ($amount <= 0) return false;
        $this->balance += $amount;
        echo "Deposited: \${$amount}. New balance: \${$this->balance}" . PHP_EOL;
        return true;
    }
    
    public function withdraw(float $amount): bool
    {
        if ($amount <= 0 || $amount > $this->balance) return false;
        $this->balance -= $amount;
        echo "Withdrawn: \${$amount}. New balance: \${$this->balance}" . PHP_EOL;
        return true;
    }
}

// 3. Interface & Composition
interface IVehicle
{
    public function start(): void;
    public function stop(): void;
}

class Engine
{
    private string $type;
    private bool $isRunning = false;
    
    public function __construct(string $type)
    {
        $this->type = $type;
    }
    
    public function startEngine(): void
    {
        $this->isRunning = true;
        echo "{$this->type} engine started" . PHP_EOL;
    }
    
    public function stopEngine(): void
    {
        $this->isRunning = false;
        echo "{$this->type} engine stopped" . PHP_EOL;
    }
}

class Car implements IVehicle
{
    private string $brand;
    private Engine $engine;
    
    public function __construct(string $brand, string $engineType)
    {
        $this->brand = $brand;
        $this->engine = new Engine($engineType);
    }
    
    public function start(): void
    {
        echo "Starting {$this->brand} car..." . PHP_EOL;
        $this->engine->startEngine();
    }
    
    public function stop(): void
    {
        echo "Stopping {$this->brand} car..." . PHP_EOL;
        $this->engine->stopEngine();
    }
}

class DemoOOP
{
    public static function run(): void
    {
        echo "=== DEMO OOP CONCEPTS ===" . PHP_EOL . PHP_EOL;

        // 1. Inheritance & Polymorphism
        echo "1. Inheritance & Polymorphism:" . PHP_EOL;
        $animals = [
            new Dog("Buddy"),
            new Cat("Whiskers")
        ];
        
        foreach ($animals as $animal) {
            $animal->eat();
            $animal->makeSound();
        }
        
        if ($animals[0] instanceof Dog) {
            $animals[0]->fetch();
        }
        if ($animals[1] instanceof Cat) {
            $animals[1]->climb();
        }
        echo PHP_EOL;

        // 2. Encapsulation
        echo "2. Encapsulation:" . PHP_EOL;
        $account = new BankAccount("ACC001", 100);
        echo "Account: {$account->getAccountNumber()}, Initial Balance: \${$account->getBalance()}" . PHP_EOL;
        $account->deposit(50);
        $account->withdraw(30);
        $account->withdraw(200);
        echo PHP_EOL;

        // 3. Interface & Composition
        echo "3. Interface & Composition:" . PHP_EOL;
        $car = new Car("Toyota", "V6");
        $car->start();
        $car->stop();
    }
}