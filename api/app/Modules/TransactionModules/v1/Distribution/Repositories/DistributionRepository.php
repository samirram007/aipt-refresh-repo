<?php

namespace App\Modules\TransactionModules\v1\Distribution\Repositories;

use App\Modules\TransactionModules\v1\Distribution\Contracts\DistributionRepositoryInterface;
use App\Modules\TransactionModules\v1\Distribution\Models\ItemBatch;
use App\Modules\TransactionModules\v1\Distribution\Models\PartyDistributionProfile;
use App\Modules\TransactionModules\v1\Distribution\Models\PriceList;
use App\Modules\TransactionModules\v1\Distribution\Models\PriceListItem;
use App\Modules\TransactionModules\v1\Distribution\Models\Salesperson;
use App\Modules\TransactionModules\v1\Distribution\Models\Territory;
use App\Modules\TransactionModules\v1\Distribution\Models\TradeScheme;
use App\Modules\TransactionModules\v1\Distribution\Models\TradeSchemeRule;
use App\Support\Crud\BaseRepository;

class DistributionRepository extends BaseRepository implements DistributionRepositoryInterface
{
    protected string $model = PriceList::class;

    public function itemBatches()
    {
        return ItemBatch::query()->get();
    }

    public function createItemBatch(array $data)
    {
        return ItemBatch::query()->create($data);
    }

    public function findItemBatch(string $id)
    {
        return ItemBatch::query()->findOrFail($id);
    }

    public function updateItemBatch(string $id, array $data)
    {
        $record = ItemBatch::query()->findOrFail($id);
        $record->fill($data);
        $record->save();

        return $record->fresh();
    }

    public function priceLists()
    {
        return PriceList::query()->orderByDesc('effective_from')->get();
    }

    public function createPriceList(array $data)
    {
        return PriceList::query()->create($data);
    }

    public function findPriceList(string $id)
    {
        return PriceList::query()->findOrFail($id);
    }

    public function updatePriceList(string $id, array $data)
    {
        $record = PriceList::query()->findOrFail($id);
        $record->fill($data);
        $record->save();

        return $record->fresh();
    }

    public function priceListItems(?string $listId = null)
    {
        $query = PriceListItem::query();
        if ($listId) {
            $query->where('price_list_id', $listId);
        }

        return $query->get();
    }

    public function createPriceListItem(array $data)
    {
        return PriceListItem::query()->create($data);
    }

    public function findPriceListItem(string $id)
    {
        return PriceListItem::query()->findOrFail($id);
    }

    public function updatePriceListItem(string $id, array $data)
    {
        $record = PriceListItem::query()->findOrFail($id);
        $record->fill($data);
        $record->save();

        return $record->fresh();
    }

    public function tradeSchemes()
    {
        return TradeScheme::query()->with('rules')->get();
    }

    public function createTradeScheme(array $data, array $rules = [])
    {
        $record = TradeScheme::query()->create($data);
        foreach ($rules as $rule) {
            if (is_array($rule)) {
                TradeSchemeRule::query()->create($rule);
            }
        }

        return $record->load('rules');
    }

    public function findTradeScheme(string $id)
    {
        return TradeScheme::query()->findOrFail($id);
    }

    public function updateTradeScheme(string $id, array $data)
    {
        $record = TradeScheme::query()->findOrFail($id);
        $record->fill($data);
        $record->save();

        return $record->fresh()->load('rules');
    }

    public function createTradeSchemeRule(string $schemeId, array $data)
    {
        return TradeSchemeRule::query()->create($data);
    }

    public function territories()
    {
        return Territory::query()->get();
    }

    public function createTerritory(array $data)
    {
        return Territory::query()->create($data);
    }

    public function salespersons()
    {
        return Salesperson::query()->get();
    }

    public function createSalesperson(array $data)
    {
        return Salesperson::query()->create($data);
    }

    public function partyProfiles()
    {
        return PartyDistributionProfile::query()->get();
    }

    public function upsertPartyProfile(?string $ledgerId, array $data)
    {
        return PartyDistributionProfile::query()->updateOrCreate(
            ['account_ledger_id' => $ledgerId],
            $data,
        );
    }

    public function findPartyProfile(string $id)
    {
        return PartyDistributionProfile::query()->findOrFail($id);
    }

    public function updatePartyProfile(string $id, array $data)
    {
        $record = PartyDistributionProfile::query()->findOrFail($id);
        $record->fill($data);
        $record->save();

        return $record->fresh();
    }
}
