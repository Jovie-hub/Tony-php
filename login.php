<?php
session_start()
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>
        <p><?php
    if (isset ($_SESSION["success"])) {?>
    <P class="text-center" style="color: green;"><?php   echo $_SESSION["success"]; ?></p>
   <?php     unset($_SESSION["success"]);
    }
    ?></p>

     <p><?php
    if (isset ($_SESSION["error"])) {?>
    <P class="text-center" style="color: red;"><?php   echo $_SESSION["error"]; ?></p>
   <?php     unset($_SESSION["error"]);
    }
    ?></p>
<p><?php
    if (isset ($_SESSION["logerror"])) {?>
    <P class="text-center" style="color: red;"><?php   echo $_SESSION["logerror"]; ?></p>
   <?php     unset($_SESSION["logerror"]);
    }
    ?></p>


<div class="container">
<h3 class="text-center">Log In Below</h3>
<form action="processes/login-processes.php" method="POST">
<label class="form-label">Email</label>
<input type="email" name="login_email" class="form-control" required>
<label class="form-label">Password</label>
<input type="password" name="login_password" class="form-control mb-3" required>

<button type="submit" class= "btn btn-primary">Log In</button>
</form>
<h4 class= "mt-3">Don't have an account? Sign Up here <a href="register.php">Sign Up </a> </h4>

</div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>