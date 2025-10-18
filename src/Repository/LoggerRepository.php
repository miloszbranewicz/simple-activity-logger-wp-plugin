<?php

namespace Mbran\SimpleActivityLogger\Repository;

use Mbran\SimpleActivityLogger\Interfaces\LoggerRepositoryInterface;
use Mbran\SimpleActivityLogger\Model\LogEntry;

class LoggerRepository implements LoggerRepositoryInterface
{
    /**
     * @var \wpdb
     */
    private \wpdb $wpdb;
    /**
     * @var string
     */
    private string $table_name;

    /**
     * @param \wpdb $wpdb
     * @param string $table_name
     */
    public function __construct(\wpdb $wpdb, string $table_name)
    {
        $this->wpdb       = $wpdb;
        $this->table_name = $table_name;
    }

    /**
     * @param LogEntry $logEntry
     *
     * @return bool
     */
    public function save(LogEntry $logEntry): bool
    {
        $data = [
            'activity_type' => $logEntry->get_activity_type(),
            'activity_data' => $logEntry->get_activity_data(),
            'user_id'       => $logEntry->get_user_id(),
        ];

        $result = $this->wpdb->insert($this->table_name, $data, [ '%s', '%s', '%d' ]);

        if ($result) {
            $logEntry->set_id($this->wpdb->insert_id);
        }

        return (bool) $result;
    }

    /**
     * @param int $id
     *
     * @return LogEntry
     */
    public function get(int $id): LogEntry
    {
        $result = $this->wpdb->get_row($this->wpdb->prepare("SELECT * FROM {$this->table_name} WHERE id = %d", $id), ARRAY_A);

        return LogEntry::from_database_row($result);
    }

    /**
     * @param int $limit
     * @param int $offset
     * @param string $orderby
     * @param string $order
     *
     * @return array|LogEntry[]
     */
    public function getLast(int $limit = 20, int $offset = 0, string $orderby = 'id', string $order = 'desc'): array
    {

        $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

        $query = $this->wpdb->prepare(
            "SELECT * FROM {$this->table_name} ORDER BY {$orderby} {$order} LIMIT %d OFFSET %d",
            $limit,
            $offset
        );

        $results = $this->wpdb->get_results($query, ARRAY_A);

        return array_map(function ($result) {
            return LogEntry::from_database_row($result);
        }, $results);
    }

    /**
     * @return int
     */
    public function countAll(): int
    {
        return $this->wpdb->get_var("SELECT COUNT(*) FROM {$this->table_name}");
    }
}
