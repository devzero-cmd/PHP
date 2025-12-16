<?php
/**
 * Database configuration
 * Using mysqli_connect instead of deprecated mysql_connect
 */

// Database credentials
$databaseHost = 'localhost';
$databaseName = 'crud';       // your database name in phpMyAdmin
$databaseUsername = 'root';   // default XAMPP MySQL user
$databasePassword = '';       // default XAMPP MySQL password is empty

// Create connection
$mysqli = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);

// Check connection
if (!$mysqli) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
