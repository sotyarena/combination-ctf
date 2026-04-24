<?php
error_reporting(0);

if (!isset($_GET['page'])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Gateway - Secure Web</title>
    <style>
        body {
            font-family: sans-serif;
            text-align: center;
            margin-top: 150px;
            background-color: #f4f4f9;
        }
        .gateway-box {
            background: white;
            padding: 40px;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
            display: inline-block;
        }
        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 25px;
            font-size: 16px;
            color: white;
            background-color: #0d6efd;
            text-decoration: none;
            border-radius: 5px;
            font-weight: bold;
            transition: background 0.3s;
        }
        .btn:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>
<body>
    <div class="gateway-box">
        <h2>Welcome to the Portal</h2>
        <p>Proceed to the main homepage to view our secure content.</p>
        <a href="?page=home" class="btn">Enter Home Page</a>
    </div>
</body>
</html>
<?php
    exit;
}

$page = $_GET['page'];

$file = $page . '.php';

include($file);
?>
