<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Feed</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 45%, #4338ca 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #f8fafc;
            min-height: 100vh;
        }

        .navbar-custom {
            background: rgba(17, 24, 39, 0.35);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: sticky;
            top: 0;
            z-index: 1030;
        }

        .brand-logo {
            font-size: 1.3rem;
            letter-spacing: 0.5px;
            color: #ffffff !important;
        }

        .welcome-text {
            font-size: 0.95rem;
            font-weight: 500;
            color: #e9d5ff;
        }

        .btn-rounded {
            border-radius: 999px;
            font-weight: 600;
            padding: 8px 18px;
        }

        .main-layout {
            max-width: 1400px;
            margin: 0 auto;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 22px;
            box-shadow: 0 10px 30px rgba(10, 10, 30, 0.25);
        }

        .sidebar,
        .right-panel {
            position: sticky;
            top: 95px;
        }

        .sidebar .nav-link {
            color: #e9d5ff;
            border-radius: 14px;
            padding: 12px 14px;
            font-weight: 500;
            transition: 0.2s ease;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: rgba(255, 255, 255, 0.12);
            color: #ffffff;
        }

        .sidebar-title,
        .right-title {
            font-size: 1rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 16px;
        }

        .section-title {
            font-size: 1.7rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 20px;
        }

        .section-subtitle {
            color: #ddd6fe;
            font-size: 0.95rem;
            margin-top: -10px;
            margin-bottom: 24px;
        }

        .post-form-card {
            overflow: hidden;
        }

        .post-form-header {
            padding: 18px 22px 0;
        }

        .post-form-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #ffffff;
        }

        .post-form-subtitle {
            font-size: 0.92rem;
            color: #ddd6fe;
            margin-top: 4px;
        }

        .post-form textarea {
            background: rgba(255, 255, 255, 0.10);
            border: 1px solid rgba(255, 255, 255, 0.10);
            color: #ffffff;
            border-radius: 18px;
            resize: none;
            padding: 16px;
            transition: all 0.2s ease-in-out;
        }

        .post-form textarea::placeholder {
            color: #d8b4fe;
        }

        .post-form textarea:focus {
            background: rgba(255, 255, 255, 0.12);
            border-color: #c084fc;
            box-shadow: 0 0 0 0.2rem rgba(192, 132, 252, 0.18);
            color: #ffffff;
        }

        .btn-publish {
            background: linear-gradient(90deg, #a855f7, #7c3aed);
            border: none;
            color: white;
        }

        .btn-publish:hover {
            background: linear-gradient(90deg, #9333ea, #6d28d9);
            color: white;
        }

        .post-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .post-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 14px 34px rgba(10, 10, 30, 0.30);
        }

        .post-author a {
            color: #ffffff;
            font-size: 1rem;
        }

        .post-author a:hover {
            color: #e9d5ff;
        }

        .post-date {
            font-size: 0.85rem;
            color: #d8b4fe;
        }

        .post-text {
            font-size: 1rem;
            line-height: 1.7;
            color: #f5f3ff;
            white-space: pre-line;
        }

        .divider-soft {
            border-top: 1px solid rgba(255, 255, 255, 0.10);
        }

        .like-badge {
            background: rgba(255, 255, 255, 0.10);
            color: #f3e8ff;
            border-radius: 999px;
            padding: 7px 12px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .btn-like {
            border-radius: 999px;
            font-weight: 600;
            border: 1px solid rgba(216, 180, 254, 0.5);
            color: #f3e8ff;
            background: transparent;
        }

        .btn-like:hover {
            background: rgba(168, 85, 247, 0.18);
            color: #ffffff;
            border-color: #c084fc;
        }

        .btn-liked {
            border-radius: 999px;
            font-weight: 600;
            background: #9356f4;
            color: #ffffff;
            border: 1px solid #5b21b6;
            box-shadow: 0 4px 12px rgba(91, 33, 182, 0.35);
        }

        .btn-liked:hover {
            background: #4c1d95;
            color: #ffffff;
            border-color: #4c1d95;
        }

        .btn-delete {
            border-radius: 999px;
            font-weight: 600;
        }

        .profile-mini {
            text-align: center;
        }

        .profile-avatar {
            width: 76px;
            height: 76px;
            border-radius: 50%;
            background: linear-gradient(135deg, #c084fc, #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            margin: 0 auto 14px;
            overflow: hidden;
        }

        .profile-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .profile-name {
            font-weight: 700;
            color: #ffffff;
        }

        .profile-bio {
            color: #ddd6fe;
            font-size: 0.92rem;
        }

        .mini-box {
            padding: 16px;
            border-radius: 18px;
            background: rgba(255, 255, 255, 0.06);
        }

        .mini-text {
            color: #ede9fe;
            font-size: 0.94rem;
            margin-bottom: 0;
        }

        .trend-item {
            color: #ede9fe;
            font-size: 0.93rem;
            padding: 8px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .trend-item:last-child {
            border-bottom: none;
        }

        .alert-danger,
        .alert-success {
            border: 1px solid rgba(255, 255, 255, 0.12);
            color: #fff;
            border-radius: 18px;
        }

        .alert-danger {
            background: rgba(220, 53, 69, 0.16);
        }

        .alert-success {
            background: rgba(25, 135, 84, 0.16);
        }

        .post-user-box {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .post-avatar {
            width: 52px;
            height: 52px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            border: 2px solid rgba(255, 255, 255, 0.16);
            background: linear-gradient(135deg, #c084fc, #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: #fff;
            font-size: 1.1rem;
        }

        .post-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        @media (max-width: 991.98px) {
            .sidebar,
            .right-panel {
                position: static;
                top: auto;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4 shadow-sm">
    <div class="container-fluid px-4">
        <a class="navbar-brand fw-bold brand-logo" href="/feed">EchoSpace</a>

        <div class="d-flex align-items-center gap-3">
            <span class="welcome-text">
                Olá, <?= esc(session()->get('usuario_nome')) ?>
            </span>

            <a href="/logout" class="btn btn-light btn-sm btn-rounded">Sair</a>
        </div>
    </div>
</nav>

<div class="container-fluid px-4 pb-4 main-layout">
    <div class="row g-4">

        <div class="col-lg-3">
            <div class="sidebar glass-card p-4">
                <div class="sidebar-title">Navegação</div>

                <div class="nav flex-column gap-2">
                    <a href="/feed" class="nav-link active">🏠 Início</a>
                    <a href="/perfil/<?= session()->get('usuario_id') ?>" class="nav-link">👤 Meu perfil</a>
                </div>

                <div class="mt-4">
                    <a href="#novo-post" class="btn btn-publish btn-rounded w-100">
                        + Novo post
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <h2 class="section-title">Seu feed</h2>
            <p class="section-subtitle">Compartilhe pensamentos, momentos e pequenas histórias do seu dia.</p>

            <?php if(session()->getFlashdata('error')): ?>
                <div class="alert alert-danger shadow-sm mb-4">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success shadow-sm mb-4">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <div class="glass-card post-form-card mb-4" id="novo-post">
                <div class="post-form-header">
                    <div class="post-form-title">No que você está pensando hoje?</div>
                </div>

                <div class="card-body p-4">
                    <form method="post" action="/postar" class="post-form">
                        <?= csrf_field() ?>

                        <div class="mb-3">
                            <textarea 
                                name="texto" 
                                class="form-control" 
                                rows="5" 
                                placeholder="Escreva algo sobre seu dia, uma ideia, um desabafo ou qualquer coisa que queira compartilhar..."
                            ></textarea>
                        </div>

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <div class="post-form-subtitle">Seu espaço para escrever livremente 💭</div>
                            </div>

                            <button type="submit" class="btn btn-publish btn-rounded px-4">
                                Publicar
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="posts-container">
            <?php foreach($postagens as $post): ?>
                <div class="glass-card post-card mb-4">
                    <div class="card-body p-4">

                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-3">
                            <div class="post-user-box">
                                <div class="post-avatar">
                                    <?php if(!empty($post['foto'])): ?>
                                        <img src="/<?= esc($post['foto']) ?>" alt="Foto de perfil">
                                    <?php else: ?>
                                        <?= strtoupper(substr($post['nome'], 0, 1)) ?>
                                    <?php endif; ?>
                                </div>

                                <div>
                                    <div class="post-author">
                                        <a href="/perfil/<?= $post['usuario_id'] ?>" class="text-decoration-none fw-bold">
                                            <?= esc($post['nome']) ?>
                                        </a>
                                    </div>

                                    <div class="post-date mt-1">
                                        <?= date('d/m/Y H:i', strtotime($post['created_at'])) ?>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <p class="post-text mt-3 mb-3">
                            <?= esc($post['texto']) ?>
                        </p>

                        <hr class="divider-soft">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <a href="/like/toggle/<?= $post['id'] ?>" 
                                   class="btn btn-sm <?= !empty($post['curtido']) ? 'btn-liked' : 'btn-like' ?>">
                                    <?= !empty($post['curtido']) ? 'Curtido' : 'Curtir' ?>
                                </a>

                                <span class="like-badge">
                                    ❤️ <?= $post['total_likes'] ?? 0 ?> curtidas
                                </span>
                            </div>

                            <?php if($post['usuario_id'] == session()->get('usuario_id')): ?>
                                <a href="/postagem/excluir/<?= $post['id'] ?>" 
                                   class="btn btn-danger btn-sm btn-delete">
                                    Excluir
                                </a>
                            <?php endif; ?>
                        </div>

                    </div>
                </div>
            <?php endforeach; ?>
            </div>
        </div>

        <div class="col-lg-3">
            <div class="right-panel d-flex flex-column gap-4">

                <div class="glass-card p-4 profile-mini">
                    <div class="profile-avatar">
                        <?php if(!empty(session()->get('usuario_foto'))): ?>
                            <img src="/<?= esc(session()->get('usuario_foto')) ?>" alt="Minha foto">
                        <?php else: ?>
                            <?= strtoupper(substr(session()->get('usuario_nome'), 0, 1)) ?>
                        <?php endif; ?>
                    </div>

                    <div class="profile-name">
                        <?= esc(session()->get('usuario_nome')) ?>
                    </div>

                    <p class="profile-bio mt-2 mb-0">
                        Compartilhando pensamentos, momentos e um pouco da rotina
                    </p>
                </div>

                <div class="glass-card p-4">
                    <div class="right-title">Frase do dia</div>
                    <div class="mini-box">
                        <p class="mini-text">
                            “Pequenos passos também contam como progresso.”
                        </p>
                    </div>
                </div>

                <div class="glass-card p-4">
                    <div class="trend-item">💭 Compartilhe como foi seu dia</div>
                    <div class="trend-item">📚 Conte algo que aprendeu hoje</div>
                    <div class="trend-item">✨ Poste uma meta da semana</div>
                    <div class="trend-item">🌙 Escreva um pensamento aleatório</div>
                </div>

            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const postForm = document.querySelector('form[action="/postar"]');
    if (postForm) {
        postForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            const submitBtn = postForm.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = 'Publicando...';
            submitBtn.disabled = true;

            try {
                const formData = new FormData(postForm);
                const response = await fetch(postForm.action, {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    const html = await response.text();
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');
                    
                    const newPostsContainer = doc.getElementById('posts-container');
                    const currentPostsContainer = document.getElementById('posts-container');
                    if (newPostsContainer && currentPostsContainer) {
                        currentPostsContainer.innerHTML = newPostsContainer.innerHTML;
                    }
                    postForm.reset();
                }
            } catch (error) {
                console.error('Erro ao postar:', error);
            } finally {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }
        });
    }

    document.addEventListener('click', async function(e) {
        const deleteBtn = e.target.closest('.btn-delete');
        if (deleteBtn) {
            e.preventDefault();
            if (confirm('Tem certeza que deseja excluir esta publicação?')) {
                const originalText = deleteBtn.innerHTML;
                deleteBtn.innerHTML = 'Excluindo...';
                deleteBtn.style.pointerEvents = 'none';

                try {
                    const response = await fetch(deleteBtn.href);

                    if (response.ok) {
                        const postCard = deleteBtn.closest('.post-card');
                        if (postCard) {
                            postCard.style.transition = 'all 0.3s ease';
                            postCard.style.opacity = '0';
                            postCard.style.transform = 'scale(0.95)';
                            setTimeout(() => {
                                postCard.remove();
                            }, 300);
                        }
                    } else {
                        deleteBtn.innerHTML = originalText;
                        deleteBtn.style.pointerEvents = 'auto';
                    }
                } catch (error) {
                    console.error('Erro ao excluir:', error);
                    deleteBtn.innerHTML = originalText;
                    deleteBtn.style.pointerEvents = 'auto';
                }
            }
        }
    });
});
</script>
</body>
</html>