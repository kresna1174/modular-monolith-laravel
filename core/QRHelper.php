<?php

namespace Core;

use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QRHelper {

    public static function generateQrCode($params)
    {
        $qrCode = QrCode::size(80)->generate($params);
        $qrCodePath = storage_path('app/temp/qrcode'.time().'_'.Str::random(6).'.png');
        \File::put($qrCodePath, $qrCode);
        return $qrCodePath;
    }

    public static function generateQrCodeBase64($params)
    {
        $qrCode = QrCode::size(80)->generate($params);

        return 'data:image/svg+xml;base64,' . base64_encode($qrCode);
    }
}