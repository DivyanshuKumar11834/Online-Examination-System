<?php
include("../config.php");

if(isset($_GET['id']))
{
    $id = $_GET['id'];

    $query = "DELETE FROM results WHERE id='$id'";
    
    if(mysqli_query($conn, $query))
    {
        echo "<script>
        alert('Result Deleted Successfully');
        window.location.href='admin_view_results.php';
        </script>";
    }
    else
    {
        echo "Error deleting result";
    }
}
?>
