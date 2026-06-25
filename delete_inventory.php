<?php

include 'db.php';

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM inventory WHERE id=?");

    $stmt->bind_param("i", $id);

    if($stmt->execute()){

        header("Location: inventory.php");

        exit();

    }else{

        echo "Error deleting inventory.";

    }

}else{

    echo "Invalid request.";

}

?>