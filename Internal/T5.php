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
$temail = $_SESSION['username'];

$email = $_GET['email'];

$Query = "SELECT * FROM  $sess_Table WHERE $sess_field='$email'"; //echo $Query;
$Result = mysqli_query($connection,$Query);
$Row = mysqli_fetch_assoc($Result);
$status = $Row['status'];


$Querys = "SELECT * FROM members_info WHERE $sess_field='$email'"; //echo $Query;
$Results = mysqli_query($connection,$Querys);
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
<div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-12 col-xl-6">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Personal Details</h6>
                            <table class="table">
                                <!-- <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">First Name</th>
                                        <th scope="col">Last Name</th>
                                        <th scope="col">Email</th>
                                    </tr>
                                </thead> -->
                                <tbody>

                                    <tr>
                                        <td>Email Address </td><td> <?php echo $Row[$sess_field]; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Phone Number </td><td> <?php echo $Row['ph_no']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Date of Birth </td><td> <?php echo $Row['dob']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Home Address </td><td> <?php echo $Row['address']; ?></td>
                                    </tr>
                                    
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="col-sm-12 col-xl-6">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Personal Identification</h6>
                            <table class="table">
                                <!-- <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">First Name</th>
                                        <th scope="col">Last Name</th>
                                        <th scope="col">Email</th>
                                    </tr>
                                </thead> -->
                                <tbody>
                                    <tr>
                                        <td>Aadhaar No </td><td> <?php echo $Row['aadhaar_no']; ?></td>
                                    </tr>
                                    <tr>
                                        <td>Aadhaar Doc </td><td><a href="<?php echo $Row['aadhaar_doc']; ?>" target="_blank">Show</a></td>
                                    </tr>
                                    <tr>
                                        <td>Profile Photo </td><td><a href="<?php echo $Row['photo']; ?>" target="_blank">Show</a></td>
                                    </tr>
                                    <tr>
                                        <td>Occupation </td><td> <?php if( $Rows['occupation'] == '' ) { echo "Not Yet updated";} else{echo $Rows['occupation'];} ?></td>
                                    </tr>
                                       
                                </tbody>
                            </table>
                        </div>
                    </div>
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
<form action="T0_Controller.php" method="POST">
<div class="container-fluid pt-4 px-4">
    <div class="row 255px bg-secondary rounded align-items-center justify-content-center mx-0">
        <h3 align="center">Fill below form to create the personalised Workout plan</h3>
        <div class="form-floating mb-3">
                                <select class="form-select" id="floatingSelect" name="WO" aria-label="Floating label select example">
                                    <option selected>Open this select menu</option>
<?php
$Query3 = "SELECT * FROM workout_predefined"; //echo $Query;
$Result3 = mysql_query($Query3);

while($Row3 = mysql_fetch_assoc($Result3))
{
    $id = $Row3['wotype_id'];
    $name = $Row3['wo_name'];
?>                                    
                                    <option value="<?php echo $name; ?>"><?php echo $name; ?></option>
                                    <?php
}
?>
                                </select>
                                <label for="floatingSelect">Select the Workout pattern</label>
                            </div>
        <div class="form-floating">
                                <textarea class="form-control" placeholder="Leave a comment here" name="description"
                                    id="floatingTextarea" style="height: 150px;"></textarea>
                                    <input type="text" name="memail" value="<?php echo $email; ?>" hidden>
                                <label for="floatingTextarea">Describe the workouts in details</label>
                            </div>
        <button class="btn btn-primary w-100 m-2" type="submit" name="Personalised">Save Now</button>
    </div>
</div>
</form>
<?php include('includes/footer.php'); ?>