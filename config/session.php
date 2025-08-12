<?php 
session_start();

if(!isset($_SESSION['username']) && !isset($_SESSION['password']) )
{
    // echo "salah";
        echo "<script>
            alert('Login gagal! Username atau password salah.');
            window.location.href = '../index.php';
          </script>";
        //header("location:../login.php?error=1");
}


?>