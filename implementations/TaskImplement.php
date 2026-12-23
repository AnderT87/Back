<?php

require_once __DIR__ . "/../models/Task.php";
require_once __DIR__ . "/../interfaces/ITask.php";
require_once __DIR__ . "/../config/Conexion.php";

class TaskImpl implements ITask
{
    private PDO $connection;
    public function __construct()
    {
        $conexion = new Conexion();
        $this->connection = $conexion->conectar();
    }

    public function listTasks(): array
    {
        $tasks = [];
        $sql = "SELECT id, text, completed FROM tasks";
        $statement = $this->connection->prepare($sql);
        $statement->execute();
        while ($row = $statement->fetch(PDO::FETCH_ASSOC)) {
            $task = new Task((int) $row["id"],$row["text"],(bool) $row["completed"]);
            $tasks[] = $task;
        }
        return $tasks;
    }

    public function createTask(string $text): Task
    {
        $sql = "INSERT INTO tasks (text, completed) VALUES (:text, 0)";
        $statement = $this->connection->prepare($sql);
        $statement->execute(["text" => $text]);

        return new Task((int) $this->connection->lastInsertId(), $text, false);
    }

    public function updateTask(int $id, string $text): ?Task
    {
        $sql = "UPDATE tasks SET text = :text WHERE id = :id";
        $statement = $this->connection->prepare($sql);
        $statement->execute(["text" => $text, "id" => $id]);

        return $this->findTaskById($id);
    }

    public function setTaskCompleted(int $id, bool $completed): ?Task
    {
        $sql = "UPDATE tasks SET completed = :completed WHERE id = :id";
        $statement = $this->connection->prepare($sql);
        $statement->execute(["completed" => (int) $completed, "id" => $id]);

        return $this->findTaskById($id);
    }

    private function findTaskById(int $id): ?Task
    {
        $sql = "SELECT id, text, completed FROM tasks WHERE id = :id";
        $statement = $this->connection->prepare($sql);
        $statement->execute(["id" => $id]);
        $row = $statement->fetch(PDO::FETCH_ASSOC);

        if ($row === false) {
            return null;
        }

        return new Task((int) $row["id"], $row["text"], (bool) $row["completed"]);
    }

    public function deleteTask(int $id): bool
    {
        $sql = "DELETE FROM tasks WHERE id = :id";
        $statement = $this->connection->prepare($sql);
        $statement->execute(["id" => $id]);

        return $statement->rowCount() > 0;
    }
}