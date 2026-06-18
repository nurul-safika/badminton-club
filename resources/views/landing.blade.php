<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PB Garuda Muda - Badminton Club</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Font Poppins -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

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
            position: relative;
            overflow: hidden;
        }

        /* Efek background animasi */
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 50%, rgba(0, 184, 148, 0.08) 0%, transparent 50%),
                        radial-gradient(circle at 70% 80%, rgba(0, 206, 201, 0.06) 0%, transparent 50%);
            animation: rotateBackground 30s linear infinite;
            z-index: 0;
        }

        @keyframes rotateBackground {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .landing-container {
            position: relative;
            z-index: 1;
            text-align: center;
            padding: 20px;
            max-width: 800px;
            width: 100%;
        }

        .logo-icon {
            font-size: 5rem;
            background: linear-gradient(135deg, #00b894, #00cec9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 10px;
        }

        .brand-title {
            font-size: 3rem;
            font-weight: 800;
            background: linear-gradient(135deg, #00b894, #00cec9);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: 2px;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            font-size: 1.2rem;
            color: #aaa;
            font-weight: 300;
            margin-bottom: 30px;
        }

        .description {
            font-size: 1.1rem;
            color: #ccc;
            line-height: 1.8;
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-group-custom {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-custom {
            padding: 14px 48px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            border: none;
            min-width: 180px;
            justify-content: center;
        }

        .btn-login {
            background: linear-gradient(135deg, #00b894, #00cec9);
            color: #fff;
            box-shadow: 0 8px 25px rgba(0, 184, 148, 0.3);
        }

        .btn-login:hover {
            transform: scale(1.05);
            box-shadow: 0 12px 35px rgba(0, 184, 148, 0.5);
            color: #fff;
        }

        .btn-register {
            background: transparent;
            color: #00b894;
            border: 2px solid #00b894;
        }

        .btn-register:hover {
            background: rgba(0, 184, 148, 0.1);
            transform: scale(1.05);
            color: #00b894;
        }

        .footer-landing {
            margin-top: 50px;
            color: #666;
            font-size: 0.9rem;
        }

        .footer-landing a {
            color: #00b894;
            text-decoration: none;
        }

        .footer-landing a:hover {
            text-decoration: underline;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .brand-title {
                font-size: 2.2rem;
            }
            .btn-custom {
                min-width: 140px;
                padding: 12px 24px;
                font-size: 1rem;
            }
            .btn-group-custom {
                gap: 12px;
            }
            .description {
                font-size: 1rem;
                padding: 0 10px;
            }
        }
    </style>
</head>
<body>
    <div class="landing-container">
        <div class="logo-icon">
            <i class="fas fa-shuttlecock"></i>
        </div>
        <h1 class="brand-title">PB Garuda Muda</h1>
        <p class="brand-subtitle">Badminton Club Management System</p>

        <p class="description">
            Kelola anggota, pelatih, jadwal latihan, absensi, turnamen, dan prestasi<br>
            dengan mudah dan modern.
        </p>

        <div class="btn-group-custom">
            <a href="{{ route('login') }}" class="btn-custom btn-login">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
            <a href="{{ route('register') }}" class="btn-custom btn-register">
                <i class="fas fa-user-plus"></i> Register
            </a>
        </div>

        <div class="footer-landing">
            &copy; 2026 <a href="#">PB Garuda Muda</a> - All rights reserved.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>