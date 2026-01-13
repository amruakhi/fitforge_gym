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
$connection = mysqli_connect("localhost", "root", "", "2024_gym");
$case = $_GET['Case'];
$table = $_GET['TblName'];
$field = $_GET['Field'];
$id = $_GET['id'];
$username = $_SESSION['username'];
$q="SELECT * FROM $table WHERE $field='$username'";
$result = mysqli_query($connection,$q);
$row = mysqli_fetch_assoc($result);


$name = $row['name'];
$email = $row['temail'];
$phone_number= $row['ph_no'];
$dob = $row['dob'];
$address = $row['address'];

// $location = $row['location'];
// $founded_year = $row['founded_year'];
// $website = $row['website'];

switch ($case) {
    case 'TP1':
        // code...
        
?>
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div >
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Edit Personal Identification</h6>
                            <form method='POST' action='T0_Controller.php' enctype='multipart/form-data'>
                                <div class="row mb-3">
                                    <label for="inputEmail3" class="col-sm-2 col-form-label">Email (Non-Editable)</label>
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
                                    <label for="inputEmail3" class="col-sm-2 col-form-label">Phone Number</label>
                                    <div class="col-sm-10">
                                        <input type="tel" class="form-control"  pattern="^\d{10}$" name="ph_no" value="<?php echo $phone_number; ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputEmail3" class="col-sm-2 col-form-label">Address</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="address" value="<?php echo $address; ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputEmail3" class="col-sm-2 col-form-label"></label>
                                    <div class="col-sm-10">
                                       <button type="submit" name="TP1Save" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                                
                            </form>
                        </div>
        </div>
    </div>
</div>                            
                    


<?php

break;


case 'TP2':
        // code...
        
?>
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div >
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Edit Personal Details</h6>
                            <form method='POST' action='T0_Controller.php' enctype='multipart/form-data'>
                                <div class="row mb-3">
                                    <label for="inputEmail3" class="col-sm-2 col-form-label">Aadhaar No (Non-Editable)</label>
                                    <div class="col-sm-10">
                                        <input type="email" class="form-control"  name="email" value="<?php echo $email; ?>" readonly>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="inputPassword3" class="col-sm-2 col-form-label">Aadhaar Doc </label>
                                    <div class="col-sm-10">
                                       <input type="file" class="form-control" name="aadhaar_upload" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="inputEmail3" class="col-sm-2 col-form-label">Profile Photo</label>
                                    <div class="col-sm-10">
                                        <input type="file" class="form-control" name="photo" required>
                                    </div>
                                </div>
                               
                                <div class="row mb-3">
                                    <label for="inputEmail3" class="col-sm-2 col-form-label"></label>
                                    <div class="col-sm-10">
                                       <button type="submit" name="TP2Save" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                            </form>
                        </div>
        </div>
    </div>
</div>  

<?php

break;

case 'TP3':
        // code...

        $Query2 = "SELECT * FROM trainer_info WHERE temail='$email'"; //echo $Query;
        $Result2 = mysqli_query($connection,$Query2);
        $Row2 = mysqli_fetch_assoc($Result2);
                
?>
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div >
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Edit Career Details</h6>
                            <form method='POST' action='T0_Controller.php' enctype='multipart/form-data'>
                                <div class="row mb-3">
                                    <label for="inputEmail3" class="col-sm-2 col-form-label">Experience</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="experience" value="<?php echo $Row2['experience']; ?>" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="inputPassword3" class="col-sm-2 col-form-label">Certification</label>
                                    <div class="col-sm-10">
                                        <input type="text" class="form-control"  name="certification" value="<?php echo $Row2['certification']; ?>" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inputPassword3" class="col-sm-2 col-form-label">Upload Certificate (single file) </label>
                                    <div class="col-sm-10">
                                       <input type="file" class="form-control" name="cert_upload" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="inputEmail3" class="col-sm-2 col-form-label">Upload Resume</label>
                                    <div class="col-sm-10">
                                        <input type="file" class="form-control" name="resume_upload" required>
                                    </div>
                                </div>
                                
                                <div class="row mb-3">
                                    <label for="inputEmail3" class="col-sm-2 col-form-label"></label>
                                    <div class="col-sm-10">
                                       <button type="submit" name="TP3Save" class="btn btn-primary">Save</button>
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
        break;
}
?>


<!-- ------------------------------------- -->
<?php include('includes/footer.php'); ?>