@extends('layouts.app')

@section('title', 'Docs - RentalMaster')
@section('page-breadcrumb', 'Home / Docs')
@section('page-title', 'RentalMaster guide')
@section('page-subtitle', 'How residents, billing, collections, and reports flow together in one workspace.')

@section('hero')
    <section class="hero">
        <div>
            <p class="eyebrow">Documentation</p>
            <h2 style="margin:0;font-size:2rem;">How RentalMaster works end to end</h2>
            <p>Use this guide to understand the monthly billing cycle, where data lives, and what each menu item controls.</p>
            <div class="hero-tags">
                <span class="tag">Setup</span>
                <span class="tag">Billing</span>
                <span class="tag">Collections</span>
                <span class="tag">Insights</span>
            </div>
        </div>
        <div style="display:grid;gap:1rem;">
            <div style="background:rgba(15,23,42,0.18);padding:1.1rem;border-radius:8px;">
                <p class="eyebrow" style="color:#d1fae5;">Typical monthly flow</p>
                <ol style="margin:0.5rem 0 0 1.2rem;color:#e2e8f0;line-height:1.6;">
                    <li>Confirm residents and service charges.</li>
                    <li>Generate invoices for each charge period.</li>
                    <li>Record payments or import statements.</li>
                    <li>Reconcile and match M-Pesa entries.</li>
                    <li>Review reports and follow up on arrears.</li>
                </ol>
            </div>
            <div style="background:rgba(15,23,42,0.18);padding:1.1rem;border-radius:8px;">
                <p class="eyebrow" style="color:#d1fae5;">Jump to</p>
                <div style="display:flex;flex-wrap:wrap;gap:0.5rem;">
                    <a class="btn btn-secondary btn-sm" href="#setup">Setup</a>
                    <a class="btn btn-secondary btn-sm" href="#billing">Billing</a>
                    <a class="btn btn-secondary btn-sm" href="#collections">Collections</a>
                    <a class="btn btn-secondary btn-sm" href="#reconciliation">Reconciliation</a>
                    <a class="btn btn-secondary btn-sm" href="#reports">Reports</a>
                    <a class="btn btn-secondary btn-sm" href="#settings">Settings</a>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('content')
    <section class="panel" id="setup">
        <div class="card-header">
            <div>
                <p class="eyebrow">Start here</p>
                <h2 style="margin:0;">Setup a workspace once, then repeat the monthly cycle</h2>
                <p class="muted">Every record belongs to the active workspace. Keep data clean by starting with residents and charges.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('dashboard') }}">Open dashboard</a>
        </div>
        <div class="grid" style="margin-top:1.5rem;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));">
            <div class="card" style="box-shadow:none;">
                <p class="eyebrow">1. Residents</p>
                <h3 style="margin:0.2rem 0;">Create the resident list</h3>
                <p class="muted">Add each household and capture plot numbers, phones, and contacts.</p>
                <a class="btn btn-primary btn-sm" href="{{ route('residents.index') }}">Manage residents</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <p class="eyebrow">2. Categories</p>
                <h3 style="margin:0.2rem 0;">Group residents</h3>
                <p class="muted">Use categories for pricing tiers or reporting segments.</p>
                <a class="btn btn-primary btn-sm" href="{{ route('resident-categories.index') }}">Manage categories</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <p class="eyebrow">3. Charges</p>
                <h3 style="margin:0.2rem 0;">Define service charges</h3>
                <p class="muted">Set amounts, frequency, and the next invoice date.</p>
                <a class="btn btn-primary btn-sm" href="{{ route('charges.index') }}">Manage charges</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <p class="eyebrow">4. Billing</p>
                <h3 style="margin:0.2rem 0;">Pick a plan</h3>
                <p class="muted">Control subscription plans and invoices for the workspace.</p>
                <a class="btn btn-primary btn-sm" href="{{ route('billing.index') }}">Open billing</a>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Workspace map</p>
                <h2 style="margin:0;">Where each menu item fits</h2>
                <p class="muted">Use this table as a quick reference for the left navigation.</p>
            </div>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Area</th>
                        <th>Primary actions</th>
                        <th>Outputs</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td data-label="Area">Residents</td>
                        <td data-label="Primary actions">Add/edit residents, import Excel lists.</td>
                        <td data-label="Outputs">Resident directory used for billing and messaging.</td>
                    </tr>
                    <tr>
                        <td data-label="Area">Categories</td>
                        <td data-label="Primary actions">Group residents by unit type or tier.</td>
                        <td data-label="Outputs">Reporting filters and pricing logic.</td>
                    </tr>
                    <tr>
                        <td data-label="Area">Service charges</td>
                        <td data-label="Primary actions">Define charge amounts and schedules.</td>
                        <td data-label="Outputs">Inputs for invoice generation.</td>
                    </tr>
                    <tr>
                        <td data-label="Area">Invoices</td>
                        <td data-label="Primary actions">Issue, adjust, and print invoices.</td>
                        <td data-label="Outputs">Open balances and arrears tracking.</td>
                    </tr>
                    <tr>
                        <td data-label="Area">Payments</td>
                        <td data-label="Primary actions">Record receipts or import statements.</td>
                        <td data-label="Outputs">Collections ledger and resident balances.</td>
                    </tr>
                    <tr>
                        <td data-label="Area">M-Pesa</td>
                        <td data-label="Primary actions">Monitor STK pushes and C2B traffic.</td>
                        <td data-label="Outputs">Transaction feed for reconciliation.</td>
                    </tr>
                    <tr>
                        <td data-label="Area">Reconciliation</td>
                        <td data-label="Primary actions">Match imports with residents or invoices.</td>
                        <td data-label="Outputs">Clean payment records.</td>
                    </tr>
                    <tr>
                        <td data-label="Area">Reports</td>
                        <td data-label="Primary actions">Open dashboards and export spreadsheets.</td>
                        <td data-label="Outputs">Monthly insights and arrears aging.</td>
                    </tr>
                    <tr>
                        <td data-label="Area">Users & Settings</td>
                        <td data-label="Primary actions">Manage team access and integrations.</td>
                        <td data-label="Outputs">Access control and integration setup.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="panel" id="billing">
        <div class="card-header">
            <div>
                <p class="eyebrow">Billing</p>
                <h2 style="margin:0;">Service charges to invoices</h2>
                <p class="muted">Service charges define what you bill. Invoices are generated per resident and track balances.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('invoices.index') }}">View invoices</a>
        </div>
        <div class="grid" style="margin-top:1.5rem;">
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Service charges</h3>
                <ul style="margin:0.6rem 0 0 1.1rem;color:#475569;line-height:1.6;">
                    <li>Set amount and frequency (monthly, quarterly, etc.).</li>
                    <li>Track next due date for automated billing.</li>
                    <li>Used by invoice generation and M-Pesa mapping.</li>
                </ul>
                <a class="btn btn-primary btn-sm" href="{{ route('charges.index') }}">Open charges</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Invoices</h3>
                <ul style="margin:0.6rem 0 0 1.1rem;color:#475569;line-height:1.6;">
                    <li>Create one-off invoices or batch generate from a charge.</li>
                    <li>Adjustments update the balance with audit history.</li>
                    <li>Print invoices for offline delivery.</li>
                </ul>
                <a class="btn btn-primary btn-sm" href="{{ route('invoices.create') }}">Create invoice</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Billing plan</h3>
                <ul style="margin:0.6rem 0 0 1.1rem;color:#475569;line-height:1.6;">
                    <li>Subscription invoices are issued per workspace.</li>
                    <li>Plans limit residential units and set pricing.</li>
                    <li>STK push is available for subscription invoices.</li>
                </ul>
                <a class="btn btn-primary btn-sm" href="{{ route('billing.index') }}">Manage plan</a>
            </div>
        </div>
    </section>

    <section class="panel" id="collections">
        <div class="card-header">
            <div>
                <p class="eyebrow">Collections</p>
                <h2 style="margin:0;">Record payments and keep balances accurate</h2>
                <p class="muted">Payments can be captured manually, imported from Excel, or reconciled from M-Pesa feeds.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('payments.index') }}">Open payments</a>
        </div>
        <div class="grid" style="margin-top:1.5rem;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Payments</h3>
                <ul style="margin:0.6rem 0 0 1.1rem;color:#475569;line-height:1.6;">
                    <li>Assign payments to residents and service charges.</li>
                    <li>Optionally link to a specific invoice.</li>
                    <li>Bulk import using the template file.</li>
                </ul>
                <a class="btn btn-primary btn-sm" href="{{ route('payments.import.template') }}">Download import template</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">M-Pesa transactions</h3>
                <ul style="margin:0.6rem 0 0 1.1rem;color:#475569;line-height:1.6;">
                    <li>View inbound transactions and STK results.</li>
                    <li>Run a query to refresh a pending transaction.</li>
                    <li>Use settings to map payments to charges.</li>
                </ul>
                <a class="btn btn-primary btn-sm" href="{{ route('mpesa.transactions.index') }}">Open M-Pesa feed</a>
            </div>
        </div>
    </section>

    <section class="panel" id="reconciliation">
        <div class="card-header">
            <div>
                <p class="eyebrow">Reconciliation</p>
                <h2 style="margin:0;">Match statements to residents and invoices</h2>
                <p class="muted">Import bank or M-Pesa statements, map columns, and match each row to the correct resident.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('reconciliation.index') }}">Open reconciliation</a>
        </div>
        <div class="grid" style="margin-top:1.5rem;">
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Statuses you will see</h3>
                <ul style="margin:0.6rem 0 0 1.1rem;color:#475569;line-height:1.6;">
                    <li>Pending: waiting for a match.</li>
                    <li>Matched: linked to a payment or invoice.</li>
                    <li>Ignored: excluded from matching.</li>
                    <li>Failed: needs manual review.</li>
                </ul>
            </div>
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Matching flow</h3>
                <ul style="margin:0.6rem 0 0 1.1rem;color:#475569;line-height:1.6;">
                    <li>Upload the file and map columns once.</li>
                    <li>Preview suggestions before applying.</li>
                    <li>Auto-match uses amount, name, and reference.</li>
                </ul>
                <a class="btn btn-primary btn-sm" href="{{ route('reconciliation.import.template') }}">Download template</a>
            </div>
        </div>
    </section>

    <section class="panel" id="reports">
        <div class="card-header">
            <div>
                <p class="eyebrow">Insights</p>
                <h2 style="margin:0;">Reports that summarize collections and arrears</h2>
                <p class="muted">Use reports to compare invoices vs payments, track arrears, and export snapshots.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('reports.index') }}">Open reports</a>
        </div>
        <div class="grid" style="margin-top:1.5rem;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Ledger snapshot</h3>
                <p class="muted">A financial summary with income and balance positions.</p>
                <a class="btn btn-primary btn-sm" href="{{ route('reports.financial') }}">View ledger</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Monthly invoices</h3>
                <p class="muted">See billings per month with export options.</p>
                <a class="btn btn-primary btn-sm" href="{{ route('reports.invoices.monthly') }}">View invoices</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Monthly payments</h3>
                <p class="muted">Track collections per month and compare against invoices.</p>
                <a class="btn btn-primary btn-sm" href="{{ route('reports.payments.monthly') }}">View payments</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Resident statements</h3>
                <p class="muted">Show billed vs paid by resident with balances.</p>
                <a class="btn btn-primary btn-sm" href="{{ route('reports.residents.statements') }}">View statements</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Arrears aging</h3>
                <p class="muted">Break down balances into aging buckets.</p>
                <a class="btn btn-primary btn-sm" href="{{ route('reports.arrears.aging') }}">View aging</a>
            </div>
        </div>
    </section>

    <section class="panel" id="settings">
        <div class="card-header">
            <div>
                <p class="eyebrow">Workspace</p>
                <h2 style="margin:0;">Users, settings, and integrations</h2>
                <p class="muted">Control access, configure payments, and download the official guide.</p>
            </div>
            <a class="btn btn-secondary" href="{{ route('settings.index') }}">Open settings</a>
        </div>
        <div class="grid" style="margin-top:1.5rem;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Users and roles</h3>
                <ul style="margin:0.6rem 0 0 1.1rem;color:#475569;line-height:1.6;">
                    <li>Invite owners, admins, managers, accountants, or viewers.</li>
                    <li>Roles control access to billing, payments, and reports.</li>
                    <li>Capabilities gate actions like sending messages.</li>
                </ul>
                <a class="btn btn-primary btn-sm" href="{{ route('users.index') }}">Manage users</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">M-Pesa and communications</h3>
                <ul style="margin:0.6rem 0 0 1.1rem;color:#475569;line-height:1.6;">
                    <li>Set Paybill/shortcode, passkeys, and callbacks.</li>
                    <li>Configure SMS and WhatsApp providers.</li>
                    <li>Set the default message channel.</li>
                </ul>
                <a class="btn btn-primary btn-sm" href="{{ route('settings.index') }}">Configure settings</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Communication templates</h3>
                <ul style="margin:0.6rem 0 0 1.1rem;color:#475569;line-height:1.6;">
                    <li>Create reusable SMS templates.</li>
                    <li>Store WhatsApp templates for reminders.</li>
                    <li>Send single or bulk messages.</li>
                </ul>
                <div style="display:flex;gap:0.5rem;flex-wrap:wrap;">
                    <a class="btn btn-primary btn-sm" href="{{ route('communications.templates.index') }}">SMS templates</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('communications.whatsapp.index') }}">WhatsApp templates</a>
                </div>
            </div>
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Official user guide</h3>
                <p class="muted">Download the MRA secretary guide for step-by-step instructions.</p>
                <a class="btn btn-primary btn-sm" href="{{ route('guides.mra-secretary') }}">Download PDF</a>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Imports and templates</p>
                <h2 style="margin:0;">Standardize data uploads</h2>
                <p class="muted">Use the official templates to avoid mapping errors during imports.</p>
            </div>
        </div>
        <div class="grid" style="margin-top:1.5rem;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));">
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Residents import</h3>
                <p class="muted">Upload .xlsx, .xls, or .csv with headers like Name, Plot Number, Mobile No., Email.</p>
                <a class="btn btn-secondary btn-sm" href="{{ route('residents.index') }}">Import residents</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Payments template</h3>
                <p class="muted">Download the template, then upload it in Payments.</p>
                <a class="btn btn-secondary btn-sm" href="{{ route('payments.import.template') }}">Download payments template</a>
            </div>
            <div class="card" style="box-shadow:none;">
                <h3 style="margin-top:0;">Reconciliation template</h3>
                <p class="muted">Upload bank or M-Pesa exports and map once.</p>
                <a class="btn btn-secondary btn-sm" href="{{ route('reconciliation.import.template') }}">Download reconciliation template</a>
            </div>
        </div>
    </section>

    <section class="panel">
        <div class="card-header">
            <div>
                <p class="eyebrow">Troubleshooting</p>
                <h2 style="margin:0;">Common issues and quick fixes</h2>
                <p class="muted">If something looks off, start with these checks.</p>
            </div>
        </div>
        <ul style="margin:1rem 0 0 1.2rem;color:#475569;line-height:1.8;">
            <li>Missing invoices: confirm service charges have a next due date and run generate invoices.</li>
            <li>Payments not applied: make sure the resident and charge match, or link the invoice manually.</li>
            <li>M-Pesa entries not matching: check account format and default charge mapping in settings.</li>
            <li>Reports show zero data: confirm the correct workspace is selected.</li>
            <li>Import errors: use the latest template and avoid blank columns.</li>
        </ul>
    </section>
@endsection
