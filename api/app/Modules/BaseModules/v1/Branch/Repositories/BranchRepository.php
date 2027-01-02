<?php

namespace App\Modules\BaseModules\v1\Branch\Repositories;

use App\Modules\BaseModules\v1\Branch\Contracts\BranchRepositoryInterface;
use App\Modules\BaseModules\v1\Branch\Models\Branch;
use App\Support\Crud\BaseRepository;

class BranchRepository extends BaseRepository implements BranchRepositoryInterface
{
    protected string $model = Branch::class;

    protected array $with = [];
}
