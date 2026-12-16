<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: birla-open-minds-international-school.php?status=error");
    exit;
}

$name    = trim($_POST['name'] ?? '');
$phone   = trim($_POST['phone'] ?? '');
$class   = trim($_POST['class'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($phone) || empty($class)) {
    header("Location: birla-open-minds-international-school.php?status=error");
    exit;
}

/* ✅ SAVE TO EXCEL (CSV) */

$file = "admission_data.csv";

// Create file with headers if not exists
if (!file_exists($file)) {
    $header = ["Date", "Name", "Phone", "Class", "Message"];
    $fp = fopen($file, "w");
    fputcsv($fp, $header);
    fclose($fp);
}

// Append data
$data = [
    date("d-m-Y H:i:s"),
    $name,
    $phone,
    $class,
    $message
];

$fp = fopen($file, "a");
fputcsv($fp, $data);
fclose($fp);


/* ✅ OPTIONAL — SEND MAIL ALSO */

$to = "admin.wgl@birlaopenminds.com";
$subject = "New Admission Enquiry";

$body = "
Name: $name
Phone: $phone
Class: $class
Message: $message
";

$headers = "From: no-reply@yourdomain.com";

mail($to, $subject, $body, $headers);


// Redirect
header("Location: thank-you.php?status=success");
exit;

?>