<?php

namespace App\Support;

/**
 * Base for tenant transaction models: vouchers, journals, stock entries and
 * other records that belong to the selected fiscal-year schema.
 */
abstract class TenantTransactionBaseModel extends TenantBaseModel
{
    protected $connection = 'company';
}
