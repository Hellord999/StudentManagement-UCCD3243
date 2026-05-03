<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Co-curricular Management') }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #1a3c5e;
            --accent: #e8a838;
            --surface: #f7f8fc;
            --border: #e2e8f4;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: linear-gradient(135deg, var(--primary) 0%, #254d7a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
        }

        .auth-card {
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
            border: none;
        }

        .auth-header {
            background: #fff;
            padding: 2.5rem 2rem 1rem;
            text-align: center;
        }

        .auth-brand {
            font-family: 'DM Serif Display', serif;
            color: var(--primary);
            font-size: 1.5rem;
            text-decoration: none;
            display: block;
            margin-bottom: 0.5rem;
        }

        .auth-brand span { color: var(--accent); }

        .form-label {
            font-weight: 600;
            font-size: 0.83rem;
            color: #6b7a99;
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }

        .form-control {
            border-radius: 8px;
            border: 1.5px solid var(--border);
            padding: 0.6rem 1rem;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26,60,94,0.1);
        }

        .btn-auth {
            background: var(--primary);
            color: white;
            font-weight: 600;
            padding: 0.7rem;
            border-radius: 8px;
            width: 100%;
            transition: all 0.2s;
            border: none;
        }

        .btn-auth:hover {
            background: #14304f;
            transform: translateY(-1px);
            color: white;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="auth-card mx-auto">
            <div class="auth-header">
                <a href="/" class="auth-brand">
                    <i class="bi bi-mortarboard-fill me-2" style="color:var(--accent)"></i>
                    Student <span>Management</span>
                </a>
            </div>
            <div class="p-4 p-md-5 pt-0">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>