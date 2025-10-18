<?php

namespace Mbran\SimpleActivityLogger\Interfaces;

use Mbran\SimpleActivityLogger\Model\LogEntry;

interface LoggerRepositoryInterface
{
    /**
     * @param LogEntry $logEntry
     *
     * @return bool
     */
    public function save(LogEntry $logEntry): bool;

    /**
     * @param int $id
     *
     * @return LogEntry
     */
    public function get(int $id): LogEntry;


    /**
     * @param int $limit
     * @param int $offset
     * @param string $orderby
     * @param string $order
     *
     * @return array
     */
    public function getLast(int $limit = 20, int $offset = 0, string $orderby = 'id', string $order = 'desc'): array;
}
