<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Account Password</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }
        .email-container {
            max-width: 600px;
            margin: auto;
            background: #ffffff;
            padding: 20px 25px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        h2 {
            color: #2c3e50;
        }
        .password-box {
            background: #eef2f7;
            padding: 12px;
            border-radius: 6px;
            font-size: 18px;
            font-weight: bold;
            text-align: center;
            margin: 10px 0;
        }
        p {
            font-size: 15px;
            line-height: 1.6;
        }
    </style>
</head>

<body>

    <div class="email-container">

        <h2>Hello {{ $Admin->name }},</h2>

        <p>Your account has been successfully created.</p>

        <p>Your temporary password is:</p>

        <div class="password-box">
            {{ $randomPassword }}
        </div>

        <p>
            Please <strong>log in immediately</strong> and change your password for security.
        </p>

        <p>If you did not request this account, please contact support.</p>

        <p>
            Regards,<br>
            <strong>Your Application Team</strong>
        </p>

    </div>

</body>
</html>
