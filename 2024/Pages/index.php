<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" integrity="sha512-ApSLB1Pd3/bZN8fWB/RG9YhN/7bd9Hkf3AGaE2mPfebjrxagjuBtx2GcgdqIlJkUzwylBo61r9Xa9NmgBI0swA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../CSS/Home.css">
    <link rel="stylesheet" href="../CSS/Header.css">
</head>
<body>
    <div class="container">

    <!--Header-->
        <div class="header">
            <?php include '../Include/Header.php'; ?>
        </div>

    <!--Content-->
        <div class="content"> 
            <?php
                require_once '../Backend/DB_Connection.php';

                $sql = "SELECT * FROM tblproduct";
                $result = $conn->query($sql);

                 while($row = $result->fetch_assoc()) {
            ?>

            <div class="card">
                <img src="data:image/jpeg;base64,<?php echo base64_encode($row['image']); ?>" alt="Product">
                <div class="details">
                    <p class="pname"><?php echo $row['productName']; ?></p>
                    <p class="pdesc">Color: <?php echo $row['color']; ?></p>
                    <p class="pdesc">RAM: <?php echo $row['ram']; ?>GB</p>
                    <p class="pdesc">Warrenty: <?php echo $row['warrenty']; ?></p>
                    <p class="pdesc">Price : Rs. <?php echo number_format($row['price'], 2); ?></p>
                    <br>
                    <button class="btn">Add to cart</button>
                </div>
            </div>

            <?php } ?>
        </div>

    </div>
</body>
</html>
