<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Place Order - Siri Men's Tailor</title>

<link rel="stylesheet" type="text/css" href="css/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f2f2f2;
}

form {
    max-width: 500px;
    margin: 60px auto;
    padding: 25px;
    border: 1px solid #ccc;
    border-radius: 8px;
    background-color: #ffffff;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

label {
    font-weight: 600;
    margin-top: 10px;
}

select,
textarea,
input[type="number"] {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    margin-bottom: 15px;
    box-sizing: border-box;
    border-radius: 4px;
    border: 1px solid #ccc;
}

input[type="submit"] {
    width: 100%;
    background-color: #4caf50;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
}

input[type="submit"]:hover {
    background-color: #45a049;
}
</style>
</head>

<body>

<?php include 'menu.php'; ?>

<form action="payment.php" method="post">
    <h2 class="text-center mb-4">Place Your Order</h2>

    <!-- Product -->
    <label for="product">Product</label>
    <select id="product" name="product" required>
        <option value="">--Select Product--</option>
        <option value="Shirt">Shirt</option>
        <option value="Pant">Pant</option>
        <option value="Half Pant">Half Pant</option>
        <option value="Full Kurta">Full Kurta</option>
        <option value="Langa">Langa</option>
        <option value="Blazer">Blazer</option>
        <option value="Suit">Suit</option>
    </select>

    <!-- Size -->
    <label for="size">Size</label>
    <select id="size" name="size" required>
        <option value="">--Select Size--</option>
        <option value="S">Small (S)</option>
        <option value="M">Medium (M)</option>
        <option value="L">Large (L)</option>
        <option value="XL">Extra Large (XL)</option>
        <option value="XXL">Double XL (XXL)</option>
    </select>

    <!-- Quantity (Now Properly Below) -->
    <label for="quantity">Quantity</label>
    <input type="number" id="quantity" name="quantity" min="1" required>

    <!-- Address -->
    <label for="address">Shipping Address</label>
    <textarea id="address" name="address" rows="4" required></textarea>

    <input type="submit" value="Proceed to Payment">
</form>

<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>