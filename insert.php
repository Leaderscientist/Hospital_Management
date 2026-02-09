<?php
    include('databcon.php');
    if(isset($_POST['patient_registration'])){

        $f_name = $_POST['fname'];
        $l_name = $_POST['lname'];
        $phonen = $_POST['phone'];
        $date_of_birth = $_POST['dob'];
        $medical_hi = $_POST['medical_h'];
        $medical_ad = $_POST['medical_a'];
        $current_iss = $_POST['current_i'];
        $clinical_data = $_POST['clinical_d'];
        
        if($f_name == "" || empty($f_name)){
            header("location:index.php?message=first name empty");
        }
        if($l_name == "" || empty($l_name)){
            header("location:index.php?message=last name empty");
        } 
        if($phonen == "" || empty($phonen)){
            header("location:index.php?message=phone num empty");
        }
        if($date_of_birth == "" || empty($date_of_birth)){
            header("location:index.php?message=DOB name empty");
        }
        if($medical_hi == "" || empty($medical_hi)){
            header("location:index.php?message=Medical history name empty");
        }
        if($medical_ad == "" || empty($medical_ad)){
            header("location:index.php?message=Medical Allerge name empty");
        }
        if($current_iss == "" || empty($current_iss)){
            header("location:index.php?message=Current issues name empty");
        }
        if($clinical_data == "" || empty($clinical_data)){
            header("location:index.php?message=Clinic Data name empty");
        }
        else{
            $query = "INSERT INTO patient (first_name, last_name, phone, date_of_birth,
            medical_history, medications_and_allergies, current_issue, clinical_data) 
            VALUE ('$f_name','$l_name','$phonen','$date_of_birth','$medical_hi','$medical_ad',
            '$current_iss','$clinical_data')";

            $result = mysqli_query($connection,$query);
            
            if(!$result){
                die("Inser Error" .mysqli_error($connection));
            }
            else{
                header("location:index.php?message=submited successful");
            }
        }
    }
?>