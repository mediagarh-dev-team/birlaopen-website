<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    function clean_input($data) {
        return htmlspecialchars(trim($data));
    }

    $name    = clean_input($_POST['name'] ?? '');
    $email   = clean_input($_POST['email'] ?? '');
    $mobile  = clean_input($_POST['mobile'] ?? '');
    $jobid   = clean_input($_POST['jobid'] ?? '');
    $message = clean_input($_POST['message'] ?? '');

    // Validation
    if (empty($name) || empty($email)) {
        die("Required fields are missing.");
    }

    $to = "admin.wgl@birlaopenminds.com";
    $subject = "Career Application - " . date("d-m-Y");

    // Boundary
    $boundary = md5(time());

    // Headers
    $headers  = "From: Careers at Birla Open Minds International School <admin.wgl@birlaopenminds.com>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: multipart/mixed; boundary=\"".$boundary."\"\r\n";

    // HTML Message
    $body  = "--".$boundary."\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n";
    $body .= "Content-Transfer-Encoding: 7bit\r\n\r\n";

    $body .= "
    <html>
    <body style='font-family: Arial;'>

        <h2>Career Application</h2>

        <p>
            <strong>Name:</strong> {$name}<br>
            <strong>Email:</strong> {$email}<br>
            <strong>Mobile:</strong> {$mobile}<br>
            <strong>Job ID:</strong> {$jobid}<br>
            <strong>Message:</strong> {$message}
        </p>

    </body>
    </html>\r\n";

    // File Upload
    if (isset($_FILES['fileToUpload']) && $_FILES['fileToUpload']['error'] == 0) {

        $allowed = ['pdf', 'doc', 'docx'];

        $file_name = $_FILES['fileToUpload']['name'];
        $file_tmp  = $_FILES['fileToUpload']['tmp_name'];
        $file_size = $_FILES['fileToUpload']['size'];

        $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        // Validate Extension
        if (!in_array($file_ext, $allowed)) {
            die("Invalid file type.");
        }

        // Validate Size (10MB)
        if ($file_size > 10 * 1024 * 1024) {
            die("File size exceeds 10MB.");
        }

        // Read File
        $file_content = chunk_split(base64_encode(file_get_contents($file_tmp)));

        // Attachment
        $body .= "--".$boundary."\r\n";
        $body .= "Content-Type: application/octet-stream; name=\"".$file_name."\"\r\n";
        $body .= "Content-Disposition: attachment; filename=\"".$file_name."\"\r\n";
        $body .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $body .= $file_content . "\r\n";
    }

    // Closing Boundary
    $body .= "--".$boundary."--";

    // Send Mail
    $send = mail($to, $subject, $body, $headers);

    if ($send) {

        header("Location: thank-you.php?status=success");
        exit();

    } else {

        echo "Mail sending failed.";

    }

} else {

    echo "Invalid Request.";

}
?>