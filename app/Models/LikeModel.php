<?php

namespace App\Models;

use CodeIgniter\Model;

class LikeModel extends Model
{
    protected $table = 'likes';
    protected $primaryKey = 'id';
    protected $allowedFields = ['postagem_id', 'usuario_id', 'created_at'];
    protected $useTimestamps = false;
}