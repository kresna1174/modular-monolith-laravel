<?php

namespace Core\Email;

use App\Models\AdmTemplateEmail;
use Core\Auth;

class EmailTemplate
{
    const PATTERN = '/\$\{([^}]+)\}/';

    const TYPE_DISPOSISI_SKT = 1;

    const TYPE_ACTIVATION_VENDOR = 'VNDACTVN';
    const TYPE_UPDATE_PROFILE_VENDOR = 'VNDUPRF';
    const TYPE_ACTIVATION_VENDOR_SKTS = 'VNDSKTS';
    const TYPE_ACTIVATION_VENDOR_FINISH = 'VNDSKT';
    const TYPE_COMMODITY_PERSETUJUAN = 'COMPRICEPERSETUJUAN';
    const TYPE_COMMODITY_REVISI = 'COMPRICEREVISI';
    const TYPE_ASSET = 'ASSET';
    const TYPE_PR = 'PR';
    const TYPE_HPS = 'HPSDSP';
    const TYPE_PENETAPAN_HPS = 'HPS';
    const TYPE_PROPERTI = 'PROPERTI';
    const TYPE_BLACKLIST = 'BLCKLST';
    const TYPE_EVALUASI_REKANAN = 'DISPEREVREK';
    const TYPE_PELAKSANA_PENGADAAN_RFQ = 'PELAKSANA_PENGADAAN_RFQ';
    const TYPE_UNDANGAN_PENGADAAN = 'UNDANGAN_PENGADAAN';
    const TYPE_UNDANGAN_PENAWARAN = 'UNDANGAN_PENAWARAN';
    const TYPE_UNDANGAN_NEGOSIASI_VENDOR = 'UNDANGAN_NEGOSIASI_VENDOR';
    const TYPE_UNDANGAN_BERITA_ACARA_VENDOR = 'UNDANGAN_BERITA_ACARA_VENDOR';
    const TYPE_ADDENDUM = 'ADDENDUM_SPK';
    const TYPE_EVALUASI_REKANAN_CONTRACT = 'EVALUASI_REKANAN_CONTRACT';
    const TYPE_PADI_UMKM_TRANSACTION = 'PADI_UMKM_TRANSACTION';
    const TYPE_PEMBUATAN_DRAFT_SPK = 'PEMBUATAN_DRAFT_SPK';
    const TYPE_PERSETUJUAN_SPK = 'SPKAPPROVAL';
    const TYPE_REVISI_SPK = 'SPKREVISI';
    const TYPE_PEMBAHARUAN_ANGGARAN = 'PEMBAHARUAN_ANGGARAN';
    const TYPE_REVIEW_HPS = 'REVIEW_HPS';
    const TYPE_REJECT_UPDATE_PROFILE_VENDOR = 'UPDATE_PROFILE_VENDOR_SKT';
    const TYPE_REJECT_AKTIVASI_VENDOR_SKT = 'REJECT_AKTIVASI_VENDOR_SKT';
    const TYPE_TOR = 'TOR';
    const TYPE_TOR_DIBATALKAN = 'TOR_DIBATALKAN';
    const TYPE_PERMOHONAN_VENDOR_SKTS = 'PERMOHONAN_SKTS';
    const TYPE_UNDANGAN_EAUCTION = 'UNDANGAN_EAUCTION';

    public static function template($type, array $params)
    {
        $tenantId = config('params.defaultTenantId');

        $tenantId = !empty(Auth::user()->user_name) && !empty(Auth::user()->tenant()->id)
                                ? Auth::user()->tenant()->id
                                : config('params.defaultTenantId');

        $template = AdmTemplateEmail::where('type_email', $type)
        ->where('aktif', AdmTemplateEmail::ACTIVE)
        ->where('tenant_id', $tenantId)
        ->first();

        $content = !empty($template) ? $template->isi_email : null;

        return self::render($content, $params);
    }

    public static function render($content, array $params)
    {
        preg_match_all(self::PATTERN, $content, $matches);

        $keys = $matches[1];

        foreach ($keys as $key) {
            $value = !empty($params[$key]) ? $params[$key] : '';
            $content = str_replace('${'.$key.'}', $value, $content);
        }

        return $content;
    }
}
