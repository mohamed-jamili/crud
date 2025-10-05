<!DOCTYPE html><html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page de Connexion</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #1E90FF;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.3);
            text-align: center;
            transition: transform 0.3s ease;
        }
        .login-container:hover {
            transform: scale(1.05);
        }
        input {
            width: 80%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
            display: block;
            margin-left: auto;
            margin-right: auto;
        }
        button {
            background-color: #000;
            color: white;
            border: none;
            padding: 10px 15px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease;
        }
        button:hover {
            background-color: #333;
        }
        .error {
            color: red;
            margin-top: 10px;
            display: none;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Connexion</h2>
        <input type="text" id="login" placeholder="Login">
        <input type="password" id="password" placeholder="Mot de passe">
        <button onclick="verifierLogin()">Login</button>
        <p class="error" id="error-message">Identifiants incorrects</p>
    </div>
    <script>
        function verifierLogin() {
            const login = document.getElementById("login").value;
            const password = document.getElementById("password").value;
            const errorMessage = document.getElementById("error-message");if (login === "admin" && password === "123") {
            alert("Connexion réussie !");
            window.location.href = "menuAdmin.php";
        } else {
            errorMessage.style.display = "block";
        }
    }
</script>

</body>
</html>