<?php
    // Use existing session
    session_start();

    // Destroy existing user session
    session_destroy();

    // Redirect page to index.php
    header("Location: index.php");
    // Exit script
    exit;