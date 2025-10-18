<?php

namespace Mbran\SimpleActivityLogger;

use Mbran\SimpleActivityLogger\Controllers\AdminController;
use Mbran\SimpleActivityLogger\Interfaces\LoggerRepositoryInterface;
use Mbran\SimpleActivityLogger\Repository\LoggerRepository;
use Mbran\SimpleActivityLogger\Service\ActivityLogger;
use Mbran\SimpleActivityLogger\Subscriber\PostActivitySubscriber;

class Plugin
{
    /**
     * @var LoggerRepositoryInterface
     */
    private LoggerRepositoryInterface $loggerRepository;
    /**
     * @var \wpdb
     */
    private \wpdb $wpdb;

    /**
     * @var ActivityLogger
     */
    private ActivityLogger $activityLogger;

    /**
     * @var PostActivitySubscriber
     */
    private PostActivitySubscriber $postActivitySubscriber;

    /**
     * @var AdminController
     */
    private AdminController $adminController;

    /**
     * @var Installer
     */
    private Installer $installer;


    public function __construct()
    {
    }

    /**
     * @return void
     */
    public function run(): void
    {
        global $wpdb;

        $this->wpdb = $wpdb;

        $tableName = $wpdb->prefix . Config::TABLE_NAME;

        $this->loggerRepository       = new LoggerRepository($this->wpdb, $tableName);
        $this->activityLogger         = new ActivityLogger($this->loggerRepository);
        $this->postActivitySubscriber = new PostActivitySubscriber($this->activityLogger);
        $this->adminController        = new AdminController($this->loggerRepository);


        $this->postActivitySubscriber->register();
        add_action('admin_menu', [ $this->adminController, 'registerAdminPages' ]);
    }

    /**
     * @return void
     */
    public function activate(): void
    {
        global $wpdb;
        $tableName       = $wpdb->prefix . Config::TABLE_NAME;
        $this->installer = new Installer($wpdb, $tableName);
        $this->installer->install();
    }

    /**
     * @return void
     */
    public function deactivate(): void
    {
        global $wpdb;
        $tableName       = $wpdb->prefix . Config::TABLE_NAME;
        $this->installer = new Installer($wpdb, $tableName);
        $this->installer->uninstall();
    }
}
