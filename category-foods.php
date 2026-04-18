<?php include('partials-front/menu.php'); ?>

<?php 
    if(isset($_GET['category_id'])) {
        $category_id = intval($_GET['category_id']);
        // SQL to get category title
        $sql = "SELECT title FROM tbl_category WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $category_id);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        
        if($row = mysqli_fetch_assoc($res)) {
            $category_title = $row['title'];
        } else {
            // Category not found
            header('location:'.SITEURL);
            exit;
        }
    } else {
        header('location:'.SITEURL);
        exit;
    }
?>

<section class="food-search text-center" style="padding: 4rem 0;">
    <div class="container">
        <h1 class="section-title">Foods in "<?php echo htmlspecialchars($category_title); ?>"</h1>
    </div>
</section>

<section class="food-menu">
    <div class="container">
        <div class="food-menu-container">
            <?php 
                // SQL to get foods based on category
                $sql2 = "SELECT * FROM tbl_food WHERE category_id=?";
                $stmt2 = mysqli_prepare($conn, $sql2);
                mysqli_stmt_bind_param($stmt2, "i", $category_id);
                mysqli_stmt_execute($stmt2);
                $res2 = mysqli_stmt_get_result($stmt2);
                
                $count2 = mysqli_num_rows($res2);

                if($count2 > 0) {
                    while($row2 = mysqli_fetch_assoc($res2)) {
                        $id = $row2['id'];
                        $title = $row2['title'];
                        $price = $row2['price'];
                        $description = $row2['description'];
                        $image_name = $row2['image_name'];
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
                            <h3 style='color: var(--light-300);'>No foods found in this category yet.</h3>
                            <a href='categories.php' class='btn btn-primary' style='margin-top: 1.5rem;'>Back to Categories</a>
                          </div>";
                }
            ?>
        </div>
        <div class="clearfix"></div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>