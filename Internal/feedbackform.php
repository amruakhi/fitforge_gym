<?php
include_once('../db_connect.php');


?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Feedback Form</title>
  <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
  <h2>Submit Feedback</h2>
  <form action="feedbacksubmit.php" method="post">
    <div class="form-group">
      <label for="name">Your Name</label>
      <input type="text" class="form-control" value="<?php echo $_SESSION['name']; ?>" name="name" readonly>
    </div>
    <div class="form-group">
      <label for="email">Your Email</label>
      <input type="email" class="form-control" value="<?php echo $_SESSION['username']; ?>" name="email" readonly>
    </div>
    <div class="form-group">
      <label for="feedback">Feedback</label>
      <textarea class="form-control" id="feedback" name="feedback" rows="5"></textarea>
    </div>
    <button type="submit" class="btn btn-primary">Submit</button>
  </form>
</div>

</body>
</html>
