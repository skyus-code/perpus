<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\BukuModel;

class Buku extends BaseController

{
    public function index()
    {
        $model = new BukuModel();
        $data = $model->findAll();

        return $this->response->setJSON([
            'status' => true,
            'data'   => $data
        ]);
    }

    public function create()
    {
        // Ambil JSON body
        $json = $this->request->getJSON(true);

        // Validasi simpel
        if (!isset($json['judul']) || !isset($json['penulis']) || !isset($json['tahun_terbit'])) {
            return $this->response->setJSON([
                'status' => false,
                'msg'    => 'Field tidak lengkap'
            ]);
        }

        $model = new BukuModel();

        $model->insert([
            'judul'  => $json['judul'],
            'penulis'=> $json['penulis'],
            'tahun_terbit'  => $json['tahun_terbit']
        ]);

        return $this->response->setJSON([
            'status' => true,
            'msg'    => 'Buku berhasil ditambahkan'
        ]);
    }

    public function delete($id = null)
{
    $model = new BukuModel();

    if (!$model->find($id)) {
        return $this->response->setJSON([
            'status' => false,
            'msg' => 'Buku tidak ditemukan'
        ]);
    }

    $model->delete($id);

    return $this->response->setJSON([
        'status' => true,
        'msg' => 'Buku berhasil dihapus'
    ]);
}

public function update($id = null)
{
    $json = $this->request->getJSON(true);

    if (!$json || !$id) {
        return $this->response->setJSON([
            'status' => false,
            'msg' => 'Data tidak valid'
        ]);
    }

    $model = new BukuModel();

    if (!$model->find($id)) {
        return $this->response->setJSON([
            'status' => false,
            'msg' => 'Buku tidak ditemukan'
        ]);
    }

    $model->update($id, [
        'judul' => $json['judul'],
        'penulis' => $json['penulis'],
        'tahun_terbit' => $json['tahun_terbit']
    ]);

    return $this->response->setJSON([
        'status' => true,
        'msg' => 'Buku berhasil diperbarui'
    ]);
}

}
