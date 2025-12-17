<?php session_start();
require_once('conn.php');
require_once('function/function.php');

$sel = "SELECT * FROM lab_test";
$qry = mysqli_query($conn, $sel);
?>

<!doctype html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css" crossorigin="anonymous">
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
              <strong>Test Information</strong>
            </div>
            <div class="col-sm-3">
              <a href="form_page.php" class="amar_btn"> 
                <i class="fa fa-plus-square"></i> Add Test
              </a>
            </div>
            <div class="clearfix"></div>
          </div>
          <div class="panel-body">
            <!-- Back to Patient List Button -->
            <div class="text-right mb-3">
              <a href="patientlist.php" class="btn btn-success">
                <i class="fa fa-arrow-left"></i> Back to Patient List
              </a>
            </div>
            <table class="table table-striped table-responsive table-hover amar_table">
              <thead>
                <tr>
                  <th>Test ID</th>
                  <th>Test Name</th>
                  <th>Test Cost</th>
                </tr>
              </thead>
              <tbody>
                <?php while ($data = mysqli_fetch_array($qry)): ?>
                <tr>
                  <td><?= htmlspecialchars($data['lab_id']); ?></td>
                  <td><?= htmlspecialchars($data['test_name']); ?></td>
                  <td><?= htmlspecialchars($data['test_cost']); ?></td>
                </tr>
                <?php endwhile; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <script src="js/jquery-3.2.1.js"></script>
    <script src="js/bootstrap.min.js"></script>
  </body>
</html>

