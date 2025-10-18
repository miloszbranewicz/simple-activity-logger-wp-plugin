<?php

namespace Mbran\SimpleActivityLogger\Subscriber;

use Mbran\SimpleActivityLogger\Service\ActivityLogger;

class PostActivitySubscriber
{
    /**
     * @var ActivityLogger
     */
    private ActivityLogger $logger;

    /**
     * @param ActivityLogger $logger
     */
    public function __construct(ActivityLogger $logger)
    {
        $this->logger = $logger;
    }

    /**
     * @return void
     */
    public function register(): void
    {
        add_action('save_post', [ $this, 'handleSavePost' ], 10, 3);
    }

    /**
     * @param int $post_id
     * @param \WP_Post $post
     * @param bool $update
     *
     * @return bool
     */
    public function handleSavePost(int $post_id, \WP_Post $post, bool $update): bool
    {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return false;
        }

        if (wp_is_post_revision($post_id)) {
            return false;
        }

        if (in_array($post->post_type, $this->getAllowedPostTypes()) === false) {
            return false;
        }

        if (! current_user_can('edit_post', $post_id)) {
            return false;
        }


        return $this->logger->logPostUpdate($post_id, $post->post_type, get_current_user_id());
    }

    /**
     * @return mixed|null
     */
    private function getAllowedPostTypes(): ?array
    {
        return apply_filters(
            'activity_logger_allowed_post_types',
            [
                'post',
                'page',
                'product',
            ]
        );
    }
}
