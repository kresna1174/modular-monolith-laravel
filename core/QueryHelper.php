<?php

namespace Core;

use Illuminate\Support\Facades\DB;

class QueryHelper {

    public static function buildSelect(array $select, string $table = null)
    {
        $selectedColumn = [];

        foreach ($select as $column) {
            if (is_array($column)) {
                foreach ($column[1] as $attr) {
                    if ($attr == '*') {
                        $selectedColumn[] = $column[0].'.'.$attr;
                    } elseif (is_array($attr)) {
                        $selectedColumn[] = self::decryptedQuerySelect($attr[0],$column[0],$attr[1]);
                    } else {
                        $selectedColumn[] = self::decryptedQuerySelect($attr,$column[0],$column[0].'_'.$attr);
                    }
                }
            } else {
                $selectedColumn[] = self::decryptedQuerySelect($column, $table,$column);
            }
        }

        return $selectedColumn;
    }

    public static function isEncryptedColumn($table, $column){
        $columnEncrypted = [
            'adm_user' => ['complete_name' => 'alpha'],
            'adm_employee' => ['fullname' => 'alpha'],
            'emp_from' => ['fullname' => 'alpha'],
            'emp_to' => ['fullname' => 'alpha'],
            'user_login' => ['name' => 'alpha'],
            'pic_user' => ['complete_name' => 'alpha'],
            'pic_user_skts' => ['complete_name' => 'alpha'],
            'pemrakarsa' => ['complete_name' => 'alpha'],
            'employee' => ['fullname' => 'alpha'],
            'creator' => ['complete_name' => 'alpha'],
            'updater' => ['complete_name' => 'alpha'],
            'user_pr' => ['complete_name' => 'alpha'],
            'user_tender' => ['complete_name' => 'alpha'],
            'maker_pr' => ['complete_name' => 'alpha'],
            'curr_user' => ['complete_name' => 'alpha'],
            'usr_session' => ['name' => 'alpha'],
            'adm_user_pelaksana' => ['complete_name' => 'alpha'],
        ];
        return isset($columnEncrypted[$table][$column]) ? $columnEncrypted[$table][$column] : false;
    }

    public static function decryptedQuerySelect($column, $table = null, $as = null, $stringReturn = false) {
        $encrypted = self::isEncryptedColumn($table, $column);
        if ($encrypted) {
            if($stringReturn){
                return  'voltaccess("'.$table.'"."'.$column.'",\''.$encrypted.'\')';
            }else{
                return empty($as) ? DB::raw('voltaccess("'.$table.'"."'.$column.'",\''.$encrypted.'\')') : DB::raw('voltaccess("'.$table.'"."'.$column.'",\''.$encrypted.'\') as '.$as);
            }
        } else {
            $column = empty($table) ? $column : '"'.$table.'"."'.$column.'"';
            if($stringReturn){
                return $column;
            }else{
                return DB::raw($column.' as '.'"'.$as.'"');
            }
        }
    }
}
