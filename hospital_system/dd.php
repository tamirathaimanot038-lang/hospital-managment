<?php
$db_server = "localhost";
$db_user = "root";
$db_pass = "root";
$database = "hospitalmanagement_system";

// It is good practice to initialize as null
$conn = null; 

try {
    // Attempt the connection
    $conn = mysqli_connect($db_server, $db_user, $db_pass, $database);
    
    // If we reach this line, it means no exception was thrown
  echo "connect";  
} 
catch (mysqli_sql_exception $e) {
    // 3. Improved: This will tell you the ACTUAL error message
    echo "Could not connect! Error: " . $e->getMessage();
}
?>