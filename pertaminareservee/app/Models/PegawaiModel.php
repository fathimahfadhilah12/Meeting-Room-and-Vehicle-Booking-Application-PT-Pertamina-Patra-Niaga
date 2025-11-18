<?php
namespace App\Models;
use CodeIgniter\Model;

class PegawaiModel extends Model
{
    protected $table = 'pegawai';
    protected $primaryKey = 'id'; 
    protected $allowedFields = [
        'nama',
        'id',
        'noPekerja',
        'departemen',
        'noTelepon',
        'email'
    ];

    public function getPegawai($nama, $email, $noPekerja)
    {
        return $this->where('nama', $nama)
                    ->where('email', $email)
                    ->where('noPekerja', $noPekerja)
                    ->first();
    }
    protected $validationRules = [
        'nama' => 'required|min_length[3]|max_length[255]',
        'noPekerja' => 'required|min_length[3]|max_length[50]',
        'departemen' => 'required|max_length[100]',
        'noTelepon' => 'required|min_length[10]|max_length[15]',
        'email' => 'required|valid_email'
    ];
}
