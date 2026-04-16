<?php
// Simple PHP handler: validates and shows a message. In production, sanitize and store securely.
$message=''; $error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $first = trim($_POST['first_name'] ?? '');
  $last = trim($_POST['last_name'] ?? '');
  if($first===''|| $last===''){
    $error = 'First and Last name are required.';
  } else {
    // simulate successful registration
    $message = 'Registration successful. Thank you, '.htmlspecialchars($first).' '.htmlspecialchars($last).'!';
    // here you could save to DB
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Registration Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="card">
    <h1>Registration Form</h1>
    <?php if($message): ?>
      <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>
    <?php if($error): ?>
      <div class="message error"><?php echo $error; ?></div>
    <?php endif; ?>

    <form id="regForm" method="post" action="register.php">
      <div class="form-grid">
        <div class="col-1">
          <label>First Name</label>
          <input type="text" name="first_name" value="<?php echo htmlspecialchars($_POST['first_name'] ?? ''); ?>">
        </div>
        <div class="col-2">
          <label>Last Name</label>
          <input type="text" name="last_name" value="<?php echo htmlspecialchars($_POST['last_name'] ?? ''); ?>">
        </div>
        <div class="col-3">
          <label>Department</label>
          <select name="department">
            <option>Computer Science</option>
            <option>Mathematics</option>
            <option>Physics</option>
          </select>
        </div>
      </div>

      <div class="row-spaced">
        <div class="col-1">
          <label>Gender</label>
          <div class="radio-group">
            <label><input type="radio" name="gender" value="Male"> Male</label><br>
            <label><input type="radio" name="gender" value="Female"> Female</label><br>
            <label><input type="radio" name="gender" value="Other"> Other</label>
          </div>
        </div>

        <div class="col-2">
          <label>Hobbies</label>
          <div class="checkbox-group">
            <label><input type="checkbox" name="hobby[]" value="Reading"> Reading</label><br>
            <label><input type="checkbox" name="hobby[]" value="Sports"> Sports</label><br>
            <label><input type="checkbox" name="hobby[]" value="Music"> Music</label><br>
            <label><input type="checkbox" name="hobby[]" value="Travel"> Travel</label>
          </div>
        </div>

        <div class="col-3">
          <label>Others</label>
          <textarea name="others"><?php echo htmlspecialchars($_POST['others'] ?? ''); ?></textarea>
        </div>
      </div>

      <div class="buttons">
        <button type="submit" class="btn primary">Register</button>
        <button type="button" class="btn danger" data-clear>Clear</button>
      </div>

    </form>
  </div>

  <script src="script.js"></script>
</body>
</html>
