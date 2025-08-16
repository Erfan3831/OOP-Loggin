<!DOCTYPE html>
<?php
session_start();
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
    

    <link rel="stylesheet" href="style.css">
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
        if(isset($_SESSION['userid'])){
          echo'
        <a href="profile.php" class="btn text-light mr-1">'?><?=$_SESSION['useruid']?><?php echo'</a>
        <a class="btn btn-primary" href="includes/logout.inc.php">LogOut</a>
       ';}
       else{
        echo '
        <a class="btn text-light mr-1">Signup</a>
        <a class="btn btn-primary">Login</a>';
       } ?>

        
    </nav> 

    <div class="container">
        <div class="row col-12 mt-3">
            <div class="col-xl-5 col-sm-12 mx-sm-auto login-col text-center justify-content-center  float-sm-left">
                <h2>Signup</h2>
                <form class=" mt-4  " action="includes/signup.inc.php" method="post">
                    <label for="uid" class="">User Id : </label>
                    <input class="mt-2 mx-1" type="text" name="uid">
                    <br>
                    <label for="pwd">Password : </label>
                    <input class="mt-2 mx-1" type="password" name="pwd">
                    <br>
                    <label for="pwdRepeat">Password Repeat :</label>
                    <input class="mt-2 mx-1" type="password" name="pwdRepeat">
                    <br>
                    <label for="email">Email : </label>
                    <input class="mt-2 ml-1" type="email" name="email">
                    <br>
                    <button type="submit" name="submit" class="btn btn-info my-3">Signup</button>
                </form>
            </div>
            <div class="col-xl-5 login-col text-center justify-content-center ml-auto">
                <h2>Login</h2>
                <form class=" my-5  " action="includes/login.inc.php" method="post">
                    <label for="uid" class="">User Id : </label>
                    <input class="mt-2 mx-1" type="text" name="uid">
                    <br>
                    <label for="pwd">Password : </label>
                    <input class="mt-2 mx-1" type="password" name="pwd">
                    <br>
                    <button type="submit" name="submit" class="btn btn-info my-3">Login</button>
                </form>
            </div>
            
        </div>
    </div>
    



    
</body>
</html>