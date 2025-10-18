<?php

namespace Mbran\SimpleActivityLogger;

final class Config
{
    public const  TABLE_NAME = 'simple_activity_logger';
    public const TEXT_DOMAIN = 'simple-activity-logger';
    public const TEMPLATES_DIR = SAL_PATH . 'templates';
    public const ADMIN_TEMPLATES_DIR = self::TEMPLATES_DIR . '/admin';
}
