<?php include('partials-front/menu.php'); ?>

<section class="categories" style="padding-top: 6rem;">
    <div class="container">
        <h1 class="section-title text-center">Browse by Category</h1>

        <div class="box-grid">
            <?php 
                $sql = "SELECT * FROM tbl_category WHERE active='Yes'";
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
                                <a href="<?php echo SITEURL; ?>category-foods.php?category_id=<?php echo intval($id); ?>" class="btn btn-primary" style="margin-top: 1rem; padding: 0.5rem 1rem; font-size: 0.8rem;">View Foods</a>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<div class='error text-center'>No categories found.</div>";
                }
            ?>
        </div>
        <div class="clearfix"></div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>