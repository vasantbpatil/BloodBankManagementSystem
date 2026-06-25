<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'db.php';

$message = "";
$messageType = "";

if(isset($_POST['add'])){

    $blood_group = trim($_POST['blood_group']);
    $units = intval($_POST['units']);

    if($units < 0){
        $message = "Units cannot be negative.";
        $messageType = "danger";
    }
    else{

        $stmt = $conn->prepare("INSERT INTO inventory(blood_group, units) VALUES (?, ?)");
        $stmt->bind_param("si", $blood_group, $units);

        if($stmt->execute()){
            $message = "Inventory added successfully!";
            $messageType = "success";
        }else{
            $message = "Error adding inventory.";
            $messageType = "danger";
        }
    }
}

$r = $conn->query("SELECT * FROM inventory ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inventory Management</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        body{
            background:#f4f6f9;
        }

        .page-title{
            color:#198754;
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

    <div class="card shadow mb-4">
        <div class="card-body">

            <h2 class="page-title">
                🩸 Blood Inventory Management
            </h2>

            <p class="text-muted mb-0">
                Manage available blood stock and units.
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

            <h4 class="mb-3">Add Inventory</h4>

            <form method="post">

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
                        name="units"
                        min="0"
                        class="form-control"
                        placeholder="Enter Blood Units"
                        required>

                </div>

                <button type="submit" name="add" class="btn btn-success">
                    Add Inventory
                </button>

            </form>

        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <h4 class="mb-3">Inventory Records</h4>

            <table class="table table-bordered table-striped">

                <thead>

                    <tr>
                        <th>ID</th>
                        <th>Blood Group</th>
                        <th>Units</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                <?php while($row=$r->fetch_assoc()){ ?>

                    <tr>

                        <td><?php echo $row['id']; ?></td>

                        <td><?php echo htmlspecialchars($row['blood_group']); ?></td>

                        <td><?php echo htmlspecialchars($row['units']); ?></td>

                        <td>

                            <a
    href="edit_inventory.php?id=<?php echo $row['id']; ?>"
    class="btn btn-warning btn-sm">

    Edit

</a>

<a
    href="delete_inventory.php?id=<?php echo $row['id']; ?>"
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

</div>

</body>
</html>