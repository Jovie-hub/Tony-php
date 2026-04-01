<?php
session_start();

    if (!isset ($_SESSION["user"])) {
      $_SESSION["logerror"] = "Log in to access dashboard";
      header("Location: login.php");
      exit;
      
    }
    
    
  

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="asset/style.css">

</head>
<body>
  <p><?php
    if (isset ($_SESSION["logsuccess"])) {?>
    <P class="text-center" style="color: green;"><?php   echo $_SESSION["logsuccess"]; ?></p>
   <?php     unset($_SESSION["logsuccess"]);
    }
    ?></p>



    
<div class="container">
    <h2 class="text-center">HELLO <?php echo $_SESSION["user"]["firstname"] ?>   WELCOME TO YOUR DASHBOARD!</h2>

    <div class="container border">

  <div class="row">
    <div class="col align-self-start">
      <div class="card" style="width: 18rem;">
  <img src="asset/images/106562.jpg" class="card-img-top" alt="...">
  <div class="card-body">
    <p class="card-title">WELCOME TO YOUR DASHBOARD</p>
    <h5 class="card-text"> <?php echo $_SESSION["user"]["firstname"]?> ....</h5>
    <a href="#" class="btn btn-primary">GO TO PROFILE</a>
  </div>
</div>
    </div>
    <div class="col align-self-center">
      <div class="card" style="width: 18rem;">
  <div class="card-body">
    <h5 class="card-title">Email</h5>
    <h6 class="card-subtitle mb-2 text-body-secondary"><?php echo $_SESSION["user"]["email"]?></h6>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
    <a href="login.php" class="card-link">Send Email</a>

  </div>
</div>
    </div>
    <div class="col align-self-center" id="midrow1">
     Lorem ipsum dolor sit amet consectetur adipisicing elit. Maxime fugit nihil repellat beatae, deleniti quod.
    </div>
    <div class="col align-self-center" >
     <div class="card" style="width: 18rem;">
       <div class="card-body">
    <h4 class="card-title">User Informaton</h4>
    <h6 class="card-subtitle mb-2 text-body-secondary">Male</h6>
    <h6 class="card-subtitle mb-2 text-body-secondary">Nigeria</h6>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.
      <a href="login.php" class="card-link">Edit information</a>
        </div>
     </div>
    </div>
    </div>
  </div>

<div class="row mt-3">
    <div class="col-8 border">  
           <div class="col-5">
            <img src="asset/images/106562.jpg" class="card-img-top" alt="">
          </div>
    </div>
    <div class="col-3">row 2 co2 </div>

</div>
</div>


</div>

<h3>
  <a href="logout.php">Logout</a>
</h3>
 
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>