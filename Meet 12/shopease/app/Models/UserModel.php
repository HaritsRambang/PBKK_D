<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table         = 'users';
    protected $primaryKey    = 'id';
    protected $returnType    = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = ['nama', 'username', 'email', 'no_hp', 'password', 'role', 'is_active'];

    public function findActiveByIdentity(string $identity): ?array
    {
        $this->where('is_active', 1);
        if (str_contains($identity, '@')) {
            return $this->where('email', strtolower($identity))->first();
        }

        // Existing Meet 10 accounts can still sign in if they do not have an email.
        return $this->where('username', $identity)->where('email', null)->first();
    }

    public function changePassword(array $user, string $newPassword): bool
    {
        $this->builder()->where([
            'id' => $user['id'],
            'auth_version' => $user['auth_version'],
            'is_active' => 1,
        ])->set('auth_version', 'auth_version + 1', false)->update([
            'password' => password_hash($newPassword, PASSWORD_DEFAULT),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);

        return $this->db->affectedRows() === 1;
    }
}
