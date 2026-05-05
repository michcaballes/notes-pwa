<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Notes App</title>

    <!-- Fixed CDNs -->
    <link href="https://cdn.jsdelivr.net" rel="stylesheet">
    <link href="https://fonts.googleapis.com" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #7b7e87; 
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
            padding: 20px;
        }

        .glass {
            width: 100%;
            max-width: 400px;
            padding: 40px 30px;
            border-radius: 24px;
            background: rgba(255, 255, 255, 0.2); 
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
        }

        h2 {
            font-weight: 700;
            color: #141313;
            text-align: center;
            margin-bottom: 30px;
            letter-spacing: -0.5px;
        }

        /* Label stays above the input */
        .form-label {
            display: block; /* Ensures it stays on its own line */
            font-size: 0.85rem;
            font-weight: 600;
            color: #141313;
            margin-bottom: 8px;
            text-align: left;
            max-width: 100px; /* Aligns text to the start of the box */
        }

        .form-control {
            width: 100%; /* Forces input to match the box width */
            background: rgba(255, 255, 255, 0.3); 
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 12px;
            padding: 12px 16px;
            color: #000;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.45);
            box-shadow: none;
            outline: none;
        }

        .btn-action {
            background-color: #141313;
            color: #ffffff;
            border: none;
            border-radius: 12px;
            padding: 14px;
            font-weight: 600;
            width: 100%; /* Aligns button with inputs */
            margin-top: 10px;
            transition: all 0.3s ease;
        }

        .btn-action:hover {
            background-color: #000;
            transform: translateY(-2px);
        }

        .footer-link {
            text-align: center;
            margin-top: 25px;
        }

        .footer-link a {
            color: #141313;
            text-decoration: none;
            font-weight: 700;
        }
    </style>
</head>
<body>

<div class="glass">
    <h2>Welcome Back</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label class="form-label">Email Address</label>
            <input style="max-width: 90%;"type="email" name="email" class="form-control"required>
        </div>

        <div class="mb-4">
            <label class="form-label">Password</label>
            <input style="max-width: 90%;" type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn-action">Login</button>

        <div class="footer-link">
            <a href="{{ route('register') }}">Create an account</a>
        </div>
    </form>
</div>

</body>
</html>
