<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

if(!isset($_GET['id'])){
    die("Invalid inventory ID");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("SELECT * FROM inventory WHERE id=?");
$stmt->bind_param("i",$id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 0){
    die("Inventory record not found");
}

$inventory = $result->fetch_assoc();

$message = "";

if(isset($_POST['update'])){

    $blood_group = trim($_POST['blood_group']);
    $units = intval($_POST['units']);

    if($units < 0){
        $message = "Units cannot be negative";
    }
    else{

        $update = $conn->prepare(
            "UPDATE inventory
             SET blood_group=?, units=?
             WHERE id=?"
        );

        $update->bind_param(
            "sii",
            $blood_group,
            $units,
            $id
        );

        if($update->execute()){

            header("Location: inventory.php");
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

<title>Edit Inventory</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

<div class="card shadow">

<div class="card-body">

<h2 class="text-success mb-4">
Edit Inventory
</h2>

<?php if($message!=""){ ?>

<div class="alert alert-danger">
<?php echo $message; ?>
</div>

<?php } ?>

<form method="post">

<div class="mb-3">

<label>Blood Group</label>

<select name="blood_group" class="form-control">

<option <?php if($inventory['blood_group']=="A+") echo "selected"; ?>>A+</option>
<option <?php if($inventory['blood_group']=="A-") echo "selected"; ?>>A-</option>
<option <?php if($inventory['blood_group']=="B+") echo "selected"; ?>>B+</option>
<option <?php if($inventory['blood_group']=="B-") echo "selected"; ?>>B-</option>
<option <?php if($inventory['blood_group']=="AB+") echo "selected"; ?>>AB+</option>
<option <?php if($inventory['blood_group']=="AB-") echo "selected"; ?>>AB-</option>
<option <?php if($inventory['blood_group']=="O+") echo "selected"; ?>>O+</option>
<option <?php if($inventory['blood_group']=="O-") echo "selected"; ?>>O-</option>

</select>

</div>

<div class="mb-3">

<label>Units</label>

<input
type="number"
name="units"
class="form-control"
min="0"
value="<?php echo htmlspecialchars($inventory['units']); ?>"
required>

</div>

<button
type="submit"
name="update"
class="btn btn-success">

Update Inventory

</button>

<a
href="inventory.php"
class="btn btn-secondary">

Cancel

</a>

</form>

</div>

</div>

</div>

</body>
</html>