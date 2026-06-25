<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$message = "";
$messageType = "";

if(isset($_POST['add'])){

    $recipient_name = trim($_POST['recipient_name']);
    $blood_group = trim($_POST['blood_group']);
    $units_required = intval($_POST['units_required']);

    if(!preg_match("/^[A-Za-z ]{3,50}$/", $recipient_name)){

        $message = "Recipient name should contain only letters and spaces.";
        $messageType = "danger";

    }
    elseif($units_required <= 0){

        $message = "Units must be greater than zero.";
        $messageType = "danger";

    }
    else{

        $stmt = $conn->prepare("INSERT INTO requests(recipient_name,blood_group,units_required) VALUES (?,?,?)");
        $stmt->bind_param("ssi",$recipient_name,$blood_group,$units_required);

        if($stmt->execute()){

            $message = "Blood request added successfully!";
            $messageType = "success";

        }else{

            $message = "Error adding request.";
            $messageType = "danger";

        }
    }
}

$r = $conn->query("SELECT * FROM requests ORDER BY id DESC");

?>

<!DOCTYPE html>

<html>
<head>

<title>Blood Requests</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

body{
    background:#f4f6f9;
}

.page-title{
    color:#fd7e14;
    font-weight:700;
}

.card{
    border:none;
    border-radius:18px;
}

.table{
    margin-bottom:0;
}

</style>

</head>

<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

```
<div class="card shadow mb-4">
    <div class="card-body">

        <h2 class="page-title">
            📋 Blood Request Management
        </h2>

        <p class="text-muted mb-0">
            Manage recipient requests and blood requirements.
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

        <h4 class="mb-3">Add New Request</h4>

        <form method="post">

            <div class="mb-3">

                <input
                    type="text"
                    name="recipient_name"
                    class="form-control"
                    placeholder="Recipient Name"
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
                    type="number"
                    name="units_required"
                    class="form-control"
                    placeholder="Units Required"
                    min="1"
                    required>

            </div>

            <button type="submit" name="add" class="btn btn-warning">
                Add Request
            </button>

        </form>

    </div>
</div>

<div class="card shadow">
    <div class="card-body">

        <h4 class="mb-3">Request List</h4>

        <table class="table table-bordered table-striped">

            <thead>

            <tr>

                <th>ID</th>
                <th>Recipient Name</th>
                <th>Blood Group</th>
                <th>Units Required</th>
                <th>Action</th>

            </tr>

            </thead>

            <tbody>

            <?php while($row = $r->fetch_assoc()){ ?>

            <tr>

                <td><?php echo $row['id']; ?></td>

                <td><?php echo htmlspecialchars($row['recipient_name']); ?></td>

                <td><?php echo htmlspecialchars($row['blood_group']); ?></td>

                <td><?php echo htmlspecialchars($row['units_required']); ?></td>

                <td>

                    <a
    href="edit_request.php?id=<?php echo $row['id']; ?>"
    class="btn btn-warning btn-sm">

    Edit

</a>

<a
    href="delete_request.php?id=<?php echo $row['id']; ?>"
    class="btn btn-danger btn-sm"
    onclick="return confirm('Are you sure you want to delete this request?');">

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

</body>
</html>
