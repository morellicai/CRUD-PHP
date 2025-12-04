<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT nome, email, senha FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $user = $result->fetch_assoc();
    $user_name = htmlspecialchars($user['nome']);
    $user_email = htmlspecialchars($user['email']);
    $user_password_hidden = "********"; 
} else {
    session_destroy();
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>Dashboard</title>
</head>
<body>
    <div class="header">
        <h1>Bem-vindo, <?php echo $user_name; ?>!</h1>
        <a href="logout.php" class="logout-btn">Sair</a>
    </div>

    <div class="form-container">
        <h2>Seus Dados</h2>
        <p><strong>Nome:</strong> <?php echo $user_name; ?></p>
        <p><strong>Email:</strong> <?php echo $user_email; ?></p>
        <p><strong>Senha:</strong> <?php echo $user_password_hidden; ?></p>
        
        <div class="actions">
            <a href="edit.php" class="btn">Editar Perfil</a>
            <a href="delete.php" class="btn delete-btn">Excluir Conta</a>
        </div>
    </div>
</body>
</html>
