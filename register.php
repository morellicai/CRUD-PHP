<?php

include "config.php";

if($_SERVER['REQUEST_METHOD'] == 'POST'){
	$nome = $_POST['nome'];
	$email = $_POST['email'];
	$senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

	$sql = "INSERT INTO users (nome, email, senha) VALUES (?,?,?)";
	$stmt = $conn->prepare($sql);
	$stmt->bind_param("sss", $nome, $email, $senha);

	if($stmt->execute()){
		header("Location: index.php");
		exit;
	} else {
		$erro = "Erro ao cadastrar. Email já pode estar em uso.";
	}
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" type="text/css" href="style.css">
	<title>Cadastro</title>
</head>
<body>
	<div class="form-container">
		<h2>Cadastrar Usuário</h2>
		<?php if( isset( $erro ) ) echo "<p class='erro'>$erro</p>"; ?>
		<form action="" method="POST">
			<input type="text" name="nome" placeholder="Nome completo" required>
			<input type="email" name="email" placeholder="Email" required>
			<input type="password" name="senha" placeholder="Senha" required>
			<button type="submit">Cadastrar</button>
		</form>
		<p>Já tem conta? <a href="./index.php">Fazer Login</a></p>
	</div>	
</body>
</html>
