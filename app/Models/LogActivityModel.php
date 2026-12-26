<?php

namespace App\Models;

use CodeIgniter\Model;

class LogActivityModel extends Model
{
    protected $table = 't_log_aktivitas';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'username', 'aksi', 'detail', 'ip_address'];
    protected $useTimestamps = false;  // Matikan dulu biar gak ribet
    
    public function log($aksi, $detail = null)
    {
        // Cek apakah user_id ada di session
        $userId = session()->get('id') ?? 0;
        $username = session()->get('username') ?? 'system';
        
        $data = [
            'user_id' => $userId,
            'username' => $username,
            'aksi' => $aksi,
            'detail' => $detail,
            'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'
        ];
        
        return $this->insert($data);
    }
    
    public function getLogs($limit = 200)
    {
        return $this->orderBy('id', 'DESC')->findAll($limit);
    }
}