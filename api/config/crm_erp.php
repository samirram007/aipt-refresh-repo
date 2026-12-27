<?php

return [
    /*
    | Role to permission map. "admin" has every permission.
    | A sales representative does not receive accounting permissions.
    */
    'role_permissions' => [
        'admin' => ['*'],
        'manager' => [
            'crm.leads.view', 'crm.leads.create', 'crm.leads.update', 'crm.leads.convert',
            'crm.opportunities.manage', 'crm.quotations.manage', 'crm.quotations.approve',
            'crm.contacts.manage', 'crm.activities.manage', 'crm.customers.view',
            'erp.customers.manage', 'erp.products.manage', 'erp.sales_orders.create',
            'erp.invoices.view', 'erp.payments.view', 'erp.inventory.view',
            'documents.view', 'documents.create', 'documents.update', 'documents.delete',
            'documents.share', 'documents.download',
            'integration.monitor',
        ],
        'sales_rep' => [
            'crm.leads.view', 'crm.leads.create', 'crm.leads.update', 'crm.leads.convert',
            'crm.opportunities.manage', 'crm.quotations.manage',
            'crm.contacts.manage', 'crm.activities.manage', 'crm.customers.view',
            'erp.inventory.view',
            'documents.view', 'documents.create', 'documents.update', 'documents.download', 'documents.share',
        ],
        'accountant' => [
            'accounting.manage', 'erp.invoices.view', 'erp.invoices.post',
            'erp.payments.view', 'erp.payments.manage', 'erp.customers.manage',
            'erp.products.manage', 'integration.monitor',
            'documents.view', 'documents.create', 'documents.update', 'documents.download',
            'documents.share',
        ],
    ],

    'modules' => ['crm', 'erp', 'accounting', 'documents'],

    'outbox' => [
        'max_attempts' => 5,
        'retry_base_seconds' => 30,
    ],

    'webhooks' => [
        'secret' => env('WEBHOOK_SIGNING_SECRET', env('APP_KEY', 'local-secret')),
    ],
];
