<?php
include_once('../db_connect.php'); 

//----------------------------------------------------
if(isset($_POST['TP1Save']))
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

    	$q = "UPDATE acc_trainer SET status='Updated',ph_no=$ph_no,address='$address' WHERE temail='$email'"; echo $q;
    	$result = mysql_query($q);
    	if($result0 && $result)
    	{
    		echo "<script>alert('Profile Updated Successfully')</script>";
    		//echo "<script>location.href='index.php';</script>";

    	}else{
    		echo "<script>alert('Profile Updated Failed! Contact Developer')</script>";
    		//echo "<script>location.href='index.php';</script>";
    	}
    }else{
		echo "<script>alert('Technical Error! Contact Developer')</script>";
		//echo "<script>location.href='index.php';</script>";
    }

}


//----------------------------------------------------
if(isset($_POST['TP2Save']))
{
	$email = $_SESSION['username'];
	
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

    	$q = "UPDATE acc_trainer SET status='Updated',photo='$photo',aadhaar_doc='$aadhaar_doc' WHERE temail='$email'"; echo $q;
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
if(isset($_POST['TP3Save']))
{
	$email = $_SESSION['username'];
	$exp = $_POST['experience'];
	$cert = $_POST['certification'];
	
	
	$cert_upload = $_FILES['cert_upload'];
	// Process lic upload (consider validation for PDF format)
	 if ($cert_upload['error'] === UPLOAD_ERR_OK) {
        $target_dir2 = "ddocuments/"; // Change this to your upload directory (same or separate)
        $doc_cert = $target_dir2 . '_certificate_of_'. $email .'.pdf';

        $dir = $doc_cert;
        if (move_uploaded_file($cert_upload["tmp_name"], $dir)) {
        echo "Certificate upload successful.";
        } else {
        echo "Error uploading Certificate document.";
        }
    }


    $resume_upload = $_FILES['resume_upload'];
	// Process lic upload (consider validation for PDF format)
	 if ($resume_upload['error'] === UPLOAD_ERR_OK) {
        $target_dir2 = "ddocuments/"; // Change this to your upload directory (same or separate)
        $doc_resume = $target_dir2 . '_resume_of_'. $email .'.pdf';

        $dir2 = $doc_resume;
        if (move_uploaded_file($resume_upload["tmp_name"], $dir2)) {
        echo "Resume upload successful.";
        } else {
        echo "Error uploading Resume document.";
        }
    }


	$isValid =true;

    if($isValid)
    {
    	$q0 = "UPDATE login SET account_status='New' WHERE username='$email'"; echo $q0;
    	$result0 = mysql_query($q0);

    	$q = "UPDATE trainer_info SET status='Updated',certification='$cert',cert_upload='$doc_cert',experience='$exp',resume_upload='$doc_resume' WHERE temail='$email'"; echo $q;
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
if(isset($_POST['Personalised']))
{
    $email = $_SESSION['username'];
    $WO = $_POST['WO'];
    $description = $_POST['description'];
    $memail = $_POST['memail'];
    
    $isValid =true;
    
    if($isValid)
    {
        $q = "UPDATE members_trainer SET workout_name='$WO',description='$description' WHERE memail='$memail'"; echo $q;
        $result = mysql_query($q);
        if($result)
        {
            echo "<script>alert('Personalised Workout Updated')</script>";
            echo "<script>location.href='index.php';</script>";

        }else{
            echo "<script>alert('Updated Failed! Contact Developer')</script>";
            echo "<script>location.href='index.php';</script>";
        }
    }else{
        echo "<script>alert('Technical Error! Contact Developer')</script>";
        echo "<script>location.href='index.php';</script>";
    }

}

?>