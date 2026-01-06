# EstateAdmin – MRA Secretary User Guide

Audience: Estate secretary / committee lead sharing access with the MRA Secretary. This is a concise, task-first guide based on the current application flow.

## Access & Roles
- Sign in at `/login`. If already signed in, you’ll land on the Dashboard or Onboarding, depending on setup completion.
- Workspace roles: Owner/Admin (full), Manager (view residents/invoices/reports), Accountant (payments/reconciliation), Viewer (read-only). Platform Admin is system-wide (rare; internal use).
- Each user is tied to a single workspace; switching workspaces is only for Platform Admins.

## First-Time Setup (One pass)
1) Basics: choose estate type, optional location/units/logo.  
2) Service charge: name, amount, frequency, next due date.  
3) Member: add one resident (name + optional plot/phone/email).  
4) Payment: record one payment for that member/charge. This unlocks the Dashboard.  
Navigation: you’ll be guided through “Onboarding” steps automatically.

## Daily Tasks
- **Record payments:** `Payments → Record payment`. Pick resident + service charge, amount/date, optional reference (M-Pesa code, receipt), optionally apply to an open invoice.
- **Log invoices sent manually:** `Invoices → Create`. Add resident, issue/due dates, and line items (tie items to service charges where possible).
- **Check dashboard health:** `Dashboard` shows collections, arrears, residents, charges, invoices, occupancy.
- **M-Pesa STK (pay by phone):** Open an invoice → “Send STK”, enter phone, wait for approval. If it’s a subscription invoice, use `Billing` page → “Pay via STK`.

## Weekly Tasks
- **Batch invoicing from service charges:** `Settings → Generate invoices`. Choose the charge; the system bills every resident for the charge’s next due date and rolls the schedule forward.
- **Resident updates:** `Residents` list → add/edit residents; use `Categories` for grouping (e.g., Owners, Tenants).
- **Payment imports:** `Payments → Import from Excel`. Use the download template, then upload CSV/XLSX with plot_number, service_charge, amount (and optional reference/date).
- **Reconciliation imports:** `Reconciliation → Import statement`. Upload bank/M-Pesa statement (CSV/XLSX) with amount/date/reference/name/plot_number. Use “Auto-match” after import; manually match leftovers.

## Monthly Tasks
- **Reports:**  
  - `Reports → Financial snapshot` (receivables, payables, cash, variance).  
  - `Reports → Invoices by month` and `Payments by month` for trends.  
  - `Reports → Resident statements` for per-household billed vs paid vs balance.
- **Service charge review:** Confirm frequencies/amounts/next due dates are current.  
- **Billing/plan:** Check `Billing` for subscription status, unit limits, and subscription invoices; settle via STK if needed.

## Key Modules at a Glance
- **Residents:** Directory, search, category filter, Excel import, profile page with payment history and charge summary.
- **Service charges:** Amount, frequency (one-time/weekly/biweekly/monthly/quarterly/biannually/annually/custom), next due date, optional code/description.
- **Invoices:** Status = pending (balance > 0) or closed (balance 0). Numbers are auto-generated per issue date. Printable view available.
- **Payments:** Apply to invoices to reduce balances; references stored for audit.
- **M-Pesa:** Configure credentials and default charge in `Settings → M-Pesa`. Endpoints exposed for Validation, Confirmation, and STK callbacks. Use STK from invoices or subscription invoices; query stuck STKs in `M-Pesa` log.
- **Reconciliation:** Imports statement rows, matches to residents/charges/invoices, creates payments, and tracks status (pending/matched/ignored/failed).
- **Users:** Invite teammates (name, email, role, temp password) from `Users`. Each user is workspace-scoped.

## Troubleshooting & Tips
- **Can’t log in / wrong workspace:** Make sure you’re on the correct subdomain (if used). Platform Admin should select a workspace via `Businesses`.
- **Invoice won’t generate for a charge:** Set a next due date; ensure at least one resident exists.
- **No invoices created in batch run:** Residents already have an invoice for that charge/period, or the next due date is in the future.
- **Payment import fails:** Check file type (XLS/XLSX/CSV), headers, and size (<=10 MB). Error messages show in the UI near the upload.
- **Reconciliation mismatch:** Use “Import with mapping” to align headers; manually match rows with ambiguous references.
- **Plan limit reached (residents):** Upgrade plan or clear unused residents; limits enforced on add/import.
- **STK issues:** Confirm M-Pesa config in Settings, verify short code/paybill, and use “Query STK” on pending transactions.

## Quick URL Map (tenant routes)
- Landing: `/`
- Login: `/login`
- Dashboard: `/dashboard`
- Residents: `/residents`
- Categories: `/residents/categories`
- Service charges: `/charges`
- Invoices: `/invoices`
- Payments: `/payments`
- M-Pesa log: `/mpesa/transactions`
- Reconciliation: `/reconciliation`
- Reports: `/reports`
- Settings (workspace + M-Pesa): `/settings`
- Billing (subscription): `/billing`
- Users: `/users`

## Hand-off Checklist for the MRA Secretary
- Account created with correct role; confirm workspace selected.
- Service charge(s) defined with frequency and next due date.
- Residents imported or added; categories set if needed.
- First invoices generated (manual or batch) and first payments recorded.
- M-Pesa credentials configured; STK tested on a small invoice.
- Reporting paths reviewed (monthly invoices/payments, resident statements).
- Reconciliation import template downloaded and tested with a sample statement.
