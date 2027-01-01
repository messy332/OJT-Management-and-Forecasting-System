<?php

echo "Testing Supabase PostgreSQL Connection...\n";
echo "=========================================\n\n";

$host = "aws-1-ap-south-1.pooler.supabase.com";
$port = "5432";
$dbname = "postgres";
$user = "postgres.pwwbocrcjkhlqzkxytks";
$password = "Parminder#1010";

echo "Host: $host\n";
echo "Port: $port\n";
echo "Database: $dbname\n";
echo "User: $user\n\n";

// Set a reasonable timeout (10 seconds)
ini_set('default_socket_timeout', 10);

$connectionString = "host=$host port=$port dbname=$dbname user=$user password=$password sslmode=require connect_timeout=10";

echo "Attempting connection (10 second timeout)...\n";
$startTime = microtime(true);

try {
    $connection = @pg_connect($connectionString);
    $endTime = microtime(true);
    $duration = round($endTime - $startTime, 2);
    
    if ($connection) {
        echo "✅ SUCCESS! Connected in {$duration} seconds\n\n";
        
        // Test a simple query
        $result = pg_query($connection, "SELECT version();");
        if ($result) {
            $row = pg_fetch_row($result);
            echo "PostgreSQL Version:\n";
            echo $row[0] . "\n\n";
        }
        
        // Check tables
        $result = pg_query($connection, "SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = 'public';");
        if ($result) {
            $row = pg_fetch_row($result);
            echo "Number of tables in public schema: " . $row[0] . "\n";
        }
        
        pg_close($connection);
        echo "\n✅ Connection test completed successfully!\n";
        echo "\nYou can safely switch back to PostgreSQL in .env\n";
        exit(0);
    } else {
        $endTime = microtime(true);
        $duration = round($endTime - $startTime, 2);
        echo "❌ FAILED after {$duration} seconds\n";
        echo "Error: " . pg_last_error() . "\n\n";
        
        echo "Possible causes:\n";
        echo "1. Database is paused in Supabase (check dashboard)\n";
        echo "2. IP address not whitelisted\n";
        echo "3. Network/firewall blocking connection\n";
        echo "4. Wrong credentials\n";
        exit(1);
    }
} catch (Exception $e) {
    $endTime = microtime(true);
    $duration = round($endTime - $startTime, 2);
    echo "❌ EXCEPTION after {$duration} seconds\n";
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}
