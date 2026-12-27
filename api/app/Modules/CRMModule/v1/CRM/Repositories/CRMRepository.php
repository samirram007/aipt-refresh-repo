<?php

namespace App\Modules\CRMModule\v1\CRM\Repositories;

use App\Modules\CRMModule\v1\CRM\DTOs\ContactDTO;
use App\Modules\CRMModule\v1\CRM\DTOs\DealDTO;
use App\Modules\CRMModule\v1\CRM\DTOs\LeadDTO;
use App\Modules\CRMModule\v1\CRM\Models\Contact;
use App\Modules\CRMModule\v1\CRM\Models\Deal;
use App\Modules\CRMModule\v1\CRM\Models\Lead;
use Illuminate\Database\Eloquent\Collection;

class CRMRepository
{
    public function getContacts(string $organizationId, ?array $filters = null): Collection
    {
        $query = Contact::where('tenant_id', $organizationId);

        if ($filters) {
            if (isset($filters['type'])) {
                $query->where('type', $filters['type']);
            }
            if (isset($filters['search'])) {
                $query->where('first_name', 'like', '%'.$filters['search'].'%');
            }
        }

        return $query->orderBy('last_name')->get();
    }

    public function createContact(ContactDTO $contactDTO): Contact
    {
        return Contact::create([
            'first_name' => $contactDTO->first_name,
            'last_name' => $contactDTO->last_name,
            'email' => $contactDTO->email,
            'phone' => $contactDTO->phone,
            'company' => $contactDTO->company,
            'type' => $contactDTO->type,
            'address' => $contactDTO->address,
            'city' => $contactDTO->city,
            'state' => $contactDTO->state,
            'zip_code' => $contactDTO->zip_code,
            'country' => $contactDTO->country,
            'notes' => $contactDTO->notes,
        ]);
    }

    public function updateContact(int $id, ContactDTO $contactDTO): Contact
    {
        $contact = Contact::findOrFail($id);

        $contact->update([
            'first_name' => $contactDTO->first_name,
            'last_name' => $contactDTO->last_name,
            'email' => $contactDTO->email,
            'phone' => $contactDTO->phone,
            'company' => $contactDTO->company,
            'type' => $contactDTO->type,
            'address' => $contactDTO->address,
            'city' => $contactDTO->city,
            'state' => $contactDTO->state,
            'zip_code' => $contactDTO->zip_code,
            'country' => $contactDTO->country,
            'notes' => $contactDTO->notes,
        ]);

        return $contact;
    }

    public function deleteContact(int $id): bool
    {
        return Contact::findOrFail($id)->delete();
    }

    public function getLeads(string $organizationId, ?array $filters = null): Collection
    {
        $query = Lead::where('tenant_id', $organizationId);

        if ($filters) {
            if (isset($filters['status'])) {
                $query->where('status', $filters['status']);
            }
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function createLead(LeadDTO $leadDTO): Lead
    {
        return Lead::create([
            'first_name' => $leadDTO->first_name,
            'last_name' => $leadDTO->last_name,
            'email' => $leadDTO->email,
            'phone' => $leadDTO->phone,
            'company' => $leadDTO->company,
            'status' => $leadDTO->status,
            'value' => $leadDTO->value,
            'source' => $leadDTO->source,
        ]);
    }

    public function updateLead(int $id, LeadDTO $leadDTO): Lead
    {
        $lead = Lead::findOrFail($id);

        $lead->update([
            'first_name' => $leadDTO->first_name,
            'last_name' => $leadDTO->last_name,
            'email' => $leadDTO->email,
            'phone' => $leadDTO->phone,
            'company' => $leadDTO->company,
            'status' => $leadDTO->status,
            'value' => $leadDTO->value,
            'source' => $leadDTO->source,
        ]);

        return $lead;
    }

    public function deleteLead(int $id): bool
    {
        return Lead::findOrFail($id)->delete();
    }

    public function getDeals(string $organizationId, ?array $filters = null): Collection
    {
        $query = Deal::where('tenant_id', $organizationId);

        if ($filters) {
            if (isset($filters['stage'])) {
                $query->where('stage', $filters['stage']);
            }
        }

        return $query->orderBy('created_at', 'desc')->get();
    }

    public function createDeal(DealDTO $dealDTO): Deal
    {
        return Deal::create([
            'title' => $dealDTO->title,
            'contact_id' => $dealDTO->contact_id,
            'value' => $dealDTO->value,
            'stage' => $dealDTO->stage,
            'expected_close_date' => $dealDTO->expected_close_date,
            'description' => $dealDTO->description,
            'assigned_to' => $dealDTO->assigned_to,
        ]);
    }

    public function updateDeal(int $id, DealDTO $dealDTO): Deal
    {
        $deal = Deal::findOrFail($id);

        $deal->update([
            'title' => $dealDTO->title,
            'contact_id' => $dealDTO->contact_id,
            'value' => $dealDTO->value,
            'stage' => $dealDTO->stage,
            'expected_close_date' => $dealDTO->expected_close_date,
            'description' => $dealDTO->description,
            'assigned_to' => $dealDTO->assigned_to,
        ]);

        return $deal;
    }

    public function deleteDeal(int $id): bool
    {
        return Deal::findOrFail($id)->delete();
    }
}
