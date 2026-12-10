<?php

namespace Daljo25\FilamentDependencyManager\Models;

use Daljo25\FilamentDependencyManager\Services\NpmService;
use Illuminate\Database\Eloquent\Model;
use Sushi\Sushi;

/**
 * @property string $name
 * @property string $type
 * @property string $version
 * @property string $latest
 * @property string|null $description
 */
class NpmPackage extends Model
{
    use Sushi;

    protected $schema = [
        'name' => 'string',
        'type' => 'string',
        'version' => 'string',
        'latest' => 'string',
        'latest-status' => 'string',
        'description' => 'string',
    ];

    public function getRows(): array
    {
        return app(NpmService::class)->getOutdatedPackages();
    }
}
