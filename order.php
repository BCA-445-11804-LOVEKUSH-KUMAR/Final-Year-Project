<?php 
    include_once('config/constants.php');

    if(isset($_GET['food_id'])) {
        $food_id = $_GET['food_id'];
        // SQL to get food details
        $sql = "SELECT * FROM tbl_food WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $food_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $count = mysqli_num_rows($res);
        
        if($count == 1) {
            $row = mysqli_fetch_assoc($res);
            $title = $row['title'];
            $price = $row['price'];
            $image_name = $row['image_name'];
        } else {
            header('location:'.SITEURL);
            exit;
        }
    } else {
        header('location:'.SITEURL);
        exit;
    }

    if(isset($_POST['submit'])) {
        $food = $_POST['food'];
        $price = floatval($_POST['price']); // Ensure it's a number
        $qty = intval($_POST['qty']);      // Ensure it's an integer
        $total = $price * $qty;
        $order_date = date("Y-m-d H:i:s"); // Correct 24h format for MySQL
        $status = "Ordered";
        $customer_name = $_POST['full-name'];
        $customer_contact = $_POST['contact'];
        $customer_email = $_POST['email'];
        $customer_address = $_POST['address'];
        $u_id = isset($_SESSION['u_id']) ? intval($_SESSION['u_id']) : 0;

        $sql2 = "INSERT INTO tbl_order SET 
            food = ?,
            price = ?,
            qty = ?,
            total = ?,
            order_date = ?,
            status = ?,
            u_id = ?
        ";

        $stmt2 = mysqli_prepare($conn, $sql2);
        mysqli_stmt_bind_param($stmt2, "sddissi", $food, $price, $qty, $total, $order_date, $status, $u_id);
        $res2 = mysqli_stmt_execute($stmt2);

        if($res2 == true) {
            $_SESSION['order'] = "<div class='success text-center'>Food Ordered Successfully.</div>";
            header('location:'.SITEURL);
            exit;
        } else {
            $_SESSION['order'] = "<div class='error text-center'>Failed to Order Food.</div>";
            header('location:'.SITEURL);
            exit;
        }
    }
?>
<?php include('partials-front/menu.php'); ?>

<section class="order-flow" style="padding: 6rem 0;">
    <div class="container">
        <h1 class="section-title text-center">Complete Your Order</h1>

        <form action="" method="POST" class="order">
            <div class="selected-food" style="display: flex; gap: 2rem; background: rgba(255, 255, 255, 0.03); padding: 1.5rem; border-radius: var(--radius-lg); margin-bottom: 2rem; border: 1px solid var(--glass-border);">
                <div class="food-menu-img" style="width: 150px; height: 150px;">
                    <?php 
                        if($image_name == "") {
                            echo "<div class='error'>Image not Available</div>";
                        } else {
                            ?>
                            <img src="<?php echo SITEURL; ?>images/food/<?php echo htmlspecialchars($image_name); ?>" alt="<?php echo htmlspecialchars($title); ?>" style="width: 100%; height: 100%; object-fit: cover; border-radius: var(--radius-md);">
                            <?php
                        }
                    ?>
                </div>

                <div class="food-menu-desc">
                    <h3 style="font-size: 1.8rem;"><?php echo htmlspecialchars($title); ?></h3>
                    <input type="hidden" name="food" value="<?php echo htmlspecialchars($title); ?>">
                    <p class="food-price">₹<?php echo htmlspecialchars($price); ?></p>
                    <input type="hidden" name="price" value="<?php echo htmlspecialchars($price); ?>">

                    <div class="order-label" style="margin-top: 1rem;">Quantity</div>
                    <input type="number" name="qty" class="input-responsive" value="1" min="1" required style="max-width: 150px; margin-bottom: 0;">
                </div>
            </div>

            <fieldset style="border: none; padding: 0;">
                <legend class="order-legend">Delivery Details</legend>
                
                <div class="order-label">Full Name</div>
                <input type="text" name="full-name" placeholder="Enter your full name" class="input-responsive" required>

                <div class="order-label">Phone Number</div>
                <input type="tel" name="contact" placeholder="Enter your contact number" class="input-responsive" required>

                <div class="order-label">Email Address</div>
                <input type="email" name="email" placeholder="Enter your email" class="input-responsive" required>

                <div class="order-label">Delivery Address</div>
                <textarea name="address" rows="5" placeholder="Enter your full address" class="input-responsive" required></textarea>

                <input type="submit" name="submit" value="Confirm Order" class="btn btn-primary" style="width: 100%; font-size: 1.1rem; padding: 1rem;">
            </fieldset>
        </form>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>