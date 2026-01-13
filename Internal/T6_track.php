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
$email = $_SESSION['username'];
$Query = "SELECT * FROM  acc_member AS am JOIN members_trainer AS mt ON am.memail = mt.memail WHERE temail='$email'";
$Result = mysqli_query($connection,$Query);



?>
<!-- Blank Start -->

<div class="container-fluid pt-4 px-4">
    <div class="row bg-secondary rounded align-items-center justify-content-center mx-0">
        <div class="col-12">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h2 class="mb-4" align="center">Track Progress of your Gym Members</h2>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Sr No</th>
                                            <th scope="col">Full Name</th>
                                            <th scope="col">Gender</th>
                                            <th scope="col">Age</th>
                                            <th scope="col">Show Progress</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
$Srno = 1;
while($Row = mysqli_fetch_assoc($Result))
{



                                    ?>
                                        <tr>
                                            <th scope="row"><?php echo $Srno; ?></th>
                                            <td><?php echo $Row['name']; ?></td>
                                            <td><?php echo $Row['gender']; ?></td>
                                            <td><?php echo getAge($Row['dob']); ?> yrs</td>
                                            <?php $e=$Row['memail']; $Link = "T6_showprogress.php?email=$e"; ?>
                                            <td><a href="<?php echo $Link; ?>">Show Progress</td>
                                        </tr>
<?php
$Srno++;
}
?>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
    </div>
</div>
<!-- Blank End -->


<?php include('includes/footer.php'); ?>