<?php

interface ITask {

    public function listTasks(): array;
    public function createTask(string $text): Task;
    public function updateTask(int $id, string $text): ?Task;
    public function setTaskCompleted(int $id, bool $completed): ?Task;
    public function deleteTask(int $id): bool;

}