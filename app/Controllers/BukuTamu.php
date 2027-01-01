<?php

namespace App\Controllers;

use App\Models\PesanModel;

class BukuTamu extends BaseController
{
    public function index()
    {
        $model = new PesanModel();
        $data['pesan'] = $model->orderBy('created_at', 'DESC')->findAll();
        return view('buku_tamu', $data);
    }

    public function simpan()
    {
        $model = new PesanModel();
        $data = [
            'nama'  => $this->request->getPost('nama'),
            'pesan' => $this->request->getPost('pesan'),
        ];
        $model->insert($data);
        return redirect()->to('/');
    }
}