<?php
/**
 * Model/Karyawan.php
 * Menangani seluruh proses CRUD & pencarian data karyawan.
 * Extends Model -> Inheritance
 */

class Karyawan extends Model
{
    protected string $table = "karyawan";

    /**
     * Implementasi validate() khusus untuk data Karyawan (Polimorfisme)
     */
    public function validate(array $data): array
    {
        $errors = [];

        if (empty($data['nama_lengkap']) || strlen(trim($data['nama_lengkap'])) < 3) {
            $errors[] = "Nama lengkap wajib diisi minimal 3 karakter.";
        }
        if (empty($data['jabatan'])) {
            $errors[] = "Jabatan wajib diisi.";
        }
        if (empty($data['departemen'])) {
            $errors[] = "Departemen wajib diisi.";
        }
        if (!empty($data['email']) && !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Format email tidak valid.";
        }
        if (!empty($data['no_telepon']) && !preg_match('/^[0-9+\-\s]{8,20}$/', $data['no_telepon'])) {
            $errors[] = "Nomor telepon tidak valid.";
        }
        if (empty($data['status']) || !in_array($data['status'], ['Aktif', 'Tidak Aktif'])) {
            $errors[] = "Status wajib dipilih.";
        }

        return $errors;
    }

    // Tambah data karyawan baru
    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            "INSERT INTO karyawan (id, nama_lengkap, jabatan, departemen, email, no_telepon, tanggal_masuk, status, foto)
             VALUES (:id, :nama_lengkap, :jabatan, :departemen, :email, :no_telepon, :tanggal_masuk, :status, :foto)"
        );
        return $stmt->execute([
            'id'            => $data['id'],
            'nama_lengkap'  => $data['nama_lengkap'],
            'jabatan'       => $data['jabatan'],
            'departemen'    => $data['departemen'],
            'email'         => $data['email'] ?? null,
            'no_telepon'    => $data['no_telepon'] ?? null,
            'tanggal_masuk' => $data['tanggal_masuk'] ?? null,
            'status'        => $data['status'],
            'foto'          => $data['foto'] ?? null,
        ]);
    }

    // Ambil id terbesar berikutnya (untuk data baru selain baris pertama yang pakai NIM)
    public function nextId(): int
    {
        $stmt = $this->db->query("SELECT MAX(id) as max_id FROM karyawan");
        $row = $stmt->fetch();
        $max = (int)($row['max_id'] ?? 0);
        // Jika id terbesar masih berupa NIM (angka sangat besar), mulai dari 2
        return $max >= 1000000 ? 2 : $max + 1;
    }

    // Update data karyawan
    public function update(int $id, array $data): bool
    {
        $sql = "UPDATE karyawan SET
                    nama_lengkap = :nama_lengkap,
                    jabatan = :jabatan,
                    departemen = :departemen,
                    email = :email,
                    no_telepon = :no_telepon,
                    tanggal_masuk = :tanggal_masuk,
                    status = :status";

        $params = [
            'id'            => $id,
            'nama_lengkap'  => $data['nama_lengkap'],
            'jabatan'       => $data['jabatan'],
            'departemen'    => $data['departemen'],
            'email'         => $data['email'] ?? null,
            'no_telepon'    => $data['no_telepon'] ?? null,
            'tanggal_masuk' => $data['tanggal_masuk'] ?? null,
            'status'        => $data['status'],
        ];

        // Foto hanya diupdate jika ada file baru diupload
        if (!empty($data['foto'])) {
            $sql .= ", foto = :foto";
            $params['foto'] = $data['foto'];
        }

        $sql .= " WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($params);
    }

    // Fitur pencarian data berdasarkan kata kunci (nama, jabatan, departemen)
    public function search(string $keyword): array
    {
        $stmt = $this->db->prepare(
            "SELECT * FROM karyawan
             WHERE nama_lengkap LIKE :kw
                OR jabatan LIKE :kw
                OR departemen LIKE :kw
                OR email LIKE :kw
             ORDER BY id ASC"
        );
        $stmt->execute(['kw' => "%{$keyword}%"]);
        return $stmt->fetchAll();
    }

    // Ambil data dengan filter status (dipakai untuk Report Data)
    public function filterByStatus(string $status = ''): array
    {
        $status = trim($status);
        if ($status === '' || strtolower($status) === 'semua') {
            return $this->all();
        }
        $stmt = $this->db->prepare("SELECT * FROM karyawan WHERE status = :status ORDER BY id ASC");
        $stmt->execute(['status' => $status]);
        return $stmt->fetchAll();
    }
}
