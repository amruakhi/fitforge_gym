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
$memail = $_GET['email'];
$Query = "SELECT * FROM workoutlogs AS l JOIN acc_member AS am ON am.memail = l.memail WHERE l.memail='$memail'"; //echo $Query;
$Result = mysqli_query($connection,$Query);



?>
<!-- Blank Start -->

<div class="container-fluid pt-4 px-4">
    <div class="row bg-secondary rounded align-items-center justify-content-center mx-0">
        <div class="col-12">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h2 class="mb-4" align="center">Workout Progress of </h2>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Sr No</th>
                                            <th scope="col">Full Name</th>
                                            <th scope="col">Workout Date</th>
                                            <th scope="col">Exercise Name</th>
                                            <th scope="col">Set</th>
                                            <th scope="col">Rep</th>
                                            <th scope="col">Weight</th>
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
                                            <td><?php echo $Row['workout_date']; ?></td>
                                            <td><?php echo $Row['exercise_name']; ?></td>
                                            <td><?php echo $Row['sets']; ?></td>
                                            <td><?php echo $Row['reps']; ?></td>
                                            <td><?php echo $Row['weight']; ?> kg</td>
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