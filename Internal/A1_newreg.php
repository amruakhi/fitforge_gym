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
$sess_Table = $_SESSION['temptablename'] = $_GET['table'];
$sess_field = $_SESSION['tempfieldname'] = $_GET['field'];
$Query = "SELECT * FROM  $sess_Table ";
$connection = mysqli_connect("localhost", "root", "", "2024_gym");
$Result = mysqli_query($connection, $Query);



?>
<!-- Blank Start -->

<div class="container-fluid pt-4 px-4">
    <div class="row bg-secondary rounded align-items-center justify-content-center mx-0">
        <div class="col-12">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h2 class="mb-4" align="center">New Registrations</h2>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th scope="col">Sr No</th>
                                            <th scope="col">Full Name</th>
                                            <th scope="col">Email</th>
                                            <th scope="col">Phone No</th>
                                            <th scope="col">Gender</th>
                                            <th scope="col">Age</th>
                                            <th scope="col">View</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    <?php
while($Row = mysqli_fetch_assoc($Result))
// while($Row = mysql_fetch_assoc($Result))
{



                                    ?>
                                        <tr>
                                            <th scope="row"><?php echo $Srno; ?></th>
                                            <td><?php echo $Row['name']; ?></td>
                                            <td><?php echo $Row[$sess_field]; ?></td>
                                            <td><?php echo $Row['ph_no']; ?></td>
                                            <td><?php echo $Row['gender']; ?></td>
                                            <td><?php echo getAge($Row['dob']); ?> yrs</td>
                                            <?php $e=$Row[$sess_field]; $Link = "A11_viewmem.php?email=$e"; ?>
                                            <td><a href="<?php echo $Link; ?>">View</td>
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