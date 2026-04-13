<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>TP5 - Ahmed Salem - Full Stack Ansible</title>
    <style>
        body { font-family: 'Arial', sans-serif; background: #f4f7f6; text-align: center; padding: 50px; }
        .card { background: white; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); display: inline-block; }
        h1 { color: #2c3e50; }
        .db-info { color: #27ae60; font-weight: bold; font-size: 1.2em; }
        table { margin: 20px auto; border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        th { background-color: #3498db; color: white; }
    </style>
</head>
<body>
    <div class="card">
        <h1>🚀 Déploiement Ahmed Salem</h1>
        
        <?php
        $db_host = "172.20.10.2"; // IP de votre machine DB
        $db_user = "admin_user";
        $db_pass = "password123";
        $db_name = "ma_super_db";

        $conn = new mysqli($db_host, $db_user, $db_pass, $db_name);

        if ($conn->connect_error) {
            echo "<p style='color:red;'>❌ Erreur de connexion : " . $conn->connect_error . "</p>";
        } else {
            echo "<p class='db-info'>✅ Connecté avec succès à la base de données distante !</p>";

            // 1. Créer une table si elle n'existe pas
            $conn->query("CREATE TABLE IF NOT EXISTS logs (id INT AUTO_INCREMENT PRIMARY KEY, message VARCHAR(255), date_access DATETIME)");

            // 2. Insérer une donnée de test
            $msg = "Accès depuis le serveur Web " . $_SERVER['SERVER_ADDR'];
            $conn->query("INSERT INTO logs (message, date_access) VALUES ('$msg', NOW())");

            // 3. Récupérer les données
            $result = $conn->query("SELECT * FROM logs ORDER BY id DESC LIMIT 5");

            echo "<h3>Derniers accès stockés en DB :</h3>";
            echo "<table><tr><th>ID</th><th>Message</th><th>Date</th></tr>";
            while($row = $result->fetch_assoc()) {
                echo "<tr><td>".$row["id"]."</td><td>".$row["message"]."</td><td>".$row["date_access"]."</td></tr>";
            }
            echo "</table>";
        }
        ?>
    </div>
</body>
</html>
