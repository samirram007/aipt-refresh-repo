<?php

namespace App\Modules\BaseModules\v1\AccountGroup\Repositories;

use App\Modules\BaseModules\v1\AccountGroup\Contracts\AccountGroupRepositoryInterface;
use App\Modules\BaseModules\v1\AccountGroup\Models\AccountGroup;
use App\Support\Crud\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class AccountGroupRepository extends BaseRepository implements AccountGroupRepositoryInterface
{
    protected string $model = AccountGroup::class;

    protected array $with = ['account_nature'];

    public function getCurrentLiabilityGroups(): Collection
    {
        $root = AccountGroup::query()->where('code', 'CL')->first();

        if (! $root) {
            return new Collection;
        }

        return AccountGroup::query()
            ->with($this->with)
            ->where(function ($query) use ($root) {
                $query->whereKey($root->id)->orWhere('parent_id', $root->id);
            })
            ->orderBy('name')
            ->get();
    }
}
