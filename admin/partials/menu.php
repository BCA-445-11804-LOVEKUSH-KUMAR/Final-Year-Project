<?php 

    include_once('../config/constants.php'); 
    include('login-check.php');

?>


<html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>FoodHub - Admin Panel</title>
        
        <!-- Google Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
        
        <link rel="stylesheet" href="../css/admin.css">
    </head>
    
    <body>
        <!-- Menu Section Starts -->
        <div class="menu text-center">
            <div class="wrapper">
                <ul>
                    <li><a href="index.php">Dashboard</a></li>
                    <li><a href="manage-admin.php">Admins</a></li>
                    <li><a href="manage-users.php">Users</a></li>
                    <li><a href="manage-category.php">Categories</a></li>
                    <li><a href="manage-food.php">Foods</a></li>
                    <li><a href="manage-order.php">Orders</a></li>
                    <li><a href="logout.php" style="color: var(--primary);">Logout</a></li>
                </ul>
            </div>
        </div>
        <!-- Menu Section Ends -->