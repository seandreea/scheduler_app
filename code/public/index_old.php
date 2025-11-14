<?php

header("Content-Type: application/json");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["error" => "Only POST method allowed"]);
    exit;
}

// Parse input JSON
$input = json_decode(file_get_contents("php://input"), true);

if (!isset($input["tasks"]) || !isset($input["employees"])) {
    http_response_code(400);
    echo json_encode(["error" => "Invalid input: expecting 'tasks' and 'employees' arrays"]);
    exit;
}

$tasks = $input["tasks"];
$employees = $input["employees"];

$mode = $input['mode'] ?? 'cost'; // 'cost' or 'time'

$employeesBySkillLevel = [];
foreach($employees as $employee) {
    $employeesBySkillLevel[$employee['skillLevel']] = ['id' => $employee['employeeId'], 'hourlyRate' => $employee['hourlyRate']];
}

$unfeasableTasks = [];
for($i = 0; $i<count($tasks); $i++) {
    if (!in_array($tasks[$i]['skillLevel'], $array_keys($employeesBySkillLevel))) {
        $unfeasableTasks[] = $tasks[$i];
        unset($tasks[$i]);
    }
}

// Initialize employee workload tracker
foreach ($employees as &$emp) {
    $emp["total_hours"] = 0;
    $emp["assignments"] = [];
}
unset($emp);

// Sort tasks: higher skill first, longer tasks first (for better load balancing)
usort($tasks, function ($a, $b) {
    return $b["required_skill"] <=> $a["required_skill"]
        ?: $b["duration"] <=> $a["duration"];
});

$assignments = [];

foreach ($tasks as $task) {
    // Find eligible employees
    $eligible = array_filter($employees, function ($emp) use ($task) {
        return $emp["skill"] >= $task["required_skill"];
    });

    if (empty($eligible)) {
        echo json_encode(["error" => "No employee can handle task '{$task["name"]}'"]);
        exit;
    }

    if ($mode === 'cost') {
        // Pick the cheapest eligible employee (tie-break: least workload)
        usort($eligible, function ($a, $b) {
            return $a['rate'] <=> $b['rate'] ?: $a['total_hours'] <=> $b['total_hours'];
        });
    } else {
        // Minimize duration: pick the employee who finishes earliest
        usort($eligible, fn($a, $b) => $a['total_hours'] <=> $b['total_hours']);
    }

    $chosen = &$employees[array_search($eligible[0]["name"], array_column($employees, "name"))];

    // Assign task
    $chosen["assignments"][] = $task["name"];
    $chosen["total_hours"] += $task["duration"];

    $assignments[] = [
        "employee" => $chosen["name"],
        "task" => $task["name"],
        "duration" => $task["duration"]
    ];
}
unset($chosen);

// Compute totals
$total_hours = max(array_column($employees, "total_hours"));
$total_cost = 0;

foreach ($employees as $emp) {
    $total_cost += $emp["total_hours"] * $emp["rate"];
}

// Output results
echo json_encode([
    "assignments" => $assignments,
    "total_project_hours" => $total_hours,
    "total_project_cost" => $total_cost
], JSON_PRETTY_PRINT);
