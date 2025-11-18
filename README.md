# Scheduler App

A **task assignment application** built with **Slim 4 Framework**.
The app receives a list of tasks and a team definition, then assigns tasks to employees based on skill levels, duration, and optional cost or hours optimization.

---

## Table of Contents

* [Installation](#installation)
* [Usage](#usage)
* [API Endpoint](#api-endpoint)
* [Request Format](#request-format)
* [Response Format](#response-format)
* [Testing](#testing)

---

## Installation

1. Clone the repository:

```bash
git clone https://github.com/seandreea/scheduler_app.git
cd scheduler_app
```

2. Build Docker Images:

```bash
./bin/docker-build.sh
```

3. Start Docker Containers:

```bash
./bin/docker-up.sh
```

4. Run Composer:

```bash
docker compose run --rm composer install
```

---

## Usage

The API endpoint will be accessible at:

```
POST http://localhost:8080/api/task-assignment
```

---

## API Endpoint

**POST** `/api/task-assignment?mode=<mode>` Mode can be "cost" or "duration"

* **Description:** Assign tasks to employees based on skill levels and estimation.
* **Content-Type:** `multipart/form-data`
* **Request Parameters:**

| Parameter   | Type        | Description                                 |
| ----------- | ----------- | ------------------------------------------- |
| `tasks`     | File (JSON) | JSON file containing an array of tasks.     |
| `employees` | File (JSON) | JSON file containing an array of employees. |

---

## Request Format

### **Tasks JSON Example**

```json
[
    { "taskId": 1, "skillLevel": 1, "estimation": 2 },
    { "taskId": 2, "skillLevel": 3, "estimation": 1 }
]
```

### **Team JSON Example**

```json
[
    { "employeeId": 1, "skillLevel": 1, "hourlyRate": 80 },
    { "employeeId": 2, "skillLevel": 3, "hourlyRate": 50 }
]
```

---

## Response Format

The API returns a JSON response containing the **task assignments**, **summary per employee**, and **infeasible tasks** (if any).

### **Example Response**

```json
{
    "message": "Tasks assigned succesfully",
    "mode": "cost",
    "info": {
        "total_project_hours": 51,
        "total_project_cost": 17460,
        "assignments": [
            { "employee": 4, "task": 13, "duration": 5 },
            { "employee": 4, "task": 5, "duration": 3 },
            { "employee": 4, "task": 15, "duration": 2 },
            { "employee": 4, "task": 21, "duration": 2 },
            { "employee": 4, "task": 28, "duration": 2 },
            { "employee": 4, "task": 2, "duration": 1 },
            { "employee": 4, "task": 3, "duration": 1 },
            { "employee": 4, "task": 11, "duration": 1 },
            { "employee": 4, "task": 16, "duration": 1 },
            { "employee": 4, "task": 29, "duration": 1 },
            { "employee": 4, "task": 30, "duration": 1 },
            { "employee": 4, "task": 19, "duration": 6 },
            { "employee": 4, "task": 6, "duration": 5 },
            { "employee": 4, "task": 9, "duration": 4 },
            { "employee": 4, "task": 14, "duration": 4 },
            { "employee": 4, "task": 18, "duration": 3 },
            { "employee": 4, "task": 25, "duration": 3 },
            { "employee": 4, "task": 8, "duration": 2 },
            { "employee": 4, "task": 10, "duration": 2 },
            { "employee": 4, "task": 24, "duration": 2 },
            { "employee": 8, "task": 20, "duration": 5 },
            { "employee": 8, "task": 17, "duration": 4 },
            { "employee": 8, "task": 7, "duration": 3 },
            { "employee": 8, "task": 12, "duration": 3 },
            { "employee": 8, "task": 22, "duration": 3 },
            { "employee": 8, "task": 26, "duration": 3 },
            { "employee": 8, "task": 1, "duration": 2 },
            { "employee": 8, "task": 27, "duration": 2 },
            { "employee": 8, "task": 4, "duration": 1 },
            { "employee": 8, "task": 23, "duration": 1 }
        ],
        "employee_summary": [
            { "employeeId": 1, "total_hours": 0 },
            { "employeeId": 2, "total_hours": 0 },
            { "employeeId": 3, "total_hours": 0 },
            { "employeeId": 4, "total_hours": 51 },
            { "employeeId": 5, "total_hours": 0 },
            { "employeeId": 6, "total_hours": 0 },
            { "employeeId": 7, "total_hours": 0 },
            { "employeeId": 8, "total_hours": 27 },
            { "employeeId": 9, "total_hours": 0 },
            { "employeeId": 10, "total_hours": 0 }
        ],
        "infeasible_tasks": []
    }
}
```

**Notes:**

* `assignments`: array of assigned tasks with `employee`, `task`, and `duration`.
* `employee_summary`: total hours assigned per employee.
* `infeasible_tasks`: tasks that could not be assigned due to constraints.

---

## Testing

The project includes **PHPUnit tests** located in the `tests/` folder.

**Run tests:**

```bash
./bin/run-tests.sh
```

Test files for large datasets are stored in `tests/resources/`.
