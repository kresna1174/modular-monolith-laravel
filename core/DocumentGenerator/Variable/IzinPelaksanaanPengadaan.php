<?php
namespace Core\DocumentGenerator\Variable;
class IzinPelaksanaanPengadaan extends CoreVariables {
    public function variables() {
        return [
            self::VARIABLE_TTD_KETUA_NUM => 'getValue:ttd_ketua,index',
            self::VARIABLE_TTD_SEKRETARIS => 'getValue:ttd_sekretaris,index',
            self::VARIABLE_TTD_PEMUTUS_NUM => 'getValue:ttd_pemutus,index',
            self::VARIABLE_NAMA_KETUA_NUM => 'getValue:nama_ketua,index',
            self::VARIABLE_NAMA_SEKRETARIS => 'getValue:nama_sekretaris',
            self::VARIABLE_NAMA_PEMUTUS_NUM => 'getValue:nama_pemutus,index',
            self::VARIABLE_JABATAN_KETUA_NUM => 'getValue:jabatan_ketua,index',
            self::VARIABLE_JABATAN_SEKRETARIS => 'getValue:jabatan_sekretaris',
            self::VARIABLE_JABATAN_PEMUTUS_NUM => 'getValue:jabatan_pemutus,index',
            self::VARIABLE_DIVISI_KETUA_NUM => 'getValue:divisi_ketua,index',
            self::VARIABLE_DIVISI_SEKRETARIS => 'getValue:divisi_sekretaris',
            self::VARIABLE_DIVISI_PEMUTUS_NUM => 'getValue:divisi_pemutus,index',
            self::VARIABLE_TANGGAL_APPROVAL_PEMUTUS_NUM => 'getValue:tanggal_approval_pemutus,index',
            self::VARIABLE_AKSI_PEMUTUS => 'getValue:aksi_pemutus,index',
            self::VARIABLE_KOMENTAR_PEMUTUS => 'getValue:komentar_pemutus,index',
            self::VARIABLE_TANGGAL_PERSETUJUAN_PEMUTUS => 'getValue:tanggal_persetujuan_pemutus,index',
        ];
    }
}