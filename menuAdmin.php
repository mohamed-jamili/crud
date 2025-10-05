

<!DOCTYPE html><html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Latéral Animé</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }
        .menu {
            position: fixed;
            top: 10;
            left: 0%;
            width: 15%;
            height: 100%;
            background-color:rgb(0, 0, 0);
            color: white;
            padding-top: 20px;
            transition: left 0.3s;
        }
        .menu:hover {
            left: 0;
        }
        .menu a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px;
            margin: 5px;
            background-color: #1E90FF;
            background: ;
            border-radius:15px;
        }
        .menu a:hover {
            background: white;
            color: black;
        }

        h1{
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="menu">
        <a href="formuler.php">Ajouter stagiaire</a>
        <a href="rechercheStag.php">Recherche spagères</a>
        <a href="filiere.php">Filière</a>
        <a href="menuAdmin.php">Menu</a>
        <a href="#">Deconnexion</a>
        <a href="testCrud.php">Welcome</a>
        <a href="#">À propos</a>
    </div>
    <h1>welcom admine</h1>
</body>
</html>