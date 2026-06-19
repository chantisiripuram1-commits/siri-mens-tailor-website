<?php
// 1. Retrieve order data
$product = $_POST['product'] ?? '';
$size = $_POST['size'] ?? '';
$quantity = (int)($_POST['quantity'] ?? 1);
$address = $_POST['address'] ?? '';

$prices = [
    'Shirt' => 350,
    'Pant' => 500,
    'Half Pant' => 300,
    'Full Kurta' => 500,
    'Langa' => 350,
    'Blazer' => 3000,
    'Suit' => 4000
];

$unitPrice = $prices[$product] ?? 0;
$totalAmount = $unitPrice * $quantity;

// 2. Handle final confirmation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['final_confirm'])) {

    $paymentMethod = $_POST['payment_method'];

    $con = mysqli_connect('localhost', 'root', '', 'menstailordata');

    $status = ($paymentMethod === 'UPI')
        ? 'Paid (Pending Verification)'
        : 'Pending (COD)';

    $stmt = $con->prepare("INSERT INTO orders
    (product, size, quantity, address, payment_method, status)
    VALUES (?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "ssisss",
        $product,
        $size,
        $quantity,
        $address,
        $paymentMethod,
        $status
    );

    $stmt->execute();

    $stmt->close();
    mysqli_close($con);

    echo "<script>
            alert('Order placed successfully!');
            window.location.href='index.php';
          </script>";

    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Payment - Siri Men's Tailor</title>

<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">

<style>

body{
    background-color:#f8f9fa;
}

.payment-card{
    max-width:550px;
    margin:30px auto;
    border-radius:15px;
    box-shadow:0 4px 15px rgba(0,0,0,0.1);
}

.qr-section{
    display:none;
    text-align:center;
    background:#fff;
    padding:20px;
    border:2px dashed #007bff;
    border-radius:10px;
    margin-top:15px;
}

.qr-image{
    width:350px;
    height:auto;
    margin-bottom:15px;
    border:1px solid #ddd;
    border-radius:10px;
}

.gpay-logo{
    width:120px;
    margin-bottom:15px;
}

</style>

</head>

<body>

<div class="container">

<div class="card payment-card">

<div class="card-body">

<h3 class="text-center">Siri Men's Tailor</h3>

<hr>

<h5>Order Summary</h5>

<p>
Item:
<strong><?php echo htmlspecialchars($product); ?></strong>
</p>

<p>
Total:
<strong>₹<?php echo $totalAmount; ?></strong>
</p>

<form action="payment.php" method="post">

<input type="hidden" name="product"
value="<?php echo $product; ?>">

<input type="hidden" name="size"
value="<?php echo $size; ?>">

<input type="hidden" name="quantity"
value="<?php echo $quantity; ?>">

<input type="hidden" name="address"
value="<?php echo $address; ?>">

<label>
<strong>Select Payment Method:</strong>
</label>

<div class="custom-control custom-radio mb-2">

<input type="radio"
id="cod"
name="payment_method"
value="COD"
class="custom-control-input"
checked
onclick="toggleQR(false)">

<label class="custom-control-label" for="cod">
Cash on Delivery (COD)
</label>

</div>

<div class="custom-control custom-radio mb-3">

<input type="radio"
id="upi"
name="payment_method"
value="UPI"
class="custom-control-input"
onclick="toggleQR(true)">

<label class="custom-control-label" for="upi">
UPI / Google Pay Scanner
</label>

</div>

<!-- QR SECTION -->

<div id="qr-area" class="qr-section">

<img src="./gpay.jpg" class="qr-image" alt="gpay">

<p class="text-muted">

Scan this QR to pay

<strong>
₹<?php echo $totalAmount; ?>
</strong>

</p>

</div>

<button type="submit"
name="final_confirm"
class="btn btn-success btn-lg btn-block mt-4">

Confirm Order

</button>

</form>

</div>
</div>
</div>

<script>

function toggleQR(show){

    document.getElementById('qr-area').style.display =
        show ? 'block' : 'none';
}

</script>

</body>
</html>