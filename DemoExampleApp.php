<?php

class User
{
    public string $username;
    public string $password;
    public string $role;
    
    public function __construct(string $username = '', string $password = '', string $role = '')
    {
        $this->username = $username;
        $this->password = $password;
        $this->role = $role;
    }
}

class DemoExampleApp
{
    private static array $users;
    private static ?User $currentUser = null;
    
    public static function run(): void
    {
        self::initUsers();
        
        while (true) {
            if (self::$currentUser === null) {
                self::showLoginMenu();
            } else {
                self::showMainMenu();
            }
        }
    }
    
    private static function initUsers(): void
    {
        self::$users = [
            new User("admin", "admin123", "Admin"),
            new User("user", "user123", "User")
        ];
    }
    
    private static function showLoginMenu(): void
    {
        self::clearScreen();
        echo "╔════════════════════════════════╗" . PHP_EOL;
        echo "║           Example App          ║" . PHP_EOL;
        echo "╚════════════════════════════════╝" . PHP_EOL;
        echo PHP_EOL;
        
        echo "Username: ";
        $username = trim(fgets(STDIN));
        
        echo "Password: ";
        $password = trim(fgets(STDIN));
        
        $user = self::findUser($username, $password);
        
        if ($user !== null) {
            self::$currentUser = $user;
            echo PHP_EOL . "✓ Login berhasil! Selamat datang, {$user->username} ({$user->role})" . PHP_EOL;
            echo "Tekan Enter untuk lanjut..." . PHP_EOL;
            fgets(STDIN);
        } else {
            echo PHP_EOL . "✗ Username atau password salah!" . PHP_EOL;
            echo "Tekan Enter untuk coba lagi..." . PHP_EOL;
            fgets(STDIN);
        }
    }
    
    private static function findUser(string $username, string $password): ?User
    {
        foreach (self::$users as $user) {
            if ($user->username === $username && $user->password === $password) {
                return $user;
            }
        }
        return null;
    }
    
    private static function showMainMenu(): void
    {
        self::clearScreen();
        $role = str_pad(self::$currentUser->role, 15);
        echo "╔════════════════════════════════╗" . PHP_EOL;
        echo "║  Menu Utama - {$role}║" . PHP_EOL;
        echo "╚════════════════════════════════╝" . PHP_EOL;
        echo "User: " . self::$currentUser->username . PHP_EOL;
        echo PHP_EOL;
        echo "1. Lihat Profil" . PHP_EOL;
        echo "2. Data Karyawan" . PHP_EOL;
        
        if (self::$currentUser->role === "Admin") {
            echo "3. Kelola User (Admin)" . PHP_EOL;
            echo "4. Laporan (Admin)" . PHP_EOL;
        }
        
        echo "5. Ganti Password" . PHP_EOL;
        echo "0. Logout" . PHP_EOL;
        echo PHP_EOL;
        echo "Pilih menu: ";
        
        $choice = trim(fgets(STDIN));
        self::processMenu($choice);
    }
    
    private static function processMenu(string $choice): void
    {
        self::clearScreen();
        
        switch ($choice) {
            case "1":
                self::showProfile();
                break;
            case "2":
                self::showEmployeeData();
                break;
            case "3":
                if (self::$currentUser->role === "Admin") {
                    self::manageUsers();
                } else {
                    echo "✗ Akses ditolak! Menu hanya untuk Admin." . PHP_EOL;
                }
                break;
            case "4":
                if (self::$currentUser->role === "Admin") {
                    self::showReports();
                } else {
                    echo "✗ Akses ditolak! Menu hanya untuk Admin." . PHP_EOL;
                }
                break;
            case "5":
                self::changePassword();
                break;
            case "0":
                self::$currentUser = null;
                echo "✓ Logout berhasil!" . PHP_EOL;
                echo "Tekan Enter untuk lanjut..." . PHP_EOL;
                fgets(STDIN);
                return;
            default:
                echo "✗ Pilihan tidak valid!" . PHP_EOL;
                break;
        }
        
        echo PHP_EOL . "Tekan Enter untuk kembali..." . PHP_EOL;
        fgets(STDIN);
    }
    
    private static function showProfile(): void
    {
        echo "═══ PROFIL USER ═══" . PHP_EOL;
        echo "Username: " . self::$currentUser->username . PHP_EOL;
        echo "Role: " . self::$currentUser->role . PHP_EOL;
        echo "Status: Aktif" . PHP_EOL;
    }
    
    private static function showEmployeeData(): void
    {
        echo "═══ DATA KARYAWAN ═══" . PHP_EOL;
        echo "1. Andi - Developer - 25 tahun" . PHP_EOL;
        echo "2. Budi - Designer - 28 tahun" . PHP_EOL;
        echo "3. Citra - Manager - 32 tahun" . PHP_EOL;
    }
    
    private static function manageUsers(): void
    {
        echo "═══ KELOLA USER (ADMIN) ═══" . PHP_EOL;
        echo "Total User Terdaftar: " . count(self::$users) . PHP_EOL;
        echo PHP_EOL;
        foreach (self::$users as $user) {
            echo "- {$user->username} ({$user->role})" . PHP_EOL;
        }
    }
    
    private static function showReports(): void
    {
        echo "═══ LAPORAN (ADMIN) ═══" . PHP_EOL;
        echo "Laporan Bulanan: November 2025" . PHP_EOL;
        echo "Total Transaksi: 150" . PHP_EOL;
        echo "Pendapatan: Rp 50.000.000" . PHP_EOL;
    }
    
    private static function changePassword(): void
    {
        echo "═══ GANTI PASSWORD ═══" . PHP_EOL;
        echo "Password Lama: ";
        $oldPass = trim(fgets(STDIN));
        
        if ($oldPass === self::$currentUser->password) {
            echo "Password Baru: ";
            $newPass = trim(fgets(STDIN));
            self::$currentUser->password = $newPass;
            echo "✓ Password berhasil diubah!" . PHP_EOL;
        } else {
            echo "✗ Password lama salah!" . PHP_EOL;
        }
    }
    
    private static function clearScreen(): void
    {
        // Windows
        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            system('cls');
        } else {
            // Linux/Mac
            system('clear');
        }
    }
}