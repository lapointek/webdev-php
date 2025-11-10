<?php

?>

<!doctype html>
<html lang="en-us">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0,maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Forum</title>
        <link rel="stylesheet" href="../css/main.css">
    </head>
    <body>
        <header>
            <nav class="navbar">
                <div class="title">
                    <div><a href="">Learning Path Creator</a></div>
                </div>
                <ul class="nav">
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="../scripts/forum.html">Forum</a></li>
                    <li><a href="../scripts/register.html">Register</a></li>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="user.php">User</a></li>
                </ul>
            </nav>
        </header>
        <main>
            <div class=table-box>
                <button type="submit"><a href="../scripts/register.html">Add User</a></button>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>First</th>
                            <th>Email</th>
                            <th>Country</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                        // $mysqli=require __DIR__ . "/database.php";

                        // $sql="SELECT * FROM registered_users WHERE id = ?";
                        // $stmt->bind_param("i", $_SESSION["user_id"]);
                        // $stmt->execute();
                        // $result=$stmt->get_result();
                        
                    ?>
                    </tbody>
                </table>
            </div>
        </main>
        <footer>
            <ul class="footer-links">
                <li>&copy Copyright 2023</li>
            </ul>
        </footer>
    </body>
</html>