<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Services;

use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherClass;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherClassVersion;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherConfigurationAuditLog;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Configuration versions are immutable once published. Saving a draft never
 * publishes it; publishing is a separate, explicit operation.
 */
class VoucherConfigurationVersionService
{
    public function __construct(
        private VoucherConfigurationValidator $validator,
        private VoucherConfigurationResolver $resolver,
    ) {}

    /**
     * @param  array<string, mixed>  $configuration
     */
    public function createDraft(VoucherClass $voucherClass, array $configuration, ?string $userId = null): VoucherClassVersion
    {
        $this->assertEditableDraftExists($voucherClass, false);

        $nextVersion = (int) VoucherClassVersion::query()
            ->where('voucher_class_id', $voucherClass->id)
            ->max('version') + 1;

        $version = VoucherClassVersion::query()->create([
            'voucher_class_id' => $voucherClass->id,
            'version' => $nextVersion,
            'status' => VoucherClassVersion::STATUS_DRAFT,
            'configuration' => $configuration,
            'created_by' => $userId,
        ]);

        $this->audit($voucherClass->id, $version->id, 'draft_created', $userId);

        return $version;
    }

    /**
     * Return the current editable draft, or create one from the published
     * version. A class has at most one editable draft at a time.
     */
    public function draftFor(VoucherClass $voucherClass, ?string $userId = null): VoucherClassVersion
    {
        $draft = VoucherClassVersion::query()
            ->where('voucher_class_id', $voucherClass->id)
            ->whereIn('status', [VoucherClassVersion::STATUS_DRAFT, VoucherClassVersion::STATUS_VALIDATED])
            ->orderByDesc('version')
            ->first();

        if ($draft) {
            return $draft;
        }

        $published = VoucherClassVersion::query()
            ->where('voucher_class_id', $voucherClass->id)
            ->where('status', VoucherClassVersion::STATUS_PUBLISHED)
            ->orderByDesc('version')
            ->first();

        return $this->createDraft($voucherClass, (array) ($published?->configuration ?? []), $userId);
    }

    /**
     * @param  array<string, mixed>  $configuration
     */
    public function updateDraft(VoucherClassVersion $version, array $configuration, ?string $userId = null): VoucherClassVersion
    {
        if (! $version->isEditable()) {
            throw new RuntimeException('Published or archived configuration versions are immutable.');
        }

        $version->fill([
            'configuration' => $configuration,
            'status' => VoucherClassVersion::STATUS_DRAFT,
            'validation_errors' => null,
        ])->save();

        $this->audit($version->voucher_class_id, $version->id, 'draft_updated', $userId);

        return $version->fresh();
    }

    public function validate(VoucherClassVersion $version, ?string $userId = null): VoucherClassVersion
    {
        if (! $version->isEditable()) {
            throw new RuntimeException('Only draft or validated versions can be validated.');
        }

        $resolved = $this->resolver->resolve(
            $version->voucherClass->voucherType,
            $version->voucherClass,
            $version->voucherClass->company_id,
            null,
            true,
            false,
        );

        $errors = $this->validator->validate((array) $resolved['configuration']);

        $version->fill([
            'validation_errors' => $errors,
            'status' => $errors === [] ? VoucherClassVersion::STATUS_VALIDATED : VoucherClassVersion::STATUS_DRAFT,
        ])->save();

        $this->audit($version->voucher_class_id, $version->id, 'validated', $userId, ['errors' => $errors]);

        return $version->fresh();
    }

    public function publish(VoucherClassVersion $version, ?string $userId = null): VoucherClassVersion
    {
        if ($version->status !== VoucherClassVersion::STATUS_VALIDATED) {
            throw new RuntimeException('Validate the configuration before publishing.');
        }

        if (! empty($version->validation_errors)) {
            throw new RuntimeException('The configuration still has validation errors.');
        }

        return DB::transaction(function () use ($version, $userId) {
            VoucherClassVersion::query()
                ->where('voucher_class_id', $version->voucher_class_id)
                ->where('status', VoucherClassVersion::STATUS_PUBLISHED)
                ->lockForUpdate()
                ->get()
                ->each(function (VoucherClassVersion $published) {
                    $published->update(['status' => VoucherClassVersion::STATUS_SUPERSEDED]);
                });

            $version->fill([
                'status' => VoucherClassVersion::STATUS_PUBLISHED,
                'published_at' => now(),
                'published_by' => $userId,
            ])->save();

            $this->audit($version->voucher_class_id, $version->id, 'published', $userId);

            return $version->fresh();
        });
    }

    /**
     * @return Collection<int, VoucherClassVersion>
     */
    public function versions(VoucherClass $voucherClass)
    {
        return VoucherClassVersion::query()
            ->where('voucher_class_id', $voucherClass->id)
            ->orderByDesc('version')
            ->get();
    }

    private function assertEditableDraftExists(VoucherClass $voucherClass, bool $allow): void
    {
        if ($allow) {
            return;
        }

        $exists = VoucherClassVersion::query()
            ->where('voucher_class_id', $voucherClass->id)
            ->whereIn('status', [VoucherClassVersion::STATUS_DRAFT, VoucherClassVersion::STATUS_VALIDATED])
            ->exists();

        if ($exists) {
            throw new RuntimeException('An editable draft already exists for this voucher class.');
        }
    }

    /**
     * @param  array<string, mixed>|null  $changes
     */
    private function audit(?string $classId, ?string $versionId, string $action, ?string $userId, ?array $changes = null): void
    {
        VoucherConfigurationAuditLog::query()->create([
            'voucher_class_id' => $classId,
            'version_id' => $versionId,
            'action' => $action,
            'user_id' => $userId,
            'changes' => $changes,
            'created_at' => now(),
        ]);
    }
}
