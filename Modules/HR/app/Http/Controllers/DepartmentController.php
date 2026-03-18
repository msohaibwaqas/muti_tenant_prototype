<?php

namespace Modules\HR\app\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\HR\app\Services\DepartmentService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

/**
 * @group HR
 *
 * Manage HR departments for the current business.
 */
class DepartmentController extends Controller
{
    protected DepartmentService $departmentService;

    public function __construct(DepartmentService $departmentService)
    {
        $this->departmentService = $departmentService;
    }

    /**
     * List all departments.
     * 
     * Returns a list of all departments registered under your business.
     * 
     * @authenticated
     */
    public function index(): JsonResponse
    {
        $departments = $this->departmentService->all();
        return $this->successResponse($departments, 'Departments retrieved successfully.');
    }

    /**
     * Create a new department.
     * 
     * @authenticated
     * @bodyParam name string required The name of the department. Example: Engineering
     */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
        ]);

        $department = $this->departmentService->create($data);
        return $this->successResponse($department, 'Department created successfully.', 201);
    }

    public function show(int $id): JsonResponse
    {
        $department = $this->departmentService->find($id);
        if (!$department) {
            return $this->errorResponse('Department not found.', 404);
        }
        return $this->successResponse($department, 'Department retrieved successfully.');
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $data = $request->validate([
            'name' => 'string|max:100',
        ]);

        $updated = $this->departmentService->update($id, $data);
        if (!$updated) {
            return $this->errorResponse('Department not found or update failed.', 404);
        }

        return $this->successResponse(null, 'Department updated successfully.');
    }

    public function destroy(int $id): JsonResponse
    {
        $deleted = $this->departmentService->delete($id);
        if (!$deleted) {
            return $this->errorResponse('Department not found.', 404);
        }
        return $this->successResponse(null, 'Department deleted successfully.');
    }
}
