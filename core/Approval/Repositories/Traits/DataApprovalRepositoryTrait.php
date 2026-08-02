<?php

namespace Core\Approval\Repositories\Traits;

use Illuminate\Support\Facades\DB;

trait DataApprovalRepositoryTrait {

    public function querySetWithApproval($querySet, $table = null, $ref = null, $tableId=null) {
        $table ??= $this->model()->getTable();
        $ref ??= get_class($this->model());
        $tableId ??= 'id';
        $querySet->leftJoin(DB::raw("(SELECT approval_request.* FROM (
                SELECT max(id) as id, ref, ref_id
                FROM approval_request
                WHERE ref='".$ref."'
                GROUP BY ref, ref_id
            ) last_approval_request
            JOIN approval_request ON approval_request.id = last_approval_request.id
                AND approval_request.ref = last_approval_request.ref
                AND approval_request.ref_id = last_approval_request.ref_id) approval_request"), function($join) use ($table, $ref, $tableId) {
                    $join->on('approval_request.ref', '=', DB::raw("'".$ref."'"));
                    $join->on('approval_request.ref_id' , '=', $table.'.'.$tableId);
                })
                ->leftJoin('approval_request_node', 'approval_request_node.id' ,'=' , 'approval_request.approval_node_id');

        return $querySet;
    }
}
