<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YCapstone System</title>

    <!-- CSS -->
    <link rel="stylesheet" href="/ycapstone/assets/css/style.css">
    <link rel="stylesheet" href="/ycapstone/assets/css/dashboard.css">
    <link rel="stylesheet" href="/ycapstone/assets/css/forms.css">

    <!-- Favicon -->
    <link rel="icon" href="/ycapstone/assets/images/logo.png" type="image/png">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- JS -->
    <script src="/ycapstone/assets/js/main.js" defer></script>
    <script src="/ycapstone/assets/js/validation.js" defer></script>
    <script src="/ycapstone/assets/js/notifications.js" defer></script>

    <!-- Font Awesome -->
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body>
