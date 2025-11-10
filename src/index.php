<?php
    // Start new session or use existing one
    session_start();

    // if user is logged in and session has is not null.
    if(isset($_SESSION["user_id"])){
        // Require database.php file to get connection to database. Store in $mysqli variable.
        $mysqli=require __DIR__ . "/database.php";

        // SQL query assigned to variable $sql
        $sql="SELECT * FROM registered_users WHERE id = ?";

        // Prepares the SQL query and returns a statement to be handled for operations.
        $stmt=$mysqli->prepare($sql);

        // bind parameter to SQL statment. Using integer as an argument. Best to protect against SQL injection.
        $stmt->bind_param("i", $_SESSION["user_id"]);

        // Execute the statement
        $stmt->execute();

        // Retrieves result from SQL query as an object.
        $result=$stmt->get_result();

        // Get data from result and store in variable called $user.
        $user = $result->fetch_assoc();
    }
?>

<!doctype html>
<html lang="en-us">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, user-scalable=no, initial-scale=1.0,maximum-scale=1.0, minimum-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>HomePage</title>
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
                 
                    <?php if (isset($user)): ?>
                    <a href="user.php"><li><?= htmlspecialchars($user["name"]) ?></a></li>
                    <li><a href="logout.php">&nbsp;Logout</a></li>
                <?php else: ?>
                    <!-- <li><a href="../src/user.php">User</a></li> -->
                    <li><a href="login.php">Login</a></li>
                <?php endif; ?>
                </ul>
            </nav>
            <div class="box">
                <section>
                    <h1>Create your path!</h1>
                    <p>
                        Facilitate your education with community driven learning.
                    </p>
                </section>
            </div>
        </header>
        <main>
            <!-- If variable $user is not empty print message and the name from $user record. 
            Convert characters to html entities with htmlspecialchars function  -->
            <div class="isLogged">
                <?php if (isset($user)): ?>
                    <p>Signed in Successfully!&nbsp;</p>
                    <p>Hello <?= htmlspecialchars($user["name"]) ?></p>
                <?php else: ?>
                    <p>You are not logged in.&nbsp;</p>
                <p><a href="login.php">Login</a> or <a href="../scripts/register.html">Register</a></p>
                <?php endif; ?>
            </div>
        </main>
        <footer>
            <ul class="footer-links">
                <li>&copy Copyright 2023</li>
            </ul>
        </footer>
    </body>
</html>