<?php

namespace App\Modules\BaseModules\v1\VoucherType\Services;

use App\Modules\BaseModules\v1\VoucherConfig\Models\VoucherClass;
use App\Modules\BaseModules\v1\VoucherType\Contracts\VoucherTypeServiceInterface;
use App\Modules\BaseModules\v1\VoucherType\Models\VoucherType;
use App\Modules\BaseModules\v1\VoucherType\Repositories\VoucherTypeRepository;
use App\Support\Crud\BaseService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class VoucherTypeService extends BaseService implements VoucherTypeServiceInterface
{
    public function __construct(VoucherTypeRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(string $id): VoucherType
    {
        /** @var VoucherType $type */
        $type = $this->repository->findOrFail($id);

        return $type;
    }

    public function store(array $data): VoucherType
    {
        $data = $this->prepare($data, null);

        /** @var VoucherType $type */
        $type = $this->repository->create($data);

        return $type;
    }

    public function update(array $data, string $id): VoucherType
    {
        $type = $this->getById($id);

        if ($type->is_system && array_key_exists('code', $data) && $data['code'] !== null) {
            if (Str::upper(trim((string) $data['code'])) !== (string) $type->code) {
                throw ValidationException::withMessages([
                    'code' => 'The code of a system voucher type cannot be changed.',
                ]);
            }
        }

        $data = $this->prepare($data, $type);

        /** @var VoucherType $updated */
        $updated = $this->repository->update($id, $data);

        return $updated;
    }

    public function delete(string $id): bool
    {
        $type = $this->getById($id);

        if ($type->is_system) {
            throw ValidationException::withMessages([
                'voucher_type' => 'System voucher types cannot be deleted.',
            ]);
        }

        if ($type->vouchers()->exists()) {
            throw ValidationException::withMessages([
                'voucher_type' => 'This voucher type is used by vouchers and cannot be deleted.',
            ]);
        }

        if (VoucherType::query()->where('parent_id', $type->id)->exists()) {
            throw ValidationException::withMessages([
                'voucher_type' => 'This voucher type has child types and cannot be deleted.',
            ]);
        }

        return $this->repository->delete($id);
    }

    /**
     * Normalize input and enforce voucher type rules.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function prepare(array $data, ?VoucherType $existing): array
    {
        $data['code'] = $this->resolveCode($data, $existing);

        $status = $data['status'] ?? $existing?->status ?? 'active';
        if ($status === null || trim((string) $status) === '') {
            $status = 'active';
        }

        $isActive = array_key_exists('is_active', $data)
            ? (bool) $data['is_active']
            : (bool) ($existing?->is_active ?? true);

        if (array_key_exists('status', $data) && ! array_key_exists('is_active', $data)) {
            $isActive = strtolower((string) $status) !== 'inactive';
        } elseif (array_key_exists('is_active', $data) && ! array_key_exists('status', $data)) {
            $status = $isActive ? 'active' : 'inactive';
        }

        $data['status'] = $status;
        $data['is_active'] = $isActive;
        $data['origin'] = $data['origin'] ?? $existing?->origin ?? 'company';

        foreach (['capabilities', 'settings'] as $field) {
            if (array_key_exists($field, $data)) {
                $data[$field] = $this->normalizeList($data[$field]);
            }
        }

        $parentId = $data['parent_id'] ?? $existing?->parent_id;
        if ($parentId) {
            if ($existing && (string) $parentId === (string) $existing->id) {
                throw ValidationException::withMessages([
                    'parent_id' => 'A voucher type cannot be its own parent.',
                ]);
            }

            $parent = VoucherType::query()->find($parentId);
            if (! $parent) {
                throw ValidationException::withMessages([
                    'parent_id' => 'The selected parent voucher type does not exist.',
                ]);
            }

            if ($existing) {
                $cursor = $parent;
                $guard = 0;
                while ($cursor && $guard++ < 100) {
                    if ((string) $cursor->id === (string) $existing->id) {
                        throw ValidationException::withMessages([
                            'parent_id' => 'The selected parent creates a parent cycle.',
                        ]);
                    }
                    $cursor = $cursor->parent_id ? VoucherType::query()->find($cursor->parent_id) : null;
                }
            }
        }

        if (! empty($data['default_class_id'])) {
            if (! $existing) {
                throw ValidationException::withMessages([
                    'default_class_id' => 'Create the voucher type before assigning a default class.',
                ]);
            }

            $classTypeId = VoucherClass::query()->where('id', $data['default_class_id'])->value('voucher_type_id');
            if ((string) $classTypeId !== (string) $existing->id) {
                throw ValidationException::withMessages([
                    'default_class_id' => 'The default class must belong to this voucher type.',
                ]);
            }
        }

        if (! $existing && empty($data['voucher_category_id'])) {
            throw ValidationException::withMessages([
                'voucher_category_id' => 'The voucher category field is required.',
            ]);
        }

        return $data;
    }

    /**
     * Normalize and validate the voucher type code.
     *
     * @param  array<string, mixed>  $data
     */
    private function resolveCode(array $data, ?VoucherType $existing): string
    {
        $code = array_key_exists('code', $data) ? $data['code'] : $existing?->code;

        if ($code === null || trim((string) $code) === '') {
            $name = (string) ($data['name'] ?? $existing?->name ?? '');
            $code = Str::upper(Str::slug($name, '_'));
            $code = substr($code, 0, 60);
        } else {
            $code = Str::upper(trim((string) $code));
            $code = (string) preg_replace('/[^A-Z0-9_\-]/', '_', $code);
        }

        if ($code === '') {
            throw ValidationException::withMessages([
                'code' => 'A voucher type code is required.',
            ]);
        }

        $duplicate = VoucherType::query()
            ->where('code', $code)
            ->when($existing, fn ($query) => $query->where('id', '!=', $existing->id))
            ->exists();

        if ($duplicate) {
            throw ValidationException::withMessages([
                'code' => 'The code has already been taken.',
            ]);
        }

        return $code;
    }

    /**
     * Accept arrays, JSON strings or comma-separated strings for JSON columns.
     *
     * @return array<mixed>|null
     */
    private function normalizeList(mixed $value): ?array
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_array($value)) {
            return array_is_list($value) ? array_values($value) : $value;
        }

        if (is_string($value)) {
            $trimmed = trim($value);
            $decoded = json_decode($trimmed, true);
            if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                return array_is_list($decoded) ? array_values($decoded) : $decoded;
            }

            return array_values(array_filter(array_map('trim', preg_split('/[,\n]/', $trimmed) ?: [])));
        }

        return null;
    }
}
