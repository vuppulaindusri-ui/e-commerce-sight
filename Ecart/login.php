<?php
// 1. Start Session & Database Connection
session_start();
 $conn = new mysqli("localhost", "root", "indu@2005", "eliteshop");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

 $message = "";
 $showSignup = false;

// 2. Handle Signup Logic
if(isset($_POST['signup_btn'])){
    $name = $_POST['signupName'];
    $email = $_POST['signupEmail'];
    $password = password_hash($_POST['signupPassword'], PASSWORD_DEFAULT);

    $check = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $result = $check->get_result();

    if($result->num_rows > 0){
        $message = "⚠ User already exists!";
        $showSignup = true;
    } else {
        $stmt = $conn->prepare("INSERT INTO users (name, username, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $password);
        if($stmt->execute()){
            $message = "✅ Account Created! Please Login.";
            $showSignup = false;
        }
    }
}

// 3. Handle Login Logic
if(isset($_POST['login_btn'])){
    $email = $_POST['loginEmail'];
    $password = $_POST['loginPassword'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password'])){
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit();
        } else {
            $message = "❌ Invalid Password!";
        }
    } else {
        $message = "❌ User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>EliteShop Login</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: linear-gradient(-45deg, #0f172a, #1e293b, #00f5ff, #ff00d4); background-size: 400% 400%; animation: gradientBG 15s ease infinite; margin: 0; }
@keyframes gradientBG { 0%{background-position:0% 50%;} 50%{background-position:100% 50%;} 100%{background-position:0% 50%;} }
.form-container { background: rgba(30,41,59,0.9); padding: 40px 35px; border-radius: 20px; width: 320px; box-shadow: 0 10px 40px rgba(0,0,0,0.5); backdrop-filter: blur(8px); }
form { display: flex; flex-direction: column; gap: 18px; }
h2 { text-align: center; color: #00f5ff; }
input { padding: 12px; border-radius: 10px; border: none; outline: none; font-size: 16px; }
button { padding: 12px; border-radius: 12px; border: none; background: linear-gradient(90deg,#00f5ff,#ff00d4); color: white; font-weight: 600; cursor: pointer; transition: transform 0.3s; }
button:hover { transform: scale(1.05); }
.toggle-text { text-align: center; font-size: 14px; color: #ccc; }
.toggle-text a { color: #00f5ff; cursor: pointer; font-weight: 600; text-decoration: none; }
.popup { display: none; position: fixed; top: 20px; left: 50%; transform: translateX(-50%) translateY(-50px); background: linear-gradient(90deg, #00f5ff, #ff00d4); color: #fff; padding: 15px 30px; border-radius: 30px; font-weight: 600; box-shadow: 0 5px 20px rgba(0,0,0,0.3); opacity: 0; transition: all 0.5s ease; z-index: 999; }
.popup.show { transform: translateX(-50%) translateY(0); opacity: 1; display: block; }
</style>
</head>
<body>

<?php if($message != ""): ?>
<div id="popup" class="popup show">
  <span><?php echo $message; ?></span>
</div>
<script> setTimeout(function(){ document.getElementById("popup").classList.remove("show"); }, 3000); </script>
<?php endif; ?>

<div class="form-container">
<!-- LOGIN FORM -->
<form id="loginForm" method="POST" action="" style="display: <?php echo $showSignup ? 'none' : 'flex'; ?>;">
  <h2>EliteShop Login</h2>
  <input type="email" name="loginEmail" placeholder="Email" required>
  <input type="password" name="loginPassword" placeholder="Password" required>
  <button type="submit" name="login_btn">Login</button>
  <p class="toggle-text">Don't have an account? <a href="?action=signup">Sign Up</a></p>
</form>

<!-- SIGNUP FORM -->
<form id="signupForm" method="POST" action="" style="display: <?php echo $showSignup ? 'flex' : 'none'; ?>;">
  <h2>Create Account</h2>
  <input type="text" name="signupName" placeholder="Full Name" required>
  <input type="email" name="signupEmail" placeholder="Email" required>
  <input type="password" name="signupPassword" placeholder="Password" required>
  <button type="submit" name="signup_btn">Sign Up</button>
  <p class="toggle-text">Already have an account? <a href="login.php">Login</a></p>
</form>
</div>

<?php if(isset($_GET['action']) && $_GET['action'] == 'signup') { echo "<script>document.getElementById('loginForm').style.display='none'; document.getElementById('signupForm').style.display='flex';</script>"; } ?>

</body>
</html>