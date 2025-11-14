<?php 

namespace AssigmentApp\Controller;

use AssigmentApp\Exception\RequestException;
use AssigmentApp\Exception\ValidateException;
use AssigmentApp\Helper\Validator;
use AssigmentApp\Services\SchedulerService;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Message\ResponseInterface as Response;

class TaskController
{
    /**
     * Request example:
     * URL: <HOST>/api/task-assignment?mode=<mode>
     * <mode> = ['cost', 'duration']
     * Uploaded file 1 - employee.json
     * [
     *   {
     *     "employeeId": 1, "skillLevel": 1, "hourlyRate": 100
     *   }...
     * ]
     * Uploaded file 2 - tasks.json
     * [
     *   {
     *     "taskId": 1, "skillLevel": 1, "estimation": 1
     *   }...
     * ]
     */
    public function assign(Request $request, Response $response)
    {
        // Validate request
        $files = $request->getUploadedFiles();
        if (empty($files['tasks'])) {
            throw new RequestException("Please provide a list of tasks");
        }
        if (empty($files['employees'])) {
            throw new RequestException("Please provide a list of employees");
        }

        $parameters = $request->getQueryParams();
        if (empty($parameters['mode']) || !in_array($parameters['mode'], ["cost", "duration"])) {
            throw new RequestException("Please provide the optimisation mode by calling with <mode> in the query string, with possible values: ['cost', 'duration']");
        }

        // Get the contents of the uploaded files
        $employeeString = $files['employees']->getStream()->getContents();
        $taskString = $files['tasks']->getStream()->getContents();

        // Validate employee and task info
        try {
            $employeeArray = json_decode($employeeString, true);
            $taskArray = json_decode($taskString, true);

            Validator::validateJson($employeeArray, "employee", ['employeeId', 'skillLevel', 'hourlyRate']);
            Validator::validateJson($taskArray, "task", ['taskId', 'skillLevel', 'estimation']);
        } catch (ValidateException $e) {
            throw new RequestException($e->getMessage());
        }

        $service = new SchedulerService($taskArray, $employeeArray, $parameters['mode']);
        $assignResult = $service->run();

        $responseBody = [
            'message' => "Tasks assigned succesfully",
            'mode' => $parameters['mode'],
            'info' => $assignResult
        ];

        $response->getBody()->write(json_encode($responseBody, JSON_PRETTY_PRINT));

        return $response;
    }
}
