# Changelog

All notable changes to Numa Log are documented here.

---

## v1.16.0 (2026-12-15)

### Navigation and responsive layout

- Grouped the desktop sidebar and mobile More menu into daily use, reports and budgets, data management, and administration. Help is the final link.
- Reworked Dashboard around spending and the current-month budget. Moved supporting panels above the main content so tables and charts can use the full width.
- Added mobile purchase cards, a filter panel, bulk selection, and a full-screen form with a running total. Excel export follows the selected date field.
- Added mobile cards to Events, budgets, types, users, and backups, and added view selectors to Reports and Budgets. Updated the login and password change screens.

### Presets, Settings, and Help

- Added a dedicated Item Presets page with search and an editable Clone action.
- Combined Settings and Backup & Restore in one admin page. Old backup links redirect to the Backup & Restore tab.
- Redesigned Thai and English Help with search, task shortcuts, and a collapsible table of contents.

## v1.15.0 (2026-12-08)

### Settings

- New **Settings** page (`settings.php`). Admins open it from the user menu, and when `AUTH_ENABLED` is off it has a gear button in the navbar. Each switch saves as soon as you flip it.
- First option: **Import from Idol Track** (on by default). Turning it off hides the import button, the picker and the links back to Idol Track on the Events page, and the API refuses `idoltrack_events`. Imported events and their stored links are kept, so turning it back on restores everything.

### Database

- Schema **v15**: new `app_settings` key/value table for installation-wide options. A missing key means the default, so nothing is seeded.

### API

- New `setting_list` (GET) and `setting_save` (POST, admin only).
- While Idol Track import is off, `idoltrack_events` returns **403** and `event_save` ignores the `idoltrack_*` fields.

---

## v1.14.0 (2026-12-07)

### Events

- **Import from Idol Track**: a new button on the Events page opens a picker of events from the public [Idol Track](https://idoltrack.thaicyberpoint.com) calendar. You can search by event, venue or artist and filter by All / Past / Upcoming. Picking one fills in the Add form with the name, start/end dates and the venue as the description, ready to review and save.
- Cancelled and postponed events are badged. Events already imported show **Already added** and ask before being added again. Unlinked events with the same name and date are flagged **Possible duplicate**.
- Imported events show a link back to Idol Track in the Events table. The form's **Unlink** removes that link.

### Database

- Schema **v14**: `events.idoltrack_id` and `events.idoltrack_slug` (both nullable) record where an event was imported from. They have no UNIQUE constraint, so one source event can still be split into several local events.

### API

- New `idoltrack_events` (GET): a server-side proxy for Idol Track's `events_list`, with one shared file cache in `CACHE_DIR`. It reuses the cache for 10 minutes, then revalidates with ETag, honours 429 `Retry-After`, and falls back to the last good copy with `stale: true`. Event strings are HTML-entity-decoded.
- `event_save` accepts `idoltrack_id` and `idoltrack_slug`. If they are omitted the link is kept, and `idoltrack_id=0` removes it. `event_list` returns both fields.

---

## v1.13.0 (2026-11-18)

### Items

- **Item presets** — the Add Item and Clone forms have a **Preset** dropdown (e.g. **Cheki ฿300**, **Deco Cheki** → Pin Cheki ฿500 with title "Deco", **Poster A4 ฿350**). Choosing one fills in the type and price, and the title too if the preset has one and the Title field is still empty.
- **Price override** — the price stays a normal editable field after picking a preset. A hint shows the preset price and switches to "changed from ฿…" once you type a different amount.
- Presets are hidden when editing an existing item, so a stray choice can't overwrite a saved row.

### Manage Types

- New **Presets** card to add, edit and delete presets (name, type, price, optional title, sort order). Saving a preset whose type isn't a known category shows a warning but still saves, because item types are free text.

### Database

- Schema **v13**: new `item_presets` table. Presets are form fillers only, with **no link to items**. Items keep their own snapshot of type, price and title, so editing or deleting a preset never changes past data or report totals.

### API

- New `preset_list` (GET), `preset_save` (POST) and `preset_delete` (POST).

---

## v1.12.1 (2026-11-09)

### Dependencies

- Bumped `phpoffice/phpspreadsheet` from 5.9.0 to 5.10.0 (Excel import/export). No app changes.

---

## v1.12.0 (2026-10-01)

### Reports

- **Date range** — a period bar above the tabs: **All time**, **Last 12 months**, any **year** with data, or a **custom range**. Every tab, the excluded-types banner and every drill-down follow it; the choice is remembered per browser. Changing it closes any open drill-down so stale numbers never sit next to fresh totals.
- **Two tabs read the range differently, on purpose** (each shows a note when a range is set):
  - **By Event / Event Summary** filter by **event date**: events whose span overlaps the range, with *all* items linked to them — including ones ordered before the range started.
  - **Inactive** uses only the **end date**, as an "as of" date. Applying the start date too would hide exactly the members who went quiet before the range.
- **Combine types in By Type** — tick two or more types (e.g. **Cheki** + **Pin Cheki**) and press **View N types combined**. The detail view shows combined totals, one row per member across all ticked types, a per-type split, and a stacked monthly chart coloured by type. Clicking a type name still opens it on its own.
- Fixed: the **Inactive** tab re-bound its threshold buttons on every reload and snapped back to 90 days.

### Items

- Fixed: `items.php?type=…` (the month links in a type's drill-down) did not actually pre-select the type. Both `type=` and repeated `type[]=` are now honoured.

### API

- Every `report_*` action, plus `excluded_summary`, accepts optional `date_from` / `date_to` (YYYY-MM-DD, inclusive; invalid values are ignored). Manage-page endpoints (`idol_entities_tree`, `type_list`, `event_list`) stay unfiltered.
- `report_type_detail` accepts repeated `type[]` (legacy single `type` still works) and also returns `types`, `by_month_type` and `by_type`.

---

## v1.11.0 (2026-07-27)

### Items

- **Bulk change type** — tick the checkboxes on the Items page and the bulk action bar now offers **Change Type** alongside the existing event actions, so a batch of mis-typed entries can be corrected in one step instead of one edit at a time. The field is a searchable dropdown like the one on the item form, and since `items.type` is free text a brand-new type name is accepted rather than rejected.
- If the destination type is flagged **Exclude from reports** (v1.10.0), the moved rows leave the list immediately — so the response reports it and the page offers to switch on **Include excluded types**. A successful bulk move is never mistaken for a failed one.

### API

- New `item_bulk_set_type` (POST) action: `type` + `ids[]`, returning `updated`, `type` and `excluded`.

---

## v1.10.0 (2026-07-27)

### Types

- **"Exclude from reports" flag** — a type category can now be marked as not counting toward the normal totals, for spending you want on record but not mixed in with your merch: travel to events, gifts bought for other people, items bought to resell. Set it in **Manage Types**; the type gets an 👁️‍🗨️ badge and its own line in the summary panel, which always shows the real amount.
- **Rename protection** — `items.type` is free text with no foreign key, so renaming a category used to leave existing items behind under the old name, silently losing the category's flags. Saving a rename now reports how many items are affected and offers to re-point them (`type_rename_items`). This matters more than it did for `is_ticket`: orphaning an excluded type puts the money straight back into every total.

### Reports

- All 14 report tabs, the dashboard KPIs and the charts leave excluded types out by default. An **Include excluded types** toggle sits above the tabs and applies to every tab at once; the setting is shared across the dashboard, reports, budgets and the item list so the whole app stays in one mode.
- **Nothing disappears silently.** The dashboard's total-spent card carries an "excl. ฿X" footnote, the reports banner names the flagged types with their totals, and the **By Type** tab lists excluded types in a muted section below the table rather than dropping the rows.
- Note that the footnote is not a plain subtraction: a month whose only spending was excluded also drops out of the monthly series, which changes the denominator of the average-per-month KPI, not just the numerator.
- **Events are treated differently on purpose.** `events.php` is operational, not analytical, so ticket detection and auto-assign still see every item — a type can be both a ticket type and excluded (a ticket bought for a friend), and filtering there would produce false "missing ticket" warnings. The Event and Event Summary tabs in **Reports** *are* filtered. Events whose only items are excluded still appear, with totals of 0, rather than vanishing.

### Budgets

- Overall, member, group and company budgets leave excluded types out of their spend.
- **A budget scoped directly to an excluded type still counts it in full** — you pointed the budget at that type deliberately. Such rows carry a badge, since their spend is no longer a subset of the overall budget.

### Items & export

- The item list hides excluded items by default and shows a persistent banner with the hidden count and amount plus its own toggle. Filtering by the excluded type in the Type filter always returns the items regardless of the toggle, and saving an item of an excluded type warns you that it will not appear in the list — so a hidden row is never mistaken for a failed save.
- Excel export follows the same rules; exports taken with the toggle on are suffixed `-with-excluded` so the two files are distinguishable.

### API

- New `excluded_summary` (GET) and `type_rename_items` (POST) actions. Every read endpoint accepts `include_excluded=1`. `list` and `report_dashboard` gained an `excluded` block; `filters` and `type_list` expose the flagged type names.

### Schema

- `type_categories.exclude_from_reports` (migration **v12**). Also fixed a missing `$currentVer` assignment in the v11 branch of `initDB()`, which left the migration chain depending on an accident.

---

## v1.9.18 (2026-07-27)

### Build

- **PHP 8.2 compatibility** — pinned the Composer platform to PHP 8.2 and added an explicit `php: ^8.2` requirement, so `composer install` no longer fails on PHP 8.2 environments. The lock file had resolved to `maennchen/zipstream-php` 3.2.2 (requires PHP 8.3+); it is now held at 3.1.2 with `phpoffice/phpspreadsheet` 5.9.0.

---

## v1.9.17 (2026-07-27)

### Items

- **Clone date handling** — when cloning an item, the **event date** now comes from the source item's linked event (falling back to today if it has none), instead of the filter/today. The **order date** is still taken from the filter's *From* value. Editing the order date in an add/clone form now writes it back to the filter's *From* field, so the next clone reuses the value you just entered — smoothing rapid entry of multiple items ordered on the same day.

---

## v1.9.16 (2026-07-02)

### Events

- **"Did not attend" option** — events can now be marked as **Did not attend (ordered items only)** in addition to Free entry. Like Free entry, it excludes the event from the missing-ticket warning; the two options are mutually exclusive. The Events page badge now shows **Did not attend** (gray) when set.
- Schema: `events.is_not_attended` (migration v11).

---

## v1.9.15 (2026-07-02)

### Events / Types

- **Missing-ticket detection** — the Events page now shows a per-event ticket status badge: **Ticket recorded** (green), **No ticket** (red warning), or **Free entry** (gray). Mark a type category as "Is Ticket Type" in Manage Types to opt in; mark an event as "Free entry" to exclude it from the warning. A sidebar stat shows the count of events still missing a ticket.
- Schema: `type_categories.is_ticket` and `events.is_free_entry` (migration v10).

---

## v1.9.14 (2026-07-02)

### Items / UX

- **"Filter by" date-field selector** — the Items list date filter can now target either **Order Date** or **Event Date** (previously it always filtered on Order Date). The `list` API accepts a new `date_field` parameter (`order_date` | `event_date`).
- **Rows-per-page selector** — the Items table footer gains a page-size selector (**20 / 50 / 100 / 200**, default 20); the `list` API's `per_page` cap was raised from 100 to 200 to support it.
- **Click a row's date to filter** — clicking the Order Date or Event Date cell in any row sets the filter's date field and "From" date to that value and reloads the list.
- **Click a row's idol/type/event to filter** — clicking the Idol, Type, or Event badge in any row adds that value to the corresponding filter (idol/type/event are multi-select, so clicking different values across rows appends to the selection instead of replacing it).
- Add/Clone date pre-fill (added in v1.9.13) now respects the selected date field: it only pre-fills Order Date or Event Date — whichever the active filter targets — instead of always filling both.

---

## v1.9.13 (2026-07-02)

### Items / UX

- **Clone now carries over the event link** — copying an item (`cloneItem`) previously dropped its event assignment; the cloned item now keeps the source item's linked event.
- **Filter start date pre-fills new/cloned items** — when the Items list has a "From" date filter active, adding a new item or cloning an existing one now defaults both the **Order Date** and **Event Date** fields to that filter date instead of blank/today.

---

## v1.9.12 (2026-06-30)

### Items / UX

- **Live cross-tab data sync** — the **idol**, **type** and **event** dropdowns/filters on the Items page now refresh automatically when those entities change in another tab, so you no longer have to reload the page. Adding/editing/deleting a type (`types.php`), an idol entity or membership (`idols.php`), or an event (`events.php`) broadcasts a change signal; any open Items tab re-fetches its filter lists immediately (via `BroadcastChannel`, with a `localStorage` fallback) and also refreshes when you switch back to the tab. Currently-selected filters are preserved across the refresh. Implemented as a small shared helper, `assets/sync.js`.

---

## v1.9.11 (2026-06-30)

### Events / Reports

- **Events list redesign** — the Events management table drops the running `#` column and leads with the **Start – End date range** as the primary column, sorted by start then end date (newest first).
- **New "Event Summary" report tab** — a dedicated event-entity report (under **More**) showing, per named event, its date range, **duration in days**, **Upcoming / Ongoing / Past** status, linked-item count, qty, total spend and **average spend per event-day**. KPI cards summarise total events, multi-day events, total event-days and upcoming events. Backed by the new `report_event_summary` API action. Distinct from **By Event**, which aggregates item spending and order→event lead time.
- **Equal-height report cards** — the KPI cards on the **By Event** and **Event Summary** tabs now stretch to a uniform height (`h-100`), so a card with an extra sub-label no longer looks taller than its neighbours.

---

## v1.9.10 (2026-06-30)

### Events

- **Un-assign events** — items can now be unlinked from an event without deleting anything: the item edit form gains a one-click **✕ clear** button next to the Event field (keeps the item's own Event Date), and the Items bulk action bar gains an **Unassign** button to clear the event link on many selected items at once. `event_bulk_assign` now treats an empty `event_id` as "unassign" (sets `event_id = NULL`).

---

## v1.9.9 (2026-06-30)

### Events

- **Multi-day events** — events gain an optional **end date** (`events.end_date`, schema **v9**). An event can now span several days (e.g. a two-day concert or a fanmeet weekend); leave the end date empty for a single-day event, so all existing events keep working unchanged. The event form has separate **Start Date** / **End Date** fields, and the event list, item event-dropdown, and the **By Event** report all display the full date range (`start – end`).
- **Range-aware auto-assign** — auto-assign-by-date now links unlinked items whose `event_date` falls anywhere within `event_date … COALESCE(end_date, event_date)`, not just on the exact start date. The "unassigned" badge count on the events page uses the same range.
- **API** — `event_save` accepts an `end_date` parameter (validated as `YYYY-MM-DD`, must be ≥ start date; stored as `NULL` when empty or equal to the start). `event_list` and `report_event` now return `end_date`.

---

## v1.9.8 (2026-06-30)

### Items / Navigation

- **Responsive navbar** — converted to Bootstrap's `navbar-expand-lg` collapse pattern with a hamburger toggle below 992px width; menu labels are always shown in full (no more icon-only buttons on mobile). Every page now lists the full primary menu (Dashboard, Items, Report, Budget, Idols, Types, Events) in a fixed order — the current page is no longer omitted from its own navbar, and is instead highlighted with a solid "active" style. `users.php` and `backup.php` also gained the full menu for consistency.
- **Items filter bar redesign** — reorganized into two rows (Search + date range on top; Idol / Type / Event / Clear below); **Export** and **Add Item** moved into the filter card's header so they stay in a fixed, always-visible position instead of the page navbar.
- **Event filter** — items can now be filtered by one or more named Events directly from the Items list, using the same multi-select style as the Idol/Type filters. `api.php` (`handleList`) and `export.php` both accept repeated `event_id[]` parameters.

---

## v1.9.7 (2026-06-29)

### Events

- **New Events feature** — dedicated `events.php` management page, named event entities (new `events` table, schema v8), `event_id` FK on `items`. Item form gains a searchable Event dropdown that auto-fills Event Date; the item list shows a per-row event badge. Bulk-assign and auto-assign-by-date make it easy to link existing items that already have an Event Date to a named event. The "By Event" report tab now shows named events with clickable links, with unlinked items grouped separately by date.

---

## v1.9.6 (2026-06-03)

### Budgets

- **New Monthly tab** — `budget.php` gains a **Monthly** tab: a Scopes × Months grid (one row per budget scope, a **Default** column, then one column per month of a year) so you can see every month's budget at a glance instead of stepping through the month picker. Use the ‹ Year › controls to move between years.
- **Edit in place** — click the Default cell to edit a scope's recurring default, or any month cell to set/override that month (prefilled from the override, else the default). Custom (overridden) months are highlighted, with a one-click reset back to the default. New scopes are still created on the Manage tab.
- **Allocation summary rows** — the grid footer totals each month: **Overall budget**, **Allocated to sub-budgets**, and **Unallocated remaining** (red when over-allocated), so you can see how the overall budget is carved up across the whole year at a glance.
- Backed by a new `budget_matrix` API endpoint that returns the per-scope, per-month budget amounts for a date range in a couple of cheap queries (no spend computation).

---

## v1.9.5 (2026-06-03)

### Budgets

- **Insights is now the budget landing tab** — on `budget.php` the tab order is **Insights → Progress → Manage**, with Insights shown first on load.
- **Allocation summary on the Manage tab** — the Manage tab now shows the allocation box (Overall budget → allocated to sub-budgets → unallocated remaining), based on the recurring defaults, so you can see how much is left to allocate while editing budgets.

### Removed

- **Budget report tab** — removed the duplicate Budget tab from the report page (`report.php`); budgets live solely on the dedicated `budget.php` page. The report page is back to 13 tabs. The navbar link to the Budget page remains.

---

## v1.9.4 (2026-06-03)

### Fixes

- **Budget Insights: budget line missing for non-Overall scopes** — in the "Spent vs. budget by month" chart, selecting a scope other than *Overall* (a member / group / company / type) showed the spending bars but no budget line. The `budget_analytics` endpoint matched budgets by the full scope key (which includes the name snapshot), but the client sends only `scope_ref_id` for entities, so the stored budget never matched. It now matches on the right identifier per scope type (id for entities, name for type), so the budget line — and the budget-derived KPIs and recommendations — appear correctly.

---

## v1.9.3 (2026-06-03)

### Budgets

- **Allocation summary** — the budget views now show how the **Overall** budget is carved up: Overall limit → allocated to sub-budgets → unallocated remaining. It warns when sub-budgets span multiple scope dimensions (which can overlap), and on `budget.php` it lives in the right-hand panel next to the Summary card.
- **Fix: total limit/spent no longer double-counts** — the Summary panel treated the Overall budget plus every sub-budget as additive (e.g. Overall ฿1,000 + Member ฿100 showed ฿1,100). When an Overall budget exists it is now used as the true ceiling; sub-budgets are not summed on top.
- **Fix: budget edit dropdown not pre-selected** — when editing a budget or setting one for the current month, the target (member/group/company) dropdown is now pre-selected with the correct entity. Previously a non-awaited entity search overwrote the selection, forcing a manual re-pick every time.

---

## v1.9.2 (2026-06-02)

### UI

- **Compact report tabs** — the 14 report tabs are now grouped into dropdowns to keep the menu on one row: **Overview**, **Over Time** (Monthly / Trends / Seasonality), **Breakdown** (By Member / Compare / By Group / By Unit / By Company / By Type), **More** (By Event / Top Items / Inactive), and **Budget**. The parent dropdown highlights when one of its tabs is active. Lazy-loading and all tab content are unchanged.

---

## v1.9.1 (2026-06-02)

### Fixes

- **Asset cache-busting** — `assets/budget.js` and `assets/i18n.js` are now loaded with a `?v=APP_VERSION` query string on every page. Previously the browser could serve a stale cached copy after an upgrade (e.g. the new `Budget.Insights` module was missing, causing a `Cannot read properties of undefined (reading 'mount')` error on the Insights tab). Bumping the version now forces a fresh fetch automatically.

---

## v1.9.0 (2026-06-02)

### Budget Insights

A historical analytics view for budgets — answers "how am I doing **over time**?" alongside the existing single-month Progress view.

- **Scope selector** — pick *Overall* or any scope that has a budget (type / group / company / member). Comparing one scope at a time avoids double-counting nested entities.
- **Selectable range** — last **6 / 12 / 24** months (default 12).
- **Overview KPIs** — total & average spend, average budget, average % used, months over budget, and the highest-spend month.
- **Spent vs. budget chart** — monthly spend bars coloured by status (green / yellow / red) with the effective limit drawn as a line.
- **% used trend** — a line tracking each month's spend as a percentage of its budget, with a 100% reference.
- **Recommendations** — rule-based, bilingual tips: over budget frequently, over last month, projected overspend at the current pace, spending trending up/down, consistently under budget (with a suggested lower limit), or on track.
- **Two surfaces** — a new **Insights** tab on `budget.php` and the same block appended to the **Budget** tab in the report page; all rendering is shared via `assets/budget.js`. New `budget_analytics` API action. No schema change.

---

## v1.8.0 (2026-06-02)

### Budgets & Spending Goals

A new feature for setting recurring **monthly spending limits** and tracking progress against them.

- **Per-scope budgets** — set a monthly limit for the **overall** total, or scoped to a specific **type**, **group**, **company**, or **member**. Group/company/member spending is computed with the same membership-aware joins as the existing reports.
- **Recurring default + per-month overrides** — each scope has a recurring default amount that applies to every month, and you can override the amount/thresholds for a specific month (or add a budget that only applies to one month). The effective budget for a month is the override if one exists, else the default.
- **Configurable colour thresholds** — each budget defines its own yellow (`warn_pct`) and red (`danger_pct`) percentages. Bars show green below yellow, yellow up to red, and red at/above the red threshold. Over-budget is a visual warning only; it never blocks adding items.
- **Three surfaces** — a dedicated **`budget.php`** page with **Progress** (per-month view + tweak) and **Manage** (recurring defaults) tabs, a **Budgets This Month** card on the Dashboard, and a new **Budget** tab in the report page. Month headers show the selected month name.
- **Schema v6 + v7** — adds the `budgets` table (`v6_budgets.php`) and the per-month `period` column (`v7_budget_periods.php`); existing budgets become recurring defaults. Both auto-applied with a pre-migration backup.

---

## v1.7.2 (2026-05-30)

### Dependency update

- **phpoffice/phpspreadsheet** 5.4.0 → 5.7.0 (bug fixes across 3 minor releases; no breaking changes)

---

## v1.7.1 (2026-05-30)

### Help pages — updated to reflect all current features

- **Quick Start** — added automatic Dashboard redirect note after first login, updated report count from 5 to 13, added Language Switcher tip box (v1.7.0)
- **Reports section** — expanded from 5 to all 13 tabs with accurate descriptions: Overview, Monthly, Trends, Seasonality, By Member, Compare, By Group, By Unit, By Company, By Type, By Event, Top Items, Inactive
- Added v-badges on new tabs (v1.6.1) so users can spot features added after their install

---

## v1.7.0 (2026-05-29)

### Bilingual UI — English & Thai (app-wide i18n)

The entire app can now be switched between **English** (default) and **Thai** from an EN/TH toggle in every page's navbar. Previously only the Help page existed in both languages; the rest of the UI was a fixed mix of English labels and Thai strings.

- **Language switcher** on every page (and on the login / change-password screens). The choice is remembered across pages and sessions via the session plus a 1-year cookie. New visitors default to English.
- **Translation layer** — string tables in `lang/en.php` and `lang/th.php` (384 keys, full parity), served to the browser as `window.I18N` and consumed by a shared `t()` helper (`assets/i18n.js`). Missing keys fall back to English so nothing ever renders blank.
- **Coverage** — Dashboard (`index.php`), Items, Report (all 13 tabs incl. charts, tables, month/weekday names), Idols, Types, Users, Backup, Login, and the forced password-change screen. The `<html lang>` attribute now reflects the active language.
- **Help pages** — the existing `help.php` (Thai) / `help_en.php` (English) are kept as-is and wired into the new switcher so the choice stays in sync.
- Currency stays formatted as `฿` with `th-TH` number grouping in both languages (single currency, not language-bound).

### Backend (`config.php`)

- **New helpers:** `currentLang()` (query `?lang=` → session → cookie → default `en`, validated), `loadLang()` (English base + active-language overlay), `t($key, $params)` with `{placeholder}` substitution, and `langSwitcher()` / `langUrl()` for the navbar toggle. Language is resolved at config load (before output) so the preference cookie is set cleanly; skipped on CLI.

---

## v1.6.1 (2026-05-29)

### Report page — 8 new report views

The Report page (`report.php`) gains eight new tabs alongside the existing Monthly / By Member / By Group / By Company / By Type. Heavy analytics tabs are **lazy-loaded** the first time they are opened, so the initial page load stays light.

- **Overview** — landing tab with KPI cards (total spent, items/qty, average per month, latest-month MoM%), monthly trend bar chart, Top 5 members list, a highlights panel, and Type / Company doughnuts. Reuses the existing `report_dashboard` endpoint.
- **Trends** — cumulative spending line, month-over-month growth bars (green/red), and a **current-month forecast** projected from spend-to-date.
- **Seasonality** — spending by **day of week** and by **month of year** (chart + share table), aggregated across all years.
- **Compare** — pick any two members and compare them side by side: summary cards, monthly spending line, and by-type grouped bars.
- **By Unit** — spending rolled up to `unit`-category entities, **including sub-unit / project memberships** that the primary-only By Group report rolls into the parent.
- **By Event** — first report keyed off `event_date` (previously unused): spending per event plus order→event **lead-time** stats (avg / min / max) and a count of items with no event date.
- **Top Items** — the 20 most expensive single purchases, the 20 most frequently bought titles, and average / min / max unit price per type.
- **Inactive** — members with no recent purchases, with a selectable threshold (30 / 90 / 180 / 365 days) and click-through to member detail.

### Backend (`api.php`)

- **New endpoints:** `report_by_unit`, `report_event`, `report_top_items`, `report_seasonality`, `report_inactive`. Unit/event queries are membership- and date-aware, consistent with the other report aggregations.

---

## v1.6.0 (2026-05-29)

### Dashboard landing page
- **New `index.php` Dashboard** — the page you land on after login is now an at-a-glance summary instead of the item list. It shows KPI cards (total spent, items/qty, average per month, latest month with month-over-month delta), a monthly spending trend (bar chart), Top members and Top groups lists, and Type / Company breakdowns (doughnut charts).
- **Period selector** — filter the whole dashboard by *All time*, *Last 12 months*, or a specific year. Years are populated from the data.
- The item list (CRUD) moved to **`items.php`** with no functional change. A **Dashboard** button was added to every page's navbar, and the "Items" links / report deep-links now point to `items.php`.

### Backend (`api.php`)
- **New endpoint `report_dashboard`** — returns KPIs, monthly trend, top members/groups, and type/company breakdowns in one request, with optional `date_from`/`date_to` filtering. Group/company aggregates reuse the membership-aware joins from `report_by_group` / `report_by_company`, so numbers match the Report page.

---

## v1.5.0 (2026-05-27)

Major refactor of idol references to fix two long-standing limitations:
1. **Membership history** — when an idol changes group, items purchased before the move now correctly stay with the old group while new items roll up under the new one.
2. **Duplicate names** — two members can share a name (e.g. "Yuna" in ITZY and AKB48) and be tracked separately.

### Schema (`v5` migration, applied automatically on first request after upgrade)
- **New table `idol_memberships`** — `(member_id, group_id, start_date, end_date, is_primary, note)`. Report queries join by `i.order_date BETWEEN start_date AND end_date`, preferring `is_primary = 1`. Existing `parent_id` values are auto-backfilled as a single open-ended primary membership per member.
- **`idol_entities`** — `UNIQUE` constraint on `name` dropped. New `display_hint` column for disambiguating same-name entities (e.g. "Yuna [ITZY]" vs "Yuna [AKB48]").
- **`items.idol_id`** — new FK to `idol_entities`; canonical reference used by all report aggregations. `items.idol` (text) is preserved as an immutable snapshot of the name at purchase time. Auto-backfilled where the name uniquely matches one entity.
- **`schema_meta`** — version tracking table; future migrations increment this.

### Migration infrastructure (`migrations/`)
- Self-contained migration scripts (one file per version) with auto-backup, `VACUUM INTO` snapshot, and transactional rollback.
- Optional CLI runner (`migrate.php`) for Docker / scripted deploys.
- See [migrations/README.md](migrations/README.md) for the system overview.

### Backend (`api.php`, `helpers_idol.php`)
- **Hybrid `item_save` policy** — `create`/`update` accept either `idol_id` (preferred) or free-text `idol`; ambiguous names return **HTTP 409** with a candidates list.
- **New endpoints:** `idol_search`, `idol_resolve_name`, `item_remap`, `item_bulk_remap`, `ambiguous_list`, `membership_list`/`save`/`delete`/`move`, `report_group_detail`.
- All eight report queries refactored to use `items.idol_id` + `idol_memberships` for time-aware group resolution.

### UI
- **Idol Management** (`idols.php`) — new membership panel inside the entity-edit modal (list, add, edit, delete, "Move to new group" shortcut). New `display_hint` field with soft-suggest when a name collision is detected. Tree view shows `[hint]` next to the name and a 🔄 icon for members with > 1 membership. New side panel summarising ambiguous mappings with a one-click conflict-resolution modal.
- **Items** (`index.php`) — when the entered name is ambiguous the item form now surfaces the candidate entities inline; picking one retries the save with the explicit `idol_id`. A pending-resolution banner at the top of the page links to the resolver.
- **Reports** (`report.php`) — By-Group drill-down now uses the v5 endpoint and displays sub-unit memberships under each group.

### Import / Export
- Excel import detects an optional `Idol ID` column (header match, position H or I) and uses it when present; rows with ambiguous names import successfully but are queued in the ambiguous panel.
- Excel export adds a hidden `Idol ID` column for clean round-trips.

### Documentation
- [DATABASE_SCHEMA.md](DATABASE_SCHEMA.md), [API_ENDPOINTS.md](API_ENDPOINTS.md), [HOW_TO_USE.md](HOW_TO_USE.md), [HOW_TO_USE_EN.md](HOW_TO_USE_EN.md) updated.
- See [MEMBERSHIP_HISTORY_PLAN.md](MEMBERSHIP_HISTORY_PLAN.md) for the design rationale.

---

## v1.4.1 (2026-04-15)

### Fixed
- **Qty and Item counts showing decimal places** — `formatNumber` / `fmt` functions were changed globally in v1.4.0 to enforce 2 decimal places, which incorrectly affected integer fields such as item counts and quantities. Fixed by introducing separate `formatInt` / `fmtInt` functions (no decimal places) for count/qty values, while keeping `formatNumber` / `fmt` with 2 decimal places exclusively for currency amounts (`index.php`, `report.php`)

---

## v1.4.0 (2026-04-12)

Decimal formatting release.

### Changed
- **Amount formatting** — All currency amounts are now displayed with exactly 2 decimal places (e.g., ฿1,234.56 instead of ฿1,234.6). Applied to Items page (`index.php`), Idols page (`idols.php`), Report page (`report.php`), and Types page (`types.php`) using `Intl.NumberFormat` with `minimumFractionDigits: 2` and `maximumFractionDigits: 2`

---

## v1.3.12 (2026-03-30)

### Changed
- **Clone Item** — Order Date and Event Date are now set to the current date instead of being copied from the original item

---

## v1.3.11 (2026-03-05)

Timezone fix release.

### Fixed
- **Timezone (Asia/Bangkok)** — Added `date_default_timezone_set('Asia/Bangkok')` in `config.php` so that PHP `date()` and all time functions use Thai time (UTC+7), covering both local and Docker environments
- **Dockerfile timezone** — Added OS timezone configuration (`/etc/localtime` → `Asia/Bangkok`) and `date.timezone = Asia/Bangkok` in `security.ini` to ensure correct timezone at every layer of the Docker image (no longer reliant solely on the `TZ` env var from docker-compose)

---

## v1.3.10 (2026-03-05)

Docker security hardening release.

### Changed
- **Multi-stage Docker build** — Separated the builder stage (compile PHP extensions + Composer) from the runtime stage to remove `git`, `unzip`, and the Composer binary from the final image
- **PHP security hardening** (`security.ini`) — Added `expose_php=Off`, `display_errors=Off`, `log_errors` → stderr, `disable_functions` for shell execution, and session cookie hardening
- **Apache security hardening** (`hardening.conf`) — Added `ServerTokens Prod`, `ServerSignature Off`, `TraceEnable Off`, and security response headers (`X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`)
- **File permissions** — Used `find` to set permissions separately for files (644) and directories (755) instead of `chmod -R`
- **HEALTHCHECK** — Added Docker health check via `curl` every 30 seconds
- **`--no-install-recommends`** — Reduced package footprint in all apt install steps
- **`.dockerignore`** — Added exclusions for `.claude/`, `.vscode/`, `Dockerfile`, `docker-compose*`, `tests/`, `*.log`, `*.xlsx`, `*.csv`

---

## v1.3.9 (2026-03-01)

Bug fix release.

### Fixed
- **Filter/search menus broken after add or clone** (`index.php`) — After saving or cloning an item while a filter was active, the multi-select dropdowns for Idol and Type became unresponsive. Clicking the box toggled the dropdown open and immediately closed it, and the Clear button had no effect. Root cause: `loadFilters()` was calling `initMultiSelect()` a second time, adding duplicate event listeners on the same DOM elements — the two `toggle('show')` calls cancelled each other out. Fixed by adding an initialisation guard (`_msInit` flag on the wrapper element) so that subsequent calls to `initMultiSelect()` return the existing instance instead of creating a new one. Filter data (`filtersData`) continues to refresh normally via the closure reference, so newly added idol/type names still appear in the dropdowns

---

## v1.3.8 (2026-02-24)

Mobile responsiveness release.

### Changed
- **Navbar button labels** (all pages) — Button text labels are hidden on extra-small screens (< 576 px); only icons are shown. Labels reappear on ≥ 576 px screens. No functionality is changed
- **Layout columns** (`report.php`, `idols.php`, `types.php`, `users.php`, `backup.php`) — Added `col-12` prefix to all `col-lg-*` column classes so that panels stack vertically on mobile instead of overflowing the viewport
- **Filter row** (`index.php`) — Changed filter column classes from `col-md-2` to `col-6 col-md-2` so filters display as two per row on narrow screens (three rows of two) rather than collapsing
- **Summary cards** (`index.php`) — Changed from `col-md-3` to `col-6 col-md-3` so cards show two per row on mobile
- **Chart height** (`report.php`) — Chart containers shrink to 250 px on screens ≤ 767 px to avoid excessive vertical scroll
- **iOS input zoom prevention** (all pages) — Added `font-size: 16px !important` for text/date/password inputs on ≤ 575 px screens, preventing automatic zoom-in on iOS Safari
- **Horizontal table scroll** (all pages) — Added `overflow-x: auto` and `-webkit-overflow-scrolling: touch` on `.table-responsive` and `.card-body.p-0` wrappers so tables scroll horizontally on narrow screens instead of overflowing
- **Multi-select dropdowns** (`index.php`) — Added `-webkit-overflow-scrolling: touch` on `.ms-drop` and `.sd-list` for smooth iOS scrolling inside dropdown lists
- **Tree view padding** (`idols.php`) — Reduced tree item indentation on < 576 px screens to prevent excessive nesting overflow

---

## v1.3.7 (2026-02-24)

Security hardening release.

### Security
- **Brute-force protection** (`login.php`) — Login is blocked for 15 minutes after 5 consecutive failed attempts from the same IP address. Failed attempts are recorded in the `login_attempts` table; records older than 1 hour are purged automatically. Successful login clears previous attempt records for the IP
- **Password minimum length** (`api_users.php`) — Minimum password length raised from 4 to **12 characters** (NIST 2024 recommendation), enforced on new user creation, admin password update, and self-service password change
- **Content Security Policy** (`config.php`) — Added `Content-Security-Policy` header restricting resource origins to `self` and trusted CDN (`cdn.jsdelivr.net`); `frame-ancestors 'none'` replaces `X-Frame-Options`
- **Server-side session timeout** (`config.php`) — Sessions are now expired server-side after `SESSION_LIFETIME` (24 hours) regardless of cookie lifetime; `gc_maxlifetime` aligned with session lifetime
- **Date input validation** (`api.php`, `export.php`) — `date_from` and `date_to` parameters are validated against `YYYY-MM-DD` format and rejected with HTTP 400 if invalid
- **Filename sanitization** (`export.php`) — Export filename is sanitized with `preg_replace` to prevent header injection
- **SQLite file protection** (`.htaccess`) — Added root `.htaccess` to deny direct HTTP access to `.sqlite`, `.sqlite3`, and `.db` files
- **Forced password change on first login** (`change_password_required.php`, `login.php`, `config.php`) — Users logging in with the default `admin` password are automatically redirected to a dedicated change-password page. All other pages are blocked until the new password (min 12 characters) is saved. A Logout link is provided as the only exit

---

## v1.3.6 (2026-02-24)

Multi-select filter release.

### Changed
- **Idol & Type filters** (`index.php`) — Replaced single-select dropdowns with custom multi-select components. Users can now select multiple idols and/or multiple types simultaneously. Selected values are shown as removable badges; an inline search box filters the list
- **Export Excel button** (`index.php`) — Moved from navbar to the filter row, placed next to the **Clear** button, making it visually clear that Export respects the active filters
- **API** (`api.php`) and **Export** (`export.php`) — Filter logic updated from `idol = :idol` to `idol IN (...)` to support multi-value selection

---

## v1.3.5 (2026-02-24)

Excel export release.

### Added
- **Export Excel** (`export.php`) — Export all items matching the current filters to `.xlsx`. The button appears in the Items page navbar and is available to all users (Admin and User). Filters (idol, type, date range, search) are passed through automatically
- Exported file columns match the import format: `Order Date`, `Event Date`, `Title`, `Idol`, `Type`, `Price per Qty`, `Qty`, plus an additional `Price Total` column (Excel formula `=F*G`)
- Filename is auto-generated based on the active date filter (e.g. `numa-log_2025-01-01_2025-12-31.xlsx`) or the current date if no date filter is set

---

## v1.3.4 (2026-02-24)

Report enhancement release.

### Added
- **Monthly → Type Breakdown** (`report.php`) — When drilling into a month's daily view, a "Top 10 by Type" doughnut chart and full Type Breakdown table are now shown, displaying spending share per item type for that month
- **Monthly → Idol Breakdown** (`report.php`) — When drilling into a month's daily view, a "Top 10 by Idol" doughnut chart (top 10 + Others) and full Idol Breakdown table are shown. Click any idol name to navigate to their detail view
- **By Type → Monthly Breakdown** (`report.php`) — When clicking into a type's detail view, a Monthly Spending bar chart and monthly breakdown table are now shown. Click any month row to view filtered items for that type and month
- **API:** `report_daily` now returns `by_type` and `by_idol` breakdowns alongside daily data
- **API:** `report_type_detail` now returns `by_month` breakdown alongside member data

---

## v1.3.3 (2026-02-22)

Report drill-down links release.

### Added
- **Daily Breakdown links** (`report.php`) — Each day row in the Monthly → Daily detail view is now a clickable link to `index.php` pre-filtered by that specific date (`date_from` & `date_to`)
- **Member Monthly Breakdown links** (`report.php`) — Each month row in the By Member → detail view is now a clickable link to `index.php` pre-filtered by that member and month
- **URL param pre-fill** (`index.php`) — Items page now reads `idol`, `date_from`, and `date_to` query parameters on load and auto-applies them to the filter inputs

---

## v1.3.2 (2026-02-19)

Type report enhancement, database optimization & navbar consistency release.

### Added
- **Type detail view in report** (`report.php`) — Click any type in "By Type" tab to see member breakdown with group and company hierarchy
- **Members by Type report** (`types.php`) — Accordion section on Type Management page showing members, group, and company for each type
- **API:** `report_type_detail` — Returns member breakdown for a specific type
- **API:** `type_members_report` — Returns all types with full member/group/company hierarchy

### Changed
- **Navbar redesign** — Consistent navigation across all 8 pages:
  - All pages show **← Items**, **Report**, and page-specific cross-links for quick navigation
  - Standalone **Backup** and **Help** buttons removed; consolidated into the user dropdown
  - **Users** and **Backup** links in dropdown are now admin-only
  - Each page omits its own link from navigation (e.g. Users page has no "Users" in dropdown)
- **Login page** — Default credential hint (`admin / admin`) now auto-hides once the admin password has been changed
- **Documentation** — Updated in-app help (`help.php`, `help_en.php`) and markdown guides (`HOW_TO_USE.md`, `HOW_TO_USE_EN.md`) to reflect By Type drill-down and Members by Type accordion

### Performance
- **SQLite indexes** — Added 6 indexes on hot columns: `items(idol)`, `items(type)`, `items(order_date)`, `items(type, idol)`, `idol_entities(parent_id)`, `idol_entities(category)`. Applied automatically via `IF NOT EXISTS` on first page load — no migration needed
- **PRAGMA tuning** — `synchronous=NORMAL` (faster writes, safe with WAL), `cache_size=-8000` (8 MB page cache), `temp_store=MEMORY` (in-memory temp tables and sorts)
- **`handleReportIdol`** — Replaced two-step fetch + `IN (?, ...)` with a single `JOIN idol_entities` query
- **`handleTypeList`** — Reduced from 3 separate queries to 2 (LEFT JOIN subquery for stats; LEFT JOIN for unmapped detection)

---

## v1.3.1 (2026-02-17)

English documentation release.

### Added
- **English help page** (`help_en.php`) - In-app help & guide page in English
- **English how to use** (`HOW_TO_USE_EN.md`) - Comprehensive usage documentation in English
- **Language switcher** - TH/EN toggle on help pages to switch between Thai and English

---

## v1.3.0 (2026-02-17)

Help & documentation release.

### Added
- **Help page** (`help.php`) - In-app help & guide page in Thai with sticky table of contents, accordion sections, step-by-step instructions, tips, warnings, and FAQ
- **How to Use** (`HOW_TO_USE.md`) - Comprehensive usage documentation in Thai
- **Help navigation** - Added Help link to navbar on all pages (Items, Report, Idols, Types, Users, Backup)

---

## v1.2.0 (2026-02-17)

Project rename.

### Changed
- Renamed project from "Idol Items Purchased" to **Numa Log**
- Updated all page titles, navbar branding, Docker container name, and CI/CD config

---

## v1.1.0 (2026-02-17)

Security hardening release.

### Security
- **CSRF protection** - All POST requests require a CSRF token (auto-injected via `<meta>` tag and fetch wrapper)
- **Session hardening** - `HttpOnly`, `SameSite=Strict`, and `Secure` (auto-detect HTTPS) cookie flags
- **Session fixation prevention** - Session ID regenerated on login (`session_regenerate_id`)
- **Security headers** - `X-Content-Type-Options`, `X-Frame-Options`, `X-XSS-Protection`, `Referrer-Policy` on all responses
- **Error message hardening** - API error responses no longer expose internal error details; errors logged server-side via `error_log()`
- **Backup download validation** - Enforces `.sqlite` extension check before download

### Added
- App version display (`APP_VERSION`) on all page navbars and login page
- Role permissions comparison table in README
- GitHub Actions workflow for Docker image build
- `.gitignore` file

---

## v1.0.0 (2026-02-17)

Initial release.

### Features
- **Item Management** - Full CRUD with searchable dropdowns, sortable columns, pagination, filters, and summary cards
- **Reports** - Monthly (with daily drill-down), By Member, By Group, By Company, By Type with interactive charts
- **Idol Management** - Hierarchical tree view (Company > Group/Unit > Member) with unmapped names detection
- **Type Management** - Type categories with usage stats and unmapped names detection
- **User Management** - Role-based authentication (admin/user) with session-based login
- **Backup & Restore** - Create, restore, download, upload, and delete database snapshots
- **Excel Import** - Import data from `.xlsx` files with date handling
- **Clone Item** - Duplicate existing items with one click

### Infrastructure
- Docker & Docker Compose support with persistent data volume
- GitHub Actions workflow for Docker image build
- Auto-detection of data directory (Docker vs manual installation)
- SQLite with WAL mode and foreign keys
- Apache mod_rewrite support
- Configurable feature flags (`ALLOW_IMPORT`, `ALLOW_RESEED`, `AUTH_ENABLED`)
