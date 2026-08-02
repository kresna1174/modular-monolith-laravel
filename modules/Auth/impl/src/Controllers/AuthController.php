<?php

namespace Modules\Auth\Impl\Controllers;

use Core\Controllers\ApiController;
use Modules\Auth\Impl\Services\Interfaces\AuthServiceInterface;
use Throwable;

class AuthController extends ApiController
{
    protected AuthServiceInterface $service;

    public function __construct(AuthServiceInterface $service)
    {
        $this->service = $service;
    }

    public function token()
    {
        try {
            $params = request()->input();
            $result = $this->service->token($params);
            return $this->response($result);
        } catch (Throwable $e) {
            return $this->error($e);
        }
    }
}

?>
