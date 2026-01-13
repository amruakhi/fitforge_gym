<?php include 'db_connect.php';




?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Flaticon Font -->
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.min.css" rel="stylesheet">
    <style>
        body {
            background-image: url(img/carousel-1.jpg);
/*            background-color: maroon;*/
            padding-top: 200px;
            
        }
        .login-form {
            width: 400px;
/*            height: 800px;*/
            margin: 0 auto;
        }
        .login-form form {
            margin-bottom: 25px;
/*            background: Grey;*/
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0px 0px 50px rgba(0, 0, 0, 0.9);
        }
        .login-form h2 {
            font-size: 50px;
            margin-bottom: 20px;
            color: white;
        }
        .form-control,
        .btn {
            min-height: 38px;
            border-radius: 2px;
        }
        .btn {
            font-size: 20px;
            font-weight: bold;
            background-color: maroon;

        }

        .btn-primary:hover {
      background-color: #910c24; /* Set the desired hover color */
      border-color: #ed1c42; /* Set the desired hover color for the border */
    }
    /* Navbar Fix */
    .nav-bar {
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
        }

        .navbar {
            width: 90%;
            margin: 0 auto;
            border-radius: 10px;
            background-color: rgba(0, 0, 0, 0.8);
        }

        .navbar-nav {
            width: 100%;
            justify-content: center;
        }

        .navbar-nav .nav-item {
            margin: 0 10px;
        }
    </style>
</head>
<body>
     <!-- Navbar Start -->
     <div class="container-fluid  nav-bar">
        <nav class="navbar navbar-expand-lg bg-none navbar-dark py-3">
            <a href="" class="navbar-brand">
                <h1 class="m-0 display-4 font-weight-bold text-uppercase text-white">FitForge GYM</h1>
            </a>
            <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                <div class="navbar-nav ml-auto p-4 bg-secondary">
                    <a href="index.php" class="nav-item nav-link active">Home</a>
                    <a href="index.php#about" class="nav-item nav-link">About Us</a>
                    <a href="index.php#BMI" class="nav-item nav-link">Calculate BMI</a>
                    <a href="index.php#feature" class="nav-item nav-link">Our Features</a>
                    <a href="index.php#table" class="nav-item nav-link">Classes</a>

                    <div class="nav-item dropdown ">
                        <a href="#" class="nav-link dropdown-toggle active" data-toggle="dropdown">Register</a>
                        <div class="dropdown-menu text-capitalize">
                            <a href="reg_member.php" class="dropdown-item">Member</a>
                            <a href="reg_trainer.php" class="dropdown-item">Trainer</a>
                        </div>
                    </div>
                    
                    
                    <a href="UniversalLogin.php" class="nav-item nav-link active">Login</a>
                </div>
            </div>
        </nav>
    </div>
    <!-- Navbar End -->
    <div class="login-form" style="margin-top: 100px;">
        <form method="post" action="Universal.php">
            <h2 class="text-center">Login Page</h2>
            <div class="form-group">
                <input type="text" class="form-control" name="username" placeholder="Username" required="required">
            </div>
            <div class="form-group">
                <input type="password" class="form-control" name="password" placeholder="Password" required="required">
            </div>
            <div class="form-group">
                <button type="submit" class="btn btn-primary btn-block" name="loginbtn">Login</button>
            </div>
        </form>
    </div>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <?php include('footer.php') ?>
</body>
</html>
