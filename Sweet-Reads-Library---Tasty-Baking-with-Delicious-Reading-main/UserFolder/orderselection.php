<?php
// Start the session
session_start();

// Disable warnings
error_reporting(E_ALL & ~E_NOTICE & ~E_WARNING);

// Ensure the user is logged in
if (!isset($_SESSION['customer_logged_in']) || !isset($_SESSION['customer_id'])) {
    header("Location: order.php"); // Redirect to login/order page
    exit;
}

// Include the database connection
include('../db_connection.php');

// Fetch only active products
$product_sql = "SELECT * FROM Products WHERE Active = 1";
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
    <title>Sweet Reads Library - Order Selection</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .total {
            text-align: right;
            font-weight: bold;
        }
    </style>
    <script>
        function updateTotal() {
            let total = 0;
            const rows = document.querySelectorAll('.product-row');
            rows.forEach(row => {
                const unitPrice = parseFloat(row.dataset.unitPrice);
                const dozenPrice = parseFloat(row.dataset.dozenPrice) || 0;
                const unitQty = parseInt(row.querySelector('.unit-qty').value) || 0;
                const dozenQty = parseInt(row.querySelector('.dozen-qty').value) || 0;

                let rowTotal = unitQty * unitPrice;

                if (dozenPrice > 0) {
                    rowTotal += dozenQty * dozenPrice;
                }

                total += rowTotal;
            });

            document.getElementById('totalPrice').textContent = total.toFixed(2);
        }
    </script>
</head>
<body>
<?php include('../customeraccount_navbar.php'); ?>
    <h1>Order Selection</h1>
    <form action="orderprocess.php" method="POST">
        <table>
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Description</th>
                    <th>Unit Price</th>
                    <th>Dozen Price</th>
                    <th>Units</th>
                    <th>Dozens</th>
                </tr>
            </thead>
            <tbody>
    <?php foreach ($products as $product): ?>
        <tr class="product-row" 
            data-unit-price="<?= $product['PricePerUnit']; ?>" 
            data-dozen-price="<?= $product['PricePerDozen']; ?>">
            <td><?= $product['Name']; ?></td>
            <td><?= $product['Description']; ?></td>
            <td>
                <?= number_format($product['PricePerUnit'], 2); ?>
                <input type="hidden" name="unit_prices[<?= $product['ProductID']; ?>]" value="<?= $product['PricePerUnit']; ?>">
            </td>
            <td>
                <?= $product['PricePerDozen'] > 0 ? number_format($product['PricePerDozen'], 2) : 'N/A'; ?>
                <input type="hidden" name="dozen_prices[<?= $product['ProductID']; ?>]" value="<?= $product['PricePerDozen']; ?>">
            </td>
            <td>
                <input type="number" class="unit-qty" name="units[<?= $product['ProductID']; ?>]" min="0" value="0" onchange="updateTotal()">
            </td>
            <td>
                <input type="number" class="dozen-qty" name="dozens[<?= $product['ProductID']; ?>]" min="0" value="0" onchange="updateTotal()" 
                <?= $product['PricePerDozen'] <= 0 ? 'disabled' : ''; ?>>
            </td>
        </tr>
    <?php endforeach; ?>
</tbody>

        </table>
        <p class="total">Total Price: ₹<span id="totalPrice">0.00</span></p>
        <button type="submit">Place Order</button>
    </form>
</body>
</html>
































