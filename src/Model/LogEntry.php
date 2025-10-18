<?php

namespace Mbran\SimpleActivityLogger\Model;

class LogEntry
{
    /**
     * @var int|null
     */
    private ?int $id = null;
    /**
     * @var string
     */
    private string $activity_type;
    /**
     * @var string
     */
    private string $activity_data;
    /**
     * @var int
     */
    private int $user_id;
    /**
     * @var string|null
     */
    private ?string $created_at = null;
    /**
     * @var string|null
     */
    private ?string $updated_at = null;


    /**
     * @param string $activity_type
     * @param string $activity_data
     * @param int $user_id
     */
    public function __construct(string $activity_type, string $activity_data, int $user_id)
    {
        $this->activity_type = $activity_type;
        $this->activity_data = $activity_data;
        $this->user_id       = $user_id;
    }

    /**
     * @param array $row
     *
     * @return self
     */
    public static function from_database_row(array $row)
    {
        $logEntry             = new self($row['activity_type'], $row['activity_data'], $row['user_id']);
        $logEntry->id         = $row['id'];
        $logEntry->created_at = $row['created_at'];
        $logEntry->updated_at = $row['updated_at'];

        return $logEntry;
    }

    /**
     * @return int | null
     */
    public function get_id(): int|null
    {
        return $this->id;
    }

    /**
     * @param int $id
     *
     * @return LogEntry
     */
    public function set_id(int $id): LogEntry
    {
        $this->id = $id;

        return $this;
    }

    /**
     * @return string
     */
    public function get_activity_type(): string
    {
        return $this->activity_type;
    }

    /**
     * @return string
     */
    public function get_activity_data(): string
    {
        return $this->activity_data;
    }

    /**
     * @return int
     */
    public function get_user_id(): int
    {
        return $this->user_id;
    }

    /**
     * @return string | null
     */
    public function get_created_at(): string|null
    {
        return $this->created_at;
    }

    /**
     * @return string| null
     */
    public function get_updated_at(): string|null
    {
        return $this->updated_at;
    }
}
