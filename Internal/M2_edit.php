<?php 
include('includes/header.php'); 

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
<!-- ------------------------------------- -->
<?php
$case = $_GET['Case'];
$table = $_GET['TblName'];
$field = $_GET['Field'];
$id = $_GET['id'];
$username = $_SESSION['username'];
$q="SELECT * FROM $table WHERE $field='$username'";
$result = mysql_query($q);
$row = mysql_fetch_assoc($result);


$name = $row['name'];
$email = $row['memail'];
$phone_number= $row['ph_no'];
$dob = $row['dob'];
$address = $row['address'];

$Querys = "SELECT * FROM members_info WHERE $field='$email'"; //echo $Query;
$Results = mysql_query($Querys);
$Rows = mysql_fetch_assoc($Results);


switch ($case) {
    case 'MP1':
        // code...
        
?>
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div >
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Edit Personal Identification</h6>
                            <form method='POST' action='M0_Controller.php' enctype='multipart/form-data'>
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">Email (Non-Editable)</label>
                                    <div class="col-sm-10">
                                        <input type="email" class="form-control"  name="email" value="<?php echo $email; ?>" readonly>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="inputPassword3" class="col-sm-2 col-form-label">Date of Birth (Non-Editable)</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="dob" value="<?php echo $dob; ?>" readonly>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">Phone Number</label>
                                    <div class="col-sm-10">
                                        <input type="tel" class="form-control"  pattern="^\d{10}$" name="ph_no" value="<?php echo $phone_number; ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">Address</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="address" value="<?php echo $address; ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label"></label>
                                    <div class="col-sm-10">
                                       <button type="submit" name="MP1Save" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                                
                            </form>
                        </div>
        </div>
    </div>
</div>                            
                    


<?php

break;


case 'MP2':
        // code...
        
?>
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div >
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Edit Personal Details</h6>
                            <form method='POST' action='M0_Controller.php' enctype='multipart/form-data'>
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">Aadhaar No (Non-Editable)</label>
                                    <div class="col-sm-10">
                                        <input type="email" class="form-control"  name="email" value="<?php echo $email; ?>" readonly>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">Occupation</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="occupation" value="<?php echo $Rows['occupation']; ?>" >
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputPassword3" class="col-sm-2 col-form-label">Aadhaar Doc </label>
                                    <div class="col-sm-10">
                                       <input type="file" class="form-control" name="aadhaar_upload" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">Profile Photo</label>
                                    <div class="col-sm-10">
                                        <input type="file" class="form-control" name="photo" required>
                                    </div>
                                </div>
                               
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label"></label>
                                    <div class="col-sm-10">
                                       <button type="submit" name="MP2Save" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
        </div>
    </div>
</div>  

<?php

break;

case 'MP3':
        // code...

        $Query2 = "SELECT * FROM members_fitnessgoals WHERE memail='$email'"; //echo $Query;
        $Result2 = mysql_query($Query2);
        $Row2 = mysql_fetch_assoc($Result2);
                
?>
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div >
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Edit Fitness Goal</h6>
                            <form method='POST' action='M0_Controller.php' enctype='multipart/form-data'>
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">Duration</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="duration" value="<?php echo $Row2['duration']; ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="inputPassword3" class="col-sm-2 col-form-label">Desired Goal</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="desired_goal" value="<?php echo $Row2['desired_goal']; ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputPassword3" class="col-sm-2 col-form-label">Fitness Objective</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="fitness_objective" value="<?php echo $Row2['fitness_objective']; ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputPassword3" class="col-sm-2 col-form-label">Preferred Workout Time</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="preferred_workout_time" value="<?php echo $Row2['preferred_workout_time']; ?>" required>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label"></label>
                                    <div class="col-sm-10">
                                       <button type="submit" name="MP3Save" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                                
                            </form>
                        </div>
        </div>
    </div>
</div>                            
                    
<?php

break;

case 'MP4':
        // code...

        $Query2 = "SELECT * FROM members_healthdata WHERE memail='$email'"; //echo $Query;
        $Result2 = mysql_query($Query2);
        $Row2 = mysql_fetch_assoc($Result2);
                
?>
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div >
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Edit Health Data</h6>
                            <form method='POST' action='M0_Controller.php' enctype='multipart/form-data'>
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">Height (in cm)</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="height" value="<?php echo $Row2['height']; ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="inputPassword3" class="col-sm-2 col-form-label">Weight (in KG)</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="weight" value="<?php echo $Row2['weight']; ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">Do you have any Medical Issues?</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="medical_issue" value="<?php echo $Row2['medical_issue']; ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="inputPassword3" class="col-sm-2 col-form-label">Do you follow any Medications?</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="medication" value="<?php echo $Row2['medication']; ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">Do you have any Allergies?</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="allergies" value="<?php echo $Row2['allergies']; ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="inputPassword3" class="col-sm-2 col-form-label">Do you have any Injuries?</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="injuries" value="<?php echo $Row2['injuries']; ?>" required>
                                    </div>
                                </div>
                                
                                
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label"></label>
                                    <div class="col-sm-10">
                                       <button type="submit" name="MP4Save" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                                
                            </form>
                        </div>
        </div>
    </div>
</div>   

<?php

break;
    
    default:
        // code...
        echo "Default loaded.";
        break;
}
?>


<!-- ------------------------------------- -->
<?php include('includes/footer.php'); ?>