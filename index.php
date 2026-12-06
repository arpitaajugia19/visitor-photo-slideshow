
<?php
require_once "config/db.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Visitor Photo Slideshow</title>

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
            max-width: 450px;
            padding: 35px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        h1 {
            text-align: center;
            color: #172554;
            margin-bottom: 12px;
        }

        .description {
            text-align: center;
            color: #64748b;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 15px;
        }

        .consent {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            margin-bottom: 22px;
            font-size: 14px;
            color: #475569;
        }

        .consent input {
            margin-top: 3px;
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

        .footer {
            text-align: center;
            margin-top: 22px;
            color: #64748b;
            font-size: 13px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>Welcome!</h1>

        <p class="description">
            Share your memories with our Visitor Photo Slideshow.
        </p>

        <form action="register.php" method="POST">

            <label>Your Name</label>
            <input type="text"
                   name="name"
                   placeholder="Enter your full name"
                   maxlength="100"
                   required>

            <label>Email Address</label>
            <input type="email"
                   name="email"
                   placeholder="Enter your email address"
                   maxlength="150">

            <div class="consent">
                <input type="checkbox"
                       name="consent"
                       value="1"
                       required>

                <span>
                    I agree to have my uploaded photos displayed
                    publicly in the slideshow.
                </span>
            </div>

            <button type="submit">Continue</button>

        </form>

        <p class="footer">
            Visitor Photo Slideshow
        </p>

    </div>

</body>
</html>