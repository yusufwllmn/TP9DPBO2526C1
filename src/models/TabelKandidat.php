<?php
require_once __DIR__ . '/DB.php';
require_once __DIR__ . '/KontrakModel.php';
require_once __DIR__ . '/Kandidat.php';

class TabelKandidat extends DB implements KontrakModel {

    public function __construct(
        string $host = "localhost",
        string $db_name = "mvp_kandidat_db",
        string $username = "root",
        string $password = ""
    ) {
        parent::__construct($host, $db_name, $username, $password);
    }

    private function mapRowToKandidat(array $row): Kandidat {
        return new Kandidat(
            (int)$row['id'],
            $row['nama'],
            $row['posisi'],
            $row['domisili'],
            (int)$row['skorTes'],
            (int)$row['pengalamanTahun']
        );
    }

    public function getAllKandidat(): array {
        $this->executeQuery("SELECT * FROM kandidat ORDER BY skorTes DESC, id ASC");
        $list = [];
        foreach ($this->getAllResult() as $row) {
            $list[] = $this->mapRowToKandidat($row);
        }
        return $list;
    }

    public function getKandidatById(int $id): ?Kandidat {
        $this->executeQuery("SELECT * FROM kandidat WHERE id = :id LIMIT 1", [':id' => $id]);
        $rows = $this->getAllResult();
        return empty($rows) ? null : $this->mapRowToKandidat($rows[0]);
    }

    public function addKandidat(string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        $this->executeQuery(
            "INSERT INTO kandidat (nama, posisi, domisili, skorTes, pengalamanTahun)
             VALUES (:nama, :posisi, :domisili, :skorTes, :pengalaman)",
            [':nama' => $nama, ':posisi' => $posisi, ':domisili' => $domisili,
             ':skorTes' => $skorTes, ':pengalaman' => $pengalamanTahun]
        );
    }

    public function updateKandidat(int $id, string $nama, string $posisi, string $domisili, int $skorTes, int $pengalamanTahun): void {
        $this->executeQuery(
            "UPDATE kandidat SET nama = :nama, posisi = :posisi, domisili = :domisili,
             skorTes = :skorTes, pengalamanTahun = :pengalaman WHERE id = :id",
            [':nama' => $nama, ':posisi' => $posisi, ':domisili' => $domisili,
             ':skorTes' => $skorTes, ':pengalaman' => $pengalamanTahun, ':id' => $id]
        );
    }

    public function deleteKandidat(int $id): void {
        $this->executeQuery("DELETE FROM kandidat WHERE id = :id", [':id' => $id]);
    }
}
?>

