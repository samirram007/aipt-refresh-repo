<?php

namespace App\Modules\TenantModules\v1\VoucherConfig\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherClass;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherClassificationGroup;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherClassVersion;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherNumberAllocation;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherNumberingPolicy;
use App\Modules\TenantModules\v1\VoucherConfig\Models\VoucherNumberingSeries;
use App\Modules\TenantModules\v1\VoucherConfig\Services\VoucherClassService;
use App\Modules\TenantModules\v1\VoucherConfig\Services\VoucherConfigurationResolver;
use App\Modules\TenantModules\v1\VoucherConfig\Services\VoucherConfigurationVersionService;
use App\Modules\TenantModules\v1\VoucherConfig\Services\VoucherEntrySchemaService;
use App\Modules\TenantModules\v1\VoucherConfig\Services\VoucherNumberingService;
use App\Modules\TenantModules\v1\VoucherConfig\Services\VoucherTypeCustomizationService;
use App\Modules\TenantModules\v1\VoucherType\Models\VoucherType;
use App\Support\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VoucherConfigController extends Controller
{
    public function __construct(
        private VoucherClassService $classes,
        private VoucherTypeCustomizationService $types,
        private VoucherConfigurationVersionService $versions,
        private VoucherConfigurationResolver $resolver,
        private VoucherEntrySchemaService $schema,
        private VoucherNumberingService $numbering,
    ) {}

    public function classifications(): JsonResponse
    {
        $groups = VoucherClassificationGroup::query()->orderBy('name')->get();

        if ($groups->isEmpty()) {
            $groups = collect((array) config('voucher_configuration.classifications', []))
                ->map(fn (array $row) => (object) $row);
        }

        return $this->success($groups->map(fn ($group) => [
            'code' => $group->code,
            'name' => $group->name,
            'icon' => $group->icon ?? null,
            'status' => $group->status ?? 'active',
        ])->values()->all(), 'Voucher classifications fetched successfully');
    }

    public function indexTypes(): JsonResponse
    {
        $types = VoucherType::query()
            ->orderBy('name')
            ->get()
            ->map(fn (VoucherType $type) => [
                'id' => $type->id,
                'name' => $type->name,
                'code' => $type->code,
                'origin' => $type->origin,
                'company_id' => $type->company_id,
                'classification_group_id' => $type->classification_group_id,
                'capabilities' => $type->capabilities,
                'default_class_id' => $type->default_class_id,
                'status' => $type->status,
            ])
            ->values()
            ->all();

        return $this->success($types, 'Voucher types fetched successfully');
    }

    public function customizeType(Request $request, string $typeId): JsonResponse
    {
        $type = $this->voucherType($typeId);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => ['sometimes', 'nullable', 'string', 'max:50'],
            'description' => ['sometimes', 'nullable', 'string'],
            'settings' => ['sometimes', 'nullable', 'array'],
            'status' => ['sometimes', 'required', 'in:active,inactive'],
        ]);

        $override = $this->types->customize($type, $this->companyId($request), $data, $this->userId($request));

        return $this->success([
            'id' => $override->id,
            'voucher_type_id' => $override->voucher_type_id,
            'name' => $override->name,
            'code' => $override->code,
            'settings' => $override->settings,
            'status' => $override->status,
        ], 'Voucher type customization saved successfully');
    }

    public function cloneType(Request $request, string $typeId): JsonResponse
    {
        $type = $this->voucherType($typeId);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => ['sometimes', 'nullable', 'string', 'max:40'],
            'description' => ['sometimes', 'nullable', 'string'],
            'classification_group_id' => ['sometimes', 'nullable', 'uuid'],
            'capabilities' => ['sometimes', 'nullable', 'array'],
        ]);

        $clone = $this->types->clone($type, $this->companyId($request), $data, $this->userId($request));

        return $this->success(['id' => $clone->id, 'name' => $clone->name, 'code' => $clone->code], 'Voucher type cloned successfully', 201);
    }

    public function indexClasses(string $typeId): JsonResponse
    {
        $type = $this->voucherType($typeId);

        $classes = VoucherClass::query()
            ->where('voucher_type_id', $type->id)
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get()
            ->map(fn (VoucherClass $class) => $this->classPayload($class))
            ->values()
            ->all();

        return $this->success($classes, 'Voucher classes fetched successfully');
    }

    public function storeClass(Request $request, string $typeId): JsonResponse
    {
        $type = $this->voucherType($typeId);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:50'],
            'description' => ['nullable', 'string'],
            'is_default' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'in:active,inactive'],
            'capabilities' => ['sometimes', 'nullable', 'array'],
        ]);

        $class = $this->classes->create($type, $this->companyId($request), $data, $this->userId($request));

        return $this->success($this->classPayload($class), 'Voucher class created successfully', 201);
    }

    public function showClass(string $classId): JsonResponse
    {
        return $this->success($this->classPayload($this->voucherClass($classId)), 'Voucher class fetched successfully');
    }

    public function updateClass(Request $request, string $classId): JsonResponse
    {
        $class = $this->voucherClass($classId);

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'description' => ['sometimes', 'nullable', 'string'],
            'is_default' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'in:active,inactive'],
        ]);

        return $this->success(
            $this->classPayload($this->classes->update($class, $data, $this->userId($request))),
            'Voucher class updated successfully',
        );
    }

    public function cloneClass(Request $request, string $classId): JsonResponse
    {
        $class = $this->voucherClass($classId);

        $data = $request->validate([
            'name' => ['sometimes', 'nullable', 'string', 'max:255'],
            'code' => ['sometimes', 'nullable', 'string', 'max:50'],
        ]);

        return $this->success(
            $this->classPayload($this->classes->clone($class, $data, $this->userId($request))),
            'Voucher class cloned successfully',
            201,
        );
    }

    public function getConfiguration(Request $request, string $classId): JsonResponse
    {
        $class = $this->voucherClass($classId);
        $draft = $request->boolean('draft');
        $resolved = $this->resolver->resolve($class->voucherType, $class, $this->companyId($request), null, $draft);

        return $this->success($resolved, 'Voucher class configuration fetched successfully');
    }

    public function saveConfiguration(Request $request, string $classId): JsonResponse
    {
        $class = $this->voucherClass($classId);
        $data = $request->validate(['configuration' => ['required', 'array']]);

        $draft = $this->versions->draftFor($class, $this->userId($request));
        $version = $this->versions->updateDraft($draft, $data['configuration'], $this->userId($request));

        return $this->success($this->versionPayload($version), 'Draft configuration saved successfully');
    }

    public function validateVersion(Request $request, string $versionId): JsonResponse
    {
        $version = $this->version($versionId);
        $this->versions->validate($version, $this->userId($request));

        return $this->success($this->versionPayload($version->fresh()), 'Configuration validated');
    }

    public function publishVersion(Request $request, string $versionId): JsonResponse
    {
        $version = $this->version($versionId);
        $published = $this->versions->publish($version, $this->userId($request));

        return $this->success($this->versionPayload($published), 'Configuration published successfully');
    }

    public function versions(string $classId): JsonResponse
    {
        $class = $this->voucherClass($classId);

        $versions = $this->versions->versions($class)
            ->map(fn (VoucherClassVersion $version) => $this->versionPayload($version))
            ->values()
            ->all();

        return $this->success($versions, 'Configuration versions fetched successfully');
    }

    public function entrySchema(Request $request): JsonResponse
    {
        $data = $request->validate([
            'voucher_type_id' => ['required', 'uuid'],
            'voucher_class_id' => ['sometimes', 'nullable', 'uuid'],
            'branch_id' => ['sometimes', 'nullable', 'uuid'],
            'fiscal_year_id' => ['sometimes', 'nullable', 'uuid'],
            'date' => ['sometimes', 'nullable', 'date'],
            'draft' => ['sometimes', 'boolean'],
        ]);

        $type = $this->voucherType($data['voucher_type_id']);
        $class = ! empty($data['voucher_class_id']) ? $this->voucherClass($data['voucher_class_id']) : null;

        $context = [
            'branch_id' => $data['branch_id'] ?? null,
            'fiscal_year_id' => $data['fiscal_year_id'] ?? null,
            'date' => $data['date'] ?? null,
            'branch_code' => $request->header('X-Branch-Code'),
            'company_code' => $request->header('X-Company-Code'),
        ];

        return $this->success(
            $this->schema->build($type, $class, $this->companyId($request), $context, (bool) ($data['draft'] ?? false)),
            'Voucher entry schema fetched successfully',
        );
    }

    public function getNumbering(string $classId): JsonResponse
    {
        $class = $this->voucherClass($classId);

        return $this->success([
            'policy' => VoucherNumberingPolicy::query()->where('voucher_class_id', $class->id)->first(),
            'series' => VoucherNumberingSeries::query()
                ->where('voucher_class_id', $class->id)
                ->orderBy('priority')
                ->get(),
        ], 'Numbering configuration fetched successfully');
    }

    public function updateNumbering(Request $request, string $classId): JsonResponse
    {
        $class = $this->voucherClass($classId);

        $data = $request->validate([
            'numbering_method' => ['sometimes', 'required', 'string'],
            'reset_frequency' => ['sometimes', 'required', 'string'],
            'default_series_id' => ['sometimes', 'nullable', 'uuid'],
            'allow_manual_override' => ['sometimes', 'boolean'],
            'allow_backdated_entry' => ['sometimes', 'boolean'],
            'allocation_stage' => ['sometimes', 'required', 'string'],
            'gap_policy' => ['sometimes', 'required', 'string'],
            'duplicate_policy' => ['sometimes', 'required', 'string'],
            'numbering_scope' => ['sometimes', 'nullable', 'array'],
            'status' => ['sometimes', 'in:active,inactive'],
        ]);

        return $this->success(
            $this->numbering->ensurePolicy($class, $data),
            'Numbering policy saved successfully',
        );
    }

    public function storeSeries(Request $request, string $classId): JsonResponse
    {
        $class = $this->voucherClass($classId);

        return $this->success(
            $this->numbering->upsertSeries($class, $this->seriesPayload($request)),
            'Numbering series saved successfully',
            201,
        );
    }

    public function updateSeries(Request $request, string $seriesId): JsonResponse
    {
        $series = VoucherNumberingSeries::query()->findOrFail($seriesId);

        return $this->success(
            $this->numbering->upsertSeries($series->voucherClass, array_merge($this->seriesPayload($request), ['id' => $series->id])),
            'Numbering series updated successfully',
        );
    }

    public function previewSeries(Request $request, string $seriesId): JsonResponse
    {
        $series = VoucherNumberingSeries::query()->findOrFail($seriesId);
        $context = $this->numberingContext($request);

        return $this->success([
            'series_id' => $series->id,
            'preview' => $this->numbering->preview($series, $context),
            'preview_only' => true,
            'message' => 'Preview only. This number is not reserved.',
        ], 'Numbering preview generated');
    }

    public function allocateSeries(Request $request, string $seriesId): JsonResponse
    {
        $series = VoucherNumberingSeries::query()->findOrFail($seriesId);

        $data = $request->validate([
            'manual_number' => ['sometimes', 'nullable', 'string', 'max:100'],
            'method' => ['sometimes', 'nullable', 'string'],
            'voucher_id' => ['sometimes', 'nullable', 'uuid'],
            'reason' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        $result = $this->numbering->allocate(
            $series->voucherClass,
            $this->numberingContext($request),
            array_merge($data, [
                'user_id' => $this->userId($request),
                'use_default_series' => false,
            ]),
        );

        return $this->success([
            'number' => $result['number'],
            'series_id' => $result['series']->id,
            'allocation_id' => $result['allocation']->id,
        ], 'Voucher number allocated successfully', 201);
    }

    public function allocations(string $seriesId): JsonResponse
    {
        $allocations = VoucherNumberAllocation::query()
            ->where('series_id', $seriesId)
            ->orderByDesc('allocated_at')
            ->limit(100)
            ->get();

        return $this->success($allocations, 'Number allocations fetched successfully');
    }

    private function classPayload(VoucherClass $class): array
    {
        $published = $this->resolver->versionFor($class);

        return [
            'id' => $class->id,
            'voucher_type_id' => $class->voucher_type_id,
            'company_id' => $class->company_id,
            'name' => $class->name,
            'code' => $class->code,
            'description' => $class->description,
            'is_default' => $class->is_default,
            'status' => $class->status,
            'capabilities' => $class->capabilities,
            'published_version_id' => $published?->id,
            'published_version' => $published?->version,
        ];
    }

    private function versionPayload(VoucherClassVersion $version): array
    {
        return [
            'id' => $version->id,
            'voucher_class_id' => $version->voucher_class_id,
            'version' => $version->version,
            'status' => $version->status,
            'validation_errors' => $version->validation_errors ?? [],
            'published_at' => $version->published_at?->toISOString(),
            'configuration' => $version->configuration,
        ];
    }

    private function voucherType(string $id): VoucherType
    {
        return VoucherType::query()->findOrFail($id);
    }

    private function voucherClass(string $id): VoucherClass
    {
        return VoucherClass::query()->findOrFail($id);
    }

    private function version(string $id): VoucherClassVersion
    {
        return VoucherClassVersion::query()->findOrFail($id);
    }

    private function companyId(Request $request): ?string
    {
        return app()->bound(TenantContext::class)
            ? app(TenantContext::class)->companyId
            : $request->header('X-Company-Id');
    }

    private function userId(Request $request): ?string
    {
        return $request->user()?->getKey() ? (string) $request->user()->getKey() : null;
    }

    /**
     * @return array<string, mixed>
     */
    private function numberingContext(Request $request): array
    {
        return [
            'branch_id' => $request->input('branch_id'),
            'fiscal_year_id' => $request->input('fiscal_year_id'),
            'date' => $request->input('date'),
            'branch_code' => $request->input('branch_code', $request->header('X-Branch-Code')),
            'company_code' => $request->input('company_code', $request->header('X-Company-Code')),
            'fiscal_year_label' => $request->input('fiscal_year_label'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function seriesPayload(Request $request): array
    {
        return $request->validate([
            'series_code' => ['required', 'string', 'max:50'],
            'prefix' => ['sometimes', 'nullable', 'string', 'max:50'],
            'suffix' => ['sometimes', 'nullable', 'string', 'max:50'],
            'starting_number' => ['sometimes', 'integer', 'min:1'],
            'minimum_digits' => ['sometimes', 'integer', 'min:1', 'max:12'],
            'reset_frequency' => ['sometimes', 'required', 'string'],
            'branch_id' => ['sometimes', 'nullable', 'uuid'],
            'fiscal_year_id' => ['sometimes', 'nullable', 'uuid'],
            'active_from' => ['sometimes', 'nullable', 'date'],
            'active_to' => ['sometimes', 'nullable', 'date'],
            'priority' => ['sometimes', 'integer'],
            'is_default' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'in:active,inactive'],
        ]);
    }

    private function success($data, string $message, int $code = 200): JsonResponse
    {
        return response()->json([
            'status' => true,
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ], $code);
    }
}
