<?php 

include('../config/koneksi.php');


ob_start();
session_start();

if(isset($_POST['login']))
{
    $username = $_POST['username'];
    $password = $_POST['password'];

    echo $query = "SELECT * FROM admin WHERE username='$username' AND password='$password' ";
    $q = mysqli_query($konek, $query);

    $cek = mysqli_num_rows($q);

    if($cek > 0)
    {
        $_SESSION['username'] = $username;
        $_SESSION['password'] = $password;

        header("location:index.php");
    }else{
        // echo "salah";
        echo "<script>
            alert('Login gagal! Username atau password salah.');
            window.location.href = '../index.php';
          </script>";
        //header("location:../login.php?error=1");
    }
    
}else{
    echo "<script>
            alert('Login gagal! Lengkapi username dan password.');
            window.location.href = '../index.php';
          </script>";
    //header("location:../login.php?error=0");
}


// print_r($_POST);



?>