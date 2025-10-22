<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <!-- BOXICONS -->
    <link rel="https://cdnjs.cloudflare.com/ajax/libs/remixicon/2.5.0/remixicon.css" rel="style.css">
    <!-- LINK -->
    <link rel="stylesheet" href="loginn.css">
</head>
<body>
    <?php 
	if(isset($_GET['pesan'])){
		if($_GET['pesan']=="gagal"){
			echo "<div class='alert'>Username dan Password tidak sesuai !</div>";
		}
	}
	?>
<div class="login-box">
<h2>Login</h2>
<form action="ceklogin.php" method="post">



<label for="username">Username</label>
<input type="text" id="username" name="username" placeholder="Masukkan username" required>


<label for="password">Password</label>
<input type="password" id="password" name="password" placeholder="Masukkan password" required>


<button type="submit">Masuk</button>
</form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>     
</html>