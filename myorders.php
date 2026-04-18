<?php include('partials-front/menu.php'); ?>

<section class="my-orders" style="padding: 6rem 0;">
    <div class="container">
        <h1 class="section-title text-center">Your Order History</h1>

        <?php 
            if(empty($_SESSION["u_id"])) {
                header('location:'.SITEURL.'portal.php');
                exit;
            }
            $u_id = intval($_SESSION['u_id']);
        ?>

        <div class="orders-container" style="display: grid; gap: 1.5rem; margin-top: 3rem;">
            <?php 
                // Use prepared statement for security
                $sql = "SELECT * FROM tbl_order WHERE u_id=? ORDER BY id DESC";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "i", $u_id);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                
                $count = mysqli_num_rows($res);

                if($count > 0) {
                    while($row = mysqli_fetch_assoc($res)) {
                        $food = $row['food'];
                        $price = $row['price'];
                        $qty = $row['qty'];
                        $total = $row['total'];
                        $order_date = $row['order_date'];
                        $status = $row['status'];
                        
                        $status_class = "";
                        if($status == "Ordered") $status_class = "warning";
                        if($status == "On Delivery") $status_class = "accent";
                        if($status == "Delivered") $status_class = "success";
                        if($status == "Cancelled") $status_class = "error";
                        ?>
                        
                        <div class="order-card" style="background: var(--glass-bg); border: 1px solid var(--glass-border); padding: 1.5rem; border-radius: var(--radius-lg); display: flex; justify-content: space-between; align-items: center; backdrop-filter: var(--blur);">
                            <div class="order-info">
                                <h3 style="font-size: 1.4rem; color: white;"><?php echo htmlspecialchars($food); ?></h3>
                                <p style="color: var(--light-300); font-size: 0.9rem;">Ordered on: <?php echo date('M d, Y', strtotime($order_date)); ?></p>
                                <div style="display: flex; gap: 2rem; margin-top: 1rem;">
                                    <div>
                                        <div style="font-size: 0.75rem; text-transform: uppercase; color: var(--light-300); margin-bottom: 0.2rem;">Qty</div>
                                        <div style="font-weight: 600;"><?php echo htmlspecialchars($qty); ?></div>
                                    </div>
                                    <div>
                                        <div style="font-size: 0.75rem; text-transform: uppercase; color: var(--light-300); margin-bottom: 0.2rem;">Total</div>
                                        <div style="font-weight: 600; color: var(--primary);">₹<?php echo htmlspecialchars($total); ?></div>
                                    </div>
                                </div>
                            </div>

                            <div class="order-status" style="text-align: right;">
                                <span style="display: inline-block; padding: 0.5rem 1rem; border-radius: 50px; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; background: var(--<?php echo $status_class; ?>); color: white; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
                                    <?php echo htmlspecialchars($status); ?>
                                </span>
                            </div>
                        </div>

                        <?php
                    }
                } else {
                    echo "<div class='text-center' style='padding: 4rem; background: var(--glass-bg); border-radius: var(--radius-lg); border: 1px solid var(--glass-border);'>
                            <p style='color: var(--light-300); font-size: 1.1rem;'>You haven't placed any orders yet.</p>
                            <a href='foods.php' class='btn btn-primary' style='margin-top: 1.5rem;'>Order Something Delicious</a>
                          </div>";
                }
            ?>
        </div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>