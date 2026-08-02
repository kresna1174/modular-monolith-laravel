<?php

namespace Core;

use App\Models\VndActivation;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;

class NumberHelper {

    public static function numberValue($params)
    {
        if (!is_numeric($params)) {
            $parse = explode(',', $params);
            $result = str_replace('.', '', $parse[0]);
            if (is_numeric($result)) {
                if (isset($parse[1])) {
                    $result .= '.' . $parse[1];
                }
                return (float)$result;
            } else {
                return 0;
            }
        } else {
            return $params;
        }
    }

    public static function numberFormat($params)
    {
        if (is_infinite($params)) {
            return '∞';
        }

        if (!is_numeric($params)) {
            return $params;
        }

        $result = explode('.', $params);

        if (count($result) > 1) {
            if ($result[1] == '00') {
                return $result[0];
            } else {
                return number_format($params, 2, ',', '.');
            }
        }

        return $params;
    }

    public static function generateNumber($reff, string $featureCode, string $divisionCode = '')
    {
        $reff = new $reff();
        $countOfReff = $reff->whereYear('created_at', date('Y'))->count();
        $sequence = $countOfReff + 1;
        return $featureCode.'.'.$divisionCode.'.'.date('Y').sprintf('%02d', date('m')).'.'.sprintf('%05d', $sequence);
    }

    public static function generateNumberSPK($reff, string $kodeSandiUker, $divisi)
    {
        if (!$divisi?->group_code) {
            throw new BadRequestException('Kode Group belum ditentukan, silahkan hubungi administrator!.');
        }
        $spkTypeCode = 'B';
        $spkStageCode = 'P';
        $month = date('m');
        $year = date('Y');
        $model = new $reff();
        $result = $model->selectRaw("COALESCE(MAX(split_part(contract_number, '.', 2)::int), 0) AS max_sequence")
            ->whereRaw("split_part(contract_number, '/', 5) = ?", [$year])
            ->whereRaw("split_part(split_part(contract_number, '-', 2), '/', 1) = ?", [$divisi->group_code])
            ->first();
        $sequence = $result->max_sequence + 1;
        return $spkTypeCode.'.'.$sequence.'.'.$spkStageCode.'-'.$divisi->group_code.'/'.$kodeSandiUker.'/'.$month.'/'.$year;
    }

    public static function generateNumberVendorActivationMigration(string $featureCode)
    {
        $vendorActivation = VndActivation::where(DB::raw('SUBSTRING(pengajuan_id_tdr, 1, 6)'), $featureCode)
                    ->max('pengajuan_id_tdr');
        if (empty($vendorActivation)) {
            return $featureCode.'00001';
        }

        $lastNumber = $vendorActivation;
        $lastNumber = (int)str_replace($featureCode, '', $lastNumber) + 1;
        if ($lastNumber < 10) {
            return $featureCode.'0000'.$lastNumber;
        }
        if ($lastNumber < 100) {
            return $featureCode.'000'.$lastNumber;
        }
        if ($lastNumber < 1000) {
            return $featureCode.'00'.$lastNumber;
        }
        if ($lastNumber < 10000) {
            return $featureCode.'0'.$lastNumber;
        }
        if ($lastNumber < 100000) {
            return $featureCode.$lastNumber;
        }
    }

    public static function generateNumberHPS($reff, string $featureCode, string $divisionCode = '')
    {
        $reff = new $reff();
        $countOfReff = $reff->whereYear('created_at', date('Y'))->count();
        $sequence = $countOfReff + 1;
        return $featureCode.'.'.$divisionCode.date('Y').sprintf('%02d', date('m')).'.'.sprintf('%05d', $sequence);
    }

    public static function generateNumberAddendum($number, string $divisionCode = '', $reff = null)
    {
        $explodeNumber = explode('-', $number);
        $implodeNumber = implode('.', $explodeNumber);
        $explodeNumber = explode('.', $implodeNumber);

        if (!isset($explodeNumber[4])) {
            $reff = new $reff();
            $maxNumber = $reff->selectRaw('MAX(contract_number) as max_number')->where('contract_number', 'like', '%'.'ADD.'.$divisionCode.'%')->first()->max_number;
            if ($maxNumber) {
                $explodeLastNumber = explode('-', $maxNumber);
                $implodeLastNumber = implode('.', $explodeLastNumber);
                $explodeLastNumber = explode('.', $implodeLastNumber);
                $explodeLastNumber[2] = date('Ym');
                $counter = (int)trim($explodeLastNumber[3]);
                $explodeLastNumber[3] = self::counterFormat($counter + 1);
                unset($explodeLastNumber[4]);

                return implode('.', $explodeLastNumber).'-001';
            } else {
                $explodeNumber[0] = 'ADD';
                $explodeNumber[1] = $divisionCode;
                $explodeNumber[2] = date('Ym');
                $explodeNumber[3] = self::counterFormat(1);

                return implode('.', $explodeNumber).'-001';
            }
        } else {
            $reff = new $reff();
            $maxNumber = $reff->selectRaw('MAX(contract_number) as max_number')->where('contract_number', 'like', '%'.'ADD.'.$divisionCode.'%')->first()->max_number;
            if ($maxNumber) {
                $explodeNumber[0] = 'ADD';
                $explodeNumber[1] = $divisionCode;
                $explodeNumber[2] = date('Ym');
                $counter = (int)trim($explodeNumber[4]);
                unset($explodeNumber[4]);

                return implode('.', $explodeNumber).'-'.self::counterFormat($counter + 1, 'counter');
            } else {
                if ($divisionCode != $explodeNumber[1]) {
                    $explodeNumber[3] = self::counterFormat(1);
                }
                $explodeNumber[0] = 'ADD';
                $explodeNumber[1] = $divisionCode;
                $explodeNumber[2] = date('Ym');

                unset($explodeNumber[4]);
                return implode('.', $explodeNumber).'-001';
            }
        }
    }

    public static function generateSubNumber($uuid, $reff) {
        $reff = new $reff();

        $tender = $reff->where('uuid', $uuid)->firstOrFail();

        $baseNumber = preg_replace('/-\d+$/', '', $tender->ptm_number);

        // Find the last child with same baseNumber
        $lastChild = $reff->where('ptm_number', 'LIKE', $baseNumber . '-%')
            ->where('tenant_id', $tender->tenant_id) // important for uniqueness
            ->lockForUpdate()
            ->orderByDesc('id')
            ->first();

        if ($lastChild && preg_match('/-(\d+)$/', $lastChild->ptm_number, $matches)) {
            $seq = intval($matches[1]) + 1;
        } else {
            $seq = 1;
        }

        return $baseNumber . '-' . $seq;
    }



    public static function terbilang($number)
    {
        $number = abs($number);
        $words = ["", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas"];
        $temp = "";

        if ($number < 12) {
            $temp = $words[$number];
        } elseif ($number < 20) {
            $temp = self::terbilang($number - 10) . " belas";
        } elseif ($number < 100) {
            $temp = self::terbilang(intval($number / 10)) . " puluh";
            $sisa = $number % 10;
            if ($sisa > 0) {
                $temp .= " " . self::terbilang($sisa);
            }
        } elseif ($number < 200) {
            $temp = "seratus";
            $sisa = $number - 100;
            if ($sisa > 0) {
                $temp .= " " . self::terbilang($sisa);
            }
        } elseif ($number < 1000) {
            $temp = self::terbilang(intval($number / 100)) . " ratus";
            $sisa = $number % 100;
            if ($sisa > 0) {
                $temp .= " " . self::terbilang($sisa);
            }
        } elseif ($number < 2000) {
            $temp = "seribu";
            $sisa = $number - 1000;
            if ($sisa > 0) {
                $temp .= " " . self::terbilang($sisa);
            }
        } elseif ($number < 1000000) {
            $temp = self::terbilang(intval($number / 1000)) . " ribu";
            $sisa = $number % 1000;
            if ($sisa > 0) {
                $temp .= " " . self::terbilang($sisa);
            }
        } elseif ($number < 1000000000) {
            $temp = self::terbilang(intval($number / 1000000)) . " juta";
            $sisa = $number % 1000000;
            if ($sisa > 0) {
                $temp .= " " . self::terbilang($sisa);
            }
        } elseif ($number < 1000000000000) {
            $temp = self::terbilang(intval($number / 1000000000)) . " miliar";
            $sisa = $number % 1000000000;
            if ($sisa > 0) {
                $temp .= " " . self::terbilang($sisa);
            }
        } else {
            $temp = "angka terlalu besar";
        }

        return trim(preg_replace('/\s+/', ' ', $temp));
    }

    protected static function counterFormat($number, $type = 'div_counter')
    {
        if ($type != 'div_counter') {
            if ($number < 10) {
                $number = '00'.$number;
            } elseif ($number > 10 && $number < 1000) {
                $number = '0'.$number;
            }

            return $number;
        }

        if ($number < 10) {
            $number = '0000'.$number;
        } elseif ($number > 10 && $number < 1000) {
            $number = '000'.$number;
        } elseif ($number > 1000 && $number < 10000) {
            $number = '00'.$number;
        } elseif ($number > 10000 && $number < 100000) {
            $number = '0'.$number;
        }

        return $number;
    }

}
