<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 45%, #4338ca 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(10, 10, 30, 0.25);
        }

        .form-title {
            font-size: 1.6rem;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .form-label {
            color: #ddd6fe;
            font-size: 0.9rem;
        }

        .form-control {
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.10);
            color: #ffffff;
            border-radius: 14px;
            padding: 12px;
        }

        .form-control::placeholder {
            color: #d8b4fe;
        }

        .form-control:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: #c084fc;
            box-shadow: 0 0 0 0.2rem rgba(192, 132, 252, 0.18);
            color: #ffffff;
        }

        .btn-custom {
            background: linear-gradient(90deg, #a855f7, #7c3aed);
            border: none;
            border-radius: 999px;
            font-weight: 600;
            padding: 10px;
            color: white;
        }

        .btn-custom:hover {
            background: linear-gradient(90deg, #9333ea, #6d28d9);
            color: white;
        }

        .link {
            color: #c4b5fd;
            text-decoration: none;
        }

        .link:hover {
            color: #ffffff;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #fff;
        }

        .alert-success {
            background: rgba(25, 135, 84, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #fff;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="col-md-5 mx-auto glass-card p-4">

        <h2 class="form-title text-center">Entrar</h2>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert alert-danger rounded-4">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert alert-success rounded-4">
                <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form method="post" action="/autenticar">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">E-mail</label>
                <input type="email" name="email" class="form-control" placeholder="seu@email.com">
            </div>

            <div class="mb-3">
                <label class="form-label">Senha</label>
                <input type="password" name="senha" class="form-control" placeholder="••••••••">
            </div>

            <button class="btn btn-custom w-100 mt-2">
                Entrar
            </button>
        </form>

        <div class="text-center mt-3">
            <a href="/cadastro" class="link">Criar conta</a>
        </div>

    </div>
</div>

</body>
</html>