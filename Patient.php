<?php include ('databcon.php')?>
<?php include('header.php')?>



<p class="d-title">Patient Page</p>
<div class="psidebar2">
        <a href="index.php" class="menu-item">
            <img src="Dashboard.jpg" alt="Dashboard" width="20" height="20">
            <span>Dashboad</span>
        </a>
<div class="main-content">
    <form action="" method="get">
        <input type="text" class="form-control" name="search" placeholder="search user by phone">
    </form>
    <h5>Patient Record</h5>
    <table class="table table-hover table-bordered table-sprited">
        <thead>
            <tr>
                <th>ID</th>
                <th>FIRST NAME</th>
                <th>LAST NAME</th>
                <th>PHONE</th>
                <th>DATE OF BIRTH</th>
                <th>MEDICAL HISTORY</th>
                <th>MEDICATION AND ALERGIES</th>
                 <th>CURRENT ISSUES</th>
                <th>CLINICAL DATA</th>
                <th>UPADATE</th>
                <th>DELETE</th>
            </tr>
        </thead>
        <tbody>
            <?php

    

$query = "SELECT * FROM patient";
if(isset($_GET['search'])){
    $phone = $_GET['search'];
        $query = "SELECT * FROM patient where phone = ". $phone;
}

                $result = mysqli_query($connection,$query);

                if(!$result){
                    die("Connection fail" .mysqli_error($connection));
                }
                else{
                    while($row = mysqli_fetch_assoc($result)){
                     ?>
                        <tr>
                            <td><?php echo $row['id']?></td>
                            <td><?php echo $row['first_name']?></td>
                            <td><?php echo $row['last_name']?></td>
                            <td><?php echo $row['phone']?></td>
                            <td><?php echo$row['date_of_birth']?></td>
                            <td><?php echo$row['medical_history']?></td>
                            <td><?php echo$row['medications_and_allergies']?></td>
                            <td><?php echo$row['current_Issue']?></td>
                            <td><?php echo$row['clinical_data']?></td>
                            <td><a href="Update.php?id=<?php echo $row['id']?>" class="btn btn-success">UPDATE</a></td>
                            <td><a href="Delete.php?id=<?php echo $row['id']?>" class="btn btn-danger">DELETE</a></td>
                        </tr>
                     <?php 
                    }
                }
            ?>
        </tbody>
    </table>
    </div>
                    <?php
                        if(isset($_GET['delete_msg'])){
                            echo $_GET['delete_msg'];
                        }
                    ?>
<?php include('footer.php')?>
    