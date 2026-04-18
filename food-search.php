<?php include('partials-front/menu.php'); ?>

<section class="food-search text-center" style="padding: 4rem 0;">
    <div class="container">
        <?php 
            // Get the search keyword
            $search = isset($_POST['search']) ? mysqli_real_escape_string($conn, $_POST['search']) : '';
        ?>
        <h1 class="section-title">Results for "<?php echo htmlspecialchars($search); ?>"</h1>
        <form action="<?php echo SITEURL; ?>food-search.php" method="POST" class="search-form" style="max-width: 500px;">
            <input type="search" name="search" value="<?php echo htmlspecialchars($search); ?>" required>
            <button type="submit" name="submit" class="btn btn-primary">Search Again</button>
        </form>
    </div>
</section>

<section class="food-menu">
    <div class="container">
        <div class="food-menu-container">
            <?php 
                // SQL query to get foods based on search keyword
                // Use prepared statement for security
                $search_query = "%$search%";
                $sql = "SELECT * FROM tbl_food WHERE title LIKE ? OR description LIKE ?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "ss", $search_query, $search_query);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);
                
                $count = mysqli_num_rows($res);

                if($count > 0) {
                    while($row = mysqli_fetch_assoc($res)) {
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
                    echo "<div class='text-center' style='width:100%; padding: 4rem;'>
                            <h3 style='color: var(--light-300);'>Sorry, couldn't find anything for \"".htmlspecialchars($search)."\".</h3>
                            <p style='margin-top: 1rem;'>Try searching for something else or view our full menu.</p>
                            <a href='foods.php' class='btn btn-primary' style='margin-top: 1.5rem;'>Go to Menu</a>
                          </div>";
                }
            ?>
        </div>
        <div class="clearfix"></div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>