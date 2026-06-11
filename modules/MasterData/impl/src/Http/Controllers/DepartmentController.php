<?php

namespace Modules\MasterData\Impl\Http\Controllers;

use Illuminate\Routing\Controller;
use Modules\MasterData\Impl\Services\Interfaces\DepartmentServiceInterface;

class DepartmentController extends Controller
{
    protected DepartmentServiceInterface $service;

    public function __construct(DepartmentServiceInterface $departmentService)
    {
        $this->service = $departmentService;
    }

    public function index()
    {
        return response()->json($this->service->get());
    }
}
