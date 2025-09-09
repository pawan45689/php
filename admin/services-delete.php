<?php 
require('../config/function.php'); 

if(isset($_GET['id'])){
    $id = (int)$_GET['id'];

    $result = mysqli_query($con, "SELECT image FROM services WHERE id=$id");
    $service = mysqli_fetch_assoc($result);

    if($service){
        $imagePath = "../assets/uploads/services/" . $service['image'];

        $query = "DELETE FROM services WHERE id=$id";
        if(mysqli_query($con, $query)){
        
            if(file_exists($imagePath) && is_file($imagePath)){
                unlink($imagePath);
            }

            echo "<script>
                alert('Service & Image deleted successfully!');
                window.location.href='services.php';
            </script>";
            exit;
        } else {
            echo "<script>
                alert('Error deleting service: " . mysqli_error($con) . "');
                window.location.href='services.php';
            </script>";
        }
    } else {
        echo "<script>
            alert('Service not found!');
            window.location.href='services.php';
        </script>";
    }
}
?>
