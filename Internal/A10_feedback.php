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

$sql = "SELECT * FROM feedbacks";
$result = mysql_query($sql);
echo '<div class="container-fluid pt-4 px-4">';
    echo '<div class="row bg-secondary rounded align-items-center justify-content-center mx-0">';
// Check if there are any rows returned
if (mysql_num_rows($result) > 0) {
    // Output data of each row in a table
    echo '<div class="col-12">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h2 class="mb-4" align="center">Feedbacks</h2>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Feedback</th>
                <th>Submitted At</th>
            </tr></thead>';
    while($row = mysql_fetch_assoc($result)) {
        echo "<tbody><tr>
                <td>".$row["id"]."</td>
                <td>".$row["name"]."</td>
                <td>".$row["email"]."</td>
                <td>".$row["feedback"]."</td>
                <td>".$row["submitted_at"]."</td>
            </tr>";
    }
    
} else {
    echo "0 results";
}
    echo '</tbody>
                                </table>
                            </div>
                        </div>
                    </div>
    </div>
</div>';

?>



<?php include('includes/footer.php'); ?>





