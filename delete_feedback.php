<?php
include 'db_connection.php';

if(isset($_POST['id'])){
    $id = intval($_POST['id']);
    $sql = "DELETE FROM general_feedback WHERE id = $id";
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Feedback deleted successfully'); window.location='view_general_feedback.php';</script>";
    } else {
        echo "Error: ".mysqli_error($conn);
    }
} else {
    header("Location: view_general_feedback.php");
}
?>
