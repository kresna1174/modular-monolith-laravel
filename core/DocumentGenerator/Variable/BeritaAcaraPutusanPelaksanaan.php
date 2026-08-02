<?php
namespace Core\DocumentGenerator\Variable;
class BeritaAcaraPutusanPelaksanaan extends CoreVariables {
    public function variables() {
        return [
            self::VARIABLE_TTD_KETUA_NUM => 'getTableSignature:ttd_ketua',
            self::VARIABLE_TTD_SEKRETARIS => 'getTableSignature:ttd_sekretaris',
            self::VARIABLE_TTD_PEMUTUS => 'getTableSignature:ttd_pemutus',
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
        ];
    }
}