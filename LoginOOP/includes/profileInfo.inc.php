<?php

session_start();
if($_SERVER["REQUEST_METHOD"]  == "POST"){

    $userId = $_SESSION['userid'];
    $userUid = $_SESSION['useruid'];
    $about = htmlspecialchars($_POST["about"], ENT_QUOTES ,"UTF-8");
    $introTitle = htmlspecialchars($_POST["introtitle"], ENT_QUOTES ,"UTF-8");
    $introText = htmlspecialchars($_POST["introtext"], ENT_QUOTES ,"UTF-8");

    include "../classes/dbh.class.php";
    include "../classes/profileInfo.class.php";
    include "../classes/profileinfo-contr.class.php";

    $profileInfo = new ProfileinfoContr($userId,$userUid);

    $profileInfo->updateProfileInfo($about,$introTitle,$introText);

    header("location:../profile.php?error=none");

}