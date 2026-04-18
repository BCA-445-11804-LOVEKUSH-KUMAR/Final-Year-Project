<?php 

    //Include constants.php file here
    include_once('../config/constants.php');

    // 1. get the ID of Admin to be deleted
    if(isset($_GET['id'])) {
        $id = $_GET['id'];

        //2. Create SQL Query to Delete Admin (USING PREPARED STATEMENTS)
        $sql = "DELETE FROM tbl_admin WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "i", $id);

        //Execute the Query
        $res = mysqli_stmt_execute($stmt);

        // Check whether the query executed successfully or not
        if($res==true)
        {
            //Query Executed Successully and Admin Deleted
            //echo "Admin Deleted";
            //Create SEssion Variable to Display Message
            $_SESSION['delete'] = "<div class='success'>Admin Deleted Successfully.</div>";
            //Redirect to Manage Admin Page
            header('location:'.SITEURL.'admin/manage-admin.php');
        }
        else
        {
            //Failed to Delete Admin
            //echo "Failed to Delete Admin";

            $_SESSION['delete'] = "<div class='error'>Failed to Delete Admin. Try Again Later.</div>";
            header('location:'.SITEURL.'admin/manage-admin.php');
        }
    } else {
        $_SESSION['delete'] = "<div class='error'>Invalid Admin ID.</div>";
        header('location:'.SITEURL.'admin/manage-admin.php');
    }

    //3. Redirect to Manage Admin page with message (success/error)

?>
