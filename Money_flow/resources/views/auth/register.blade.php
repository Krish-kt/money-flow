<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        /* General Reset */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color:rgb(138, 138, 138); /* Dark background */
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

        /* Register Heading */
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

        <h2>Register</h2>

        @if (session('success'))
            <p style="color:green;">{{ session('success') }}</p>
        @endif

        <form method="POST" action="{{ route('register.perform') }}">
            @csrf
            <input type="text" name="name" placeholder="Name" value="{{ old('name') }}">
            @error('name') <div class="error">{{ $message }}</div> @enderror

            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}">
            @error('email') <div class="error">{{ $message }}</div> @enderror

            <input type="password" name="password" placeholder="Password">
            @error('password') <div class="error">{{ $message }}</div> @enderror

            <input type="password" name="password_confirmation" placeholder="Confirm Password">

            <button type="submit">REGISTER</button>
        </form>
    </div>
</body>
</html>
