<?php
session_start();

include 'config.php';

if($_SERVER['REQUEST_METHOD'] == 'POST'){
	$email = $_POST['email'];
	$senha = $_POST['senha'];

	$sql = "SELECT * FROM users WHERE email = ?";
	$stmt = $conn->prepare($sql);
	$stmt->bind_param("s", $email);
	$stmt->execute();

	$result = $stmt->get_result();

	if($result->num_rows > 0){
		$user = $result->fetch_assoc();

		if(password_verify($senha, $user['senha'])){
			$_SESSION['user_id']=$user['id'];
			header("Location: dashboard.php");
			exit;
		} else {
			$erro = "Usuário ou senha Incorreto!";
		}
	} else {
		$erro = "Usuário não encontrado!";
	}
}
?>

<!DOCTYPE html>

<html lang="pt-br">
	<head>
		<meta charset="UTF-8">
		<link rel="stylesheet" type="text/css" href="style.css">
		<title>Login</title>
	</head>
	<body>
		<div class="form-container">
			<h2>Login</h2>
			<?php if ( isset ($erro) ) echo "<p class='erro'>$erro</p>"; ?>
			<form action="" method="POST">
				<input type="email" name="email" placeholder="Email" required>
				<input type="password" name="senha" placeholder="Senha" required>
				<button type="submit">Entrar</button>
			</form>
			<p>Não tem conta? <a href="register.php">Cadastre-se</a></p>
		</div>
	</body>
</html>
