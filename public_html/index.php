<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Stos LEMP - Kacper Kot</title>
    <style>
        body { font-family: system-ui, sans-serif; background-color: #f4f4f9; display: flex; justify-content: center; padding: 50px; }
        .card { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); width: 100%; max-width: 500px; }
        h1 { color: #333; font-size: 24px; margin-top: 0; }
        .success { color: #155724; background-color: #d4edda; padding: 10px; border-radius: 5px; border: 1px solid #c3e6cb; }
        .error { color: #721c24; background-color: #f8d7da; padding: 10px; border-radius: 5px; border: 1px solid #f5c6cb; }
        ul { background: #f8f9fa; padding: 15px 15px 15px 35px; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Weryfikacja Środowiska</h1>
        <?php
        // Odczytanie hasła z pliku zamontowanego przez Docker Secrets
        $secret_file = '/run/secrets/mysql_root_secret';
        $db_password = trim(file_get_contents($secret_file));
        
        // Parametry połączenia z kontenerem bazy danych
        $db_host = 'mysql_db';
        $db_user = 'root';

        // Inicjalizacja połączenia obiektowego MySQLi
        $conn = new mysqli($db_host, $db_user, $db_password);

        if ($conn->connect_error) {
            echo "<div class='error'><strong>Błąd krytyczny:</strong> Nie można połączyć z bazą MySQL. (" . $conn->connect_error . ")</div>";
        } else {
            echo "<div class='success'><strong>Połączono pomyślnie!</strong> Silnik PHP widzi bazę MySQL.</div>";
            
            // Pobranie listy baz danych
            $result = $conn->query("SHOW DATABASES");
            if ($result->num_rows > 0) {
                echo "<h3>Wykryte bazy danych:</h3><ul>";
                while($row = $result->fetch_assoc()) {
                    echo "<li>" . htmlspecialchars($row['Database']) . "</li>";
                }
                echo "</ul>";
            }
            $conn->close();
        }
        ?>
    </div>
</body>
</html>