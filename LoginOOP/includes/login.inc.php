<?php
if($_SERVER["REQUEST_METHOD" ]== "POST"){

    $uid = htmlspecialchars($_POST["uid"],ENT_QUOTES, 'UTF-8');
    $pwd = htmlspecialchars($_POST["pwd"],ENT_QUOTES, 'UTF-8');


    include "../classes/dbh.class.php";
    include "../classes/login.class.php";
    include "../classes/login-contr.class.php";

    $login = new LoginContr($uid,$pwd);

    $login->LoginUser();

    header('location:../profile.php?error=none');

}    