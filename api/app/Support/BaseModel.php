<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Model;

/**
 * Shared base for every module model.
 *
 * The connection is resolved from the model `$connection` property, which the
 * environment base classes (central, tenant, tenant transaction) set. Base
 * casts are merged with the model casts.
 */
abstract class BaseModel extends Model
{
    protected $casts = [];

    protected static array $baseCasts = [];

    public function getConnectionName(): ?string
    {
        return $this->connection ?: $this->resolveDefaultConnection();
    }

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);

        // Merge baseCasts into $casts
        if (property_exists(static::class, 'baseCasts')) {
            $this->casts = array_merge($this->casts, static::$baseCasts);
        }
    }

    /**
     * Models without an explicit connection use the tenant database.
     */
    protected function resolveDefaultConnection(): string
    {
        return 'company';
    }
}
