<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");

// Database connection
$servername = "localhost";
$username = "root";   // default XAMPP user
$password = "";       // default XAMPP password is empty
$dbname = "chatbot";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die(json_encode(["reply" => "Database connection failed."]));
}

// Get user message
$data = json_decode(file_get_contents("php://input"), true);
$userMessage = strtolower(trim($data["message"]));

// Search in FAQ table
$sql = "SELECT answer FROM faq WHERE LOWER(question) = '$userMessage' LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo json_encode(["reply" => $row["answer"]]);
} else {
    echo json_encode(["reply" => "Not sure about that 🤔. Try asking a tutor."]);
}

$conn->close();
?>
