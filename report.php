<?php require __DIR__ . '/config.php'; requireAuth(); ?>
<!DOCTYPE html>
<html lang="<?= currentLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title><?= t('nav.report') ?> - Numa Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <style>
        :root { --primary: #7c3aed; --primary-hover: #6d28d9; }
        body { background: #f3f4f6; font-size: 14px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-hover); border-color: var(--primary-hover); }
        .card { border: none; box-shadow: 0 1px 3px rgba(0,0,0,.1); }
        .nav-pills .nav-link.active { background: var(--primary); }
        .nav-pills .nav-link { color: var(--primary); }
        .table th { background: #f9fafb; white-space: nowrap; }
        .table td { vertical-align: middle; }
        .rank-1 { color: #eab308; font-weight: 700; }
        .rank-2 { color: #9ca3af; font-weight: 700; }
        .rank-3 { color: #b45309; font-weight: 700; }
        .chart-container { position: relative; height: 400px; }
        .table-scroll { max-height: 500px; overflow-y: auto; overflow-x: auto; -webkit-overflow-scrolling: touch; }
        /* Mobile */
        @media (max-width: 767.98px) { .chart-container { height: 250px; } }
        @media (max-width: 575.98px) {
            input[type="text"], input[type="date"], input[type="password"],
            select, textarea { font-size: 16px !important; }
            .container-fluid { padding-left: .75rem; padding-right: .75rem; }
            .nav-pills .nav-link { padding: .375rem .5rem; font-size: 13px; }
        }
        .progress-bar-custom { height: 6px; border-radius: 3px; background: #e5e7eb; }
        .progress-bar-custom .fill { height: 100%; border-radius: 3px; background: linear-gradient(90deg, var(--primary), #a78bfa); }
        .badge-type { background: #fce7f3; color: #9d174d; }
        .badge-company { background: #dc2626; color: white; }
        .badge-group { background: #7c3aed; color: white; }
        .badge-unit { background: #0891b2; color: white; }
        .badge-solo { background: #f59e0b; color: white; }
    </style>
    <link rel="stylesheet" href="assets/ui.css?v=<?= APP_VERSION ?>.layout4">
    <script src="assets/responsive-ui.js?v=<?= APP_VERSION ?>.layout2" defer></script>
</head>
<body class="nl-redesign nl-report">

<?php $navActive = 'report'; $navIcon = 'bi-bar-chart-line'; $navTitle = t('nav.report'); require __DIR__ . '/navbar.php'; ?>

<main class="container-fluid nl-main nl-workspace py-3 py-lg-4">
    <h1 class="nl-heading mb-3"><?= t('nav.report') ?></h1>
    <!-- Excluded-types banner (v12). Applies to every tab, so it sits above the nav. -->
    <div id="excludedBanner" class="alert alert-secondary d-none justify-content-between align-items-center py-2 mb-3">
        <span class="small"><i class="bi bi-eye-slash"></i> <span id="excludedBannerText"></span></span>
        <div class="form-check form-switch mb-0">
            <input class="form-check-input" type="checkbox" id="chkIncludeExcluded">
            <label class="form-check-label small" for="chkIncludeExcluded"><?= t('excluded.toggle') ?></label>
        </div>
    </div>

    <!-- Date range — applies to every tab (sent as date_from/date_to by rq()) -->
    <div class="card p-3 mb-3 d-flex flex-row flex-wrap align-items-center gap-2" id="rangeBar">
        <i class="bi bi-calendar-range text-muted ms-1"></i>
        <label class="small text-muted mb-0" for="rangeSelect"><?= t('dashboard.period') ?></label>
        <select class="form-select form-select-sm w-auto" id="rangeSelect">
            <option value="all"><?= t('dashboard.period_all') ?></option>
            <option value="last12"><?= t('dashboard.period_last12') ?></option>
            <option value="custom" id="rangeCustomOpt"><?= t('report.range_custom') ?></option>
        </select>
        <div id="rangeCustom" class="d-none align-items-center gap-1">
            <input type="date" class="form-control form-control-sm w-auto" id="rangeFrom" aria-label="<?= t('items.from') ?>">
            <span class="text-muted">–</span>
            <input type="date" class="form-control form-control-sm w-auto" id="rangeTo" aria-label="<?= t('items.to') ?>">
        </div>
        <span class="small text-muted ms-auto me-1" id="rangeLabel"></span>
    </div>

    <!-- Tab Navigation — 14 tabs grouped into dropdowns to stay compact -->
    <div class="nl-tab-picker" data-tab-list="reportTabs" hidden>
        <label for="reportView"><?= t('nav.report') ?></label>
        <select class="form-select" id="reportView"></select>
    </div>
    <ul class="nav nav-pills mb-3 gap-1" id="reportTabs" role="tablist">
        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabOverview">
                <i class="bi bi-grid-1x2"></i> <?= t('report.tab_overview') ?>
            </button>
        </li>

        <!-- Over Time -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button">
                <i class="bi bi-calendar3"></i> <?= t('report.group_time') ?>
            </a>
            <ul class="dropdown-menu">
                <li><button class="dropdown-item" data-bs-toggle="pill" data-bs-target="#tabMonthly"><i class="bi bi-calendar3 me-1"></i> <?= t('report.tab_monthly') ?></button></li>
                <li><button class="dropdown-item" data-bs-toggle="pill" data-bs-target="#tabTrends"><i class="bi bi-graph-up-arrow me-1"></i> <?= t('report.tab_trends') ?></button></li>
                <li><button class="dropdown-item" data-bs-toggle="pill" data-bs-target="#tabSeasonality"><i class="bi bi-calendar-week me-1"></i> <?= t('report.tab_seasonality') ?></button></li>
            </ul>
        </li>

        <!-- Breakdown -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button">
                <i class="bi bi-diagram-3"></i> <?= t('report.group_breakdown') ?>
            </a>
            <ul class="dropdown-menu">
                <li><button class="dropdown-item" data-bs-toggle="pill" data-bs-target="#tabIdol"><i class="bi bi-person-hearts me-1"></i> <?= t('report.tab_member') ?></button></li>
                <li><button class="dropdown-item" data-bs-toggle="pill" data-bs-target="#tabCompare"><i class="bi bi-arrow-left-right me-1"></i> <?= t('report.tab_compare') ?></button></li>
                <li><button class="dropdown-item" data-bs-toggle="pill" data-bs-target="#tabGroup"><i class="bi bi-diagram-3 me-1"></i> <?= t('report.tab_group') ?></button></li>
                <li><button class="dropdown-item" data-bs-toggle="pill" data-bs-target="#tabUnit"><i class="bi bi-diagram-2 me-1"></i> <?= t('report.tab_unit') ?></button></li>
                <li><button class="dropdown-item" data-bs-toggle="pill" data-bs-target="#tabCompany"><i class="bi bi-building me-1"></i> <?= t('report.tab_company') ?></button></li>
                <li><button class="dropdown-item" data-bs-toggle="pill" data-bs-target="#tabType"><i class="bi bi-tags me-1"></i> <?= t('report.tab_type') ?></button></li>
            </ul>
        </li>

        <!-- More -->
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown" href="#" role="button">
                <i class="bi bi-three-dots"></i> <?= t('report.group_more') ?>
            </a>
            <ul class="dropdown-menu">
                <li><button class="dropdown-item" data-bs-toggle="pill" data-bs-target="#tabEvent"><i class="bi bi-calendar-event me-1"></i> <?= t('report.tab_event') ?></button></li>
                <li><button class="dropdown-item" data-bs-toggle="pill" data-bs-target="#tabEventSummary"><i class="bi bi-calendar-range me-1"></i> <?= t('report.tab_event_summary') ?></button></li>
                <li><button class="dropdown-item" data-bs-toggle="pill" data-bs-target="#tabTopItems"><i class="bi bi-trophy me-1"></i> <?= t('report.tab_top') ?></button></li>
                <li><button class="dropdown-item" data-bs-toggle="pill" data-bs-target="#tabInactive"><i class="bi bi-hourglass-split me-1"></i> <?= t('report.tab_inactive') ?></button></li>
            </ul>
        </li>
    </ul>

    <div class="tab-content">
        <!-- Overview Tab -->
        <div class="tab-pane fade show active" id="tabOverview">
            <!-- KPI cards -->
            <div class="row g-3 mb-3" id="ovKpis">
                <div class="col-6 col-lg-3">
                    <div class="card p-3" style="background:#f5f3ff">
                        <div class="small text-muted"><i class="bi bi-cash-stack" aria-hidden="true"></i> <?= t('dashboard.kpi_total_spent') ?></div>
                        <div class="fs-4 fw-bold" style="color:var(--primary)" id="ovSpent">฿0</div>
                        <div class="small text-muted" id="ovSpentSub">&nbsp;</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card p-3" style="background:#fdf2f8">
                        <div class="small text-muted"><i class="bi bi-box-seam"></i> Total Items</div>
                        <div class="fs-4 fw-bold" style="color:#ec4899" id="ovItems">0</div>
                        <div class="small text-muted" id="ovItemsSub">&nbsp;</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card p-3" style="background:#f0fdf4">
                        <div class="small text-muted"><i class="bi bi-calendar-month"></i> Avg / Month</div>
                        <div class="fs-4 fw-bold" style="color:#16a34a" id="ovAvgMonth">฿0</div>
                        <div class="small text-muted" id="ovAvgMonthSub">&nbsp;</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card p-3" style="background:#fffbeb">
                        <div class="small text-muted"><i class="bi bi-graph-up"></i> Latest Month (MoM)</div>
                        <div class="fs-4 fw-bold" style="color:#d97706" id="ovMom">฿0</div>
                        <div class="small text-muted" id="ovMomSub">&nbsp;</div>
                    </div>
                </div>
            </div>
            <details class="nl-top-panel" open>
                <summary><?= t('report.ov_top5') ?> · <?= t('report.ov_highlights') ?></summary>
                <div class="nl-top-panel-grid">
                    <div class="card mb-3">
                        <div class="card-header py-2"><strong><?= t('report.ov_top5') ?></strong></div>
                        <ul class="list-group list-group-flush" id="ovTopMembers"></ul>
                    </div>
                    <div class="card">
                        <div class="card-header py-2"><strong><?= t('report.ov_highlights') ?></strong></div>
                        <ul class="list-group list-group-flush" id="ovHighlights"></ul>
                    </div>
                </div>
            </details>
            <div class="card p-3 mb-3">
                <h6 class="card-title mb-3"><?= t('report.ov_monthly_trend') ?></h6>
                <div class="chart-container"><canvas id="chartOvMonthly"></canvas></div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-lg-6">
                    <div class="card p-3">
                        <h6 class="card-title mb-3"><?= t('report.by_type') ?></h6>
                        <div class="chart-container" style="height:300px"><canvas id="chartOvType"></canvas></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card p-3">
                        <h6 class="card-title mb-3"><?= t('report.by_company') ?></h6>
                        <div class="chart-container" style="height:300px"><canvas id="chartOvCompany"></canvas></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Monthly Tab -->
        <div class="tab-pane fade" id="tabMonthly">
            <!-- Monthly overview -->
            <div id="monthlyMainView">
                <details class="nl-top-panel" open>
                    <summary><?= t('report.monthly_breakdown') ?></summary>
                    <div class="nl-top-panel-grid">
                        <div class="card">
                            <div class="card-header py-2"><strong><?= t('report.monthly_breakdown') ?></strong> <span class="text-muted small"><?= t('report.click_view_daily') ?></span></div>
                            <div class="table-scroll" tabindex="0">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th><?= t('common.month') ?></th>
                                            <th class="text-end"><?= t('common.items') ?></th>
                                            <th class="text-end"><?= t('common.qty') ?></th>
                                            <th class="text-end"><?= t('common.total_baht') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableMonthly"></tbody>
                                    <tfoot id="footMonthly" class="table-light fw-bold"></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </details>
                <div class="card p-3 mb-3">
                    <h6 class="card-title mb-3"><?= t('report.monthly_spending') ?></h6>
                    <div class="chart-container">
                        <canvas id="chartMonthly"></canvas>
                    </div>
                </div>
            </div>
            <!-- Daily detail view -->
            <div id="dailyDetailView" style="display:none">
                <div class="mb-3 d-flex align-items-center gap-2">
                    <button class="btn btn-outline-secondary btn-sm" onclick="hideDailyDetail()">
                        <i class="bi bi-arrow-left"></i> <?= t('report.back_monthly') ?>
                    </button>
                    <select class="form-select form-select-sm" style="width:auto" id="dailyMonthSelect" onchange="loadDaily(this.value)"></select>
                    <span class="fw-bold fs-5" id="dailyMonthLabel"></span>
                </div>
                <!-- Summary cards -->
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <div class="card p-3 text-center" style="background:#f5f3ff">
                            <div class="small text-muted"><?= t('report.active_days') ?></div>
                            <div class="fs-4 fw-bold" style="color:var(--primary)" id="dailyDays">0</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-3 text-center" style="background:#fdf2f8">
                            <div class="small text-muted"><?= t('report.total_items') ?></div>
                            <div class="fs-4 fw-bold" style="color:#ec4899" id="dailyItems">0</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-3 text-center" style="background:#f0fdf4">
                            <div class="small text-muted"><?= t('report.total_qty') ?></div>
                            <div class="fs-4 fw-bold" style="color:#16a34a" id="dailyQty">0</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-3 text-center" style="background:#fffbeb">
                            <div class="small text-muted"><?= t('report.total_spent') ?></div>
                            <div class="fs-4 fw-bold" style="color:#d97706" id="dailySpent">฿0</div>
                        </div>
                    </div>
                </div>
                <details class="nl-top-panel" open>
                    <summary><?= t('report.daily_breakdown') ?></summary>
                    <div class="nl-top-panel-grid">
                        <div class="card">
                            <div class="card-header py-2"><strong><?= t('report.daily_breakdown') ?></strong></div>
                            <div class="table-scroll" tabindex="0">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th><?= t('common.date') ?></th>
                                            <th class="text-end"><?= t('common.items') ?></th>
                                            <th class="text-end"><?= t('common.qty') ?></th>
                                            <th class="text-end"><?= t('common.total_baht') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableDaily"></tbody>
                                    <tfoot id="footDaily" class="table-light fw-bold"></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </details>
                <div class="card p-3 mb-3">
                    <h6 class="card-title mb-3"><?= t('report.daily_spending') ?></h6>
                    <div class="chart-container">
                        <canvas id="chartDaily"></canvas>
                    </div>
                </div>
                <!-- Type & Idol Breakdown for selected month -->
                <div class="row g-3 mt-2">
                    <div class="col-lg-6">
                        <div class="card p-3">
                            <h6 class="card-title mb-3"><?= t('report.top10_type') ?></h6>
                            <div class="chart-container" style="height:280px">
                                <canvas id="chartDailyType"></canvas>
                            </div>
                        </div>
                        <div class="card mt-3">
                            <div class="card-header py-2"><strong><?= t('report.type_breakdown') ?></strong></div>
                            <div class="table-scroll" tabindex="0" style="max-height:300px">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width:40px">#</th>
                                            <th><?= t('common.type') ?></th>
                                            <th class="text-end"><?= t('common.items') ?></th>
                                            <th class="text-end"><?= t('common.qty') ?></th>
                                            <th class="text-end"><?= t('common.total_baht') ?></th>
                                            <th style="width:100px"><?= t('common.share') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableDailyType"></tbody>
                                    <tfoot id="footDailyType" class="table-light fw-bold"></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card p-3">
                            <h6 class="card-title mb-3"><?= t('report.top10_idol') ?></h6>
                            <div class="chart-container" style="height:280px">
                                <canvas id="chartDailyIdol"></canvas>
                            </div>
                        </div>
                        <div class="card mt-3">
                            <div class="card-header py-2"><strong><?= t('report.idol_breakdown') ?></strong></div>
                            <div class="table-scroll" tabindex="0" style="max-height:300px">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width:40px">#</th>
                                            <th><?= t('common.idol') ?></th>
                                            <th class="text-end"><?= t('common.items') ?></th>
                                            <th class="text-end"><?= t('common.qty') ?></th>
                                            <th class="text-end"><?= t('common.total_baht') ?></th>
                                            <th style="width:100px"><?= t('common.share') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableDailyIdol"></tbody>
                                    <tfoot id="footDailyIdol" class="table-light fw-bold"></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Idol Tab -->
        <div class="tab-pane fade" id="tabIdol">
            <!-- Main idol ranking view -->
            <div id="idolMainView">
                <div class="row g-3">
                    <div class="col-lg-5">
                        <div class="card p-3">
                            <h6 class="card-title mb-3"><?= t('report.top10_members') ?></h6>
                            <div class="chart-container">
                                <canvas id="chartIdolPie"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="card">
                            <div class="card-header py-2"><strong><?= t('report.all_members') ?></strong> <span class="text-muted small"><?= t('report.click_view_detail') ?></span></div>
                            <div class="table-scroll" tabindex="0">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width:40px">#</th>
                                            <th><?= t('common.idol') ?></th>
                                            <th class="text-end"><?= t('common.items') ?></th>
                                            <th class="text-end"><?= t('common.qty') ?></th>
                                            <th class="text-end"><?= t('common.total_baht') ?></th>
                                            <th style="width:120px"><?= t('common.share') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableIdol"></tbody>
                                    <tfoot id="footIdol" class="table-light fw-bold"></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Idol detail view (hidden by default) -->
            <div id="idolDetailView" style="display:none">
                <div class="mb-3">
                    <button class="btn btn-outline-secondary btn-sm" onclick="hideIdolDetail()">
                        <i class="bi bi-arrow-left"></i> <?= t('report.back_all_idols') ?>
                    </button>
                    <span class="ms-2 fw-bold fs-5" id="idolDetailName"></span>
                </div>
                <!-- Summary cards for selected idol -->
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <div class="card p-3 text-center" style="background:#f5f3ff">
                            <div class="small text-muted"><?= t('report.total_items') ?></div>
                            <div class="fs-4 fw-bold" style="color:var(--primary)" id="idolDetItems">0</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-3 text-center" style="background:#fdf2f8">
                            <div class="small text-muted"><?= t('report.total_qty') ?></div>
                            <div class="fs-4 fw-bold" style="color:#ec4899" id="idolDetQty">0</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-3 text-center" style="background:#f0fdf4">
                            <div class="small text-muted"><?= t('report.total_spent') ?></div>
                            <div class="fs-4 fw-bold" style="color:#16a34a" id="idolDetSpent">฿0</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-3 text-center" style="background:#fffbeb">
                            <div class="small text-muted"><?= t('report.avg_per_item') ?></div>
                            <div class="fs-4 fw-bold" style="color:#d97706" id="idolDetAvg">฿0</div>
                        </div>
                    </div>
                </div>
                <div class="row g-3">
                    <!-- By Type chart + table -->
                    <div class="col-lg-6">
                        <div class="card p-3">
                            <h6 class="card-title mb-3"><?= t('report.spending_by_type') ?></h6>
                            <div class="chart-container" style="height:300px">
                                <canvas id="chartIdolDetailType"></canvas>
                            </div>
                        </div>
                        <div class="card mt-3">
                            <div class="card-header py-2"><strong><?= t('report.type_breakdown') ?></strong></div>
                            <div class="table-scroll" tabindex="0" style="max-height:300px">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width:40px">#</th>
                                            <th><?= t('common.type') ?></th>
                                            <th class="text-end"><?= t('common.items') ?></th>
                                            <th class="text-end"><?= t('common.qty') ?></th>
                                            <th class="text-end"><?= t('common.total_baht') ?></th>
                                            <th style="width:100px"><?= t('common.share') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableIdolDetailType"></tbody>
                                    <tfoot id="footIdolDetailType" class="table-light fw-bold"></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                    <!-- By Month chart + table -->
                    <div class="col-lg-6">
                        <div class="card p-3">
                            <h6 class="card-title mb-3"><?= t('report.monthly_spending') ?></h6>
                            <div class="chart-container" style="height:300px">
                                <canvas id="chartIdolDetailMonth"></canvas>
                            </div>
                        </div>
                        <div class="card mt-3">
                            <div class="card-header py-2"><strong><?= t('report.monthly_breakdown') ?></strong></div>
                            <div class="table-scroll" tabindex="0" style="max-height:300px">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th><?= t('common.month') ?></th>
                                            <th class="text-end"><?= t('common.items') ?></th>
                                            <th class="text-end"><?= t('common.qty') ?></th>
                                            <th class="text-end"><?= t('common.total_baht') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableIdolDetailMonth"></tbody>
                                    <tfoot id="footIdolDetailMonth" class="table-light fw-bold"></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Type Tab -->
        <div class="tab-pane fade" id="tabType">
            <!-- Type main view -->
            <div id="typeMainView">
                <div class="row g-3">
                    <div class="col-lg-5">
                        <div class="card p-3">
                            <h6 class="card-title mb-3"><?= t('report.top10_types') ?></h6>
                            <div class="chart-container">
                                <canvas id="chartTypePie"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="card">
                            <div class="card-header py-2"><strong><?= t('report.all_types') ?></strong> <span class="text-muted small"><?= t('report.click_view_members') ?> · <?= t('report.type_select_hint') ?></span></div>
                            <!-- Shown once 2+ types are ticked: view them combined (e.g. cheki + pin cheki) -->
                            <div id="typeSelBar" class="d-none align-items-center gap-2 px-3 py-2 border-bottom" style="background:#f5f3ff">
                                <button class="btn btn-primary btn-sm" id="btnTypeViewSel"><i class="bi bi-collection"></i> <span id="typeSelLabel"></span></button>
                                <button class="btn btn-outline-secondary btn-sm" id="btnTypeClearSel"><?= t('items.clear') ?></button>
                            </div>
                            <div class="table-scroll" tabindex="0">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th style="width:40px">#</th>
                                            <th><?= t('common.type') ?></th>
                                            <th class="text-end"><?= t('common.items') ?></th>
                                            <th class="text-end"><?= t('common.qty') ?></th>
                                            <th class="text-end"><?= t('common.total_baht') ?></th>
                                            <th style="width:120px"><?= t('common.share') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableType"></tbody>
                                    <tfoot id="footType" class="table-light fw-bold"></tfoot>
                                </table>
                            </div>
                            <!-- Excluded types, listed below the table rather than
                                 dropped: this is the one tab whose job is showing types. -->
                            <div id="typeExcludedPanel" class="card-footer py-2 d-none"></div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Type detail view -->
            <div id="typeDetailView" style="display:none">
                <div class="mb-3">
                    <button class="btn btn-outline-secondary btn-sm" onclick="hideTypeDetail()">
                        <i class="bi bi-arrow-left"></i> <?= t('report.back_all_types') ?>
                    </button>
                    <span class="ms-2 fw-bold fs-5" id="typeDetailName"></span>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-3">
                        <div class="card p-3 text-center" style="background:#f5f3ff">
                            <div class="small text-muted"><?= t('report.total_items') ?></div>
                            <div class="fs-4 fw-bold" style="color:var(--primary)" id="typeDetItems">0</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-3 text-center" style="background:#fdf2f8">
                            <div class="small text-muted"><?= t('report.total_qty') ?></div>
                            <div class="fs-4 fw-bold" style="color:#ec4899" id="typeDetQty">0</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-3 text-center" style="background:#f0fdf4">
                            <div class="small text-muted"><?= t('report.total_spent') ?></div>
                            <div class="fs-4 fw-bold" style="color:#16a34a" id="typeDetSpent">฿0</div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card p-3 text-center" style="background:#fffbeb">
                            <div class="small text-muted"><?= t('report.members') ?></div>
                            <div class="fs-4 fw-bold" style="color:#d97706" id="typeDetMembers">0</div>
                        </div>
                    </div>
                </div>
                <!-- Per-type split, only when several types are viewed combined -->
                <div id="typeDetSplit" class="card p-2 mb-3 d-none flex-row flex-wrap gap-3 small"></div>
                <div class="card">
                    <div class="card-header py-2"><strong><?= t('report.member_breakdown') ?></strong></div>
                    <div class="table-scroll" tabindex="0">
                        <table class="table table-sm table-hover mb-0">
                            <thead>
                                <tr>
                                    <th style="width:40px">#</th>
                                    <th><?= t('common.member') ?></th>
                                    <th><?= t('report.group_unit') ?></th>
                                    <th><?= t('common.company') ?></th>
                                    <th class="text-end"><?= t('common.items') ?></th>
                                    <th class="text-end"><?= t('common.qty') ?></th>
                                    <th class="text-end"><?= t('common.total_baht') ?></th>
                                    <th style="width:120px"><?= t('common.share') ?></th>
                                </tr>
                            </thead>
                            <tbody id="tableTypeDetail"></tbody>
                            <tfoot id="footTypeDetail" class="table-light fw-bold"></tfoot>
                        </table>
                    </div>
                </div>
                <!-- Monthly Breakdown for Type -->
                <div class="row g-3 mt-2">
                    <div class="col-lg-5">
                        <div class="card p-3">
                            <h6 class="card-title mb-3"><?= t('report.monthly_spending') ?></h6>
                            <div class="chart-container" style="height:300px">
                                <canvas id="chartTypeDetailMonth"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="card">
                            <div class="card-header py-2"><strong><?= t('report.monthly_breakdown') ?></strong></div>
                            <div class="table-scroll" tabindex="0">
                                <table class="table table-sm table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th><?= t('common.month') ?></th>
                                            <th class="text-end"><?= t('common.items') ?></th>
                                            <th class="text-end"><?= t('common.qty') ?></th>
                                            <th class="text-end"><?= t('common.total_baht') ?></th>
                                        </tr>
                                    </thead>
                                    <tbody id="tableTypeDetailMonth"></tbody>
                                    <tfoot id="footTypeDetailMonth" class="table-light fw-bold"></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Company Tab -->
        <div class="tab-pane fade" id="tabCompany">
            <div class="row g-3">
                <div class="col-lg-5">
                    <div class="card p-3">
                        <h6 class="card-title mb-3"><?= t('report.spending_by_company') ?></h6>
                        <div class="chart-container">
                            <canvas id="chartCompanyPie"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-header py-2 d-flex justify-content-between align-items-center">
                            <strong>Company Ranking</strong>
                            <a href="idols.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-gear" aria-hidden="true"></i> <?= t('common.manage') ?></a>
                        </div>
                        <div class="table-scroll" tabindex="0">
                            <table class="table table-sm table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:40px">#</th>
                                        <th>Company</th>
                                        <th class="text-end"><?= t('common.items') ?></th>
                                        <th class="text-end"><?= t('common.qty') ?></th>
                                        <th class="text-end"><?= t('common.total_baht') ?></th>
                                        <th style="width:120px"><?= t('common.share') ?></th>
                                    </tr>
                                </thead>
                                <tbody id="tableCompany"></tbody>
                                <tfoot id="footCompany" class="table-light fw-bold"></tfoot>
                            </table>
                        </div>
                    </div>
                    <!-- Groups detail panel -->
                    <div class="card mt-3" id="companyDetailCard" style="display:none">
                        <div class="card-header py-2"><strong><?= t('report.groups_under') ?> <span id="companyDetailName"></span></strong></div>
                        <div class="table-scroll" tabindex="0" style="max-height:300px">
                            <table class="table table-sm table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Group</th>
                                        <th class="text-end"><?= t('common.items') ?></th>
                                        <th class="text-end"><?= t('common.qty') ?></th>
                                        <th class="text-end"><?= t('common.total_baht') ?></th>
                                        <th style="width:100px"><?= t('common.share') ?></th>
                                    </tr>
                                </thead>
                                <tbody id="tableCompanyDetail"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Group Tab -->
        <div class="tab-pane fade" id="tabGroup">
            <div class="row g-3">
                <div class="col-lg-5">
                    <div class="card p-3">
                        <h6 class="card-title mb-3"><?= t('report.spending_by_group') ?></h6>
                        <div class="chart-container">
                            <canvas id="chartGroupPie"></canvas>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-header py-2 d-flex justify-content-between align-items-center">
                            <strong>Group Ranking</strong>
                            <a href="idols.php" class="btn btn-outline-primary btn-sm"><i class="bi bi-gear" aria-hidden="true"></i> <?= t('common.manage') ?></a>
                        </div>
                        <div class="table-scroll" tabindex="0">
                            <table class="table table-sm table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:40px">#</th>
                                        <th>Group</th>
                                        <th><?= t('common.type') ?></th>
                                        <th class="text-end"><?= t('common.items') ?></th>
                                        <th class="text-end"><?= t('common.qty') ?></th>
                                        <th class="text-end"><?= t('common.total_baht') ?></th>
                                        <th style="width:120px"><?= t('common.share') ?></th>
                                    </tr>
                                </thead>
                                <tbody id="tableGroup"></tbody>
                                <tfoot id="footGroup" class="table-light fw-bold"></tfoot>
                            </table>
                        </div>
                    </div>
                    <!-- Members detail panel -->
                    <div class="card mt-3" id="groupDetailCard" style="display:none">
                        <div class="card-header py-2"><strong><?= t('report.members_of') ?> <span id="groupDetailName"></span></strong></div>
                        <div class="table-scroll" tabindex="0" style="max-height:300px">
                            <table class="table table-sm table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th><?= t('common.member') ?></th>
                                        <th class="text-end"><?= t('common.items') ?></th>
                                        <th class="text-end"><?= t('common.qty') ?></th>
                                        <th class="text-end"><?= t('common.total_baht') ?></th>
                                        <th style="width:100px"><?= t('common.share') ?></th>
                                    </tr>
                                </thead>
                                <tbody id="tableGroupDetail"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Trends Tab -->
        <div class="tab-pane fade" id="tabTrends">
            <div class="row g-3 mb-3">
                <div class="col-6 col-lg-3">
                    <div class="card p-3" style="background:#f5f3ff">
                        <div class="small text-muted"><?= t('report.tr_cumulative') ?></div>
                        <div class="fs-5 fw-bold" style="color:var(--primary)" id="trCumulative">฿0</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card p-3" style="background:#fdf2f8">
                        <div class="small text-muted"><?= t('report.tr_best') ?></div>
                        <div class="fs-5 fw-bold" style="color:#ec4899" id="trBest">-</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card p-3" style="background:#f0fdf4">
                        <div class="small text-muted"><?= t('report.tr_growth') ?></div>
                        <div class="fs-5 fw-bold" style="color:#16a34a" id="trGrowth">-</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card p-3" style="background:#fffbeb">
                        <div class="small text-muted"><?= t('report.tr_forecast') ?></div>
                        <div class="fs-5 fw-bold" style="color:#d97706" id="trForecast">฿0</div>
                        <div class="small text-muted" id="trForecastSub">&nbsp;</div>
                    </div>
                </div>
            </div>
            <div class="card p-3 mb-3">
                <h6 class="card-title mb-3"><?= t('report.tr_cumulative_chart') ?></h6>
                <div class="chart-container"><canvas id="chartTrendCumulative"></canvas></div>
            </div>
            <div class="card p-3">
                <h6 class="card-title mb-3"><?= t('report.tr_mom_chart') ?></h6>
                <div class="chart-container" style="height:300px"><canvas id="chartTrendMoM"></canvas></div>
            </div>
        </div>

        <!-- Seasonality Tab -->
        <div class="tab-pane fade" id="tabSeasonality">
            <div class="row g-3">
                <div class="col-lg-6">
                    <div class="card p-3">
                        <h6 class="card-title mb-3"><?= t('report.se_by_weekday') ?></h6>
                        <div class="chart-container"><canvas id="chartSeasonWeekday"></canvas></div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card p-3">
                        <h6 class="card-title mb-3"><?= t('report.se_by_month') ?></h6>
                        <div class="chart-container"><canvas id="chartSeasonMonth"></canvas></div>
                    </div>
                </div>
            </div>
            <div class="row g-3 mt-1">
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header py-2"><strong><?= t('report.se_weekday_breakdown') ?></strong></div>
                        <div class="table-scroll" tabindex="0" style="max-height:340px">
                            <table class="table table-sm table-hover mb-0">
                                <thead><tr><th><?= t('report.se_day') ?></th><th class="text-end"><?= t('common.items') ?></th><th class="text-end"><?= t('common.qty') ?></th><th class="text-end"><?= t('common.total_baht') ?></th><th style="width:100px"><?= t('common.share') ?></th></tr></thead>
                                <tbody id="tableSeasonWeekday"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card">
                        <div class="card-header py-2"><strong><?= t('report.se_month_breakdown') ?></strong></div>
                        <div class="table-scroll" tabindex="0" style="max-height:340px">
                            <table class="table table-sm table-hover mb-0">
                                <thead><tr><th><?= t('common.month') ?></th><th class="text-end"><?= t('common.items') ?></th><th class="text-end"><?= t('common.qty') ?></th><th class="text-end"><?= t('common.total_baht') ?></th><th style="width:100px"><?= t('common.share') ?></th></tr></thead>
                                <tbody id="tableSeasonMonth"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Compare Tab -->
        <div class="tab-pane fade" id="tabCompare">
            <div class="card p-3 mb-3">
                <div class="row g-2 align-items-end">
                    <div class="col-sm-5">
                        <label class="form-label small mb-1"><?= t('report.cmp_member_a') ?></label>
                        <select class="form-select form-select-sm" id="cmpSelA"></select>
                    </div>
                    <div class="col-sm-2 text-center">
                        <i class="bi bi-arrow-left-right fs-4 text-muted"></i>
                    </div>
                    <div class="col-sm-5">
                        <label class="form-label small mb-1"><?= t('report.cmp_member_b') ?></label>
                        <select class="form-select form-select-sm" id="cmpSelB"></select>
                    </div>
                </div>
            </div>
            <div class="row g-3" id="cmpCards"></div>
            <div class="card p-3 mt-3">
                <h6 class="card-title mb-3"><?= t('report.cmp_monthly') ?></h6>
                <div class="chart-container"><canvas id="chartCompareMonth"></canvas></div>
            </div>
            <div class="card p-3 mt-3">
                <h6 class="card-title mb-3"><?= t('report.cmp_type') ?></h6>
                <div class="chart-container" style="height:320px"><canvas id="chartCompareType"></canvas></div>
            </div>
        </div>

        <!-- Unit Tab -->
        <div class="tab-pane fade" id="tabUnit">
            <div class="row g-3">
                <div class="col-lg-5">
                    <div class="card p-3">
                        <h6 class="card-title mb-3"><?= t('report.un_by_unit') ?></h6>
                        <div class="chart-container"><canvas id="chartUnitPie"></canvas></div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-header py-2 d-flex justify-content-between align-items-center">
                            <strong>Unit Ranking</strong>
                            <span class="text-muted small"><?= t('report.un_includes') ?></span>
                        </div>
                        <div class="table-scroll" tabindex="0">
                            <table class="table table-sm table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:40px">#</th>
                                        <th><?= t('common.unit') ?></th>
                                        <th><?= t('report.un_parent') ?></th>
                                        <th class="text-end"><?= t('report.members') ?></th>
                                        <th class="text-end"><?= t('common.items') ?></th>
                                        <th class="text-end"><?= t('common.qty') ?></th>
                                        <th class="text-end"><?= t('common.total_baht') ?></th>
                                        <th style="width:110px"><?= t('common.share') ?></th>
                                    </tr>
                                </thead>
                                <tbody id="tableUnit"></tbody>
                                <tfoot id="footUnit" class="table-light fw-bold"></tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Event Tab -->
        <div class="tab-pane fade" id="tabEvent">
            <div class="range-note small text-muted mb-2 d-none"><i class="bi bi-info-circle"></i> <?= t('report.range_note_event') ?></div>
            <div class="row g-3 mb-3">
                <div class="col-6 col-lg-3">
                    <div class="card p-3 h-100" style="background:#f5f3ff">
                        <div class="small text-muted"><?= t('report.ev_count') ?></div>
                        <div class="fs-4 fw-bold" style="color:var(--primary)" id="evCount">0</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card p-3 h-100" style="background:#f0fdf4">
                        <div class="small text-muted"><?= t('report.ev_lead') ?></div>
                        <div class="fs-4 fw-bold" style="color:#16a34a" id="evLead">-</div>
                        <div class="small text-muted" id="evLeadSub"><?= t('report.ev_lead_sub') ?></div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card p-3 h-100" style="background:#fffbeb">
                        <div class="small text-muted"><?= t('report.ev_lead_range') ?></div>
                        <div class="fs-6 fw-bold" style="color:#d97706" id="evLeadRange">-</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card p-3 h-100" style="background:#fef2f2">
                        <div class="small text-muted"><?= t('report.ev_no_event') ?></div>
                        <div class="fs-4 fw-bold" style="color:#dc2626" id="evNoEvent">0</div>
                    </div>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-12 col-lg-7">
                    <div class="card p-3">
                        <h6 class="card-title mb-3"><?= t('report.ev_per_event') ?></h6>
                        <div class="chart-container"><canvas id="chartEvent"></canvas></div>
                    </div>
                </div>
                <div class="col-12 col-lg-5">
                    <div class="card">
                        <div class="card-header py-2"><strong><?= t('report.ev_breakdown') ?></strong></div>
                        <div class="table-scroll" tabindex="0">
                            <table class="table table-sm table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th><?= t('report.ev_event_name') ?> / <?= t('report.ev_event_date') ?></th>
                                        <th class="text-end"><?= t('common.items') ?></th>
                                        <th class="text-end"><?= t('report.ev_idols') ?></th>
                                        <th class="text-end"><?= t('common.qty') ?></th>
                                        <th class="text-end"><?= t('common.total_baht') ?></th>
                                    </tr>
                                </thead>
                                <tbody id="tableEvent"></tbody>
                                <tfoot id="footEvent" class="table-light fw-bold"></tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Event Summary Tab -->
        <div class="tab-pane fade" id="tabEventSummary">
            <div class="range-note small text-muted mb-2 d-none"><i class="bi bi-info-circle"></i> <?= t('report.range_note_event') ?></div>
            <div class="row g-3 mb-3">
                <div class="col-6 col-lg-3">
                    <div class="card p-3 h-100" style="background:#f5f3ff">
                        <div class="small text-muted"><?= t('report.es_total') ?></div>
                        <div class="fs-4 fw-bold" style="color:var(--primary)" id="esTotal">0</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card p-3 h-100" style="background:#eff6ff">
                        <div class="small text-muted"><?= t('report.es_multiday') ?></div>
                        <div class="fs-4 fw-bold" style="color:#2563eb" id="esMultiday">0</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card p-3 h-100" style="background:#f0fdf4">
                        <div class="small text-muted"><?= t('report.es_total_days') ?></div>
                        <div class="fs-4 fw-bold" style="color:#16a34a" id="esTotalDays">0</div>
                    </div>
                </div>
                <div class="col-6 col-lg-3">
                    <div class="card p-3 h-100" style="background:#fffbeb">
                        <div class="small text-muted"><?= t('report.es_upcoming') ?></div>
                        <div class="fs-4 fw-bold" style="color:#d97706" id="esUpcoming">0</div>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header py-2"><strong><?= t('report.tab_event_summary') ?></strong></div>
                <div class="table-scroll" tabindex="0">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th><?= t('report.es_range') ?></th>
                                <th><?= t('report.ev_event_name') ?></th>
                                <th class="text-center"><?= t('report.es_duration') ?></th>
                                <th class="text-center"><?= t('report.es_status') ?></th>
                                <th class="text-end"><?= t('common.items') ?></th>
                                <th class="text-end"><?= t('common.qty') ?></th>
                                <th class="text-end"><?= t('common.total_baht') ?></th>
                                <th class="text-end"><?= t('report.es_avg_day') ?></th>
                            </tr>
                        </thead>
                        <tbody id="tableEventSummary"></tbody>
                        <tfoot id="footEventSummary" class="table-light fw-bold"></tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- Top Items Tab -->
        <div class="tab-pane fade" id="tabTopItems">
            <div class="row g-3">
                <div class="col-12 col-xl-7">
                    <div class="card">
                        <div class="card-header py-2"><strong><i class="bi bi-cash-coin"></i> <?= t('report.ti_expensive') ?></strong></div>
                        <div class="table-scroll" tabindex="0" style="max-height:520px">
                            <table class="table table-sm table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width:40px">#</th>
                                        <th><?= t('common.title') ?></th>
                                        <th><?= t('common.idol') ?></th>
                                        <th><?= t('common.type') ?></th>
                                        <th class="text-end"><?= t('report.ti_unit_baht') ?></th>
                                        <th class="text-end"><?= t('common.qty') ?></th>
                                        <th class="text-end"><?= t('common.total_baht') ?></th>
                                    </tr>
                                </thead>
                                <tbody id="tableTopExpensive"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-5">
                    <div class="card mb-3">
                        <div class="card-header py-2"><strong><i class="bi bi-repeat"></i> <?= t('report.ti_frequent') ?></strong></div>
                        <div class="table-scroll" tabindex="0" style="max-height:240px">
                            <table class="table table-sm table-hover mb-0">
                                <thead>
                                    <tr><th style="width:40px">#</th><th><?= t('common.title') ?></th><th class="text-end"><?= t('common.items') ?></th><th class="text-end"><?= t('common.qty') ?></th><th class="text-end"><?= t('common.total_baht') ?></th></tr>
                                </thead>
                                <tbody id="tableTopFrequent"></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header py-2"><strong><i class="bi bi-rulers"></i> <?= t('report.ti_avg_by_type') ?></strong></div>
                        <div class="table-scroll" tabindex="0" style="max-height:240px">
                            <table class="table table-sm table-hover mb-0">
                                <thead>
                                    <tr><th><?= t('common.type') ?></th><th class="text-end">Avg ฿</th><th class="text-end">Min</th><th class="text-end">Max</th><th class="text-end"><?= t('common.items') ?></th></tr>
                                </thead>
                                <tbody id="tableTopAvg"></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inactive Tab -->
        <div class="tab-pane fade" id="tabInactive">
            <div class="range-note small text-muted mb-2 d-none"><i class="bi bi-info-circle"></i> <?= t('report.range_note_inactive') ?></div>
            <div class="card p-3 mb-3 d-flex flex-row align-items-center gap-2 flex-wrap">
                <span class="fw-semibold"><?= t('report.in_threshold') ?></span>
                <div class="btn-group btn-group-sm" role="group" id="inactiveThresholds">
                    <button class="btn btn-outline-primary" data-days="30"><?= t('report.in_30') ?></button>
                    <button class="btn btn-outline-primary active" data-days="90"><?= t('report.in_90') ?></button>
                    <button class="btn btn-outline-primary" data-days="180"><?= t('report.in_180') ?></button>
                    <button class="btn btn-outline-primary" data-days="365"><?= t('report.in_1y') ?></button>
                </div>
                <span class="ms-auto text-muted small" id="inactiveSummary"></span>
            </div>
            <div class="card">
                <div class="card-header py-2"><strong><?= t('report.in_title') ?></strong> <span class="text-muted small"><?= t('report.click_view_detail') ?></span></div>
                <div class="table-scroll" tabindex="0">
                    <table class="table table-sm table-hover mb-0">
                        <thead>
                            <tr>
                                <th style="width:40px">#</th>
                                <th><?= t('common.member') ?></th>
                                <th><?= t('report.in_last_purchase') ?></th>
                                <th class="text-end"><?= t('report.in_days_ago') ?></th>
                                <th class="text-end"><?= t('common.items') ?></th>
                                <th class="text-end"><?= t('report.in_total_spent') ?></th>
                            </tr>
                        </thead>
                        <tbody id="tableInactive"></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.I18N=<?= json_encode(loadLang(), JSON_UNESCAPED_UNICODE) ?>;window.LANG='<?= currentLang() ?>';</script>
<script src="assets/i18n.js?v=<?= APP_VERSION ?>"></script>
<script>
const $ = id => document.getElementById(id);
const fmt = n => new Intl.NumberFormat('th-TH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(n);
const fmtInt = n => new Intl.NumberFormat('th-TH').format(n);
const COLORS = [
    '#7c3aed','#ec4899','#f59e0b','#10b981','#3b82f6',
    '#ef4444','#8b5cf6','#06b6d4','#f97316','#84cc16',
    '#6366f1','#14b8a6','#e11d48','#a855f7','#0ea5e9',
    '#d946ef','#22c55e','#eab308','#64748b','#fb923c'
];

let chartMonthly = null;
let chartDaily = null;
let chartDailyType = null;
let chartDailyIdol = null;
let chartIdolPie = null;
let chartTypePie = null;
let chartIdolDetailType = null;
let chartIdolDetailMonth = null;
let chartTypeDetailMonth = null;
let chartGroupPie = null;
let chartCompanyPie = null;
let groupData = [];
let companyData = [];
// New report charts
let chartOvMonthly = null, chartOvType = null, chartOvCompany = null;
let chartTrendCumulative = null, chartTrendMoM = null;
let chartSeasonWeekday = null, chartSeasonMonth = null;
let chartCompareMonth = null, chartCompareType = null;
let chartUnitPie = null, chartEvent = null;
let unitData = [];
let cmpMembers = [];

// Shared with index.php and items.php — one mode across the app.
let includeExcluded = localStorage.getItem('numalog.includeExcluded') === '1';

// Report date range. mode: 'all' | 'last12' | 'YYYY' | 'custom'. from/to (YYYY-MM-DD)
// are only stored for 'custom'; the other modes are recomputed so 'last12' stays
// rolling. Remembered per browser as a convenience — every read is try/catch'd.
const RANGE_KEY = 'numalog.reportRange';
let reportRange = { mode: 'all', from: '', to: '' };
try {
    const saved = JSON.parse(localStorage.getItem(RANGE_KEY) || 'null');
    if (saved && typeof saved.mode === 'string') reportRange = { mode: saved.mode, from: saved.from || '', to: saved.to || '' };
} catch (e) { /* ignore */ }

/** Effective { from, to } for the current mode ('' = open-ended). */
function rangeDates() {
    const m = reportRange.mode;
    if (m === 'last12') {
        const d = new Date();
        const to = d.toLocaleDateString('en-CA');
        d.setMonth(d.getMonth() - 11);
        d.setDate(1);
        return { from: d.toLocaleDateString('en-CA'), to };
    }
    if (/^\d{4}$/.test(m)) return { from: `${m}-01-01`, to: `${m}-12-31` };
    if (m === 'custom') return { from: reportRange.from, to: reportRange.to };
    return { from: '', to: '' };
}

/** Build an api.php URL carrying the current exclusion mode + date range. Every report fetch uses this. */
function rq(action, params = {}) {
    const p = new URLSearchParams({ action, ...params });
    if (includeExcluded) p.set('include_excluded', '1');
    const { from, to } = rangeDates();
    if (from) p.set('date_from', from);
    if (to) p.set('date_to', to);
    return 'api.php?' + p.toString();
}

/** Add a "Year N" option to the range select (kept in descending order, before 'custom'). */
function addRangeYear(y) {
    const sel = $('rangeSelect');
    if (sel.querySelector(`option[value="${y}"]`)) return;
    const o = document.createElement('option');
    o.value = y; o.textContent = t('dashboard.year', { y });
    const later = [...sel.options].find(x => /^\d{4}$/.test(x.value) && x.value < y);
    sel.insertBefore(o, later || $('rangeCustomOpt'));
}

/** Sync the range bar controls + per-tab notes with reportRange. */
function renderRangeBar() {
    const { from, to } = rangeDates();
    if (/^\d{4}$/.test(reportRange.mode)) addRangeYear(reportRange.mode);
    $('rangeSelect').value = reportRange.mode;
    const custom = reportRange.mode === 'custom';
    $('rangeCustom').classList.toggle('d-none', !custom);
    $('rangeCustom').classList.toggle('d-flex', custom);
    $('rangeFrom').value = reportRange.from;
    $('rangeTo').value = reportRange.to;
    $('rangeLabel').textContent = (from || to) ? `${from || '…'} – ${to || '…'}` : '';
    const active = !!(from || to);
    document.querySelectorAll('.range-note').forEach(el => el.classList.toggle('d-none', !active));
}

function setRange(next) {
    reportRange = next;
    try { localStorage.setItem(RANGE_KEY, JSON.stringify(reportRange)); } catch (e) { /* ignore */ }
    renderRangeBar();
    // Drill-down panels were fetched for the old range — close them rather than
    // leave stale numbers next to freshly reloaded totals.
    hideDailyDetail(); hideIdolDetail(); hideTypeDetail();
    ['groupDetailCard', 'companyDetailCard'].forEach(id => { if ($(id)) $(id).style.display = 'none'; });
    loadExcludedBanner();
    reloadAllReportTabs();
}

// Module-scope so the toggle handler can reach them (they used to be local to the
// DOMContentLoaded callback).
const lazy = {
    '#tabTrends': loadTrends,
    '#tabSeasonality': loadSeasonality,
    '#tabCompare': initCompare,
    '#tabUnit': loadUnit,
    '#tabEvent': loadEvent,
    '#tabEventSummary': loadEventSummary,
    '#tabTopItems': loadTopItems,
    '#tabInactive': loadInactive,
};
const loaded = {};

/**
 * Re-run the eagerly loaded tabs plus any lazy tab already rendered. Tabs never
 * opened stay unloaded and pick up the new mode on their first click.
 */
function reloadAllReportTabs() {
    loadOverview(); loadMonthly(); loadIdol(); loadType(); loadGroup(); loadCompany();
    // initCompare is an initialiser rather than a plain loader, but it is written to
    // be idempotent (preserves the A/B selection, binds its listeners once), so it is
    // safe to re-run here alongside the others.
    Object.keys(loaded).forEach(k => { if (lazy[k]) lazy[k](); });
}

document.addEventListener('DOMContentLoaded', () => {
    renderRangeBar();
    $('rangeSelect').addEventListener('change', e => {
        const mode = e.target.value;
        if (mode === 'custom') {
            // Seed the inputs from whatever range was showing so "custom" starts
            // as a tweak of it rather than as an empty (= all time) range.
            const cur = rangeDates();
            setRange({ mode, from: reportRange.from || cur.from, to: reportRange.to || cur.to });
        } else {
            setRange({ mode, from: '', to: '' });
        }
    });
    const onCustomDate = () => {
        let from = $('rangeFrom').value, to = $('rangeTo').value;
        if (from && to && from > to) [from, to] = [to, from];
        setRange({ mode: 'custom', from, to });
    };
    $('rangeFrom').addEventListener('change', onCustomDate);
    $('rangeTo').addEventListener('change', onCustomDate);

    // By Type: tick several types to view them combined.
    $('tableType').addEventListener('change', e => {
        if (!e.target.classList.contains('type-sel')) return;
        const row = typeRows[+e.target.dataset.idx];
        if (!row) return;
        e.target.checked ? typeSel.add(row.type) : typeSel.delete(row.type);
        renderTypeSelBar();
    });
    $('btnTypeViewSel').addEventListener('click', () => showTypeDetail([...typeSel]));
    $('btnTypeClearSel').addEventListener('click', () => {
        typeSel.clear();
        document.querySelectorAll('#tableType .type-sel').forEach(cb => cb.checked = false);
        renderTypeSelBar();
    });

    loadOverview();   // default active tab
    loadMonthly();
    loadIdol();
    loadType();
    loadGroup();
    loadCompany();
    loadExcludedBanner();

    $('chkIncludeExcluded').addEventListener('change', e => {
        includeExcluded = e.target.checked;
        localStorage.setItem('numalog.includeExcluded', includeExcluded ? '1' : '0');
        loadExcludedBanner();
        reloadAllReportTabs();
    });

    // Lazy-load the heavier analytics tabs the first time they're shown.
    document.querySelectorAll('[data-bs-toggle="pill"]').forEach(btn => {
        btn.addEventListener('shown.bs.tab', e => {
            const target = e.target.getAttribute('data-bs-target');
            if (lazy[target] && !loaded[target]) { loaded[target] = true; lazy[target](); }
            // Highlight the parent dropdown toggle when one of its tabs is active.
            document.querySelectorAll('#reportTabs .nav-link.dropdown-toggle').forEach(t => t.classList.remove('active'));
            const dd = e.target.closest('.dropdown');
            if (dd) dd.querySelector('.dropdown-toggle').classList.add('active');
        });
    });
});

/** Banner naming the flagged types + the toggle. Hidden entirely when none exist. */
async function loadExcludedBanner() {
    const res = await fetch(rq('excluded_summary'), { cache: 'no-store' }).then(r => r.json()).catch(() => null);
    const banner = $('excludedBanner');
    if (!res || !res.enabled) {
        banner.classList.remove('d-flex');
        banner.classList.add('d-none');
        return;
    }
    const key = includeExcluded ? 'excluded.report_banner_shown' : 'excluded.report_banner';
    $('excludedBannerText').textContent =
        t(key, { types: res.types.join(', ') }) + ` (${fmtInt(res.items)} · ฿${fmt(res.total_price)})`;
    $('chkIncludeExcluded').checked = includeExcluded;
    banner.classList.remove('d-none');
    banner.classList.add('d-flex');
}

// --- Monthly ---
async function loadMonthly() {
    const res = await fetch(rq('report_monthly')).then(r => r.json());
    const data = res.data;

    // Chart
    const ctx = $('chartMonthly').getContext('2d');
    if (chartMonthly) chartMonthly.destroy();
    chartMonthly = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: data.map(r => formatMonth(r.month)),
            datasets: [
                {
                    label: t('common.spending_baht'),
                    data: data.map(r => r.total_price),
                    backgroundColor: 'rgba(124,58,237,0.7)',
                    borderRadius: 4,
                    yAxisID: 'y',
                },
                {
                    label: t('common.quantity'),
                    data: data.map(r => r.total_qty),
                    type: 'line',
                    borderColor: '#ec4899',
                    backgroundColor: '#ec4899',
                    pointRadius: 3,
                    tension: 0.3,
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                tooltip: {
                    callbacks: {
                        label: ctx => {
                            if (ctx.dataset.yAxisID === 'y') return `Spending: ฿${fmt(ctx.raw)}`;
                            return `Qty: ${fmtInt(ctx.raw)}`;
                        }
                    }
                }
            },
            scales: {
                y: { position: 'left', ticks: { callback: v => '฿' + fmt(v) } },
                y1: { position: 'right', grid: { drawOnChartArea: false }, ticks: { callback: v => fmtInt(v) + ' pcs' } },
            }
        }
    });

    // Table
    const totals = data.reduce((acc, r) => {
        acc.items += Number(r.items);
        acc.qty += Number(r.total_qty);
        acc.price += Number(r.total_price);
        return acc;
    }, { items: 0, qty: 0, price: 0 });

    $('tableMonthly').innerHTML = data.map(r => `
        <tr style="cursor:pointer" onclick="showDailyDetail('${r.month}')">
            <td><a href="#" class="text-decoration-none" onclick="return false">${formatMonth(r.month)}</a></td>
            <td class="text-end">${fmtInt(r.items)}</td>
            <td class="text-end">${fmtInt(r.total_qty)}</td>
            <td class="text-end">${fmt(r.total_price)}</td>
        </tr>
    `).join('');

    $('footMonthly').innerHTML = `
        <tr>
            <td>${t('common.total')}</td>
            <td class="text-end">${fmtInt(totals.items)}</td>
            <td class="text-end">${fmtInt(totals.qty)}</td>
            <td class="text-end">${fmt(totals.price)}</td>
        </tr>`;

    // Store months for the daily select
    window._monthlyData = data;
}

// --- Daily Detail ---
function showDailyDetail(month) {
    $('monthlyMainView').style.display = 'none';
    $('dailyDetailView').style.display = 'block';

    // Populate month selector
    const sel = $('dailyMonthSelect');
    sel.innerHTML = (window._monthlyData || []).map(r =>
        `<option value="${r.month}" ${r.month === month ? 'selected' : ''}>${formatMonth(r.month)}</option>`
    ).join('');

    loadDaily(month);
}

function hideDailyDetail() {
    $('dailyDetailView').style.display = 'none';
    $('monthlyMainView').style.display = 'block';
}

async function loadDaily(month) {
    $('dailyMonthLabel').textContent = formatMonth(month);
    const res = await fetch(rq('report_daily', { month })).then(r => r.json());
    const data = res.data;

    // Summary cards
    const totItems = data.reduce((s, r) => s + Number(r.items), 0);
    const totQty = data.reduce((s, r) => s + Number(r.total_qty), 0);
    const totPrice = data.reduce((s, r) => s + Number(r.total_price), 0);
    $('dailyDays').textContent = data.length;
    $('dailyItems').textContent = fmtInt(totItems);
    $('dailyQty').textContent = fmtInt(totQty);
    $('dailySpent').textContent = '฿' + fmt(totPrice);

    // Chart
    if (chartDaily) chartDaily.destroy();
    chartDaily = new Chart($('chartDaily').getContext('2d'), {
        type: 'bar',
        data: {
            labels: data.map(r => formatDay(r.day)),
            datasets: [
                {
                    label: t('common.spending_baht'),
                    data: data.map(r => Number(r.total_price)),
                    backgroundColor: 'rgba(124,58,237,0.7)',
                    borderRadius: 4,
                    yAxisID: 'y',
                },
                {
                    label: t('common.quantity'),
                    data: data.map(r => Number(r.total_qty)),
                    type: 'line',
                    borderColor: '#ec4899',
                    backgroundColor: '#ec4899',
                    pointRadius: 3,
                    tension: 0.3,
                    yAxisID: 'y1',
                }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: { mode: 'index', intersect: false },
            plugins: {
                tooltip: { callbacks: { label: ctx => {
                    if (ctx.dataset.yAxisID === 'y') return `Spending: ฿${fmt(ctx.raw)}`;
                    return `Qty: ${fmtInt(ctx.raw)}`;
                }}}
            },
            scales: {
                y: { position: 'left', ticks: { callback: v => '฿' + fmt(v) } },
                y1: { position: 'right', grid: { drawOnChartArea: false }, ticks: { callback: v => fmtInt(v) + ' pcs' } },
            }
        }
    });

    // Table
    $('tableDaily').innerHTML = data.map(r => `
        <tr>
            <td><a href="items.php?date_from=${r.day}&date_to=${r.day}" class="text-decoration-none">${formatDay(r.day)}</a></td>
            <td class="text-end">${fmtInt(r.items)}</td>
            <td class="text-end">${fmtInt(r.total_qty)}</td>
            <td class="text-end">${fmt(r.total_price)}</td>
        </tr>
    `).join('');

    $('footDaily').innerHTML = `
        <tr>
            <td>${t('common.total')} (${data.length} ${t('report.days_label')})</td>
            <td class="text-end">${fmtInt(totItems)}</td>
            <td class="text-end">${fmtInt(totQty)}</td>
            <td class="text-end">${fmt(totPrice)}</td>
        </tr>`;

    // --- Type breakdown ---
    const byType = res.by_type || [];
    if (chartDailyType) chartDailyType.destroy();
    chartDailyType = new Chart($('chartDailyType').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: byType.slice(0, 10).map(r => r.type),
            datasets: [{
                data: byType.slice(0, 10).map(r => Number(r.total_price)),
                backgroundColor: COLORS.slice(0, Math.min(byType.length, 10)),
                borderWidth: 2, borderColor: '#fff',
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11 } } },
                tooltip: { callbacks: { label: ctx => {
                    const pct = totPrice > 0 ? ((ctx.raw / totPrice) * 100).toFixed(1) : 0;
                    return `${ctx.label}: ฿${fmt(ctx.raw)} (${pct}%)`;
                }}}
            }
        }
    });

    const maxTypeP = byType.length > 0 ? Number(byType[0].total_price) : 1;
    $('tableDailyType').innerHTML = byType.map((r, i) => {
        const pct = totPrice > 0 ? ((Number(r.total_price) / totPrice) * 100) : 0;
        const barW = maxTypeP > 0 ? ((Number(r.total_price) / maxTypeP) * 100) : 0;
        return `<tr>
            <td>${i + 1}</td>
            <td><span class="badge badge-type">${escHtml(r.type)}</span></td>
            <td class="text-end">${fmtInt(r.items)}</td>
            <td class="text-end">${fmtInt(r.total_qty)}</td>
            <td class="text-end">${fmt(r.total_price)}</td>
            <td><div class="d-flex align-items-center gap-1">
                <div class="progress-bar-custom flex-grow-1"><div class="fill" style="width:${barW}%"></div></div>
                <span class="small text-muted" style="min-width:36px">${pct.toFixed(1)}%</span>
            </div></td>
        </tr>`;
    }).join('') || `<tr><td colspan="6" class="text-center text-muted py-2">${t('common.no_data')}</td></tr>`;
    const typeTotItems = byType.reduce((s, r) => s + Number(r.items), 0);
    const typeTotQty = byType.reduce((s, r) => s + Number(r.total_qty), 0);
    const typeTotPrice = byType.reduce((s, r) => s + Number(r.total_price), 0);
    $('footDailyType').innerHTML = `<tr><td></td><td>${t('common.total')}</td>
        <td class="text-end">${fmtInt(typeTotItems)}</td>
        <td class="text-end">${fmtInt(typeTotQty)}</td>
        <td class="text-end">${fmt(typeTotPrice)}</td>
        <td><span class="small text-muted">100%</span></td></tr>`;

    // --- Idol breakdown ---
    const byIdol = res.by_idol || [];
    const top10Idol = byIdol.slice(0, 10);
    const othersIdolPrice = byIdol.slice(10).reduce((s, r) => s + Number(r.total_price), 0);
    const idolPieLabels = top10Idol.map(r => r.idol);
    const idolPieData = top10Idol.map(r => Number(r.total_price));
    if (othersIdolPrice > 0) { idolPieLabels.push(t('report.others')); idolPieData.push(othersIdolPrice); }
    if (chartDailyIdol) chartDailyIdol.destroy();
    chartDailyIdol = new Chart($('chartDailyIdol').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: idolPieLabels,
            datasets: [{
                data: idolPieData,
                backgroundColor: COLORS.slice(0, idolPieLabels.length),
                borderWidth: 2, borderColor: '#fff',
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11 } } },
                tooltip: { callbacks: { label: ctx => {
                    const pct = totPrice > 0 ? ((ctx.raw / totPrice) * 100).toFixed(1) : 0;
                    return `${ctx.label}: ฿${fmt(ctx.raw)} (${pct}%)`;
                }}}
            }
        }
    });

    const idolTotPrice = byIdol.reduce((s, r) => s + Number(r.total_price), 0);
    const maxIdolP = byIdol.length > 0 ? Number(byIdol[0].total_price) : 1;
    $('tableDailyIdol').innerHTML = byIdol.map((r, i) => {
        const pct = idolTotPrice > 0 ? ((Number(r.total_price) / idolTotPrice) * 100) : 0;
        const barW = maxIdolP > 0 ? ((Number(r.total_price) / maxIdolP) * 100) : 0;
        return `<tr>
            <td>${i + 1}</td>
            <td><a href="#" class="text-decoration-none fw-semibold"
                onclick="document.querySelector('[data-bs-target=\\'#tabIdol\\']').click();setTimeout(()=>showIdolDetail('${escJs(r.idol)}'),200);return false">${escHtml(r.idol)}</a></td>
            <td class="text-end">${fmtInt(r.items)}</td>
            <td class="text-end">${fmtInt(r.total_qty)}</td>
            <td class="text-end">${fmt(r.total_price)}</td>
            <td><div class="d-flex align-items-center gap-1">
                <div class="progress-bar-custom flex-grow-1"><div class="fill" style="width:${barW}%"></div></div>
                <span class="small text-muted" style="min-width:36px">${pct.toFixed(1)}%</span>
            </div></td>
        </tr>`;
    }).join('') || `<tr><td colspan="6" class="text-center text-muted py-2">${t('common.no_data')}</td></tr>`;
    const idolTotItems = byIdol.reduce((s, r) => s + Number(r.items), 0);
    const idolTotQty = byIdol.reduce((s, r) => s + Number(r.total_qty), 0);
    $('footDailyIdol').innerHTML = `<tr><td></td><td>${t('common.total')}</td>
        <td class="text-end">${fmtInt(idolTotItems)}</td>
        <td class="text-end">${fmtInt(idolTotQty)}</td>
        <td class="text-end">${fmt(idolTotPrice)}</td>
        <td><span class="small text-muted">100%</span></td></tr>`;
}

function formatDay(d) {
    if (!d) return '-';
    const dt = new Date(d + 'T00:00:00');
    const days = tArr('date.weekdays');
    return `${d.substring(8)} ${days[dt.getDay()]}`;
}

// --- Idol ---
async function loadIdol() {
    const res = await fetch(rq('report_idol')).then(r => r.json());
    renderRankReport(res.data, 'Idol', 'idol', 'chartIdolPie', 'tableIdol', 'footIdol');
}

// --- Type ---
// Types ticked for a combined view. Cleared whenever the list reloads (range or
// exclusion change) — a stale tick could point at a type no longer listed.
const typeSel = new Set();
let typeRows = [];

async function loadType() {
    const res = await fetch(rq('report_type')).then(r => r.json());
    typeRows = res.data || [];
    typeSel.clear();
    renderRankReport(typeRows, 'Type', 'type', 'chartTypePie', 'tableType', 'footType');
    renderTypeExcluded(res.excluded || []);
    renderTypeSelBar();
}

function renderTypeSelBar() {
    const bar = $('typeSelBar');
    const show = typeSel.size >= 2;
    bar.classList.toggle('d-none', !show);
    bar.classList.toggle('d-flex', show);
    $('typeSelLabel').textContent = t('report.type_view_selected', { n: typeSel.size });
}

// Excluded types would otherwise vanish from the By Type table entirely. List them
// separately (muted) so the tab still accounts for every type that exists.
function renderTypeExcluded(rows) {
    const panel = $('typeExcludedPanel');
    if (!rows.length || includeExcluded) {
        panel.classList.add('d-none');
        panel.innerHTML = '';
        return;
    }
    panel.innerHTML = `<div class="small text-muted mb-1"><i class="bi bi-eye-slash"></i> ${t('excluded.section_title')}</div>`
        + rows.map(r => `<div class="d-flex justify-content-between small text-muted">
            <span>${escHtml(r.type)}</span>
            <span>${fmtInt(r.items)} · ฿${fmt(r.total_price)}</span>
        </div>`).join('');
    panel.classList.remove('d-none');
}

function renderRankReport(data, label, key, chartId, tableId, footId) {
    const grandTotal = data.reduce((s, r) => s + Number(r.total_price), 0);
    const maxPrice = data.length > 0 ? Number(data[0].total_price) : 1;

    // Pie chart - top 10
    const top10 = data.slice(0, 10);
    const othersPrice = data.slice(10).reduce((s, r) => s + Number(r.total_price), 0);
    const pieLabels = top10.map(r => r[key]);
    const pieData = top10.map(r => Number(r.total_price));
    if (othersPrice > 0) {
        pieLabels.push(t('report.others'));
        pieData.push(othersPrice);
    }

    const ctx = $(chartId).getContext('2d');
    const existingChart = chartId === 'chartIdolPie' ? chartIdolPie : chartTypePie;
    if (existingChart) existingChart.destroy();

    const chart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: pieLabels,
            datasets: [{
                data: pieData,
                backgroundColor: COLORS.slice(0, pieLabels.length),
                borderWidth: 2,
                borderColor: '#fff',
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11 } } },
                tooltip: {
                    callbacks: {
                        label: ctx => {
                            const pct = ((ctx.raw / grandTotal) * 100).toFixed(1);
                            return `${ctx.label}: ฿${fmt(ctx.raw)} (${pct}%)`;
                        }
                    }
                }
            }
        }
    });

    if (chartId === 'chartIdolPie') chartIdolPie = chart;
    else chartTypePie = chart;

    // Table
    const totals = data.reduce((acc, r) => {
        acc.items += Number(r.items);
        acc.qty += Number(r.total_qty);
        acc.price += Number(r.total_price);
        return acc;
    }, { items: 0, qty: 0, price: 0 });

    const isIdol = key === 'idol';
    const isType = key === 'type';
    $(tableId).innerHTML = data.map((r, i) => {
        const rank = i + 1;
        const pct = grandTotal > 0 ? ((Number(r.total_price) / grandTotal) * 100) : 0;
        const barWidth = maxPrice > 0 ? ((Number(r.total_price) / maxPrice) * 100) : 0;
        const rankClass = rank <= 3 ? `rank-${rank}` : '';
        const medal = rank === 1 ? ' <i class="bi bi-trophy-fill rank-1"></i>' : rank === 2 ? ' <i class="bi bi-trophy-fill rank-2"></i>' : rank === 3 ? ' <i class="bi bi-trophy-fill rank-3"></i>' : '';
        const nameHtml = isIdol
            ? `<a href="#" class="text-decoration-none fw-semibold" onclick="showIdolDetail('${escJs(r[key])}');return false">${escHtml(r[key])}</a>${medal}`
            : isType
            ? `<input type="checkbox" class="form-check-input me-2 type-sel" data-idx="${i}" ${typeSel.has(r[key]) ? 'checked' : ''}>`
              + `<a href="#" class="text-decoration-none fw-semibold" onclick="showTypeDetail('${escJs(r[key])}');return false">${escHtml(r[key])}</a>${medal}`
            : `${escHtml(r[key])}${medal}`;
        return `
        <tr>
            <td class="${rankClass}">${rank}</td>
            <td>${nameHtml}</td>
            <td class="text-end">${fmtInt(r.items)}</td>
            <td class="text-end">${fmtInt(r.total_qty)}</td>
            <td class="text-end">${fmt(r.total_price)}</td>
            <td>
                <div class="d-flex align-items-center gap-1">
                    <div class="progress-bar-custom flex-grow-1">
                        <div class="fill" style="width:${barWidth}%"></div>
                    </div>
                    <span class="small text-muted" style="min-width:40px">${pct.toFixed(1)}%</span>
                </div>
            </td>
        </tr>`;
    }).join('');

    $(footId).innerHTML = `
        <tr>
            <td></td>
            <td>${t('common.total')}</td>
            <td class="text-end">${fmtInt(totals.items)}</td>
            <td class="text-end">${fmtInt(totals.qty)}</td>
            <td class="text-end">${fmt(totals.price)}</td>
            <td><span class="small text-muted">100%</span></td>
        </tr>`;
}

function formatMonth(m) {
    if (!m) return '-';
    const [y, mo] = m.split('-');
    const months = tArr('date.months');
    return months[parseInt(mo) - 1] + ' ' + y;
}

function monthLastDay(month) {
    const [y, m] = month.split('-');
    const d = new Date(parseInt(y), parseInt(m), 0);
    const yy = d.getFullYear();
    const mm = String(d.getMonth() + 1).padStart(2, '0');
    const dd = String(d.getDate()).padStart(2, '0');
    return `${yy}-${mm}-${dd}`;
}

// --- Idol Detail ---
async function showIdolDetail(idol) {
    $('idolDetailName').textContent = idol;
    $('idolMainView').style.display = 'none';
    $('idolDetailView').style.display = 'block';

    const res = await fetch(rq('report_idol_detail', { idol })).then(r => r.json());
    const byType = res.by_type;
    const byMonth = res.by_month;

    // Summary cards
    const totItems = byType.reduce((s, r) => s + Number(r.items), 0);
    const totQty = byType.reduce((s, r) => s + Number(r.total_qty), 0);
    const totPrice = byType.reduce((s, r) => s + Number(r.total_price), 0);
    $('idolDetItems').textContent = fmtInt(totItems);
    $('idolDetQty').textContent = fmtInt(totQty);
    $('idolDetSpent').textContent = '฿' + fmt(totPrice);
    $('idolDetAvg').textContent = '฿' + fmt(totItems > 0 ? Math.round(totPrice / totItems) : 0);

    // --- By Type doughnut ---
    if (chartIdolDetailType) chartIdolDetailType.destroy();
    chartIdolDetailType = new Chart($('chartIdolDetailType').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: byType.map(r => r.type),
            datasets: [{
                data: byType.map(r => Number(r.total_price)),
                backgroundColor: COLORS.slice(0, byType.length),
                borderWidth: 2, borderColor: '#fff',
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11 } } },
                tooltip: { callbacks: { label: ctx => {
                    const pct = ((ctx.raw / totPrice) * 100).toFixed(1);
                    return `${ctx.label}: ฿${fmt(ctx.raw)} (${pct}%)`;
                }}}
            }
        }
    });

    // By Type table
    const maxTypePrice = byType.length > 0 ? Number(byType[0].total_price) : 1;
    $('tableIdolDetailType').innerHTML = byType.map((r, i) => {
        const pct = totPrice > 0 ? ((Number(r.total_price) / totPrice) * 100) : 0;
        const barW = maxTypePrice > 0 ? ((Number(r.total_price) / maxTypePrice) * 100) : 0;
        return `<tr>
            <td>${i + 1}</td>
            <td><span class="badge badge-type">${escHtml(r.type)}</span></td>
            <td class="text-end">${fmtInt(r.items)}</td>
            <td class="text-end">${fmtInt(r.total_qty)}</td>
            <td class="text-end">${fmt(r.total_price)}</td>
            <td><div class="d-flex align-items-center gap-1">
                <div class="progress-bar-custom flex-grow-1"><div class="fill" style="width:${barW}%"></div></div>
                <span class="small text-muted" style="min-width:36px">${pct.toFixed(1)}%</span>
            </div></td>
        </tr>`;
    }).join('');

    $('footIdolDetailType').innerHTML = `<tr>
        <td></td><td>${t('common.total')}</td>
        <td class="text-end">${fmtInt(totItems)}</td>
        <td class="text-end">${fmtInt(totQty)}</td>
        <td class="text-end">${fmt(totPrice)}</td>
        <td><span class="small text-muted">100%</span></td>
    </tr>`;

    // --- By Month bar chart ---
    if (chartIdolDetailMonth) chartIdolDetailMonth.destroy();
    chartIdolDetailMonth = new Chart($('chartIdolDetailMonth').getContext('2d'), {
        type: 'bar',
        data: {
            labels: byMonth.map(r => formatMonth(r.month)),
            datasets: [{
                label: t('common.spending_baht'),
                data: byMonth.map(r => Number(r.total_price)),
                backgroundColor: 'rgba(124,58,237,0.7)',
                borderRadius: 4,
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: { callbacks: { label: ctx => '฿' + fmt(ctx.raw) } }
            },
            scales: { y: { ticks: { callback: v => '฿' + fmt(v) } } }
        }
    });

    // By Month table
    const mTotals = byMonth.reduce((a, r) => {
        a.items += Number(r.items); a.qty += Number(r.total_qty); a.price += Number(r.total_price);
        return a;
    }, { items: 0, qty: 0, price: 0 });

    $('tableIdolDetailMonth').innerHTML = byMonth.map(r => {
        const dateFrom = r.month + '-01';
        const dateTo   = monthLastDay(r.month);
        const url = 'items.php?idol=' + encodeURIComponent(idol) + '&date_from=' + dateFrom + '&date_to=' + dateTo;
        return `<tr>
            <td><a href="${url}" class="text-decoration-none">${formatMonth(r.month)}</a></td>
            <td class="text-end">${fmtInt(r.items)}</td>
            <td class="text-end">${fmtInt(r.total_qty)}</td>
            <td class="text-end">${fmt(r.total_price)}</td>
        </tr>`;
    }).join('');

    $('footIdolDetailMonth').innerHTML = `<tr>
        <td>${t('common.total')}</td>
        <td class="text-end">${fmtInt(mTotals.items)}</td>
        <td class="text-end">${fmtInt(mTotals.qty)}</td>
        <td class="text-end">${fmt(mTotals.price)}</td>
    </tr>`;
}

function hideIdolDetail() {
    $('idolDetailView').style.display = 'none';
    $('idolMainView').style.display = 'block';
}

// --- Group Report ---
async function loadGroup() {
    const res = await fetch(rq('report_by_group')).then(r => r.json());
    groupData = res.data;
    const grandTotal = groupData.reduce((s, r) => s + Number(r.total_price), 0);
    const maxPrice = groupData.length > 0 ? Number(groupData[0].total_price) : 1;

    // Pie chart
    if (chartGroupPie) chartGroupPie.destroy();
    chartGroupPie = new Chart($('chartGroupPie').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: groupData.map(r => r.name),
            datasets: [{
                data: groupData.map(r => Number(r.total_price)),
                backgroundColor: COLORS.slice(0, groupData.length),
                borderWidth: 2, borderColor: '#fff',
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11 } } },
                tooltip: { callbacks: { label: ctx => {
                    const pct = ((ctx.raw / grandTotal) * 100).toFixed(1);
                    return `${ctx.label}: ฿${fmt(ctx.raw)} (${pct}%)`;
                }}}
            }
        }
    });

    // Category badges
    const catBadge = cat => {
        const cls = {group:'badge-group',unit:'badge-unit',solo:'badge-solo'}[cat] || 'bg-secondary';
        const label = cat === 'solo' ? 'Solo' : cat.charAt(0).toUpperCase() + cat.slice(1);
        return `<span class="badge ${cls}">${label}</span>`;
    };

    // Table
    const totals = groupData.reduce((a, r) => {
        a.items += Number(r.items); a.qty += Number(r.total_qty); a.price += Number(r.total_price);
        return a;
    }, { items:0, qty:0, price:0 });

    $('tableGroup').innerHTML = groupData.map((r, i) => {
        const rank = i + 1;
        const pct = grandTotal > 0 ? ((Number(r.total_price) / grandTotal) * 100) : 0;
        const barW = maxPrice > 0 ? ((Number(r.total_price) / maxPrice) * 100) : 0;
        const rankClass = rank <= 3 ? `rank-${rank}` : '';
        const medal = rank <= 3 ? ` <i class="bi bi-trophy-fill rank-${rank}"></i>` : '';
        return `<tr style="cursor:pointer" onclick="showGroupMembers(${i})">
            <td class="${rankClass}">${rank}</td>
            <td><strong>${escHtml(r.name)}</strong>${medal}</td>
            <td>${catBadge(r.category)}</td>
            <td class="text-end">${fmtInt(r.items)}</td>
            <td class="text-end">${fmtInt(r.total_qty)}</td>
            <td class="text-end">${fmt(r.total_price)}</td>
            <td><div class="d-flex align-items-center gap-1">
                <div class="progress-bar-custom flex-grow-1"><div class="fill" style="width:${barW}%"></div></div>
                <span class="small text-muted" style="min-width:40px">${pct.toFixed(1)}%</span>
            </div></td>
        </tr>`;
    }).join('');

    $('footGroup').innerHTML = `<tr>
        <td></td><td>${t('common.total')}</td><td></td>
        <td class="text-end">${fmtInt(totals.items)}</td>
        <td class="text-end">${fmtInt(totals.qty)}</td>
        <td class="text-end">${fmt(totals.price)}</td>
        <td><span class="small text-muted">100%</span></td>
    </tr>`;
}

async function showGroupMembers(idx) {
    const group = groupData[idx];
    if (!group) {
        $('groupDetailCard').style.display = 'none';
        return;
    }

    $('groupDetailName').textContent = group.name;
    $('groupDetailCard').style.display = 'block';

    // Prefer the v5 endpoint: returns primary members + sub-unit memberships + monthly.
    let detail = null;
    if (group.group_id) {
        const res = await fetch(rq('report_group_detail', { group_id: group.group_id })).then(r => r.json());
        if (!res.error) detail = res;
    }

    let members = detail ? detail.members : null;
    if (!members) {
        // Legacy fallback — derive members by name (for solo / unmapped buckets)
        const res = await fetch(rq('report_idol')).then(r => r.json());
        const memberSet = new Set(group.members || []);
        members = (res.data || []).filter(r => memberSet.has(r.idol));
    }
    members.sort((a, b) => Number(b.total_price) - Number(a.total_price));

    const groupTotal = Number(group.total_price);
    const maxP = members.length > 0 ? Number(members[0].total_price) : 1;

    $('tableGroupDetail').innerHTML = members.map((r, i) => {
        const pct = groupTotal > 0 ? ((Number(r.total_price) / groupTotal) * 100) : 0;
        const barW = maxP > 0 ? ((Number(r.total_price) / maxP) * 100) : 0;
        const displayName = r.display || r.idol || '';
        return `<tr>
            <td>${i + 1}</td>
            <td><a href="#" class="text-decoration-none fw-semibold" onclick="event.stopPropagation();document.querySelector('[data-bs-target=\\'#tabIdol\\']').click();setTimeout(()=>showIdolDetail('${escJs(r.idol || displayName)}'),200);return false">${escHtml(displayName)}</a></td>
            <td class="text-end">${fmtInt(r.items)}</td>
            <td class="text-end">${fmtInt(r.total_qty)}</td>
            <td class="text-end">${fmt(r.total_price)}</td>
            <td><div class="d-flex align-items-center gap-1">
                <div class="progress-bar-custom flex-grow-1"><div class="fill" style="width:${barW}%"></div></div>
                <span class="small text-muted" style="min-width:36px">${pct.toFixed(1)}%</span>
            </div></td>
        </tr>`;
    }).join('');

    // Sub-units (non-primary memberships) — v5 feature
    if (detail && Array.isArray(detail.sub_units) && detail.sub_units.length > 0) {
        renderGroupSubUnits(detail.sub_units);
    } else {
        const su = $('groupSubUnits');
        if (su) su.style.display = 'none';
    }
}

function renderGroupSubUnits(units) {
    let card = $('groupSubUnits');
    if (!card) {
        const detailCard = $('groupDetailCard');
        if (!detailCard) return;
        const div = document.createElement('div');
        div.id = 'groupSubUnits';
        div.className = 'mt-2 small';
        detailCard.appendChild(div);
        card = div;
    }
    card.style.display = '';
    card.innerHTML = `
        <div class="text-muted mb-1"><i class="bi bi-people"></i> Sub-unit / project members in this group:</div>
        ${units.map(u => {
            const display = u.display_hint ? `${u.idol} [${u.display_hint}]` : u.idol;
            const range = `${u.start_date || '—'} → ${u.end_date || 'current'}`;
            return `<div class="d-flex justify-content-between border-bottom py-1">
                <span>${escHtml(display)}</span>
                <span class="text-muted">${range}</span>
            </div>`;
        }).join('')}
    `;
}

// --- Company Report ---
async function loadCompany() {
    const res = await fetch(rq('report_by_company')).then(r => r.json());
    companyData = res.data;
    const grandTotal = companyData.reduce((s, r) => s + Number(r.total_price), 0);
    const maxPrice = companyData.length > 0 ? Number(companyData[0].total_price) : 1;

    // Pie chart
    if (chartCompanyPie) chartCompanyPie.destroy();
    chartCompanyPie = new Chart($('chartCompanyPie').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: companyData.map(r => r.name),
            datasets: [{
                data: companyData.map(r => Number(r.total_price)),
                backgroundColor: COLORS.slice(0, companyData.length),
                borderWidth: 2, borderColor: '#fff',
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11 } } },
                tooltip: { callbacks: { label: ctx => {
                    const pct = ((ctx.raw / grandTotal) * 100).toFixed(1);
                    return `${ctx.label}: ฿${fmt(ctx.raw)} (${pct}%)`;
                }}}
            }
        }
    });

    // Table
    const totals = companyData.reduce((a, r) => {
        a.items += Number(r.items); a.qty += Number(r.total_qty); a.price += Number(r.total_price);
        return a;
    }, { items:0, qty:0, price:0 });

    $('tableCompany').innerHTML = companyData.map((r, i) => {
        const rank = i + 1;
        const pct = grandTotal > 0 ? ((Number(r.total_price) / grandTotal) * 100) : 0;
        const barW = maxPrice > 0 ? ((Number(r.total_price) / maxPrice) * 100) : 0;
        const rankClass = rank <= 3 ? `rank-${rank}` : '';
        const medal = rank <= 3 ? ` <i class="bi bi-trophy-fill rank-${rank}"></i>` : '';
        return `<tr style="cursor:pointer" onclick="showCompanyGroups(${i})">
            <td class="${rankClass}">${rank}</td>
            <td><strong>${escHtml(r.name)}</strong>${medal}</td>
            <td class="text-end">${fmtInt(r.items)}</td>
            <td class="text-end">${fmtInt(r.total_qty)}</td>
            <td class="text-end">${fmt(r.total_price)}</td>
            <td><div class="d-flex align-items-center gap-1">
                <div class="progress-bar-custom flex-grow-1"><div class="fill" style="width:${barW}%"></div></div>
                <span class="small text-muted" style="min-width:40px">${pct.toFixed(1)}%</span>
            </div></td>
        </tr>`;
    }).join('');

    $('footCompany').innerHTML = `<tr>
        <td></td><td>${t('common.total')}</td>
        <td class="text-end">${fmtInt(totals.items)}</td>
        <td class="text-end">${fmtInt(totals.qty)}</td>
        <td class="text-end">${fmt(totals.price)}</td>
        <td><span class="small text-muted">100%</span></td>
    </tr>`;
}

function showCompanyGroups(idx) {
    const company = companyData[idx];
    if (!company || !company.groups || company.groups.length === 0) {
        $('companyDetailCard').style.display = 'none';
        return;
    }

    $('companyDetailName').textContent = company.name;
    $('companyDetailCard').style.display = 'block';

    const companyTotal = Number(company.total_price);
    const maxP = company.groups.length > 0 ? Number(company.groups[0].total_price) : 1;

    const catBadge = cat => {
        const cls = {group:'badge-group',unit:'badge-unit'}[cat] || 'bg-secondary';
        const label = cat.charAt(0).toUpperCase() + cat.slice(1);
        return `<span class="badge ${cls}">${label}</span>`;
    };

    $('tableCompanyDetail').innerHTML = company.groups.map((r, i) => {
        const pct = companyTotal > 0 ? ((Number(r.total_price) / companyTotal) * 100) : 0;
        const barW = maxP > 0 ? ((Number(r.total_price) / maxP) * 100) : 0;
        return `<tr>
            <td>${i + 1}</td>
            <td>${catBadge(r.category)} <strong>${escHtml(r.name)}</strong></td>
            <td class="text-end">${fmtInt(r.items)}</td>
            <td class="text-end">${fmtInt(r.total_qty)}</td>
            <td class="text-end">${fmt(r.total_price)}</td>
            <td><div class="d-flex align-items-center gap-1">
                <div class="progress-bar-custom flex-grow-1"><div class="fill" style="width:${barW}%"></div></div>
                <span class="small text-muted" style="min-width:36px">${pct.toFixed(1)}%</span>
            </div></td>
        </tr>`;
    }).join('');
}

// --- Type Detail ---
/** Drill into one type (string) or several combined (array, e.g. cheki + pin cheki). */
async function showTypeDetail(typeOrTypes) {
    const types = Array.isArray(typeOrTypes) ? typeOrTypes : [typeOrTypes];
    const multi = types.length > 1;
    $('typeDetailName').innerHTML = multi
        ? types.map(x => `<span class="badge badge-type me-1">${escHtml(x)}</span>`).join('')
        : escHtml(types[0]);
    $('typeMainView').style.display = 'none';
    $('typeDetailView').style.display = 'block';
    $('tableTypeDetail').innerHTML = `<tr><td colspan="8" class="text-center text-muted py-3">${t('common.loading')}</td></tr>`;

    // rq() takes a plain object, so append the repeated type[] keys by hand.
    const url = rq('report_type_detail') + types.map(x => '&type%5B%5D=' + encodeURIComponent(x)).join('');
    const res = await fetch(url).then(r => r.json());
    const members = res.members || [];

    // Per-type split (combined view only)
    const split = $('typeDetSplit');
    const byType = res.by_type || [];
    const splitTotal = byType.reduce((s, r) => s + r.total_price, 0);
    split.innerHTML = multi ? byType.map(r => `<span>
        <i class="bi bi-square-fill" style="color:${COLORS[types.indexOf(r.type) % COLORS.length]}"></i>
        <strong>${escHtml(r.type)}</strong> ฿${fmt(r.total_price)}
        <span class="text-muted">(${splitTotal > 0 ? (r.total_price / splitTotal * 100).toFixed(1) : '0.0'}% · ${fmtInt(r.items)} ${t('common.items')})</span>
    </span>`).join('') : '';
    split.classList.toggle('d-none', !multi);
    split.classList.toggle('d-flex', multi);

    const totItems = members.reduce((s, r) => s + r.items_count, 0);
    const totQty   = members.reduce((s, r) => s + r.total_qty, 0);
    const totPrice = members.reduce((s, r) => s + r.total_price, 0);

    $('typeDetItems').textContent   = fmtInt(totItems);
    $('typeDetQty').textContent     = fmtInt(totQty);
    $('typeDetSpent').textContent   = '฿' + fmt(totPrice);
    $('typeDetMembers').textContent = members.length;

    if (members.length === 0) {
        $('tableTypeDetail').innerHTML = `<tr><td colspan="8" class="text-center text-muted py-3">${t('common.no_data')}</td></tr>`;
        $('footTypeDetail').innerHTML = '';
        return;
    }

    const maxP = members[0].total_price;
    $('tableTypeDetail').innerHTML = members.map((m, i) => {
        const pct = totPrice > 0 ? ((m.total_price / totPrice) * 100) : 0;
        const barW = maxP > 0 ? ((m.total_price / maxP) * 100) : 0;
        return `<tr>
            <td>${i + 1}</td>
            <td><a href="#" class="text-decoration-none fw-semibold"
                onclick="document.querySelector('[data-bs-target=\\'#tabIdol\\']').click();setTimeout(()=>showIdolDetail('${escJs(m.member)}'),200);return false">${escHtml(m.member)}</a></td>
            <td class="text-muted">${m.group ? escHtml(m.group) : '-'}</td>
            <td class="text-muted">${m.company ? escHtml(m.company) : '-'}</td>
            <td class="text-end">${fmtInt(m.items_count)}</td>
            <td class="text-end">${fmtInt(m.total_qty)}</td>
            <td class="text-end">${fmt(m.total_price)}</td>
            <td><div class="d-flex align-items-center gap-1">
                <div class="progress-bar-custom flex-grow-1"><div class="fill" style="width:${barW}%"></div></div>
                <span class="small text-muted" style="min-width:40px">${pct.toFixed(1)}%</span>
            </div></td>
        </tr>`;
    }).join('');

    $('footTypeDetail').innerHTML = `<tr>
        <td></td><td>${t('common.total')}</td><td></td><td></td>
        <td class="text-end">${fmtInt(totItems)}</td>
        <td class="text-end">${fmtInt(totQty)}</td>
        <td class="text-end">${fmt(totPrice)}</td>
        <td><span class="small text-muted">100%</span></td>
    </tr>`;

    // --- Monthly Breakdown for Type ---
    const byMonth = res.by_month || [];
    // Combined view: one stacked dataset per type so the split per month stays visible.
    const datasets = multi
        ? types.map((ty, i) => {
            const m = {};
            (res.by_month_type || []).forEach(r => { if (r.type === ty) m[r.month] = r.total_price; });
            return {
                label: ty,
                data: byMonth.map(r => m[r.month] || 0),
                backgroundColor: COLORS[i % COLORS.length],
                stack: 'types',
            };
        })
        : [{
            label: t('common.spending_baht'),
            data: byMonth.map(r => Number(r.total_price)),
            backgroundColor: 'rgba(124,58,237,0.7)',
            borderRadius: 4,
        }];
    if (chartTypeDetailMonth) chartTypeDetailMonth.destroy();
    chartTypeDetailMonth = new Chart($('chartTypeDetailMonth').getContext('2d'), {
        type: 'bar',
        data: { labels: byMonth.map(r => formatMonth(r.month)), datasets },
        options: {
            responsive: true, maintainAspectRatio: false,
            interaction: multi ? { mode: 'index', intersect: false } : undefined,
            plugins: {
                legend: { display: multi },
                tooltip: { callbacks: { label: ctx => (multi ? ctx.dataset.label + ': ' : '') + '฿' + fmt(ctx.raw) } }
            },
            scales: {
                x: { stacked: multi },
                y: { stacked: multi, ticks: { callback: v => '฿' + fmt(v) } },
            }
        }
    });

    const mTotals = byMonth.reduce((a, r) => {
        a.items += Number(r.items); a.qty += Number(r.total_qty); a.price += Number(r.total_price);
        return a;
    }, { items: 0, qty: 0, price: 0 });

    $('tableTypeDetailMonth').innerHTML = byMonth.map(r => {
        const dateFrom = r.month + '-01';
        const dateTo = monthLastDay(r.month);
        const url = 'items.php?' + types.map(x => 'type%5B%5D=' + encodeURIComponent(x)).join('&') + '&date_from=' + dateFrom + '&date_to=' + dateTo;
        return `<tr>
            <td><a href="${url}" class="text-decoration-none">${formatMonth(r.month)}</a></td>
            <td class="text-end">${fmtInt(r.items)}</td>
            <td class="text-end">${fmtInt(r.total_qty)}</td>
            <td class="text-end">${fmt(r.total_price)}</td>
        </tr>`;
    }).join('') || `<tr><td colspan="4" class="text-center text-muted py-2">${t('common.no_data')}</td></tr>`;

    $('footTypeDetailMonth').innerHTML = `<tr>
        <td>${t('common.total')}</td>
        <td class="text-end">${fmtInt(mTotals.items)}</td>
        <td class="text-end">${fmtInt(mTotals.qty)}</td>
        <td class="text-end">${fmt(mTotals.price)}</td>
    </tr>`;
}

function hideTypeDetail() {
    $('typeDetailView').style.display = 'none';
    $('typeMainView').style.display = 'block';
}

// =====================================================================
//  Shared helpers for the new report tabs
// =====================================================================
function makeDoughnut(prev, id, labels, data) {
    if (prev) prev.destroy();
    const total = data.reduce((s, v) => s + Number(v), 0);
    return new Chart($(id).getContext('2d'), {
        type: 'doughnut',
        data: { labels, datasets: [{ data, backgroundColor: COLORS.slice(0, labels.length), borderWidth: 2, borderColor: '#fff' }] },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: {
                legend: { position: 'right', labels: { boxWidth: 12, font: { size: 11 } } },
                tooltip: { callbacks: { label: ctx => {
                    const pct = total > 0 ? ((ctx.raw / total) * 100).toFixed(1) : 0;
                    return `${ctx.label}: ฿${fmt(ctx.raw)} (${pct}%)`;
                }}}
            }
        }
    });
}
function barOptsBaht() {
    return {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => '฿' + fmt(ctx.raw) } } },
        scales: { y: { ticks: { callback: v => '฿' + fmt(v) } } }
    };
}

// =====================================================================
//  #1 Overview
// =====================================================================
async function loadOverview() {
    const res = await fetch(rq('report_dashboard')).then(r => r.json());
    (res.years || []).forEach(addRangeYear);   // unfiltered list, so safe to add on every load
    const k = res.kpis || {};
    $('ovSpent').textContent = '฿' + fmt(k.total_spent || 0);
    $('ovSpentSub').textContent = t('report.ov_active_months', { n: k.active_months || 0 });
    $('ovItems').textContent = fmtInt(k.total_items || 0);
    $('ovItemsSub').textContent = t('report.ov_qty', { n: fmtInt(k.total_qty || 0) });
    $('ovAvgMonth').textContent = '฿' + fmt(k.avg_per_month || 0);
    $('ovAvgMonthSub').textContent = t('report.ov_top_type', { type: (k.top_type || '-') });
    $('ovMom').textContent = '฿' + fmt(k.latest_month_spent || 0);
    const mom = k.mom_change_pct;
    if (mom === null || mom === undefined) {
        $('ovMomSub').innerHTML = '&nbsp;';
    } else {
        const up = mom >= 0;
        $('ovMomSub').innerHTML = `<span class="${up ? 'text-success' : 'text-danger'}"><i class="bi bi-arrow-${up ? 'up' : 'down'}"></i> ${Math.abs(mom).toFixed(1)}% ${t('report.vs_prev')}</span>`;
    }

    const monthly = res.monthly || [];
    if (chartOvMonthly) chartOvMonthly.destroy();
    chartOvMonthly = new Chart($('chartOvMonthly').getContext('2d'), {
        type: 'bar',
        data: {
            labels: monthly.map(r => formatMonth(r.month)),
            datasets: [{ label: t('common.spending_baht'), data: monthly.map(r => Number(r.total_price)), backgroundColor: 'rgba(124,58,237,0.7)', borderRadius: 4 }]
        },
        options: barOptsBaht()
    });

    $('ovTopMembers').innerHTML = (res.top_members || []).map((r, i) =>
        `<li class="list-group-item d-flex justify-content-between py-1"><span>${i + 1}. ${escHtml(r.display || r.idol)}</span><strong>฿${fmt(r.total_price)}</strong></li>`
    ).join('') || `<li class="list-group-item text-muted">${t('common.no_data')}</li>`;

    $('ovHighlights').innerHTML = `
        <li class="list-group-item d-flex justify-content-between py-1"><span><i class="bi bi-person-hearts text-primary"></i> ${t('report.hl_top_member')}</span><strong>${escHtml(k.top_member || '-')}</strong></li>
        <li class="list-group-item d-flex justify-content-between py-1"><span><i class="bi bi-diagram-3 text-primary"></i> ${t('report.hl_top_group')}</span><strong>${escHtml(k.top_group || '-')}</strong></li>
        <li class="list-group-item d-flex justify-content-between py-1"><span><i class="bi bi-tags text-primary"></i> ${t('report.hl_top_type')}</span><strong>${escHtml(k.top_type || '-')}</strong></li>
        <li class="list-group-item d-flex justify-content-between py-1"><span><i class="bi bi-calendar3 text-primary"></i> ${t('report.hl_latest_month')}</span><strong>${k.latest_month ? formatMonth(k.latest_month) : '-'}</strong></li>`;

    const byType = res.by_type || [];
    chartOvType = makeDoughnut(chartOvType, 'chartOvType', byType.slice(0, 10).map(r => r.type), byType.slice(0, 10).map(r => Number(r.total_price)));
    const byCompany = res.by_company || [];
    chartOvCompany = makeDoughnut(chartOvCompany, 'chartOvCompany', byCompany.map(r => r.name), byCompany.map(r => Number(r.total_price)));
}

// =====================================================================
//  #5 Trends (cumulative + MoM growth + forecast)
// =====================================================================
async function loadTrends() {
    const res = await fetch(rq('report_monthly')).then(r => r.json());
    const data = res.data || [];

    let cum = 0;
    const cumData = data.map(r => { cum += Number(r.total_price); return cum; });
    $('trCumulative').textContent = '฿' + fmt(cum);

    let best = null;
    data.forEach(r => { if (!best || Number(r.total_price) > Number(best.total_price)) best = r; });
    $('trBest').textContent = best ? `${formatMonth(best.month)} · ฿${fmt(best.total_price)}` : '-';

    const growth = [];
    for (let i = 1; i < data.length; i++) {
        const prev = Number(data[i - 1].total_price);
        growth.push(prev > 0 ? ((Number(data[i].total_price) - prev) / prev * 100) : null);
    }
    const validG = growth.filter(g => g !== null);
    const avgG = validG.length ? validG.reduce((s, g) => s + g, 0) / validG.length : null;
    $('trGrowth').textContent = avgG === null ? '-' : (avgG >= 0 ? '+' : '') + avgG.toFixed(1) + '%';

    const now = new Date();
    const ym = `${now.getFullYear()}-${String(now.getMonth() + 1).padStart(2, '0')}`;
    const cur = data.find(r => r.month === ym);
    if (cur) {
        const dim = new Date(now.getFullYear(), now.getMonth() + 1, 0).getDate();
        const day = now.getDate();
        const proj = Number(cur.total_price) / day * dim;
        $('trForecast').textContent = '฿' + fmt(proj);
        $('trForecastSub').textContent = t('report.tr_so_far', { spent: '฿' + fmt(cur.total_price), day, dim });
    } else {
        $('trForecast').textContent = '—';
        $('trForecastSub').textContent = t('report.tr_no_orders');
    }

    if (chartTrendCumulative) chartTrendCumulative.destroy();
    chartTrendCumulative = new Chart($('chartTrendCumulative').getContext('2d'), {
        type: 'line',
        data: {
            labels: data.map(r => formatMonth(r.month)),
            datasets: [{ label: t('report.tr_cumulative_label'), data: cumData, borderColor: '#7c3aed', backgroundColor: 'rgba(124,58,237,0.1)', fill: true, tension: 0.3, pointRadius: 2 }]
        },
        options: barOptsBaht()
    });

    if (chartTrendMoM) chartTrendMoM.destroy();
    chartTrendMoM = new Chart($('chartTrendMoM').getContext('2d'), {
        type: 'bar',
        data: {
            labels: data.slice(1).map(r => formatMonth(r.month)),
            datasets: [{ label: t('report.tr_mom_chart'), data: growth, backgroundColor: growth.map(g => g >= 0 ? 'rgba(16,163,74,0.7)' : 'rgba(220,38,38,0.7)'), borderRadius: 4 }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ctx.raw === null ? 'n/a' : ctx.raw.toFixed(1) + '%' } } },
            scales: { y: { ticks: { callback: v => v + '%' } } }
        }
    });
}

// =====================================================================
//  #6 Seasonality (day-of-week + month-of-year)
// =====================================================================
function seasonRow(label, r, total) {
    const pct = total > 0 ? (Number(r.total_price) / total * 100) : 0;
    return `<tr>
        <td>${label}</td>
        <td class="text-end">${fmtInt(r.items)}</td>
        <td class="text-end">${fmtInt(r.total_qty)}</td>
        <td class="text-end">${fmt(r.total_price)}</td>
        <td><div class="d-flex align-items-center gap-1">
            <div class="progress-bar-custom flex-grow-1"><div class="fill" style="width:${pct}%"></div></div>
            <span class="small text-muted" style="min-width:36px">${pct.toFixed(1)}%</span>
        </div></td>
    </tr>`;
}
async function loadSeasonality() {
    const res = await fetch(rq('report_seasonality')).then(r => r.json());

    const dowsLong = tArr('date.weekdays_long');
    const dowsShort = tArr('date.weekdays');
    const wkMap = {}; (res.weekday || []).forEach(r => wkMap[r.dow] = r);
    const wkFull = dowsLong.map((n, i) => wkMap[i] || { dow: i, items: 0, total_qty: 0, total_price: 0 });
    const wkTotal = wkFull.reduce((s, r) => s + Number(r.total_price), 0);
    if (chartSeasonWeekday) chartSeasonWeekday.destroy();
    chartSeasonWeekday = new Chart($('chartSeasonWeekday').getContext('2d'), {
        type: 'bar',
        data: { labels: dowsShort, datasets: [{ data: wkFull.map(r => Number(r.total_price)), backgroundColor: 'rgba(124,58,237,0.7)', borderRadius: 4 }] },
        options: barOptsBaht()
    });
    $('tableSeasonWeekday').innerHTML = wkFull.map((r, i) => seasonRow(dowsLong[i], r, wkTotal)).join('');

    const monthsLong = tArr('date.months_long');
    const monthsShort = tArr('date.months');
    const moyMap = {}; (res.month_of_year || []).forEach(r => moyMap[r.moy] = r);
    const moyFull = monthsLong.map((n, i) => moyMap[i + 1] || { moy: i + 1, items: 0, total_qty: 0, total_price: 0 });
    const moyTotal = moyFull.reduce((s, r) => s + Number(r.total_price), 0);
    if (chartSeasonMonth) chartSeasonMonth.destroy();
    chartSeasonMonth = new Chart($('chartSeasonMonth').getContext('2d'), {
        type: 'bar',
        data: { labels: monthsShort, datasets: [{ data: moyFull.map(r => Number(r.total_price)), backgroundColor: 'rgba(236,72,153,0.7)', borderRadius: 4 }] },
        options: barOptsBaht()
    });
    $('tableSeasonMonth').innerHTML = moyFull.map((r, i) => seasonRow(monthsLong[i], r, moyTotal)).join('');
}

// =====================================================================
//  #7 Compare two members
// =====================================================================
function summarize(arr) {
    return (arr || []).reduce((a, r) => { a.items += Number(r.items); a.qty += Number(r.total_qty); a.price += Number(r.total_price); return a; }, { items: 0, qty: 0, price: 0 });
}
function cmpCard(name, s, color) {
    return `<div class="col-md-6"><div class="card p-3">
        <div class="fw-bold mb-2" style="color:${color}">${escHtml(name)}</div>
        <div class="row text-center g-0">
            <div class="col"><div class="small text-muted">${t('common.items')}</div><div class="fw-bold">${fmtInt(s.items)}</div></div>
            <div class="col"><div class="small text-muted">${t('common.qty')}</div><div class="fw-bold">${fmtInt(s.qty)}</div></div>
            <div class="col"><div class="small text-muted">${t('report.cmp_spent')}</div><div class="fw-bold">฿${fmt(s.price)}</div></div>
            <div class="col"><div class="small text-muted">${t('report.cmp_avg_item')}</div><div class="fw-bold">฿${fmt(s.items > 0 ? Math.round(s.price / s.items) : 0)}</div></div>
        </div>
    </div></div>`;
}
async function initCompare() {
    // Idempotent: reloadAllReportTabs() calls this again when the exclusion mode
    // flips (the member list itself changes), so the A/B choice must survive and the
    // change listeners must not stack up.
    const prevA = cmpMembers[+($('cmpSelA').value || 0)]?.idol;
    const prevB = cmpMembers[+($('cmpSelB').value || 0)]?.idol;

    const res = await fetch(rq('report_idol')).then(r => r.json());
    cmpMembers = (res.data || []).filter(r => r.idol && r.idol !== '-');
    const opts = cmpMembers.map((r, i) => `<option value="${i}">${escHtml(r.display || r.idol)}</option>`).join('');
    $('cmpSelA').innerHTML = opts;
    $('cmpSelB').innerHTML = opts;

    const idxA = prevA ? cmpMembers.findIndex(m => m.idol === prevA) : -1;
    const idxB = prevB ? cmpMembers.findIndex(m => m.idol === prevB) : -1;
    $('cmpSelA').value = idxA >= 0 ? idxA : 0;
    $('cmpSelB').value = idxB >= 0 ? idxB : (cmpMembers.length > 1 ? 1 : 0);

    if (!$('cmpSelA')._cmpBound) {
        $('cmpSelA').addEventListener('change', loadCompare);
        $('cmpSelB').addEventListener('change', loadCompare);
        $('cmpSelA')._cmpBound = true;
    }
    if (cmpMembers.length) loadCompare();
}
async function loadCompare() {
    const a = cmpMembers[+$('cmpSelA').value];
    const b = cmpMembers[+$('cmpSelB').value];
    if (!a || !b) return;
    const [da, db] = await Promise.all([
        fetch(rq('report_idol_detail', { idol: a.idol })).then(r => r.json()),
        fetch(rq('report_idol_detail', { idol: b.idol })).then(r => r.json())
    ]);

    $('cmpCards').innerHTML = cmpCard(a.display || a.idol, summarize(da.by_type), 'var(--primary)')
                            + cmpCard(b.display || b.idol, summarize(db.by_type), '#ec4899');

    // Monthly comparison (union of months)
    const months = [...new Set([...(da.by_month || []).map(r => r.month), ...(db.by_month || []).map(r => r.month)])].sort();
    const mapA = {}; (da.by_month || []).forEach(r => mapA[r.month] = Number(r.total_price));
    const mapB = {}; (db.by_month || []).forEach(r => mapB[r.month] = Number(r.total_price));
    if (chartCompareMonth) chartCompareMonth.destroy();
    chartCompareMonth = new Chart($('chartCompareMonth').getContext('2d'), {
        type: 'line',
        data: {
            labels: months.map(formatMonth),
            datasets: [
                { label: a.display || a.idol, data: months.map(m => mapA[m] || 0), borderColor: '#7c3aed', backgroundColor: '#7c3aed', tension: 0.3, pointRadius: 2 },
                { label: b.display || b.idol, data: months.map(m => mapB[m] || 0), borderColor: '#ec4899', backgroundColor: '#ec4899', tension: 0.3, pointRadius: 2 }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
            plugins: { tooltip: { callbacks: { label: ctx => ctx.dataset.label + ': ฿' + fmt(ctx.raw) } } },
            scales: { y: { ticks: { callback: v => '฿' + fmt(v) } } }
        }
    });

    // Type comparison (union of types)
    const types = [...new Set([...(da.by_type || []).map(r => r.type), ...(db.by_type || []).map(r => r.type)])];
    const tA = {}; (da.by_type || []).forEach(r => tA[r.type] = Number(r.total_price));
    const tB = {}; (db.by_type || []).forEach(r => tB[r.type] = Number(r.total_price));
    if (chartCompareType) chartCompareType.destroy();
    chartCompareType = new Chart($('chartCompareType').getContext('2d'), {
        type: 'bar',
        data: {
            labels: types,
            datasets: [
                { label: a.display || a.idol, data: types.map(t => tA[t] || 0), backgroundColor: '#7c3aed' },
                { label: b.display || b.idol, data: types.map(t => tB[t] || 0), backgroundColor: '#ec4899' }
            ]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { tooltip: { callbacks: { label: ctx => ctx.dataset.label + ': ฿' + fmt(ctx.raw) } } },
            scales: { y: { ticks: { callback: v => '฿' + fmt(v) } } }
        }
    });
}

// =====================================================================
//  #3 By Unit
// =====================================================================
async function loadUnit() {
    const res = await fetch(rq('report_by_unit')).then(r => r.json());
    unitData = res.data || [];
    if (unitData.length === 0) {
        $('tableUnit').innerHTML = `<tr><td colspan="8" class="text-center text-muted py-3">${t('report.un_no_data')}</td></tr>`;
        $('footUnit').innerHTML = '';
        if (chartUnitPie) { chartUnitPie.destroy(); chartUnitPie = null; }
        return;
    }
    const grand = unitData.reduce((s, r) => s + Number(r.total_price), 0);
    const maxP = Number(unitData[0].total_price) || 1;
    chartUnitPie = makeDoughnut(chartUnitPie, 'chartUnitPie', unitData.slice(0, 10).map(r => r.name), unitData.slice(0, 10).map(r => Number(r.total_price)));

    $('tableUnit').innerHTML = unitData.map((r, i) => {
        const rank = i + 1;
        const pct = grand > 0 ? (Number(r.total_price) / grand * 100) : 0;
        const barW = maxP > 0 ? (Number(r.total_price) / maxP * 100) : 0;
        const rankClass = rank <= 3 ? `rank-${rank}` : '';
        const medal = rank <= 3 ? ` <i class="bi bi-trophy-fill rank-${rank}"></i>` : '';
        return `<tr>
            <td class="${rankClass}">${rank}</td>
            <td><strong>${escHtml(r.name)}</strong>${medal}</td>
            <td class="text-muted">${r.parent ? escHtml(r.parent) : '-'}</td>
            <td class="text-end">${fmtInt(r.members)}</td>
            <td class="text-end">${fmtInt(r.items)}</td>
            <td class="text-end">${fmtInt(r.total_qty)}</td>
            <td class="text-end">${fmt(r.total_price)}</td>
            <td><div class="d-flex align-items-center gap-1">
                <div class="progress-bar-custom flex-grow-1"><div class="fill" style="width:${barW}%"></div></div>
                <span class="small text-muted" style="min-width:40px">${pct.toFixed(1)}%</span>
            </div></td>
        </tr>`;
    }).join('');

    const ut = unitData.reduce((a, r) => { a.items += r.items; a.qty += r.total_qty; a.price += Number(r.total_price); return a; }, { items: 0, qty: 0, price: 0 });
    $('footUnit').innerHTML = `<tr>
        <td></td><td>${t('common.total')}</td><td></td><td></td>
        <td class="text-end">${fmtInt(ut.items)}</td>
        <td class="text-end">${fmtInt(ut.qty)}</td>
        <td class="text-end">${fmt(ut.price)}</td>
        <td><span class="small text-muted">100%</span></td>
    </tr>`;
}

// =====================================================================
//  #2 By Event (event_date + lead time)
// =====================================================================
function evDateRange(r) { return r.end_date && r.end_date !== r.event_date ? `${r.event_date} – ${r.end_date}` : r.event_date; }
async function loadEvent() {
    const res = await fetch(rq('report_event')).then(r => r.json());
    const named   = res.named   || [];
    const unlinked = res.unlinked || [];
    const allData  = [...named, ...unlinked];
    const lt = res.lead_time || {};

    $('evCount').textContent = fmtInt(named.length);
    $('evLead').textContent = (lt.avg_days !== null && lt.avg_days !== undefined) ? lt.avg_days + ' ' + t('report.days_suffix') : '-';
    $('evLeadRange').textContent = (lt.min_days !== null && lt.min_days !== undefined) ? `${lt.min_days} – ${lt.max_days} ${t('report.days_suffix')}` : '-';
    $('evNoEvent').textContent = fmtInt(res.no_event || 0);

    const chron = [...allData].reverse();
    if (chartEvent) chartEvent.destroy();
    chartEvent = new Chart($('chartEvent').getContext('2d'), {
        type: 'bar',
        data: {
            labels: chron.map(r => r.event_name ? `${r.event_name} (${evDateRange(r)})` : evDateRange(r)),
            datasets: [{ data: chron.map(r => Number(r.total_price)), backgroundColor: 'rgba(124,58,237,0.7)', borderRadius: 4 }]
        },
        options: barOptsBaht()
    });

    const namedRows = named.map(r => `<tr>
        <td>
            <a href="items.php?event_id=${r.event_id}" class="text-decoration-none fw-semibold">${escHtml(r.event_name)}</a>
            <div class="text-muted" style="font-size:11px">${evDateRange(r)}</div>
        </td>
        <td class="text-end">${fmtInt(r.items)}</td>
        <td class="text-end">${fmtInt(r.idols)}</td>
        <td class="text-end">${fmtInt(r.total_qty)}</td>
        <td class="text-end">${fmt(r.total_price)}</td>
    </tr>`).join('');

    const unlinkedSection = unlinked.length ? `<tr>
        <td colspan="5" class="py-1 px-2 text-muted" style="font-size:11px;background:#f9fafb">${t('report.ev_unlinked_section')}</td>
    </tr>` + unlinked.map(r => `<tr class="text-muted">
        <td>
            <a href="items.php?date_from=${r.event_date}&date_to=${r.event_date}" class="text-decoration-none text-muted">${r.event_date}</a>
            <span class="badge bg-secondary ms-1" style="font-size:10px">${t('report.ev_unlinked')}</span>
        </td>
        <td class="text-end">${fmtInt(r.items)}</td>
        <td class="text-end">${fmtInt(r.idols)}</td>
        <td class="text-end">${fmtInt(r.total_qty)}</td>
        <td class="text-end">${fmt(r.total_price)}</td>
    </tr>`).join('') : '';

    $('tableEvent').innerHTML = (namedRows + unlinkedSection) || `<tr><td colspan="5" class="text-center text-muted py-3">${t('report.ev_no_items')}</td></tr>`;

    const tot = allData.reduce((a, r) => { a.items += r.items; a.qty += r.total_qty; a.price += Number(r.total_price); return a; }, { items: 0, qty: 0, price: 0 });
    $('footEvent').innerHTML = allData.length ? `<tr>
        <td>${t('common.total')} (${allData.length})</td>
        <td class="text-end">${fmtInt(tot.items)}</td>
        <td></td>
        <td class="text-end">${fmtInt(tot.qty)}</td>
        <td class="text-end">${fmt(tot.price)}</td>
    </tr>` : '';
}

// =====================================================================
//  Event Summary (event-entity view: duration, status, avg spend/day)
// =====================================================================
function esRange(e) { return e.end_date && e.end_date !== e.start_date ? `${e.start_date} – ${e.end_date}` : e.start_date; }
function esStatusBadge(s) {
    const map = {
        upcoming: ['bg-warning text-dark', t('report.es_status_upcoming')],
        ongoing:  ['bg-success',           t('report.es_status_ongoing')],
        past:     ['bg-secondary',         t('report.es_status_past')],
    };
    const [cls, label] = map[s] || map.past;
    return `<span class="badge ${cls}">${label}</span>`;
}
async function loadEventSummary() {
    const res = await fetch(rq('report_event_summary')).then(r => r.json());
    const events = res.events || [];
    const s = res.summary || {};

    $('esTotal').textContent = fmtInt(s.total || 0);
    $('esMultiday').textContent = fmtInt(s.multi_day || 0);
    $('esTotalDays').textContent = fmtInt(s.total_days || 0);
    $('esUpcoming').textContent = fmtInt(s.upcoming || 0);

    $('tableEventSummary').innerHTML = events.map(e => `<tr>
        <td class="text-nowrap">${esRange(e)}</td>
        <td>${e.items > 0 ? `<a href="items.php?event_id=${e.id}" class="text-decoration-none">${escHtml(e.name)}</a>` : escHtml(e.name)}</td>
        <td class="text-center">${fmtInt(e.days)}</td>
        <td class="text-center">${esStatusBadge(e.status)}</td>
        <td class="text-end">${fmtInt(e.items)}</td>
        <td class="text-end">${fmtInt(e.total_qty)}</td>
        <td class="text-end">${fmt(e.total_price)}</td>
        <td class="text-end">${fmt(e.avg_per_day)}</td>
    </tr>`).join('') || `<tr><td colspan="8" class="text-center text-muted py-3">${t('report.es_no_events')}</td></tr>`;

    const tot = events.reduce((a, e) => { a.days += e.days; a.items += e.items; a.qty += e.total_qty; a.price += Number(e.total_price); return a; }, { days: 0, items: 0, qty: 0, price: 0 });
    $('footEventSummary').innerHTML = events.length ? `<tr>
        <td>${t('common.total')} (${events.length})</td>
        <td></td>
        <td class="text-center">${fmtInt(tot.days)}</td>
        <td></td>
        <td class="text-end">${fmtInt(tot.items)}</td>
        <td class="text-end">${fmtInt(tot.qty)}</td>
        <td class="text-end">${fmt(tot.price)}</td>
        <td></td>
    </tr>` : '';
}

// =====================================================================
//  #4 Top Items
// =====================================================================
async function loadTopItems() {
    const res = await fetch(rq('report_top_items')).then(r => r.json());

    $('tableTopExpensive').innerHTML = (res.expensive || []).map((r, i) => `<tr>
        <td>${i + 1}</td>
        <td>${escHtml(r.title)}</td>
        <td>${escHtml(r.idol)}</td>
        <td><span class="badge badge-type">${escHtml(r.type)}</span></td>
        <td class="text-end">${fmt(r.price_per_qty)}</td>
        <td class="text-end">${fmtInt(r.qty)}</td>
        <td class="text-end fw-semibold">${fmt(r.line_total)}</td>
    </tr>`).join('') || `<tr><td colspan="7" class="text-center text-muted py-3">${t('common.no_data')}</td></tr>`;

    $('tableTopFrequent').innerHTML = (res.frequent || []).map((r, i) => `<tr>
        <td>${i + 1}</td>
        <td>${escHtml(r.title)}</td>
        <td class="text-end">${fmtInt(r.items)}</td>
        <td class="text-end">${fmtInt(r.total_qty)}</td>
        <td class="text-end">${fmt(r.total_price)}</td>
    </tr>`).join('') || `<tr><td colspan="5" class="text-center text-muted py-3">${t('common.no_data')}</td></tr>`;

    $('tableTopAvg').innerHTML = (res.avg_price || []).map(r => `<tr>
        <td><span class="badge badge-type">${escHtml(r.type)}</span></td>
        <td class="text-end fw-semibold">${fmt(r.avg_price)}</td>
        <td class="text-end text-muted">${fmt(r.min_price)}</td>
        <td class="text-end text-muted">${fmt(r.max_price)}</td>
        <td class="text-end">${fmtInt(r.items)}</td>
    </tr>`).join('') || `<tr><td colspan="5" class="text-center text-muted py-3">${t('common.no_data')}</td></tr>`;
}

// =====================================================================
//  #8 Inactive members
// =====================================================================
let inactiveData = [];
async function loadInactive() {
    const res = await fetch(rq('report_inactive')).then(r => r.json());
    inactiveData = res.data || [];
    // This loader re-runs on every range / exclusion change — bind the threshold
    // buttons once, and keep whichever threshold the user had picked.
    const btns = document.querySelectorAll('#inactiveThresholds button');
    if (!loadInactive._bound) {
        loadInactive._bound = true;
        btns.forEach(b => b.addEventListener('click', () => {
            btns.forEach(x => x.classList.remove('active'));
            b.classList.add('active');
            renderInactive(+b.dataset.days);
        }));
    }
    const active = document.querySelector('#inactiveThresholds button.active');
    renderInactive(active ? +active.dataset.days : 90);
}
function renderInactive(days) {
    const rows = inactiveData.filter(r => r.days_since !== null && r.days_since >= days);
    $('inactiveSummary').textContent = t('report.in_summary', { n: rows.length, days });
    $('tableInactive').innerHTML = rows.map((r, i) => `<tr>
        <td>${i + 1}</td>
        <td><a href="#" class="text-decoration-none fw-semibold" onclick="document.querySelector('[data-bs-target=\\'#tabIdol\\']').click();setTimeout(()=>showIdolDetail('${escJs(r.idol)}'),200);return false">${escHtml(r.display || r.idol)}</a></td>
        <td>${r.last_order || '-'}</td>
        <td class="text-end">${fmtInt(r.days_since)}</td>
        <td class="text-end">${fmtInt(r.items)}</td>
        <td class="text-end">${fmt(r.total_price)}</td>
    </tr>`).join('') || `<tr><td colspan="6" class="text-center text-muted py-3">${t('report.in_none')}</td></tr>`;
}

function escHtml(s) { const d = document.createElement('div'); d.textContent = s || ''; return d.innerHTML; }
function escJs(s) { return (s || '').replace(/\\/g, '\\\\').replace(/'/g, "\\'"); }
</script>
</body>
</html>
