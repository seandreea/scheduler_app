<?php

namespace AssigmentApp\Model;

class Employee
{
    private int $id;
    private int $skillLevel;
    private int $hourlyRate;
    private int $totalHours = 0;
    /**
     * @var Tasks[]
     */
    private array $assignedTasks = [];

    public function __construct(int $id, int $skillLevel, int $hourlyRate)
    {
        $this->id = $id;
        $this->skillLevel = $skillLevel;
        $this->hourlyRate = $hourlyRate;
    }

    public function getId() : int
    {
        return $this->id;
    }

    public function getSkillLevel() : int
    {
        return $this->skillLevel;
    }

    public function getHourlyRate() : int
    {
        return $this->hourlyRate;
    }

    public function getTotalHours() : int
    {
        return $this->totalHours;
    }

    public function getAssignedTasks() : array
    {
        return $this->assignedTasks;
    }

    public function canHandle(Task $task): bool
    {
        return $this->skillLevel >= $task->getRequiredSkillLevel();
    }

    public function assign(Task $task): void
    {
        $this->assignedTasks[] = $task;
        $this->totalHours += $task->getEstimation();
    }
}
