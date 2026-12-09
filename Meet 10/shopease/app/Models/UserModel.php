<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama', 'username', 'no_hp', 'password', 'role'];

    public function findByUsername(string $username): ?array
    {
        return $this->where('username', $username)->first();
    }
}
