<?php

namespace App\Controllers;

use App\Models\LikeModel;

class LikeController extends BaseController
{
    public function toggle($postagemId)
    {
        if (!session()->get('logado')) {
            return redirect()->to('/login');
        }

        $likeModel = new LikeModel();

        $like = $likeModel
            ->where('postagem_id', $postagemId)
            ->where('usuario_id', session()->get('usuario_id'))
            ->first();

        if ($like) {
            $likeModel->delete($like['id']);
        } else {
            $likeModel->insert([
                'postagem_id' => $postagemId,
                'usuario_id' => session()->get('usuario_id'),
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        }

        return redirect()->to('/feed');
    }
}