<?php

namespace App\Modules\TransactionModules\v1\ERP\Repositories;

use App\Modules\TransactionModules\v1\ERP\Contracts\ERPRepositoryInterface;
use App\Modules\TransactionModules\v1\ERP\Models\ERPProduct;
use App\Support\Crud\BaseRepository;

class ERPRepository extends BaseRepository implements ERPRepositoryInterface
{
    protected string $model = ERPProduct::class;
}
