
<?php

// ---------------------------
// Database Connection
// ---------------------------
$host = "xyz";
$user = "xyz";         // your DB username
$pass = "xyz";             // your DB password
$dbname = "xyz"; // your DB name

$conn = new mysqli($host, $user, $pass, $dbname);

// Check DB connection
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
}

// ---------------------------
// Get Form Data
// ---------------------------
$name    = isset($_POST['name']) ? $_POST['name'] : '';
$email   = isset($_POST['email']) ? $_POST['email'] : '';
$phone   = isset($_POST['phone']) ? $_POST['phone'] : '';
$subject = isset($_POST['subject']) ? $_POST['subject'] : '';
$message = isset($_POST['message']) ? $_POST['message'] : '';

// Basic validation
if (empty($name) || empty($email) || empty($subject) || empty($message)) {
    echo "Please fill all required fields.";
    exit;
}

// ---------------------------
// Insert Data into Database
// ---------------------------
$stmt = $conn->prepare("INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);

if ($stmt->execute()) {
    $db_status = true;
} else {
    echo "Database error: " . $stmt->error;
    $db_status = false;
}

$stmt->close();
$conn->close();

// ---------------------------
// Optional: Send Email Notification
// ---------------------------
// Uncomment below to use PHP mail function or SMTP

/*
$to = "yourgmail@gmail.com"; // your receiving email
$subject_email = "New Contact Message: " . $subject;
$body = "Name: $name\nEmail: $email\nPhone: $phone\nMessage:\n$message";
$headers = "From: $email";

if(mail($to, $subject_email, $body, $headers)){
    $mail_status = true;
} else {
    $mail_status = false;
}
*/

// ---------------------------
// Return AJAX Response
// ---------------------------
if($db_status){ // optionally check $mail_status too
    echo "success"; // template uses this to show success message
} else {
    echo "error";
}
?>
