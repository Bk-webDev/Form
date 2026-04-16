<?php
session_start(); $msg=''; $err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $user = trim($_POST['username'] ?? '');
  $pass = trim($_POST['password'] ?? '');
  // Simple check: in real app validate against DB
  if($user==='' || $pass===''){
    $err = 'Enter username and password.';
  } else {
    // For demo accept any credentials
    $msg = 'Login successful. Welcome, '.htmlspecialchars($user).'!';
    // set session or redirect
  }
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Login Form</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="card small center-vertical">
    <h1>Login Form</h1>
    <?php if($msg): ?><div class="message"><?php echo $msg; ?></div><?php endif; ?>
    <?php if($err): ?><div class="message error"><?php echo $err; ?></div><?php endif; ?>

    <form method="post" action="login.php">
      <label>Username:</label>
      <input type="text" name="username" value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">

      <label style="margin-top:14px">Password:</label>
      <input type="password" name="password">

      <div class="buttons">
        <button type="submit" class="btn primary">Login</button>
        <button type="button" class="btn danger" data-clear>Clear</button>
      </div>
    </form>

    <a class="link" href="register.php">Create New Account</a>
  </div>

  <script src="script.js"></script>
</body>
</html>
