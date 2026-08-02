<?php

namespace Core\Repositories\Traits;

use Illuminate\Support\Facades\DB;

trait AuthorRepositoryTrait {

    public function querySetWithAuthor($querySet) {    
        $querySet->addSelect(['creator.complete_name as creator_complete_name', 'updater.complete_name as updater_complete_name']);
        return $querySet
            ->leftJoin(DB::raw('adm_user creator'), 'creator.id', '=', $this->model()->getTable().'.created_by')
            ->leftJoin(DB::raw('adm_user updater'), 'updater.id', '=', $this->model()->getTable().'.updated_by');
    }
}