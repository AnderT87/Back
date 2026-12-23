<?php

class Task {

    private int $id;
    private string $text;
    private bool $completed;

    public function __construct(
        int $id,
        string $text,
        bool $completed
    ) {
        $this->id = $id;
        $this->text = $text;
        $this->completed = $completed;
    }

    public function getId(): int {
        return $this->id;
    }

    public function getText(): string {
        return $this->text;
    }

    public function getCompleted(): bool {
        return $this->completed;
    }

    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setText(string $text): void {
        $this->text = $text;
    }

    public function setCompleted(bool $completed): void {
        $this->completed = $completed;
    }
}