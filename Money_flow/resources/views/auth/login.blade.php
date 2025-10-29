<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #121212; /* Dark background */
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        /* Form Card */
        .card {
            background: #1e1e1e; /* Darker card background */
            padding: 2rem;
            border-radius: 8px;
            width: 350px;
            text-align: center;
            color: #fff;
        }

        /* Money Flow Heading */
        .brand {
            font-size: 32px;
            font-weight: bold;
            color: #e50914; /* Red Netflix-style text */
            margin-bottom: 15px;
        }

        /* Login Heading */
        h2 {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        /* Input Fields */
        input {
            display: block;
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #444;
            border-radius: 5px;
            background: #2c2c2c;
            color: #fff;
        }

        /* Button */
        button {
            width: 100%;
            padding: 12px;
            background: #e50914; /* Red Netflix-style button */
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            margin-top: 15px;
            transition: 0.3s ease;
        }

        button:hover {
            background: #b20710;
        }

        /* Error Messages */
        .error {
            color: #ff4d4d;
            font-size: 0.9rem;
        }

        /* Success Messages */
        .success {
            color: #4CAF50;
            font-size: 0.9rem;
            margin-bottom: 10px;
        }

        /* Responsive Design */
        @media (max-width: 400px) {
            .card {
                width: 90%;
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>

<div class="card">
    <!-- Brand Name -->
    <div class="brand">Money Flow</div>

    <h2>Login</h2>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.perform') }}">
        @csrf

        <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required autofocus>
        <input type="password" name="password" placeholder="Password" required>

        <button type="submit">LOG IN</button>
    </form>
</div>

</body>
</html>
