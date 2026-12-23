<?php

declare(strict_types=1);

use PHP_CodeSniffer\Util\Tokens;

require_once dirname(__DIR__) . '/vendor/symplify/easy-coding-standard/vendor/squizlabs/php_codesniffer/autoload.php';
require_once dirname(__DIR__) . '/ecs/CqrsHandlerNamingSniff.php';

if (!defined('PHP_CODESNIFFER_CBF')) {
	define('PHP_CODESNIFFER_CBF', false);
}

if (!defined('PHP_CODESNIFFER_VERBOSITY')) {
	define('PHP_CODESNIFFER_VERBOSITY', 0);
}

if (!class_exists(Tokens::class)) {
	throw new \RuntimeException('PHP_CodeSniffer token constants are not available.');
}
