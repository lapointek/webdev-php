<?php
    // validate name if empty. Stop script and print error message.
    if(empty($_POST["name"])){
        // Stop scipt and print message.
        die("Name is required");
    }

    // validate emial if not in correct format. Stop script and print error message.
    if(! filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)){
        die("Email is not valid");
    }

    // validate password length. Stop script and print error message.
    if(strlen($_POST["password"]) < 8){
        die("Password must be at least 8 characters");
    }

    // validate password it must contain at least one letter. Stop script and print error message.
    // perform regular expression match.
    if(! preg_match("/[a-z]/i", $_POST["password"])){
        die("Password must contain at least one letter");
    }

    // validate password it must contain at least one number. Stop script and print error message.
    // perform regular expression match.
    if(! preg_match("/[0-9]/i", $_POST["password"])){
        die("Password must contain at least one number");
    }

    // Password must match with password previously entered. Stop script and print error message.
    if($_POST["password"] != $_POST["confirm-password"]){
        die("Password does not match");
    }

    // hash password for security reasons.
    $password_hash = password_hash($_POST["password"], PASSWORD_DEFAULT);

    // validate country if country is not in the $countries array. Stop script and print error message.
    $countries = array('USA', 'Canada', 'UK', 'Brazil', 'Germany');
    if(isset ($_POST ['country']) && ! in_array($_POST['country'], $countries)){
        die("Invalid country");
    }

    // Require database.php file to get connection to database.
    $mysqli = require __DIR__ . "/database.php";

    // Insert new user into database.
    $sql = "INSERT INTO registered_users(name, email, password_hash, country) VALUES (?, ?, ?, ?)";

    // Initiliaze statement and return object. Suitable for preparing sql stmts.
    $stmt = $mysqli->stmt_init();

    // Prepare sql stmt for execution. 
    // Passing the sql string into the prepare method as an argument.
    // If there is an error with the sql stmt print error message.
    if(! $stmt->prepare($sql)){
        die("Error in your sql stmt" . $stmt->error);
    }

    // Bind the parameters to the sql stmt object.
    $stmt->bind_param("ssss",
                        $_POST["name"],
                        $_POST["email"],
                        $password_hash,
                        $_POST["country"]);

    // Call the execute method on the statment object. Exectute the sql stmt.
    // Returns true if the sql stmt was executed successfully and false otherwise.
    // Print error description and error code. 
    if($stmt->execute()){
        // Redirect URL to register_success.html if sql stmt was executed successfully.
        header ("Location: ../scripts/register_success.html");
        exit;
    }
    else{
        // Check if error message is a duplicate entry error. If so print error message.
        // else if not print error message and error code.
        if($mysqli->errno === 1062){
            die("Email already exists");
        }else{
            die($mysqli->error . " " . $mysqli->errno);
        }
    }