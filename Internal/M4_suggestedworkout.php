<?php 
include('includes/header.php'); 


//$type = "Admin";
switch ($type) {
    case 'Admin':
        include('includes/nav_admin.php'); 
        break;
    case 'Member':
        include('includes/nav_member.php'); 
        break;
    case 'Trainer':
        include('includes/nav_trainer.php'); 
        break;
    
    default:
        // code...
        break;
}
?>

<?php
$connection = mysqli_connect("localhost", "root", "", "2024_gym");
$sess_Table = $_SESSION['temptablename'] = "acc_trainer";
$sess_field = $_SESSION['tempfieldname'] = "temail";
$email = $_SESSION['username'];
$Q = "SELECT temail FROM members_trainer WHERE memail='$email'";
$R = mysqli_query($connection,$Q);
$Rowx = mysqli_fetch_assoc($R);

$email = $Rowx['temail'];

$Query = "SELECT * FROM  $sess_Table WHERE $sess_field='$email'"; //echo $Query;
$Result = mysqli_query($connection,$Query);
$Row = mysqli_fetch_assoc($Result);
$status = $Row['status'];
?>
<!-- Blank Start -->

<div class="container-fluid pt-4 px-4">
    <div class="row 255px bg-secondary rounded align-items-center justify-content-center mx-0">
        <h3 align="center">My Trainer</h3>
        <div class="testimonial-item text-center">
            <p></p>
            <img class="img-fluid rounded-circle mx-auto mb-4" src="<?php echo $Row['photo']; ?>" style="width: 100px; height: 100px;">
                <h5 class="mb-1"><?php echo $Row['name']; ?></h5>
                <p>Age : <?php echo getAge($Row['dob']); ?>yrs </p>
                <p>Gender : <?php echo $Row['gender']; ?></p>
                <!-- <p>Email : <?php echo $Row['$sess_field']; ?></p>
                <p class="mb-0">Dolor et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet eirmod eos labore diam</p> -->
            </div>

        <!-- <div class="col-md-6 text-center">
            <h3>This is blank page</h3>
        </div> -->
    </div>
</div>
<?php
$Sess_email = $_SESSION['username'];
$Query2 = "SELECT * FROM members_trainer WHERE memail='$Sess_email'"; //echo $Query2;
$Result2 = mysql_query($Query2);
$Row2 = mysql_fetch_assoc($Result2);


?>
<div class="container-fluid pt-4 px-4">
    <div class="row 255px bg-secondary rounded align-items-center justify-content-center mx-0">
        <h3 align="center">Follow this Personalised Workout plan</h3>
        
        <div class="mb-3">
            <label for="exampleInputEmail1" class="form-label">Workout Pattern</label>
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo $Row2['workout_name']; ?>" aria-describedby="emailHelp" readonly>
        </div>
        <div class="form-floating">
            <div class="mb-3">
                <label for="floatingTextarea">Describe the workouts in details</label>
            </div>
            <?php echo $Row2['description']; ?>                                
        
        </div>
        <div class="mb-3">
            <a href="M5_progress.php" style="color: white;"><button class="btn btn-primary w-100 m-2" type="submit" name="Personalised">Start Workout</button></a>
        </div>
        
    </div>
</div>

<?php include('includes/footer.php'); ?>