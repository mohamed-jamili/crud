<?php include("menuAdmin.php"); ?>

<!DOCTYPE html><html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableaux de Classes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1E90FF;
            color: white;
            text-align: center;
        }
        table {
            width: 70%;
            margin: 20px 10px 20px 300px;
            border-collapse: collapse;
            background-color: white;
            color: black;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: center;
        }
        th {
            background-color:rgb(0, 0, 0);
            color: white;
        }
        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    <h1>Tableaux de DEV101</h1>
    <table id="classe1" class="hidden">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Filière</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Martin</td><td>Paul</td><td>Développement</td><td>14.5</td></tr>
            <tr><td>Dupont</td><td>Julie</td><td>Développement</td><td>16.8</td></tr>
            <tr><td>Leroy</td><td>Lucas</td><td>Développement</td><td>12.3</td></tr>
            <tr><td>Morel</td><td>Emma</td><td>Développement</td><td>18.7</td></tr>
            <tr><td>Simon</td><td>Nathan</td><td>Développement</td><td>10.9</td></tr>
        </tbody>
    </table>
    <!-- <table id="classe2" class="hidden">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Filière</th>
                <th>Note</th>
            </tr>
        </thead>
        <tbody>
            <tr><td>Bernard</td><td>Clara</td><td>Développement</td><td>15.4</td></tr>
            <tr><td>Durand</td><td>Alex</td><td>Développement</td><td>17.2</td></tr>
            <tr><td>Petit</td><td>Laura</td><td>Développement</td><td>11.6</td></tr>
            <tr><td>Roux</td><td>Hugo</td><td>Développement</td><td>19.1</td></tr>
            <tr><td>Fischer</td><td>Eva</td><td>Développement</td><td>13.8</td></tr>
        </tbody>
    </table>-->
    <script>
        function afficherTableaux() {
            document.getElementById("classe1").classList.remove("hidden");
            document.getElementById("classe2").classList.remove("hidden");
        }window.onload = afficherTableaux;
</script> 

</body>
</html>