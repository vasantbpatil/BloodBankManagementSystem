<?php

include 'db.php';

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM donors WHERE id=?");

    $stmt->bind_param("i", $id);

    if($stmt->execute()){

        header("Location: donors.php");

        exit();

    }else{

        echo "Error deleting donor.";

    }

}else{

    echo "Invalid request.";

}

?>