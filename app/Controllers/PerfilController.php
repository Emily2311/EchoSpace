<?php

namespace App\Controllers;

class PerfilController extends BaseController
{
    public function index($id)
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $db = \Config\Database::connect();

        $usuario = $db->table('usuarios')
            ->where('id', $id)
            ->get()
            ->getRowArray();

        if (!$usuario) {
            return redirect()->to('/feed')->with('error', 'Usuário não encontrado.');
        }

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

    public function uploadFoto()
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $file = $this->request->getFile('foto');

        if (!$file || !$file->isValid()) {
            return redirect()->back()->with('error', 'Selecione uma imagem válida.');
        }

        if (!is_dir(FCPATH . 'uploads/fotos')) {
            mkdir(FCPATH . 'uploads/fotos', 0777, true);
        }

        $nome = $file->getRandomName();
        $file->move(FCPATH . 'uploads/fotos', $nome);

        $caminho = 'uploads/fotos/' . $nome;

        $db = \Config\Database::connect();
        $db->table('usuarios')
            ->where('id', session()->get('usuario_id'))
            ->update(['foto' => $caminho]);

        session()->set('usuario_foto', $caminho);

        return redirect()->back()->with('success', 'Foto atualizada com sucesso.');
    }
}