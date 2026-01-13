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

$sql = "SELECT * FROM bug_reports";
$result = mysql_query($sql);
echo '<div class="container-fluid pt-4 px-4">';
    echo '<div class="row bg-secondary rounded align-items-center justify-content-center mx-0">';
// Check if there are any rows returned
if (mysql_num_rows($result) > 0) {
    // Output data of each row in a table
    echo '<div class="col-12">
                        <div class="bg-secondary rounded h-100 p-4">
                            <h2 class="mb-4" align="center">Bug reported</h2>
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                <th>ID</th>
                <th>Reporter Name</th>
                <th>Reporter Email</th>
                <th>Description</th>
                <th>Steps to Reproduce</th>
                <th>Expected Behavior</th>
                <th>Actual Behavior</th>
                
                <th>Browser</th>
                <th>Device</th>
                <th>Operating System</th>
                <th>Severity</th>
                <th>Reported At</th>
            </tr></thead>';
    while($row = mysql_fetch_assoc($result)) {
        echo "<tbody><tr>
                <td>".$row["id"]."</td>
                <td>".$row["reporter_name"]."</td>
                <td>".$row["reporter_email"]."</td>
                <td>".$row["description"]."</td>
                <td>".$row["steps_to_reproduce"]."</td>
                <td>".$row["expected_behavior"]."</td>
                <td>".$row["actual_behavior"]."</td>
                
                <td>".$row["browser"]."</td>
                <td>".$row["device"]."</td>
                <td>".$row["operating_system"]."</td>
                <td>".$row["severity"]."</td>
                <td>".$row["reported_at"]."</td>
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





