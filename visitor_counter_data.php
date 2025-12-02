<?php
// Database connection
$conn = new mysqli("localhost", "u211187293_csl", "7Bg;hpHw>yq+", "u211187293_csl");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Increment the counter
$sql = "UPDATE counter_table SET counter = counter + 1 WHERE id = 1";
if ($conn->query($sql) === TRUE) {
    // Get updated counter
    $result = $conn->query("SELECT counter FROM counter_table WHERE id = 1");
    $row = $result->fetch_assoc();
    echo json_encode(["counter" => $row["counter"]]);
} else {
    echo json_encode(["error" => "Failed to update"]);
}

$conn->close();
?>