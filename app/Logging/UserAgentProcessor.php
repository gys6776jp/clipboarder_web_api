<?php

/**
 * ---------------------------------------------------------------------------
 * File: UserAgentProcessor.php
 * Description: Monolog processor that adds the user agent information from the
 *              incoming HTTP request to the log record's extra data.
 * Author: gysnet
 * Created: 2025-05-10
 * Copyright: (c) 2025 gysnet All rights reserved.
 * ---------------------------------------------------------------------------
 */

namespace App\Logging;

use Illuminate\Support\Facades\Request;
use Monolog\LogRecord;
use Monolog\Processor\ProcessorInterface;

class UserAgentProcessor implements ProcessorInterface
{
    public function __invoke(LogRecord $record): LogRecord
    {
        $record['extra']['user_agent'] = Request::header('User-Agent') ?? 'N/A';
        return $record;
    }
}
