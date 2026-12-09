<?php

namespace JiraCloud\Test;

use AllowDynamicProperties;
use JiraCloud\Issue\Comment;
use JiraCloud\Issue\IssueField;
use JiraCloud\Issue\IssueSearchResult;
use JiraCloud\JsonMapperHelper;
use JsonMapper;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;

/**
 * JsonMapper stores Jira fields that are not declared on the target class.
 * PHP 8.2 deprecates that unless the class allows dynamic properties.
 *
 * @see https://github.com/lesstif/php-JiraCloud-RESTAPI/issues/108
 */
class DynamicPropertyTest extends TestCase
{
    public function testSearchResultIsLastDoesNotDeprecate(): void
    {
        $warnings = $this->captureDeprecations(function () use (&$result): void {
            $mapper = new JsonMapper();
            $mapper->bStrictNullTypes = false;
            $mapper->undefinedPropertyHandler = [new JsonMapperHelper(), 'setUndefinedProperty'];
            $json = json_decode('{"isLast":true,"issues":[]}');
            $result = $mapper->map($json, new IssueSearchResult());
        });

        $this->assertSame([], $warnings);
        $this->assertTrue($result->isLast);
    }

    public function testUndefinedJsonPropertyStaysReadableWithoutDeprecation(): void
    {
        $warnings = $this->captureDeprecations(function () use (&$comment, &$field): void {
            $comment = new Comment();
            JsonMapperHelper::setUndefinedProperty($comment, 'extra', 'value');

            $field = new IssueField();
            JsonMapperHelper::setUndefinedProperty($field, 'customfield_10000', 'Maintenance');
        });

        $this->assertSame([], $warnings);
        $this->assertSame('value', $comment->extra);
        $this->assertSame('Maintenance', $field->customfield_10000);
        $this->assertSame('Maintenance', $field->customFields['customfield_10000']);
    }

    public function testEveryModelClassAllowsDynamicProperties(): void
    {
        $missing = [];
        foreach ($this->modelClasses() as $class) {
            if (!$this->allowsDynamicProperties($class)) {
                $missing[] = $class;
            }
        }

        $this->assertSame([], $missing);
    }

    /**
     * @param callable(): void $callback
     *
     * @return string[]
     */
    private function captureDeprecations(callable $callback): array
    {
        $warnings = [];
        set_error_handler(function (int $severity, string $message) use (&$warnings): bool {
            if ($severity === E_DEPRECATED && str_contains($message, 'dynamic property')) {
                $warnings[] = $message;
            }

            return true;
        });

        try {
            $callback();
        } finally {
            restore_error_handler();
        }

        return $warnings;
    }

    /**
     * @return string[]
     */
    private function modelClasses(): array
    {
        $classes = [];
        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator(
            dirname(__DIR__).'/src',
            RecursiveDirectoryIterator::SKIP_DOTS
        ));

        foreach ($files as $file) {
            if (!$file->isFile() || $file->getExtension() !== 'php') {
                continue;
            }
            if ($file->getFilename() === 'NoOperationMonologHandler.php') {
                continue;
            }

            $code = file_get_contents($file->getPathname());
            if (!preg_match('/^(?:abstract |final )?class (\w+)/m', $code, $match)) {
                continue;
            }
            if (!preg_match('/^namespace ([^;]+);/m', $code, $namespace)) {
                continue;
            }

            $class = $namespace[1].'\\'.$match[1];
            if ($this->isInfrastructureName($match[1])) {
                continue;
            }
            if (!class_exists($class)) {
                continue;
            }

            $reflection = new ReflectionClass($class);
            if ($reflection->isAbstract() || $reflection->isInterface() || $reflection->isTrait()) {
                continue;
            }

            $classes[] = $class;
        }

        sort($classes);

        return $classes;
    }

    private function isInfrastructureName(string $name): bool
    {
        if (str_ends_with($name, 'Service') || str_ends_with($name, 'Client')) {
            return true;
        }

        return in_array($name, [
            'JiraException',
            'JsonMapperHelper',
            'Dumper',
            'JiraCloudApiServiceProvider',
            'NoOperationMonologHandlerV3',
            'AbstractConfiguration',
            'DotEnvConfiguration',
            'ArrayConfiguration',
            'JqlQuery',
            'JqlFunction',
        ], true);
    }

    private function allowsDynamicProperties(string $class): bool
    {
        $reflection = new ReflectionClass($class);
        for ($current = $reflection; $current instanceof ReflectionClass; $current = $current->getParentClass()) {
            if ($current->getAttributes(AllowDynamicProperties::class) !== []) {
                return true;
            }
        }

        return $reflection->hasMethod('__set') && $reflection->getMethod('__set')->isPublic();
    }
}
