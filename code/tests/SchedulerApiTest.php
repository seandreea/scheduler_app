<?php

namespace Tests;

use PHPUnit\Framework\TestCase;
use AssigmentApp\App;
use Psr\Http\Message\ResponseInterface;
use Slim\Psr7\Factory\ServerRequestFactory;
use Slim\Psr7\Stream;
use Slim\Psr7\UploadedFile;

class SchedulerApiTest extends TestCase
{
    private function createUploadedFile(string $path): UploadedFile
    {
        $stream = new Stream(fopen($path, 'r'));

        return new UploadedFile(
            $stream,
            basename($path),
            'application/json',
            filesize($path)
        );
    }

    private function doFileRequest(string $employeesFile, string $tasksFile, string $mode) : ResponseInterface
    {
        // Instantiate your App
        $appInstance = new App();
        $app = $appInstance->getApp();

        $this->assertFileExists($tasksFile);
        $this->assertFileExists($employeesFile);

        // Create UploadedFile objects
        $uploadedTasks = $this->createUploadedFile($tasksFile);
        $uploadedTeam  = $this->createUploadedFile($employeesFile);

        // Build request
        $request = (new ServerRequestFactory())
            ->createServerRequest('POST', '/api/task-assignment?mode')
            ->withHeader('Content-Type', 'multipart/form-data')
            ->withQueryParams(['mode' => $mode])
            ->withUploadedFiles([
                'tasks' => $uploadedTasks,
                'employees'  => $uploadedTeam,
            ]);

        // Dispatch request
        $response = $app->handle($request);

        return $response;
    }

    /** @test */
    public function testCostBasicChecks()
    {
        // Paths to test resources
        $tasksPath = __DIR__ . '/resources/tasks.json';
        $employeesPath  = __DIR__ . '/resources/employees.json';

        // Dispatch request
        $response = $this->doFileRequest($employeesPath, $tasksPath, 'cost');

        // Basic assertions
        $this->assertEquals(200, $response->getStatusCode());

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertArrayHasKey('message', $data);
        $this->assertArrayHasKey('mode', $data);
        $this->assertArrayHasKey('info', $data);

        $this->assertEquals('cost', $data['mode']);

        $info = $data['info'];

        $this->assertArrayHasKey('total_project_hours', $info);
        $this->assertArrayHasKey('total_project_cost', $info);
        $this->assertArrayHasKey('assignments', $info);
        $this->assertArrayHasKey('employee_summary', $info);
        $this->assertArrayHasKey('infeasible_tasks', $info);

        $this->assertGreaterThan(0, count($info['assignments']));
        $this->assertGreaterThan(0, count($info['employee_summary']));

        if (!empty($info['assignments'])) {
            $firstAssignment = $info['assignments'][0];
            $this->assertArrayHasKey('employee', $firstAssignment);
            $this->assertArrayHasKey('task', $firstAssignment);
            $this->assertArrayHasKey('duration', $firstAssignment);

            $this->assertIsInt($firstAssignment['employee']);
            $this->assertIsInt($firstAssignment['task']);
            $this->assertIsInt($firstAssignment['duration']);
        }

        if (!empty($info['employee_summary'])) {
            $firstEmployee = $info['employee_summary'][0];
            $this->assertArrayHasKey('employeeId', $firstEmployee);
            $this->assertArrayHasKey('total_hours', $firstEmployee);

            $this->assertIsInt($firstEmployee['employeeId']);
            $this->assertIsInt($firstEmployee['total_hours']);
        }

        // Check that infeasible_tasks is empty
        $this->assertEmpty($info['infeasible_tasks']);

        $this->assertEquals('51', $info['total_project_hours']);
        $this->assertEquals('17460', $info['total_project_cost']);
    }

        /** @test */
    public function testDurationBasicChecks()
    {
        // Paths to test resources
        $tasksPath = __DIR__ . '/resources/tasks.json';
        $employeesPath  = __DIR__ . '/resources/employees.json';

        // Dispatch request
        $response = $this->doFileRequest($employeesPath, $tasksPath, 'duration');

        // Basic assertions
        $this->assertEquals(200, $response->getStatusCode());

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertArrayHasKey('message', $data);
        $this->assertArrayHasKey('mode', $data);
        $this->assertArrayHasKey('info', $data);

        $this->assertEquals('duration', $data['mode']);

        $info = $data['info'];

        $this->assertArrayHasKey('total_project_hours', $info);
        $this->assertArrayHasKey('total_project_cost', $info);
        $this->assertArrayHasKey('assignments', $info);
        $this->assertArrayHasKey('employee_summary', $info);
        $this->assertArrayHasKey('infeasible_tasks', $info);

        $this->assertGreaterThan(0, count($info['assignments']));
        $this->assertGreaterThan(0, count($info['employee_summary']));

        if (!empty($info['assignments'])) {
            $firstAssignment = $info['assignments'][0];
            $this->assertArrayHasKey('employee', $firstAssignment);
            $this->assertArrayHasKey('task', $firstAssignment);
            $this->assertArrayHasKey('duration', $firstAssignment);

            $this->assertIsInt($firstAssignment['employee']);
            $this->assertIsInt($firstAssignment['task']);
            $this->assertIsInt($firstAssignment['duration']);
        }

        if (!empty($info['employee_summary'])) {
            $firstEmployee = $info['employee_summary'][0];
            $this->assertArrayHasKey('employeeId', $firstEmployee);
            $this->assertArrayHasKey('total_hours', $firstEmployee);

            $this->assertIsInt($firstEmployee['employeeId']);
            $this->assertIsInt($firstEmployee['total_hours']);
        }

        // Check that infeasible_tasks is empty
        $this->assertEmpty($info['infeasible_tasks']);

        $this->assertEquals('11', $info['total_project_hours']);
        $this->assertEquals('26400', $info['total_project_cost']);
    }
    
    public function testInfeasableTasks()
    {
        // Paths to test resources
        $tasksPath = __DIR__ . '/resources/tasks_including_infeasable.json';
        $employeesPath  = __DIR__ . '/resources/employees.json';

        // Dispatch request
        $response = $this->doFileRequest($employeesPath, $tasksPath, 'cost');

        // Basic assertions
        $this->assertEquals(200, $response->getStatusCode());

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertArrayHasKey('message', $data);
        $this->assertArrayHasKey('mode', $data);
        $this->assertArrayHasKey('info', $data);

        $info = $data['info'];

        $this->assertArrayHasKey('total_project_hours', $info);
        $this->assertArrayHasKey('total_project_cost', $info);
        $this->assertArrayHasKey('assignments', $info);
        $this->assertArrayHasKey('employee_summary', $info);
        $this->assertArrayHasKey('infeasible_tasks', $info);

        $this->assertGreaterThan(0, count($info['assignments']));
        $this->assertGreaterThan(0, count($info['employee_summary']));

        // Check that infeasible_tasks is not empty
        $this->assertNotEmpty($info['infeasible_tasks']);
        $this->assertEquals(['3'], $info['infeasible_tasks']);

        $this->assertEquals('50', $info['total_project_hours']);
        $this->assertEquals('17160', $info['total_project_cost']);
    }

    public function testEmployeeRateVariation()
    {
        // Paths to test resources
        $tasksPath = __DIR__ . '/resources/tasks.json';
        $employeesPath  = __DIR__ . '/resources/employees_rate_variation.json';

        // Dispatch request
        $response = $this->doFileRequest($employeesPath, $tasksPath, 'cost');

        // Basic assertions
        $this->assertEquals(200, $response->getStatusCode());

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertArrayHasKey('message', $data);
        $this->assertArrayHasKey('mode', $data);
        $this->assertArrayHasKey('info', $data);

        $info = $data['info'];

        $this->assertArrayHasKey('total_project_hours', $info);
        $this->assertArrayHasKey('total_project_cost', $info);
        $this->assertArrayHasKey('assignments', $info);
        $this->assertArrayHasKey('employee_summary', $info);
        $this->assertArrayHasKey('infeasible_tasks', $info);

        $this->assertGreaterThan(0, count($info['assignments']));
        $this->assertGreaterThan(0, count($info['employee_summary']));

        $this->assertEquals('31', $info['total_project_hours']);
        $this->assertEquals('7355', $info['total_project_cost']);
    }

    public function testTaskDurationVariation()
    {
        // Paths to test resources
        $tasksPath = __DIR__ . '/resources/tasks_duration_variation.json';
        $employeesPath  = __DIR__ . '/resources/employees.json';

        // Dispatch request
        $response = $this->doFileRequest($employeesPath, $tasksPath, 'cost');

        // Basic assertions
        $this->assertEquals(200, $response->getStatusCode());

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertArrayHasKey('message', $data);
        $this->assertArrayHasKey('mode', $data);
        $this->assertArrayHasKey('info', $data);

        $info = $data['info'];

        $this->assertArrayHasKey('total_project_hours', $info);
        $this->assertArrayHasKey('total_project_cost', $info);
        $this->assertArrayHasKey('assignments', $info);
        $this->assertArrayHasKey('employee_summary', $info);
        $this->assertArrayHasKey('infeasible_tasks', $info);

        $this->assertGreaterThan(0, count($info['assignments']));
        $this->assertGreaterThan(0, count($info['employee_summary']));

        $this->assertEquals('116', $info['total_project_hours']);
        $this->assertEquals('42000', $info['total_project_cost']);
    }

    public function testTasksPerformanceMedium()
    {
        // Paths to test resources
        $tasksPath = __DIR__ . '/resources/tasks_performance_med.json';
        $employeesPath  = __DIR__ . '/resources/employees.json';

        // Dispatch request
        $response = $this->doFileRequest($employeesPath, $tasksPath, 'cost');

        // Basic assertions
        $this->assertEquals(200, $response->getStatusCode());

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertArrayHasKey('message', $data);
        $this->assertArrayHasKey('mode', $data);
        $this->assertArrayHasKey('info', $data);

        $info = $data['info'];

        $this->assertArrayHasKey('total_project_hours', $info);
        $this->assertArrayHasKey('total_project_cost', $info);
        $this->assertArrayHasKey('assignments', $info);
        $this->assertArrayHasKey('employee_summary', $info);
        $this->assertArrayHasKey('infeasible_tasks', $info);

        $this->assertGreaterThan(0, count($info['assignments']));
        $this->assertGreaterThan(0, count($info['employee_summary']));

        $this->assertEquals('89', $info['total_project_hours']);
        $this->assertEquals('30540', $info['total_project_cost']);
    }

    public function testTasksPerformanceMaximum()
    {
        // Paths to test resources
        $tasksPath = __DIR__ . '/resources/tasks_performance_max.json';
        $employeesPath  = __DIR__ . '/resources/employees.json';

        // Dispatch request
        $response = $this->doFileRequest($employeesPath, $tasksPath, 'cost');

        // Basic assertions
        $this->assertEquals(200, $response->getStatusCode());

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertArrayHasKey('message', $data);
        $this->assertArrayHasKey('mode', $data);
        $this->assertArrayHasKey('info', $data);

        $info = $data['info'];

        $this->assertArrayHasKey('total_project_hours', $info);
        $this->assertArrayHasKey('total_project_cost', $info);
        $this->assertArrayHasKey('assignments', $info);
        $this->assertArrayHasKey('employee_summary', $info);
        $this->assertArrayHasKey('infeasible_tasks', $info);

        $this->assertGreaterThan(0, count($info['assignments']));
        $this->assertGreaterThan(0, count($info['employee_summary']));

        $this->assertEquals('428', $info['total_project_hours']);
        $this->assertEquals('146720', $info['total_project_cost']);
    }

    public function testEmployeesPerformanceMinimum()
    {
        // Paths to test resources
        $tasksPath = __DIR__ . '/resources/tasks.json';
        $employeesPath  = __DIR__ . '/resources/employees_performance_min.json';

        // Dispatch request
        $response = $this->doFileRequest($employeesPath, $tasksPath, 'cost');

        // Basic assertions
        $this->assertEquals(200, $response->getStatusCode());

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertArrayHasKey('message', $data);
        $this->assertArrayHasKey('mode', $data);
        $this->assertArrayHasKey('info', $data);

        $info = $data['info'];

        $this->assertArrayHasKey('total_project_hours', $info);
        $this->assertArrayHasKey('total_project_cost', $info);
        $this->assertArrayHasKey('assignments', $info);
        $this->assertArrayHasKey('employee_summary', $info);
        $this->assertArrayHasKey('infeasible_tasks', $info);

        $this->assertGreaterThan(0, count($info['assignments']));
        $this->assertGreaterThan(0, count($info['employee_summary']));

        $this->assertEquals('51', $info['total_project_hours']);
        $this->assertEquals('18000', $info['total_project_cost']);
    }

    public function testEmployeesPerformanceMaximum()
    {
        // Paths to test resources
        $tasksPath = __DIR__ . '/resources/tasks.json';
        $employeesPath  = __DIR__ . '/resources/employees_performance_max.json';

        // Dispatch request
        $response = $this->doFileRequest($employeesPath, $tasksPath, 'cost');

        // Basic assertions
        $this->assertEquals(200, $response->getStatusCode());

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertArrayHasKey('message', $data);
        $this->assertArrayHasKey('mode', $data);
        $this->assertArrayHasKey('info', $data);

        $info = $data['info'];

        $this->assertArrayHasKey('total_project_hours', $info);
        $this->assertArrayHasKey('total_project_cost', $info);
        $this->assertArrayHasKey('assignments', $info);
        $this->assertArrayHasKey('employee_summary', $info);
        $this->assertArrayHasKey('infeasible_tasks', $info);

        $this->assertGreaterThan(0, count($info['assignments']));
        $this->assertGreaterThan(0, count($info['employee_summary']));

        $this->assertEquals('17', $info['total_project_hours']);
        $this->assertEquals('17460', $info['total_project_cost']);
    }

    public function testTasksEmployeesPerformanceMaximum()
    {
        // Paths to test resources
        $tasksPath = __DIR__ . '/resources/tasks_performance_max.json';
        $employeesPath  = __DIR__ . '/resources/employees_performance_max.json';

        // Dispatch request
        $response = $this->doFileRequest($employeesPath, $tasksPath, 'cost');

        // Basic assertions
        $this->assertEquals(200, $response->getStatusCode());

        $body = (string) $response->getBody();
        $data = json_decode($body, true);

        $this->assertArrayHasKey('message', $data);
        $this->assertArrayHasKey('mode', $data);
        $this->assertArrayHasKey('info', $data);

        $info = $data['info'];

        $this->assertArrayHasKey('total_project_hours', $info);
        $this->assertArrayHasKey('total_project_cost', $info);
        $this->assertArrayHasKey('assignments', $info);
        $this->assertArrayHasKey('employee_summary', $info);
        $this->assertArrayHasKey('infeasible_tasks', $info);

        $this->assertGreaterThan(0, count($info['assignments']));
        $this->assertGreaterThan(0, count($info['employee_summary']));

        $this->assertEquals('143', $info['total_project_hours']);
        $this->assertEquals('146720', $info['total_project_cost']);
    }

}
