# Agentic Implementation Specification: CRM–ERP Integrated Business Platform

## 1. Project Objective

Implement a comprehensive CRM–ERP integration architecture within the existing application.

The objective is to develop an integrated business management platform in which CRM (Customer Relationship Management) and ERP (Enterprise Resource Planning) operate as independent business domains while communicating through well-defined application interfaces, APIs, domain events and integration services.

The implementation must support:

- Independent CRM and ERP modules.
- Shared identity, tenancy and authorization infrastructure.
- Multi-tenant and multi-company operations.
- Controlled customer and contact synchronization.
- Lead-to-customer conversion.
- Opportunity-to-quotation-to-sales-order workflows.
- Inventory, delivery, invoicing and payment status synchronization.
- Customer relationship timelines.
- Event-driven integration.
- Future extraction of CRM and ERP into independent services.
- Independent subscription and module activation capabilities.

**Do not create a tightly coupled application in which CRM directly manipulates ERP database tables.**

## 2. Mandatory Technology Stack

Follow the existing project's actual technology versions and dependencies. Do not upgrade or replace dependencies without justification.

### Backend
- Python
- FastAPI
- SQLAlchemy 2.x
- Pydantic
- PostgreSQL
- Alembic
- Redis
- Celery or the project's existing background-job infrastructure
- Pytest

### Frontend
- React
- TypeScript
- TanStack Router
- TanStack Query
- Axios
- Zod
- React Hook Form, if already established

### Integration Infrastructure
- REST APIs
- Internal application service interfaces
- Domain events
- Transactional outbox pattern
- Webhooks
- Redis Streams or RabbitMQ where appropriate

Prefer existing infrastructure over introducing duplicate technologies.

## 3. Phase 0: Existing Application Audit

Before writing code, thoroughly inspect the existing application.

Examine:

1. Repository and directory structure.
2. Backend module architecture.
3. Existing authentication and authorization.
4. Tenant and company management.
5. Database connections and schema management.
6. SQLAlchemy models and relationships.
7. Repository and service patterns.
8. API response conventions.
9. Exception handling.
10. Migration strategy.
11. Background job infrastructure.
12. Existing frontend routing and API service architecture.
13. Existing accounting, inventory, sales and purchasing modules.
14. Testing and deployment infrastructure.

Produce an architecture assessment containing:

- Existing capabilities.
- Missing capabilities.
- Existing components that can be reused.
- Potential integration conflicts.
- Proposed implementation changes.
- Database migration impact.
- Security implications.

Do not recreate existing functionality.

Do not replace established architectural patterns with personal preferences.

Preserve backward compatibility unless a change is necessary and explicitly documented.

## 4. Target Business Architecture

Implement CRM and ERP as independent bounded contexts.

### CRM Domain

Responsible for customer acquisition, relationship management and sales pipeline.

Modules:

- Lead Management
- Contact Management
- CRM Company/Organization Management
- Opportunity Management
- Sales Pipeline
- Activities and Follow-ups
- Communication History
- Campaign Management
- CRM Quotations
- Customer Relationship Timeline
- Sales Forecasting
- Customer Segmentation

### ERP Domain

Responsible for business operations and financial transactions.

Modules:

- Customer Master
- Vendor Master
- Product and Services
- Price Lists
- Sales Orders
- Quotations (where applicable)
- Inventory
- Warehouse/Godown
- Delivery Management
- Sales Invoicing
- Purchase Management
- Accounting
- Receipts and Payments
- Taxation
- Financial Reporting

### Shared Platform Domain

Responsible for cross-module infrastructure.

Modules:

- Tenant Management
- Company Management
- Branch Management
- User Management
- Authentication
- Permissions
- Subscription Management
- Module Activation
- Integration Registry
- Event Infrastructure
- Audit Logging

## 5. Data Ownership and System Boundaries

Establish authoritative data ownership.

| Entity | Authoritative module |
|---|---|
| Leads | CRM |
| Opportunities | CRM |
| Sales activities | CRM |
| Campaigns | CRM |
| Contacts | CRM, with controlled master synchronization |
| Customer master | ERP |
| Vendors | ERP |
| Products | ERP |
| Price lists | ERP |
| Inventory | ERP |
| Sales orders | ERP |
| Posted invoices | ERP |
| Payments | ERP |
| General ledger | ERP |
| Delivery status | ERP |
| Customer relationship timeline | CRM |

### Important rules

1. CRM must not independently create accounting entries.
2. CRM must not modify posted invoices.
3. CRM must not modify stock balances.
4. CRM must not directly update ERP tables.
5. ERP must not manage CRM lead qualification.
6. ERP must publish relevant business events.
7. CRM must consume ERP events and update its own read models.
8. Shared entities must have explicit ownership and synchronization rules.

## 6. Multi-Tenant and Multi-Company Architecture

Support this hierarchy:

Platform
- Tenant
  - Users
  - Companies
    - Branches
    - Warehouses
    - Fiscal Years
    - CRM operations
    - ERP operations

Required contextual identifiers:

- tenant_id
- company_id
- branch_id
- fiscal_year_id
- user_id

Not every CRM record must belong to an individual legal company. Support tenant-level CRM operations across multiple companies, with optional company association.

Implement explicit company selection when converting a CRM opportunity into an ERP transaction.

All cross-module requests must validate tenant and company access.

Never trust tenant_id or company_id supplied by the frontend without server-side authorization.

## 7. CRM Module Implementation

### 7.1 Lead Management

Create functionality for:

- Lead creation.
- Lead assignment.
- Lead source.
- Lead status.
- Lead qualification.
- Lead scoring.
- Follow-up scheduling.
- Lead conversion.
- Duplicate detection.

Suggested lead statuses:

- New
- Contacted
- Qualified
- Unqualified
- Converted
- Lost

### 7.2 Contact Management

Support:

- Individual contacts.
- Organization contacts.
- Multiple contacts per organization.
- Phone and email.
- Addresses.
- Designations.
- Contact preferences.
- Communication history.

Avoid creating duplicate customers during lead conversion.

### 7.3 Opportunity Management

Support:

- Opportunity name.
- Related lead/contact.
- Potential customer.
- Estimated value.
- Expected closing date.
- Sales representative.
- Pipeline stage.
- Probability.
- Products/services.
- Competitors.
- Loss reason.

Provide configurable sales pipelines.

### 7.4 Activities

Support:

- Calls.
- Meetings.
- Emails.
- Tasks.
- Follow-ups.
- Notes.
- Reminders.
- Assignments.

Maintain a chronological customer activity timeline.

### 7.5 CRM Quotations

Support quotation creation with:

- Customer/contact.
- Product/service.
- Quantity.
- Price.
- Discount.
- Tax.
- Validity.
- Terms and conditions.
- Approval status.
- Revision history.

Define whether a quotation is CRM-originated or ERP-originated. Regardless of origin, only the ERP may authorize conversion into an executable sales order.

## 8. ERP Integration Services

Create a dedicated integration layer.

Suggested structure:

integrations/
- crm_erp/
  - customer_integration.py
  - contact_integration.py
  - quotation_integration.py
  - sales_order_integration.py
  - invoice_integration.py
  - payment_integration.py
  - inventory_integration.py
  - delivery_integration.py
- events/
- webhooks/
- contracts/

All cross-domain operations must use application service interfaces.

Avoid direct imports of another module's internal repositories or database models.

Expose stable contracts and service methods.

## 9. Lead-to-Customer Conversion Workflow

Implement a controlled conversion process.

Workflow:

1. CRM lead is qualified.
2. CRM verifies required customer information.
3. CRM checks for potential duplicate contacts/customers.
4. User selects the target ERP company.
5. Integration service requests customer creation.
6. ERP validates the company and customer data.
7. ERP creates or identifies the customer master.
8. ERP returns the customer identifier.
9. CRM records the ERP customer reference.
10. CRM marks the lead as converted.
11. CRM creates the customer relationship record.

The operation must be retry-safe.

Use an explicit conversion status:

- Pending
- Processing
- Completed
- Failed
- Requires Review

Do not create multiple ERP customers when a conversion request is retried.

Preserve the original lead history.

## 10. Opportunity-to-Sales-Order Workflow

Implement this business process:

CRM:
- Opportunity created.
- Opportunity qualified.
- Products selected.
- Quotation prepared.
- Customer accepts quotation.
- Sales order request submitted.

ERP:
- Validate customer.
- Validate company.
- Validate fiscal year.
- Validate products.
- Validate pricing and discounts.
- Validate credit limits where applicable.
- Check inventory.
- Apply approval policies.
- Create sales order.
- Reserve stock when appropriate.

CRM:
- Receive sales order confirmation.
- Record ERP sales order reference.
- Update opportunity status.
- Display sales order progress.

The CRM must distinguish between a quotation being accepted and an ERP sales order being successfully confirmed.

## 11. ERP-to-CRM Event Communication

Implement an event-driven integration architecture.

Initial event catalogue:

### Customer events
- customer.created
- customer.updated
- customer.blocked

### Sales events
- sales_order.created
- sales_order.confirmed
- sales_order.cancelled
- sales_order.fulfilled

### Invoice events
- invoice.created
- invoice.posted
- invoice.cancelled

### Payment events
- payment.received
- payment.allocated
- payment.reversed

### Inventory events
- inventory.low_stock
- inventory.availability_changed

### Delivery events
- delivery.dispatched
- delivery.delivered
- delivery.failed

Each event must contain:

- event_id
- event_type
- event_version
- tenant_id
- company_id
- aggregate_type
- aggregate_id
- occurred_at
- correlation_id
- causation_id
- payload

Use versioned event contracts.

### Transactional outbox

Implement a transactional outbox.

When an ERP transaction commits, its corresponding event must be stored in the same database transaction.

A background publisher subsequently publishes the event.

Requirements:

- Reliable publication.
- Retry mechanism.
- Failure tracking.
- Duplicate delivery protection.
- Dead-letter handling.
- Consumer idempotency.
- Event processing logs.

Never assume that event delivery happens exactly once.

## 12. REST API Design

Create versioned API endpoints.

Suggested CRM APIs:

POST /api/v1/crm/leads

GET /api/v1/crm/leads

GET /api/v1/crm/leads/{id}

PATCH /api/v1/crm/leads/{id}

POST /api/v1/crm/leads/{id}/qualify

POST /api/v1/crm/leads/{id}/convert

GET /api/v1/crm/opportunities

POST /api/v1/crm/opportunities

POST /api/v1/crm/opportunities/{id}/submit-order

GET /api/v1/crm/customers/{id}/timeline

Suggested ERP integration APIs:

GET /api/v1/integrations/erp/customers

GET /api/v1/integrations/erp/products

GET /api/v1/integrations/erp/price-lists

GET /api/v1/integrations/erp/inventory/availability

POST /api/v1/integrations/erp/customers

POST /api/v1/integrations/erp/sales-orders

GET /api/v1/integrations/erp/sales-orders/{id}

GET /api/v1/integrations/erp/invoices/{id}

GET /api/v1/integrations/erp/payments/{id}

These are proposed contracts. Adapt them to existing route conventions.

All write operations must support appropriate authorization, validation and idempotency.

## 13. Customer Relationship Timeline

Create a unified CRM timeline that aggregates relevant customer activities.

Display:

- Lead creation.
- Calls and meetings.
- Emails.
- Opportunities.
- Quotations.
- Sales orders.
- Delivery status.
- Invoices.
- Payments.
- Support interactions, if available.

CRM owns its activity records.

ERP records are displayed through synchronized references and read models.

Never duplicate authoritative financial transactions inside CRM.

## 14. Frontend Implementation

Create CRM navigation and pages consistent with the existing frontend design system.

Suggested navigation:

CRM
- Dashboard
- Leads
- Contacts
- Organizations
- Opportunities
- Pipeline
- Activities
- Follow-ups
- Quotations
- Customers
- Customer Timeline
- Reports
- Settings

ERP navigation remains independent.

Implement:

- TanStack Router routes.
- TanStack Query data fetching.
- Axios API service layer.
- Zod validation.
- Tanstack Form.
- Reusable tables and filters.
- Pagination.
- Search.
- Sorting.
- Status indicators.
- Permission-based navigation.
- Loading, error and empty states.

CRM should display relevant ERP information without requiring the user to switch applications.

Examples:

- Customer outstanding balance.
- Latest invoice.
- Recent payments.
- Open sales orders.
- Stock availability.
- Delivery status.

These must come from authorized ERP APIs or synchronized read models.

## 15. Security and Authorization

Implement:

- Tenant-level isolation.
- Company-level permissions.
- Module-level permissions.
- Role-based access control.
- API authorization.
- Secure integration authentication.
- Audit trails.
- Webhook signature verification.
- Rate limiting.
- Idempotency.
- Input validation.

Define permissions such as:

- crm.leads.view
- crm.leads.create
- crm.leads.update
- crm.leads.convert
- crm.opportunities.manage
- crm.quotations.approve
- erp.sales_orders.create
- erp.invoices.view
- erp.payments.view

A CRM sales representative should not automatically receive accounting permissions.

## 16. Database Design

Use the existing database architecture.

Prefer PostgreSQL as the primary SaaS database.

Keep tenant and company references consistent across CRM and ERP.

Create appropriate indexes and foreign keys within each bounded context.

For cross-module references, use stable identifiers and integration contracts rather than tightly coupled ORM relationships.

Suggested CRM entities:

- crm_leads
- crm_contacts
- crm_organizations
- crm_opportunities
- crm_pipeline_stages
- crm_activities
- crm_followups
- crm_quotations
- crm_customer_links
- crm_timeline_entries

Suggested integration entities:

- integration_events
- integration_outbox
- integration_inbox
- integration_deliveries
- integration_mappings
- integration_failures

Adapt names and structure to existing conventions.

Do not introduce fiscal-year-per-schema architecture. Fiscal years remain accounting entities owned by ERP.

## 17. Accounting Integrity Requirements

These requirements are non-negotiable.

1. CRM must never post accounting entries.
2. Only ERP accounting services can post financial transactions.
3. Posted vouchers must have immutable audit history.
4. Financial corrections must use reversal or adjustment procedures.
5. Sales order confirmation must respect ERP validation.
6. Invoice generation must respect fiscal-year status.
7. Payment allocation must be performed by ERP.
8. CRM must display financial information as a controlled read-only representation.
9. All financial values must use exact decimal arithmetic.
10. All accounting posting operations must be transactional.

## 18. Testing Strategy

Implement automated tests for:

### CRM
- Lead creation.
- Lead qualification.
- Duplicate detection.
- Contact management.
- Opportunity management.
- Quotation workflow.
- Lead conversion.

### ERP integration
- Customer creation.
- Customer synchronization.
- Product synchronization.
- Inventory availability.
- Sales order submission.
- Invoice synchronization.
- Payment synchronization.

### Reliability
- Duplicate event processing.
- Event retry.
- Outbox publishing failure.
- Consumer failure.
- Network interruption.
- Partial workflow failure.
- Idempotent requests.

### Security
- Cross-tenant access prevention.
- Cross-company access prevention.
- Unauthorized invoice access.
- Unauthorized financial information access.
- Invalid integration credentials.

### Accounting
- Balanced voucher validation.
- Fiscal-year validation.
- Sales order posting.
- Invoice posting.
- Payment allocation.
- Reversal handling.

## 19. Implementation Phases

Execute the implementation in controlled phases.

### Phase 1: Architecture and Infrastructure
- Complete application audit.
- Establish module boundaries.
- Define shared integration contracts.
- Implement event infrastructure.
- Implement outbox and inbox.
- Establish authorization boundaries.

### Phase 2: CRM Foundation
- Lead management.
- Contact management.
- Organization management.
- Activities.
- Opportunities.
- Pipeline.

### Phase 3: CRM–ERP Master Data Integration
- Customer synchronization.
- Contact synchronization.
- Product synchronization.
- Price list synchronization.
- Inventory availability.

### Phase 4: Commercial Workflow
- Quotations.
- Lead conversion.
- Opportunity conversion.
- Sales order creation.
- Order status synchronization.

### Phase 5: Financial Integration
- Invoice events.
- Payment events.
- Outstanding balance.
- Customer financial timeline.

### Phase 6: Frontend
- CRM dashboard.
- Lead management.
- Opportunity pipeline.
- Customer timeline.
- ERP information panels.
- Permission-based navigation.

### Phase 7: Reliability and Production Readiness
- Integration monitoring.
- Retry mechanisms.
- Failure management.
- Security testing.
- Performance testing.
- Documentation.
- Deployment readiness.

Do not proceed blindly through phases. Verify each phase before moving to the next.

## 20. Agentic Execution Instructions

Act as a senior software architect and implementation engineer.

Follow these instructions throughout execution:

1. Inspect the existing repository before making changes.
2. Understand existing business logic before introducing new logic.
3. Reuse existing models, services, repositories and infrastructure wherever appropriate.
4. Do not overwrite working functionality.
5. Do not create duplicate modules.
6. Do not introduce unnecessary dependencies.
7. Do not mix CRM and ERP domain logic.
8. Do not bypass existing authentication or authorization.
9. Do not create direct cross-module database write dependencies.
10. Do not use placeholder implementations for critical business operations.
11. Implement proper validation and exception handling.
12. Create database migrations for every schema change.
13. Keep API contracts documented.
14. Generate or update frontend API types from OpenAPI where appropriate.
15. Add tests alongside implementation.
16. Use small, reviewable implementation steps.
17. Run relevant tests after each phase.
18. Fix regressions before proceeding.
19. Maintain an implementation progress document.
20. Document architectural decisions and deviations.

### Autonomous decision-making

When encountering an architectural decision:

- First inspect the existing implementation.
- Prefer the established project convention.
- Evaluate accounting integrity and tenant security.
- Prefer the least disruptive solution.
- Document any significant architectural deviation.

Do not ask for confirmation for routine implementation decisions.

If an operation could cause data loss, destructive migrations, changes to production data or security-sensitive behavior, stop and request explicit authorization.

## 21. Required Deliverables

At completion, provide:

1. Existing architecture assessment.
2. Updated architecture documentation.
3. CRM module implementation.
4. ERP integration services.
5. Database migrations.
6. API endpoint documentation.
7. Event contract documentation.
8. Frontend CRM implementation.
9. Authorization and permission definitions.
10. Automated test suite.
11. Integration failure and retry documentation.
12. Deployment configuration.
13. Implementation progress report.
14. Outstanding issues and technical debt report.

## 22. Definition of Done

The implementation is considered complete only when:

- CRM and ERP operate as independent domains.
- Lead-to-customer conversion works reliably.
- Opportunity-to-sales-order conversion works.
- ERP customer and product data are available to CRM.
- CRM receives invoice and payment updates.
- Customer timeline displays synchronized activities.
- Tenant and company boundaries are enforced.
- Duplicate requests do not create duplicate business records.
- Events survive publisher and consumer failures.
- Accounting integrity is preserved.
- Frontend and backend integration is functional.
- Automated tests pass.
- Documentation reflects the actual implementation.

**Final architectural principle:**

Build one integrated business platform with independent business domains, explicit ownership of business data, controlled application interfaces and reliable event-driven communication.

The initial deployment should remain a modular monolith. Every module should be designed with clear contracts so it can eventually become an independent service without rewriting its core business logic.