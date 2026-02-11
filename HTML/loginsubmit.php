<?php
if(!isset($_SESSION)){
  session_start();
}
include("include/db.php");

if($_SERVER['REQUEST_METHOD'] == "POST")
{
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    if(!empty($email) && !empty($password))
    {
        $query_login = "SELECT * FROM users 
                        WHERE (email = '$email') 
                          AND (password = '$password') 
                          AND (status = '1') 
                        LIMIT 1";
        $result = mysqli_query($conn, $query_login);

        if($result && mysqli_num_rows($result) > 0) 
        {
            $fetch_login = mysqli_fetch_assoc($result);

            $_SESSION['userID']   = $fetch_login['user_id'];
            $_SESSION['Username'] = $fetch_login['f_name'];
            $_SESSION['role_id']  = $fetch_login['role_id'];

            // Return role_id as response
            echo $fetch_login['role_id'];
        } else {
            echo "no";
        }
    }
    else {
        echo "no";
    }
}
?>