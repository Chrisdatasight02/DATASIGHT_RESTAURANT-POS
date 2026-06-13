
<?php
// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $company_name = $_POST['company_name'] ?? '';
    $vat_number = $_POST['vat_number'] ?? '';
    $pin_number = $_POST['pin_number'] ?? '';

    // DB connection
    $conn = new mysqli("localhost", "your_username", "your_password", "your_database");

    // Check connection
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // Insert query
    $stmt = $conn->prepare("INSERT INTO clients (name, company_name, vat_number, pin_number) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $company_name, $vat_number, $pin_number);

    if ($stmt->execute()) {
        echo "<p>Client added successfully!</p>";
    } else {
        echo "<p>Error: " . $stmt->error . "</p>";
    }

    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Client</title>
</head>
<body>
    <h2>Add New Client</h2>
    <form method="POST" action="">
        <label>Name:</label><br>
        <input type="text" name="name" required><br><br>

        <label>Company Name:</label><br>
        <input type="text" name="company_name" required><br><br>

        <label>VAT Number:</label><br>
        <input type="text" name="vat_number"><br><br>

        <label>PIN Number:</label><br>
        <input type="text" name="pin_number"><br><br>

        <input type="submit" value="Add Client">
    </form>
</body>
</html>
