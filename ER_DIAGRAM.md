# Balaji Realty — Entity-Relationship (ER) Diagram

This ER diagram illustrates the core normalized MySQL schema (`balaji_realty_db`) across RBAC, Location/Property Masters, Multi-Role Customers, CRM Pipeline, Deals, Agreements, Financials, Channel Partners, and Operations.

```mermaid
erDiagram
    roles ||--o{ users : "has"
    roles ||--o{ role_permissions : "maps"
    permissions ||--o{ role_permissions : "granted_by"
    users ||--o{ user_permissions : "overrides"
    users ||--o| staff_profiles : "profile"
    users ||--o{ tasks : "assigned_to"
    users ||--o{ call_logs : "logged_by"
    users ||--o{ notifications : "receives"
    users ||--o{ audit_logs : "performs"

    zones ||--o{ locations : "contains"
    locations ||--o{ sub_locations : "contains"
    property_types ||--o{ sub_property_types : "categorizes"
    builders ||--o{ buildings : "develops"
    zones ||--o{ buildings : "located_in"
    locations ||--o{ buildings : "located_in"

    customers ||--o{ customer_roles : "holds_multiple"
    customers ||--o| owners : "owner_profile"
    customers ||--o| tenants : "tenant_profile"
    users ||--o| owners : "portal_login"
    users ||--o| tenants : "portal_login"
    users ||--o| channel_partners : "partner_login"

    owners ||--o{ properties : "owns"
    zones ||--o{ properties : "in_zone"
    locations ||--o{ properties : "in_location"
    sub_locations ||--o{ properties : "in_sublocation"
    property_types ||--o{ properties : "type"
    buildings ||--o{ properties : "in_building"
    users ||--o{ properties : "assigned_staff"

    properties ||--o{ property_images : "has_images"
    properties ||--o{ property_documents : "has_docs"
    properties ||--o{ property_inspections : "inspected"

    lead_sources ||--o{ leads : "originates"
    service_types ||--o{ leads : "requests"
    inquiry_stages ||--o{ leads : "in_stage"
    customers ||--o{ leads : "associated"
    properties ||--o{ leads : "interested_in"
    channel_partners ||--o{ leads : "refers"

    leads ||--o{ inquiries : "creates"
    leads ||--o{ followups : "tracks"
    leads ||--o{ call_logs : "calls"
    leads ||--o{ site_visits : "schedules"
    leads ||--o{ opportunities : "qualifies"

    channel_partners ||--o{ referrals : "submits"
    leads ||--o{ referrals : "linked"

    customers ||--o{ deals : "buys_or_rents"
    owners ||--o{ deals : "sells_or_leases"
    properties ||--o{ deals : "transacted"
    channel_partners ||--o{ deals : "brokered"
    opportunities ||--o| deals : "converts_to"

    deals ||--o{ agreements : "formalizes"
    properties ||--o{ agreements : "leased_or_sold"
    owners ||--o{ agreements : "licensor"
    tenants ||--o{ agreements : "licensee"

    deals ||--o{ invoices : "bills"
    agreements ||--o{ invoices : "recurring_rent"
    customers ||--o{ invoices : "billed_to"
    properties ||--o{ invoices : "for_property"
    taxes ||--o{ invoices : "applies_gst"
    invoices ||--o{ invoice_items : "line_items"
    invoices ||--o{ payments : "settled_by"
    payment_types ||--o{ payments : "mode"

    expense_categories ||--o{ expenses : "classifies"
    properties ||--o{ expenses : "incurred_on"
    deals ||--o{ commissions : "generates"
    channel_partners ||--o{ commissions : "earns"
    properties ||--o{ maintenance_requests : "tickets"
```

## Key Foreign-Key Relationships

1. **Multi-Role Customer Architecture (`customers` -> `customer_roles`, `owners`, `tenants`)**: Avoids duplicate customer records; one customer can hold `Buyer`, `Seller`, `Owner`, `Tenant`, and/or `Investor` roles simultaneously.
2. **Inventory & Master Hierarchy (`zones` -> `locations` -> `sub_locations`; `property_types` -> `sub_property_types`; `builders` -> `buildings` -> `properties`)**: Enforces referential integrity across property classifications and locations.
3. **CRM to Deal & Agreement Lifecycle (`leads` -> `inquiries` -> `opportunities` -> `deals` -> `agreements`)**: Tracks lead origin (`lead_sources`, `channel_partners`), consent status, conflict-free property deals, and rental/sale agreements with automated expiry alerts.
4. **Financial & Commission Ledger (`deals`/`agreements` -> `invoices` -> `invoice_items` -> `payments`; `deals` -> `commissions`)**: Links every invoice, partial/advance payment, expense, and partner commission back to the underlying property, customer, and deal.
