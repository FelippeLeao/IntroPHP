<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bem vindo, PHP!</title>
    <style>
        body {
            background-color: black;
        }

        p,
        h1,
        form {
            color: white;
            text-align: center;
        }
    </style>
    <script>
        alert("Bem vindo ao home!");
    </script>
</head>

<body>

    <div>

        <p>Exemplo de PHP Client Side</p>
        <?php
        echo "<h1>Olá mundo do PHP!!!</h1>";
        echo "<p>Este parágrafo foi renderizado usando PHP!</p>";
        echo "<br>";
        ?>
        <form action="includes/formhandler.php" method="post">
            <label for="nome">Nome:</label>

            <input required type="text" name="nome" placeholder="nome...">
            <br>
            <br>
            <label for="sobrenome">Sobrenome:</label>
            <br>
            <input required type="text" name="sobrenome" placeholder="sobrenome...">
            <br>
            <br>
            <select required id="animalFavorito" name="animalFavorito">
                <option value="none">Nenhum</option>
                <option value="none">Cachorro</option>
                <option value="none">Gato</option>
                <option value="none">Pássaro</option>
            </select>
            <br>
            <br>
            <br>
            <br>

            <button type="submit">Enviar!</button>
        </form>

    </div>
</body>

</html>