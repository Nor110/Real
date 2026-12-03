<?php
$username = $_POST["username"];
$password = $_POST["password"];
$name = "Nor";
echo $username;
echo $password;
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        </head>
        <body>
            <form method="POST">
                <input type="text" name="username" placeholder="username">
                <input type="password" name="password" placeholder="password">
                <input type="submit">Logga in</button>
                </form>
        </body>
    </html>