<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if(!isset($_GET['id'])){
    die("Invalid donor ID");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM donors WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Donor not found");
}

$donor = $result->fetch_assoc();

$message = "";

if(isset($_POST['update'])){

    $name = trim($_POST['name']);
    $blood_group = trim($_POST['blood_group']);
    $phone = trim($_POST['phone']);

    if(!preg_match("/^[A-Za-z ]{3,50}$/",$name)){
        $message = "Invalid donor name";
    }
    elseif(!preg_match("/^[0-9]{10}$/",$phone)){
        $message = "Phone number must contain exactly 10 digits";
    }
    else{

        $update = $conn->prepare(
            "UPDATE donors
             SET name=?, blood_group=?, phone=?
             WHERE id=?"
        );

        $update->bind_param(
            "sssi",
            $name,
            $blood_group,
            $phone,
            $id
        );

        if($update->execute()){

            header("Location: donors.php");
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

<title>Edit Donor</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<div class="card shadow">

<div class="card-body">

<h2 class="text-primary mb-4">
Edit Donor
</h2>

<?php if($message!=""){ ?>

<div class="alert alert-danger">
<?php echo $message; ?>
</div>

<?php } ?>

<form method="post">

<div class="mb-3">

<label>Name</label>

<input
type="text"
name="name"
class="form-control"
value="<?php echo htmlspecialchars($donor['name']); ?>"
required>

</div>

<div class="mb-3">

<label>Blood Group</label>

<select name="blood_group" class="form-control">

<option <?php if($donor['blood_group']=="A+") echo "selected"; ?>>A+</option>
<option <?php if($donor['blood_group']=="A-") echo "selected"; ?>>A-</option>
<option <?php if($donor['blood_group']=="B+") echo "selected"; ?>>B+</option>
<option <?php if($donor['blood_group']=="B-") echo "selected"; ?>>B-</option>
<option <?php if($donor['blood_group']=="AB+") echo "selected"; ?>>AB+</option>
<option <?php if($donor['blood_group']=="AB-") echo "selected"; ?>>AB-</option>
<option <?php if($donor['blood_group']=="O+") echo "selected"; ?>>O+</option>
<option <?php if($donor['blood_group']=="O-") echo "selected"; ?>>O-</option>

</select>

</div>

<div class="mb-3">

<label>Phone</label>

<input
type="text"
name="phone"
class="form-control"
value="<?php echo htmlspecialchars($donor['phone']); ?>"
required>

</div>

<button
type="submit"
name="update"
class="btn btn-success">

Update Donor

</button>

<a
href="donors.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>
</html>