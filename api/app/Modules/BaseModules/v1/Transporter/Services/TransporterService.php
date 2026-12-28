<?php

namespace App\Modules\BaseModules\v1\Transporter\Services;

use App\Modules\BaseModules\v1\AccountLedger\Models\AccountLedger;
use App\Modules\BaseModules\v1\Transporter\Contracts\TransporterServiceInterface;
use App\Modules\BaseModules\v1\Transporter\Models\Transporter;
use Illuminate\Database\Eloquent\Collection;

class TransporterService implements TransporterServiceInterface
{
    protected $resource = ['account_ledger', 'address'];

    public function getAll(): Collection
    {
        return Transporter::with($this->resource)->get();
    }

    public function getById(string $id): ?Transporter
    {
        return Transporter::with($this->resource)->findOrFail($id);
    }

    public function store(array $data): Transporter
    {
        $transporter = Transporter::create($data);

        if (! empty($data['address'])) {

            $data['address']['address_type'] = 'office';
            $data['address']['addressable_type'] = 'transporter';
            $data['address']['addressable_id'] = $transporter->id;
            // dump($data['address']);
            $transporter->address()->create($data['address']);
            // dd($data['address']);
        }
        if (! empty($data['account_group_id'])) {

            $data['account_ledger']['name'] = $transporter->name;
            $data['account_ledger']['code'] = $transporter->name;
            $data['account_ledger']['account_group_id'] = $data['account_group_id'];
            $data['account_ledger']['ledgerable_type'] = 'transporter';
            $data['account_ledger']['ledgerable_id'] = $transporter->id;
            // dump($data['address']);
            $transporter->account_ledger()->create($data['account_ledger']);
            // dd($data['address']);
        }

        // 'ledgerable_id',
        // 'ledgerable_type'
        return $transporter->load($this->resource);
    }

    private function verifyUniqueLedgerName(string $name, ?string $id = null): string
    {
        if (empty(trim($name))) {
            throw new \InvalidArgumentException('Ledger name cannot be empty.');
        }

        $baseName = trim($name);
        $uniqueName = $baseName;
        $counter = 1;
        while (AccountLedger::ledgerNameExists($uniqueName)) {
            $uniqueName = sprintf('%s-%04d', $baseName, $counter);
            $counter++;
        }

        return $uniqueName;
    }

    public function update(array $data, string $id): Transporter
    {
        $transporter = Transporter::findOrFail($id);
        $previousName = $transporter->name;
        $transporter->update($data);

        if (isset($data['address'])) {

            $data['address']['address_type'] = 'office';
            $data['address']['addressable_type'] = 'transporter';
            $data['address']['addressable_id'] = $transporter->id;
            if (! empty($data['address']['id'])) {
                $address = $transporter->address()->find($data['address']['id']);
                $address?->update($data['address']);
            } else {
                $transporter->address()->create($data['address']);
            }
        }
        $isDirty = $previousName != ($data['name'] ?? $transporter->name);

        if (isset($data['account_group_id'])) {
            $accountLedger = AccountLedger::where('ledgerable_id', $transporter->id)->first();

            if ($isDirty) {
                $data['account_ledger']['name'] = $this->verifyUniqueLedgerName($transporter->name, $transporter->id);
                $data['account_ledger']['code'] = $data['account_ledger']['name'];
            }
            $data['account_ledger']['account_group_id'] = $data['account_group_id'];
            $data['account_ledger']['ledgerable_type'] = 'transporter';
            $data['account_ledger']['ledgerable_id'] = $transporter->id;
            if ($accountLedger) {
                $accountLedger->update($data['account_ledger']);
            } else {

                $transporter->account_ledger()->create($data['account_ledger']);
            }

        }

        return $transporter->fresh()->load($this->resource);
    }

    public function delete(string $id): bool
    {
        $record = Transporter::findOrFail($id);

        return $record->delete();
    }
}
