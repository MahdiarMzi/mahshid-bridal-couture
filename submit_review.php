<?php
$host = "localhost";
$user = "your_database_user";
$pass = "your_database_password";
$db   = "your_database_name";


try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name    = htmlspecialchars(trim($_POST['name']));
        $email   = htmlspecialchars(trim($_POST['email']));
        $phone   = htmlspecialchars(trim($_POST['phone']));
        $service = htmlspecialchars(trim($_POST['service']));
        $rating  = intval($_POST['rating']);
        $message = htmlspecialchars(trim($_POST['message']));

        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: index.php?error=invalid_email#reviews");
    exit;
}

if (!preg_match('/^[0-9]{10}$/', $phone)) {
    header("Location: index.php?error=invalid_phone#reviews");
    exit;
}

        $stmt = $conn->prepare("INSERT INTO reviews (name, email, phone, service, rating, message) 
                                VALUES (:name, :email, :phone, :service, :rating, :message)");
        $stmt->execute([
            ':name'    => $name,
            ':email'   => $email,
            ':phone'   => $phone,
            ':service' => $service,
            ':rating'  => $rating,
            ':message' => $message
        ]);

        header("Location: index.php#reviews");
        exit;
    }
} catch (PDOException $e) {
    echo "Database Error: " . $e->getMessage();
}
?>
