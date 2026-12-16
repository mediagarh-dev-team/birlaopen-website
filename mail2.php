<?php
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: contact.php?status=error");
    exit;
}

/* =========================
   GET FORM DATA
========================= */

$name    = trim($_POST['name'] ?? '');
$email   = trim($_POST['email'] ?? '');
$mobile  = trim($_POST['mobile'] ?? '');
$message = trim($_POST['message'] ?? '');

if (empty($name) || empty($email) || empty($mobile) || empty($message)) {
    header("Location: contact.php?status=empty");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: contact.php?status=invalidemail");
    exit;
}

/* =========================
   SEND EMAIL
========================= */

$to = "admin.wgl@birlaopenminds.com";
$subject = "Contact Us Request - " . date("d/m/Y");

$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type:text/html;charset=UTF-8\r\n";
$headers .= "From: Website <no-reply@birlaopenmindswarangal.com>\r\n";
$headers .= "Reply-To: ".$email."\r\n";

$body = "
<h2>Contact Form Submission</h2>
<p><strong>Name:</strong> {$name}</p>
<p><strong>Email:</strong> {$email}</p>
<p><strong>Mobile:</strong> {$mobile}</p>
<p><strong>Message:</strong><br>{$message}</p>
";

$mail_status = mail($to, $subject, $body, $headers);


/* =========================
   SEND DATA TO GOOGLE SHEET
========================= */

$googleScriptURL = "https://script.google.com/macros/s/AKfycbxClIZ_3n0rr92Hzh60n7V4SC4QPWpE-37WvXarizJe-1WHWv6WA_ifUkN0ee9-5Hbv/exec";

$data = array(
    "name" => $name,
    "email" => $email,
    "mobile" => $mobile,
    "message" => $message
);

$ch = curl_init($googleScriptURL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, array(
    'Content-Type: application/json'
));
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($ch);

if (curl_errno($ch)) {
    error_log("Curl Error: " . curl_error($ch));
}

curl_close($ch);


/* =========================
   REDIRECT
========================= */

if ($mail_status) {
    header("Location: thank-you.php?status=success");
} else {
    header("Location: contact.php?status=mailerror");
}
exit;
?>