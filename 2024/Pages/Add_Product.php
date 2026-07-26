<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.0/css/all.min.css" integrity="sha512-ApSLB1Pd3/bZN8fWB/RG9YhN/7bd9Hkf3AGaE2mPfebjrxagjuBtx2GcgdqIlJkUzwylBo61r9Xa9NmgBI0swA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="../CSS/Add_Product.css">
    <link rel="stylesheet" href="../CSS/Header.css">
</head>
<body>
    <div class="container">
        <!--Header-->
        <div class="header">
            <?php include '../Include/Header.php'; ?>
        </div>
        
        <div class="content">
            <form action="../Backend/Product.php" method="post" enctype="multipart/form-data">

                <br>
                <input type="number" name="p_id" class="input_box">
                <label for="p_id" class="label">Product Id</label>
                <br><br>
                
                <input type="text" name="p_name" class="input_box">
                <label for="p_name" class="label">Product Name</label>
                <br><br>

                <input type="text" name="color" class="input_box">
                <label for="color" class="label">Color</label>
                <br><br>

                <p>GB</p>
                <input type="text" name="ram" class="input_box">
                <Label for="ram" class="label">RAM</Label>
                <br><br>

                <label for="warrenty">Warrenty</label><br>
                <div class="radio">
                    <input type="radio" name="warrenty"  value="6 Month">6 Month<br>
                    <input type="radio" name="warrenty"  value="1 Year">1 Year
                </div>
                <br><br>

                <input type="number" name="price" step="0.01" class="input_box">
                <label for="price" class="label">Price</label>
                <br><br>

                <label for="image">Image</label><br>
                <input type="file" name="image" class="img" accept="image/*">
                <br><br>

                <input type="submit" value="submit" class="sbutton">
                <input type="reset" value="reset" class="rbutton">
            </form>
        </div>
    </div>

</body>
</html>

css file 

