<?php

// Variables for database connection
$host = "localhost";
$username = "";
$password = "";
$dbname = "";

// Connect to database
$mysqli = new mysqli($host, $username, $password, $dbname);

// Check if there is an error with the connection. 
// If an error has occured print out a message.
if($mysqli->connect_errno){
    die("Connect Error: " . $mysqli->connect_error);
}

// Return the connection to the database.
return $mysqli;



