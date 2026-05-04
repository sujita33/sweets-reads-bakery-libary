<?php
// Start the session
session_start();

// Ensure the admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: websiteadminLogin.php");
    exit;
}

include('../db_connection.php');

// Update product status if a form is submitted for activation/deactivation
if (isset($_POST['update_status'])) {
    $productId = $_POST['product_id'];
    $status = $_POST['status'] === '1' ? 1 : 0;

    $update_sql = "UPDATE Products SET Active = ? WHERE ProductID = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param('ii', $status, $productId);
    $stmt->execute();
    $stmt->close();
}

// Edit product details if the form is submitted
if (isset($_POST['edit_product'])) {
    $productId = $_POST['product_id'];
    $name = $_POST['name'];
    $description = !empty($_POST['description']) ? $_POST['description'] : NULL;
    $pricePerUnit = $_POST['price_per_unit'];
    $pricePerDozen = !empty($_POST['price_per_dozen']) ? $_POST['price_per_dozen'] : NULL;
    $category = $_POST['category'];

    $update_sql = "UPDATE Products SET Name = ?, Description = ?, PricePerUnit = ?, PricePerDozen = ?, Category = ? WHERE ProductID = ?";
    $stmt = $conn->prepare($update_sql);
    $stmt->bind_param('ssddsi', $name, $description, $pricePerUnit, $pricePerDozen, $category, $productId);
    $stmt->execute();
    $stmt->close();
}

// Add a new product if the form is submitted
if (isset($_POST['add_product'])) {
    $name = $_POST['name'];
    $description = !empty($_POST['description']) ? $_POST['description'] : NULL;
    $pricePerUnit = $_POST['price_per_unit'];
    $pricePerDozen = !empty($_POST['price_per_dozen']) ? $_POST['price_per_dozen'] : NULL;
    $category = $_POST['category'];

    $add_sql = "INSERT INTO Products (Name, Description, PricePerUnit, PricePerDozen, Category, Active) 
                VALUES (?, ?, ?, ?, ?, 1)";
    $stmt = $conn->prepare($add_sql);
    $stmt->bind_param('ssdds', $name, $description, $pricePerUnit, $pricePerDozen, $category);
    $stmt->execute();
    $stmt->close();
}

// Fetch all products
$product_sql = "SELECT * FROM Products";
$result = $conn->query($product_sql);
$products = [];
while ($row = $result->fetch_assoc()) {
    $products[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Products</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
        }
        th {
            background-color: #f4f4f4;
        }
        button {
            padding: 5px 10px;
            margin: 5px;
        }
        form.add-product, form.edit-product {
            margin: 20px 0;
            padding: 10px;
            border: 1px solid #ddd;
            background-color: #f9f9f9;
        }
        form.add-product input, form.add-product select, form.add-product button,
        form.edit-product input, form.edit-product select, form.edit-product button {
            margin: 5px 0;
            padding: 8px;
            width: calc(100% - 20px);
        }
    </style>
</head>
<body>
<?php include '../admin_navbar.php'; ?>
    <h1>Manage Products</h1>

    <!-- Add New Product -->
    <h2>Add New Product</h2>
    <form method="POST" class="add-product">
        <label for="name">Product Name:</label>
        <input type="text" id="name" name="name" required>

        <label for="description">Description (optional):</label>
        <textarea id="description" name="description" rows="4"></textarea>

        <label for="price_per_unit">Price Per Unit (₹):</label>
        <input type="number" step="0.01" id="price_per_unit" name="price_per_unit" required>

        <label for="price_per_dozen">Price Per Dozen (optional):</label>
        <input type="number" step="0.01" id="price_per_dozen" name="price_per_dozen">

        <label for="category">Category:</label>
        <select id="category" name="category" required>
            <option value="Bakery">Bakery</option>
            <option value="Drink">Drink</option>
        </select>

        <button type="submit" name="add_product">Add Product</button>
    </form>

    <!-- Product List -->
    <h2>Existing Products</h2>
    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Description</th>
                <th>Category</th>
                <th>Price Per Unit</th>
                <th>Price Per Dozen</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $product['Name']; ?></td>
                    <td><?= $product['Description']; ?></td>
                    <td><?= $product['Category']; ?></td>
                    <td><?= number_format($product['PricePerUnit'], 2); ?></td>
                    <td><?= $product['PricePerDozen'] > 0 ? number_format($product['PricePerDozen'], 2) : 'N/A'; ?></td>
                    <td><?= $product['Active'] ? 'Active' : 'Inactive'; ?></td>
                    <td>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="product_id" value="<?= $product['ProductID']; ?>">
                            <input type="hidden" name="status" value="<?= $product['Active'] ? '0' : '1'; ?>">
                            <button type="submit" name="update_status"><?= $product['Active'] ? 'Deactivate' : 'Activate'; ?></button>
                        </form>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="product_id" value="<?= $product['ProductID']; ?>">
                            <button type="submit" name="edit_product_form">Edit</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <?php
    // Edit Product Form (This will only show if the edit button was clicked)
    if (isset($_POST['edit_product_form'])) {
        $productId = $_POST['product_id'];
        $get_product_sql = "SELECT * FROM Products WHERE ProductID = ?";
        $stmt = $conn->prepare($get_product_sql);
        $stmt->bind_param('i', $productId);
        $stmt->execute();
        $result = $stmt->get_result();
        $product = $result->fetch_assoc();
        ?>
        <h2>Edit Product</h2>
        <form method="POST" class="edit-product">
            <input type="hidden" name="product_id" value="<?= $product['ProductID']; ?>">
            <label for="name">Product Name:</label>
            <input type="text" id="name" name="name" value="<?= $product['Name']; ?>" required>

            <label for="description">Description (optional):</label>
            <textarea id="description" name="description" rows="4"><?= $product['Description']; ?></textarea>

            <label for="price_per_unit">Price Per Unit (₹):</label>
            <input type="number" step="0.01" id="price_per_unit" name="price_per_unit" value="<?= $product['PricePerUnit']; ?>" required>

            <label for="price_per_dozen">Price Per Dozen (optional):</label>
            <input type="number" step="0.01" id="price_per_dozen" name="price_per_dozen" value="<?= $product['PricePerDozen']; ?>">

            <label for="category">Category:</label>
            <select id="category" name="category" required>
                <option value="Bakery" <?= $product['Category'] == 'Bakery' ? 'selected' : ''; ?>>Bakery</option>
                <option value="Drink" <?= $product['Category'] == 'Drink' ? 'selected' : ''; ?>>Drink</option>
            </select>

            <button type="submit" name="edit_product">Update Product</button>
        </form>
        <?php
    }
    ?>
</body>
</html>
