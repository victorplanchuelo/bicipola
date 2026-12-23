<?php

declare(strict_types=1);

namespace BiciPola\Ecs;

use FilesystemIterator;
use PHP_CodeSniffer\Files\File;
use PHP_CodeSniffer\Sniffs\Sniff;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * Requires a matching CommandHandler or QueryHandler for each command or query
 * class in src/<Module>/Application/.
 *
 * @see docs/architecture/cqrs.md
 */
final class CqrsHandlerNamingSniff implements Sniff
{
    private const APPLICATION_DIRECTORY = '/Application/';

    // Keep the request suffix: StartTripCommand -> StartTripCommandHandler.
    private const HANDLER_SUFFIX = 'Handler';

    /**
     * @var array<string, array<string, true>>
     */
    private static array $handlerFilesByApplicationRoot = [];

    /**
     * @return array<int|string>
     */
    public function register(): array
    {
        return [T_CLASS];
    }

    public function process(File $phpcsFile, int $stackPtr): void
    {
        $filePath = str_replace('\\', '/', $phpcsFile->getFilename());

        if (!$this->isSourceApplicationFile($filePath)) {
            return;
        }

        $tokens = $phpcsFile->getTokens();

        $previousPointer = $phpcsFile->findPrevious(
            [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT],
            $stackPtr - 1,
            null,
            true
        );

        if ($previousPointer !== false && $tokens[$previousPointer]['code'] === T_DOUBLE_COLON) {
            return;
        }

        $namePointer = $phpcsFile->findNext(
            [T_WHITESPACE, T_COMMENT, T_DOC_COMMENT],
            $stackPtr + 1,
            null,
            true
        );

        if ($namePointer === false || $tokens[$namePointer]['code'] !== T_STRING) {
            return;
        }

        $className = $tokens[$namePointer]['content'];
        $requestType = $this->resolveRequestType($className);

        if ($requestType === null) {
            return;
        }

        $handlerClassName = $className . self::HANDLER_SUFFIX;

        if ($this->handlerExists($filePath, $handlerClassName)) {
            return;
        }

        $phpcsFile->addError(
            sprintf(
                "%s '%s' needs handler '%s'. Convention: docs/architecture/cqrs.md",
                $requestType,
                $className,
                $handlerClassName
            ),
            $stackPtr,
            'MissingHandler'
        );
    }

    private function isSourceApplicationFile(string $filePath): bool
    {
        if (!str_contains($filePath, self::APPLICATION_DIRECTORY)) {
            return false;
        }

        $sourceDirectory = str_replace('\\', '/', dirname(__DIR__)) . '/src/';

        if (str_starts_with($filePath, $sourceDirectory)) {
            return true;
        }

        return preg_match('#(^|\./)src/#', $filePath) === 1;
    }

    private function resolveRequestType(string $className): ?string
    {
        if (str_ends_with($className, 'Command')) {
            return 'Command';
        }

        if (str_ends_with($className, 'Query')) {
            return 'Query';
        }

        return null;
    }

    private function handlerExists(string $filePath, string $handlerClassName): bool
    {
        $handlerFile = $handlerClassName . '.php';

        if (is_file(dirname($filePath) . '/' . $handlerFile)) {
            return true;
        }

        $applicationRoot = $this->resolveApplicationRoot($filePath);

        if ($applicationRoot === null) {
            return false;
        }

        $handlerFiles = $this->findHandlerFiles($applicationRoot);

        return isset($handlerFiles[$handlerFile]);
    }

    private function resolveApplicationRoot(string $filePath): ?string
    {
        $position = strrpos($filePath, self::APPLICATION_DIRECTORY);

        if ($position === false) {
            return null;
        }

        return substr($filePath, 0, $position + strlen(self::APPLICATION_DIRECTORY));
    }

    /**
     * @return array<string, true>
     */
    private function findHandlerFiles(string $applicationRoot): array
    {
        if (isset(self::$handlerFilesByApplicationRoot[$applicationRoot])) {
            return self::$handlerFilesByApplicationRoot[$applicationRoot];
        }

        $handlerFiles = [];

        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($applicationRoot, FilesystemIterator::SKIP_DOTS)
        );

        foreach ($files as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }

            $basename = $file->getBasename();

            if (!str_ends_with($basename, 'Handler.php')) {
                continue;
            }

            $handlerFiles[$basename] = true;
        }

        self::$handlerFilesByApplicationRoot[$applicationRoot] = $handlerFiles;

        return $handlerFiles;
    }
}
