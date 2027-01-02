<?php

namespace App\Modules\BaseModules\v1\Document\Repositories;

use App\Modules\BaseModules\v1\Document\Contracts\DocumentRepositoryInterface;
use App\Modules\BaseModules\v1\Document\Models\Document;
use App\Support\Crud\BaseRepository;

class DocumentRepository extends BaseRepository implements DocumentRepositoryInterface
{
    protected string $model = Document::class;

    protected array $with = [];
}
