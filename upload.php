
<?php
require_once "config/db.php";

$visitor_id = isset($_GET["visitor_id"]) ? (int)$_GET["visitor_id"] : 0;

$stmt = $conn->prepare(
    "SELECT id, name FROM visitors WHERE id = ? AND consent = 1"
);
$stmt->bind_param("i", $visitor_id);
$stmt->execute();

$result = $stmt->get_result();
$visitor = $result->fetch_assoc();
$stmt->close();

if (!$visitor) {
    die("Visitor not found. Please register first.");
}

$message = "";

if (isset($_POST["upload"])) {

    $upload_dir = "uploads/";

    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0755, true);
    }

    $allowed_types = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    $max_size = 5 * 1024 * 1024;
    $success = 0;
    $rejected = 0;

    if (
        isset($_FILES["photos"]) &&
        is_array($_FILES["photos"]["name"])
    ) {
        $total = count($_FILES["photos"]["name"]);

        for ($i = 0; $i < $total; $i++) {

            if ($_FILES["photos"]["error"][$i] !== UPLOAD_ERR_OK) {
                $rejected++;
                continue;
            }

            $tmp_name = $_FILES["photos"]["tmp_name"][$i];
            $size = $_FILES["photos"]["size"][$i];

            if (!is_uploaded_file($tmp_name) ||
                $size <= 0 ||
                $size > $max_size) {
                $rejected++;
                continue;
            }

            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($tmp_name);

            if (
                !isset($allowed_types[$mime]) ||
                getimagesize($tmp_name) === false
            ) {
                $rejected++;
                continue;
            }

            $extension = $allowed_types[$mime];
            $filename = bin2hex(random_bytes(16)) . "." . $extension;
            $destination = $upload_dir . $filename;

            if (move_uploaded_file($tmp_name, $destination)) {

                $sql = "INSERT INTO photos
                        (visitor_id, photo_name, photo_path, file_size)
                        VALUES (?, ?, ?, ?)";

                $photo_stmt = $conn->prepare($sql);

                $photo_stmt->bind_param(
                    "issi",
                    $visitor_id,
                    $filename,
                    $destination,
                    $size
                );

                if ($photo_stmt->execute()) {
                    $success++;
                } else {
                    unlink($destination);
                    $rejected++;
                }

                $photo_stmt->close();

            } else {
                $rejected++;
            }
        }
    }

    if ($success > 0) {
        $message = $success . " photo(s) uploaded successfully.";

        if ($rejected > 0) {
            $message .= " " . $rejected . " file(s) rejected.";
        }
    } else {
        $message = "No valid photos uploaded. " .
                   $rejected .
                   " file(s) rejected. Please select JPG, PNG or WEBP images under 5 MB.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Upload Your Photos</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #172554, #2563eb);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            background: white;
            width: 100%;
            max-width: 500px;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            text-align: center;
        }

        h1 {
            color: #172554;
            margin-bottom: 15px;
        }

        .welcome {
            color: #64748b;
            margin-bottom: 25px;
        }

        .upload-box {
            border: 2px dashed #93c5fd;
            background: #eff6ff;
            padding: 30px 15px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        input[type="file"] {
            width: 100%;
            margin-top: 15px;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #1d4ed8;
        }

        .message {
            background: #dcfce7;
            color: #166534;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .info {
            color: #64748b;
            font-size: 13px;
            margin-top: 20px;
            line-height: 1.6;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Upload Your Photos</h1>

        <p class="welcome">
            Welcome, <?php echo htmlspecialchars($visitor["name"]); ?>!
            Share your favourite memories.
        </p>

        <?php if ($message !== ""): ?>
            <div class="message">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form action="upload.php?visitor_id=<?php echo $visitor_id; ?>"
              method="POST"
              enctype="multipart/form-data">

            <div class="upload-box">

                <h3>Select Your Photos</h3>

                <input type="file"
                       name="photos[]"
                       accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                       multiple
                       required>

            </div>

            <button type="submit" name="upload">
                Upload Photos
            </button>

        </form>

        <p class="info">
            Supported formats: JPG, PNG and WEBP.<br>
            Maximum size: 5 MB per photo.
        </p>

    </div>

</body>
</html>