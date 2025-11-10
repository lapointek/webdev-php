<?php
    $is_invalid = false;
    // Detect if form has been submitted. Process from data if submitted.
    if($_SERVER["REQUEST_METHOD"] === "POST"){
        //Connect to database by requiring the database.php file
        $mysqli = require __DIR__ . "/database.php";

        // Select all records from registered_users where email matches users input. 
        // Return a formatted string. Write to variable $sql.
        // Insert value for email directly into sql. Replace %s with the value of email.
        $sql = sprintf("SELECT * FROM registered_users
                WHERE email = '%s'",
                // Passing in the value of email in the post request
                // Avoid SQL injection by escaping the special characters in a string 
                // with the real_escape_string method
                $mysqli->real_escape_string ($_POST["email"]));

        // Execute the query and store the result in a variable.
        $result = $mysqli->query($sql);

       // Get data from the result with the fetch_assoc() method
       // which fetches a record as an associative array and store in variable user.
       $user = $result->fetch_assoc();

       // if $user variable contains data and is not null.
       if($user){
            // Verify if password matches the password hash from $user array.
            if(password_verify($_POST["password"], $user["password_hash"])){
                // Start session
                session_start();
                // Update current session with a newley generated one.
                session_regenerate_id();
                // Store user id in session super global.
                $_SESSION["user_id"] = $user["id"];
                // Redirect to index.php
                header("Location: index.php");
                // Exit script
                exit;
            }
       }
       $is_invalid = true;
    }
?>


<!doctype html>
<html lang="en-us">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0,maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Login</title>
        <link rel="stylesheet" href="../css/main.css">
    </head>
    <body>
        <header>
            <nav class="navbar">
                <div class="title">
                    <div><a href="">Learning Path Creator</a></div>
                </div>
                <nav class="navbar">
                <div class="title">
                    <div><a href="">Learning Path Creator</a></div>
                </div>
                <ul class="nav">
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="../scripts/forum.html">Forum</a></li>
                    <li><a href="../scripts/register.html">Register</a></li>
                 
                    <?php if (isset($user)): ?>
                    <a href="user.php"><li><?= htmlspecialchars($user["name"]) ?></a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <!-- <li><a href="../src/user.php">User</a></li> -->
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
                </ul>
            </nav>
            </nav>
            <div class="box">
                <section>
                    <h1>Login</h1>
                </section>
            </div>
        </header>
        <main>
            <div>
            <?php if($is_invalid): ?>
                <p>Invalid login</p>
            <?php endif; ?>
            </div>
            <div class="container">
                <!-- Specify email value of POST array. Default to an empty string if null value of email-->
                <!-- convert special characters to HTML entities with htmlspecialchars function -->
            <form method="post">
            <div>
                <label for="email">Email</label>
                <input for="email" type="email" name="email" placeholder="Email" id="email" 
                    value="<?= htmlspecialchars($_POST["email"] ?? "")?>">
            </div>
            <div>
                <label for="password">Password</label>
                <input for="password" type="password" name="password" placeholder="Password" id="password">
            </div>
                <button type="submit">Login</button>
            </form>
            </div>
        </main>
        <footer>
            <ul class="footer-links">
                <li>&copy Copyright 2023</li>
            </ul>
        </footer>
    </body>
</html>