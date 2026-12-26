<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
   
    protected $table      = 't_order'; 
    protected $primaryKey = 'id';

    // Kolom yang boleh diisi (Pastiin nama kolom ini ada di t_order lu!)
    protected $allowedFields = ['nama_pelanggan', 'meja', 'total', 'status_bayar', 'tanggal'];
}