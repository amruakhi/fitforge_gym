<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Registration Form</title>
    <link rel="stylesheet" href="style.css">
    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">

    <!-- Flaticon Font -->
    <link href="lib/flaticon/font/flaticon.css" rel="stylesheet">

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/style.min.css" rel="stylesheet">
    <style>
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

        body {
            background-image: url(img/mreg.png);
            background-repeat: repeat;
            background-size: cover;
/*            background-color: maroon;*/
/*            padding-top: 200px;*/
            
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

        input,
textarea,
select {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
}

        .btn-primary:hover {
      background-color: #910c24; /* Set the desired hover color */
      border-color: #ed1c42; /* Set the desired hover color for the border */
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

    <div class="container" style="margin-top: 150px;">
        <h1>Member Registration Form</h1>
        <?php
        // Error handling and success message (if applicable)
        if (isset($_GET['error'])) {
            echo '<p class="error">Error: ' . htmlspecialchars($_GET['error']) . '</p>';
        } else if (isset($_GET['success'])) {
            echo '<p class="success">Member registration successful!</p>';
        }

        // Form processing logic (continued from previous part)
        // ... (rest of the code you provided)

        ?>

        <form action="Universal.php" method="post" enctype="multipart/form-data">
        <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" required>
            </div>
            <div class="form-group">
                <label for="email">Password:</label>
                <input type="password" name="password" id="email" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Password must contain at least one digit, one lowercase letter, one uppercase letter, and be at least 8 characters long." required>
            </div>
            <div class="form-group">
                <label for="email">Confirm Password:</label>
                <input type="password" name="cpassword" id="email" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" title="Password must contain at least one digit, one lowercase letter, one uppercase letter, and be at least 8 characters long." required>
            </div>
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" name="name" id="name" required>
                <input type="text" name="type_of_account" value="Member" id="Member" hidden>
            </div>
            <div class="form-group">
            <label for="gender">Gender:</label>
            <select id="gender" name="gender" required>
                <option value="">Select Gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>
        </div>
            
            <div class="form-group">
                <label for="dob">Date of Birth:</label>
                <input type="date" name="dob" max="<?php echo date('Y-m-d', strtotime('-12 years')); ?>"  id="dob" required>
            </div>
            <div class="form-group">
                <label for="ph_no">Phone Number:</label>
                <input type="tel" name="ph_no" id="ph_no" pattern="^\d{10}$">
            </div>
            <div class="form-group">
                <label for="address">Address:</label>
                <textarea name="address" id="address" required></textarea>
            </div>
            <div class="form-group">
                <label for="photo">Photo :</label>
                <input type="file" name="photo" id="photo" accept="image/*">
            </div>
            <div class="form-group">
                <label for="aadhaar_no">Aadhaar Number:</label>
                <input type="text" name="aadhaar_no" id="aadhaar_no" pattern="^\d{4}(?:\d{4}){2}$" required>
            </div>
            <div class="form-group">
                <label for="aadhaar_upload">Upload Aadhaar:</label>
                <input type="file" name="aadhaar_upload" id="aadhaar_upload" required>
            </div>
            
            <div class="form-group">
                <button type="submit" name="registerbtn">Register</button>
            </div>
        </form>
    </div>
    <?php include('footer.php') ?>
</body>
</html>
