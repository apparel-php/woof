<?php

namespace Woof\Log;

class Logger
{
    /**
     * ERROR (エラー) レベルのログ出力を示す定数です。
     *
     * @var int
     */
    const LEVEL_ERROR = 0;

    /**
     * ALERT (警告) レベルのログ出力を示す定数です。
     *
     * @var int
     */
    const LEVEL_ALERT = 1;

    /**
     * INFO (情報提供) レベルのログ出力を示す定数です。
     *
     * @var int
     */
    const LEVEL_INFO  = 2;

    /**
     * DEBUG (デバッグ) レベルのログ出力を示す定数です。
     *
     * @var int
     */
    const LEVEL_DEBUG = 3;
}
