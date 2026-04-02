<?php

namespace App\Service;

use DateTime;

class Logger
{
    public function info(string $message, array $context = []): void
    {
        $this->log('INFO', $message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        $this->log('ERROR', $message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        $this->log('WARNING', $message, $context);
    }

    public function debug(string $message, array $context = []): void
    {
        $this->log('DEBUG', $message, $context);
    }

    private function log(string $level, string $message, array $context = []): void
    {
        $timestamp = (new DateTime())->format('Y-m-d H:i:s');
        $contextStr = !empty($context) ? json_encode($context) : '';
        
        $logMessage = sprintf(
            "[%s] [%s] %s %s",
            $timestamp,
            $level,
            $message,
            $contextStr
        );

        // Usar error_log para que vaya a stderr, no a stdout
        error_log($logMessage);
    }

    public function logException(\Throwable $e): void
    {
        $this->error('Exception: ' . $e->getMessage(), [
            'file' => basename($e->getFile()),
            'line' => $e->getLine()
        ]);
    }
}
