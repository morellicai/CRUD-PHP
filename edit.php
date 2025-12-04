<?php
session_start();
include 'config.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$id = $_SESSION['user_id'];

if($_SERVER['REQUEST_METHOD'] == 'POST'){
	$nome = $_POST['nome'];
	$email = $_POST['email'];

	$sql = "UPDATE users SET nome = ?, email=? WHERE id = ?";

	$stmt = $conn->prepare($sql);
	$stmt->bind_param("ssi", $nome, $email, $id);
	$stmt->execute();

	header("Location: dashboard.php");
	exit;
}

$user = $conn->query("SELECT * FROM users WHERE id = $id")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="pt-br">
	<head>
		<meta charset="UTF-8">
		<link rel="stylesheet" href="style.css">
		<title>Editar Usuário</title>
	</head>
	<body>
		<div class="form-container">
			<h2>Editar Usuário</h2>
			<form method="POST">
				<input type="text" name="nome" value="<?=$user['nome']?>" required>
				<input type="email" name="email" value="<?=$user['email']?>" required>
				<button type="submit">Salvar</button>
			</form>
		</div>
	</body>
</html>