
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Ramos') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'DM Sans', sans-serif;
            background: #f5f6fb;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px 15px;
        }

        .auth-wrapper {
            width: 100%;
            max-width: 440px;
        }

        .auth-brand {
            text-align: center;
            margin-bottom: 28px;
        }

        .auth-brand a {
            font-size: 27px;
            font-weight: 800;
            color: #172033;
            text-decoration: none;
            letter-spacing: -1.5px;
        }

        .auth-brand span {
            color: #6257e8;
        }

        .auth-card {
            background: #fff;
            padding: 38px;
            border-radius: 20px;
            border: 1px solid #edf0f5;
            box-shadow: 0 15px 45px rgba(20,30,60,.07);
        }

        .auth-card input:not([type="checkbox"]) {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #dfe3ec;
            border-radius: 9px;
            outline: none;
            margin-top: 7px;
        }

        .auth-card input:focus {
            border-color: #6257e8;
            box-shadow: 0 0 0 3px rgba(98,87,232,.1);
        }

        .auth-card label {
            font-size: 14px;
            font-weight: 600;
            color: #344054;
        }

        .auth-card button[type="submit"] {
            background: #172033;
            color: white;
            border: none;
            border-radius: 9px;
            padding: 11px 22px;
            font-weight: 700;
        }

        .auth-card button[type="submit"]:hover {
            background: #6257e8;
        }

        .auth-card a {
            color: #6257e8;
        }

        .auth-footer {
            text-align: center;
            color: #8790a2;
            font-size: 13px;
            margin-top: 24px;
        }

        @media(max-width: 480px) {
            .auth-card {
                padding: 25px 20px;
            }
        }
    </style>
</head>

<body>
    <div class="auth-wrapper">

        <div class="auth-brand">
            <a href="/">
                Ramos
            </a>
            <p class="text-secondary small mt-2 mb-0">
                Welcome back to your portfolio
            </p>
        </div>

        <div class="auth-card">
            {{ $slot }}
        </div>

        <div class="auth-footer">
            © {{ date('Y') }} Ramos Rambalangi
            <br>
            Designed & built with Laravel ♥
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
