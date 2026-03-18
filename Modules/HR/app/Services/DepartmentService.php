<?php

namespace Modules\HR\app\Services;

use App\Services\BaseService;
use Modules\HR\app\Models\Department;

class DepartmentService extends BaseService
{
    public function __construct(Department $department)
    {
        $this->model = $department;
    }
}
