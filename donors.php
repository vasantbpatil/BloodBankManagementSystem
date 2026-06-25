<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$message = "";
$messageType = "";

if(isset($_POST['add'])){

    $name = trim($_POST['name']);
    $blood_group = trim($_POST['blood_group']);
    $phone = trim($_POST['phone']);

    if(!preg_match("/^[A-Za-z ]{3,50}$/", $name)){
        $message = "Name should contain only letters and spaces (3-50 characters).";
        $messageType = "danger";
    }
    elseif(!preg_match("/^[0-9]{10}$/", $phone)){
        $message = "Phone number must contain exactly 10 digits.";
        $messageType = "danger";
    }
    else{

        $stmt = $conn->prepare("INSERT INTO donors(name,blood_group,phone) VALUES (?,?,?)");
        $stmt->bind_param("sss",$name,$blood_group,$phone);

        if($stmt->execute()){
            $message = "Donor added successfully!";
            $messageType = "success";
        }else{
            $message = "Error adding donor.";
            $messageType = "danger";
        }
    }
}

$r = $conn->query("SELECT * FROM donors ORDER BY id DESC");
?>

<!DOCTYPE html>

<html>
<head>
    <title>Donor Management</title>

```
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

    body{
        background:#f4f6f9;
    }

    .page-title{
        color:#dc3545;
        font-weight:700;
    }

    .card{
        border:none;
        border-radius:18px;
    }

    .table{
        margin-bottom:0;
    }

    .btn-danger{
        border-radius:10px;
    }

</style>
```

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

```
<div class="card shadow mb-4">
    <div class="card-body">

        <h2 class="page-title">
            🩸 Donor Management
        </h2>

        <p class="text-muted mb-0">
            Add and manage blood donors.
        </p>

    </div>
</div>

<?php if($message!=""){ ?>
    <div class="alert alert-<?php echo $messageType; ?>">
        <?php echo $message; ?>
    </div>
<?php } ?>

<div class="card shadow mb-4">
    <div class="card-body">

        <h4 class="mb-3">Add New Donor</h4>

        <form method="post" id="donorForm">

            <div class="mb-3">
                <input
                    type="text"
                    name="name"
                    class="form-control"
                    placeholder="Enter Donor Name"
                    required
                    pattern="[A-Za-z ]{3,50}">
            </div>

            <div class="mb-3">
                <select name="blood_group" class="form-control" required>

                    <option value="">Select Blood Group</option>
                    <option>A+</option>
                    <option>A-</option>
                    <option>B+</option>
                    <option>B-</option>
                    <option>AB+</option>
                    <option>AB-</option>
                    <option>O+</option>
                    <option>O-</option>

                </select>
            </div>

            <div class="mb-3">
                <input
                    type="tel"
                    name="phone"
                    class="form-control"
                    placeholder="Enter 10 Digit Phone Number"
                    required
                    maxlength="10"
                    pattern="[0-9]{10}">
            </div>

            <button type="submit" name="add" class="btn btn-danger">
                Add Donor
            </button>

        </form>

    </div>
</div>

<div class="card shadow">
    <div class="card-body">

        <h4 class="mb-3">Donor List</h4>

        <table class="table table-bordered table-striped">

            <thead>

            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Blood Group</th>
                <th>Phone</th>
                <th>Action</th>
            </tr>

            </thead>

            <tbody>

            <?php while($row = $r->fetch_assoc()){ ?>

                <tr>

                    <td><?php echo $row['id']; ?></td>

                    <td><?php echo htmlspecialchars($row['name']); ?></td>

                    <td><?php echo htmlspecialchars($row['blood_group']); ?></td>

                    <td><?php echo htmlspecialchars($row['phone']); ?></td>

                    <td>

                        <a
    href="edit_donor.php?id=<?php echo $row['id']; ?>"
    class="btn btn-warning btn-sm">

    Edit

</a>

<a
    href="delete_donor.php?id=<?php echo $row['id']; ?>"
    class="btn btn-danger btn-sm"
    onclick="return confirm('Are you sure you want to delete this donor?');">

    Delete

</a>

                    </td>

                </tr>

            <?php } ?>

            </tbody>

        </table>

    </div>
</div>
```

</div>

<script>

document.getElementById("donorForm").addEventListener("submit", function(e){

    let phone = document.querySelector('input[name="phone"]').value;

    if(!/^[0-9]{10}$/.test(phone)){

        alert("Phone number must contain exactly 10 digits.");

        e.preventDefault();

        return false;
    }

});

</script>

</body>
</html>
```
