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
// $case = $_GET['Case'];
// $table = $_GET['TblName'];
// $field = $_GET['Field'];
// $id = $_GET['id'];
// $username = $_SESSION['username'];
// $q="SELECT * FROM $table WHERE $field='$username'";
// $result = mysql_query($q);
// $row = mysql_fetch_assoc($result);


// $name = $row['name'];
// $email = $row['memail'];
// $phone_number= $row['ph_no'];
// $dob = $row['dob'];
// $address = $row['address'];

// $Querys = "SELECT * FROM members_info WHERE $field='$email'"; //echo $Query;
// $Results = mysql_query($Querys);
// $Rows = mysql_fetch_assoc($Results);

?>
<?php
$connection = mysqli_connect("localhost", "root", "", "2024_gym");
$Sess_email = $_SESSION['username'];
$Query2 = "SELECT * FROM members_trainer WHERE memail='$Sess_email'"; //echo $Query2;
$Result2 = mysqli_query($connection,$Query2);
$Row2 = mysqli_fetch_assoc($Result2);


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
            <input type="text" class="form-control" id="exampleInputEmail1" value="<?php echo $Row2['description']; ?>" aria-describedby="emailHelp" readonly>
        </div>
    </div>
</div>
<!-- Form Start -->
<div class="container-fluid pt-4 px-4">
    <div class="row g-4">
        <div >
                        <div class="bg-secondary rounded h-100 p-4">
                            <h6 class="mb-4">Fill your Workout pregress below</h6>
                            <form method='POST' action='M0_Controller.php' enctype='multipart/form-data'>
                                <div class="row mb-3">
                                    <label for="inputPassword3" class="col-sm-2 col-form-label">Workout Date</label>
                                    <div class="col-sm-10">
                                        <input type="date" class="form-control"  name="workout_date" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">Workout Name</label>
                                    <div class="col-sm-10">
                                        <input type="Text" class="form-control"  name="exercise_name" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">No of Sets</label>
                                    <div class="col-sm-10">
                                        <input type="number" class="form-control" name="sets"  required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">No of Reps</label>
                                    <div class="col-sm-10">
                                        <input type="number" class="form-control" name="reps" required>
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label">Max Weight (in KG)</label>
                                    <div class="col-sm-10">
                                        <input type="decimal" class="form-control"  name="weight" required>
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <label for="inpumemail3" class="col-sm-2 col-form-label"></label>
                                    <div class="col-sm-10">
                                       <button type="submit" name="SaveProgress" class="btn btn-primary">Save</button>
                                    </div>
                                </div>
                                
                            </form>
                        </div>
        </div>
    </div>
</div>                            

<!-- ------------------------------------- -->
<?php include('includes/footer.php'); ?>