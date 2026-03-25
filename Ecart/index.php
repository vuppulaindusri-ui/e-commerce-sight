<?php
session_start();
 $conn = new mysqli("localhost", "root", "indu@2005", "eliteshop");

if ($conn->connect_error) { die("Connection failed: " . $conn->connect_error); }

if(!isset($_SESSION['user_id'])){ header("Location: login.php"); exit(); }

 $user_id = $_SESSION['user_id'];

// Handle Add to Cart
if(isset($_POST['add_to_cart'])){
    $p_name = $_POST['product_name'];
    $p_price = $_POST['product_price'];
    $p_image = $_POST['product_image'];
    $qty = 1;
    $total_amount = $p_price * $qty;

    $check = $conn->prepare("SELECT * FROM cart_details WHERE user_id = ? AND product = ?");
    $check->bind_param("is", $user_id, $p_name);
    $check->execute();
    $res = $check->get_result();

    if($res->num_rows > 0){
        $row = $res->fetch_assoc();
        $new_qty = $row['quantity'] + 1;
        $new_total = $new_qty * $p_price;
        $update = $conn->prepare("UPDATE cart_details SET quantity = ?, total_amount = ? WHERE id = ?");
        $update->bind_param("idi", $new_qty, $new_total, $row['id']);
        $update->execute();
    } else {
        $insert = $conn->prepare("INSERT INTO cart_details (user_id, product, image, quantity, price, total_amount) VALUES (?, ?, ?, ?, ?, ?)");
        $insert->bind_param("issidd", $user_id, $p_name, $p_image, $qty, $p_price, $total_amount);
        $insert->execute();
    }
    header("Location: index.php");
    exit();
}

// Get Cart Count
 $count_res = $conn->query("SELECT SUM(quantity) as total FROM cart_details WHERE user_id = $user_id");
 $cart_row = $count_res->fetch_assoc();
 $cart_count = $cart_row['total'] ?? 0;

 $products = [
  ["id"=>1, "name"=>"Wireless Headphones", "price"=>99.99, "image"=>"https://m.media-amazon.com/images/I/61RomAW4KuL._AC_SL1500_.jpg"],
  ["id"=>2, "name"=>"Smart Watch", "price"=>199.99, "image"=>"https://static.vecteezy.com/system/resources/previews/032/427/657/non_2x/digital-smart-watch-on-abstract-background-generative-ai-photo.jpg"],
  ["id"=>3, "name"=>"Bluetooth Speaker", "price"=>79.99, "image"=>"https://m.media-amazon.com/images/I/81uJyMRONOL.jpg"],
  ["id"=>4, "name"=>"Laptop Stand", "price"=>49.99, "image"=>"https://m.media-amazon.com/images/I/71fGeUbI03L._AC_.jpg"],
  ["id"=>5, "name"=>"Wireless Charger", "price"=>29.99, "image"=>"https://nanyanggifts.com/wp-content/uploads/2024/04/wireless-charging-pad.jpg"],
  ["id"=>6, "name"=>"Mechanical Keyboard", "price"=>129.99, "image"=>"https://cdn.shopify.com/s/files/1/0059/0630/1017/t/5/assets/keychron-v2-custom-mechanical-keyboard-with-qmk-via-1663401102043.jpg?v=1663401106"]
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EliteShop | Home</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Poppins',sans-serif;}
body{background:#0f172a;color:white;overflow-x:hidden;}
nav{position:fixed;top:0;width:100%;display:flex;justify-content:space-between;align-items:center;padding:15px 50px;background:rgba(255,255,255,0.05);backdrop-filter:blur(10px);z-index:1000;}
.logo{font-size:22px;font-weight:700;background:linear-gradient(45deg,#00f5ff,#ff00d4);-webkit-background-clip:text;-webkit-text-fill-color:transparent;}
.nav-right{display:flex;align-items:center;gap:25px;}
.cart-icon{position:relative;cursor:pointer;font-size:22px;text-decoration:none;color:white;}
.cart-count{position:absolute;top:-8px;right:-10px;background:#ff0055;color:white;font-size:12px;padding:2px 6px;border-radius:50%;}
.hero{height:75vh;display:flex;justify-content:center;align-items:center;text-align:center;background:linear-gradient(-45deg,#1e3c72,#2a5298,#ff512f,#dd2476);background-size:400% 400%;animation:gradientBG 12s ease infinite;padding-top:60px;}
@keyframes gradientBG{0%{background-position:0% 50%;}50%{background-position:100% 50%;}100%{background-position:0% 50%;}}
.hero h1{font-size:48px;margin-bottom:20px;}
.hero p{font-size:18px;opacity:0.9;}
.products{padding:60px 50px;display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:30px;}
.card{background:#1e293b;padding:20px;border-radius:15px;transition:0.4s;}
.card:hover{transform:translateY(-10px);box-shadow:0 15px 30px rgba(0,0,0,0.5);}
.card img{width:100%;height:220px;object-fit:cover;border-radius:10px;margin-bottom:15px;}
.card h3{margin-bottom:10px;}
.price{color:#00f5ff;font-weight:600;margin-bottom:15px;}
button{width:100%;padding:10px 15px;border:none;border-radius:8px;cursor:pointer;background:linear-gradient(45deg,#00f5ff,#ff00d4);color:white;font-weight:600;transition:0.3s;}
button:hover{transform:scale(1.05);}
@media(max-width:768px){nav{padding:15px 20px;}.hero h1{font-size:32px;}}
</style>
</head>
<body>
<nav>
<div class="logo">EliteShop</div>
<div class="nav-right">
    <a href="cart.php" class="cart-icon">🛒<span class="cart-count"><?php echo $cart_count; ?></span></a>
</div>
</nav>

<section class="hero"><div><h1>Discover Premium Gadgets</h1><p>Smart shopping with persistent cart technology</p></div></section>

<section class="products">
    <?php foreach($products as $product): ?>
    <div class="card">
        <img src="<?php echo $product['image']; ?>" alt="">
        <h3><?php echo $product['name']; ?></h3>
        <p class="price">₹<?php echo number_format($product['price'], 2); ?></p>
        <form method="POST" action="">
            <input type="hidden" name="product_name" value="<?php echo $product['name']; ?>">
            <input type="hidden" name="product_price" value="<?php echo $product['price']; ?>">
            <input type="hidden" name="product_image" value="<?php echo $product['image']; ?>">
            <button type="submit" name="add_to_cart">Add to Cart</button>
        </form>
    </div>
    <?php endforeach; ?>
</section>
</body>
</html>