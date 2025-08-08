<?php

namespace App\Models;

class ContactMessage
{
    public function __construct(
        private string $name,
        private string $email,
        private string $message
    ) {}

    public function save(): void
    {
        $record = [
            'name' => $this->name,
            'email' => $this->email,
            'message' => $this->message,
            'received_at' => date('c'),
            'ip' => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
        ];

        $dir = __DIR__ . '/../../storage';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }
        $file = $dir . '/messages.jsonl';
        file_put_contents($file, json_encode($record) . PHP_EOL, FILE_APPEND | LOCK_EX);
    }
}