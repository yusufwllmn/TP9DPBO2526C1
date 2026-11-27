<?php
require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/KontrakModelLowongan.php';
require_once __DIR__ . '/Lowongan.php';

class TabelLowongan extends DB implements KontrakModelLowongan {

    public function __construct(
        string $host = "localhost",
        string $db_name = "mvp_kandidat_db",
        string $username = "root",
        string $password = ""
    ) {
        parent::__construct($host, $db_name, $username, $password);
    }

    private function mapRowToLowongan(array $row): Lowongan {
        return new Lowongan((int)$row['id'], $row['judul'], $row['departemen'], $row['lokasi'], (int)$row['kuota']);
    }

    public function getAllLowongan(): array {
        $this->executeQuery("SELECT * FROM lowongan ORDER BY id ASC");
        $list = [];
        foreach ($this->getAllResult() as $row) {
            $list[] = $this->mapRowToLowongan($row);
        }
        return $list;
    }

    public function getLowonganById(int $id): ?Lowongan {
        $this->executeQuery("SELECT * FROM lowongan WHERE id = :id LIMIT 1", [':id' => $id]);
        $rows = $this->getAllResult();
        return empty($rows) ? null : $this->mapRowToLowongan($rows[0]);
    }

    public function addLowongan(string $judul, string $departemen, string $lokasi, int $kuota): void {
        $this->executeQuery(
            "INSERT INTO lowongan (judul, departemen, lokasi, kuota) VALUES (:judul, :departemen, :lokasi, :kuota)",
            [':judul' => $judul, ':departemen' => $departemen, ':lokasi' => $lokasi, ':kuota' => $kuota]
        );
    }

    public function updateLowongan(int $id, string $judul, string $departemen, string $lokasi, int $kuota): void {
        $this->executeQuery(
            "UPDATE lowongan SET judul = :judul, departemen = :departemen, lokasi = :lokasi, kuota = :kuota WHERE id = :id",
            [':judul' => $judul, ':departemen' => $departemen, ':lokasi' => $lokasi, ':kuota' => $kuota, ':id' => $id]
        );
    }

    public function deleteLowongan(int $id): void {
        $this->executeQuery("DELETE FROM lowongan WHERE id = :id", [':id' => $id]);
    }
}
?>
