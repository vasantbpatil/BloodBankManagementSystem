<?php

include 'db.php';

if(isset($_GET['id'])){

    $id = intval($_GET['id']);

    $stmt = $conn->prepare("DELETE FROM requests WHERE id=?");

    $stmt->bind_param("i",$id);

    if($stmt->execute()){

        header("Location: requests.php");
        exit();

    }else{

        echo "Error deleting request.";

    }

}else{

    echo "Invalid request.";

}

?>