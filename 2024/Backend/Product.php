<?php

require_once 'DB_Connection.php';

$p_id = $_POST['p_id'];
$p_name = $_POST['p_name'];
$color = $_POST['color'];
$ram = $_POST['ram'];
$warrenty = $_POST['warrenty'];
$price = $_POST['price'];
$image = addslashes(file_get_contents($_FILES['image']['tmp_name']));

$sql = "INSERT INTO tblproduct (productId, productName, color, ram, warrenty, price, image)
        VALUES ($p_id, '$p_name', '$color', '$ram', '$warrenty', '$price', '$image')";

if ($conn->query($sql) === TRUE){
     echo "<script>
                alert('Product Added Successfully');
                window.location='../Pages/Add_Product.php ';
              </script>";

}else{
    echo "Error : " . $conn->error;
}

$conn->close();

?>


