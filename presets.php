<?php require __DIR__ . '/config.php'; requireAuth(); ?>
<!DOCTYPE html>
<html lang="<?= currentLang() ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="<?= htmlspecialchars(csrfToken()) ?>">
    <title><?= t('presets.title') ?> - Numa Log</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/ui.css?v=<?= APP_VERSION ?>.layout4">
    <script src="assets/responsive-ui.js?v=<?= APP_VERSION ?>.layout2" defer></script>
</head>
<body class="nl-redesign nl-presets">
<?php $navActive = 'presets'; $navTitle = t('presets.title'); require __DIR__ . '/navbar.php'; ?>

<main class="container-fluid nl-main nl-workspace py-3 py-lg-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h1 class="nl-heading mb-0"><?= t('presets.title') ?></h1>
        <button class="btn btn-primary" type="button" id="presetAdd">
            <i class="bi bi-plus-lg" aria-hidden="true"></i> <?= t('presets.add') ?>
        </button>
    </div>
    <p class="text-body-secondary"><?= t('presets.intro') ?></p>

    <div id="presetNotice" class="alert d-none" role="status"></div>
    <div class="card">
        <div class="card-header">
            <label class="form-label small" for="presetSearch"><?= t('common.search') ?></label>
            <input type="search" class="form-control" style="max-width:32rem" id="presetSearch" aria-controls="presetList">
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0 nl-card-table">
                <thead>
                    <tr>
                        <th scope="col" style="width:48px">#</th>
                        <th scope="col"><?= t('presets.name') ?></th>
                        <th scope="col"><?= t('common.type') ?></th>
                        <th scope="col" class="text-end"><?= t('presets.price') ?></th>
                        <th scope="col"><?= t('presets.title_optional') ?></th>
                        <th scope="col" class="text-end"><?= t('types.sort_order') ?></th>
                        <th scope="col" style="width:240px" aria-label="<?= t('common.actions') ?>"></th>
                    </tr>
                </thead>
                <tbody id="presetList">
                    <tr><td colspan="7" class="text-center text-body-secondary py-4"><?= t('common.loading') ?></td></tr>
                </tbody>
            </table>
        </div>
    </div>
</main>

<div class="modal fade" id="presetModal" tabindex="-1" aria-labelledby="presetFormTitle">
    <div class="modal-dialog modal-dialog-scrollable modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title h5" id="presetFormTitle"><?= t('presets.add') ?></h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="<?= t('common.close') ?>"></button>
            </div>
            <div class="modal-body">
                <form id="presetForm">
                    <input type="hidden" name="id">
                    <div class="mb-3">
                        <label class="form-label" for="presetName"><?= t('presets.name') ?></label>
                        <input type="text" class="form-control" id="presetName" name="name" required placeholder="<?= t('presets.name_ph') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="presetType"><?= t('common.type') ?></label>
                        <input type="text" class="form-control" id="presetType" name="type" list="presetTypeList" autocomplete="off" required>
                        <datalist id="presetTypeList"></datalist>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="presetPrice"><?= t('presets.price') ?></label>
                        <input type="number" class="form-control" id="presetPrice" name="price_per_qty" inputmode="decimal" min="0" step="0.01" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="presetTitle"><?= t('presets.title_optional') ?></label>
                        <input type="text" class="form-control" id="presetTitle" name="title" aria-describedby="presetTitleHint">
                        <div class="form-text" id="presetTitleHint"><?= t('presets.title_help') ?></div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="presetSort"><?= t('types.sort_order') ?></label>
                        <input type="number" class="form-control" id="presetSort" name="sort_order" value="0">
                    </div>
                    <div id="presetFormError" class="alert alert-danger d-none mb-0" role="alert"></div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><?= t('common.cancel') ?></button>
                <button type="submit" class="btn btn-primary" id="presetSave" form="presetForm"><?= t('common.save') ?></button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>window.I18N=<?= json_encode(loadLang(), JSON_UNESCAPED_UNICODE) ?>;window.LANG='<?= currentLang() ?>';</script>
<script src="assets/i18n.js?v=<?= APP_VERSION ?>"></script>
<script src="assets/sync.js?v=<?= APP_VERSION ?>"></script>
<script src="assets/presets.js?v=<?= APP_VERSION ?>.spacing2"></script>
</body>
</html>
