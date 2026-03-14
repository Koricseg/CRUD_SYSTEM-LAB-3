<?php

// Ini-include ang db.php para magkaroon ng connection sa database
include 'db.php';

// Kinukuha ang ID ng student mula sa URL parameter
// Example: delete.php?id=5
$id = $_GET['id'];

// SQL query para i-delete ang student record base sa ID
// Ito ang DELETE operation ng CRUD
$sql = "DELETE FROM students WHERE id=$id";

// I-eexecute ang delete query
if ($conn->query($sql) === TRUE) {

    // Kapag successful ang delete
    // Ire-redirect ang user pabalik sa student list page
    header("Location: index.php");

    // Exit para hindi na magpatuloy ang script
    exit();

} else {

    // Kapag may error sa query, ipapakita ang error message
    echo "Error deleting record: " . $conn->error;
}

?>