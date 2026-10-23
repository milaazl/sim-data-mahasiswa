<?php

declare(strict_types=1);

$formMode = $formMode ?? 'create';
$formAction = $formAction ?? url('students/create.php');
$submitLabel = $submitLabel ?? t('save');
$data = $data ?? [];
$errors = $errors ?? [];
$student = $student ?? null;

$fieldClass = static fn (string $field): string => isset($errors[$field]) ? ' has-error' : '';
$errorText = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? '<p class="field-error">' . e($errors[$field]) . '</p>' : '';
};
$invalid = static fn (string $field): string => isset($errors[$field]) ? ' aria-invalid="true"' : '';
?>
<?php if ($errors !== []): ?>
    <div class="alert alert-error form-alert" role="alert">
        <?= icon('alert-circle') ?>
        <div>
            <strong><?= e(t('error_general')) ?></strong>
            <ul>
                <?php foreach (array_unique(array_values($errors)) as $errorMessage): ?>
                    <li><?= e($errorMessage) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<form method="post" action="<?= e($formAction) ?>" class="student-form" id="student-form">
    <?= csrf_field() ?>

    <section class="form-section">
        <div class="form-section-head">
            <span class="form-section-icon"><?= icon('user') ?></span>
            <div>
                <h3><?= e(t('section_identity')) ?></h3>
                <p><?= e(t('section_identity_desc')) ?></p>
            </div>
        </div>

        <div class="form-grid">
            <div class="field<?= $fieldClass('nim') ?>">
                <label for="nim"><?= e(t('nim')) ?> <span class="required">*</span></label>
                <input
                    type="text"
                    id="nim"
                    name="nim"
                    value="<?= e($data['nim'] ?? '') ?>"
                    placeholder="<?= e(t('nim_placeholder')) ?>"
                    inputmode="numeric"
                    pattern="[0-9]{8,15}"
                    maxlength="15"
                    autocomplete="off"
                    required
                    <?= $invalid('nim') ?>
                >
                <?= $errorText('nim') ?>
            </div>

            <div class="field<?= $fieldClass('nama') ?>">
                <label for="nama"><?= e(t('full_name')) ?> <span class="required">*</span></label>
                <input
                    type="text"
                    id="nama"
                    name="nama"
                    value="<?= e($data['nama'] ?? '') ?>"
                    placeholder="<?= e(t('name_placeholder')) ?>"
                    maxlength="100"
                    autocomplete="name"
                    required
                    <?= $invalid('nama') ?>
                >
                <?= $errorText('nama') ?>
            </div>

            <div class="field<?= $fieldClass('jenis_kelamin') ?>">
                <label for="jenis_kelamin"><?= e(t('gender')) ?> <span class="required">*</span></label>
                <select id="jenis_kelamin" name="jenis_kelamin" required <?= $invalid('jenis_kelamin') ?>>
                    <option value=""><?= e(t('select_gender')) ?></option>
                    <?php foreach (gender_options() as $value => $labelKey): ?>
                        <option value="<?= e($value) ?>"<?= selected($value, $data['jenis_kelamin'] ?? '') ?>><?= e(t($labelKey)) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $errorText('jenis_kelamin') ?>
            </div>

            <div class="field<?= $fieldClass('tanggal_lahir') ?>">
                <label for="tanggal_lahir"><?= e(t('birth_date')) ?> <span class="required">*</span></label>
                <input
                    type="date"
                    id="tanggal_lahir"
                    name="tanggal_lahir"
                    value="<?= e($data['tanggal_lahir'] ?? '') ?>"
                    max="<?= date('Y-m-d') ?>"
                    required
                    <?= $invalid('tanggal_lahir') ?>
                >
                <?= $errorText('tanggal_lahir') ?>
            </div>
        </div>
    </section>

    <section class="form-section">
        <div class="form-section-head">
            <span class="form-section-icon form-section-icon-violet"><?= icon('cap') ?></span>
            <div>
                <h3><?= e(t('section_academic')) ?></h3>
                <p><?= e(t('section_academic_desc')) ?></p>
            </div>
        </div>

        <div class="form-grid">
            <div class="field<?= $fieldClass('program_studi') ?>">
                <label for="program_studi"><?= e(t('program')) ?> <span class="required">*</span></label>
                <select id="program_studi" name="program_studi" required <?= $invalid('program_studi') ?>>
                    <option value=""><?= e(t('select_program')) ?></option>
                    <?php foreach (program_options() as $value => $labelKey): ?>
                        <option value="<?= e($value) ?>"<?= selected($value, $data['program_studi'] ?? '') ?>><?= e(t($labelKey)) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $errorText('program_studi') ?>
            </div>

            <div class="field<?= $fieldClass('status') ?>">
                <label for="status"><?= e(t('status')) ?> <span class="required">*</span></label>
                <select id="status" name="status" required <?= $invalid('status') ?>>
                    <option value=""><?= e(t('select_status')) ?></option>
                    <?php foreach (status_options() as $value => $labelKey): ?>
                        <option value="<?= e($value) ?>"<?= selected($value, $data['status'] ?? 'aktif') ?>><?= e(t($labelKey)) ?></option>
                    <?php endforeach; ?>
                </select>
                <?= $errorText('status') ?>
            </div>
        </div>
    </section>

    <section class="form-section">
        <div class="form-section-head">
            <span class="form-section-icon form-section-icon-green"><?= icon('mail') ?></span>
            <div>
                <h3><?= e(t('section_contact')) ?></h3>
                <p><?= e(t('section_contact_desc')) ?></p>
            </div>
        </div>

        <div class="form-grid">
            <div class="field<?= $fieldClass('email') ?>">
                <label for="email"><?= e(t('email')) ?> <span class="required">*</span></label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    value="<?= e($data['email'] ?? '') ?>"
                    placeholder="<?= e(t('email_placeholder')) ?>"
                    maxlength="120"
                    autocomplete="email"
                    required
                    <?= $invalid('email') ?>
                >
                <?= $errorText('email') ?>
            </div>

            <div class="field<?= $fieldClass('no_hp') ?>">
                <label for="no_hp"><?= e(t('phone')) ?> <span class="required">*</span></label>
                <input
                    type="tel"
                    id="no_hp"
                    name="no_hp"
                    value="<?= e($data['no_hp'] ?? '') ?>"
                    placeholder="<?= e(t('phone_placeholder')) ?>"
                    maxlength="20"
                    autocomplete="tel"
                    required
                    <?= $invalid('no_hp') ?>
                >
                <?= $errorText('no_hp') ?>
            </div>

            <div class="field field-full<?= $fieldClass('alamat') ?>">
                <label for="alamat"><?= e(t('address')) ?> <span class="required">*</span></label>
                <textarea
                    id="alamat"
                    name="alamat"
                    rows="3"
                    maxlength="255"
                    placeholder="<?= e(t('address_placeholder')) ?>"
                    autocomplete="street-address"
                    required
                    <?= $invalid('alamat') ?>
                ><?= e($data['alamat'] ?? '') ?></textarea>
                <?= $errorText('alamat') ?>
            </div>
        </div>
    </section>

    <?php if ($formMode === 'edit' && is_array($student)): ?>
        <div class="form-meta">
            <span><?= icon('calendar') ?> <?= e(t('created_at')) ?>: <strong><?= e(format_datetime($student['created_at'] ?? null)) ?></strong></span>
            <span><?= icon('clock') ?> <?= e(t('updated_at')) ?>: <strong><?= e(format_datetime($student['updated_at'] ?? null)) ?></strong></span>
        </div>
    <?php endif; ?>

    <div class="form-footer">
        <div class="form-footer-note">
            <?= icon('shield') ?>
            <span><?= e(t('required_note')) ?> <?= e(t('form_security_note')) ?></span>
        </div>
        <div class="form-footer-actions">
            <a class="button button-ghost" href="<?= e(url('students/index.php')) ?>"><?= e(t('cancel')) ?></a>
            <button type="submit" class="button button-primary">
                <?= icon('save') ?>
                <span><?= e($submitLabel) ?></span>
            </button>
        </div>
    </div>
</form>
