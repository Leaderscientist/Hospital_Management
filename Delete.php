<?php include('databcon.php')?>
<?php

    if(isset($_GET['id'])){

        $id = $_GET['id'];

        $query = "DELETE FROM patient WHERE id = '$id'";
        $result = mysqli_query($connection, $query);

        if(!$result){
            die("Query fail" .mysqli_errno($connection));
        }
        else{
            header("location:Patient.php?delete_msg=patient record is deleted");
        }
    }
?>