<?php
// print_r($_POST);

if($_SERVER["REQUEST_METHOD"] == "POST"){
    //Grabbing the Data
    $uid = htmlspecialchars($_POST["uid"],ENT_QUOTES, 'UTF-8');
    $pwd = htmlspecialchars($_POST["pwd"],ENT_QUOTES, 'UTF-8');
    $pwdRepeat = htmlspecialchars($_POST["pwdRepeat"],ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($_POST["email"],ENT_QUOTES, 'UTF-8');

    
    //Instantiate SignupContr class
    include "../classes/dbh.class.php";
    include "../classes/signup.class.php";
    include "../classes/signup-contr.class.php";
    $signup = new SignupContr($uid,$pwd,$pwdRepeat,$email);

    //Running error handlers and user signup


    $signup->signupUser();
    $userId = $signup->fetchUserId($uid);





    //Instantiate ProfileInfoContr class
    
    include "../classes/profileinfo.class.php";
    include "../classes/profileinfo-contr.class.php";
    $profileInfo = new ProfileinfoContr($userId,$uid);
    $profileInfo->defaultProfileInfo();

    header('location:../profile.php?error=none');
}
