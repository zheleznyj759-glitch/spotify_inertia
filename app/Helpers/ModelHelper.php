<?php

namespace App\Helpers;

use App\Models\User;
use Illuminate\Support\Str;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RecursiveRegexIterator;
use RegexIterator;

/**
 * Helper class for working with Eloquent model classes.
 */
class ModelHelper
{
    public function getTable($modelClass): string
    {
        return resolve($modelClass)->getTable() ?? null;
    }

    /**
     * Find all model classes in the specified directory.
     */
    public function findModelClasses(string $directory): array
    {
        $models = [];

        $files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($directory));
        $files = new RegexIterator($files, '/^.+\.php$/i', RecursiveRegexIterator::GET_MATCH);

        foreach ($files as $file) {
            $filePath = $file[0];
            $classInfo = $this->getClassInfo($filePath);
            if ($classInfo !== null && $this->isModelClass($classInfo['namespace'], $classInfo['className'])) {
                $models[] = $classInfo['namespace'].'\\'.$classInfo['className'];
            }
        }

        return $models;
    }

    /**
     * Get the relative path of a file based on the application's base path.
     */
    public function getRelativePath(string $filePath): string
    {
        $basePath = app_path();
        $relativePath = str_replace($basePath, '', $filePath);

        return ltrim($relativePath, DIRECTORY_SEPARATOR);
    }

    /**
     * Extract the namespace and class name from a file containing a class definition.
     */
    public function getClassInfo(string $filePath): ?array
    {
        $fileContents = file_get_contents($filePath);
        $namespaceRegex = '/namespace\s+(.+?);/s';
        $classRegex = '/class\s+(\w+?)\s+extends\s+(Model|Authenticatable|SpatieRole|SpatiePermission)/s';

        if (preg_match($namespaceRegex, $fileContents, $namespaceMatches) && preg_match($classRegex, $fileContents, $classMatches)) {
            $namespace = $namespaceMatches[1];
            $className = $classMatches[1];

            return [
                'namespace' => $namespace,
                'className' => $className,
            ];
        }

        return null;
    }

    /**
     * Check if a class is a subclass of Eloquent's base model class.
     */
    public function isModelClass(string $namespace, string $className): bool
    {
        $isQualified = false;
        foreach (
            [
                'Illuminate\Database\Eloquent\Model',
                'Illuminate\Foundation\Auth\User',
                '\Spatie\Permission\Models\Permission',
                '\Spatie\Permission\Models\Role',
            ] as $modelNamespace
        ) {
            $fullyQualifiedModel = '\\'.ltrim($modelNamespace, '\\');
            $fullyQualifiedClass = '\\'.ltrim($namespace.'\\'.$className, '\\');
            $isQualified = is_subclass_of($fullyQualifiedClass, $fullyQualifiedModel);
            if ($isQualified) {
                break;
            }
        }

        return $isQualified;
    }

    /**
     * Get the list of classes to be used for enforcing MorphMap.
     */
    public function getEnforceMorpMapList(): array
    {
        return collect($this->findModelClasses(base_path('app/Models')))
            ->mapWithKeys(function ($class) {
                $value = Str::of($class)
                    ->replace('App\\Models\\', '')
                    ->replace('\\', '')
                    ->trim()
                    ->snake()
                    ->value();

                return [
                    $value => $class,
                ];
            })
            ->merge(['user' => User::class])
            ->all();
    }
}
