<?php

require_once __DIR__ . "/config/BackendAccess.php";
require_once __DIR__ . "/implementations/TaskImplement.php";

header("Content-Type: application/json; charset=UTF-8");

if (!hash_equals(TASK_BACKEND_TOKEN, $_SERVER["HTTP_X_BACKEND_TOKEN"] ?? "")) {
    http_response_code(403);
    echo json_encode(["error" => true, "message" => "Acceso denegado"]);
    exit;
}

$method = $_SERVER["REQUEST_METHOD"];
if (!in_array($method, ["GET", "POST", "PUT", "DELETE"], true)) {
    http_response_code(405);
    echo json_encode(["error" => true, "message" => "Método no permitido"]);
    exit;
}

function taskToArray($task): array
{
    return [
        "id" => $task->getId(),
        "text" => $task->getText(),
        "completed" => $task->getCompleted(),
    ];
}

try {
    $tasks = new TaskImpl();

    if ($method === "GET") {
        echo json_encode(array_map("taskToArray", $tasks->listTasks()), JSON_UNESCAPED_UNICODE);
        exit;
    }

    if ($method === "POST" || $method === "PUT") {
        $input = json_decode(file_get_contents("php://input"), true);
        if (!is_array($input)) {
            http_response_code(400);
            echo json_encode(["error" => true, "message" => "El cuerpo JSON no es válido"]);
            exit;
        }

        if ($method === "POST") {
            $text = isset($input["text"]) && is_string($input["text"]) ? trim($input["text"]) : "";
            if ($text === "") {
                http_response_code(400);
                echo json_encode(["error" => true, "message" => "El nombre de la tarea es obligatorio"]);
                exit;
            }
            $task = $tasks->createTask($text);
            http_response_code(201);
        } else {
            $id = filter_var($input["id"] ?? null, FILTER_VALIDATE_INT);
            if ($id === false || $id < 1) {
                http_response_code(400);
                echo json_encode(["error" => true, "message" => "El ID de la tarea no es válido"]);
                exit;
            }
            if (array_key_exists("completed", $input)) {
                if (!is_bool($input["completed"])) {
                    http_response_code(400);
                    echo json_encode(["error" => true, "message" => "El estado de la tarea no es válido"]);
                    exit;
                }
                $task = $tasks->setTaskCompleted($id, $input["completed"]);
            } else {
                $text = isset($input["text"]) && is_string($input["text"]) ? trim($input["text"]) : "";
                if ($text === "") {
                    http_response_code(400);
                    echo json_encode(["error" => true, "message" => "El nombre de la tarea es obligatorio"]);
                    exit;
                }
                $task = $tasks->updateTask($id, $text);
            }
            if ($task === null) {
                http_response_code(404);
                echo json_encode(["error" => true, "message" => "No se encontró la tarea"]);
                exit;
            }
        }
        echo json_encode(taskToArray($task), JSON_UNESCAPED_UNICODE);
        exit;
    }

    $id = filter_var($_GET["id"] ?? null, FILTER_VALIDATE_INT);
    if ($id === false || $id < 1) {
        http_response_code(400);
        echo json_encode(["error" => true, "message" => "El ID de la tarea no es válido"]);
        exit;
    }
    if (!$tasks->deleteTask($id)) {
        http_response_code(404);
        echo json_encode(["error" => true, "message" => "No se encontró la tarea"]);
        exit;
    }
    echo json_encode(["success" => true]);
} catch (PDOException $error) {
    error_log($error->getMessage());
    http_response_code(500);
    echo json_encode(["error" => true, "message" => "No se pudo completar la operación"]);
}
