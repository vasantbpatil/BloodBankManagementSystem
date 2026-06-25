<?php
session_start();
if(isset($_POST['login'])){
 if($_POST['username']=="admin" && $_POST['password']=="admin123"){
   $_SESSION['admin']=true; header("Location: dashboard.php"); exit;
 } $err="Invalid credentials";
}
?>
<!doctype html><html><head>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="container mt-5">
<h2>Blood Bank Login</h2>
<?php if(isset($err)) echo "<div class='alert alert-danger'>$err</div>"; ?>
<form method="post">
<input class="form-control mb-2" name="username" placeholder="Username">
<input class="form-control mb-2" type="password" name="password" placeholder="Password">
<button class="btn btn-danger" name="login">Login</button>
</form></body></html>