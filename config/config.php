<?php 
    $env = parse_ini_file(
        __DIR__ . '/../.env',
        false,
        INI_SCANNER_RAW
    );
    
    if ($env === false) {
        die("Could not load .env file");
    }
    
    $serverhost = $env['DB_HOST'];
    $user = $env['DB_USER'];
    $db_name = 'kraya_db';
    $password = $env['DB_PASSWORD'];

    try {
        $pdo = new PDO(
            "mysql:host=$serverhost;dbname=$db_name;charset=utf8mb4",
            $user,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
            ]
        );
        echo "database connected succesffuly";
    } catch (PDOException $e) {
        echo "database failed to connect" . $e -> getMessage();
    }
?>