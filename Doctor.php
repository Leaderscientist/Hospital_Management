<?php include('databcon.php')?>
<?php include('header.php')?>


<p class="d-title">Doctor Page</p>
<div class="psidebar2">
        <a href="index.php" class="menu-item">
            <img src="Dashboard.jpg" alt="Dashboard" width="20" height="20">
            <span>Dashboad</span>
        </a>
</div>
    <table class="table table-hover table-bordered table-sprited">
        <thead>
            <tr>
                <th>ID</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Specialization</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
        <?php

            $query = "SELECT * FROM doctor";
            $result = mysqli_query($connection, $query);

            if(!$result){
                die("Connection fail: " .mysqli_error($connection));
            }
            else{
                while($row = mysqli_fetch_assoc($result)){
                    ?>

                    <tr>
                        <td><?php echo $row['id']?></td>
                        <td><?php echo $row['first_name']?></td>
                        <td><?php echo $row['last_name']?></td>
                        <td><?php echo $row['phone']?></td>
                        <td><?php echo $row['email']?></td>
                        <td><?php echo $row['Specialization']?></td>
                        <td>
                            <?php

                                
                                    if ($row['Status'] == 1) {
                                        // Currently Active → switch to On Leave (0)
                                        echo "<a href='active.php?id={$row['id']}&status=0' class='btn btn-success'>Active</a>";
                                    } else {
                                        // Currently On Leave → switch to Active (1)
                                        echo "<a href='active.php?id={$row['id']}&status=1' class='btn btn-danger'>On Leave</a>";
                                    }

                            ?>

                        </td>
                    </tr>
        <?php
                }
            }
        ?>
    </tbody>
    </table>
    

<?php include('footer.php')?>