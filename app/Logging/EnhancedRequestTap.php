<?php

/**
 * ---------------------------------------------------------------------------
 * File: EnhancedRequestTap.php
 * Description: Adds Monolog processors to enhance logging with request info,
 *              source file details, and user agent data for Laravel logs.
 * Author: gysnet
 * Created: 2025-05-10
 * Copyright: (c) 2025 gysnet All rights reserved.
 * ---------------------------------------------------------------------------
 */

namespace App\Logging;

use Illuminate\Log\Logger;
use Monolog\Processor\WebProcessor;
use Monolog\Processor\IntrospectionProcessor;
use Monolog\Logger as MonologLogger;

class EnhancedRequestTap
{
    public function __invoke(Logger $logger)
    {
        $wp = new WebProcessor();
        $ip = new IntrospectionProcessor(
                MonologLogger::DEBUG,
                ['Illuminate\\', 'Laravel\\'] // 除外するクラス
        );
        $ua = new UserAgentProcessor();

        // 下から上の順番に、左から右にログ項目が出る
        foreach ($logger->getHandlers() as $handler) {
            $handler->pushProcessor($ua);
            $handler->pushProcessor($wp);
            $handler->pushProcessor($ip);
        }
    }
}
