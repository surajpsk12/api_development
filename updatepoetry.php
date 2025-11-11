<?php
$servername = "localhost";
$username = "root";
$password = "";
$db = "poetrydb";

// Connection
$conn = new mysqli($servername, $username, $password, $db, 3307);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$POETRY = $_POST['poetry_data'];
$ID = $_POST['id']; 

$query = "UPDATE poetry SET poetry_data = '$POETRY' WHERE id = '$ID'";

$result = $conn->query($query);

if ($result === TRUE) {
    $response = array("status" => "1", "message" => "Poetry updated successfully");
} else {
    $response = array("status" => "0", "message" => "Poetry updated unsuccessfully: " . $conn->error);
}

// Return JSON response
echo json_encode($response);

?>