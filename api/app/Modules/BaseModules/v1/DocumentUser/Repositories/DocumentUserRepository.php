<?php

namespace App\Modules\BaseModules\v1\DocumentUser\Repositories;

use App\Modules\BaseModules\v1\DocumentUser\Contracts\DocumentUserRepositoryInterface;
use App\Modules\BaseModules\v1\DocumentUser\Models\DocumentUser;
use App\Support\Crud\BaseRepository;

class DocumentUserRepository extends BaseRepository implements DocumentUserRepositoryInterface
{
    protected string $model = DocumentUser::class;

    protected array $with = [];
}
