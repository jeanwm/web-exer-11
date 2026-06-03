<?php
    include("menu.html");

    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];
    $idade = $_POST['idade'];
    $estado_natal = $_POST['estado_natal'];

    $link = mysqli_connect("localhost", "root", "udesc", "agenda", 3306);

    $query = "INSERT INTO agenda (nome, telefone, email, idade, estado_natal) VALUES ('$nome', '$telefone', '$email', '$idade', '$estado_natal')";
    echo "INSERT: $query<br><hr>";

    mysqli_query($link, $query);
    mysqli_close($link);       
?>
