<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background-color: #7b7e87; 
            display: flex;
            justify-content: center;
            align-items: center; /* Centered for login/reg */
            padding: 20px;
        }

        .glass {
            width: 100%;
            max-width: 420px;
            padding: 30px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px rgba(0,0,0,.2);
        }

        .header h4 {
            font-weight: 600;
            color: #141313;
            text-align: center;
            margin-bottom: 25px;
        }

        /* Matches your dashboard input styles */
        .form-control {
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: #070707;
            padding: 12px;
        }

        .form-control::placeholder {
            color: rgba(0, 0, 0, 0.5);
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.25);
            box-shadow: none;
            border: 1px solid rgba(255, 255, 255, 0.4);
            color: #000;
        }

        label {
            font-size: 0.85rem;
            font-weight: 500;
            color: #141313;
            margin-bottom: 5px;
        }

        .btn-primary {
            background-color: #141313; /* Darker tone for contrast */
            border: none;
            padding: 12px;
            font-weight: 600;
            border-radius: 10px;
        }

        .btn-primary:hover {
            background-color: #333;
        }

        .footer-link {
            text-align: center;
            margin-top: 20px;
            font-size: 0.85rem;
        }

        .footer-link a {
            color: #141313;
            text-decoration: none;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="glass">
    <div class="header">
        <h4>Create Account</h4>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="mb-3">
            <label for="name">Full Name</label>
            <input id="name" type="text" name="name" class="form-control" required autofocus>
        </div>

        <div class="mb-3">
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control" required>
        </div>

        <div class="mb-4">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Register</button>
    </form>

    <div class="footer-link">
        Already have an account? <a href="{{ route('login') }}">Login</a>
    </div>
</div>

</body>
</html>