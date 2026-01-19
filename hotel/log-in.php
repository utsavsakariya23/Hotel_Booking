<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&display=swap');

        body {
            background-color: #F5EFE6;
        }

        .signin-form {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            max-width: 400px;
            border: 2px solid #B29C7E;
            margin: 100px auto;
            text-align: center;
        }

        .form-title {
            font-weight: bold;
            font-size: 22px;
            color: #B29C7E;
            margin-bottom: 20px;
            font-family: 'Playfair Display', serif;
        }

        label {
            font-weight: bold;
            color: #6D5D4B;
            font-family: 'Playfair Display', serif;
            font-size: 14px;
            text-align: left;
            display: block;
        }

        input {
            border-radius: 5px;
            border: 1px solid #ddd;
            padding: 10px;
            width: 100%;
            font-size: 14px;
            margin-bottom: 15px;
        }

        .btn-signin {
            background-color: #B29C7E;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            transition: all 0.3s ease;
            margin-top: 10px;
        }

        .btn-signin:hover {
            background-color: #9E8669;
        }

        .btn-back {
            background-color: #B29C7E;
            color: white;
            font-size: 16px;
            font-weight: bold;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            display: block;
            margin: 20px auto;
            text-align: center;
            text-decoration: none;
            width: 200px;
            transition: all 0.3s ease;
        }

        .btn-back:hover {
            background-color: #9E8669;
        }
    </style>
</head>

<body>

    <div class="signin-form">
        <div class="form-title">Sign In</div>

        <form action="dashboard.php" method="POST">
            <!-- Email -->
            <label>Email :</label>
            <input type="email" class="form-control" placeholder="Enter your email" required>

            <!-- Password -->
            <label>Password :</label>
            <input type="password" class="form-control" placeholder="Enter your password" required>

            <!-- Sign In Button -->
            <button type="submit" class="btn-signin">SIGN IN</button>
        </form>

        <!-- Back to Home Button -->
        <a href="homepage.php" class="btn-back">BACK TO HOME</a>
    </div>

</body>

</html>