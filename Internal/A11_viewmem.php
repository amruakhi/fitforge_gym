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
$sess_Table = $_SESSION['temptablename'];
$sess_field = $_SESSION['tempfieldname'];
$email = $_GET['email'];
$Query = "SELECT * FROM  $sess_Table WHERE $sess_field='$email'"; //echo $Query;
$Result = mysqli_query($connection,$Query);
$Row = mysqli_fetch_assoc($Result);
$status = $Row['status'];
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
                                        <td>Home Address </td><td> <?php echo $Row['address']; ?></td>
                                    </tr>    
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                    
                    
                </div>
            </div>
<div class="container-fluid pt-4 px-4">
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

        case 'Updated':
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
        <!-- code... -->

    <?php
        break;
}
                

?>
    </div>
</div>

<?php include('includes/footer.php'); ?>