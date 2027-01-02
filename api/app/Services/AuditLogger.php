<?php

namespace App\Services;

use App\Support\AuditContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AuditLogger
{
    public static function log(
        string $module,
        string $entityType,
        string $entityId,
        string $action,
        AuditContext $ctx,
        ?string $reason = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $referenceKey = null,
        ?string $employeeId = null,
        ?string $payPeriod = null,
    ): string {
        if ($ctx->userId === '') {
            throw new \InvalidArgumentException('Audit log requires an authenticated user.');
        }

        $id = (string) Str::uuid7();
        $now = now();

        DB::table('erp_audit_logs')->insert([
            'id' => $id,
            'company_id' => $ctx->companyId,
            'module' => strtoupper($module),
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'reference_key' => $referenceKey,
            'action' => $action,
            'performed_by' => $ctx->userId,
            'performed_at' => $now,
            'ip_address' => $ctx->ipAddress,
            'user_agent' => $ctx->userAgent,
            'reason' => $reason,
            'old_values' => $oldValues !== null ? json_encode($oldValues, JSON_THROW_ON_ERROR) : null,
            'new_values' => $newValues !== null ? json_encode($newValues, JSON_THROW_ON_ERROR) : null,
            'created_by' => $ctx->userId,
            'updated_by' => $ctx->userId,
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        if (strtoupper($module) === 'PAYROLL') {
            DB::table('payroll_audit_logs')->insert([
                'id' => (string) Str::uuid7(),
                'company_id' => $ctx->companyId,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'employee_id' => $employeeId,
                'pay_period' => $payPeriod,
                'action' => $action,
                'performed_by' => $ctx->userId,
                'performed_at' => $now,
                'ip_address' => $ctx->ipAddress,
                'user_agent' => $ctx->userAgent,
                'reason' => $reason,
                'old_values' => $oldValues !== null ? json_encode($oldValues, JSON_THROW_ON_ERROR) : null,
                'new_values' => $newValues !== null ? json_encode($newValues, JSON_THROW_ON_ERROR) : null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return $id;
    }
}
