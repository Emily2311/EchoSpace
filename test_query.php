<?php
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
require FCPATH . 'system/bootstrap.php';
$db = \Config\Database::connect();
$usuarioId = 2;
$postagens = $db->table('postagens')
    ->select('
        postagens.*,
        usuarios.nome,
        COUNT(likes.id) as total_likes,
        MAX(CASE WHEN likes.usuario_id = ' . (int)$usuarioId . ' THEN 1 ELSE 0 END) as curtido
    ')
    ->join('usuarios', 'usuarios.id = postagens.usuario_id')
    ->join('likes', 'likes.postagem_id = postagens.id', 'left')
    ->groupBy('postagens.id')
    ->orderBy('postagens.created_at', 'DESC')
    ->get()
    ->getResultArray();
print_r($postagens);
