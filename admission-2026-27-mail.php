<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: admission-2026-27.php?status=error");
    exit;
}

function clean($data){
    return htmlspecialchars(trim($data));
}

/* COLLECT DATA */

$name = clean($_POST['name'] ?? '');
$phone = clean($_POST['phone'] ?? '');
$grade = clean($_POST['grade'] ?? '');
$parent = clean($_POST['parent'] ?? '');
$email = clean($_POST['email'] ?? '');
$gender = clean($_POST['gender'] ?? '');
$dob = clean($_POST['dob'] ?? '');
$admission_type = clean($_POST['admission_type'] ?? '');
$reason = clean($_POST['reason'] ?? '');
$parentoccupation = clean($_POST['parentoccupation'] ?? '');
$budgetrange = clean($_POST['budgetrange'] ?? '');
$hear_about = clean($_POST['hear_about'] ?? '');
$preferred_time = clean($_POST['preferred_time'] ?? '');

if(
    empty($name) ||
    empty($phone) ||
    empty($parent) ||
    empty($email) ||
    empty($gender) ||
    empty($admission_type) ||
    empty($preferred_time)
){
    header("Location: admission-2026-27.php?status=error");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: admission-2026-27.php?status=invalidemail");
    exit;
}

/* ================================
   SEND TO GOOGLE SHEET
================================ */

$googleScriptURL = "https://script.google.com/macros/s/AKfycbz_juEGwVCq6Nv66s9SaT_WwuMKzIiAq8LsK2HeSzf0l_Gp_bZzfhRlAqf_aSDuWOyDkQ/exec";

$data = array(
    "name" => $name,
    "parent" => $parent,
    "phone" => $phone,
    "email" => $email,
    "grade" => $grade,
    "gender" => $gender,
    "dob" => $dob,
    "admission_type" => $admission_type,
    "reason" => $reason,
    "parentoccupation" => $parentoccupation,
    "budgetrange" => $budgetrange,
    "hear_about" => $hear_about,
    "preferred_time" => $preferred_time
);

$ch = curl_init($googleScriptURL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json'
));
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
$response = curl_exec($ch);
curl_close($ch);

/* ================================
   SEND EMAIL
================================ */

$to = "admin.wgl@birlaopenminds.com";
$subject = "New Admission Enquiry - " . date("d/m/Y");

$body = "
New Admission Enquiry

Student Name: $name
Parent: $parent
Phone: $phone
Email: $email
Grade: $grade
Gender: $gender
DOB: $dob
Admission Type: $admission_type
Reason: $reason
Parent Occupation: $parentoccupation
Budget Range: $budgetrange
Hear About: $hear_about
Preferred Time: $preferred_time
";

$headers = "From: no-reply@yourdomain.com\r\n";
$headers .= "Reply-To: $email\r\n";

mail($to, $subject, $body, $headers);

/* REDIRECT */

header("Location: thank-you.php?status=success");
exit;
?>