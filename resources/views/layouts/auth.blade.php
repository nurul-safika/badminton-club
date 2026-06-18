<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Badminton Club')</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #0f0f0f;
            color: #e0e0e0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card {
            background: #1a1a2e;
            border: 1px solid rgba(255, 255, 255, 0.05);
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6);
            color: #e0e0e0;
            width: 100%;
        }

        .card .card-body {
            padding: 40px;
        }

        .text-gradient {
            background: linear-gradient(135deg, #00b894, #00cec9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-control {
            background: #12121e;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            padding: 12px 16px;
            color: #e0e0e0;
            transition: border 0.3s;
        }

        .form-control:focus {
            background: #12121e;
            border-color: #00b894;
            box-shadow: 0 0 0 3px rgba(0, 184, 148, 0.15);
            color: #e0e0e0;
        }

        .form-control::placeholder {
            color: #666;
        }

        .form-label {
            font-weight: 500;
            color: #ccc;
            font-size: 0.9rem;
        }

        .btn-primary {
            background: linear-gradient(135deg, #00b894, #00cec9);
            border: none;
            color: #fff;
            font-weight: 500;
            padding: 12px 24px;
            border-radius: 50px;
            transition: all 0.3s;
        }

        .btn-primary:hover {
            transform: scale(1.02);
            box-shadow: 0 8px 25px rgba(0, 184, 148, 0.3);
            color: #fff;
        }

        .form-check-input:checked {
            background-color: #00b894;
            border-color: #00b894;
        }

        a.text-gradient:hover {
            color: #00cec9;
            text-decoration: underline;
        }

        .invalid-feedback {
            color: #e74c6f;
        }
    </style>
</head>
<body>
    <div class="container">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>