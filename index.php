<?php include('partials-front/menu.php'); ?>

<!-- Food Search Section Starts Here -->
<section class="food-search text-center">
    <div class="container">
        <h1 class="section-title">Hungry? You're in the right place.</h1>
        <form action="<?php echo SITEURL; ?>food-search.php" method="POST" class="search-form">
            <input type="search" name="search" placeholder="Search for delicious food..." required>
            <button type="submit" name="submit" class="btn btn-primary">Search</button>
        </form>
    </div>
</section>
<!-- Food Search Section Ends Here -->

<?php 
    if(isset($_SESSION['order'])) {
        echo '<div class="container" style="margin-top: 2rem;">'.$_SESSION['order'].'</div>';
        unset($_SESSION['order']);
    }
?>

<!-- Categories Section Starts Here -->
<section class="categories">
    <div class="container">
        <h2 class="section-title text-center">Explore by Category</h2>

        <div class="box-grid">
            <?php 
                $sql = "SELECT * FROM tbl_category WHERE active='Yes' AND featured='Yes' LIMIT 3";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);

                if($count > 0) {
                    while($row = mysqli_fetch_assoc($res)) {
                        $id = $row['id'];
                        $title = $row['title'];
                        $image_name = $row['image_name'];
                        ?>
                        <div class="box-3">
                            <?php 
                                if($image_name == "") {
                                    echo "<div class='error'>Image not Available</div>";
                                } else {
                                    ?>
                                    <img src="<?php echo SITEURL; ?>images/category/<?php echo htmlspecialchars($image_name); ?>" alt="<?php echo htmlspecialchars($title); ?>">
                                    <?php
                                }
                            ?>
                            <div class="float-text">
                                <h3><?php echo htmlspecialchars($title); ?></h3>
                                <a href="<?php echo SITEURL; ?>category-foods.php?category_id=<?php echo intval($id); ?>" class="btn btn-primary" style="margin-top: 1rem; padding: 0.5rem 1rem; font-size: 0.8rem;">Explore</a>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='error'>No categories found.</div>";
                }
            ?>
        </div>
        <div class="clearfix"></div>
    </div>
</section>
<!-- Categories Section Ends Here -->

<!-- Food Menu Section Starts Here -->
<section class="food-menu">
    <div class="container">
        <h2 class="section-title text-center">Our Featured Specialties</h2>

        <div class="food-menu-container">
            <?php 
                $sql2 = "SELECT * FROM tbl_food WHERE active='Yes' AND featured='Yes' LIMIT 6";
                $res2 = mysqli_query($conn, $sql2);
                $count2 = mysqli_num_rows($res2);

                if($count2 > 0) {
                    while($row = mysqli_fetch_assoc($res2)) {
                        $id = $row['id'];
                        $title = $row['title'];
                        $price = $row['price'];
                        $description = $row['description'];
                        $image_name = $row['image_name'];
                        ?>
                        <div class="food-menu-box">
                            <div class="food-menu-img">
                                <?php 
                                    if($image_name == "") {
                                        echo "<div class='error'>Image not available.</div>";
                                    } else {
                                        ?>
                                        <img src="<?php echo SITEURL; ?>images/food/<?php echo htmlspecialchars($image_name); ?>" alt="<?php echo htmlspecialchars($title); ?>">
                                        <?php
                                    }
                                ?>
                            </div>

                            <div class="food-menu-desc">
                                <h4><?php echo htmlspecialchars($title); ?></h4>
                                <p class="food-price">₹<?php echo htmlspecialchars($price); ?></p>
                                <p class="food-detail"><?php echo htmlspecialchars($description); ?></p>
                                <a href="<?php echo SITEURL; ?>order.php?food_id=<?php echo intval($id); ?>" class="btn btn-primary" style="font-size: 0.9rem;">Order Now</a>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='error'>No featured foods found.</div>";
                }
            ?>
        </div>

        <div class="text-center" style="margin-top: 4rem;">
            <a href="<?php echo SITEURL; ?>foods.php" class="btn" style="background: var(--glass-bg); border: 1px solid var(--glass-border);">View Full Menu</a>
        </div>
    </div>
</section>
<!-- Food Menu Section Ends Here -->

<?php include('partials-front/footer.php'); ?>