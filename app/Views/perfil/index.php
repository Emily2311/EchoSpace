<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Perfil</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, #1e1b4b 0%, #312e81 45%, #4338ca 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #f8fafc;
            min-height: 100vh;
            margin: 0;
        }

        .page-wrapper {
            max-width: 980px;
            margin: 0 auto;
        }

        .glass-card {
            background: rgba(255, 255, 255, 0.08);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.10);
            border-radius: 24px;
            box-shadow: 0 12px 35px rgba(8, 8, 25, 0.28);
            transition: all 0.25s ease;
        }

        .glass-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 16px 40px rgba(8, 8, 25, 0.32);
        }

        .top-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 26px;
        }

        .page-title {
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
            color: #ffffff;
        }

        .page-subtitle {
            margin: 4px 0 0;
            color: #ddd6fe;
            font-size: 0.95rem;
        }

        .btn-back {
            border-radius: 999px;
            font-weight: 600;
            padding: 10px 18px;
            border: none;
            box-shadow: 0 8px 20px rgba(255, 255, 255, 0.15);
        }

        .profile-box {
            display: flex;
            align-items: center;
            gap: 18px;
            min-height: 120px;
            padding: 24px;
        }

        .profile-avatar {
            width: 74px;
            height: 74px;
            border-radius: 50%;
            background: linear-gradient(135deg, #c084fc, #7c3aed);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            font-weight: 700;
            color: white;
            flex-shrink: 0;
            box-shadow: 0 8px 22px rgba(124, 58, 237, 0.35);
            border: 2px solid rgba(255, 255, 255, 0.15);
        }

        .profile-name {
            font-size: 1.35rem;
            font-weight: 700;
            line-height: 1.2;
            margin-bottom: 6px;
            color: #ffffff;
        }

        .profile-email {
            color: #ddd6fe;
            font-size: 0.95rem;
            word-break: break-word;
        }

        .stats-box {
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 24px;
            text-align: center;
        }

        .stats-number {
            font-size: 2rem;
            font-weight: 800;
            line-height: 1;
            color: #ffffff;
        }

        .stats-label {
            font-size: 0.9rem;
            color: #ddd6fe;
            margin-top: 8px;
            letter-spacing: 0.4px;
        }

        .section-title {
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 18px;
            color: #ffffff;
        }

        .post-card {
            border-radius: 24px;
            padding: 22px;
            margin-bottom: 18px;
        }

        .post-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            flex-wrap: wrap;
            margin-bottom: 16px;
        }

        .post-user-box {
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .post-avatar {
            width: 56px;
            height: 56px;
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
            font-size: 1.15rem;
            box-shadow: 0 8px 20px rgba(124, 58, 237, 0.30);
        }

        .post-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .post-author-name {
            font-size: 1rem;
            font-weight: 700;
            color: #ffffff;
            margin-bottom: 4px;
        }

        .post-date {
            display: inline-block;
            font-size: 0.82rem;
            color: #ddd6fe;
            background: rgba(255, 255, 255, 0.08);
            padding: 6px 12px;
            border-radius: 999px;
        }

        .post-text {
            line-height: 1.8;
            font-size: 1rem;
            color: #f8fafc;
            white-space: pre-line;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(255, 255, 255, 0.06);
            padding: 16px 18px;
            border-radius: 18px;
        }

        .post-footer {
            margin-top: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

.custom-textarea {
    background: rgba(255, 255, 255, 0.08);
    border: 1px solid rgba(255, 255, 255, 0.10);
    color: #fff;
    border-radius: 18px;
    padding: 16px;
    resize: none;
    min-height: 120px;
    box-shadow: none;
}

.custom-textarea::placeholder {
    color: #ddd6fe;
}

.custom-textarea:focus {
    background: rgba(255, 255, 255, 0.10);
    color: #fff;
    border-color: rgba(196, 181, 253, 0.7);
    box-shadow: 0 0 0 0.2rem rgba(139, 92, 246, 0.18);
}

.btn-publish {
    background: linear-gradient(135deg, #7c3aed, #a855f7);
    color: #fff;
    border: none;
    border-radius: 999px;
    padding: 10px 20px;
    font-weight: 600;
    transition: 0.25s ease;
    box-shadow: 0 8px 20px rgba(124, 58, 237, 0.25);
}

.btn-publish:hover {
    background: linear-gradient(135deg, #8b5cf6, #c084fc);
    color: #fff;
    transform: translateY(-1px);
}

        .like-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.10);
            color: #f3e8ff;
            border-radius: 999px;
            padding: 8px 14px;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .btn-delete {
            border-radius: 999px;
            font-weight: 600;
            padding: 8px 16px;
            border: none;
            box-shadow: 0 8px 20px rgba(220, 53, 69, 0.20);
        }

        .empty-state {
            text-align: center;
            padding: 34px 24px;
            color: #ddd6fe;
            border-radius: 24px;
        }

        .empty-state strong {
            color: #ffffff;
            display: block;
            margin-bottom: 8px;
            font-size: 1.05rem;
        }

        @media (max-width: 768px) {
            .top-bar {
                flex-direction: column;
                align-items: flex-start;
            }

            .profile-box {
                flex-direction: row;
                align-items: center;
            }

            .stats-box {
                min-height: 100px;
            }

            .post-top {
                flex-direction: column;
                align-items: flex-start;
            }

            .btn-delete {
                width: 100%;
            }
        }
    </style>
</head>
<body>

<div class="container py-4 py-md-5">
    <div class="page-wrapper">

       <div class="top-bar">
    <div>
        <h1 class="page-title">
            Bem-vindo, <?= esc($usuario['nome']) ?>
        </h1>

        <p class="page-subtitle">
            Esse é o seu perfil. Aqui você pode acompanhar suas publicações, interações e atividades recentes.
        </p>
    </div>

    <a href="/feed" class="btn btn-light btn-back">← Voltar</a>
</div>

        <div class="row g-4 mb-4">
            <div class="col-md-8">
                <div class="glass-card profile-box">
                    <div class="profile-avatar">
                        <?= strtoupper(substr($usuario['nome'], 0, 1)) ?>
                    </div>

                    <div>
                        <div class="profile-name">
                            <?= esc($usuario['nome']) ?>
                        </div>

                        <div class="profile-email">
                            <?= esc($usuario['email']) ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="glass-card stats-box">
                    <div class="stats-number">
                        <?= count($postagens) ?>
                    </div>
                    <div class="stats-label">
                        Total de publicações
                    </div>
                </div>
            </div>
        </div>

        <div class="glass-card p-4 mb-4">
    <h3 class="section-title mb-3">Criar nova publicação</h3>

    <form action="/postar" method="post">
    <?= csrf_field() ?>

    <div class="mb-3">
        <textarea 
            name="texto" 
            class="form-control custom-textarea" 
            rows="4" 
            placeholder="No que você está pensando, <?= esc($usuario['nome']) ?>?"
            required
        ></textarea>
    </div>

    <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-publish">
            Publicar
        </button>
    </div>
</form>

</div>

        <h2 class="section-title">Publicações</h2>

        <div id="posts-container">
        <?php if(empty($postagens)): ?>
            <div class="glass-card empty-state">
                <strong>Nenhum post ainda</strong>
                Quando houver uma publicação, ela vai aparecer aqui.
            </div>
        <?php endif; ?>

        <?php foreach($postagens as $post): ?>
            <div class="glass-card post-card">

                <div class="post-top">
                    <div class="post-user-box">
                        <div class="post-avatar">
                            <?php if (!empty($usuario['foto'])): ?>
                                <img src="/<?= esc($usuario['foto']) ?>" alt="Foto de perfil">
                            <?php else: ?>
                                <?= strtoupper(substr($usuario['nome'], 0, 1)) ?>
                            <?php endif; ?>
                        </div>

                        <div>
                            <div class="post-author-name">
                                <?= esc($usuario['nome']) ?>
                            </div>

                            <div class="post-date">
                                <?= date('d/m/Y H:i', strtotime($post['created_at'])) ?>
                            </div>
                        </div>
                    </div>

                    <?php if($post['usuario_id'] == session()->get('usuario_id')): ?>
                        <a href="/postagem/excluir/<?= $post['id'] ?>" class="btn btn-danger btn-sm btn-delete">
                            Excluir
                        </a>
                    <?php endif; ?>
                </div>

                <div class="post-text">
                    <?= esc($post['texto']) ?>
                </div>

                <div class="post-footer">
                    <span class="like-badge">
                        ❤️ <?= $post['total_likes'] ?? 0 ?> curtidas
                    </span>
                </div>

            </div>
        <?php endforeach; ?>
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
                    
                    const newStats = doc.querySelector('.stats-number');
                    const currentStats = document.querySelector('.stats-number');
                    if (newStats && currentStats) {
                        currentStats.innerHTML = newStats.innerHTML;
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
                                const statsNumber = document.querySelector('.stats-number');
                                if (statsNumber) {
                                    const currentCount = parseInt(statsNumber.innerText);
                                    if (!isNaN(currentCount) && currentCount > 0) {
                                        statsNumber.innerText = currentCount - 1;
                                    }
                                }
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