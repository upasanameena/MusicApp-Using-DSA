<?php
/**
 * Database Connection Test Script
 * Run this file to verify your database connection is working
 * Access via: http://localhost/dsa/test_connection.php
 */

// Database configuration
$servername = "localhost";
$username = "root"; 
$password = ""; 
$dbname = "musicania";
$port = 4306; // Change to 3306 if using default MySQL port

echo "<h2>Musicania Database Connection Test</h2>";
echo "<hr>";

// Test 1: MySQL Connection
echo "<h3>Test 1: MySQL Connection</h3>";
$conn = new mysqli($servername, $username, $password, $dbname, $port);

if ($conn->connect_error) {
    echo "<p style='color: red;'>❌ Connection FAILED: " . $conn->connect_error . "</p>";
    echo "<p><strong>Solutions:</strong></p>";
    echo "<ul>";
    echo "<li>Check if MySQL service is running</li>";
    echo "<li>Verify port number (current: $port, try: 3306)</li>";
    echo "<li>Check username and password</li>";
    echo "<li>Make sure database 'musicania' exists</li>";
    echo "</ul>";
    exit();
} else {
    echo "<p style='color: green;'>✅ Connection SUCCESSFUL!</p>";
}

// Test 2: Database Exists
echo "<h3>Test 2: Database Check</h3>";
$result = $conn->query("SHOW DATABASES LIKE '$dbname'");
if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✅ Database '$dbname' exists</p>";
} else {
    echo "<p style='color: red;'>❌ Database '$dbname' does NOT exist</p>";
    echo "<p>Run the database_setup.sql script to create it.</p>";
}

// Test 3: Users Table Exists
echo "<h3>Test 3: Users Table Check</h3>";
$result = $conn->query("SHOW TABLES LIKE 'users'");
if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✅ Table 'users' exists</p>";
    
    // Test 4: Table Structure
    echo "<h3>Test 4: Table Structure</h3>";
    $result = $conn->query("DESCRIBE users");
    echo "<table border='1' cellpadding='5'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
    
    // Test 5: Count Users
    $result = $conn->query("SELECT COUNT(*) as count FROM users");
    $row = $result->fetch_assoc();
    echo "<p>Total registered users: <strong>" . $row['count'] . "</strong></p>";
    
} else {
    echo "<p style='color: red;'>❌ Table 'users' does NOT exist</p>";
    echo "<p>Run the database_setup.sql script to create it.</p>";
}

$conn->close();

echo "<hr>";
echo "<h3>✅ All Tests Complete!</h3>";
echo "<p><a href='homepage.html'>Go to Homepage</a> | <a href='signup.php'>Sign Up</a> | <a href='login.php'>Login</a></p>";
?>

