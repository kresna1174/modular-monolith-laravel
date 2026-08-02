<?php
namespace Core\DocumentGenerator\Variable;
class BeritaAcaraPegumumanPemenang extends CoreVariables {
    public function variables() {
        return [
            self::VARIABLE_TTD_KETUA_NUM => 'getValue:ttd_ketua,index',
            self::VARIABLE_TTD_SEKRETARIS => 'getValue:ttd_sekretaris,index',
            self::VARIABLE_NAMA_KETUA_NUM => 'getValue:nama_ketua,index',
            self::VARIABLE_NAMA_SEKRETARIS => 'getValue:nama_sekretaris',
            self::VARIABLE_JABATAN_KETUA_NUM => 'getValue:jabatan_ketua,index',
            self::VARIABLE_JABATAN_SEKRETARIS => 'getValue:jabatan_sekretaris',
            self::VARIABLE_DIVISI_KETUA_NUM => 'getValue:divisi_ketua,index',
            self::VARIABLE_DIVISI_SEKRETARIS => 'getValue:divisi_sekretaris',
            self::VARIABLE_NAMA_PEMUTUS_NUM => 'getValue:nama_pemutus,index',
            self::VARIABLE_JABATAN_PEMUTUS_NUM => 'getValue:jabatan_pemutus,index',
            self::VARIABLE_DIVISI_PEMUTUS_NUM => 'getValue:divisi_pemutus,index',
            self::VARIABLE_AKSI_PEMUTUS_NUM => 'getValue:aksi_pemutus,index',
            self::VARIABLE_KOMENTAR_PEMUTUS_NUM => 'getValue:komentar_pemutus,index',
            self::VARIABLE_TANGGAL_PERSETUJUAN_PEMUTUS_NUM => 'getValue:tanggal_persetujuan_pemutus,index',
            self::VARIABLE_TTD_PEMUTUS_NUM => 'getValue:ttd_pemutus,index',
            self::VARIABLE_NAMA_KETUA_KOMITE => 'getValue:nama_ketua_komite,index',
            self::VARIABLE_JABATAN_KETUA_KOMITE => 'getValue:jabatan_ketua_komite,index',
            self::VARIABLE_DIVISI_KETUA_KOMITE => 'getValue:divisi_ketua_komite,index',
            self::VARIABLE_AKSI_KETUA_KOMITE => 'getValue:aksi_ketua_komite,index',
            self::VARIABLE_KOMENTAR_KETUA_KOMITE => 'getValue:aksi_ketua_komite,index',
            self::VARIABLE_TANGGAL_PERSETUJUAN_KETUA_KOMITE => 'getValue:tanggal_persetujuan_ketua_komite,index',
            self::VARIABLE_TTD_KETUA_KOMITE => 'getValue:ttd_ketua_komite,index',
            self::VARIABLE_NAMA_SEKRETARIS_KOMITE => 'getValue:nama_sekretaris_komite,index',
            self::VARIABLE_JABATAN_SEKRETARIS_KOMITE => 'getValue:jabatan_sekretaris_komite,index',
            self::VARIABLE_DIVISI_SEKRETARIS_KOMITE => 'getValue:divisi_sekretaris_komite,index',
            self::VARIABLE_AKSI_SEKRETARIS_KOMITE => 'getValue:aksi_sekretaris_komite,index',
            self::VARIABLE_KOMENTAR_SEKRETARIS_KOMITE => 'getValue:komentar_sekretaris_komite,index',
            self::VARIABLE_TANGGAL_PERSETUJUAN_SEKRETARIS_KOMITE => 'getValue:tanggal_persetujuan_sekretaris_komite,index',
            self::VARIABLE_TTD_SEKRETARIS_KOMITE => 'getValue:ttd_sekretaris_komite,index',
            self::VARIABLE_NAMA_ANGGOTA_KOMITE_NUM => 'getValue:nama_anggota_komite,index',
            self::VARIABLE_JABATAN_ANGGOTA_KOMITE_NUM => 'getValue:jabatan_anggota_komite,index',
            self::VARIABLE_DIVISI_ANGGOTA_KOMITE_NUM => 'getValue:divisi_anggota_komite,index',
            self::VARIABLE_AKSI_ANGGOTA_KOMITE_NUM => 'getValue:aksi_anggota_komite,index',
            self::VARIABLE_KOMENTAR_ANGGOTA_KOMITE_NUM => 'getValue:komentar_anggota_komite,index',
            self::VARIABLE_TANGGAL_PERSETUJUAN_ANGGOTA_KOMITE_NUM => 'getValue:tanggal_persetujuan_anggota_komite,index',
            self::VARIABLE_TTD_ANGGOTA_KOMITE_NUM => 'getValue:ttd_anggota_komite,index',
        ];
    }
}