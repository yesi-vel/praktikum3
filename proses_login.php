<?php

$username = $_POST['username'];
$password = $_POST['password'];

// login dummy (tanpa database)
if($username == "admin" && $password == "123"){

    header("Location: home.php");

} else {

    echo "Login gagal<br><br>";
    echo "<a href='login.php'>Coba lagi</a>";

}

?>