<?php

namespace App\Models;

use CodeIgniter\Model;

class PesanModel extends Model
{
    protected $table         = 'buku_tamu';
    protected $allowedFields = ['nama', 'pesan'];
}