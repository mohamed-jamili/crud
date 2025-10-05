<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Accueil - Gestion des Stagiaires</title>
  <style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: linear-gradient(135deg, #4facfe, #00f2fe);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100vh;
      animation: fadeIn 1.5s ease;
    }

    h1 {
      color: white;
      margin-bottom: 40px;
      font-size: 2.5em;
    }

    .button-container {
      display: flex;
      gap: 20px;
    }

    .btn {
      background-color: white;
      border: none;
      padding: 15px 30px;
      font-size: 1em;
      border-radius: 8px;
      cursor: pointer;
      transition: transform 0.3s, background-color 0.3s;
    }

    .btn:hover {
      transform: scale(1.1);
      background-color: #e0f7fa;
    }

    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-20px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <h1>Bienvenue sur l'application des Stagiaires</h1>

  <div class="button-container">
  <button class="btn" ><a href="logAdmin.php" >Administration</a></button>
  <button class="btn" ><a href="logProf.php" >Professeur</a></button>
  <button class="btn" ><a href="loginStagiaire.php" >Stagiare</a></button>
  </div>

  <script>
    function redirect(role) {
      alert("Redirection vers la page " + role);
      // Ici tu peux remplacer par : window.location.href = role + ".html";
    }
  </script>

</body>
</html>