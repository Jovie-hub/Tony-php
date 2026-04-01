<?php

session_start()
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=10">
    <title>Register</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>
<body>

    <h2 class="text-center">Sign Up</h2>
    <p><?php
    if (isset ($_SESSION["error"])) {?>
    <P class="text-center" style="color: red;"><?php   echo $_SESSION["error"]; ?></p>
   <?php     unset($_SESSION["error"]);
    }
    
    ?></p>
<div class="container">
    <form action="processes/register-processes.php" method = "POST" class="form">
        <label class = "form-label">First Name</label>
        <input type="text" name="first_name" class="form-control" required>
        <label class= "form-label">Last Name</label>
        <input type="text" class="form-control" name= "last_name">
        <label class= "form-label">Email</label>
        <input type="email" name="email" class="form-control mb-3" required>
        <select name="select_gender" class="form-select" required>
            <option selected disabled value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
        <label class="form-label">Confirm Password</label>
        <input type="password" name="confirm_password" class= "form-control mb-3" required>
        <button type="submit" class="btn btn-primary form-control">Register</button>

    </form>
    <h3 class="mt-3">Already have an account? Log in here <a href="login.php">Log in</a> </h3>
    
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>