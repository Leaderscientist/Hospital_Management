<?php include ('databcon.php')?>
<?php include('header.php')?>

<p class="d-title">Patient Page</p>
<div class="psidebar2">
        <a href="index.php" class="menu-item">
            <img src="Dashboard.jpg" alt="Dashboard" width="20" height="20">
            <span>Dashboad</span>
        </a>
</div>
<?php
if(isset($_GET['id'])){
    $id = $_GET['id'];

    $query = " SELECT * FROM patient WHERE id = '$id'";

    $result = mysqli_query($connection, $query);

    if(!$result){
        die("query failed" .mysqli_error($conection));

    }
    else{
        $row = mysqli_fetch_assoc($result);
        
    }
}
?>

    <?php

        if(isset($_POST['update_patient'])){

            $idnew = $_GET['id_new'];

            $ffname = $_POST['fname'];
            $llname = $_POST['lname'];
            $pphone = $_POST['phone'];
            $date_of_b = $_POST['dob'];
            $medical_history = $_POST['medical_h'];
            $medication_alergies = $_POST['medical_a'];
            $current_issues = $_POST['current_i'];
            $clinical_data = $_POST['clinical_d'];

            $query = "UPDATE patient SET first_name = '$ffname',
                    last_name = '$llname', 
                    phone = '$pphone', 
                    date_of_birth = '$date_of_b', 
                    medical_history = '$medical_history', 
                    medications_and_allergies = '$medication_alergies', 
                    current_Issue = '$current_issues',
                    clinical_data = '$clinical_data' WHERE id = '$idnew'";

            $result = mysqli_query($connection, $query);

            if(!$result){
            die("query failed" .mysqli_error($connection));

        }
        else{
            header('location:index.php?Update_mssg=Update Submited');
        }
        }
    ?>

    <form action="Update.php?id_new=<?php echo $id; ?>" method="POST">
        <div class="form-group">
            <label for="fname">FIRST NAME</label>
            <input type="text" name="fname" class="form-control" value="<?php echo $row['first_name']?>" >
        </div>
        <div class="form-group">
            <label for="lname">LAST NAME</label>
            <input type="text" name="lname" class="form-control" value="<?php echo $row['last_name']?>">
        </div>
        <div class="form-group">
            <label for="phone">PHONE</label>
            <input type="text" name="phone" class="form-control" value="<?php echo $row['phone']?>">
        </div>
        <div class="form-group">
            <label for="dob">DATE OF BIRTH</label>
            <input type="text" name="dob" class="form-control" value="<?php echo$row['date_of_birth']?>">
        </div>
        <div class="form-group">
            <label for="medical_h">MEDICAL HISTORY</label>
            <input type="text" name="medical_h" class="form-control" value="<?php echo$row['medical_history']?>">
        </div>
        <div class="form-group">
            <label for="medical_a">MEDICATION AND ALERGIES</label>
            <input type="text" name="medical_a" class="form-control" value="<?php echo$row['medications_and_allergies']?>">
        </div>
        <div class="form-group">
            <label for="current_i">CURRENT ISSUES</label>
            <input type="text" name="current_i" class="form-control" value="<?php echo$row['current_Issue']?>">
        </div>
        <div class="form-group">
            <label for="clinical_d">CLINICAL DATA</label>
            <input type="text" name="clinical_d" class="form-control" value="<?php echo$row['clinical_data']?>">
        </div>
        <input type="submit" class="btn btn-success" name="update_patient" value="Update">
    </form>




<?php include('footer.php')?>