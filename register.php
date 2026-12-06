
<?php
require_once "config/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $consent = isset($_POST["consent"]) ? 1 : 0;

    // Convert empty email into NULL
    if ($email === "") {
        $email = null;
    }

    if ($name === "" || $consent !== 1) {
        die("Please enter your name and give consent.");
    }

    if ($email !== null && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please enter a valid email address.");
    }

    $visitor_id = 0;

    if ($email !== null) {
        $check = $conn->prepare("SELECT id FROM visitors WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $result = $check->get_result();
        $existing = $result->fetch_assoc();
        $check->close();

        if ($existing) {
            $visitor_id = (int)$existing["id"];

            $update = $conn->prepare(
                "UPDATE visitors SET name = ?, consent = 1 WHERE id = ?"
            );
            $update->bind_param("si", $name, $visitor_id);
            $update->execute();
            $update->close();
        }
    }

    if ($visitor_id === 0) {
        $insert = $conn->prepare(
            "INSERT INTO visitors (name, email, consent) VALUES (?, ?, 1)"
        );
        $insert->bind_param("ss", $name, $email);

        if ($insert->execute()) {
            $visitor_id = $conn->insert_id;
        } else {
            die("Registration failed. Please try again.");
        }

        $insert->close();
    }

    header("Location: upload.php?visitor_id=" . $visitor_id);
    exit;

} else {
    echo "Invalid request.";
}
?>