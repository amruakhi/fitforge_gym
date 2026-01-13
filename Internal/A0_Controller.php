<?php
include_once('../db_connect.php'); 

//----------------------------------------------------
if(isset($_POST['AssignTrainer']))
{
    $memail = $_POST['Member'];
    $temail = $_POST['Trainer'];

    $Query3 = "UPDATE members_trainer SET temail='$temail',status='Assigned' WHERE memail='$memail'";
    $Result3 = mysql_query($Query3);

    if($Result3)
    {
        echo "<script>alert('Trainer Assigned!')</script>";
        echo "<script>location.href='index.php';</script>";
    }else{
        echo "<script>alert('Technical Error! Contact Developer')</script>";
        echo "<script>location.href='index.php';</script>";
    }


}

?>