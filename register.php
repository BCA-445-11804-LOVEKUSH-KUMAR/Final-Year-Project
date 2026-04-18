<?php
    include_once('config/constants.php');

    $showAlert = false; 
    $showError = false; 
    $exists = false;
        
    if($_SERVER["REQUEST_METHOD"] == "POST") {
        $username = mysqli_real_escape_string($conn, $_POST["username"]); 
        $password = $_POST["password"]; 
        $cpassword = $_POST["cpassword"];
        $customer_name = mysqli_real_escape_string($conn, $_POST["customer_name"]);
        $customer_email = mysqli_real_escape_string($conn, $_POST["customer_email"]);
        $customer_contact = mysqli_real_escape_string($conn, $_POST["customer_contact"]);
        $customer_address = mysqli_real_escape_string($conn, $_POST["customer_address"]);
        
        // Check if username exists
        $sql = "SELECT id FROM users WHERE username=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "s", $username);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $num = mysqli_num_rows($result); 
        
        if($num == 0) {
            if($password == $cpassword) {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $sql = "INSERT INTO users (username, password, customer_name, customer_email, customer_contact, customer_address, created_at) 
                        VALUES (?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP)";
        
                $stmt2 = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt2, "ssssss", $username, $hash, $customer_name, $customer_email, $customer_contact, $customer_address);
                $result2 = mysqli_stmt_execute($stmt2);
        
                if ($result2) {
                    $showAlert = true; 
                } else {
                    $showError = "Registration failed. Please try again.";
                }
            } else { 
                $showError = "Passwords do not match"; 
            }      
        } else {
            $exists = "Username not available"; 
        } 
    }
?>

<?php include('partials-front/menu.php'); ?>

<section class="register-section" style="padding: 6rem 0;">
    <div class="container">
        <h1 class="section-title text-center">Join the FoodHub Family</h1>

        <div class="order" style="max-width: 700px; margin: 0 auto;">
            <p class="text-center" style="color: var(--light-300); margin-bottom: 2rem;">Create your account to start ordering delicious food.</p>

            <?php
                if($showAlert) {
                    echo '<div class="success text-center" style="margin-bottom: 2rem;">
                            <strong>Success!</strong> Your account is created. You can now <a href="login.php" style="color: white; text-decoration: underline;">Login</a>.
                          </div>';
                }
                if($showError) {
                    echo '<div class="error text-center" style="margin-bottom: 2rem;">
                            <strong>Error!</strong> '. $showError.'
                          </div>';
                }
                if($exists) {
                    echo '<div class="error text-center" style="margin-bottom: 2rem;">
                            <strong>Error!</strong> '. $exists.'
                          </div>';
                }
            ?>

            <form action="" method="post">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div>
                        <label class="order-label">Username</label>
                        <input type="text" name="username" class="input-responsive" placeholder="Pick a unique username" required>
                    </div>
                    <div>
                        <label class="order-label">Full Name</label>
                        <input type="text" name="customer_name" class="input-responsive" placeholder="Enter your full name" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div>
                        <label class="order-label">Password</label>
                        <input type="password" name="password" class="input-responsive" placeholder="Create a password" required>
                    </div>
                    <div>
                        <label class="order-label">Confirm Password</label>
                        <input type="password" name="cpassword" class="input-responsive" placeholder="Repeat your password" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
                    <div>
                        <label class="order-label">Email</label>
                        <input type="email" name="customer_email" class="input-responsive" placeholder="Enter your email" required>
                    </div>
                    <div>
                        <label class="order-label">Phone</label>
                        <input type="tel" name="customer_contact" class="input-responsive" placeholder="10-digit mobile number" required pattern="[0-9]{10}">
                    </div>
                </div>

                <label class="order-label">Delivery Address</label>
                <textarea name="customer_address" rows="4" class="input-responsive" placeholder="Where should we deliver your food?" required></textarea>

                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 1rem; padding: 1rem; font-size: 1.1rem;">Create Account</button>
            </form>

            <p class="text-center" style="margin-top: 2rem; color: var(--light-300);">Already have an account? <a href="portal.php" style="color: var(--primary); font-weight: 600;">Login here</a></p>
        </div>
    </div>
</section>

<?php include('partials-front/footer.php'); ?>