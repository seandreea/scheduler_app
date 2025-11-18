<?php
namespace AssigmentApp\Services;

use AssigmentApp\Model\Task;
use AssigmentApp\Model\Employee;

class SchedulerService
{
    /**
     * @var Task[]
     */
    private array $tasks;
    /**
     * @var Employee[]
     */
    private array $employees;
    private string $mode;
    /**
     * @var Task[]
     */
    private array $infeasibleTasks = [];

    /**
     * @param Task[] $tasks
     * @param Employee[] $employees
     */
    public function __construct(array $tasks, array $employees, string $mode = 'cost')
    {
        $this->tasks = array_map(fn($t) => new Task($t['taskId'], $t['skillLevel'], $t['estimation']), $tasks);
        $this->employees = array_map(fn($e) => new Employee($e['employeeId'], $e['skillLevel'], $e['hourlyRate']), $employees);
        $this->mode = $mode;
    }

    public function run(): array
    {
        // Sort tasks: hardest and longest first
        usort($this->tasks, fn($a, $b) =>
            $b->getRequiredSkillLevel() <=> $a->getRequiredSkillLevel() ?: $b->getEstimation() <=> $a->getEstimation()
        );

        $assignments = [];

        foreach ($this->tasks as $task) {
            $eligibleEmployees = array_filter($this->employees, fn($e) => $e->canHandle($task));

            if (empty($eligibleEmployees)) {
                $this->infeasibleTasks[] = $task->getId();
                continue;
            }

            if ($this->mode === 'cost') {
                usort($eligibleEmployees, fn($a, $b) =>
                    $a->getHourlyRate() <=> $b->getHourlyRate() ?: $a->getTotalHours() <=> $b->getTotalHours()
                );
            } else {
                usort($eligibleEmployees, fn($a, $b) => $a->getTotalHours() <=> $b->getTotalHours());
            }

            $chosenEmployee = $eligibleEmployees[0];
            $chosenEmployee->assign($task);

            $assignments[] = [
                'employee' => $chosenEmployee->getId(),
                'task' => $task->getId(),
                'duration' => $task->getEstimation()
            ];
        }

        $totalHours = max(array_map(fn($e) => $e->getTotalHours(), $this->employees));
        $totalCost = array_sum(array_map(fn($e) => $e->getTotalHours() * $e->getHourlyRate(), $this->employees));

        return [
            'total_project_hours' => $totalHours,
            'total_project_cost' => $totalCost,
            'assignments' => $assignments,
            'employee_summary' => array_map(fn($e) => [
                'employeeId' => $e->getId(),
                'total_hours' => $e->getTotalHours()
            ], $this->employees),
            'infeasible_tasks' => $this->infeasibleTasks
        ];
    }
}
