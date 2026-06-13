<?php
include("../db_conn/db.php");

session_start();
if (!isset($_SESSION['userNameId'])) {
    header("Location: login/index.php");
    exit();
}

$Id = $_POST['Product_id'];
$Name = $_POST['productName'];
$Description = $_POST['productdescription'];
$Costprice = $_POST['costPrice'];
$Retailprice = $_POST['retailPrice'];
$Wholesaleprice = $_POST['wholesalePrice'];
$Quantity = $_POST['quantity'];
$Last_Price = $_POST['last_price'];
$barcode = $_POST['barcode'];
$supplier = $_POST['supplier'];

// ✅ Handle category selection

// Get old product first (move this ABOVE category logic)
$getOld = mysqli_query($conn, "SELECT * FROM product WHERE id = '$Id'");
$old = mysqli_fetch_assoc($getOld);

// Handle category
$category = $_POST['category'] ?? '';

// If adding new category
if ($category === '__add_new__' && !empty($_POST['new_category_name'])) {
    $category = mysqli_real_escape_string($conn, $_POST['new_category_name']);
}

// ✅ If category is empty, keep old one
if (empty($category)) {
    $category = $old['category'];
}

$getOld = mysqli_query($conn, "SELECT * FROM product WHERE id = '$Id'");
$old = mysqli_fetch_assoc($getOld);

$Wholesaleprice = ($_POST['wholesalePrice'] !== '') 
    ? $_POST['wholesalePrice'] 
    : $old['price_wholesale'];
$query = "UPDATE product 
          SET product_name = '$Name', 
              description = '$Description',
              price_retail = '$Retailprice',
              price_wholesale = '$Wholesaleprice',
              price_cost = '$Costprice',
              last_price = '$Last_Price',
              quantity = '$Quantity',
              bar_code = '$barcode',
              supplier = '$supplier',
              category = '$category' -- ✅ category included in update
          WHERE id = '$Id'";

if (mysqli_query($conn, $query)) {
    echo "1";
} else {
    echo "Error updating record: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
