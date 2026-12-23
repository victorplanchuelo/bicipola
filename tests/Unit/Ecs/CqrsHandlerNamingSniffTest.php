<?php

declare(strict_types=1);

namespace App\Tests\Unit\Ecs;

use BiciPola\Ecs\CqrsHandlerNamingSniff;
use FilesystemIterator;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use PHP_CodeSniffer\Config;
use PHP_CodeSniffer\Files\DummyFile;
use PHP_CodeSniffer\Ruleset;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use ReflectionClass;
use RuntimeException;

final class CqrsHandlerNamingSniffTest extends TestCase
{
	private string $workspaceDirectory;

	protected function setUp(): void
	{
		$this->workspaceDirectory = dirname(__DIR__, 3) . '/src/EcsCqrsSniffTest_' . bin2hex(random_bytes(8));

		if (!mkdir($this->workspaceDirectory, 0777, true) && !is_dir($this->workspaceDirectory)) {
			throw new RuntimeException(sprintf('Cannot create directory "%s".', $this->workspaceDirectory));
		}
	}

	protected function tearDown(): void
	{
		$this->removeDirectory($this->workspaceDirectory);
	}

	#[Test]
	public function itReportsACommandWithoutHandler(): void
	{
		$errors = $this->runSniff(
			$this->sourcePath('Mobility/Application/StartTripCommand.php'),
			$this->classSource('StartTripCommand')
		);

		self::assertSame(
			["Command 'StartTripCommand' needs handler 'StartTripCommandHandler'. Convention: docs/architecture/cqrs.md"],
			$errors
		);
	}

	#[Test]
	public function itAcceptsACommandWithHandler(): void
	{
		$this->writeFile('Mobility/Application/StartTripCommandHandler.php');
		$errors = $this->runSniff(
			$this->sourcePath('Mobility/Application/StartTripCommand.php'),
			$this->classSource('StartTripCommand')
		);

		self::assertSame([], $errors);
	}

	#[Test]
	public function itReportsAQueryWithoutHandler(): void
	{
		$errors = $this->runSniff(
			$this->sourcePath('Mobility/Application/GetTripQuery.php'),
			$this->classSource('GetTripQuery')
		);

		self::assertSame(
			["Query 'GetTripQuery' needs handler 'GetTripQueryHandler'. Convention: docs/architecture/cqrs.md"],
			$errors
		);
	}

	#[Test]
	public function itAcceptsAQueryWithHandler(): void
	{
		$this->writeFile('Mobility/Application/GetTripQueryHandler.php');
		$errors = $this->runSniff(
			$this->sourcePath('Mobility/Application/GetTripQuery.php'),
			$this->classSource('GetTripQuery')
		);

		self::assertSame([], $errors);
	}

	#[Test]
	public function itIgnoresClassesOutsideApplication(): void
	{
		$errors = $this->runSniff(
			$this->sourcePath('Mobility/Domain/StartTripCommand.php'),
			$this->classSource('StartTripCommand', 'App\\Mobility\\Domain')
		);

		self::assertSame([], $errors);
	}

	#[Test]
	public function itIgnoresClassesThatAreNotCommandsOrQueries(): void
	{
		$errors = $this->runSniff(
			$this->sourcePath('Mobility/Application/Bike.php'),
			$this->classSource('Bike')
		);

		self::assertSame([], $errors);
	}

	#[Test]
	public function itAcceptsAHandlerInAnApplicationSubdirectory(): void
	{
		$this->writeFile('Mobility/Application/Handlers/StartTripCommandHandler.php');
		$errors = $this->runSniff(
			$this->sourcePath('Mobility/Application/StartTripCommand.php'),
			$this->classSource('StartTripCommand')
		);

		self::assertSame([], $errors);
	}

	#[Test]
	public function itIncludesTheConventionDocumentInTheErrorMessage(): void
	{
		$errors = $this->runSniff(
			$this->sourcePath('Mobility/Application/StartTripCommand.php'),
			$this->classSource('StartTripCommand')
		);

		self::assertCount(1, $errors);
		self::assertStringContainsString('Convention: docs/architecture/cqrs.md', $errors[0]);
	}

	/**
	 * @return list<string>
	 */
	private function runSniff(string $filePath, string $contents): array
	{
		$config = new Config([], false);
		$config->annotations = false;
		$config->tabWidth = 4;
		$config->encoding = 'UTF-8';

		$rulesetReflection = new ReflectionClass(Ruleset::class);
		/** @var Ruleset $ruleset */
		$ruleset = $rulesetReflection->newInstanceWithoutConstructor();

		// PHPCS derives the error source from the sniff class name. The ECS sniff
		// uses a class name outside the PHPCS Standard\Sniffs\Category layout.
		$sniffClass = 'TestStandard\\Sniffs\\Cqrs\\CqrsHandlerNamingSniff';
		$ruleset->sniffs = [$sniffClass => new CqrsHandlerNamingSniff()];
		$ruleset->sniffCodes = ['TestStandard.Cqrs.CqrsHandlerNaming' => $sniffClass];
		$ruleset->tokenListeners = [
			T_CLASS => [
				$sniffClass => [
					'class' => $sniffClass,
					'source' => 'TestStandard.Cqrs.CqrsHandlerNaming',
					'ignore' => [],
					'include' => [],
				],
			],
		];
		$ruleset->ignorePatterns = [];
		$ruleset->includePatterns = [];
		$ruleset->ruleset = [];

		$dummyContents = 'phpcs_input_file: ' . $filePath . "\n" . $contents;
		$file = new DummyFile($dummyContents, $ruleset, $config);
		$file->process();

		/** @var array<int, array<int, array<int, array{message: string}>>> $errors */
		$errors = $file->getErrors();
		$messages = [];

		foreach ($errors as $lineErrors) {
			foreach ($lineErrors as $columnErrors) {
				foreach ($columnErrors as $error) {
					$messages[] = $error['message'];
				}
			}
		}

		return $messages;
	}

	private function classSource(string $className, string $namespace = 'App\\Mobility\\Application'): string
	{
		return sprintf(
			"<?php\n\nnamespace %s;\n\nfinal class %s\n{\n}\n",
			$namespace,
			$className
		);
	}

	private function sourcePath(string $relativePath): string
	{
		$path = $this->workspaceDirectory . '/' . $relativePath;
		$directory = dirname($path);

		if (!is_dir($directory) && !mkdir($directory, 0777, true) && !is_dir($directory)) {
			throw new RuntimeException(sprintf('Cannot create directory "%s".', $directory));
		}

		return $path;
	}

	private function writeFile(string $relativePath): void
	{
		$path = $this->sourcePath($relativePath);

		if (file_put_contents($path, "<?php\n") === false) {
			throw new RuntimeException(sprintf('Cannot write file "%s".', $path));
		}
	}

	private function removeDirectory(string $directory): void
	{
		if (!is_dir($directory)) {
			return;
		}

		$files = new RecursiveIteratorIterator(
			new RecursiveDirectoryIterator($directory, FilesystemIterator::SKIP_DOTS),
			RecursiveIteratorIterator::CHILD_FIRST
		);

		foreach ($files as $file) {
			$path = $file->getPathname();

			if ($file->isDir()) {
				rmdir($path);
			} else {
				unlink($path);
			}
		}

		rmdir($directory);
	}
}
