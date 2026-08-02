<?php

namespace Core;

use App\Models\AdmDelegasi;
use App\Models\AdmEmployee;
use App\Models\AdmUser;
use App\Models\UserGroup as UserGroupModel;
use Illuminate\Support\Facades\DB;

class UserGroup
{
    protected $criteria;
    protected $jobTitle;
    protected $deptCode;
    protected $dept;
    protected $division;
    protected $divisionCode;
    protected $tipeKantor;
    protected $posName;
    protected $posCode;
    protected $orgCode;
    protected $area;
    protected $readDelegation = true;

    public function __construct($userGroup, $readDelegation = true)
    {
        if (is_array($userGroup)) {
            $this->setCriteria($userGroup);
        } else {
            $userGroupSetting = $this->getUserGroupSetting($userGroup);            
            $this->setCriteria($userGroupSetting);
        }


        $this->readDelegation = $readDelegation;
    }

    public function getUserGroupSetting($userGroup)
    {
        $userGroup = UserGroupModel::where('code', $userGroup)->first();        
        $criteria = [];
        foreach ($userGroup->userGroupSetting as $setting) {
            if ($setting->setting_type == 'criteria') {
                $criteria[$setting->setting_key] = $setting->value;
            }
        }
        
        return $criteria;
    }

    public function setCriteria($criteria)
    {
        $this->criteria = $criteria;

        if (!empty($criteria['job_title'])) {
            $this->jobTitle = is_array($criteria['job_title']) ? $criteria['job_title'] : [$criteria['job_title']];
        }

        if (!empty($criteria['dept_name'])) {
            $this->dept = is_array($criteria['dept_name']) ? $criteria['dept_name'] : [$criteria['dept_name']];
        }

        if (!empty($criteria['dept_code'])) {
            $this->deptCode = is_array($criteria['dept_code']) ? $criteria['dept_code'] : [$criteria['dept_code']];
        }

        if (!empty($criteria['div_name'])) {
            $this->division = is_array($criteria['div_name']) ? $criteria['div_name'] : [$criteria['div_name']];
        }

        if (!empty($criteria['div_code'])) {
            $this->divisionCode = is_array($criteria['div_code']) ? $criteria['div_code'] : [$criteria['div_code']];
        }

        if (!empty($criteria['tipe_kantor'])) {
            $this->tipeKantor = is_array($criteria['tipe_kantor']) ? $criteria['tipe_kantor'] : [$criteria['tipe_kantor']];
        }

        if (!empty($criteria['area'])) {
            $this->area = is_array($criteria['area']) ? $criteria['area'] : [$criteria['area']];
        }
    
        if (!empty($criteria['pos_name'])) {
            $this->posName = is_array($criteria['pos_name']) ? $criteria['pos_name'] : [$criteria['pos_name']];
        }

        if (!empty($criteria['pos_code'])) {
            $this->posCode = is_array($criteria['pos_code']) ? $criteria['pos_code'] : [$criteria['pos_code']];
        }

        if (!empty($criteria['org_code'])) {
            $this->orgCode = is_array($criteria['org_code']) ? $criteria['org_code'] : [$criteria['org_code']];
        }

    }

    public function setReadDelegation($readDelegation)
    {
        $this->readDelegation = $readDelegation;
    }

    public function criteria()
    {
        return $this->criteria;
    }

    protected function querySet($delegations = null)
    {                    
        $querySet = AdmUser::query()
            ->select(['adm_user.*', 'adm_employee.email', QueryHelper::decryptedQuerySelect('complete_name','adm_user', 'complete_name')])
            ->join('adm_employee', 'adm_employee.id', '=', 'adm_user.employeeid')
            ->join('adm_employee_pos as aep', function ($join) {
                $join->on('aep.employee_id', '=', 'adm_employee.id')
                    ->where('aep.is_active', '1')
                    ->where('aep.is_main_job', '1');
            })            
            ->join('adm_pos', 'adm_pos.pos_id', '=', 'aep.pos_id')
            ->join('adm_dept', 'adm_dept.dept_code', '=', 'adm_employee.org_unit')
            ->join('adm_divisi', 'adm_divisi.div_code', '=', 'adm_dept.div_code')
            ->join('adm_district', function($join) {
                $join->on('adm_district.district_code', '=', 'adm_employee.branch');
                $join->on('adm_district.kode_area', '=', 'adm_employee.area');
                $join->on('adm_district.kode_sub_area', '=', 'adm_employee.sub_area');
            })
            ->join('adm_tenant', 'adm_tenant.id', '=', 'adm_pos.tenant_id')            
            ->leftJoin('adm_employee_type', 'adm_employee_type.employee_type_id', '=', 'adm_employee.employee_type_id');

        if ($this->jobTitle || $this->dept || $this->deptCode || $this->division || $this->divisionCode || $this->tipeKantor || $this->posName || $this->posCode || $this->orgCode || $this->area || ($this->readDelegation && $delegations)) 
        {
            $jobTitle = $this->jobTitle;
            $dept = $this->dept;
            $deptCode = $this->deptCode;
            $division = $this->division;
            $divisionCode = $this->divisionCode;
            $tipeKantor = $this->tipeKantor;
            $posName = $this->posName;
            $posCode = $this->posCode;
            $orgCode = $this->orgCode;
            $area = $this->area;
            $readDelegation = $this->readDelegation;            
            $querySet->where(function($builder) use($jobTitle, $dept, $deptCode, $division, $divisionCode, $tipeKantor, $posName, $posCode, $orgCode, $area, $readDelegation, $delegations) {
                $builder->where(function($builder) use($jobTitle, $dept, $deptCode, $division, $divisionCode, $tipeKantor, $posName, $posCode, $orgCode, $area) {
                    if ($jobTitle) {
                        $jobTitle = array_map('strtolower', $jobTitle);
                        $builder->where(function($builder) use ($jobTitle) {
                            $builder->whereIn(DB::raw('LOWER(adm_pos.job_title)'), $jobTitle)
                                ->orWhere(DB::raw("(SELECT count(1) FROM employee_jobtitle WHERE employee_jobtitle.employee_id=adm_user.employeeid AND LOWER(jobtitle) IN ('".implode("','", $jobTitle)."'))"), '>', 0);
                        });
                    }
                            
                    if ($dept) {
                        $dept = array_map('strtolower', $dept);
                        $builder->whereIn(DB::raw('LOWER(adm_dept.dept_name)'), $dept);
                    }
    
                    if ($deptCode) {
                        $builder->whereIn('adm_dept.dept_code', $deptCode);
                    }
    
                    if ($division) {
                        $division = array_map('strtolower', $division);
                        $builder->whereIn(DB::raw('LOWER(adm_divisi.div_name)'), $division);
                    }

                    if ($divisionCode) {                        
                        $builder->whereIn('adm_divisi.div_code', $divisionCode);
                    }

                    if ($tipeKantor) {
                        $tipeKantor = array_map('strtolower', $tipeKantor);
                        $builder->whereIn(DB::raw('LOWER(adm_district.tipe_kantor)'), $tipeKantor);
                    }

                    if ($area) {
                        $area = array_map('strtolower', $area);
                        $builder->whereIn(DB::raw('LOWER(adm_district.area)'), $area);
                    }

                    if ($posName) {
                        $posName = array_map('strtolower', $posName);
                        $builder->whereIn(DB::raw('LOWER(adm_pos.pos_name)'), $posName);
                    }

                    if ($posCode) {                        
                        $builder->whereIn('adm_pos.pos_code', $posCode);
                    }

                    if ($orgCode) {                        
                        $builder->whereIn('adm_pos.org_code', $orgCode);
                    }
                });

                if ($readDelegation && $delegations) {
                    $delegationEmployeeIds = $delegations->pluck('to')->toArray();
                    if ($delegationEmployeeIds) {
                        $builder->orWhere('adm_user.employeeid', $delegationEmployeeIds);
                    }
                }                
            });            
        }       

        
        return $querySet;
    }

    public function getUser($date = null)
    {                
        if ($this->readDelegation) {
            $date ??= date('Y-m-d H:i:s');            
            $querySet = $this->querySet($this->getDelegation($date));
        } else {
            $querySet = $this->querySet();
        }

        return $querySet->get();
    }

    public function findUser(int $id, $date = null)
    {                
        if ($this->readDelegation) {
            $date ??= date('Y-m-d H:i:s');            
            $querySet = $this->querySet($this->getDelegation($date));
        } else {
            $querySet = $this->querySet();
        }                        

        return $querySet->find($id);
    }    

    public function getUserId($date = null)
    {
        $users = $this->getUser($date);        
        return $users->pluck('id')->toArray();
    }

    public function getUserEmail($date = null)
    {
        $users = $this->getUser($date);
        return $users->pluck('email')->toArray();
    }

    protected function getDelegation($date)
    {        
        $employeeIds = $this->querySet()->get()->pluck('employeeid')->toArray();          
        $delegations = AdmDelegasi::whereIn('from', $employeeIds)
            ->where('start_date', '<=', $date)
            ->where('end_date', '>=', $date)
            ->where('isActive', AdmDelegasi::STATUS_AKTIF)
            ->get();            
        
        return $delegations;        
    }
}