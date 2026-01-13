<?php include_once('../db_connect.php'); ?>
 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bug Report Form</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <h2>Submit Bug Report</h2>
  <form action="bug_submit.php" method="post">
    <div class="form-group">
      <label for="reporter_name">Reporter Name</label>
      <input type="text" class="form-control" value="<?php echo $_SESSION['name']; ?>" name="reporter_name" readonly>
    </div>
    <div class="form-group">
      <label for="reporter_email">Reporter Email</label>
      <input type="email" class="form-control" value="<?php echo $_SESSION['username']; ?>" name="reporter_email" readonly>
    </div>
    <div class="form-group">
      <label for="description">Description</label>
      <textarea class="form-control" id="description" name="description" rows="3"></textarea>
    </div>
    <div class="form-group">
      <label for="steps_to_reproduce">Steps to Reproduce</label>
      <textarea class="form-control" id="steps_to_reproduce" name="steps_to_reproduce" rows="3"></textarea>
    </div>
    <div class="form-group">
      <label for="expected_behavior">Expected Behavior</label>
      <textarea class="form-control" id="expected_behavior" name="expected_behavior" rows="3"></textarea>
    </div>
    <div class="form-group">
      <label for="actual_behavior">Actual Behavior</label>
      <textarea class="form-control" id="actual_behavior" name="actual_behavior" rows="3"></textarea>
    </div>
    
    <div class="form-group">
      <label for="browser">Browser</label>
      <input type="text" class="form-control" id="browser" name="browser">
    </div>
    <div class="form-group">
      <label for="device">Device</label>
      <input type="text" class="form-control" id="device" name="device">
    </div>
    <div class="form-group">
      <label for="operating_system">Operating System</label>
      <input type="text" class="form-control" id="operating_system" name="operating_system">
    </div>
    <div class="form-group">
      <label for="severity">Severity</label>
      <select class="form-control" id="severity" name="severity">
        <option value="Critical">Critical</option>
        <option value="Major">Major</option>
        <option value="Minor">Minor</option>
      </select>
    </div>
    <button type="submit" class="btn btn-primary" name="reportbug">Submit</button>
  </form>
</div>

</body>
</html>
