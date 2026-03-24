<?php  
include('db.php');
$sql = "SELECT * FROM product_info";
$result = $conn->query($sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Carousel </title>
    <link rel="stylesheet" href="assets/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="carousel/carousel.css">
    <script src="assets/js/color-modes.js"></script>
    <script src="assets/dist/js/bootstrap.bundle.min.js"></script>
</head>
<style>
    * {
      margin: 0px;
      padding: 0px;
      font-family:'Lucida Sans', 'Lucida Sans Regular', 'Lucida Grande', 'Lucida Sans Unicode', Geneva, Verdana, sans-serif;
    }

    html, body {
      margin: 0px;
      padding: 0px;
      background-color: #3F5465;
      height: 100%;
      display: flex;
      flex-direction: column;
    }

    .container p {
      color: #fff3f3ff;

    }
    
    /* products */ 
    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 4fr));
      gap: 20px;
      width: 90%;
      margin: auto;
      padding: 20px;
      
    }

    .product-card {
      height: 100%;
      max-width: 320px;
      width: 100%;
      display: flex;
      flex-direction: column;
      object-fit: fill;
      box-sizing:border-box;
      margin: auto;
      padding: 20px;
      background: #77A29F;
      border-radius: 12px;
      box-shadow: 0 0 10px rgba(0,0,0,0.1);
      font-style: Arial, sans-serif;
    }

   .product-img-holder {
      width: 250px;
      height: 250px;    
      display: flex;
      justify-content: center;
      align-items: center;
      background: #fff;
      border-radius: 12px;
      padding: 10px;   
      border: solid black;
      border-width: 2px;          
    }

   @media (max-width: 500px) {
  .product-img-holder {
      width: 150px;
      height: 150px;
    }
  }

   .product-img-holder img {
      width: 100%;
      height: 100%;
      object-fit: contain;       
    }

    .label-box {
      border: 0;
      margin: 2%;
      padding: 1%;
      border-radius: 10px;
      font-style: 14px;
	    color: black;
    }

    .product-name {
      height: 40px;
      overflow: hidden;
    }

    .btn-group {
      margin-top: auto;
      
      gap: 10px;
      width: 100%;
      justify-content: center;
    }

    button {
      background-color: #4E7A7F;
      color: black;
      border: solid;
      border-width: 2px;
      border-radius: 5px;
      padding: 3%;
      text-align: center;
    }
    
    button:hover {
      background-color:rgb(157, 208, 214);
    }

    .cancel {
      background-color: #4E7A7F;
      color: black;
      border: solid;
      border-width: 2px;
      border-radius: 5px;
      padding: 3%;
      text-align: center;
    }

    .cancel:hover {
      background-color:rgb(157, 208, 214);

    }

    .add-cart:hover{
      background-color:rgb(157, 208, 214);
    }
    
    .buy-now:hover{
      background-color:rgb(157, 208, 214);
    }

#modal {
  border: none;
  padding: 0;
  background: transparent;
}

#check-out {
  position: relative;
}

#modal[open] {
  position: fixed;
  inset: 0;
  margin: auto;
  display: flex;
  align-items: center;
  justify-content: center;
}

#modal::backdrop {
  background: rgba(63, 84, 101, 0.7);
}

#modal form {
  display: grid;
  grid-template-columns: 1fr 1.3fr;
  gap: 20px;
  padding: 20px;
  background: #77A29F;
  border-radius: 16px;
  border: 3px solid #4E7A7F;
  box-shadow: 0 15px 40px rgba(0,0,0,0.35);
  color: #000;
  box-sizing: border-box;
}

.img-modal {
  width: 250px;
      height: 250px;    
      display: flex;
      justify-content: center;
      align-items: center;
      background: #fff;
      border-radius: 12px;
      padding: 10px;   
      border: solid black;
      border-width: 2px;  
}

#img-modal {
  width: 250px;
  height: 250px;
  object-fit: contain;
}

#name-modal span {
  font-size: 20px;
  font-weight: bold;
}

#price-modal {
  font-size: 18px;
  margin: 8px 0;
}

.quantity-modal {
  display: flex;
  flex-direction: column;
  margin-bottom: 10px;
}

#modal input {
  background: #C1DDDE;
  color: #000;
  border: 2px solid #4E7A7F;
  border-radius: 5px;
  padding: 6px;
  
}

#modal input:focus {
  outline: none;
  border-color: #3F5465;
}

#check-out {
  width: 100%;
  background: #C1DDDE;
  color: #000;
  padding: 20px;
  border-radius: 14px;
  border: 3px solid #4E7A7F;
  box-sizing: border-box;

}

.product-btn {
  width: 100%;
  padding: 8px;
  border-radius: 6px;
  border: 2px solid #3F5465;
  background: #4E7A7F;
  color: #000;
  justify-content: center;
}

.product-btn:hover {
  background: rgb(157, 208, 214);
}

#check-out table {
  width: 100%;
  border-spacing: 10px;
}

#check-out td {
  padding: 6px;
}

.modal_buttons {
  grid-column: 1 / -1;
  display: flex;
  gap: 10px;
}

.modal_buttons .product-btn {
  flex: 1;
  padding: 12px;
  font-size: 16px;
}

/* .footer {
  grid-column: 1 / -1;
  text-align: center;
  padding: 15px;
  background: #77A29F;
  border-radius: 10px;
  color: black;
  margin-top: 20px;
}
*/

</style>
<body>
  <br>
  <br>
  <br>
<div class="product-grid">
    <?php
      if ($result->num_rows > 0) {
        while($product = $result->fetch_assoc()) {
?>

    <div class="product-card">
        <!-- Image Holder -->
         <div class="product-img-holder">
          <img src="showimage.php?id=<?php echo $product['product_id']; ?>" alt="Product Image">
         </div>

        <!-- Name Label -->
         <div class="label-box">
          <strong> Product Name: </strong> <?php echo $product['product_name']; ?>
         </div>

        <!-- Price Label -->
         <div class="label-box">
          <strong> Price: </strong>₱<?php echo number_format($product['price'], 2); ?>
         </div>
        <!-- Stock Label -->
         <div class="label-box">
          <strong> Stocks Available: </strong> <?php echo $product['stocks']; ?>
         </div>

        <!-- Buttons -->
         <div class="btn-group">  
          <button class="buy-now" onclick="buyNow(<?php echo $product['product_id']; ?>,
          '<?php echo addslashes($product['product_name']); ?>',
          <?php echo $product['price']; ?>,
          <?php echo $product['stocks']; ?>)"> Buy now </button> 
        </div>
      </div>

      
    <?php
        }
      }
      else {
        echo "<p> No Products available.</p>";
      }
      $conn->close();
?>

<div class="footer">
  <!-- <p>© # | All Rights Reserved</p> --> 
</div>

<dialog class="main-modal" id="modal" >
        <form method="post" action="product.php">
          <input type="hidden" id="hideStock">

        <div class="img-modal">
            <img src="" alt="Product Image" id="img-modal">
        </div>

        <input type="hidden" name="product_id" id="product_id">

        <!--Product Name-->
       <div>
            <div id="name-modal">
                <span id="name"></span><br>
            </div>

        <!--Product Label-->
        <div id="price-modal">
                <span>PHP </span><span id="price"></span><span id="price2">.00</span>
            </div>

        <!--Stock Label-->
        <div id="stock-modal">
                <strong><span id="stocks"></span></strong>
                <span> Stocks Available</span>
            </div>

        <!--Quantity-->
        <div class="quantity-modal">
                Quantity:
                <input type="number" name="total_order" id="total_order" oninput="calc()">
            </div>

        <div class="quantity-modal">
                Total Price:
                <input type="number" name="total_price" id="total_price" readonly>
            </div>
        <br>
        <!--Buttons-->
        <div class="modal_buttons">
          <button type="submit" class="product-btn" name="home">Place order</button>
          <button type="button" class="product-btn" onclick="checkCancel()">Cancel</button>
        </div>
       </div>
      </form>
      </dialog>
<script>

  function buyNow(id, name, price, stocks) {
    currentPrice = price;
    document.getElementById("modal").showModal();

    document.getElementById("product_id").value = id;
    document.getElementById("name").innerText = name;
    document.getElementById("price").innerText = price;
    document.getElementById("stocks").innerText = stocks;
    document.getElementById("hideStock").value = price;

    document.getElementById("img-modal").src = "showimage.php?id=" + id;

    document.getElementById("total_order").value = 1;
    document.getElementById("total_price").value = price;
    updateTotal();

   
}
  function calc(){
    const order = document.getElementById("total_order").value;
    const stock = document.getElementById("hideStock").value;

    var product = stock * order;

     document.getElementById("total_price").value = product;
}

  function checkCancel() {
    const modal = document.getElementById("modal");
    modal.close();         
    modal.returnValue = ""; 
}


</script>
</body>
</html>