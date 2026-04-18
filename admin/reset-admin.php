<?php 
    include('../config/constants.php');

    $username = "admin";
    $password = "admin";
    // Hash the password using Bcrypt
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // SQL to Update Admin
    $sql = "UPDATE tbl_admin SET username=?, password=? WHERE id = (SELECT id FROM (SELECT id FROM tbl_admin ORDER BY id ASC LIMIT 1) as t)";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ss", $username, $hashed_password);
    
    if(mysqli_stmt_execute($stmt))
    {
        echo "<h1>Success!</h1>";
        echo "<p>Admin credentials have been reset.</p>";
        echo "<ul>";
        echo "<li><strong>Username:</strong> admin</li>";
        echo "<li><strong>Password:</strong> admin</li>";
        echo "</ul>";
        echo "<p><a href='login.php'>Go to Login Page</a></p>";
        echo "<p><em>Note: Please delete this file (admin/reset-admin.php) after use for security.</em></p>";
    }
    else
    {
        echo "<h1>Failed!</h1>";
        echo "<p>Error: " . mysqli_error($conn) . "</p>";
    }
    mysqli_stmt_close($stmt);
?>
