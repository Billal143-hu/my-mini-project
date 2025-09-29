<?php
// Database connection
$servername = "localhost";
$username = "username";
$password = "password";
$dbname = "tafo_assembly";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$requester_name = $_POST['requester_name'];
$department = $_POST['department'];
$issue_type = $_POST['issue_type'];
$issue_description = $_POST['issue_description'];

// Generate ticket number
$year = date('Y');
$ticket_count = 1; // You would query the database to get the next number
$ticket_number = "TMA-IT-" . $year . "-" . str_pad($ticket_count, 3, '0', STR_PAD_LEFT);

// Insert into database
$sql = "INSERT INTO service_requests (ticket_number, requester_name, department, issue_type, issue_description) 
        VALUES ('$ticket_number', '$requester_name', '$department', '$issue_type', '$issue_description')";

if ($conn->query($sql) === TRUE) {
    // Send email notification (simplified)
    $to = "itdepartment@tafoassembly.gov.gh";
    $subject = "New IT Service Request: $ticket_number";
    $message = "A new IT service request has been submitted:\n\n";
    $message .= "Ticket: $ticket_number\n";
    $message .= "Requester: $requester_name\n";
    $message .= "Department: $department\n";
    $message .= "Issue: $issue_type\n";
    $message .= "Description: $issue_description\n";
    
    mail($to, $subject, $message);
    
    echo "<h3>Request Submitted Successfully!</h3>";
    echo "<p>Your ticket number is: <strong>$ticket_number</strong></p>";
    echo "<p>We will contact you shortly.</p>";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>