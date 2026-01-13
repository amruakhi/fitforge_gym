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
$sess_Table = $_SESSION['temptablename'] = "acc_member";
$sess_field = $_SESSION['tempfieldname'] = "memail";
$email = $_SESSION['username'];
$Query = "SELECT * FROM  $sess_Table WHERE $sess_field='$email'"; //echo $Query;
$Result = mysqli_query($connection,$Query);
$Row = mysqli_fetch_assoc($Result);
$status = $Row['status'];


$Querys = "SELECT * FROM members_info WHERE $sess_field='$email'"; //echo $Query;
$Results = mysqli_query($connection, $Querys);
$Rows = mysqli_fetch_assoc($Results);
?>
<!-- Blank Start -->

<div class="container-fluid pt-4 px-4">
    <div class="row 255px bg-secondary rounded align-items-center justify-content-center mx-0">
        <!-- <h3 align="center">Full Information</h3> -->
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
<!-- Blank End -->
<form method="POST" action="M0_Controller.php">
<div class="container-fluid pt-4 px-4">
    <div class="row 255px bg-secondary rounded align-items-center justify-content-center mx-0">
        <h6 class="mb-4">Tell about your achievement</h6>
        <div class="form-floating mb-3">
            <input type="text" class="form-control" id="floatingName" name="des">
            <label for="floatingName">Describe here!</label>
        </div>
        <div class="form-floating mb-3">
            <button class="btn btn-primary w-100 m-2" type="submit" name="Achievement">Save Now</button>
        </div>
        
    </div>
</div>    
</form>


<?php include('includes/footer.php'); ?>