<?php
namespace AssigmentApp\Model;

class Task
{
    private int $id;
    private int $requiredSkillLevel;
    private int $estimation;
    private ?Employee $assignedTo;

    public function __construct(int $id, int $requiredSkillLevel, int $estimation)
    {
        $this->id = $id;
        $this->requiredSkillLevel = $requiredSkillLevel;
        $this->estimation = $estimation;
    }

    public function getId() : int
    {
        return $this->id;
    }

    public function getRequiredSkillLevel() : int
    {
        return $this->requiredSkillLevel;
    }

    public function getEstimation() : float
    {
        return $this->estimation;
    }

    public function getAssignTo() : Employee
    {
        return $this->assignedTo;
    }

    public function setAssignTo(Employee $employee) : void
    {
        $this->assignedTo = $employee;
    }
}