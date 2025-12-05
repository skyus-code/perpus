<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use CodeIgniter\API\ResponseTrait;
use App\Models\PeminjamanModel;

class Peminjaman extends BaseController
{
    use ResponseTrait;

    public function create()
    {
        $json = $this->request->getJSON(true);

        if (!$json) {
            return $this->respond([
                "status" => false,
                "message" => "Invalid JSON body"
            ], 400);
        }

        // Ambil value
        $data = [
            'id_user'         => $json['id_user'] ?? null,
            'id_buku'         => $json['id_buku'] ?? null,
            'tanggal_pinjam'  => $json['tanggal_pinjam'] ?? null,
            'tanggal_kembali' => $json['tanggal_kembali'] ?? null
        ];

        // validasi simple
        if (!$data['id_user'] || !$data['id_buku']) {
            return $this->respond([
                "status" => false,
                "message" => "User dan Buku wajib diisi"
            ], 400);
        }

        $model = new PeminjamanModel();
        $save = $model->insert($data);

        if (!$save) {
            return $this->respond([
                "status" => false,
                "message" => "Gagal menyimpan ke database",
                "error"   => $model->errors(),
            ], 500);
        }

        return $this->respond([
            "status"  => true,
            "message" => "Peminjaman berhasil dicatat"
        ], 200);
    }

    public function index()
    {
        $db = \Config\Database::connect();
        
        $builder = $db->table('peminjaman');
        $builder->select('peminjaman.*, user.username, buku.judul');
        $builder->join('user', 'user.id_user = peminjaman.id_user');
        $builder->join('buku', 'buku.id_buku = peminjaman.id_buku');
        
        $data = $builder->get()->getResult();
        
        return $this->respond([
            'status' => true,
            'data' => $data
        ]);
    }

    
}

