<?php
namespace Core\DocumentGenerator\Variable;

use Modules\User\Client\Repositories\Interfaces\UserRepositoryInterface;
use Core\Approval\Models\ApprovalRequestNode;
use Core\QRHelper;

class CoreVariables {
    protected $data;
    const VARIABLE_NAMA_KETUA_NUM = '{{NAMA_KETUA#N}}';
    const VARIABLE_KETUA_PANITIA_NUM = '{{KETUA_PANITIA#N}}';
    const VARIABLE_JABATAN_KETUA_NUM = '{{JABATAN_KETUA#N}}';
    const VARIABLE_DIVISI_KETUA_NUM = '{{DIVISI_KETUA#N}}';
    const VARIABLE_TTD_KETUA = '{{TTD_KETUA}}';
    const VARIABLE_NAMA_SEKRETARIS = '{{NAMA_SEKRETARIS}}';
    const VARIABLE_SEKRETARIS_PANITIA = '{{SEKRETARIS_PANITIA}}';
    const VARIABLE_JABATAN_SEKRETARIS = '{{JABATAN_SEKRETARIS}}';
    const VARIABLE_DIVISI_SEKRETARIS = '{{DIVISI_SEKRETARIS}}';
    const VARIABLE_TTD_SEKRETARIS = '{{TTD_SEKRETARIS}}';
    const VARIABLE_NAMA_PEMUTUS_NUM = '{{NAMA_PEMUTUS#N}}';
    const VARIABLE_JABATAN_PEMUTUS_NUM = '{{JABATAN_PEMUTUS#N}}';
    const VARIABLE_DIVISI_PEMUTUS_NUM = '{{DIVISI_PEMUTUS#N}}';
    const VARIABLE_TTD_PEMUTUS = '{{TTD_PEMUTUS}}';
    const VARIABLE_TANGGAL_APPROVAL_PEMUTUS_NUM = '{{TANGGAL_APPROVAL_PEMUTUS#N}}';
    const VARIABLE_AKSI_PEMUTUS = '{{AKSI_PEMUTUS#N}}';
    const VARIABLE_KOMENTAR_PEMUTUS = '{{KOMENTAR_PEMUTUS#N}}';
    const VARIABLE_TANGGAL_PERSETUJUAN_PEMUTUS = '{{TANGGAL_PERSETUJUAN_PEMUTUS#N}}';
    const VARIABLE_TTD_PEMUTUS_NUM = '{{TTD_PEMUTUS#N}}';
    const VARIABLE_TTD_KETUA_NUM = '{{TTD_KETUA#N}}';
    const VARIABLE_NAMA_KETUA_KOMITE = '{{NAMA_KETUA_KOMITE}}';
	const VARIABLE_JABATAN_KETUA_KOMITE = '{{JABATAN_KETUA_KOMITE}}';
	const VARIABLE_DIVISI_KETUA_KOMITE = '{{DIVISI_KETUA_KOMITE}}';
	const VARIABLE_AKSI_KETUA_KOMITE = '{{AKSI_KETUA_KOMITE}}';
	const VARIABLE_KOMENTAR_KETUA_KOMITE = '{{KOMENTAR_KETUA_KOMITE}}';
	const VARIABLE_TANGGAL_PERSETUJUAN_KETUA_KOMITE = '{{TANGGAL_PERSETUJUAN_KETUA_KOMITE}}';
	const VARIABLE_TTD_KETUA_KOMITE = '{{TTD_KETUA_KOMITE}}';
	const VARIABLE_NAMA_SEKRETARIS_KOMITE = '{{NAMA_SEKRETARIS_KOMITE}}';
	const VARIABLE_JABATAN_SEKRETARIS_KOMITE = '{{JABATAN_SEKRETARIS_KOMITE}}';
	const VARIABLE_DIVISI_SEKRETARIS_KOMITE = '{{DIVISI_SEKRETARIS_KOMITE}}';
	const VARIABLE_AKSI_SEKRETARIS_KOMITE = '{{AKSI_SEKRETARIS_KOMITE}}';
	const VARIABLE_KOMENTAR_SEKRETARIS_KOMITE = '{{KOMENTAR_SEKRETARIS_KOMITE}}';
	const VARIABLE_TANGGAL_PERSETUJUAN_SEKRETARIS_KOMITE = '{{TANGGAL_PERSETUJUAN_SEKRETARIS_KOMITE}}';
	const VARIABLE_TTD_SEKRETARIS_KOMITE = '{{TTD_SEKRETARIS_KOMITE}}';
	const VARIABLE_NAMA_ANGGOTA_KOMITE_NUM = '{{NAMA_ANGGOTA_KOMITE#N}}';
	const VARIABLE_JABATAN_ANGGOTA_KOMITE_NUM = '{{JABATAN_ANGGOTA_KOMITE#N}}';
	const VARIABLE_DIVISI_ANGGOTA_KOMITE_NUM = '{{DIVISI_ANGGOTA_KOMITE#N}}';
	const VARIABLE_AKSI_ANGGOTA_KOMITE_NUM = '{{AKSI_ANGGOTA_KOMITE#N}}';
	const VARIABLE_KOMENTAR_ANGGOTA_KOMITE_NUM = '{{KOMENTAR_ANGGOTA_KOMITE#N}}';
	const VARIABLE_TANGGAL_PERSETUJUAN_ANGGOTA_KOMITE_NUM = '{{TANGGAL_PERSETUJUAN_ANGGOTA_KOMITE#N}}';
	const VARIABLE_TTD_ANGGOTA_KOMITE_NUM = '{{TTD_ANGGOTA_KOMITE#N}}';
	const VARIABLE_AKSI_PEMUTUS_NUM = '{{AKSI_PEMUTUS#N}}';
	const VARIABLE_KOMENTAR_PEMUTUS_NUM = '{{KOMENTAR_PEMUTUS#N}}';
	const VARIABLE_TANGGAL_PERSETUJUAN_PEMUTUS_NUM = '{{TANGGAL_PERSETUJUAN_PEMUTUS#N}}';

    public function __construct($data) {
        $this->data = $data;
    }
    public function variables() {
        return [];
    }
    public function setData($data){
        $this->data = $data;
    }
    public function getValue($name, $index = null) {
        if (!isset($this->data[$name])) {
            return [];
        }
        if (!is_null($index)) {
            if (in_array($index, ['COMMAS', 'LIST'])) {
                return $this->data[$name];
            }
            if (!isset($this->data[$name][$index])) {
                return [];
            }
            return $this->data[$name][$index];
        }
        return $this->data[$name];
    }
    public function getMappedSignatures(array $signatures, string $qrPurpose = 'Putusan Pelaksanaan', $reffCode = null, $isQrBase64 = false){
        if(empty($signatures) || !is_array($signatures)){
            return [];
        }
        $mappedSignatures = [];
        $userRepository = app()->make(UserRepositoryInterface::class);
        foreach ($signatures as $key => $appr) {
            $apprData = $userRepository->findUserById($appr['user_id']);
            $posData = $apprData->mainPosition->position;
            $name = $apprData->complete_name;
            $position = $posData->pos_name;
            $actionLabel = config('transactionmanager.'.$reffCode.'.response') ?? [];
            $actionStatus = config('transactionmanager.'.$reffCode.'.approvalManager.responseReverseAction')[$appr['status']] ?? null;
            $action = $actionLabel[$actionStatus] ?? null;
            $mappedSignatures['name'][$key] = $name;
            $mappedSignatures['position'][$key] = $position;
            $mappedSignatures['division'][$key] = $apprData->employee->divisi->div_name;
            $mappedSignatures['approved_date'][$key] = !empty($appr['approved_at']) ? date('d-m-Y', strtotime($appr['approved_at'])) : '-';
            $mappedSignatures['action'][$key] = $action;
            $mappedSignatures['komentar'][$key] = $appr['notes'] ?? null;
            $mappedSignatures['qr_code'][$key] = null;
            if (!empty($reffCode)) {
                $mappedSignatures['action'][] = $action;
            }
            if ($appr['status'] == ApprovalRequestNode::STATUS_APPROVED) {
                if ($isQrBase64) {
                    $qr = QRHelper::generateQrCodeBase64(
                        (substr($apprData->user_name, 0, 2) == '00' ? substr($apprData->user_name, 2): $apprData->user_name)
                        .' | '.$apprData->employee->fullname
                        .' - '.$apprData->employee->add_area
                        .' | '.$position
                        .' - '.$qrPurpose
                    );
                } else {
                    $qr = QRHelper::generateQrCode(
                        (substr($apprData->user_name, 0, 2) == '00' ? substr($apprData->user_name, 2): $apprData->user_name)
                        .' | '.$apprData->employee->fullname
                        .' - '.$apprData->employee->add_area
                        .' | '.$position
                        .' - '.$qrPurpose
                    );
                }
                $mappedSignatures['signatures'][$key] = [
                    'name' => $name,
                    'position' => $position,
                    'qr_code' => '<img src="'.$qr.'">',
                ];

                $mappedSignatures['qr_code'][$key] = $isQrBase64 ? $qr :  '<img src="'.$qr.'">';
            }
        }
        return $mappedSignatures;
    }
    public function getTableSignature($name, $index = null){
        $signatures = $this->getValue($name);
        if(empty($signatures)){
            return [];
        }
        $table = '';
        foreach(array_chunk($signatures, 3) as $chunk){
            $count = count($chunk);
            $width = floor(100 / $count);
            $table .= '<table width="100%" border="0" cellspacing="10" cellpadding="0">';
            $table .= '<tr>';
            foreach ($chunk as $signature) {
                $table .= '<td width="'.$width.'%" valign="top">';
                $table .= '<table border="0" width="100%" cellpadding="5">';
                $table .= '<tr><td>'.$signature['qr_code'].'</td></tr>';
                $table .= '<tr><td>'.$signature['name'].'</td></tr>';
                $table .= '<tr><td>'.$signature['position'].'</td></tr>';
                $table .= '</table>';
                $table .= '</td>';
            }
            $table .= '</tr>';
            $table .= '</table>';
        }
        return $table;
    }
}