<?php include_once('config/constants.php'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Foodhub - Premium Food Ordering</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>

<body>
    <!-- Navbar Section Starts Here -->
    <header class="navbar">
        <div class="container">
            <div class="logo">
                <a href="<?php echo SITEURL; ?>" title="Logo">
                    <img src="images/logo.png" alt="Restaurant Logo" class="img-responsive">
                </a>
            </div>

            <nav class="menu">
                <ul>
                    <li>
                        <a href="<?php echo SITEURL; ?>">Home</a>
                    </li>
                    <li>
                        <a href="<?php echo SITEURL; ?>categories.php">Categories</a>
                    </li>
                    <li>
                        <a href="<?php echo SITEURL; ?>foods.php">Foods</a>
                    </li>
                    <li>            
                        <?php
                        if(empty($_SESSION["u_id"]))
                        {
                            echo '<a href="portal.php" class="btn btn-primary" style="padding: 0.5rem 1.2rem; font-size: 0.9rem;">Login</a>';
                        }
                        else
                        {
                            echo '<a href="myorders.php" style="margin-right: 1.5rem;">My Orders</a>';
                            echo '<a href="logout.php" class="btn btn-primary" style="padding: 0.5rem 1.2rem; font-size: 0.9rem;">Logout</a>';
                        }
                        ?>
                    </li>
                </ul>
            </nav>

            <div class="clearfix"></div>
        </div>
    </header>
    <!-- Navbar Section Ends Here -->