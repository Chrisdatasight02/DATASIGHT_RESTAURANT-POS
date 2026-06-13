<?php
session_start();
include("../db_conn/db.php");

if (isset($_POST['importCSV'])) {

    if ($_FILES['csv_file']['name']) {

        $filename = $_FILES['csv_file']['tmp_name'];

        $file = fopen($filename, "r");

        // Skip header row
        fgetcsv($file);

        while (($row = fgetcsv($file, 10000, ",")) !== FALSE) {

            $product_name = mysqli_real_escape_string($conn, $row[0]);
            $description  = mysqli_real_escape_string($conn, $row[1]);
            $price_retail = mysqli_real_escape_string($conn, $row[2]);
            $price_cost   = mysqli_real_escape_string($conn, $row[3]);
            $quantity     = mysqli_real_escape_string($conn, $row[4]);
            $category     = mysqli_real_escape_string($conn, $row[5]);
            $supplier     = mysqli_real_escape_string($conn, $row[6]);
            $last_price   = mysqli_real_escape_string($conn, $row[7]);
            $barcode      = mysqli_real_escape_string($conn, $row[8]);

            // Prevent duplicate products
            $check = mysqli_query($conn,
                "SELECT * FROM product WHERE product_name='$product_name'"
            );

            if (mysqli_num_rows($check) == 0) {

                mysqli_query($conn, "
                    INSERT INTO product
                    (
                        product_name,
                        description,
                        price_retail,
                        price_cost,
                        quantity,
                        category,
                        supplier,
                        last_price,
                        bar_code
                    )
                    VALUES
                    (
                        '$product_name',
                        '$description',
                        '$price_retail',
                        '$price_cost',
                        '$quantity',
                        '$category',
                        '$supplier',
                        '$last_price',
                        '$barcode'
                    )
                ");
            }
        }

        fclose($file);

        echo "
        <script>
            alert('Products Imported Successfully');
            window.location='../product.php';
        </script>";
    }
}
?>