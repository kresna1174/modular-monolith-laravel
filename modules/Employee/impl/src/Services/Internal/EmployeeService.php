<?php

namespace Modules\Employee\Impl\Services\Internal;

use Core\Services\Interfaces\ResourceManagerServiceInterface;
use Core\Services\Interfaces\WithUserObjectServiceInterface;
use Core\Services\ResourceManagerService;
use Core\Services\Traits\UserObjectServiceTrait;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Exception\BadRequestException;
use Modules\Employee\Impl\Models\EmployeeRole;
use Modules\Employee\Impl\Repositories\EmployeeRepository;
use Modules\Employee\Impl\Repositories\Interfaces\EmployeeRepositoryInterface;
use Modules\Employee\Impl\Services\Interfaces\EmployeeServiceInterface;
use Modules\Employee\Impl\Validations\EmployeeValidation;
use Modules\User\Client\UserClientInterface;

class EmployeeService extends ResourceManagerService implements ResourceManagerServiceInterface, EmployeeServiceInterface, WithUserObjectServiceInterface
{
    use UserObjectServiceTrait;

    protected UserClientInterface $userClient;

    public function __construct(EmployeeRepositoryInterface $repository, UserClientInterface $userClient)
    {
        parent::__construct($repository);
        $this->userClient = $userClient;
    }

    public function validator($params = [])
    {
        return new EmployeeValidation($params);
    }

    public function store(array $params = [])
    {
        $this->validator($params)->validate('store');

        return DB::transaction(function () use ($params) {
            // Generate UUID if not provided
            $params['uuid'] ??= (string) Str::uuid();

            // Set default created_by if none is present (for testing/seeding)
            $params['created_by'] ??= 1;

            $result = $this->repository->store($params);

            if (!$result) {
                throw new BadRequestException('Failed to save data.');
            }

            // Sync multiple roles (pivot table) manually via Model
            if (isset($params['roles']) && is_array($params['roles'])) {
                EmployeeRole::where('employee_id', $result->id)->delete();

                foreach ($params['roles'] as $roleId) {
                    EmployeeRole::create([
                        'employee_id' => $result->id,
                        'role_id' => $roleId,
                    ]);
                }
            }

            // Create user via User module client
            $this->userClient->createUser([
                'uuid' => $result->uuid,
                'name' => $result->name,
                'email' => $result->email,
                'password' => $params['password'] ?? 'password123',
                'created_by' => $result->created_by,
            ]);

            return $result;
        });
    }

    public function destroy($id)
    {
        return DB::transaction(function () use ($id) {
            $employee = $this->repository->findOrFail($id);

            // Delete corresponding user from User module client
            $this->userClient->deleteUserByUuid($employee->uuid);

            // Explicitly delete pivot roles to ensure database cleanup
            EmployeeRole::where('employee_id', $employee->id)->delete();

            // Delete the employee record
            $result = $this->repository->destroy($id);

            if (!$result) {
                throw new BadRequestException('Failed to delete data.');
            }

            return $result;
        });
    }

    public function get(int $limit = null)
    {
        return $this->repository->dataProvider([
            'pagination' => ['pageSize' => 50],
            'sort' => ['id' => EmployeeRepository::SORT_ASC]
        ])->get($limit);
    }
}

?>
