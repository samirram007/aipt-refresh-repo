<?php

namespace App\Modules\BaseModules\v1\AccountLedger\Repositories;

use App\Modules\BaseModules\v1\AccountGroup\Models\AccountGroup;
use App\Modules\BaseModules\v1\AccountLedger\Contracts\AccountLedgerRepositoryInterface;
use App\Modules\BaseModules\v1\AccountLedger\Models\AccountLedger;
use App\Support\Crud\BaseRepository;
use Illuminate\Database\Eloquent\Collection;

class AccountLedgerRepository extends BaseRepository implements AccountLedgerRepositoryInterface
{
    protected string $model = AccountLedger::class;

    protected array $with = ['account_group.account_nature'];

    protected array $searchableFields = ['name', 'code'];

    public function getByGroupCodes(array $codes, array $with = []): Collection
    {
        $relations = $with !== [] ? $with : $this->with;
        $groupIds = AccountGroup::query()->whereIn('code', $codes)->pluck('id')->all();

        if ($groupIds === []) {
            return new Collection;
        }

        return $this->remember(
            'getByGroupCodes',
            [$codes, $groupIds, $relations],
            fn () => AccountLedger::query()
                ->with($relations)
                ->whereIn('account_group_id', $groupIds)
                ->orderBy('name')
                ->get(),
        );
    }
}
