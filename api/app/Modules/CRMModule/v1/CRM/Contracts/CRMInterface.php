<?php

namespace App\Modules\CRMModule\v1\CRM\Contracts;

use App\Modules\CRMModule\v1\CRM\DTOs\ContactDTO;
use App\Modules\CRMModule\v1\CRM\DTOs\DealDTO;
use App\Modules\CRMModule\v1\CRM\DTOs\LeadDTO;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

interface CRMInterface
{
    public function getContacts(string $organizationId, ?array $filters = null): Collection;

    public function createContact(ContactDTO $contactDTO): Model;

    public function updateContact(int $id, ContactDTO $contactDTO): Model;

    public function deleteContact(int $id): bool;

    public function getLeads(string $organizationId, ?array $filters = null): Collection;

    public function createLead(LeadDTO $leadDTO): Model;

    public function updateLead(int $id, LeadDTO $leadDTO): Model;

    public function deleteLead(int $id): bool;

    public function getDeals(string $organizationId, ?array $filters = null): Collection;

    public function createDeal(DealDTO $dealDTO): Model;

    public function updateDeal(int $id, DealDTO $dealDTO): Model;

    public function deleteDeal(int $id): bool;
}
