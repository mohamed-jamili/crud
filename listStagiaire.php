<?php include("menuAdmin.php"); ?>


<!DOCTYPE html><html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau Étudiants</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1E3A8A,rgb(2, 99, 255));
            margin: 20px;
            text-align: center;
            color: white;
        }
        .container {
            max-width: 900px;
            margin: 20px 10px 20px 300px;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            color: black;
        }
        input {
            width: 90%;
            padding: 12px;
            margin-bottom: 15px;
            border: 2px solid #1E3A8A;
            border-radius: 5px;
            outline: none;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }
        th {
            background-color: #1E3A8A;
            color: white;
        }
        td button {
            background-color: #1E3A8A;
            color: white;
            border: none;
            padding: 6px 12px;
            cursor: pointer;
            border-radius: 5px;
            transition: background 0.3s;
            margin-right: 5px;
        }
        td button:hover {
            background-color: #3B82F6;
        }
        .delete-btn {
            background-color: #DC2626;
        }
        .delete-btn:hover {
            background-color: #B91C1C;
        }
        .fade {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @media (max-width: 600px) {
            table, th, td {
                font-size: 14px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- <input type="text" id="search" placeholder="Rechercher un étudiant..." onkeyup="searchTable()"> -->
        <h1>Tableaux de DEV101</h1>
        <table>
            <thead>
                <tr>
                    <th>Code Étudiant</th>
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Date de Naissance</th>
                    <th>Adresse</th>
                    <th>Filière</th>
                    <th>Opérations</th>
                </tr>
            </thead>
            <tbody id="tableBody">
            <tr class="fade">
                    <td>202301</td>
                    <td>Dupont</td>
                    <td>Jean</td>
                    <td>12/04/2002</td>
                    <td>Paris</td>
                    <td>Informatique</td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
                <tr class="fade">
                    <td>202301</td>
                    <td>Dupont</td>
                    <td>Jean</td>
                    <td>12/04/2002</td>
                    <td>Paris</td>
                    <td>Informatique</td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
                <tr class="fade">
                    <td>202301</td>
                    <td>Dupont</td>
                    <td>Jean</td>
                    <td>12/04/2002</td>
                    <td>Paris</td>
                    <td>Informatique</td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
                <tr class="fade">
                    <td>202301</td>
                    <td>Dupont</td>
                    <td>Jean</td>
                    <td>12/04/2002</td>
                    <td>Paris</td>
                    <td>Informatique</td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
                <tr class="fade">
                    <td>202301</td>
                    <td>Dupont</td>
                    <td>Jean</td>
                    <td>12/04/2002</td>
                    <td>Paris</td>
                    <td>Informatique</td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
                <tr class="fade">
                    <td>202301</td>
                    <td>Dupont</td>
                    <td>Jean</td>
                    <td>12/04/2002</td>
                    <td>Paris</td>
                    <td>Informatique</td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
                <tr class="fade">
                    <td>202301</td>
                    <td>Dupont</td>
                    <td>Jean</td>
                    <td>12/04/2002</td>
                    <td>Paris</td>
                    <td>Informatique</td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
                <tr class="fade">
                    <td>202301</td>
                    <td>Dupont</td>
                    <td>Jean</td>
                    <td>12/04/2002</td>
                    <td>Paris</td>
                    <td>Informatique</td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
                <tr class="fade">
                    <td>202301</td>
                    <td>Dupont</td>
                    <td>Jean</td>
                    <td>12/04/2002</td>
                    <td>Paris</td>
                    <td>Informatique</td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
                <tr class="fade">
                    <td>202301</td>
                    <td>Dupont</td>
                    <td>Jean</td>
                    <td>12/04/2002</td>
                    <td>Paris</td>
                    <td>Informatique</td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
                <tr class="fade">
                    <td>202301</td>
                    <td>Dupont</td>
                    <td>Jean</td>
                    <td>12/04/2002</td>
                    <td>Paris</td>
                    <td>Informatique</td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
                <tr class="fade">
                    <td>202301</td>
                    <td>Dupont</td>
                    <td>Jean</td>
                    <td>12/04/2002</td>
                    <td>Paris</td>
                    <td>Informatique</td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Supprimer</button>
                    </td>
                </tr>
  
            </tbody>
        </table>
    </div><script>
    function searchTable() {
        let input = document.getElementById("search").value.toLowerCase();
        let rows = document.querySelectorAll("#tableBody tr");
        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            row.style.display = text.includes(input) ? "" : "none";
        });
    }
</script>

<hr>

Site web statique :

    
<div class="container">
        <input type="text" id="search" placeholder="Rechercher un étudiant..." onkeyup="searchTable()">
        <table>
            <thead>
                <tr>
                    
                    <th>Nom</th>
                    <th>Prénom</th>
                    <th>Control N1</th>
                    <th>Control N2</th>
                    <th>Control N3</th>
                    <th>MOYEN</th>
                    <th>Operation</th>
                    
                </tr>
            </thead>
            <tbody id="tableBody">
                <tr class="fade">
                    
                    <td>Dupont</td>
                    <td>fale</td>
                    <td>19</td>
                    <td>10</td>
                    <td><input type="number" ></td>
                    <td></td>
                    <td>
                        <button><a href="updateNote.php">Modifier</a></button>
                        <button class="delete-btn">Moyen</button>
                    </td>
                </tr>
                <tr class="fade">
                    
                    <td>Dupont</td>
                    <td>nord</td>
                    <td>19</td>
                    <td>10</td>
                    <td><input type="number" ></td> 
                    <td></td>                   
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Moyen</button>
                    </td>
                </tr>
                <tr class="fade">
                    
                    <td>Dupont</td>
                    <td>lari</td>
                    <td>19</td>
                    <td>10</td>
                    <td>15</td>
                    <td></td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Moyen</button>
                    </td>
                </tr>
                <tr class="fade">
                   
                    <td>Dupont</td>
                    <td>joan</td>
                    <td>19</td>
                    <td>10</td>
                    <td>15</td>
                    <td></td>
                    <td>
                        <button>Modifier</button>
                        <button class="delete-btn">Moyen</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

</body>
</html>