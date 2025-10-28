<?php
$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';
$fullname = $_POST['fullname'] ?? '';

if (empty($username) || empty($password) || empty($fullname)) {
    echo "ERROR: All fields are required.";
    exit;
}

$file = 'responses.csv';

if (!file_exists($file)) {
    $header = ['Date', 'Username', 'Password', 'Full Name'];
    $fp = fopen($file, 'w');
    fputcsv($fp, $header);
    fclose($fp);
}

$fp = fopen($file, 'a');
fputcsv($fp, [date('Y-m-d H:i:s'), $username, $password, $fullname]);
fclose($fp);

echo "OK: Data saved successfully.";
?>
