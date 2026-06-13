<?php
header('Content-Type: application/json');

// Database connection
$conn = new mysqli("localhost", "multidos_hotel_datasight", "U8Qpv7NuSqnVWZLbjMvu", "multidos_hotel_datasight");

// Check connection
if ($conn->connect_error) {
    echo json_encode(["status" => "error", "message" => "Database connection failed"]);
    exit;
}

// Search term from frontend
$term = isset($_GET['term']) ? $conn->real_escape_string($_GET['term']) : '';

// Fetch matching products from your 'product' table
$sql = "SELECT product_name, price_retail 
        FROM product 
        WHERE product_name LIKE '%$term%' 
        ORDER BY product_name ASC 
        LIMIT 10";

$result = $conn->query($sql);

$products = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = [
            "label" => $row['product_name'],
            "value" => $row['product_name'],
            "price" => $row['price_retail']
            
        ];
    }
}

echo json_encode($products);
$conn->close();
