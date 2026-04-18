<?php include('partials/menu.php'); ?>

<div class="main-content">
    <div class="wrapper">
        <h1>Change Password</h1>
        <br><br>

        <?php 
            if(isset($_GET['id']))
            {
                $id=$_GET['id'];
            }
        ?>

        <form action="" method="POST">
        
            <table class="tbl-30">
                <tr>
                    <td>Current Password: </td>
                    <td>
                        <input type="password" name="current_password" placeholder="Current Password">
                    </td>
                </tr>

                <tr>
                    <td>New Password:</td>
                    <td>
                        <input type="password" name="new_password" placeholder="New Password">
                    </td>
                </tr>

                <tr>
                    <td>Confirm Password: </td>
                    <td>
                        <input type="password" name="confirm_password" placeholder="Confirm Password">
                    </td>
                </tr>

                <tr>
                    <td colspan="2">
                        <input type="hidden" name="id" value="<?php echo $id; ?>">
                        <input type="submit" name="submit" value="Change Password" class="btn-secondary">
                    </td>
                </tr>

            </table>

        </form>

    </div>
</div>

<?php 

            //CHeck whether the Submit Button is Clicked on Not
            if(isset($_POST['submit']))
            {
                //1. Get the Data from Form
                $id = $_POST['id'];
                $current_password = $_POST['current_password'];
                $new_password = $_POST['new_password'];
                $confirm_password = $_POST['confirm_password'];

                //2. Check whether the user with current ID exists (USING PREPARED STATEMENTS)
                $sql = "SELECT * FROM tbl_admin WHERE id=?";
                $stmt = mysqli_prepare($conn, $sql);
                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
                $res = mysqli_stmt_get_result($stmt);

                if($res && mysqli_num_rows($res) == 1)
                {
                    $row = mysqli_fetch_assoc($res);
                    $db_password = $row['password'];
                    $password_matched = false;

                    // Verify current password (Bcrypt or MD5 fallback)
                    if(password_verify($current_password, $db_password))
                    {
                        $password_matched = true;
                    }
                    else if(md5($current_password) === $db_password)
                    {
                        $password_matched = true;
                    }

                    if($password_matched)
                    {
                        //Check whether the new password and confirm match or not
                        if($new_password === $confirm_password)
                        {
                            //Update the Password using Bcrypt
                            $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);
                            $sql2 = "UPDATE tbl_admin SET password=? WHERE id=?";
                            $stmt2 = mysqli_prepare($conn, $sql2);
                            mysqli_stmt_bind_param($stmt2, "si", $hashed_new_password, $id);
                            
                            //Execute the Query
                            $res2 = mysqli_stmt_execute($stmt2);

                            //CHeck whether the query exeuted or not
                            if($res2==true)
                            {
                                $_SESSION['change-pwd'] = "<div class='success'>Password Changed Successfully. </div>";
                                header('location:'.SITEURL.'admin/manage-admin.php');
                                exit;
                            }
                            else
                            {
                                $_SESSION['change-pwd'] = "<div class='error'>Failed to Change Password. </div>";
                                header('location:'.SITEURL.'admin/manage-admin.php');
                                exit;
                            }
                        }
                        else
                        {
                            $_SESSION['pwd-not-match'] = "<div class='error'>New Password and Confirm Password Did not Match. </div>";
                            header('location:'.SITEURL.'admin/manage-admin.php');
                            exit;
                        }
                    }
                    else
                    {
                        $_SESSION['user-not-found'] = "<div class='error'>Current Password is Incorrect. </div>";
                        header('location:'.SITEURL.'admin/manage-admin.php');
                        exit;
                    }
                }
                else
                {
                    $_SESSION['user-not-found'] = "<div class='error'>User Not Found. </div>";
                    header('location:'.SITEURL.'admin/manage-admin.php');
                    exit;
                }
            }

?>


<?php include('partials/footer.php'); ?>