<?php
include_once('db_connect.php');

if (isset($_POST['registerbtn'])) {
    $error_message = "";
    $success_message = "";
    
    $type_of_account = trim($_POST['type_of_account']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $gender = trim($_POST['gender']);
    $dob = $_POST['dob'];
    $ph_no = trim($_POST['ph_no']);
    $address = trim($_POST['address']);
    $aadhaar_no = trim($_POST['aadhaar_no']);
    $aadhaar_upload = $_FILES['aadhaar_upload'];
    $password = trim($_POST['password']);
    $confirmpassword = trim($_POST['cpassword']);
    $username = $email;
    
    $isValid = true;

    if ($name == '' || $email == '' || $password == '' || $confirmpassword == '' || $gender == '' || $dob == '' || $address == '' || $aadhaar_no == '') {
        $isValid = false;
        $error_message = "Please fill all fields.";
    }

    if ($isValid && ($password != $confirmpassword)) {
        $isValid = false;
        $error_message = "Confirm password not matching.";
        echo "<script>alert('$error_message');</script>";
    }

    if ($isValid && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $isValid = false;
        $error_message = "Invalid Email-ID.";
    }

    if ($isValid) {
        switch ($type_of_account) {
            case 'Member':
                if (char_validator('acc_member', 'memail', $email, 'Email ID Already existing! Try again.') != 'OK') {
                    $isValid = false;
                }
                if (int_validator('acc_member', 'ph_no', $ph_no, 'Phone Number Already existing! Try again.') != 'OK') {
                    $isValid = false;
                }
                if (char_validator('login', 'username', $email, 'Email ID Already existing! Try again.') != 'OK') {
                    $isValid = false;
                }
                if (int_validator('acc_member', 'aadhaar_no', $aadhaar_no, 'Aadhaar Number Already existing! Try again.') != 'OK') {
                    $isValid = false;
                }
                break;

            case 'Trainer':
                if (char_validator('acc_trainer', 'temail', $email, 'Email ID Already existing! Try again.') != 'OK') {
                    $isValid = false;
                }
                if (int_validator('acc_trainer', 'ph_no', $ph_no, 'Phone Number Already existing! Try again.') != 'OK') {
                    $isValid = false;
                }
                if (char_validator('login', 'username', $email, 'Email ID Already existing! Try again.') != 'OK') {
                    $isValid = false;
                }
                if (int_validator('acc_trainer', 'aadhaar_no', $aadhaar_no, 'Aadhaar Number Already existing! Try again.') != 'OK') {
                    $isValid = false;
                }
                break;

            default:
                echo "Execution error at type of Account.";
                $isValid = false;
                break;
        }
    }

    if ($aadhaar_upload['error'] === UPLOAD_ERR_OK) {
        $target_dir2 = "Internal/ddocuments/";
        $aadhaar_doc = $target_dir2 . '_aadhaar_of_' . $email . '.pdf';
        move_uploaded_file($aadhaar_upload["tmp_name"], $aadhaar_doc);
    }

    if (isset($_FILES["photo"]) && $_FILES["photo"]["error"] == 0) {
        $allowed_extensions = array("jpg", "jpeg", "png");
        $file_extension = pathinfo($_FILES["photo"]["name"], PATHINFO_EXTENSION);

        if (in_array($file_extension, $allowed_extensions)) {
            $filename = $email . '.' . $file_extension;
            $upload_dir = "Internal/profilepic/";
            $photo = $upload_dir . $filename;
            move_uploaded_file($_FILES["photo"]["tmp_name"], $photo);
        }
    }

    if ($isValid) {
        if ($type_of_account == 'Member') {
            $RegTable = "acc_member";
            $Reg_query = "INSERT INTO $RegTable (name, gender, memail, dob, ph_no, address, photo, aadhaar_no, aadhaar_doc, status) 
                          VALUES ('$name', '$gender', '$email', '$dob', '$ph_no', '$address', '$photo', '$aadhaar_no', '$aadhaar_doc', 'New')";

            $Login_Query = "INSERT INTO login (username, password, name, type, account_status) 
                            VALUES ('$email', '$password', '$name', '$type_of_account', 'New')";

            mysqli_query($connection, $Reg_query);
            mysqli_query($connection, $Login_Query);

            echo "<script>alert('Registration successful!');</script>";
            echo "<script>location.href='UniversalLogin.php'</script>";
        } elseif ($type_of_account == 'Trainer') {
            $RegTable = "acc_trainer";
            $Reg_query = "INSERT INTO $RegTable(temail,name,ph_no,gender,dob,address,photo,aadhaar_no,aadhaar_doc,status)
                          VALUES('$email','$name','$ph_no','$gender','$dob','$address','$photo','$aadhaar_no','$aadhaar_doc','New')";
            $Login_Query = "INSERT INTO login (username, password, name, type, account_status) 
                            VALUES ('$email', '$password', '$name', '$type_of_account', 'New')";
            mysqli_query($connection, $Reg_query);
            mysqli_query($connection, $Login_Query);
            echo "<script>alert('Registration successful!');</script>";
            echo "<script>location.href='UniversalLogin.php'</script>";
        } else {
            echo "<script>alert('Registration failed!');</script>";
            echo "<script>location.href='Universal.php'</script>";
        }
    } else {
        echo "<script>alert('Registration failed!');</script>";
        echo "<script>location.href='UniversalLogin.php'</script>";
    }
}



//-------------------------- Universal login code------------------------------------

if(isset($_POST['loginbtn']))
{
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $table = 'login';
    $sql = "SELECT * FROM $table WHERE username = '$username' AND (account_status = 'New' OR account_status = 'Approved')";
    $result = mysqli_query($connection,$sql);

    if (mysqli_num_rows($result) > 0) 
        {
            $row = mysqli_fetch_assoc($result);

            $Table_Password = $row['password'];
            $type_of_user = $row['type'];
            $name = $row['name'];

            if ($password == $Table_Password&&$row['account_status'] == 'Approved') 
            {
                echo "<script>alert('Login successful! Welcome, $name.');</script>";

                switch ($type_of_user) 
                    {
                        case 'Member':
                            echo "Member login success";
                            $_SESSION['username'] = $username;
                            $_SESSION['usertype'] = $type_of_user;
                            $_SESSION['name'] = $row['name'];
                            $_SESSION['account_status'] = $row['account_status'];
                            echo "<script>location.href='Internal/index.php'</script>";
                            break;

                        case 'Trainer':
                            echo "Trainer login success!";
                            $_SESSION['username'] = $username;
                            $_SESSION['usertype'] = $type_of_user;
                            $_SESSION['name'] = $row['name'];
                            $_SESSION['account_status'] = $row['account_status'];
                            echo "<script>location.href='Internal/index.php'</script>";
                            break;

                        case 'Admin':
                            $_SESSION['username'] = $username;
                            $_SESSION['usertype'] = $type_of_user;
                            $_SESSION['name'] = $row['name'];
                            $_SESSION['account_status'] = $row['account_status'];
                            echo "Admin login success!";
                            echo "<script>location.href='Internal/index.php'</script>";
                            break;

                        default:
                            $message = "Default Error occured!";
                            echo $message;
                            echo "<script>alert('$message');</script>";
                            echo "<script>location.href='index.php'</script>";
                            break;
                    }
            }
            else 
            {
                $message = "Incorrect Password or account is not approved. Try Again!";
                $location = "UniversalLogin.php";

                echo "<script>alert('$message');</script>";
                echo "<script>location.href = '$location';</script>";
                echo $message;
            }
            
        }
    else 
    {
            $message = "Invalid Username or Account is Blocked/Rejected!";
            $location = "index.php";
            echo "<script>alert('$message');</script>";
            echo "<script>location.href = '$location';</script>";
            echo $message;
    }
}
//-------------------------- Universal login code----XXXXXXXXXXXXXXXXXXX--------------------------------
?>