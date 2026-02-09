<?php include('databcon.php')?>
<?php include('header.php')?>


    <div class="main-container">
    <header class="sidebar">
    
    <div class="sidebar2">
    <div class="sidebar1">
        <img src="logo.JPG" alt="logo" width="25" height="35">
        <span>Hospital Management</span>
    </div>
        <a href="#" class="menu-item">
            <img src="Dashboard.jpg" alt="Dashboard" width="20" height="20">
            <span>Dashboad</span>
        </a>
        <a href="Patient.php" class="menu-item">
            <img src="Patient.png" alt="Patient" width="20" height="20">
            <span>Patient</span>
        </a>
        <a href="Doctor.php" class="menu-item">
            <img src="Doctor.png" alt="Doctor" width="20" height="20">
            <span>Doctor</span>
        </a>
        <a href="#" class="menu-item">
            <img src="Calender.jpg" alt="Calender" width="20" height="20">
            <span>Appoitment</span>
        </a>
        <a href="#" class="menu-item">
            <img src="Report.png" alt="Report" width="20" height="20">
            <span>Report</span>
        </a>
        <a href="#" class="menu-item">
            <img src="Admin.png" alt="Admin" width="20" height="20">
            <span>Admin</span>
        </a>
    <div class="prbutton">
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">Patient Registration</button>
    </div>
    </div>
    </header>
    <div>
      <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#appointmentModal">Appointment</button>
    </div>
    </div>

<!-- Modal -->
<form action="insert.php" method="POST">
<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Patient Registration</h5>
        <button type="button" class="close" data-bs-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        
          <div class="form-group">
            <label for="fname">FIRST NAME</label>
            <input type="text" name="fname" class="form-control">
          </div>
          <div class="form-group">
            <label for="lname">LAST NAME</label>
            <input type="text" name="lname" class="form-control">
          </div>
          <div class="form-group">
            <label for="phone">PHONE</label>
            <input type="text" name="phone" class="form-control">
          </div>
          <div class="form-group">
            <label for="dob">DATE OF BIRTH</label>
            <input type="text" name="dob" class="form-control">
          </div>
          <div class="form-group">
            <label for="medical_h">MEDICAL HISTORY</label>
            <input type="text" name="medical_h" class="form-control">
          </div>
          <div class="form-group">
            <label for="medical_a">MEDICATION AND ALERGIES</label>
            <input type="text" name="medical_a" class="form-control">
          </div>
          <div class="form-group">
            <label for="current_i">CURRENT ISSUES</label>
            <input type="text" name="current_i" class="form-control">
          </div>
          <div class="form-group">
            <label for="clinical_d">CLINICAL DATA</label>
            <input type="text" name="clinical_d" class="form-control">
          </div>
        
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <input type="submit" class="btn btn-success" name="patient_registration" value="submit">
    </div>
  </div>
  </div>
</form>
<!-- Appointment Modal -->
<form action="book_appointment.php" method="POST">
<div class="modal fade" id="appointmentModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">Book Appointment</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        
    
              <input type="hidden" name="patient_id" value="<?= $patient_id ?>">

              <label>Doctor</label>
              <select name="doctor_id" required>
                  <?php
                  $doctors = mysqli_query($conn, "SELECT id, name FROM doctors");
                  while ($doc = mysqli_fetch_assoc($doctors)) {
                      echo "<option value='{$doc['id']}'>{$doc['name']}</option>";
                  }
                  ?>
              </select>

              <label>Date</label>
              <input type="date" name="appointment_date" required>

              <label>Time</label>
              <input type="time" name="appointment_time" required>

        <div class="mb-3">
          <label class="form-label">Appointment Time</label>
          <input type="time" name="appointment_time" class="form-control" required>
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" name="book_appointment" class="btn btn-success">
          Book Appointment
        </button>
      </div>

    </div>
  </div>
</div>
</form>


<?php include('footer.php')?>
