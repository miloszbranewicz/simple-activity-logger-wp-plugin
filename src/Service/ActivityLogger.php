<?php

namespace Mbran\SimpleActivityLogger\Service;

use Mbran\SimpleActivityLogger\Interfaces\LoggerRepositoryInterface;
use Mbran\SimpleActivityLogger\Model\LogEntry;

class ActivityLogger
{
    /**
     * @var LoggerRepositoryInterface
     */
    private LoggerRepositoryInterface $repository;

    /**
     * @param LoggerRepositoryInterface $repository
     */
    public function __construct(LoggerRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * @param int $post_id
     * @param string $post_type
     * @param int $user_id
     *
     * @return bool
     */
    public function logPostUpdate(int $post_id, string $post_type, int $user_id): bool
    {
        $activityData = [
            'post_id'   => $post_id,
            'post_type' => $post_type,
        ];

        $activityDataJson = json_encode($activityData);
        $logEntry         = new LogEntry('post_update', $activityDataJson, $user_id);

        return $this->repository->save($logEntry);
    }
}
