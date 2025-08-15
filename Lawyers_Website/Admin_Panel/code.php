<?php
include_once 'session.php';
// connection with Database..
$connection=mysqli_connect("localhost","root","","lawyermanagement");

// insert Data into User Table of Database.
if (isset($_POST['submitUserData'])) {
    $fname=$_POST['first_Name'];
    $lname=$_POST['last_Name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $phone=$_POST['contact_number'];
    $address=$_POST['full_address'];
    $city=$_POST['city'];
    $zipcode=$_POST['zip_code'];
    $role="user";
    $source=$_POST['source'] ?? 'user';

     $checkemail = mysqli_query($connection, "SELECT * FROM user WHERE email='$email'");
    if (mysqli_num_rows($checkemail) > 0) {
        echo "<script>alert('This email already exists'); location.assign('user_register.php');</script>";
    }
    else{
        $addUserData=mysqli_query($connection,"insert into user(first_name,last_name,email,password,phone,address,city,zipcode,role) values('$fname','$lname','$email','$password','$phone','$address','$city','$zipcode','$role')");
         if ($addUserData) {
                $_SESSION["registermessage"]="Register Successfully";
                if($source == 'admin'){
                    echo "<script>alert('User added by admin successfully');location.assign('public.php?adduser');</script>";
                }else{
                echo "<script>alert('Register Successfully'); location.assign('../Website/index.php');</script>";
                }
            } else {
                echo "<script>alert('Please! Enter Valid Data'); location.assign('user_register.php');</script>";
            }
    }
}

// login
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $userlogin = mysqli_query($connection, "SELECT * FROM user WHERE email='$email' AND password='$password'");
    $lawyerlogin = mysqli_query($connection, "SELECT * FROM lawyer WHERE email='$email' AND password='$password'");
    if (mysqli_num_rows($userlogin) > 0) {
        $data = mysqli_fetch_array($userlogin);
        if ($data['role'] == "admin") {
            $_SESSION['adminname']=$data['first_Name']." ".$data['last_Name'];
            // $_SESSION['u_id']==TRUE;
                $_SESSION['A_id']=$data['u_id'];
                $_SESSION['role']=$data['role'];
            header("location:public.php?admindashboard");
        }
         else if($data['role']=="user"){
            $_SESSION['user_id']=$data['u_id'];
            $_SESSION['user_name']=$data['first_Name']." ".$data['last_Name'];
            $_SESSION['user_email']=$data['email'];
            echo "<script>
            alert('Login Successfully');
            location.assign('../Website/index.php');
            </script>";
        }
    }
    else if (mysqli_num_rows($lawyerlogin) > 0) {
        $data = mysqli_fetch_array($lawyerlogin);
        if ($data['role'] == "lawyer" && $data['status'] == "approved") {
            $_SESSION['lawyer_name']=$data['first_name']." ".$data['last_name'];
            $_SESSION['l_id']=$data['lawyer_id'];
             echo "<script>
            alert('Login Successfully');
            location.assign('../Lawyer_Panel/index.php');
            </script>";
        }
        else if ($data['role'] == "lawyer" && $data['status'] == "pending") {
            echo "<script>
            alert('Your account is pending approval by the admin.'); location.assign('login.php');</script>";
        }
        else if ($data['role'] == "lawyer" && $data['status'] == "rejected") {
            echo "<script>
            alert('Your account has been rejected by the admin.'); location.assign('../Website/index.php');</script>";
        }
    }
    else {
        echo "<script>alert('Invalid Email or Password'); location.assign('login.php');</script>";
    }
}

// insert Data into Lawyer Table of Database.
if (isset($_POST['lawyerRegisteration'])) {
    $fname=$_POST['first_Name'];
    $lname=$_POST['last_Name'];
    $email=$_POST['email'];
    $password=$_POST['password'];
    $phone=$_POST['contact_number'];
    $institute=$_POST['university_College'];
    $degree=$_POST['degree'];
    $passingYear=$_POST['passing_year'];

    $address=$_POST['full_address'];
    $city=$_POST['city'];
    $zipcode=$_POST['zip_code'];
    $practiceDuration=$_POST['practise_Length'];
    $case_handle = implode(", ", $_POST['case_handle']);
    $speciallity=$_POST['speciality'];
    $role="lawyer";
    $status="pending";
    
    $imgname=$_FILES['fileToUpload']['name'];
    $imgsize=$_FILES['fileToUpload']['size'];
    $imgtmpname=$_FILES['fileToUpload']['tmp_name'];
    $imgtype=PATHINFO($imgname,PATHINFO_EXTENSION);
    $destination="images/lawyer/".$imgname;

     $checkemail = mysqli_query($connection, "SELECT * FROM lawyer WHERE email='$email'");
    if (mysqli_num_rows($checkemail) > 0) {
        echo "<script>alert('This email already exists'); location.assign('../Lawyer_panel/lawyer_register.php');</script>";
    }
    else{
         if (move_uploaded_file($imgtmpname,$destination)) {
        $addUserData=mysqli_query($connection,"insert into lawyer(first_name,last_name,email,password,contact_number,university_College,degree,passing_year,full_address,city,zip_code,practise_Length,case_handle,speciality,role,image,status) values('$fname','$lname','$email','$password','$phone','$institute','$degree','$passingYear','$address','$city','$zipcode','$practiceDuration','$case_handle','$speciallity','$role','$imgname','$status')");
         if ($addUserData) {
                // $_SESSION["registermessage"]="Register Successfully";
                // header('location:login.php');
                echo "<script>alert('Register Successfully! Wait for Admin Approval.'); location.assign('../Website/index.php');</script>";
            }
    }
    else {
        echo "<script>alert('Image upload failed'); location.assign('user_register.php');</script>";
    }
            }

}

// ✅ Update Lawyer Status
if (isset($_POST['status']) && isset($_POST['lawyer_id'])) {
    $lawyer_id = intval($_POST['lawyer_id']);
    $status = mysqli_real_escape_string($connection, $_POST['status']);

    // Get lawyer info for email
    $lawyerQuery = mysqli_query($connection, "SELECT email, first_name, last_name FROM lawyer WHERE lawyer_id=$lawyer_id");
    $lawyerData = mysqli_fetch_assoc($lawyerQuery);
    $lawyerEmail = $lawyerData['email'];
    $lawyerName = $lawyerData['first_name'] . " " . $lawyerData['last_name'];

    // Update status in DB
    $updateStatus = "UPDATE lawyer SET status='$status' WHERE lawyer_id=$lawyer_id";
    mysqli_query($connection, $updateStatus);

    // Email sending
    include_once '../Lawyer_Panel/email-send/src/send_mail.php'; // same file used in appointment system

    if ($status == 'approved') {
        $subject = "Approval Notification - Just Law";
        $body = "
            Dear $lawyerName,<br><br>
            Congratulations! Your account has been approved by the admin.<br>
            You can now log in and start using the Just Law platform.<br><br>
            Regards,<br>
            Just Law Team
        ";
        sendAppointmentEmail($lawyerEmail, $subject, $body);

    } elseif ($status == 'rejected') {
        $subject = "Rejection Notification - Just Law";
        $body = "
            Dear $lawyerName,<br><br>
            We regret to inform you that your account registration has been rejected by the admin.<br>
            For more details, please contact our support team.<br><br>
            Regards,<br>
            Just Law Team
        ";
        sendAppointmentEmail($lawyerEmail, $subject, $body);
    }

    header("Location: public.php?adminlawyers");
    exit();
}

// delete modal code for user
if(isset($_POST['delete'])){
    $id = $_POST['u_id'];
    $delete_query=mysqli_query($connection,"delete from user where u_id = '$id' ");
    if($delete_query){
        echo "<script>
        alert('Your data deleted successfully!')
        location.assign('public.php?adminuser')
        </script>";
    }
}

// update modal code for user
if (isset($_POST['update_user'])) {
    $id = $_POST['u_id'];
    $fname = $_POST['first_Name'];
    $lname = $_POST['last_Name'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $zipcode = $_POST['zipcode'];

    // Update Query
    $sql = "UPDATE user SET 
        first_Name = '$fname',
        last_Name = '$lname',
        email = '$email',
        password = '$password',
        phone = '$phone',
        address = '$address',
        city = '$city',
        zipcode = '$zipcode'
        WHERE u_id = $id";

    $result = mysqli_query($connection, $sql);

     if($result){
        echo "<script>
        alert('Your data updated successfully!')
        location.assign('public.php?adminuser')
        </script>";
    }
}

// delete modal code for lawyer
if(isset($_POST['delete_lawyer'])){
    $id = $_POST['lawyer_id'];

    $delete_query_appointment=mysqli_query($connection,"delete from appointment_booking where law_id = '$id' ");
    $delete_query_lawyers=mysqli_query($connection,"delete from lawyer where lawyer_id = '$id' ");
    if($delete_query_lawyers){
        echo "<script>
        alert('Your data deleted successfully!')
        location.assign('public.php?adminlawyers')
        </script>";
    }
}

// update modal code for lawyers
if (isset($_POST['updateLawyerBtn'])) {
    $lawyer_id = $_POST['lawyer_id'];
    $first_name = $_POST['first_Name'];
    $last_name = $_POST['last_Name'];
    $email = $_POST['email'];
    $contact = $_POST['contact_number'];
    $full_address = $_POST['full_address'];
    $city = $_POST['city'];
    $zip = $_POST['zip_code'];
    $university = $_POST['university_College'];
    $degree = $_POST['degree'];
    $year = $_POST['passing_year'];
    $practise = $_POST['practise_Length'];
    $speciality = $_POST['speciality'];
    $case_handle = $_POST['case_handle']; // simple text input

    $newImage = $_FILES['fileToUpload']['name'];
    $image_tmp = $_FILES['fileToUpload']['tmp_name'];

    if (!empty($newImage)) {
        $imagePath = "images/lawyer/" . $newImage;
        move_uploaded_file($image_tmp, $imagePath);
        $query = "UPDATE lawyer SET 
            first_name='$first_name',
            last_name='$last_name',
            email='$email',
            contact_Number='$contact',
            full_address='$full_address',
            city='$city',
            zip_code='$zip',
            university_College='$university',
            degree='$degree',
            passing_year='$year',
            practise_Length='$practise',
            case_handle='$case_handle',
            speciality='$speciality',
            image='$newImage'
            WHERE lawyer_id='$lawyer_id'";
    } else {
        $query = "UPDATE lawyer SET 
            first_name='$first_name',
            last_name='$last_name',
            email='$email',
            contact_Number='$contact',
            full_address='$full_address',
            city='$city',
            zip_code='$zip',
            university_College='$university',
            degree='$degree',
            passing_year='$year',
            practise_Length='$practise',
            case_handle='$case_handle',
            speciality='$speciality'
            WHERE lawyer_id='$lawyer_id'";
    }

    $result = mysqli_query($connection, $query);
    if ($result) {
        echo "<script>alert('Updated successfully!'); location.href='public.php?adminlawyers';</script>";
    } else {
        echo "<script>alert('Update failed!');</script>";
    }
}

// insert Data into CONTACT Table of Database.
if(isset($_POST['contactsubmit'])){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $subject=$_POST['subject'];
    $message=$_POST['message'];

    $contact_query= "INSERT INTO contact_form (name,email,subject,message) VALUES ('$name','$email','$subject','$message')";
    $contact_result= mysqli_query($connection,$contact_query);

    if($contact_result){
        echo "success";
    } else{
        echo "error";
    }

}

// add new services


// Fetch distinct specialities from lawyer table
$specialities = mysqli_query($connection, "SELECT DISTINCT speciality FROM lawyer");

if(isset($_POST['submit'])){
    $title = $_POST['title'];
    $description = $_POST['description'];
    $speciality = $_POST['speciality'];

    // Image upload
    $imageName = $_FILES['image']['name'];
    $tmpName = $_FILES['image']['tmp_name'];
    $uploadPath = "../website/assets/img/legal/" . $imageName;

    move_uploaded_file($tmpName, $uploadPath);

    $query_practice = "INSERT INTO practice_areas (title, description, speciality, image)
              VALUES ('$title', '$description', '$speciality', '$uploadPath')";

    $result_practice = mysqli_query($connection, $query_practice);

    if ($result_practice) {
        echo "<script>alert('Added Successfully!'); location.href='public.php?practice';</script>";
    } else {
        echo "<script>alert('Upload failed! Error: " . mysqli_error($connection) . "');</script>";
    }
}
    

// Fetch all practice areas
$practiceAreas = mysqli_query($connection, "SELECT * FROM practice_areas ORDER BY id DESC");

// Delete action
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($connection, "DELETE FROM practice_areas WHERE id = $id");
    echo "<script>alert('Practice Area deleted successfully!');  location.href='public.php?practice';</script>";
}

// Review submit handling
if(isset($_POST['submit_review'])) {
    if(isset($_SESSION['user_id'])) {
        $user_id = $_SESSION['user_id'];
        $review = trim($_POST['review']);
        $review = mysqli_real_escape_string($connection, $review);

        if(!empty($review)) {
            // Get username from users table (assuming table 'users' with id and name)
            $user_query = "SELECT first_Name, last_Name FROM user WHERE u_id = $user_id LIMIT 1";
            $result = mysqli_query($connection, $user_query);
            
            if($result && mysqli_num_rows($result) > 0) {
                $row = mysqli_fetch_assoc($result);
                $user_name = $row['first_Name'] . ' ' . $row['last_Name'];
            }

            // Insert review into reviews table (id, user_id, user_name, review, created_at)
               $insert_query = "INSERT INTO reviews (user_id, user_name, review, created_at) VALUES ($user_id, '$user_name', '$review', NOW())";
            if(mysqli_query($connection, $insert_query)) {
                // Success alert and redirect
                echo "<script>
                        alert('Review submitted successfully!');
                        window.location.href = '../Website/index.php';
                      </script>";
                exit;
            } else {
                // Insert failed
                echo "<script>
                        alert('Failed to submit review. Please try again.');
                        window.location.href = '../Website/index.php';
                      </script>";
                exit;
            }
        }
    } else {
        // User login nahi hai, alert show karwana
        echo "<script>alert('Please login to submit a review.');</script>";
    }
}

// Fetch all reviews
$reviews_query = "SELECT user_name, review, created_at FROM reviews ORDER BY created_at DESC";
$reviews_result = mysqli_query($connection, $reviews_query);

?>