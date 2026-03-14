<?php

// Gumagawa tayo ng connection papunta sa MySQL database
// Parameters: (server, username, password, database name)
$conn = new mysqli("localhost", "root", "", "student_db");

// Chine-check natin kung nagkaroon ng error sa pag-connect sa database
// connect_error = built-in property ni MySQLi para malaman kung failed ang connection
if ($conn->connect_error) {

    // Kapag may error, ititigil ang program at ipapakita ang message na "Connection Failed"
    // Ginagamit ang die() para hindi na magpatuloy ang code kung walang database connection
    die("Connection Failed: " . $conn->connect_error);
}

// Kapag walang error, ibig sabihin successful ang connection
// Ready na gamitin ang $conn variable para sa queries tulad ng INSERT, SELECT, UPDATE, DELETE

?>