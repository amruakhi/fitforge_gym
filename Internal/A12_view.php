<?php 
include('includes/header.php'); 


//$type = "Admin";
switch ($type) {
    case 'Admin':
        include('includes/nav_admin.php'); 
        break;
    case 'Player':
        include('includes/nav_member.php'); 
        break;
    case 'Club':
        include('includes/nav_trainer.php'); 
        break;
    
    default:
        // code...
        break;
}
?>

<?php
$connection = mysqli_connect("localhost", "root", "", "2024_gym");
$sess_Table = "acc_member";
$sess_field = "memail";
$email = $_GET['email'];
$Query = "SELECT * FROM  $sess_Table WHERE $sess_field='$email'"; //echo $Query;
$Result = mysqli_query($connection,$Query);
$Row = mysqli_fetch_assoc($Result);
$status = $Row['status'];
?>
<!-- Blank Start -->
<form method="POST" action="A0_Controller.php">
<div class="container-fluid pt-4 px-4">
    <div class="row 255px bg-secondary rounded align-items-center justify-content-center mx-0">
        <!-- <h3 align="center">Full Information</h3> -->
        <div class="testimonial-item text-center">
            <p></p>
            <img class="img-fluid rounded-circle mx-auto mb-4" src="<?php echo $Row['photo']; ?>" style="width: 100px; height: 100px;">
                <h5 class="mb-1"><?php echo $Row['name']; ?></h5>
                <p>Age : <?php echo getAge($Row['dob']); ?>yrs </p>
                <p>Gender : <?php echo $Row['gender']; ?></p>
                <!-- <p>Email : <?php echo $Row['memail']; ?></p>
                <p class="mb-0">Dolor et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet eirmod eos labore diam</p> -->
            </div>

        <!-- <div class="col-md-6 text-center">
            <h3>This is blank page</h3>
        </div> -->
    </div>
</div>
<!-- Blank End -->
<div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                <div class="col-sm-12 col-xl-6">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">My Fitness Goal</h6>
                            <table class="table">
                                <!-- <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">First Name</th>
                                        <th scope="col">Last Name</th>
                                        <th scope="col">Email</th>
                                    </tr>
                                </thead> -->
                                <?php
$Query2 = "SELECT * FROM members_fitnessgoals WHERE $sess_field='$email'"; //echo $Query;
$Result2 = mysqli_query($connection,$Query2);
$Row2 = mysqli_fetch_assoc($Result2);


                                ?>
                                <tbody>
                                    <tr>
                                        <td>Duration (in months)</td><td> <?php if( $Row2['duration'] == NULL ) { echo "Insufficient data";} else{echo $Row2['duration'];} ?></td>
                                    </tr>
                                    <tr>
                                        <td>Desired Goal </td><td> <?php if( $Row2['desired_goal'] == NULL ) { echo "Insufficient data";} else{echo $Row2['desired_goal'];} ?></td>
                                    </tr>
                                    <tr>
                                        <td>Fitness Objective </td><td> <?php if( $Row2['fitness_objective'] == NULL ) { echo "Insufficient data";} else{echo $Row2['fitness_objective'];} ?></td>
                                    </tr>
                                    <tr>
                                        <td>Preferred Workout Time</td><td><?php if( $Row2['preferred_workout_time'] == NULL ) { echo "Insufficient data";} else{echo $Row2['preferred_workout_time'];} ?></td>
                                    </tr>
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-sm-12 col-xl-6">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">My Health Data</h6>
                            <table class="table">
                                <!-- <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">First Name</th>
                                        <th scope="col">Last Name</th>
                                        <th scope="col">Email</th>
                                    </tr>
                                </thead> -->
<?php
$Query2 = "SELECT * FROM members_healthdata WHERE $sess_field='$email'"; //echo $Query;
$Result2 = mysqli_query($connection,$Query2);
$Row2 = mysqli_fetch_assoc($Result2);


?>
                                <tbody>
                                    <tr>
                                        <td>Height (in cm)</td><td> <?php if( $Row2['height'] == NULL ) { echo "Not Updated Yet!";} else{echo $Row2['height'];} ?></td>
                                    </tr>
                                    <tr>
                                        <td>Weight (in KG)</td><td> <?php if( $Row2['weight'] == NULL ) { echo "Not Updated Yet!";} else{echo $Row2['weight'];} ?></td>
                                    </tr>
                                    <tr>
                                        <td>BMI</td><td> <?php if( $Row2['BMI'] == NULL ) { echo "Not Updated Yet!";} else{echo $Row2['BMI'];} ?></td>
                                    </tr>
                                    <tr>
                                        <td>Medical Issues</td><td> <?php if( $Row2['medical_issue'] == NULL ) { echo "Not Updated Yet!";} else{echo $Row2['medical_issue'];} ?></td>
                                    </tr>
                                    <tr>
                                        <td>Medications</td><td> <?php if( $Row2['medication'] == NULL ) { echo "Not Updated Yet!";} else{echo $Row2['medication'];} ?></td>
                                    </tr>
                                    <tr>
                                        <td>Allergies</td><td> <?php if( $Row2['allergies'] == NULL ) { echo "Not Updated Yet!";} else{echo $Row2['allergies'];} ?></td>
                                    </tr>
                                    <tr>
                                        <td>Injuries</td><td> <?php if( $Row2['injuries'] == NULL ) { echo "Not Updated Yet!";} else{echo $Row2['injuries'];} ?></td>
                                    </tr>
                                      
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    
                    
                </div>
            </div>
            <div class="container-fluid pt-4 px-4">
<?php
$Query3 = "SELECT * FROM acc_trainer WHERE status='Approved'"; //echo $Query;
$Result3 = mysqli_query($connection,$Query3);



?>
    <div class="row 255px bg-secondary rounded align-items-center justify-content-center mx-0">
    <div class="col-sm-12 col-xl-6">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4" align='center'>Select the Trainer</h6>
                            <input type="text" name="Member" value="<?php echo $email; ?>" hidden>
                            <select class="form-select form-select-lg mb-3" aria-label=".form-select-lg example" name="Trainer">
                                <option selected>-- Select Here --</option>
                                <?php
while($Row3 = mysql_fetch_assoc($Result3))
{
    $email = $Row3['temail'];
    $name = $Row3['name'];

                                ?>
                                <option value="<?php echo $email; ?>"><?php echo $name; ?></option>
<?php
}
?>
                            </select>
<center><button type="submit" name="AssignTrainer" class="btn btn-primary rounded-pill m-2">Assign Now</button></center>           
                        </div>
                    </div>
    </div>
</div>
</form>
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">

    </div>
</div>

<?php include('includes/footer.php'); ?>