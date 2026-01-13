<?php
include("../db_connect.php");

header('Content-Type: text/csv; charset=utf-8');
      header('Content-Disposition: attachment; filename=workoutdata.csv');
       $output = fopen("php://output", "w");
     fputcsv($output, array('log_id','temail','workout_date','exercise_name','sets','reps','weight'));
	 //$id=$_GET['id'];
         $query = "SELECT * FROM workoutlogs";
         $result = mysql_query($query);
         while($row = mysql_fetch_array($result))
         {
            fputcsv($output,array($row['log_id'],$row['temail'],$row['workout_date'],$row['exercise_name'],$row['sets'],$row['reps'],$row['weight']));
         }
         
              
             
         
      fclose($output);

?>

<!-- 
    When the trainer looks at the output plot chart, they can identify patterns of members working out in the gym by examining how the data points are clustered and the locations of the centroids. Here's how the trainer can interpret the plot:

Cluster Distribution: The trainer can observe how the data points are grouped into clusters. Each cluster represents a group of workout sessions with similar characteristics. For example, one cluster might represent members who perform a high number of sets and reps with heavy weights, while another cluster might represent members who prefer lighter weights with more repetitions.

Centroid Locations: The centroids represent the central points of each cluster. By looking at the locations of the centroids, the trainer can get an idea of the average characteristics of the workout sessions within each cluster. For instance, if a centroid is located at a high number of sets and reps with heavy weights, it indicates that the members in that cluster tend to perform intense strength training workouts.
Separation Between Clusters: The distance between clusters and the arrangement of clusters on the plot can provide insights into how distinct the different groups of members are in terms of their workout preferences. If clusters are well-separated, it suggests clear differences in workout habits among different groups of members. 
-->