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

// Get values from UI
$POETRY = $_POST['poetry'];
$POET_NAME = $_POST['poet_name'];

// SQL to insert into DB
$query = "INSERT INTO poetry (poetry_data, poet_name) VALUES ('$POETRY', '$POET_NAME')";

// Checking the result and showing response
$result = $conn->query($query);

if ($result === TRUE) {
    $response = array("status" => "1", "message" => "Poetry successfully inserted");
} else {
    $response = array("status" => "0", "message" => "Poetry insertion failed: " . $conn->error);
}

// Return JSON response
echo json_encode($response);

?>
