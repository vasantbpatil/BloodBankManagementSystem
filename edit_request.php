<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if(!isset($_GET['id'])){
    die("Invalid request ID");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM requests WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Request not found");
}

$request = $result->fetch_assoc();

$message = "";

if(isset($_POST['update'])){

    $recipient_name = trim($_POST['recipient_name']);
    $blood_group = trim($_POST['blood_group']);
    $units_required = intval($_POST['units_required']);

    if(!preg_match("/^[A-Za-z ]{3,50}$/",$recipient_name)){
        $message = "Recipient name should contain only letters and spaces.";
    }
    elseif($units_required <= 0){
        $message = "Units must be greater than zero.";
    }
    else{

        $update = $conn->prepare(
            "UPDATE requests
             SET recipient_name=?, blood_group=?, units_required=?
             WHERE id=?"
        );

        $update->bind_param(
            "ssii",
            $recipient_name,
            $blood_group,
            $units_required,
            $id
        );

        if($update->execute()){

            header("Location: requests.php");
            exit();

        }else{

            $message = "Update failed";

        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Edit Request</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<div class="card shadow">

<div class="card-body">

<h2 class="text-warning mb-4">
Edit Blood Request
</h2>

<?php if($message!=""){ ?>

<div class="alert alert-danger">
    <?php echo $message; ?>
</div>

<?php } ?>

<form method="post">

<div class="mb-3">

<label>Recipient Name</label>

<input
type="text"
name="recipient_name"
class="form-control"
value="<?php echo htmlspecialchars($request['recipient_name']); ?>"
required>

</div>

<div class="mb-3">

<label>Blood Group</label>

<select name="blood_group" class="form-control">

<option <?php if($request['blood_group']=="A+") echo "selected"; ?>>A+</option>
<option <?php if($request['blood_group']=="A-") echo "selected"; ?>>A-</option>
<option <?php if($request['blood_group']=="B+") echo "selected"; ?>>B+</option>
<option <?php if($request['blood_group']=="B-") echo "selected"; ?>>B-</option>
<option <?php if($request['blood_group']=="AB+") echo "selected"; ?>>AB+</option>
<option <?php if($request['blood_group']=="AB-") echo "selected"; ?>>AB-</option>
<option <?php if($request['blood_group']=="O+") echo "selected"; ?>>O+</option>
<option <?php if($request['blood_group']=="O-") echo "selected"; ?>>O-</option>

</select>

</div>

<div class="mb-3">

<label>Units Required</label>

<input
type="number"
name="units_required"
class="form-control"
min="1"
value="<?php echo htmlspecialchars($request['units_required']); ?>"
required>

</div>

<button
type="submit"
name="update"
class="btn btn-warning">

Update Request

</button>

<a
href="requests.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>
</html>