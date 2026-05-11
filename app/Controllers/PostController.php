<?php

namespace App\Controllers;

use App\Models\PostagemModel;
use App\Models\UsuarioModel;

class PostController extends BaseController
{
   public function index()
{
    if (!session()->get('logado')) {
        return redirect()->to('/login');
    }

    $db = \Config\Database::connect();
    $usuarioId = session()->get('usuario_id');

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

    return view('feed/index', ['postagens' => $postagens]);
}

    public function salvar()
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $texto = $this->request->getPost('texto');

        if (!$texto) {
            return redirect()->back()->with('error', 'Digite algo para postar.');
        }

        $postagemModel = new PostagemModel();
        $postagemModel->save([
            'usuario_id' => session()->get('usuario_id'),
            'texto' => $texto,
        ]);

        return redirect()->to('/feed');
    }

    public function perfil($id)
    {
        $db = \Config\Database::connect();

        $usuario = $db->table('usuarios')->where('id', $id)->get()->getRowArray();

        $postagens = $db->table('postagens')
            ->select('postagens.*, COUNT(likes.id) as total_likes')
            ->join('likes', 'likes.postagem_id = postagens.id', 'left')
            ->where('postagens.usuario_id', $id)
            ->groupBy('postagens.id')
            ->orderBy('postagens.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return view('perfil/index', [
            'usuario' => $usuario,
            'postagens' => $postagens
        ]);
    }

   public function excluir($id)
{
    if (!session()->get('logado')) {
        return redirect()->to('/login');
    }

    $postagemModel = new PostagemModel();
    $post = $postagemModel->find($id);

    if ($post && $post['usuario_id'] == session()->get('usuario_id')) {
        $postagemModel->delete($id);
    }

    return redirect()->back();
}
}