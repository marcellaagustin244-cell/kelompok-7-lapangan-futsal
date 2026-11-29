<?php
namespace Models;

use Core\BaseModel;
use PDO;

abstract class Akun extends BaseModel {
    protected int $id_akun;
    protected string $nama;
    protected string $email;
    protected string $password;

    public function getIdAkun(): int {
        return $this->id_akun;
    }

    public function setIdAkun(int $id_akun): void {
        $this->id_akun = $id_akun;
    }

    public function getNama(): string {
        return $this->nama;
    }

    public function setNama(string $nama): void {
        $this->nama = $nama;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function setEmail(string $email): void {
        $this->email = $email;
    }

    public function setPassword(string $password): void {
        $this->password = $password;
    }

    public function login(): bool {
        if (empty($this->email) || empty($this->password)) {
            return false;
        }

        $sql = "SELECT * FROM users WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $this->email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        // Mendukung password yang di-hash maupun plain text lama jika ada
        $valid = password_verify($this->password, (string) ($user['password'] ?? ''))
            || $this->password === (string) ($user['password'] ?? '');

        if (!$valid) {
            return false;
        }

        $this->id_akun = (int) $user['id'];
        $this->nama = (string) $user['nama'];
        $this->email = (string) $user['email'];

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION['user_id'] = $this->id_akun;
        $_SESSION['nama'] = $this->nama;
        $_SESSION['email'] = $this->email;
        $_SESSION['role'] = $user['role'] ?? 'pelanggan';

        return true;
    }

    public function logout(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();
    }

    public function getTableName(): string {
        return 'users';
    }
}