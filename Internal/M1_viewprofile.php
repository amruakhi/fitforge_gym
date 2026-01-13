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
$sess_Table = $_SESSION['temptablename'] = $_GET['table'];
$sess_field = $_SESSION['tempfieldname'] = $_GET['field'];
$email = $_SESSION['username'];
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
                                    <tr>
                                        <td></td><td> <button style="padding: 10px 20px; background-color: Red; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 15px;" name="editbtn">
            <a href="M2_edit.php?Case=MP1&TblName=<?php echo $sess_Table; ?>&Field=<?php echo $sess_field; ?>&id=<?php echo $email; ?>"  style='color: white;' >Edit Details</a>
        </button></td>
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
                                    <tr>
                                        <td></td><td> <button style="padding: 10px 20px; background-color: Red; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 15px;" name="editbtn">
            <a href="M2_edit.php?Case=MP2&TblName=<?php echo $sess_Table; ?>&Field=<?php echo $sess_field; ?>&id=<?php echo $email; ?>"  style='color: white;' >Edit Details</a>
        </button></td>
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
                                    <tr>
                                        <td></td><td> <button style="padding: 10px 20px; background-color: Red; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 15px;" name="editbtn">
            <a href="M2_edit.php?Case=MP3&TblName=<?php echo $sess_Table; ?>&Field=<?php echo $sess_field; ?>&id=<?php echo $email; ?>"  style='color: white;' >Edit Details</a>
        </button></td>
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
                                    <tr>
                                        <td></td><td> <button style="padding: 10px 20px; background-color: Red; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 15px;" name="editbtn">
            <a href="M2_edit.php?Case=MP4&TblName=<?php echo $sess_Table; ?>&Field=<?php echo $sess_field; ?>&id=<?php echo $email; ?>"  style='color: white;' >Edit Details</a>
        </button></td>
                                    </tr>    
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    
                </div>
            </div>
<!-- <div class="container-fluid pt-4 px-4">
    <div class="row g-4">
<?php


switch ($status) {
    case 'New':
    ?>
    <div align="center">
        <button style="padding: 10px 20px; background-color: Green; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 20px;" name="editbtn">
            <a href="AUC.php?Action=Approved&TblName=<?php echo $sess_Table; ?>&Field=<?php echo $sess_field; ?>&id=<?php echo $email; ?>"  style='color: white;' >Approve</a>
        </button>
        <button style="padding: 10px 20px; background-color: Red; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 20px;" name="editbtn">
            <a href="AUC.php?Action=Rejected&TblName=<?php echo $sess_Table; ?>&Field=<?php echo $sess_field; ?>&id=<?php echo $email; ?>"  style='color: white;' >Reject</a>
        </button>
    </div>
    <?php 
        break;
    case 'Approved':
    ?>
        <div align="center">
        
        <button style="padding: 10px 20px; background-color: Red; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 20px;" name="editbtn">
            <a href="AUC.php?Action=Rejected&TblName=<?php echo $sess_Table; ?>&Field=<?php echo $sess_field; ?>&id=<?php echo $email; ?>"  style='color: white;' >Reject</a>
        </button>
    </div>
    <?php
        break;
    case 'Rejected':

    ?>
        <div align="center">
        <button style="padding: 10px 20px; background-color: Green; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 20px;" name="editbtn">
            <a href="AUC.php?Action=Approved&TblName=<?php echo $sess_Table; ?>&Field=<?php echo $sess_field; ?>&id=<?php echo $email; ?>"  style='color: white;' >Approve</a>
        </button>
        
    </div>

    <?php
        break;
    case 'Revoked':
        ?>
        <div align="center">
        <button style="padding: 10px 20px; background-color: Green; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 20px;" name="editbtn">
            <a href="AUC.php?Action=Approved&TblName=<?php echo $sess_Table; ?>&Field=<?php echo $sess_field; ?>&id=<?php echo $email; ?>"  style='color: white;' >Approve</a>
        </button>
        <button style="padding: 10px 20px; background-color: Red; color: #fff; border: none; border-radius: 5px; cursor: pointer; font-size: 20px;" name="editbtn">
            <a href="AUC.php?Action=Rejected&TblName=<?php echo $sess_Table; ?>&Field=<?php echo $sess_field; ?>&id=<?php echo $email; ?>"  style='color: white;' >Reject</a>
        </button>
    </div>

    <?php
        break;
    
    default:
        ?>
        

    <?php
        break;
}
                

?>
    </div>
</div> -->

<?php include('includes/footer.php'); ?>