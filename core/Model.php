<?php
/**
 * Core Model
 * Base class untuk berinteraksi dengan database
 */

class Model {
    protected mysqli $db;

    public function __construct() {
        // Ambil koneksi dari Singleton Database
        $this->db = Database::getInstance()->getConnection();
    }

    /**
     * Escape string untuk keamanan query
     */
    protected function escape(string $value): string {
        return $this->db->real_escape_string($value);
    }

    /**
     * Jalankan query dan ambil semua hasil
     */
    protected function query(string $sql, string $types = "", array $params = []): array {
        if ($types && $params) {
            $stmt = $this->db->prepare($sql);
            $stmt->bind_param($types, ...$params);
            $stmt->execute();
            return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        
        $result = $this->db->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * Jalankan query dan ambil satu baris
     */
    protected function queryOne(string $sql, string $types = "", array $params = []): ?array {
        $result = $this->query($sql, $types, $params);
        return $result[0] ?? null;
    }
}
