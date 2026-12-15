<?php require __DIR__ . '/config.php'; requireAuth(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Help & Guide - Numa Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/ui.css?v=<?= APP_VERSION ?>.layout4">
    <link rel="stylesheet" href="assets/help.css?v=<?= APP_VERSION ?>.layout2">
</head>
<body class="nl-redesign nl-help">

<?php $navActive = 'help'; $navIcon = 'bi-stars'; $navTitle = 'Numa Log'; require __DIR__ . '/navbar.php'; ?>

<main class="container-fluid nl-main nl-help-main py-3 py-lg-4" id="help-top">
    <header class="nl-help-intro">
        <div class="nl-help-intro-copy">
            <h1 class="nl-heading mb-2">Help & Guide</h1>
            <p>Find step-by-step instructions for tracking purchases, reviewing spending, and managing your collection.</p>
        </div>
        <div class="nl-help-search" role="search" hidden>
            <label for="help-search">Search the guide</label>
            <div class="nl-help-input">
                <i class="bi bi-search" aria-hidden="true"></i>
                <input class="form-control" id="help-search" type="search" placeholder="Try “preset”, “budget”, or “Excel”" autocomplete="off" aria-controls="help-results">
            </div>
        </div>
        <section id="help-results" class="nl-help-results" aria-labelledby="help-results-title" hidden>
            <h2 class="h6 mb-2" id="help-results-title">Search results</h2>
            <p id="help-result-status" class="visually-hidden" role="status"></p>
            <p class="mb-0" id="help-empty" hidden>No matching topics. Try a shorter or different search.</p>
            <ul class="list-unstyled mb-0" id="help-result-list"></ul>
        </section>
    </header>

    <nav class="nl-help-shortcuts" aria-label="On this page">
        <a href="#itemAdd"><i class="bi bi-plus-circle" aria-hidden="true"></i><span>Add a purchase</span><i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        <a href="#budgetManage"><i class="bi bi-piggy-bank" aria-hidden="true"></i><span>Set a budget</span><i class="bi bi-arrow-right" aria-hidden="true"></i></a>
        <a href="#faq"><i class="bi bi-chat-dots" aria-hidden="true"></i><span>Common questions</span><i class="bi bi-arrow-right" aria-hidden="true"></i></a>
    </nav>

    <div class="nl-help-layout">
        <aside class="nl-help-sidebar">
            <details class="nl-help-toc" id="help-toc">
                <summary>Browse topics</summary>
                <nav aria-label="On this page">
                    <a href="#getting-started"><i class="bi bi-rocket-takeoff"></i> Getting Started</a>
                    <a href="#items"><i class="bi bi-list-ul"></i> Item Management</a>
                    <a href="#reports"><i class="bi bi-bar-chart-line"></i> Reports</a>
                    <a href="#budget"><i class="bi bi-piggy-bank"></i> Budgets</a>
                    <a href="#events"><i class="bi bi-calendar-event"></i> Event Management</a>
                    <a href="#idols"><i class="bi bi-people"></i> Idol Management</a>
                    <a href="#types"><i class="bi bi-tags"></i> Type Management</a>
                    <a href="#users"><i class="bi bi-person-gear"></i> User Management</a>
                    <a href="#backup"><i class="bi bi-database"></i> Backup & Restore</a>
                    <a href="#import"><i class="bi bi-file-earmark-excel"></i> Excel Import</a>
                    <a href="#roles"><i class="bi bi-shield-lock"></i> Permissions</a>
                    <a href="#faq"><i class="bi bi-chat-dots"></i> FAQ</a>
                </nav>
            </details>
        </aside>

        <div class="nl-help-articles">
            <!-- Getting Started -->
            <section class="card nl-help-article" id="getting-started" tabindex="-1">
                <div class="card-body">
                    <h2 class="mb-3"><i class="bi bi-rocket-takeoff text-primary"></i> Getting Started</h2>
                    <p>The sidebar groups links under <strong>Daily use</strong>, <strong>Reports &amp; budgets</strong>, <strong>Data management</strong>, and <strong>Administration</strong>. On mobile, use the bottom bar and open <strong>More</strong> for other pages. Administrators can open the Backup &amp; Restore tab from <strong>Settings</strong>.</p>
                    <p>Numa Log helps you record idol merchandise purchases, analyze spending, and manage idol data in an organized way.</p>

                    <div class="d-flex align-items-start gap-3 mb-3">
                        <span class="step-number">1</span>
                        <div>
                            <strong>Log in</strong><br>
                            <span class="text-muted">Use Username: <code>admin</code> / Password: <code>admin</code>, then change the password immediately &mdash; you will be taken to the <strong>Dashboard</strong> automatically after login</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <span class="step-number">2</span>
                        <div>
                            <strong>Set up idol data</strong><br>
                            <span class="text-muted">Go to the <strong>Idols</strong> page to add companies, groups, and members</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <span class="step-number">3</span>
                        <div>
                            <strong>Set up item types</strong><br>
                            <span class="text-muted">Go to the <strong>Types</strong> page to add item types (e.g., Photocard, T-Shirt)</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3 mb-3">
                        <span class="step-number">4</span>
                        <div>
                            <strong>Start recording items</strong><br>
                            <span class="text-muted">Go to the <strong>Items</strong> page and click <strong>Add Item</strong> to start recording purchases</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="step-number">5</span>
                        <div>
                            <strong>View reports</strong><br>
                            <span class="text-muted">Go to the <strong>Report</strong> page to see spending analytics across 14 views</span>
                        </div>
                    </div>
                    <div class="tip-box mt-3">
                        <i class="bi bi-translate"></i> <strong>Language:</strong> Choose <strong>EN / TH</strong> in the sidebar on desktop or under <strong>More</strong> on mobile.
                    </div>
                </div>
            </section>

            <!-- Items Management -->
            <section class="card nl-help-article" id="items" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-purple"><i class="bi bi-list-ul"></i></div>
                        <h2 class="mb-0">Item Management</h2>
                    </div>
                    <p class="text-muted">The main page (<strong>Items</strong>) for recording all purchase data.</p>

                    <p class="nl-help-note">On mobile, use the bottom bar to switch pages. Open <strong>More</strong> for budgets, language, and account settings. On Items, tap a purchase title to see its details, or tap <strong>Add Item</strong> to open the full-screen form.</p>

                    <div class="accordion" id="accItems">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#itemAdd" aria-expanded="true" aria-controls="itemAdd">
                                    <i class="bi bi-plus-circle me-2"></i> Add New Item
                                </button>
                            </h3>
                            <div id="itemAdd" class="accordion-collapse collapse show" data-bs-parent="#accItems">
                                <div class="accordion-body">
                                    <ol>
                                        <li>Select <span class="shortcut-key">Add Item</span> at the top of Items on desktop or above the bottom navigation on mobile. You can also start from the Dashboard.</li>
                                        <li>Fill in the form:
                                            <table class="table table-sm help-table mt-2 mb-2">
                                                <tr><th style="width:140px">Order Date</th><td>Purchase date</td></tr>
                                                <tr><th>Event Date</th><td>Event date (if applicable)</td></tr>
                                                <tr><th>Event</th><td>Pick a named event from the searchable dropdown &mdash; auto-fills Event Date (see <a href="#events">Event Management</a>)</td></tr>
                                                <tr><th>Title</th><td>Item name</td></tr>
                                                <tr><th>Idol</th><td>Idol/group name &mdash; type to search from dropdown</td></tr>
                                                <tr><th>Type</th><td>Item type &mdash; type to search from dropdown</td></tr>
                                                <tr><th>Price per Qty</th><td>Price per unit</td></tr>
                                                <tr><th>Qty</th><td>Quantity</td></tr>
                                            </table>
                                        </li>
                                        <li>Click <strong>Save</strong></li>
                                    </ol>
                                    <div class="tip-box">
                                        <i class="bi bi-lightbulb"></i> <strong>Tip:</strong> The Idol and Type fields are searchable dropdowns. You can type to search, or enter a new name directly without adding it to the Idols/Types page first.
                                    </div>
                                    <div class="tip-box mt-2" style="background:#fff7ed;border-left:3px solid #f59e0b">
                                        <i class="bi bi-info-circle"></i> <strong>v1.5:</strong> If the entered idol name matches more than one member (e.g. "Yuna" in ITZY and AKB48), the form shows a candidate list under the Idol field for you to pick the correct one &mdash; the save retries automatically after you choose.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#itemEdit" aria-expanded="false" aria-controls="itemEdit">
                                    <i class="bi bi-pencil me-2"></i> Edit / Clone / Delete
                                </button>
                            </h3>
                            <div id="itemEdit" class="accordion-collapse collapse" data-bs-parent="#accItems">
                                <div class="accordion-body">
                                    <table class="table table-sm help-table">
                                        <tr>
                                            <th style="width:100px"><i class="bi bi-pencil-square text-primary"></i> Edit</th>
                                            <td>Click the pencil icon on the item row, modify the data, then click Save</td>
                                        </tr>
                                        <tr>
                                            <th><i class="bi bi-copy text-success"></i> Clone</th>
                                            <td>Click the copy icon to duplicate an item. A new item with the same data will be created, including its linked event, and the form will open for editing before saving &mdash; if a "From" date filter is active, the new item's Order Date/Event Date is pre-filled from it, matching whichever field is selected in "Filter by"</td>
                                        </tr>
                                        <tr>
                                            <th><i class="bi bi-trash text-danger"></i> Delete</th>
                                            <td>Click the trash icon and confirm the deletion</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#itemBulk" aria-expanded="false" aria-controls="itemBulk">
                                    <i class="bi bi-check2-square me-2"></i> Bulk Actions
                                </button>
                            </h3>
                            <div id="itemBulk" class="accordion-collapse collapse" data-bs-parent="#accItems">
                                <div class="accordion-body">
                                    <p>Tick the checkbox on one or more item rows (or the header checkbox to select the whole page) and a bulk action bar appears above the table:</p>
                                    <table class="table table-sm help-table">
                                        <tr>
                                            <th style="width:150px"><i class="bi bi-link-45deg text-primary"></i> Assign to Event</th>
                                            <td>Link every selected item to one named event (see <a href="#events">Event Management</a>)</td>
                                        </tr>
                                        <tr>
                                            <th><i class="bi bi-x-circle text-danger"></i> Unassign</th>
                                            <td>Clear the event link on all selected items, keeping each item's own Event Date</td>
                                        </tr>
                                        <tr>
                                            <th><i class="bi bi-tags text-primary"></i> Change Type</th>
                                            <td>Set the same type on every selected item &mdash; useful for correcting a batch of mis-typed entries in one step</td>
                                        </tr>
                                    </table>
                                    <div class="tip-box">
                                        <i class="bi bi-lightbulb"></i> <strong>Tip:</strong> The Change Type field is a searchable dropdown like the one on the item form, so you can pick an existing type or enter a brand-new name.
                                    </div>
                                    <div class="tip-box mt-2" style="background:#fff7ed;border-left:3px solid #f59e0b">
                                        <i class="bi bi-info-circle"></i> If you change items to a type marked <strong>Exclude from reports</strong> (see <a href="#types">Type Management</a>), those rows leave the list straight away. Numa Log tells you this happened and offers to switch on <strong>Include excluded types</strong>, so a successful change is never mistaken for a failed one.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#itemFilter" aria-expanded="false" aria-controls="itemFilter">
                                    <i class="bi bi-funnel me-2"></i> Filter, Search & Sort
                                </button>
                            </h3>
                            <div id="itemFilter" class="accordion-collapse collapse" data-bs-parent="#accItems">
                                <div class="accordion-body">
                                    <h6>Filters</h6>
                                    <p>On mobile, tap <strong>Filters</strong>, choose your criteria, then tap <strong>Apply filters</strong>. Tap × on a filter chip to remove it.</p>
                                    <table class="table table-sm help-table mb-3">
                                        <tr><th style="width:120px">Idol</th><td>Filter by one or more idols/groups</td></tr>
                                        <tr><th>Type</th><td>Filter by one or more item types</td></tr>
                                        <tr><th>Event</th><td>Filter by one or more events</td></tr>
                                        <tr><th>Filter by</th><td>Choose whether the date range below filters by <strong>Order Date</strong> or <strong>Event Date</strong></td></tr>
                                        <tr><th>From / To</th><td>Filter by date range (on whichever field is selected in "Filter by")</td></tr>
                                        <tr><th>Search</th><td>Search by item title</td></tr>
                                    </table>
                                    <h6>Click a row to filter quickly</h6>
                                    <p>In the item table, click a row's <strong>Order Date</strong> or <strong>Event Date</strong> to instantly set the "From" filter to that date (and switch "Filter by" to match the column you clicked). Click an <strong>Idol</strong>, <strong>Type</strong>, or <strong>Event</strong> badge to add that value to the matching filter &mdash; keep clicking different values on other rows to add more, since these filters accept multiple values.</p>
                                    <h6>Sorting</h6>
                                    <p>On mobile, choose the sort field and direction above the purchase cards.</p>
                                    <p>Click on any column header to sort. Click again to toggle between <i class="bi bi-sort-up"></i> ascending and <i class="bi bi-sort-down"></i> descending order.</p>
                                    <h6>Rows per page</h6>
                                    <p>The bottom-left of the table has a page-size selector (20 default / 50 / 100 / 200).</p>
                                    <h6>Summary Cards</h6>
                                    <p>The top of Items shows four summary values (changes based on active filters):</p>
                                    <ul class="mb-0">
                                        <li><strong>Total Items</strong> &mdash; Number of items</li>
                                        <li><strong>Total Quantity</strong> &mdash; Total quantity</li>
                                        <li><strong>Total Spending</strong> &mdash; Total amount</li>
                                        <li><strong>Avg. per Item</strong> &mdash; Average spend per purchase</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Reports -->
            <section class="card nl-help-article" id="reports" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-pink"><i class="bi bi-bar-chart-line"></i></div>
                        <h2 class="mb-0">Reports</h2>
                    </div>
                    <p class="text-muted">The <strong>Report</strong> page provides analytics across <strong>14 views (tabs)</strong> grouped into dropdowns, with interactive charts &mdash; data-heavy tabs are lazy-loaded the first time they are opened. (Budgets live on the separate <a href="#budget">Budgets</a> page.)</p>

                    <div class="tip-box mb-3">
                        <i class="bi bi-calendar-range"></i> <strong>Date range</strong> &mdash; the "Period" bar above the tabs lets you view <strong>All time</strong>, <strong>Last 12 months</strong>, a <strong>year</strong>, or a <strong>custom range</strong>. Every tab follows it (filtering by order date), and the choice is remembered in your browser.
                        <ul class="small mb-0 mt-1">
                            <li><strong>By Event / Event Summary</strong> filter by <strong>event date</strong> &mdash; events overlapping the range, with all items linked to them, even ones ordered before the range</li>
                            <li><strong>Inactive</strong> uses only the range's <strong>end date</strong>, as an "as of" date</li>
                        </ul>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-grid-1x2 text-primary"></i> Overview</h6>
                                <p class="small text-muted mb-0">Landing tab with KPI cards (total spent, items/qty, avg per month, MoM%), monthly trend chart, Top 5 members, and Type / Company doughnuts</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-calendar3 text-primary"></i> Monthly</h6>
                                <p class="small text-muted mb-2">Bar chart (spending) + line chart (quantity) by month</p>
                                <div class="tip-box mt-auto">
                                    <i class="bi bi-hand-index"></i> <strong>Click on any month bar</strong> to drill down to daily details with type and idol breakdown
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-graph-up-arrow text-primary"></i> Trends</h6>
                                <p class="small text-muted mb-0">Cumulative spending line + month-over-month growth bars (green/red) with a <strong>current-month forecast</strong> projected from spend-to-date</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-calendar-week text-primary"></i> Seasonality</h6>
                                <p class="small text-muted mb-0">Spending by day of week (Mon–Sun) and by month of year &mdash; identifies your busiest buying periods</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-person text-primary"></i> By Member</h6>
                                <p class="small text-muted mb-2">Ranking of idol members by spending</p>
                                <div class="tip-box mt-auto">
                                    <i class="bi bi-hand-index"></i> <strong>Click on a member name</strong> to see type breakdown + monthly chart
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-arrow-left-right text-primary"></i> Compare</h6>
                                <p class="small text-muted mb-0">Pick any two members to compare side by side: summary cards, monthly spending line, and by-type grouped bars</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-people text-primary"></i> By Group</h6>
                                <p class="small text-muted mb-2">Aggregated spending for each group/unit (Primary Memberships only)</p>
                                <div class="tip-box mt-auto">
                                    <i class="bi bi-hand-index"></i> <strong>Click to expand</strong> and see member breakdown
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-diagram-2 text-primary"></i> By Unit</h6>
                                <p class="small text-muted mb-0">Spending rolled up to unit-level entities, including sub-unit / project memberships that By Group omits — useful for groups with nested units</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-building text-primary"></i> By Company</h6>
                                <p class="small text-muted mb-2">Aggregated spending for each company</p>
                                <div class="tip-box mt-auto">
                                    <i class="bi bi-hand-index"></i> <strong>Click to expand</strong> and see groups under the company
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-tags text-primary"></i> By Type</h6>
                                <p class="small text-muted mb-2">Ranking of item types by spending, with item count and quantity</p>
                                <div class="tip-box mt-auto">
                                    <i class="bi bi-hand-index"></i> <strong>Click on a type name</strong> to see the member, group, and company breakdown for that type
                                </div>
                                <div class="tip-box mt-2">
                                    <i class="bi bi-collection"></i> <strong>Combine types</strong> &mdash; tick the checkbox next to two or more types (e.g. Cheki + Pin Cheki) and press <strong>View N types combined</strong> to see combined totals, one row per member, the split per type, and a stacked monthly chart coloured by type
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-calendar-event text-primary"></i> By Event</h6>
                                <p class="small text-muted mb-0">Spending grouped by named events (see <a href="#events">Event Management</a>), linking to a pre-filtered Items list. Items not yet linked to a named event are grouped separately by Event Date below, plus order-to-event <strong>lead-time stats</strong> (avg / min / max days)</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-calendar-range text-primary"></i> Event Summary</h6>
                                <p class="small text-muted mb-0">An event-entity view: each event shows its <strong>start–end date range</strong>, <strong>duration in days</strong>, <strong>Upcoming / Ongoing / Past</strong> status, item count, total spend and <strong>average spend per event-day</strong>, with summary cards (total events, multi-day events, total event-days, upcoming).</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-trophy text-primary"></i> Top Items</h6>
                                <p class="small text-muted mb-0">Top 20 most expensive purchases, top 20 most frequently bought titles, and avg / min / max unit price per type</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="border rounded p-3 h-100">
                                <h6><i class="bi bi-hourglass-split text-primary"></i> Inactive</h6>
                                <p class="small text-muted mb-2">Members with no recent purchases, with a selectable threshold (30 / 90 / 180 / 365 days)</p>
                                <div class="tip-box mt-auto">
                                    <i class="bi bi-hand-index"></i> <strong>Click on a member name</strong> to view their detail
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Budget -->
            <section class="card nl-help-article" id="budget" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-green"><i class="bi bi-piggy-bank"></i></div>
                        <h2 class="mb-0">Budgets</h2>
                    </div>
                    <p class="text-muted">The <strong>Budget</strong> page sets monthly spending limits and tracks spending against them, with colour-coded status bars. It is a <em>visual warning only</em> &mdash; it never blocks adding items.</p>

                    <div class="accordion" id="accBudget">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#budgetManage" aria-expanded="true" aria-controls="budgetManage">
                                    <i class="bi bi-sliders me-2"></i> Set budgets (Manage)
                                </button>
                            </h3>
                            <div id="budgetManage" class="accordion-collapse collapse show" data-bs-parent="#accBudget">
                                <div class="accordion-body">
                                    <p>Define a <strong>recurring default</strong> that applies to every month, scoped one of five ways:</p>
                                    <table class="table table-sm help-table mt-2 mb-2">
                                        <tr><th style="width:140px">Overall</th><td>Total budget per month</td></tr>
                                        <tr><th>By Type</th><td>Budget per item type, e.g. Photocard</td></tr>
                                        <tr><th>By Company</th><td>Budget per company</td></tr>
                                        <tr><th>By Group</th><td>Budget per group / unit</td></tr>
                                        <tr><th>By Member</th><td>Budget per member</td></tr>
                                    </table>
                                    <p class="mb-1">Each budget sets a <strong>limit (฿)</strong> and colour thresholds:</p>
                                    <ul class="mb-0">
                                        <li><span class="badge bg-success">Green</span> below the yellow %</li>
                                        <li><span class="badge bg-warning text-dark">Yellow</span> from the yellow % up to the red %</li>
                                        <li><span class="badge bg-danger">Red</span> at or above the red % (over budget)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#budgetProgress" aria-expanded="false" aria-controls="budgetProgress">
                                    <i class="bi bi-bar-chart-line me-2"></i> Track by month (Progress)
                                </button>
                            </h3>
                            <div id="budgetProgress" class="accordion-collapse collapse" data-bs-parent="#accBudget">
                                <div class="accordion-body">
                                    <p>The <strong>Progress</strong> tab shows a progress bar for every budget in the selected month (spent / limit and remaining).</p>
                                    <ul class="mb-0">
                                        <li>Pick a month with the <strong>Month</strong> selector at the top</li>
                                        <li>Click <i class="bi bi-pencil"></i> to <strong>override the budget for that month only</strong>, leaving the recurring default untouched</li>
                                        <li>Click <i class="bi bi-arrow-counterclockwise"></i> to <strong>reset back to the recurring default</strong></li>
                                        <li><span class="badge bg-light text-secondary border">Default</span> = recurring budget, <span class="badge bg-primary-subtle text-primary border">Custom</span> = month override</li>
                                    </ul>
                                    <div class="tip-box mt-2">
                                        <i class="bi bi-info-circle"></i> Group / Company / Member budgets use the same membership-aware joins as the reports, so the numbers match.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#budgetInsights" aria-expanded="false" aria-controls="budgetInsights">
                                    <i class="bi bi-graph-up-arrow me-2"></i> Insights
                                </button>
                            </h3>
                            <div id="budgetInsights" class="accordion-collapse collapse" data-bs-parent="#accBudget">
                                <div class="accordion-body">
                                    <p>The <strong>Insights</strong> tab analyses spending vs. budget <strong>over time</strong> to answer "how am I doing historically?" (available both on the Budget page and in the report page's Budget tab).</p>
                                    <ul>
                                        <li><strong>Scope selector</strong> &mdash; Overall, or any scope that has a budget. Comparing one scope at a time avoids double-counting nested entities.</li>
                                        <li><strong>Range</strong> &mdash; last 6 / 12 / 24 months (default 12)</li>
                                        <li><strong>KPI cards</strong> &mdash; total &amp; average spend, average budget, average % used, months over budget, and the peak month</li>
                                        <li><strong>Spent vs. budget chart</strong> &mdash; monthly spend bars (green / yellow / red by status) with the limit drawn as a line</li>
                                        <li><strong>% used trend</strong> &mdash; a line with a 100% reference</li>
                                        <li><strong>Recommendations</strong> &mdash; automatic tips: over budget frequently, over last month, projected overspend at the current pace, trending up/down, consistently under budget (suggests a lower limit), or on track</li>
                                    </ul>
                                    <div class="tip-box mb-0">
                                        <i class="bi bi-lightbulb"></i> If the selected scope has spending but no budget yet, you'll be prompted to set one to start tracking.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#budgetMonthly" aria-expanded="false" aria-controls="budgetMonthly">
                                    <i class="bi bi-grid-3x3 me-2"></i> Monthly Grid
                                </button>
                            </h3>
                            <div id="budgetMonthly" class="accordion-collapse collapse" data-bs-parent="#accBudget">
                                <div class="accordion-body">
                                    <p>The <strong>Monthly</strong> tab shows a Scopes × Months grid &mdash; one row per budget scope, a <strong>Default</strong> column, then one column per month of the year. Use the ‹ Year › controls to switch years.</p>
                                    <ul class="mb-0">
                                        <li>Click the <strong>Default</strong> cell to edit the scope's recurring default</li>
                                        <li>Click any month cell to <strong>set/override</strong> that month (prefilled from the existing override, else the default). Overridden months are highlighted, with a one-click reset back to the default</li>
                                        <li>Footer rows total each month: <strong>Overall budget</strong>, <strong>Allocated</strong> to sub-budgets, and <strong>Unallocated</strong> remaining (red when over-allocated)</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Events Management -->
            <section class="card nl-help-article" id="events" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-pink"><i class="bi bi-calendar-event"></i></div>
                        <h2 class="mb-0">Event Management</h2>
                    </div>
                    <p class="text-muted">The <strong>Events</strong> page lets you name real events (concerts, fan meets, fan signs, etc.) and link purchased items to them, instead of just a free-floating event date.</p>

                    <div class="accordion" id="accEvents">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#eventAdd" aria-expanded="true" aria-controls="eventAdd">
                                    <i class="bi bi-plus-circle me-2"></i> Creating an Event
                                </button>
                            </h3>
                            <div id="eventAdd" class="accordion-collapse collapse show" data-bs-parent="#accEvents">
                                <div class="accordion-body">
                                    <p>Click <strong>Add Event</strong> and fill in:</p>
                                    <table class="table table-sm help-table mt-2 mb-0">
                                        <tr><th style="width:140px">Event Name</th><td>e.g. "TWICE 5th World Tour Bangkok" (the same name can be reused on a different date)</td></tr>
                                        <tr><th>Start Date / End Date</th><td>The event's start and end dates &mdash; multi-day events (e.g. a two-day concert) can set an End Date; for a single-day event, <strong>leave End Date empty</strong></td></tr>
                                        <tr><th>Description</th><td>Optional extra details</td></tr>
                                    </table>
                                    <h6 class="mt-3"><i class="bi bi-cloud-download"></i> Import from Idol Track</h6>
                                    <p class="mb-0">Instead of typing, click <strong>Import from Idol Track</strong> to pick an event from the public <a href="https://idoltrack.thaicyberpoint.com" target="_blank" rel="noopener">Idol Track</a> calendar (Thai idol live events). Search by event, venue or artist, and filter by All / Past / Upcoming. Picking an event fills in the <strong>name, start/end dates</strong> and the <strong>venue</strong> as the description &mdash; check them and click Save. Cancelled and postponed events are marked. The event remembers where it came from: the list shows <strong>Already added</strong> for it, and the Events table shows a link back to Idol Track. Click <strong>Unlink</strong> in the form to remove that link. The list is cached for 10 minutes; if Idol Track can't be reached, the last saved copy is shown with a notice. Admins can turn this feature off under <strong>Administration → Settings</strong>. Imported events are kept.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#eventLink" aria-expanded="false" aria-controls="eventLink">
                                    <i class="bi bi-link-45deg me-2"></i> Linking Items to an Event
                                </button>
                            </h3>
                            <div id="eventLink" class="accordion-collapse collapse" data-bs-parent="#accEvents">
                                <div class="accordion-body">
                                    <p>The item add/edit form (Items page) has a searchable <strong>Event</strong> field &mdash; type the event name and pick it from the list. This <strong>auto-fills Event Date</strong> (still editable afterward). Linked items show an event-name badge in the items table.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#eventBulk" aria-expanded="false" aria-controls="eventBulk">
                                    <i class="bi bi-collection me-2"></i> Linking Existing Items in Bulk
                                </button>
                            </h3>
                            <div id="eventBulk" class="accordion-collapse collapse" data-bs-parent="#accEvents">
                                <div class="accordion-body">
                                    <p>For older items that already have an Event Date but aren't linked to a named event yet, there are two ways to catch up:</p>
                                    <ul class="mb-0">
                                        <li><strong>Auto-assign</strong> &mdash; on the Events page, each row shows a button with the count of unlinked items whose date falls <strong>within the event's range</strong> (multi-day events count every day in the span). One click assigns them all.</li>
                                        <li><strong>Manual bulk assign</strong> &mdash; on the Items page, check the boxes (leftmost column) on the items you want, then click <strong>Assign to Event</strong> to pick the target event.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#eventUnassign" aria-expanded="false" aria-controls="eventUnassign">
                                    <i class="bi bi-x-circle me-2"></i> Un-assigning an Event
                                </button>
                            </h3>
                            <div id="eventUnassign" class="accordion-collapse collapse" data-bs-parent="#accEvents">
                                <div class="accordion-body">
                                    <p>Linked the wrong event? You can unlink without deleting anything:</p>
                                    <ul class="mb-0">
                                        <li><strong>Single item</strong> &mdash; open the item for editing and click the <i class="bi bi-x-lg"></i> button next to the Event field to clear it in one click (the item's own Event Date is kept).</li>
                                        <li><strong>In bulk</strong> &mdash; on the Items page, check multiple items, then click <strong>Unassign</strong> in the bulk action bar to clear the event link on all of them at once.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#eventFilter" aria-expanded="false" aria-controls="eventFilter">
                                    <i class="bi bi-funnel me-2"></i> Filtering Items by Event
                                </button>
                            </h3>
                            <div id="eventFilter" class="accordion-collapse collapse" data-bs-parent="#accEvents">
                                <div class="accordion-body">
                                    <p class="mb-0">On the Items page, the <strong>Event</strong> filter lets you select multiple events at once (same style as the Idol/Type filters). Clicking the item count on the Events page also jumps to Items pre-filtered by that event.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#eventTicket" aria-expanded="false" aria-controls="eventTicket">
                                    <i class="bi bi-ticket-perforated me-2"></i> Ticket Detection
                                </button>
                            </h3>
                            <div id="eventTicket" class="accordion-collapse collapse" data-bs-parent="#accEvents">
                                <div class="accordion-body">
                                    <p>Each event row shows a ticket status badge so you can confirm every paid event actually has its ticket purchase logged:</p>
                                    <table class="table table-sm help-table mt-2 mb-2">
                                        <tr><th style="width:160px"><span class="badge bg-success">Ticket recorded</span></th><td>At least one linked item uses a type flagged as a ticket type (see <a href="#types">Type Management</a>)</td></tr>
                                        <tr><th><span class="badge bg-warning text-dark">No ticket</span></th><td>No linked item matches a ticket type yet &mdash; the purchase may be missing from the log</td></tr>
                                        <tr><th><span class="badge bg-secondary">Free entry</span></th><td>The event is marked <strong>Free entry (no ticket required)</strong> in its edit form, so it's excluded from the warning</td></tr>
                                        <tr><th><span class="badge bg-secondary">Did not attend</span></th><td>The event is marked <strong>Did not attend (ordered items only)</strong> in its edit form &mdash; you didn't go, but items were still ordered for it, so it's excluded from the warning too</td></tr>
                                    </table>
                                    <p class="mb-0">This needs at least one type marked <strong>Is Ticket Type</strong> in <a href="#types">Type Management</a> first &mdash; until then, the Events page shows a setup reminder instead of status badges. The sidebar also shows a running count of events still missing a ticket.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="tip-box mb-0">
                        <i class="bi bi-info-circle"></i> Deleting an event only <strong>unlinks</strong> its items (their event_id is cleared) &mdash; it never deletes the items themselves.
                    </div>
                </div>
            </section>

            <!-- Idol Management -->
            <section class="card nl-help-article" id="idols" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-blue"><i class="bi bi-people"></i></div>
                        <h2 class="mb-0">Idol Management</h2>
                    </div>
                    <p class="text-muted">Manage the hierarchical structure of idols &mdash; since v1.5 the system tracks group moves and supports duplicate names.</p>

                    <h6>Hierarchy Structure</h6>
                    <div class="border rounded p-3 mb-3" style="background:#f9fafb; font-family: monospace; font-size:13px;">
                        <i class="bi bi-building"></i> <strong>Company</strong><br>
                        <span class="ms-3"><i class="bi bi-people"></i> <strong>Group / Unit</strong></span><br>
                        <span class="ms-5"><i class="bi bi-person"></i> <strong>Member</strong> &mdash; linked to groups via <strong>Memberships</strong> (time-bounded)</span>
                    </div>

                    <div class="accordion" id="accIdols">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#idolAdd" aria-expanded="true" aria-controls="idolAdd">
                                    <i class="bi bi-plus-circle me-2"></i> Add / Edit Entity
                                </button>
                            </h3>
                            <div id="idolAdd" class="accordion-collapse collapse show" data-bs-parent="#accIdols">
                                <div class="accordion-body">
                                    <ol>
                                        <li>Click <span class="shortcut-key">Add Entity</span></li>
                                        <li>Enter <strong>Name</strong>, select <strong>Category</strong> (company / group / unit / member)</li>
                                        <li>Select <strong>Parent</strong> (the default group for a member)</li>
                                        <li><strong>Display Hint</strong> (optional) &mdash; a short label like <code>ITZY</code> or <code>AKB48 Team A</code> to disambiguate same-name members</li>
                                        <li>Click <strong>Save</strong> &mdash; for member entities a default primary membership is created automatically from the parent</li>
                                    </ol>
                                    <div class="tip-box">
                                        <i class="bi bi-lightbulb"></i> <strong>Tip:</strong> If you enter a name that already exists for another member, the form warns you and auto-fills the Display Hint from the parent group (you can edit it).
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#idolMembership" aria-expanded="false" aria-controls="idolMembership">
                                    <i class="bi bi-arrow-left-right me-2"></i> Membership &mdash; group moves &amp; affiliation history
                                </button>
                            </h3>
                            <div id="idolMembership" class="accordion-collapse collapse" data-bs-parent="#accIdols">
                                <div class="accordion-body">
                                    <p>Since v1.5 every member stores its <strong>affiliation history</strong> as time-bounded periods (start_date &rarr; end_date). By-Group reports automatically attribute each item to the correct group based on its <code>order_date</code>.</p>

                                    <h6 class="mt-3">View and manage memberships</h6>
                                    <ol>
                                        <li>Open <strong>Idols</strong> and click the <i class="bi bi-pencil"></i> edit icon on the member</li>
                                        <li>Scroll down to the <strong>Memberships</strong> section in the form &mdash; it lists each period (Group, date range, primary/sub-unit)</li>
                                    </ol>

                                    <h6>Move to a new group (one-click)</h6>
                                    <ol>
                                        <li>Click <span class="shortcut-key">Move to new group</span></li>
                                        <li>Pick the new group and enter the <em>Move date</em></li>
                                        <li>Click <strong>Save</strong> &mdash; the current open membership is closed on <em>Move date &minus; 1</em> and a new one is opened on Move date</li>
                                    </ol>

                                    <h6>Add a custom membership</h6>
                                    <ul>
                                        <li>Click <span class="shortcut-key">Add membership</span> to add a parallel membership (e.g. sub-unit, project group)</li>
                                        <li><strong>Primary</strong> (checked) = main group, counted in By-Group / By-Company reports &mdash; only one primary membership may be active at a time</li>
                                        <li><strong>Sub-unit</strong> (unchecked) = visible only in the group drill-down (not double-counted in totals)</li>
                                    </ul>
                                    <div class="tip-box">
                                        <i class="bi bi-info-circle"></i> <strong>Overlap warning:</strong> If two primary periods overlap, the save still succeeds but a warning is surfaced so you can fix it later.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#idolDuplicate" aria-expanded="false" aria-controls="idolDuplicate">
                                    <i class="bi bi-people-fill me-2"></i> Duplicate names / Display Hint
                                </button>
                            </h3>
                            <div id="idolDuplicate" class="accordion-collapse collapse" data-bs-parent="#accIdols">
                                <div class="accordion-body">
                                    <p>v1.5 allows multiple members to share a name (e.g. "Yuna" in ITZY and AKB48). The UI distinguishes them via <strong>Display Hint</strong>; under the hood items are linked by <strong>idol_id</strong>.</p>

                                    <h6>Adding an item with an ambiguous idol name</h6>
                                    <ul>
                                        <li>If the typed name matches multiple members, the form surfaces candidate buttons such as <code>Yuna [ITZY]</code> or <code>Yuna [AKB48]</code></li>
                                        <li>Click the correct candidate &mdash; the form retries the save with the right entity automatically</li>
                                    </ul>

                                    <h6>Ambiguous Mappings (queue)</h6>
                                    <p>Items imported earlier with ambiguous names appear in the <strong>Ambiguous Mappings panel</strong> on the Idols page (right side), and a banner is shown on the Items page.</p>
                                    <ol>
                                        <li>Click <span class="shortcut-key">Resolve Conflicts</span></li>
                                        <li>The modal lists every ambiguous name with its candidates</li>
                                        <li>Click the desired candidate to bulk-remap all items with that name to the chosen entity</li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#idolUnmapped" aria-expanded="false" aria-controls="idolUnmapped">
                                    <i class="bi bi-question-circle me-2"></i> Unmapped Names &amp; Tree Stats
                                </button>
                            </h3>
                            <div id="idolUnmapped" class="accordion-collapse collapse" data-bs-parent="#accIdols">
                                <div class="accordion-body">
                                    <h6>Unmapped Names</h6>
                                    <p>The system detects idol names in items that have no entity yet and lists them with a <strong>Quick Add</strong> button. After you create the entity, items whose name uniquely matches are <em>auto-backfilled</em> with the new <code>idol_id</code>.</p>
                                    <h6>Tree Stats</h6>
                                    <ul class="mb-0">
                                        <li>Each entity shows <strong>item count</strong> and <strong>total spending</strong></li>
                                        <li>Members with more than one membership row get an <i class="bi bi-arrow-left-right text-info"></i> icon next to the name</li>
                                        <li>Members with a Display Hint render as <code>Name [hint]</code> in the tree</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Type Management -->
            <section class="card nl-help-article" id="types" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-amber"><i class="bi bi-tags"></i></div>
                        <h2 class="mb-0">Type Management</h2>
                    </div>
                    <p class="text-muted">Manage item type categories (e.g., Photocard, T-Shirt, Lightstick)</p>

                    <ol>
                        <li>Click the <span class="shortcut-key">Add Type</span> button</li>
                        <li>Enter <strong>Name</strong>, <strong>Description</strong>, and <strong>Sort Order</strong></li>
                        <li>Check <strong>Is Ticket Type</strong> if items of this type represent an event admission ticket</li>
                        <li>Check <strong>Exclude from reports</strong> if this type shouldn't count toward your normal totals</li>
                        <li>Click <strong>Save</strong></li>
                    </ol>

                    <p class="small text-muted mb-2">Each type shows statistics: row count, quantity, and total spending. The system also has an <strong>Unmapped Names</strong> feature to detect type names that haven't been added yet.</p>
                    <p class="small text-muted mb-2"><strong>Is Ticket Type</strong> feeds the <a href="#events">Events</a> page's ticket-detection badges &mdash; you can flag more than one type name (e.g. "Ticket" and "VIP Ticket") if tickets are logged under different names.</p>

                    <h6 class="mt-3">Exclude from reports</h6>
                    <p class="small text-muted mb-2">For spending you want on record but not mixed in with your merch &mdash; travel to events, gifts bought for other people, items bought to resell. Items of a flagged type are left out of the dashboard KPIs, all report tabs, budgets, the item list and Excel exports.</p>
                    <p class="small text-muted mb-2"><strong>Nothing is deleted or hidden silently.</strong> The excluded amount is always shown &mdash; in the Types summary panel here, as an &ldquo;excl. &#3647;X&rdquo; note under the dashboard's total, and as a banner on the Reports and Items pages. Every page has an <strong>Include excluded types</strong> toggle that brings them back, and the setting is shared across pages. On the Items page you can also just filter by that type to see them regardless of the toggle.</p>
                    <p class="small text-muted mb-2">Two exceptions worth knowing: a <a href="#budget">budget</a> pointed directly at an excluded type still counts its spending in full (you targeted it deliberately), and the <a href="#events">Events</a> page still counts every item for ticket detection &mdash; otherwise a ticket bought for a friend would trigger a false &ldquo;No ticket&rdquo; warning.</p>
                    <p class="small text-muted mb-2"><strong>If you rename a type</strong>, existing items keep the old name and stop being excluded &mdash; their spending reappears in every total. Numa Log detects this on save and offers to update the affected items for you; accept it unless you meant to split the type.</p>

                    <h3 class="h6 mt-3">Item Presets</h3>
                    <p class="small text-muted mb-2">For things you buy again and again at the same price, such as <strong>Cheki &#3647;300</strong>, <strong>Deco Cheki</strong> (type Pin Cheki, &#3647;500) or <strong>Poster A4 &#3647;350</strong>. Open the <a href="presets.php">Item Presets</a> menu to add a button label, type, price and optional title. Select <strong>Clone</strong> to copy a preset into an editable form before saving it separately.</p>
                    <p class="small text-muted mb-2">The <strong>Add Item</strong> and <strong>Clone</strong> forms have a <strong>Preset</strong> dropdown at the top. Choosing one fills in the type and price. The title is filled in only if the Title field is still empty. <strong>The price stays editable</strong>: it is selected so you can type over it, and a &ldquo;Changed from preset&rdquo; note appears when it differs. Presets are not shown when editing an existing item.</p>
                    <p class="small text-muted mb-2">Items are <strong>not linked</strong> to presets, so you can change or delete a preset later without changing saved items or past reports.</p>
                    <h6 class="mt-2">Members by Type</h6>
                    <p class="small text-muted mb-0">The bottom of the Types page includes a <strong>Members by Type</strong> accordion showing which members, groups, and companies purchased each type, along with item count, quantity, and total spending statistics.</p>
                </div>
            </section>

            <!-- User Management -->
            <section class="card nl-help-article" id="users" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-green"><i class="bi bi-person-gear"></i></div>
                        <h2 class="mb-0">User Management</h2>
                    </div>
                    <p class="text-muted"><span class="badge bg-danger">Admin Only</span> Manage user accounts, except changing own password (available to all roles)</p>

                    <h6>Create New User</h6>
                    <ol>
                        <li>Click the <span class="shortcut-key">Add User</span> button</li>
                        <li>Enter Username, Password, and Display Name</li>
                        <li>Select Role: <code>admin</code> (full access) or <code>user</code> (general use)</li>
                        <li>Click <strong>Save</strong></li>
                    </ol>

                    <h6>Change Password</h6>
                    <p class="small text-muted mb-0">All users can change their own password by clicking <strong>Change Password</strong> on the Users page.</p>
                </div>
            </section>

            <!-- Backup & Restore -->
            <section class="card nl-help-article" id="backup" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-cyan"><i class="bi bi-database"></i></div>
                        <h2 class="mb-0">Backup & Restore</h2>
                    </div>
                    <p class="text-muted"><span class="badge bg-danger">Admin Only</span> Create database snapshots for backup or restoration.</p>

                    <table class="table table-sm help-table">
                        <tr>
                            <th style="width:160px"><i class="bi bi-plus-circle text-success"></i> Create Backup</th>
                            <td>Create a new backup with an optional label name</td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-arrow-counterclockwise text-primary"></i> Restore</th>
                            <td>Restore data from a selected backup</td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-download text-info"></i> Download</th>
                            <td>Download a backup file to your computer</td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-upload text-warning"></i> Upload</th>
                            <td>Upload a previously downloaded backup file back to the system</td>
                        </tr>
                        <tr>
                            <th><i class="bi bi-trash text-danger"></i> Delete</th>
                            <td>Remove unwanted backups</td>
                        </tr>
                    </table>
                    <div class="tip-box">
                        <i class="bi bi-shield-check"></i> <strong>Auto-backup:</strong> The system automatically creates a backup before every Restore to prevent data loss.
                    </div>
                </div>
            </section>

            <!-- Excel Import -->
            <section class="card nl-help-article" id="import" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-green"><i class="bi bi-file-earmark-excel"></i></div>
                        <h2 class="mb-0">Excel Import</h2>
                    </div>
                    <p class="text-muted"><span class="badge bg-danger">Admin Only</span> Import data from <code>.xlsx</code> files</p>

                    <?php if (!ALLOW_IMPORT): ?>
                    <div class="warning-box">
                        <i class="bi bi-exclamation-triangle"></i> <strong>Disabled:</strong> This feature is currently disabled. Enable it by setting <code>ALLOW_IMPORT = true</code> in <code>config.php</code>
                    </div>
                    <?php endif; ?>

                    <h6>How to Use</h6>
                    <ol>
                        <li>Prepare an <code>.xlsx</code> file with columns: Order Date, Event Date, Title, Idol, Type, Price per Qty, Qty</li>
                        <li>Click the <span class="shortcut-key">Import Excel</span> button on the Items page</li>
                        <li>Select the file and confirm the import</li>
                    </ol>
                    <div class="warning-box">
                        <i class="bi bi-exclamation-triangle"></i> <strong>Warning:</strong> Importing will <strong>delete all existing data</strong> before importing new data. Always create a backup first!
                    </div>
                </div>
            </section>

            <!-- Role Permissions -->
            <section class="card nl-help-article" id="roles" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-red"><i class="bi bi-shield-lock"></i></div>
                        <h2 class="mb-0">Permissions</h2>
                    </div>
                    <p class="text-muted">The system has 2 permission levels</p>
                    <table class="table table-sm help-table table-bordered">
                        <thead>
                            <tr><th>Feature</th><th class="text-center" style="width:80px">Admin</th><th class="text-center" style="width:80px">User</th></tr>
                        </thead>
                        <tbody>
                            <tr><td>View / Add / Edit / Delete items</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td></tr>
                            <tr><td>View reports</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td></tr>
                            <tr><td>Manage idols</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td></tr>
                            <tr><td>Manage types</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td></tr>
                            <tr><td>Change own password</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td></tr>
                            <tr><td>Import Excel</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-danger"><i class="bi bi-x-lg"></i></td></tr>
                            <tr><td>Backup / Restore</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-danger"><i class="bi bi-x-lg"></i></td></tr>
                            <tr><td>Manage users</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-danger"><i class="bi bi-x-lg"></i></td></tr>
                            <tr><td>Re-seed idol data</td><td class="text-center text-success"><i class="bi bi-check-lg"></i></td><td class="text-center text-danger"><i class="bi bi-x-lg"></i></td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- FAQ -->
            <section class="card nl-help-article" id="faq" tabindex="-1">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="feature-icon feature-icon-amber"><i class="bi bi-chat-dots"></i></div>
                        <h2 class="mb-0">FAQ</h2>
                    </div>

                    <div class="accordion" id="accFaq">
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="false" aria-controls="faq1">
                                    I forgot the admin password. What should I do?
                                </button>
                            </h3>
                            <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <p class="mb-1">If using Docker, delete the database and restart:</p>
                                    <code>docker compose down -v && docker compose up -d</code>
                                    <p class="mt-2 mb-1">If using Manual setup, delete the <code>database.sqlite</code> file and reload the page.</p>
                                    <div class="warning-box">
                                        <i class="bi bi-exclamation-triangle"></i> This will delete all data. Make sure to back up first.
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                    What are Unmapped Names?
                                </button>
                            </h3>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <p class="mb-0">When you record items with idol or type names that haven't been created in the Idols/Types pages, the system shows them as "Unmapped Names" with a Quick Add button. Mapping these names enables accurate reporting in the By Group / By Company views.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqSync" aria-expanded="false" aria-controls="faqSync">
                                    I added an idol/type/event in another tab &mdash; why doesn't the Items page show it?
                                </button>
                            </h3>
                            <div id="faqSync" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <p class="mb-0">As of v1.9.12 you no longer need to reload. When you add/edit/delete an <strong>idol</strong> (Idols page), a <strong>type</strong> (Types page) or an <strong>event</strong> (Events page) in another tab, the dropdowns and filters on the <strong>Items</strong> page update automatically &mdash; instantly if both tabs are open side by side, or at the latest when you switch back to the Items tab. Any filters you have selected are kept.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqMove" aria-expanded="false" aria-controls="faqMove">
                                    A member moved groups &mdash; how do I keep old/new purchases attributed to the right group?
                                </button>
                            </h3>
                            <div id="faqMove" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <ol class="mb-2">
                                        <li>Go to <strong>Idols</strong> and click <i class="bi bi-pencil"></i> on the member who moved</li>
                                        <li>Scroll to the <strong>Memberships</strong> section and click <span class="shortcut-key">Move to new group</span></li>
                                        <li>Pick the new group, enter the Move date, and click Save</li>
                                    </ol>
                                    <p class="mb-0">The current membership is closed on <em>Move date &minus; 1</em> and a new one opens on Move date. Reports compare each item's <code>order_date</code> against the membership timeline to attribute it to the correct group &mdash; <strong>no need to edit old items manually</strong>.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqDuplicate" aria-expanded="false" aria-controls="faqDuplicate">
                                    Two different members share the same name &mdash; how do I tell them apart?
                                </button>
                            </h3>
                            <div id="faqDuplicate" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <p>v1.5 supports duplicate names. Use the <strong>Display Hint</strong> field to distinguish them in the UI:</p>
                                    <ol>
                                        <li>Add both members normally with their real name (e.g. two "Yuna" entities)</li>
                                        <li>Fill the <strong>Display Hint</strong> for each, e.g. <code>ITZY</code> and <code>AKB48</code></li>
                                        <li>The tree view will render them as <code>Yuna [ITZY]</code> and <code>Yuna [AKB48]</code></li>
                                        <li>When adding an item with an ambiguous name the form asks you to pick the correct member</li>
                                    </ol>
                                    <p class="mb-0">Any pre-existing items with ambiguous names land in the <strong>Ambiguous Mappings panel</strong> on the Idols page (with a banner on the Items page). Click <span class="shortcut-key">Resolve Conflicts</span> to bulk-remap them.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                    Where is the data stored?
                                </button>
                            </h3>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <table class="table table-sm help-table mb-0">
                                        <tr><th style="width:100px">Docker</th><td>Data is stored in a Docker volume named <code>app-data</code> at <code>data/database.sqlite</code></td></tr>
                                        <tr><th>Manual</th><td>Data is stored in <code>database.sqlite</code> at the project root</td></tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                    Can I disable the login system?
                                </button>
                            </h3>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <p class="mb-1">Yes, suitable for personal use. Edit <code>config.php</code>:</p>
                                    <code>define('AUTH_ENABLED', false);</code>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                                    By Group / By Company reports show no data?
                                </button>
                            </h3>
                            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <p class="mb-0">You need to set up the hierarchy structure on the <strong>Idols</strong> page first. Add Company, Group/Unit, and Member entities with correct Parent assignments. Member names must match the Idol names used in your items.</p>
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item">
                            <h3 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6" aria-expanded="false" aria-controls="faq6">
                                    How do I migrate data to another machine?
                                </button>
                            </h3>
                            <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#accFaq">
                                <div class="accordion-body">
                                    <ol class="mb-0">
                                        <li>Create a Backup on the Backup page, then <strong>Download</strong> the file</li>
                                        <li>Install Numa Log on the new machine</li>
                                        <li>Go to the Backup page and <strong>Upload</strong> the backup file</li>
                                        <li>Click <strong>Restore</strong> to restore the data</li>
                                    </ol>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <p class="nl-help-footer">Numa Log v<?= APP_VERSION ?> <a href="#help-top">Back to top</a></p>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/help.js?v=<?= APP_VERSION ?>.layout2" defer></script>
</body>
</html>
