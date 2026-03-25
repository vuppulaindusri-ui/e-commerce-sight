
<?php
// 1. Start Session & Database Connection
session_start();
$conn = new mysqli("localhost", "root", "indu@2005", "eliteshop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Redirect if not logged in
if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$deliveryCharge = 99;
$message = "";

// 2. Handle Actions (Remove, Clear, Checkout)

// Remove Single Item
if(isset($_GET['remove_id'])){
    $id = $_GET['remove_id'];
    $conn->query("DELETE FROM cart_details WHERE id = $id AND user_id = $user_id");
    header("Location: cart.php");
    exit();
}

// Clear Entire Cart
if(isset($_GET['clear'])){
    $conn->query("DELETE FROM cart_details WHERE user_id = $user_id");
    header("Location: cart.php");
    exit();
}

// Checkout
if(isset($_POST['checkout_btn'])){
    // For demo, we just clear the cart
    $conn->query("DELETE FROM cart_details WHERE user_id = $user_id");
    $message = "✅ Order Placed Successfully!";
}

// 3. Fetch Cart Items from Database
$sql = "SELECT * FROM cart_details WHERE user_id = $user_id";
$result = $conn->query($sql);
$cart_items = [];
$items_total = 0;

if($result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $cart_items[] = $row;
        $items_total += $row['total_amount'];
    }
}

$grand_total = $items_total + ($items_total > 0 ? $deliveryCharge : 0);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EliteShop | Cart</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#0f172a;color:white;}
a{text-decoration:none;color:inherit;}
.container{max-width:1200px;margin:100px auto 50px;padding:0 20px;display:flex;gap:30px;flex-wrap:wrap;}

/* CART ITEMS */
.cart-items{flex:2;}
.cart-card{background:#1e293b;padding:20px;border-radius:15px;margin-bottom:20px;display:flex;align-items:center;gap:20px;transition:0.3s;}
.cart-card:hover{transform:translateY(-5px);box-shadow:0 10px 25px rgba(0,0,0,0.5);}
.cart-card img{width:120px;height:120px;border-radius:12px;object-fit:cover;}
.cart-info{flex:1;}
.cart-info h3{margin-bottom:8px;}
.cart-info .price{color:#00f5ff;font-weight:600;margin-bottom:10px;}
.quantity-label{margin-bottom:10px; font-size:14px; color:#ccc;}

.remove-btn{padding:8px 15px;border:none;border-radius:6px;background:#555;color:white;cursor:pointer;transition:0.3s; text-decoration:none; display:inline-block;}
.remove-btn:hover{background:#ff0055;}

/* TOTAL SIDEBAR */
.cart-summary{flex:1;background:#1e293b;padding:25px;border-radius:15px;height:max-content;position:sticky;top:100px;}
.cart-summary h2{margin-bottom:20px;}
.cart-summary p{display:flex;justify-content:space-between;margin-bottom:10px;font-weight:600;}
.cart-summary button{width:100%;padding:12px;border:none;border-radius:8px;background:linear-gradient(45deg,#00f5ff,#ff00d4);color:white;font-weight:600;cursor:pointer;transition:0.3s;margin-top:10px;}
.cart-summary button:hover{transform:scale(1.03);}
.clear-btn{background:#555 !important;}

/* EMPTY CART */
.empty-cart{text-align:center;padding:50px 20px;font-size:24px;opacity:0.8;}

/* SUCCESS MESSAGE */
.success-msg{text-align:center;background:linear-gradient(90deg, #00f5ff, #ff00d4);padding:15px;border-radius:30px;margin-bottom:20px;font-weight:600;}

/* RESPONSIVE */
@media(max-width:900px){.container{flex-direction:column;}}
</style>
</head>

<body>

<div class="container">
    
    <div class="cart-items">
        <?php if($message != ""): ?>
            <div class="success-msg"><?php echo $message; ?></div>
        <?php endif; ?>

        <?php if(count($cart_items) > 0): ?>
            <?php foreach($cart_items as $item): ?>
                <div class="cart-card">
                    <img src="<?php echo $item['image']; ?>" alt="<?php echo $item['product']; ?>">
                    <div class="cart-info">
                        <h3><?php echo $item['product']; ?></h3>
                        <p class="price">₹<?php echo number_format($item['price'], 2); ?></p>
                        
                        <!-- Simple display of quantity (Static Cart) -->
                        <p class="quantity-label">Quantity: <?php echo $item['quantity']; ?></p>
                        
                        <!-- Remove Button -->
                        <a href="cart.php?remove_id=<?php echo $item['id']; ?>" class="remove-btn">Remove</a>
                    </div>
                </div>
            <?php endforeach; ?>
        
        <?php else: ?>
            <div class="empty-cart">
                Your Cart is Empty 😔<br><br>
                <a href="index.php" style="color:#00f5ff; font-size:18px;">Go to Shop</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="cart-summary">
        <h2>Order Summary</h2>
        <p><span>Items Total:</span> <span>₹<?php echo number_format($items_total, 2); ?></span></p>
        <p><span>Delivery:</span> <span>₹<?php echo $items_total > 0 ? number_format($deliveryCharge, 2) : '0.00'; ?></span></p>
        <hr style="border-color:rgba(255,255,255,0.1); margin:15px 0;">
        <p style="font-size:18px;"><span>Grand Total:</span> <span>₹<?php echo number_format($grand_total, 2); ?></span></p>
        
        <?php if(count($cart_items) > 0): ?>
            <!-- Checkout Form -->
            <form method="POST" action="">
                <button type="submit" name="checkout_btn">Checkout</button>
            </form>
            <a href="cart.php?clear=true" class="clear-btn" style="display:block; text-align:center; padding:12px; border-radius:8px; color:white; font-weight:600; margin-top:10px;">Clear Cart</a>
        <?php endif; ?>
        
        <div style="margin-top:20px;">
            <a href="index.php" style="color:#00f5ff; font-size:14px;">← Continue Shopping</a>
        </div>
    </div>

</div>

</body>
</html>
```