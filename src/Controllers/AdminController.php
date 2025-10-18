<?php

namespace Mbran\SimpleActivityLogger\Controllers;

use Mbran\SimpleActivityLogger\Admin\LogListTable;
use Mbran\SimpleActivityLogger\Config;
use Mbran\SimpleActivityLogger\Interfaces\LoggerRepositoryInterface;

class AdminController
{
    /**
     * @var LoggerRepositoryInterface
     */
    private LoggerRepositoryInterface $loggerRepository;

    /**
     * @param LoggerRepositoryInterface $loggerRepository
     */
    public function __construct(LoggerRepositoryInterface $loggerRepository)
    {
        $this->loggerRepository = $loggerRepository;
    }

    /**
     * @return void
     */
    public function registerAdminPages(): void
    {

        add_menu_page(
            __('Simple Activity Logger', Config::TEXT_DOMAIN),
            __('Simple Activity Logger', Config::TEXT_DOMAIN),
            'manage_options',
            'simple-activity-logger',
            [ $this, 'renderLogPage' ],
        );
    }

    /**
     * @return void
     */
    public function renderLogPage(): void
    {

        $logListTable = new LogListTable($this->loggerRepository);
        $logListTable->prepare_items();

        include Config::ADMIN_TEMPLATES_DIR . '/logs_list.php';
    }
}
