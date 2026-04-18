
<?php include('partials/menu.php'); ?>

        <!-- Main Content Section Starts -->
        <div class="main-content">
            <div class="wrapper">
                <h1>Dashboard</h1>
                
                <?php 
                    if(isset($_SESSION['login']))
                    {
                        echo $_SESSION['login'];
                        unset($_SESSION['login']);
                    }
                ?>

                <div class="row">
                    <div class="col-4">
                        <?php 
                            $sql = "SELECT id FROM tbl_category";
                            $res = mysqli_query($conn, $sql);
                            $count = mysqli_num_rows($res);
                        ?>
                        <h1><?php echo intval($count); ?></h1>
                        <p>Categories</p>
                    </div>

                    <div class="col-4">
                        <?php 
                            $sql2 = "SELECT id FROM tbl_food";
                            $res2 = mysqli_query($conn, $sql2);
                            $count2 = mysqli_num_rows($res2);
                        ?>
                        <h1><?php echo intval($count2); ?></h1>
                        <p>Foods</p>
                    </div>

                    <div class="col-4">
                        <?php 
                            $sql3 = "SELECT id FROM tbl_order";
                            $res3 = mysqli_query($conn, $sql3);
                            $count3 = mysqli_num_rows($res3);
                        ?>
                        <h1><?php echo intval($count3); ?></h1>
                        <p>Total Orders</p>
                    </div>

                    <div class="col-4">
                        <?php 
                            $sql3 = "SELECT id FROM users";
                            $res3 = mysqli_query($conn, $sql3);
                            $count3 = mysqli_num_rows($res3);
                        ?>
                        <h1><?php echo intval($count3); ?></h1>
                        <p>Total Users</p>
                    </div>

                    <div class="col-4">
                        <?php 
                            $sql4 = "SELECT SUM(total) AS Total FROM tbl_order WHERE status='Delivered'";
                            $res4 = mysqli_query($conn, $sql4);
                            $row4 = mysqli_fetch_assoc($res4);
                            $total_revenue = $row4['Total'];
                        ?>
                        <h1>₹<?php echo htmlspecialchars(number_format($total_revenue, 2)); ?></h1>
                        <p>Revenue Generated</p>
                    </div>
                </div>

            </div>
        </div>
        <!-- Main Content Section Ends -->

<?php include('partials/footer.php') ?>