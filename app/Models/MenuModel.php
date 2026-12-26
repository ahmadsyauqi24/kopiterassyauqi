<?php

namespace App\Models;

use CodeIgniter\Model;

class MenuModel extends Model
{
    protected $table = 'm_menu';
    protected $primaryKey = 'id';
    protected $allowedFields = ['nama', 'kategori', 'harga', 'gambar', 'status'];
    protected $useTimestamps = false;
}