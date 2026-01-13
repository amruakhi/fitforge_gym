<?php
include_once('../db_connect.php'); 

//----------------------------------------------------
if(isset($_POST['MP1Save']))
{
	$email = $_SESSION['username'];
	$ph_no = $_POST['ph_no'];
	$address = $_POST['address'];
	
	// Process lic upload (consider validation for PDF format)
	  // if ($lic_doc['error'] === UPLOAD_ERR_OK) {
	// 	$target_dir2 = "ddocuments/"; // Change this to your upload directory (same or separate)
	// 	$target_file2 = $target_dir2 . '_aadhaar_of_'. $Email .'.pdf';
	// 	if (move_uploaded_file($lic_doc["tmp_name"], $target_file2)) {
	// 	  echo "License upload successful.";
	// 	} else {
	// 	  echo "Error uploading License document.";
	// 	}
	  // }

	$isValid =true;
	// Check if Email-ID & Phone No already exists 
	$Valid_Message = int_validator('acc_trainer','ph_no',$ph_no,'Phone Number Already existing! Try again.');
                    if($Valid_Message != 'OK')
                    {
                        echo "<script>alert('$Valid_Message');</script>";
                        echo $Valid_Message;
                        $Valid_Message ='OK';
                        $isValid = false;
                    }
         
    if($isValid)
    {
    	$q0 = "UPDATE login SET account_status='New' WHERE username='$email'"; echo $q0;
    	$result0 = mysql_query($q0);

    	$q = "UPDATE acc_member SET status='Updated',ph_no=$ph_no,address='$address' WHERE memail='$email'"; echo $q;
    	$result = mysql_query($q);
    	if($result0 && $result)
    	{
    		echo "<script>alert('Profile Updated Successfully')</script>";
    		echo "<script>location.href='index.php';</script>";

    	}else{
    		echo "<script>alert('Profile Updated Failed! Contact Developer')</script>";
    		echo "<script>location.href='index.php';</script>";
    	}
    }else{
		echo "<script>alert('Technical Error! Contact Developer')</script>";
		echo "<script>location.href='index.php';</script>";
    }

}


//----------------------------------------------------
if(isset($_POST['MP2Save']))
{
	$email = $_SESSION['username'];
    $occupation = $_POST['occupation'];
	
	$aadhaar_upload = $_FILES['aadhaar_upload'];
	// Process lic upload (consider validation for PDF format)
	 if ($aadhaar_upload['error'] === UPLOAD_ERR_OK) {
        $target_dir2 = "ddocuments/"; // Change this to your upload directory (same or separate)
        $aadhaar_doc = $target_dir2 . '_aadhaar_of_'. $email .'.pdf';

        $dir = $aadhaar_doc;
        if (move_uploaded_file($aadhaar_upload["tmp_name"], $dir)) {
        echo "Aadhaar upload successful.";
        } else {
        echo "Error uploading Aadhaar document.";
        }
    }

//Photo

        if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
            $allowed_extensions = array("jpg", "jpeg", "png");
            $file_extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);
            // Check if file extension is allowed
            if (in_array($file_extension, $allowed_extensions)) {
                // Construct the filename as email address + file extension
                $filename = $email . '.' . $file_extension;
                
                $upload_dir = "profilepic/";
                $photo = $upload_dir . $filename;
                $dir2 = $photo;
                // Move the uploaded file to the specified directory
                if (move_uploaded_file($_FILES["photo"]["tmp_name"], $dir2)) {
                    echo "File uploaded successfully!";
                } else {
                    echo "Error uploading file.";
                }
            } else {
                echo "Invalid file extension. Allowed extensions are JPG, JPEG, and PNG.";
            }
        } else {
            echo "Error uploading file.";
    }


	$isValid =true;

    if($isValid)
    {
    	$q0 = "UPDATE login SET account_status='New' WHERE username='$email'"; echo $q0;
    	$result0 = mysql_query($q0);

    	$q = "UPDATE acc_member SET status='Updated',photo='$photo',aadhaar_doc='$aadhaar_doc' WHERE memail='$email'"; echo $q;
    	$result = mysql_query($q);

		$q2 = "UPDATE members_info SET status='Updated',occupation='$occupation' WHERE memail='$email'"; echo $q2;
    	$result2 = mysql_query($q2);
    	if($result0 && $result)
    	{
    		echo "<script>alert('Profile Updated Successfully')</script>";
    		echo "<script>location.href='index.php';</script>";

    	}else{
    		echo "<script>alert('Profile Updated Failed! Contact Developer')</script>";
    		echo "<script>location.href='index.php';</script>";
    	}
    }else{
		echo "<script>alert('Technical Error! Contact Developer')</script>";
		echo "<script>location.href='index.php';</script>";
    }

}



//----------------------------------------------------
if(isset($_POST['MP3Save']))
{
	$email = $_SESSION['username'];
	$duration = $_POST['duration'];
	$desired_goal = $_POST['desired_goal'];
	$fitness_objective = $_POST['fitness_objective'];
	$preferred_workout_time = $_POST['preferred_workout_time'];
	$isValid=true;
    if($isValid)
    {
    	$q0 = "UPDATE login SET account_status='New' WHERE username='$email'"; echo $q0;
    	$result0 = mysql_query($q0);
		$qx = "UPDATE acc_member SET status='New' WHERE memail='$email'"; echo $qx;
    	$resultx = mysql_query($qx);
		
    	$q = "UPDATE members_fitnessgoals SET status='Updated',duration='$duration',fitness_objective='$fitness_objective',preferred_workout_time='$preferred_workout_time',desired_goal='$desired_goal' WHERE memail='$email'"; echo $q;
    	$result = mysql_query($q);
    	if($result0 && $result)
    	{
    		echo "<script>alert('Profile Updated Successfully')</script>";
    		echo "<script>location.href='index.php';</script>";

    	}else{
    		echo "<script>alert('Profile Updation Failed! Contact Developer')</script>";
    		echo "<script>location.href='index.php';</script>";
    	}
    }else{
		echo "<script>alert('Technical Error! Contact Developer')</script>";
		echo "<script>location.href='index.php';</script>";
    }

}




//----------------------------------------------------
if(isset($_POST['MP4Save']))
{
	$email = $_SESSION['username'];
	$height = $_POST['height'];
	$weight = $_POST['weight'];

	$height_in_meter = $height/100;
	$bmi = $weight/ ($height_in_meter*$height_in_meter);

	$medical_issue = $_POST['medical_issue'];
	$medication = $_POST['medication'];
	$allergies = $_POST['allergies'];
	$injuries = $_POST['injuries'];
	$isValid=true;
    if($isValid)
    {
    	$q0 = "UPDATE login SET account_status='New' WHERE username='$email'"; echo $q0;
    	$result0 = mysql_query($q0);

		$qx = "UPDATE acc_member SET status='New' WHERE memail='$email'"; echo $qx;
    	$resultx = mysql_query($qx);

    	$q = "UPDATE members_healthdata SET status='Updated',height=$height,weight=$weight,bmi=$bmi,medical_issue='$medical_issue',medication='$medication',allergies='$allergies',injuries='$injuries' WHERE memail='$email'"; echo $q;
    	$result = mysql_query($q);
    	if($result0 && $result)
    	{
    		echo "<script>alert('Profile Updated Successfully')</script>";
    		echo "<script>location.href='index.php';</script>";

    	}else{
    		echo "<script>alert('Profile Updation Failed! Contact Developer')</script>";
    		echo "<script>location.href='index.php';</script>";
    	}
    }else{
		echo "<script>alert('Technical Error! Contact Developer')</script>";
		echo "<script>location.href='index.php';</script>";
    }

}


//----------------------------------------------------
if(isset($_POST['SaveProgress']))
{
    $email = $_SESSION['username'];

    $q0 = "SELECT * FROM members_trainer WHERE memail='$email'"; //echo $q0;
    $result0 = mysql_query($q0);
    $Row = mysql_fetch_assoc($result0);

    $temail = $Row['temail'];

    $workout_date = $_POST['workout_date'];
    $exercise_name = $_POST['exercise_name'];

    $sets = $_POST['sets'];
    $reps = $_POST['reps'];
    $weight = $_POST['weight'];
    
    $isValid=true;
    if($isValid)
    {
        $q = "INSERT INTO workoutlogs(memail,temail,workout_date,exercise_name,sets,reps,weight) VALUES('$email','$temail','$workout_date','$exercise_name',$sets,$reps,$weight)"; echo $q;
        $result = mysql_query($q);
        if($result)
        {
            echo "<script>alert('Progress Saved Successfully')</script>";
            echo "<script>location.href='index.php';</script>";

        }else{
            echo "<script>alert('Updation Failed! Contact Developer')</script>";
            echo "<script>location.href='index.php';</script>";
        }
    }else{
        echo "<script>alert('Technical Error! Contact Developer')</script>";
        echo "<script>location.href='index.php';</script>";
    }

}


//----------------------------------------------------
if(isset($_POST['Achievement']))
{
    $email = $_SESSION['username'];

    $des = $_POST['des'];
    $currentDateTime = date("Y-m-d H:i:s");
    
    $isValid=true;
    if($isValid)
    {
        $q = "INSERT INTO workout_achievements(memail,description,achievement_date) VALUES('$email','$des','$currentDateTime')"; echo $q;
        $result = mysql_query($q);
        if($result)
        {
            echo "<script>alert('Progress Saved Successfully')</script>";
            echo "<script>location.href='index.php';</script>";

        }else{
            echo "<script>alert('Updation Failed! Contact Developer')</script>";
            echo "<script>location.href='index.php';</script>";
        }
    }else{
        echo "<script>alert('Technical Error! Contact Developer')</script>";
        echo "<script>location.href='index.php';</script>";
    }

}

?>