<?php
/**
 * PHP PostgreSQL Extension Checker
 * 
 * This script checks if the required PostgreSQL extensions are installed
 * and provides guidance on how to install them if missing.
 */

echo "=== PHP PostgreSQL Extension Checker ===\n\n";

// Check PHP version
echo "PHP Version: " . PHP_VERSION . "\n\n";

// Check for PDO
echo "Checking PDO extension...\n";
if (extension_loaded('pdo')) {
    echo "✓ PDO extension is installed\n\n";
} else {
    echo "✗ PDO extension is NOT installed\n";
    echo "  Install it to use database features\n\n";
}

// Check for PDO PostgreSQL driver
echo "Checking PDO PostgreSQL driver...\n";
if (extension_loaded('pdo_pgsql')) {
    echo "✓ PDO PostgreSQL driver is installed\n\n";
} else {
    echo "✗ PDO PostgreSQL driver is NOT installed\n";
    echo "  This is REQUIRED for connecting to PostgreSQL/Supabase\n\n";
    
    echo "Installation Instructions:\n";
    echo "-------------------------\n";
    
    if (PHP_OS_FAMILY === 'Windows') {
        echo "Windows (XAMPP/WAMP):\n";
        echo "1. Open php.ini file\n";
        echo "2. Find the line: ;extension=pdo_pgsql\n";
        echo "3. Remove the semicolon: extension=pdo_pgsql\n";
        echo "4. Also uncomment: extension=pgsql\n";
        echo "5. Restart Apache/Web Server\n";
        echo "6. Run this script again to verify\n\n";
    } elseif (PHP_OS_FAMILY === 'Linux') {
        echo "Linux (Ubuntu/Debian):\n";
        echo "sudo apt-get update\n";
        echo "sudo apt-get install php-pgsql\n";
        echo "sudo systemctl restart apache2\n\n";
        
        echo "Linux (CentOS/RHEL):\n";
        echo "sudo yum install php-pgsql\n";
        echo "sudo systemctl restart httpd\n\n";
    } elseif (PHP_OS_FAMILY === 'Darwin') {
        echo "macOS (Homebrew):\n";
        echo "brew install php-pgsql\n";
        echo "brew services restart php\n\n";
    }
}

// Check for PostgreSQL extension (optional but useful)
echo "Checking PostgreSQL extension...\n";
if (extension_loaded('pgsql')) {
    echo "✓ PostgreSQL extension is installed\n\n";
} else {
    echo "✗ PostgreSQL extension is NOT installed (optional)\n";
    echo "  This provides additional PostgreSQL-specific functions\n\n";
}

// List all loaded extensions
echo "All loaded extensions:\n";
echo "---------------------\n";
$extensions = get_loaded_extensions();
sort($extensions);
foreach ($extensions as $ext) {
    if (stripos($ext, 'pdo') !== false || stripos($ext, 'pgsql') !== false || stripos($ext, 'sql') !== false) {
        echo "• $ext (database-related)\n";
    }
}

echo "\n";

// Check PDO drivers
echo "Available PDO drivers:\n";
echo "---------------------\n";
if (extension_loaded('pdo')) {
    $drivers = PDO::getAvailableDrivers();
    if (empty($drivers)) {
        echo "No PDO drivers available\n";
    } else {
        foreach ($drivers as $driver) {
            echo "• $driver\n";
            if ($driver === 'pgsql') {
                echo "  ✓ PostgreSQL driver is available!\n";
            }
        }
    }
} else {
    echo "PDO extension not loaded\n";
}

echo "\n";

// Test connection (if credentials provided)
echo "=== Connection Test ===\n";
echo "To test your Supabase connection, update the credentials below:\n\n";

// Example connection test (commented out - user should uncomment and fill in)
/*
$host = 'db.your-project-ref.supabase.co';
$port = '5432';
$dbname = 'postgres';
$user = 'postgres';
$password = 'your-password';

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$dbname;sslmode=require";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "✓ Successfully connected to Supabase PostgreSQL!\n";
    
    // Test query
    $stmt = $pdo->query('SELECT version()');
    $version = $stmt->fetch();
    echo "PostgreSQL Version: " . $version['version'] . "\n";
    
} catch (PDOException $e) {
    echo "✗ Connection failed: " . $e->getMessage() . "\n";
}
*/

echo "\nUncomment the connection test code above and add your credentials to test.\n";

echo "\n=== Summary ===\n";
if (extension_loaded('pdo') && extension_loaded('pdo_pgsql')) {
    echo "✓ Your PHP installation is ready for PostgreSQL/Supabase!\n";
    echo "✓ You can proceed with Laravel database configuration.\n";
} else {
    echo "✗ Missing required extensions. Please install them before proceeding.\n";
    echo "✗ Refer to the installation instructions above.\n";
}

echo "\n";
