<?php

namespace Core\DocumentGenerator;

use Core\DocumentGenerator\Variable\BeritaAcaraAanwijzing;
use Core\DocumentGenerator\Variable\BeritaAcaraNegosiasi;
use Core\DocumentGenerator\Variable\BeritaAcaraPegumumanPemenang;
use Core\DocumentGenerator\Variable\BeritaAcaraPembukaanDokumenPenawaran;
use Core\DocumentGenerator\Variable\BeritaAcaraPembukaanDokumenPenawaranFinansialDanPenggabunganNilaiPenawaran;
use Core\DocumentGenerator\Variable\BeritaAcaraPenilaianFinansial;
use Core\DocumentGenerator\Variable\BeritaAcaraPenilaianTeknis;
use Core\DocumentGenerator\Variable\IzinPelaksanaanPengadaan;
use Core\DocumentGenerator\Variable\PutusanPelaksanaan;
use Core\DocumentGenerator\Variable\UndanganAanwijzing;
use Core\DocumentGenerator\Variable\UndanganEauction;
use Core\DocumentGenerator\Variable\UndanganLelang;
use Core\DocumentGenerator\Variable\UndanganNegosiasi;
use Core\DocumentGenerator\Variable\UndanganSuratPermintaanPenawaranHarga;
use Exception;
class DocumentGenerator {
    const BERITA_ACARA_AANWIJZING = 'BeritaAcaraAanwijzing';
    const BERITA_ACARA_NEGOSIASI = 'BeritaAcaraNegosiasi';
    const BERITA_ACARA_PEGUMUMAN_PEMENANG = 'BeritaAcaraPegumumanPemenang';
    const BERITA_ACARA_PEMBUKAAN_DOKUMEN_PENAWARAN = 'BeritaAcaraPembukaanDokumenPenawaran';
    const BERITA_ACARA_PEMBUKAAN_DOKUMEN_PENAWARAN_FINANSIAL_DAN_PENGGABUNGAN_NILAI_PENAWARAN = 'BeritaAcaraPembukaanDokumenPenawaranFinansialDanPenggabunganNilaiPenawaran';
    const BERITA_ACARA_PENILAIAN_FINANSIAL = 'BeritaAcaraPenilaianFinansial';
    const BERITA_ACARA_PENILAIAN_TEKNIS = 'BeritaAcaraPenilaianTeknis';
    const IZIN_PELAKSANAAN_PENGADAAN = 'IzinPelaksanaanPengadaan';
    const PUTUSAN_PELAKSANAAN = 'PutusanPelaksanaan';
    const UNDANGAN_AANWIJZING = 'UndanganAanwijzing';
    const UNDANGAN_EAUCTION = 'UndanganEauction';
    const UNDANGAN_LELANG = 'UndanganLelang';
    const UNDANGAN_NEGOSIASI = 'UndanganNegosiasi';
    const UNDANGAN_SURAT_PERMINTAAN_PENAWARAN_HARGA = 'UndanganSuratPermintaanPenawaranHarga';
    protected $varClass;
    protected $template;
    public function __construct(string $className, array $data = [])
    {
        $classMap = [
            self::BERITA_ACARA_AANWIJZING => BeritaAcaraAanwijzing::class,
            self::BERITA_ACARA_NEGOSIASI => BeritaAcaraNegosiasi::class,
            self::BERITA_ACARA_PEGUMUMAN_PEMENANG => BeritaAcaraPegumumanPemenang::class,
            self::BERITA_ACARA_PEMBUKAAN_DOKUMEN_PENAWARAN => BeritaAcaraPembukaanDokumenPenawaran::class,
            self::BERITA_ACARA_PEMBUKAAN_DOKUMEN_PENAWARAN_FINANSIAL_DAN_PENGGABUNGAN_NILAI_PENAWARAN => BeritaAcaraPembukaanDokumenPenawaranFinansialDanPenggabunganNilaiPenawaran::class,
            self::BERITA_ACARA_PENILAIAN_FINANSIAL => BeritaAcaraPenilaianFinansial::class,
            self::BERITA_ACARA_PENILAIAN_TEKNIS => BeritaAcaraPenilaianTeknis::class,
            self::IZIN_PELAKSANAAN_PENGADAAN => IzinPelaksanaanPengadaan::class,
            self::PUTUSAN_PELAKSANAAN => PutusanPelaksanaan::class,
            self::UNDANGAN_AANWIJZING => UndanganAanwijzing::class,
            self::UNDANGAN_EAUCTION => UndanganEauction::class,
            self::UNDANGAN_LELANG => UndanganLelang::class,
            self::UNDANGAN_NEGOSIASI => UndanganNegosiasi::class,
            self::UNDANGAN_SURAT_PERMINTAAN_PENAWARAN_HARGA => UndanganSuratPermintaanPenawaranHarga::class,
        ];
        if (!isset($classMap[$className])) {
            throw new Exception("Invalid Document Variables");
        }
        $this->varClass = new $classMap[$className]($data);
        $this->template = '';
    }
    public function setData($data){
        $this->varClass->setData($data);
    }
    public function setTemplate($template){
        $this->template = $template;
    }
    public function generateVariables($template = '') {
        $pattern = '/{{([A-Z0-9_]+)(?:#(\d+))?}}/';//'/{{([A-Z0-9_]+)(?:#(\d+|COMMAS|LIST))?}}/';// '/{{(.*?)}}/'
        if(empty($template)){
            $template = $this->template;
        }
        $vars = array_keys($this->varClass->variables());
        preg_match_all($pattern, $template, $matches, PREG_SET_ORDER);
        foreach ($matches as $match) {
            $searchableVarName = $match[0];
            if(isset($match[2]) && !empty($match[2])){
                $varListKey = '{{' . $match[1] . '#N}}';
            }else{
                $varListKey = '{{' . $match[1] . '}}';
            }
            if (in_array($varListKey, $vars)) {
                $var = [
                    'search' => $searchableVarName,
                    'key' => $varListKey
                ];
                if (isset($match[2])) {
                    $index = 0;
                    if(!empty($match[2])){
                        if(is_numeric($match[2])){
                            if($match[2] > 0){
                                $index = intval($match[2])-1;
                            }
                        }else{
                            $index = $match[2];
                        }
                    }
                    $template = $this->replaceVars($template, $var, $index);
                } else {
                    $template = $this->replaceVars($template, $var);
                }
            }
        } 
        return $template;       
    }
    public function replaceVars($text, $var, $index = 0) {
        $variableMap = $this->varClass->variables();
        if (!isset($variableMap[$var['key']])) {
            throw new Exception('Variable '.$var['search'].' not defined.');
        }
        $parse = explode(':', $variableMap[$var['key']]);
        $method = $parse[0];
        $paramString = $parse[1] ?? null;
        $params = isset($paramString) ? array_map('trim', explode(',', $paramString)) : [];
        $params = array_map(function ($p) use ($index) {
            return $p === 'index' ? $index : $p;
        }, $params);
        $replacement = call_user_func_array([$this->varClass, $method], $params);
        if(is_array($replacement) && empty($replacement)){
            return $text;
        }
        if(is_null($replacement)){
            return $text;
        }
        if($index === 'COMMAS'){
            $replacement = implode( ', ', $replacement);
        }else if($index === 'LIST'){
            $replacement = implode( '<br/> ', $replacement);
        }
        return str_replace($var['search'], $replacement, $text);
    }
    public function getMappedSignatures($params){
        if (method_exists($this->varClass, 'getMappedSignatures')) {
            return call_user_func_array([$this->varClass, 'getMappedSignatures'], $params);
        }
        return null;
    }
}