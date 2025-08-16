<!DOCTYPE html>
<?php
session_start();
if(!empty($_SESSION['userid'])){
  $userId = $_SESSION['userid'];
}
if(!empty($_SESSION['userid2'])){
  $userId=$_SESSION['userid2'];
}
?>
<?php
include "classes/dbh.class.php";
include "classes/profileinfo.class.php";
include "classes/profileinfo-view.class.php";

$profileInfo = new ProfileinfoView($userId);
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/bootstrap-grid.css">
    <link rel="stylesheet" href="css/bootstrap-reboot.css">
    <link rel="stylesheet" href="js/bootstrap.js">
    <link rel="stylesheet" href="js/bootstrap.min.js">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" integrity="sha384-xOolHFLEh07PJGoPkLv1IbcEPTNtaed2xpHsD9ESMhqIYd0nLMwNLD69Npy4HI+N" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/jquery@3.5.1/dist/jquery.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
    

    <link rel="stylesheet" href="estyle.css">
    <title>Document</title>
</head>
<body>
    <nav class="navbar navbar-expand-md  navbar-dark">
        <!-- Brand -->
        <a class="navbar-brand" href="#">LogTest</a>
      
        <!-- Toggler/collapsibe Button -->
        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#collapsibleNavbar">
          <span class="navbar-toggler-icon"></span>
        </button>
      
        <!-- Navbar links -->
         
        <div class="collapse navbar-collapse " id="collapsibleNavbar">
          <ul class="navbar-nav ">
            <li class="nav-item">
              <a class="nav-link active" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">About</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">Test</a>
            </li>
          </ul>
        </div>
        <?php
        if(empty($_SESSION['userid'])){
          echo'
        <a href="" class="btn text-light mr-1">';?><?= $_SESSION['useruid2'] ?><?php echo'</a>
        <a class="btn btn-primary" href="includes/logout.inc.php">LogOut</a>
       ';}
       else{
        echo '
        <a href="" class="btn text-light mr-1">';?><?= $_SESSION['useruid'] ?><?php echo'</a>
        <a class="btn btn-primary" href="includes/logout.inc.php">LogOut</a>';
       } 
       
       ?>

        
    </nav> 

    <div class="container">
        <div class="row  mt-3 justify-content-center mx-auto ">
            <div class="p-profile col-xl-8 bg-dark col-sm-12 ">
                <h5 class="text-light">Profile Setting</h5>
                <form action="includes/profileInfo.inc.php" method="post">
                    <label for="">Change Your About Here!</label><br>
                    <textarea name="about" id="" placeholder="profile about section ..."><?php echo $profileInfo->fetchAbout(); ?></textarea><br>
                    <label for="">Change Profile Image</label><br>
                    <input type="text" name="introtitle" id="" placeholder="profile title ..." value="<?php echo $profileInfo->fetchTitle();?>"><br>
                    <textarea type="text" name="introtext" id="" placeholder="profile introduction ..."><?php echo $profileInfo->fetchText();?></textarea>
                    <button type="submit" name="submit" class="btn btn-primary">Save</button>
                </form>
                

            </div>
        </div>
    </div>
    



    
</body>
</html>