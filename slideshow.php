
<?php
require_once "config/db.php";

$sql = "SELECT photos.photo_path, visitors.name
        FROM photos
        INNER JOIN visitors
        ON photos.visitor_id = visitors.id
        WHERE visitors.consent = 1
        ORDER BY photos.uploaded_at DESC";

$result = $conn->query($sql);
$photos = [];

while ($row = $result->fetch_assoc()) {
    $photos[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Visitor Photo Gallery</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #0f172a;
            color: white;
            font-family: Arial, sans-serif;
            min-height: 100vh;
            overflow: hidden;
        }

        header {
            text-align: center;
            padding: 25px;
        }

        header h1 {
            font-size: 32px;
            color: #93c5fd;
        }

        header p {
            color: #cbd5e1;
            margin-top: 8px;
        }

        .gallery {
            height: calc(100vh - 150px);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 15px;
        }

        #photo {
            max-width: 90%;
            max-height: 65vh;
            object-fit: contain;
            border-radius: 15px;
            box-shadow: 0 10px 35px rgba(0,0,0,0.5);
        }

        #visitorName {
            font-size: 23px;
            margin-top: 20px;
            color: #bfdbfe;
        }

        #counter {
            color: #94a3b8;
            margin-top: 10px;
            font-size: 14px;
        }

        .empty {
            text-align: center;
            color: #cbd5e1;
        }

        .empty h2 {
            margin-bottom: 12px;
        }

        button {
            margin-top: 20px;
            padding: 11px 22px;
            background: #2563eb;
            border: none;
            color: white;
            border-radius: 8px;
            cursor: pointer;
            font-size: 15px;
        }

        button:hover {
            background: #1d4ed8;
        }

        footer {
            position: fixed;
            bottom: 12px;
            width: 100%;
            text-align: center;
            color: #64748b;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <header>
        <h1>Visitor Photo Gallery</h1>
        <p>Celebrating memories together</p>
    </header>

    <div class="gallery">

        <?php if (count($photos) > 0): ?>

            <img id="photo" src="" alt="Visitor uploaded photo">

            <p id="visitorName"></p>

            <p id="counter"></p>

            <button onclick="toggleFullscreen()">
                Full Screen
            </button>

        <?php else: ?>

            <div class="empty">
                <h2>No Photos Available</h2>
                <p>Visitor photos will appear here after upload.</p>
            </div>

        <?php endif; ?>

    </div>

    <footer>
        Visitor Photo Slideshow System
    </footer>

    <?php if (count($photos) > 0): ?>

    <script>
        const photos = <?php
            echo json_encode(
                $photos,
                JSON_HEX_TAG | JSON_HEX_APOS |
                JSON_HEX_QUOT | JSON_HEX_AMP
            );
        ?>;

        let currentIndex = 0;

        function showPhoto() {

            const photo = document.getElementById("photo");
            const visitorName = document.getElementById("visitorName");
            const counter = document.getElementById("counter");

            photo.src = photos[currentIndex].photo_path;

            visitorName.textContent =
                "Shared by: " + photos[currentIndex].name;

            counter.textContent =
                "Photo " + (currentIndex + 1) +
                " of " + photos.length;

            currentIndex = (currentIndex + 1) % photos.length;
        }

        function toggleFullscreen() {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen();
            } else {
                document.exitFullscreen();
            }
        }

        showPhoto();

        setInterval(showPhoto, 5000);

        // Refresh the photo list every 30 seconds
        setTimeout(function() {
            location.reload();
        }, 30000);
    </script>

    <?php endif; ?>

</body>
</html>