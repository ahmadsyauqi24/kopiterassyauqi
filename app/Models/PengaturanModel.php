<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanModel extends Model
{
    protected $table = 't_pengaturan';
    protected $primaryKey = 'id';
    protected $allowedFields = ['key', 'value'];
    protected $useTimestamps = false;
    
    /**
     * Ambil semua pengaturan sebagai array asosiatif
     * @return array ['key' => 'value', ...]
     */
    public function getAll()
    {
        $result = $this->findAll();
        $settings = [];
        foreach ($result as $row) {
            $settings[$row['key']] = $row['value'];
        }
        return $settings;
    }
    
    /**
     * Ambil satu pengaturan berdasarkan key
     * @param string $key
     * @return string|null
     */
    public function get($key)
    {
        $row = $this->where('key', $key)->first();
        return $row ? $row['value'] : null;
    }
    
    /**
     * Simpan atau update pengaturan (rename dari 'set' untuk hindari bentrok)
     * @param string $key
     * @param string $value
     */
    public function saveSetting($key, $value)
    {
        $existing = $this->where('key', $key)->first();
        if ($existing) {
            $this->update($existing['id'], ['value' => $value]);
        } else {
            $this->insert(['key' => $key, 'value' => $value]);
        }
    }
    
    /**
     * Hapus pengaturan
     * @param string $key
     * @return bool
     */
    public function deleteSetting($key)
    {
        return $this->where('key', $key)->delete();
    }
}