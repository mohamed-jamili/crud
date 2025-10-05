<?php include("menuAdmin.php"); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire Stylisé</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #81b4de;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        form {
            background-color: #2169b0;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 191, 255, 0.8);
            width: 300px;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input {
            width: 100%;
            padding: 8px;
            margin: 5px 0;
            border: none;
            border-radius: 5px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            box-shadow: 0 0 10px #00bfff;
            background-color: #e0f7ff;
        }

        button {
            background-color: #00bfff;
            color: black;
            border: none;
            padding: 10px;
            width: 100%;
            margin-top: 15px;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: 0.3s;
        }

        button:hover {
            background-color: white;
            color: #002244;
        }
    </style>
</head>
<body>

    <form id="form">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" required>

        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" required>

        <label for="date_naissance">Date de naissance :</label>
        <input type="date" id="date_naissance" name="date_naissance" required>

        <label for="adresse">Adresse :</label>
        <input type="text" id="adresse" name="adresse" required>

        <label for="filiere">Filière :</label>
        <input type="text" id="filiere" name="filiere" required>

        <button type="submit">Envoyer</button>
    </form>

    <script>
        document.querySelectorAll("input").forEach(input => {
            input.addEventListener("focus", () => {
                input.style.transform = "scale(1.05)";
            });
            input.addEventListener("blur", () => {
                input.style.transform = "scale(1)";
            });
        });
    </script>

</body>
</html>