<?php
include 'db.php';

$id = $_POST["product_id"];
$amount = $_POST["total_order"];
$total = $_POST["total_price"];

$cName = $_POST["c-name"];
$cContact = $_POST["c-num"];
$cAddress = $_POST["c-address"];

$sql = "SELECT * FROM product_info WHERE product_id = $id";
$result = $conn->query($sql);

$row = $result->fetch_assoc();

if ($amount == 1){
    $total = $row['price'];
}

$orderId = 1;
$res = $conn->query("SELECT MAX(order_id) AS order_id FROM purchaser_info");
if ($res && $ids = $res->fetch_assoc()){
    $orderId = $ids['order_id'] + 1;

    $sql_insert = "INSERT INTO `purchaser_info`(`order_id`, `product_id`, `product_name`, `amount`, `total_price`, `customer_name`, `customer_number`, `customer_address`)
    VALUES ('$orderId','$row[product_id]','$row[product_name]','$amount','$total','$cName','$cContact','$cAddress')";

    if($conn->query($sql_insert) === TRUE) {
        $newStock = $row[''] - $amount;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $product_id = $_POST['product_id'];
    $quantity = $_POST['total_order'];

    $sql = "SELECT * FROM product_info WHERE product_id = '$product_id'";
    $result = $conn->query($sql);

    $row = $result->fetch_assoc();

    if ($quantity > $row['stocks']) {
        echo "<script>
                alert('Order exceeds available stocks! Only {$row['stocks']} left.');
                window.location.href='carouselz.php';
              </script>";
    } else {
        $stockremain = $row['stocks'] - $quantity;

        $sql_update = "UPDATE product_info SET stocks='$stockremain' WHERE product_id='$product_id'";

        $result2 = $conn->query($sql_update);

        echo "<script>
                alert('Order placed successfully!');
                window.location.href='carouselz.php';
              </script>";
        exit();
    }
}
?>
