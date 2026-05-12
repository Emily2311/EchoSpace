<?php
namespace App\Controllers;
class TestController extends BaseController {
    public function index() {
        $db = \Config\Database::connect();
        $postagens = $db->table('postagens')
            ->select('postagens.*, usuarios.nome, usuarios.id as uid')
            ->join('usuarios', 'usuarios.id = postagens.usuario_id')
            ->get()->getResultArray();
        echo "<pre>";
        print_r($postagens);
        echo "Session usuario_id: " . session()->get('usuario_id');
        echo "</pre>";
    }
}
