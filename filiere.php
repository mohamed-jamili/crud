<?php include("menuAdmin.php"); ?>


<!DOCTYPE html><html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Filières Universitaires</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1E3A8A, #3B82F6);
            margin: 20px;
            text-align: center;
            color: white;
        }
        .container {
            max-width: 800px;
            margin: auto;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 15px;
            padding: 20px;
        }
        .btn {
            background: white;
            color: #1E3A8A;
            font-size: 18px;
            font-weight: bold;
            padding: 15px 30px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.3s ease-in-out, background 0.3s;
            width: 200px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .btn:hover {
            background: #3B82F6;
            color: white;
            transform: scale(1.1);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .fade-in {
            animation: fadeIn 0.5s ease-in-out;
        }
    </style>
</head>
<body>
    <h1>Choisissez une Filière</h1>
    DEVLOPPMENT :<div class="container" id="buttonContainer"></div><script>
    const filieres = ["DEV101", "DEV102" , "DEV201", "DEV202" ];
    const container = document.getElementById("buttonContainer");

    function shuffleArray(array) {
        for (let i = array.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [array[i], array[j]] = [array[j], array[i]];
        }
    }

    function generateButtons() {
        shuffleArray(filieres);
        filieres.forEach(filiere => {
            let btn = document.createElement("a");
            btn.className = "btn fade-in";
            btn.href = "listStagiaire.php";
            btn.innerText = filiere;
            btn.onclick = () => alert("Vous avez choisi la filière : " + filiere);
            container.appendChild(btn);
        });
    }

    generateButtons();
</script>
<BR><BR>
INFOGRAFIE :<div class="container" id="buttonContainer"></div>
<script>
    const filieres = ["DEV101", "DEV102" , "DEV201", "DEV202" ];
    const container = document.getElementById("buttonContainer");

    function shuffleArray(array) {
        for (let i = array.length - 1; i > 0; i--) {
            const j = Math.floor(Math.random() * (i + 1));
            [array[i], array[j]] = [array[j], array[i]];
        }
    }

    function generateButtons() {
        shuffleArray(filieres);
        filieres.forEach(filiere => {
            let btn = document.createElement("a");
            btn.className = "btn fade-in";
            btn.href = "listStagiaire.php";
            btn.innerText = filiere;
            btn.onclick = () => alert("Vous avez choisi la filière : " + filiere);
            container.appendChild(btn);
        });
    }

    generateButtons();
</script>
<BR><BR>
</body>
</html>