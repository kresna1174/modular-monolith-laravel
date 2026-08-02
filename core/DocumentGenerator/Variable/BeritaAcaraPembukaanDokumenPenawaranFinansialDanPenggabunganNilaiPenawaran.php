<?php
namespace Core\DocumentGenerator\Variable;
class BeritaAcaraPembukaanDokumenPenawaranFinansialDanPenggabunganNilaiPenawaran extends CoreVariables {
    public function variables() {
        return [
            self::VARIABLE_TTD_KETUA_NUM => 'getValue:ttd_ketua,index',
            self::VARIABLE_TTD_SEKRETARIS => 'getValue:ttd_sekretaris,index',
            self::VARIABLE_KETUA_PANITIA_NUM => 'getValue:nama_ketua,index',
            self::VARIABLE_SEKRETARIS_PANITIA => 'getValue:nama_sekretaris',
            self::VARIABLE_NAMA_KETUA_NUM => 'getValue:nama_ketua,index',
            self::VARIABLE_NAMA_SEKRETARIS => 'getValue:nama_sekretaris',
            self::VARIABLE_JABATAN_KETUA_NUM => 'getValue:jabatan_ketua,index',
            self::VARIABLE_JABATAN_SEKRETARIS => 'getValue:jabatan_sekretaris',
            self::VARIABLE_DIVISI_KETUA_NUM => 'getValue:divisi_ketua,index',
            self::VARIABLE_DIVISI_SEKRETARIS => 'getValue:divisi_sekretaris,index',
        ];
    }
}