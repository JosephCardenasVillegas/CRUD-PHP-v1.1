<?php
include 'database.php';

$id = $_GET['id'];
$sql = "DELETE FROM productos WHERE id = $id";

if ($conn->query($sql)) {
    header("Location: index.php?success=3");
} 

else
     {
    echo "Error al eliminar: " . $conn->error;
}
?>