<?php

namespace Mbran\SimpleActivityLogger\Admin;

use Mbran\SimpleActivityLogger\Config;
use Mbran\SimpleActivityLogger\Interfaces\LoggerRepositoryInterface;
use Mbran\SimpleActivityLogger\Model\LogEntry;

class LogListTable extends \WP_List_Table
{
    /**
     * @var LoggerRepositoryInterface
     */
    private LoggerRepositoryInterface $loggerRepository;

    /**
     * @param LoggerRepositoryInterface $loggerRepository
     * @param $args
     */
    public function __construct(LoggerRepositoryInterface $loggerRepository, $args = [])
    {

        $args = wp_parse_args($args, [
            'singular' => 'log_entry',
            'plural'   => 'log_entries',
            'ajax'     => false,
        ]);

        parent::__construct($args);

        $this->loggerRepository = $loggerRepository;
    }

    /**
     * @return void
     */
    public function prepare_items(): void
    {
        $this->_column_headers = [
            $this->get_columns(),
            [],
            $this->get_sortable_columns(),
        ];
        $perPage               = isset($_GET['per_page']) ? absint(filter_input(INPUT_GET, 'per_page')) : 20;
        $paged                 = $this->get_pagenum();
        $offset                = ( $paged - 1 ) * $perPage;
        $orderby               = isset($_GET['orderby']) ? sanitize_key($_GET['orderby']) : 'id';
        $order                 = isset($_GET['order']) ? sanitize_key($_GET['order']) : 'desc';

        $logs        = $this->loggerRepository->getLast($perPage, $offset, $orderby, $order);
        $this->items = $logs;
        $total_items = $this->loggerRepository->countAll();
        $this->set_pagination_args([
            'total_items' => $total_items,
            'per_page'    => $perPage,
        ]);
    }

    /**
     * @return array
     */
    public function get_columns(): array
    {
        $columns = [
            'id'            => __('ID', Config::TEXT_DOMAIN),
            'activity_type' => __('Activity type', Config::TEXT_DOMAIN),
            'activity_data' => __('Activity data', Config::TEXT_DOMAIN),
            'user_id'       => __('User ID', Config::TEXT_DOMAIN),
            'created_at'    => __('Created at', Config::TEXT_DOMAIN),
            'updated_at'    => __('Updated at', Config::TEXT_DOMAIN),
        ];

        return $columns;
    }

    /**
     * @return array[]
     */
    public function get_sortable_columns(): array
    {
        return [
            'id'         => [ 'id', true ],
            'created_at' => [ 'created_at', true ],
        ];
    }

    /**
     * @param $item
     * @param $column_name
     *
     * @return void
     */
    protected function column_default($item, $column_name)
    {
        $method_name = 'get_' . $column_name;
        if (is_callable([ $item, $method_name ])) {
            return $item->$method_name();
        }

        return $item->$column_name;
    }

    /**
     * @param LogEntry $item
     *
     * @return string|null
     */
    protected function column_user_id(LogEntry $item)
    {
        if ($item->get_user_id() == 0) {
            return __('Guest', Config::TEXT_DOMAIN);
        }


        $user = get_userdata($item->get_user_id());

        if (! $user) {
            return __('Deleted user', Config::TEXT_DOMAIN);
        }

        return $user->display_name;
    }

    /**
     * @param LogEntry $item
     *
     * @return string
     */
    protected function column_activity_data(LogEntry $item)
    {
        $activityData = json_decode($item->get_activity_data());
        $activityData = json_encode($activityData, JSON_PRETTY_PRINT);

        return '<pre>' . $activityData . '</pre>';
    }

    /**
     * @param LogEntry $item
     *
     * @return string
     */
    protected function column_created_at(LogEntry $item)
    {
        return date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($item->get_created_at()));
    }

    /**
     * @param LogEntry $item
     *
     * @return string
     */
    protected function column_updated_at(LogEntry $item)
    {
        return date_i18n(get_option('date_format') . ' ' . get_option('time_format'), strtotime($item->get_updated_at()));
    }
}
