-- =====================================================
-- Tambahan Data Karyawan (agar total menjadi 20 data)
-- Jalankan file ini SETELAH database.sql sudah diimport
-- =====================================================

USE db_uas_karyawan;

INSERT INTO karyawan (id, nama_lengkap, jabatan, departemen, email, no_telepon, tanggal_masuk, status, foto) VALUES
(6,  'Rina Anggraini',      'Staff Marketing',        'Marketing',            'rina.anggraini@company.com',  '081298765001', '2023-05-14', 'Aktif',       NULL),
(7,  'Doni Prasetyo',       'Staff Produksi',         'Produksi',             'doni.prasetyo@company.com',   '081298765002', '2023-07-22', 'Aktif',       NULL),
(8,  'Maya Sari',           'Staff HRD',              'Sumber Daya Manusia',  'maya.sari@company.com',       '081298765003', '2024-01-09', 'Aktif',       NULL),
(9,  'Fajar Nugroho',       'Staff IT',               'Teknologi Informasi',  'fajar.nugroho@company.com',   '081298765004', '2023-09-30', 'Tidak Aktif', NULL),
(10, 'Indah Permatasari',   'Staff Keuangan',         'Keuangan',             'indah.permata@company.com',   '081298765005', '2024-02-18', 'Aktif',       NULL),
(11, 'Rizky Ramadhan',      'Supervisor Marketing',   'Marketing',            'rizky.ramadhan@company.com',  '081298765006', '2022-11-11', 'Aktif',       NULL),
(12, 'Putri Wulandari',     'Staff Produksi',         'Produksi',             'putri.wulandari@company.com', '081298765007', '2023-03-25', 'Aktif',       NULL),
(13, 'Andika Saputra',      'Manager IT',             'Teknologi Informasi',  'andika.saputra@company.com',  '081298765008', '2021-06-01', 'Aktif',       NULL),
(14, 'Lestari Wijaya',      'Staff HRD',              'Sumber Daya Manusia',  'lestari.wijaya@company.com',  '081298765009', '2023-12-04', 'Tidak Aktif', NULL),
(15, 'Bayu Kurniawan',      'Staff Keuangan',         'Keuangan',             'bayu.kurniawan@company.com',  '081298765010', '2024-04-16', 'Aktif',       NULL),
(16, 'Sari Melati',         'Supervisor Produksi',    'Produksi',             'sari.melati@company.com',     '081298765011', '2022-08-19', 'Aktif',       NULL),
(17, 'Hendra Gunawan',      'Staff Marketing',        'Marketing',            'hendra.gunawan@company.com',  '081298765012', '2023-10-27', 'Aktif',       NULL),
(18, 'Nabila Putri',        'Staff IT',               'Teknologi Informasi',  'nabila.putri@company.com',    '081298765013', '2024-05-02', 'Aktif',       NULL),
(19, 'Agus Setiawan',       'Manager Produksi',       'Produksi',             'agus.setiawan@company.com',   '081298765014', '2021-09-13', 'Aktif',       NULL),
(20, 'Citra Ayu Lestari',   'Staff Keuangan',         'Keuangan',             'citra.ayu@company.com',       '081298765015', '2023-02-07', 'Tidak Aktif', NULL);
