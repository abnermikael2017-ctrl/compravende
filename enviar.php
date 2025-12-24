<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "comprevende";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
  die("Erro: " . $conn->connect_error);
}

$nome = $_POST['nome'];
$email = $_POST['email'];
$tipo = $_POST['tipo'];
$mensagem = $_POST['mensagem'];

$sql = "INSERT INTO produtos (nome, email, tipo, mensagem) VALUES ('$nome', '$email', '$tipo', '$mensagem')";

if ($conn->query($sql) === TRUE) {
  header('Location: sucesso.html');
} else {
  echo "Erro: " . $conn->error;
}

error_reporting(E_ALL);
ini_set('display_errors', 1);


$conn->close();
?>


