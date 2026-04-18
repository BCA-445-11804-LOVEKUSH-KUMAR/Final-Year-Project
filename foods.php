<?php include('partials-front/menu.php'); ?>

<section class="food-search text-center" style="padding: 4rem 0;">
    <div class="container">
        <h1 class="section-title">Our Full Menu</h1>
        <form action="<?php echo SITEURL; ?>food-search.php" method="POST" class="search-form" style="max-width: 500px;">
            <input type="search" name="search" placeholder="Search for something specific..." required>
            <button type="submit" name="submit" class="btn btn-primary">Search</button>
        </form>
    </div>
</section>

<section class="food-menu">
    <div class="container">
        <div class="food-menu-container">
            <?php 
                $sql = "SELECT * FROM tbl_food WHERE active='Yes'";
                $res = mysqli_query($conn, $sql);
                $count = mysqli_num_rows($res);

                if($count > 0) {
                    while($row = mysqli_fetch_assoc($res)) {
                        $id = $row['id'];
                        $title = $row['title'];
                        $description = $row['description'];
                        $price = $row['price'];
                        $image_name = $row['image_name'];
                        ?>
                        <div class="food-menu-box">
                            <div class="food-menu-img">
                                <?php 
                                    if($image_name == "") {
                                        echo "<div class='error'>Image not Available.</div>";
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
                    echo "<div class='error text-center'>No foods found.</div>";
                }
            ?>
        </div>
        <div class="clearfix"></div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>