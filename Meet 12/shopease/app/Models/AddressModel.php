<?php
namespace App\Models;
use CodeIgniter\Model;
class AddressModel extends Model
{
    protected $table = 'addresses';
    protected $allowedFields = ['user_id', 'nama_penerima', 'no_hp', 'alamat_pengiriman'];
}
