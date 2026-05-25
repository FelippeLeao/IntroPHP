<?php

var_dump($_SERVER["REQUEST_METHOD"]);

if($_SERVER["REQUEST_METHOD"] == "POST"){

    $nome = htmlspecialchars($_POST["nome"]);
    $sobrenome = htmlspecialchars($_POST["sobrenome"]);
    $animalFavorito = htmlspecialchars($_POST["animalFavorito"]);
    //htmlentities();

    if(empty($nome)){
        exit();
        header("Location: ../index.php");
    }

    echo "Estes são os dados enviados pelo usuário:";
    echo "<br>";
    echo "Nome: " . $nome;
    echo "<br>";
    echo "Sobrenome: " . $sobrenome;
    echo "<br>";
    echo "Animal Favorito: " . $animalFavorito;

    // header("Location: ../index.php");


}else{
    // header("Location: ../index.php");
}