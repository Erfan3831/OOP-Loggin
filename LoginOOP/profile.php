<!DOCTYPE html>
<?php





session_start();
if(!empty($_SESSION['userid'])){
  $userId = $_SESSION['userid'];
}
if(!empty($_SESSION['userid2'])){
  $userId=$_SESSION['userid2'];
}
// $_SESSION['userid2']=10;

// print_r($userId);
// exit();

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
    

    <link rel="stylesheet" href="pstyle.css">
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
        <a href="" class="btn text-light mr-1">'?><?=$_SESSION['useruid2']?><?php echo'</a>
        <a class="btn btn-primary" href="includes/logout.inc.php">LogOut</a>
       ';}
       else{
        echo '
        <a href="" class="btn text-light mr-1">'?><?=$_SESSION['useruid']?><?php echo'</a>
        <a class="btn btn-primary" href="includes/logout.inc.php">LogOut</a>';
       } ?>

        
    </nav> 

    <div class="container">
        <div class="row  mt-3 justify-content-center mx-auto">
            <div class="col-xl-3 col-sm-12 bg-dark h-100 p-profile  text-light">
                <img class="card-img-top mx-auto mt-2 w-100 h-100" src="images/360_F_631271115_akVmh9uGrgzbpG7v0iS2jPTJPoCsDcHY.jpg" alt="" width="100%" >
                <a class="btn btn-primary" href="profilesetting.php">Edit Profile</a>
                <div>
                    <h5>About</h5>
                    <p>
                      <?php
                       
                      echo $profileInfo->fetchAbout();

                      ?>
                    </p>

                    <span>Followers</span><br>
                    <span>Following</span>
                </div>
            </div>
            <div class="col-xl-7 col-sm-12 ml-1 ">
                <div class="col-xl-12 bg-dark information text-light">
                    <h5>
                      <?php 

                        echo $profileInfo->fetchTitle();
                      ?>
                    </h5>
                    <p>
                      <?php
                        echo $profileInfo->fetchText();
                      ?>
                    </p>
                </div>
                
                <div class="col-xl-12  bg-light post">
                    <h5 >Posts</h5>
                    <div class="posts">
                        <h5>IT IS A BUSY DAY IN TOWN</h5>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                    </div>
                    <div class="posts">
                        <h5>RE-USING ELECTRONIC IS A GOOD IDEA</h5>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    



    
</body>
</html>