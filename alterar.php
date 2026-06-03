<?php
    include("menu.html");

    $codigo = $_POST['codigo'];
    $nome = $_POST['nome'];
    $telefone = $_POST['telefone'];
    $email = $_POST['email'];
    $idade = $_POST['idade'];
    $estado_natal = $_POST['estado_natal'];

    $link = mysqli_connect("localhost", "root", "udesc", "agenda", 3306);

    $query = "UPDATE agenda SET nome='$nome', telefone='$telefone', email='$email', idade='$idade', estado_natal='$estado_natal' WHERE coda='$codigo'";

    echo "UPDATE: $query<br><hr>";

    mysqli_query($link, $query);
    mysqli_close($link);		
?>