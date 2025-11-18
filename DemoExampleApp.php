<?php

class User
{
    public string $username;
    public string $password;
    
    public function __construct(string $username, string $password)
    {
        $this->username = $username;
        $this->password = $password;
    }
}

class DemoExampleApp
{
    private static array $users = [];
    private static ?User $currentUser = null;
    
    public static function run(): void
    {
        self::initUsers();
        self::startApp();
    }
    
    private static function initUsers(): void
    {
        self::$users = [
            new User("admin", "123456"),
            new User("john", "password"),
            new User("jane", "qwerty")
        ];
    }
    
    private static function startApp(): void
    {
        if (self::$currentUser === null) {
            self::login();
        } else {
            self::showMenu();
        }
    }
    
    private static function login(): void
    {
        self::clearScreen();
        echo "=== LOGIN ===" . PHP_EOL;
        echo "Username: ";
        $username = trim(fgets(STDIN));
        
        echo "Password: ";
        $password = trim(fgets(STDIN));
        
        // Find user
        foreach (self::$users as $user) {
            if ($user->username === $username && $user->password === $password) {
                self::$currentUser = $user;
                echo "Welcome, {$username}!" . PHP_EOL;
                echo "Press Enter to continue..." . PHP_EOL;
                fgets(STDIN);
                self::showMenu();
                return;
            }
        }
        
        echo "Invalid username or password!" . PHP_EOL;
        echo "Press Enter to try again..." . PHP_EOL;
        fgets(STDIN);
        self::login(); // Recursively call login again
    }
    
    private static function showMenu(): void
    {
        self::clearScreen();
        echo "=== MAIN MENU - Hello " . self::$currentUser->username . " ===" . PHP_EOL;
        echo "1. View Profile" . PHP_EOL;
        echo "2. Change Password" . PHP_EOL;
        echo "3. View Users List" . PHP_EOL;
        echo "4. About System" . PHP_EOL;
        echo "0. Logout" . PHP_EOL;
        echo "Select option: ";
        
        $choice = trim(fgets(STDIN));
        self::processMenu($choice);
    }
    
    private static function processMenu(string $choice): void
    {
        self::clearScreen();
        
        switch ($choice) {
            case "1":
                self::viewProfile();
                break;
            case "2":
                self::changePassword();
                break;
            case "3":
                self::viewUsersList();
                break;
            case "4":
                self::aboutSystem();
                break;
            case "0":
                self::logout();
                return;
            default:
                echo "Invalid option!" . PHP_EOL;
                break;
        }
        
        echo PHP_EOL . "Press Enter to continue..." . PHP_EOL;
        fgets(STDIN);
        self::showMenu(); // Return to menu
    }
    
    private static function viewProfile(): void
    {
        echo "=== USER PROFILE ===" . PHP_EOL;
        echo "Username: " . self::$currentUser->username . PHP_EOL;
        echo "Status: Active" . PHP_EOL;
        echo "Login Time: " . date('Y-m-d H:i:s') . PHP_EOL;
    }
    
    private static function changePassword(): void
    {
        echo "=== CHANGE PASSWORD ===" . PHP_EOL;
        echo "Current Password: ";
        $oldPassword = trim(fgets(STDIN));
        
        if ($oldPassword === self::$currentUser->password) {
            echo "New Password: ";
            $newPassword = trim(fgets(STDIN));
            self::$currentUser->password = $newPassword;
            echo "Password changed successfully!" . PHP_EOL;
        } else {
            echo "Wrong current password!" . PHP_EOL;
        }
    }
    
    private static function viewUsersList(): void
    {
        echo "=== USERS LIST ===" . PHP_EOL;
        echo "Total Users: " . count(self::$users) . PHP_EOL;
        echo PHP_EOL;
        
        foreach (self::$users as $index => $user) {
            echo ($index + 1) . ". " . $user->username . PHP_EOL;
        }
    }
    
    private static function aboutSystem(): void
    {
        echo "=== ABOUT SYSTEM ===" . PHP_EOL;
        echo "Simple Login System v1.0" . PHP_EOL;
        echo "Created for Interview Demo" . PHP_EOL;
        echo "Current Date: " . date('Y-m-d') . PHP_EOL;
        echo "Language: PHP" . PHP_EOL;
    }
    
    private static function logout(): void
    {
        self::$currentUser = null;
        echo "Logged out successfully!" . PHP_EOL;
        echo "Press Enter to continue..." . PHP_EOL;
        fgets(STDIN);
        self::startApp(); // Restart the app
    }
    
    private static function clearScreen(): void
    {
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            system('cls');
        } else {
            system('clear');
        }
    }
}