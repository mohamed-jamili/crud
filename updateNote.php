<?php include("menuProf.php"); ?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Formulaire</title>
  <style>
    body {
      background-color:rgb(23, 160, 172);
      color: #ffffff;
      font-family: Arial, sans-serif;
      padding: 40px;
    }

    form {
      background-color:rgb(0, 0, 0);
      padding: 20px;
      border-radius: 12px;
      max-width: 400px;
      margin: auto;
      box-shadow: 0 0 15px rgba(0, 123, 255, 0.3);
    }

    label {
      display: block;
      margin-top: 15px;
      margin-bottom: 5px;
      font-weight: bold;
      color: #ffffff;
    }

    input[type="text"],
    input[type="number"] {
      width: 100%;
      padding: 10px;
      border: none;
      border-radius: 6px;
      background-color: #2a2a2a;
      color: #ffffff;
    }

    input[type="text"]::placeholder,
    input[type="number"]::placeholder {
      color: #aaaaaa;
    }

    button {
      margin-top: 20px;
      width: 100%;
      padding: 12px;
      border: none;
      border-radius: 30px;
      background: linear-gradient(90deg, #007bff, #0056b3);
      color: white;
      font-size: 16px;
      font-weight: bold;
      cursor: pointer;
      box-shadow: 0 0 15px rgba(0, 123, 255, 0.5);
      transition: background 0.3s, transform 0.2s;
    }

    button:hover {
      background: linear-gradient(90deg, #0056b3, #007bff);
      transform: scale(1.02);
    }
  </style>
</head>
<body>

<form action="#" method="post">
  <label for="nom">Nom</label>
  <input type="text" id="nom" name="nom" placeholder="Votre nom" required>

  <label for="prenom">Prénom</label>
  <input type="text" id="prenom" name="prenom" placeholder="Votre prénom" required>

  <label for="controle1">Contrôle n°1</label>
  <input type="number" id="controle1" name="controle1" placeholder="Note" required>

  <label for="controle2">Contrôle n°2</label>
  <input type="number" id="controle2" name="controle2" placeholder="Note" required>

  <label for="controle3">Contrôle n°3</label>
  <input type="number" id="controle3" name="controle3" placeholder="Note" required>

  <button type="submit"><a href="dev101.php">Modifier</a></button>
</form>

</body>
</html>