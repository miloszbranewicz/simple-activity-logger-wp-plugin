<?php

namespace Mbran\SimpleActivityLogger;

class Installer
{
    /**
     * @var \wpdb
     */
    private \wpdb $wpdb;
    /**
     * @var string
     */
    private string $tableName;

    /**
     * @param \wpdb $wpdb
     * @param string $tableName
     */
    public function __construct(\wpdb $wpdb, string $tableName = Config::TABLE_NAME)
    {
        $this->wpdb = $wpdb;
        $this->tableName = $tableName;
    }

    /**
     * @return void
     */
    public function install(): void
    {
        require_once ABSPATH . 'wp-admin/includes/upgrade.php';

        $sql        = "CREATE TABLE IF NOT EXISTS {$this->tableName} (
				    id int(11) NOT NULL AUTO_INCREMENT,
				    activity_type varchar(255) NOT NULL,
				    activity_data text NOT NULL,
    				user_id int(11) NOT NULL,
				    created_at datetime DEFAULT CURRENT_TIMESTAMP,
				    updated_at datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
				    PRIMARY KEY (id)
				)";

        dbDelta($sql);
    }

    /**
     * @return void
     */
    public function uninstall(): void
    {
        $this->wpdb->query("DROP TABLE IF EXISTS {$this->tableName}");
    }
}
