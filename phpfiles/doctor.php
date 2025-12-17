<?php 
require_once('conn.php');

// Fetch all booked tests
$sel = "SELECT * FROM booked_test";
$qry = mysqli_query($conn, $sel);

if (!$qry) {
    die("Query failed: " . mysqli_error($conn));
}
?>
<!Doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/css/bootstrap.min.css">
    <link type="text/css" rel="stylesheet" href="css/font-awesome.min.css"/>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <title>Report</title>
  </head>
  <body>
    <div class="row">
      <div class="col-md-12">
        <div class="panel panel-primary">
          <div class="panel-heading">
            <div class="col-sm-9">
              <strong>Test Details</strong>
            </div>
            <div class="col-sm-3">
              <a href="doctorlist.php" class="amar_btn"> 
                <i class="fa fa-plus-square"></i> All Doctors
              </a>
            </div>
            <div class="clearfix"></div>
          </div>
          <div class="panel-body">
            <table id="myTable" class="table table-striped table-responsive table-hover amar_table">
              <thead>
                <tr>
                  <th>Patient Name</th>
                  <th>Patient Email</th>
                  <th>Appointment Date</th>
                  <th>Time Slot</th>
                  <th>Gender</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($data = mysqli_fetch_assoc($qry)): ?>
                <tr>
                  <td><?= htmlspecialchars($data['name']); ?></td>
                  <td><?= htmlspecialchars($data['email']); ?></td>
                  <td><?= htmlspecialchars($data['b_date']); ?></td>
                  <td><?= htmlspecialchars($data['slot']); ?></td>
                  <td><?= htmlspecialchars($data['gender']); ?></td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
          <div class="panel-footer">
            <button id="pdf" type="button" class="btn btn-primary">Export as PDF</button>
            <button id="png" type="button" class="btn btn-success">Export as PNG</button>
          </div>
        </div>
      </div>
    </div>
  </body>
</html>

