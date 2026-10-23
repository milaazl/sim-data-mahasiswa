<?php

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

/**
 * Mengambil dan membersihkan seluruh input form mahasiswa.
 */
function student_input_from_post(): array
{
    $gender = sanitize_text($_POST['jenis_kelamin'] ?? '');
    $program = strtoupper(sanitize_text($_POST['program_studi'] ?? ''));
    $status = strtolower(sanitize_text($_POST['status'] ?? ''));

    return [
        'nim' => sanitize_text($_POST['nim'] ?? ''),
        'nama' => sanitize_text($_POST['nama'] ?? ''),
        'jenis_kelamin' => $gender,
        'tanggal_lahir' => sanitize_text($_POST['tanggal_lahir'] ?? ''),
        'program_studi' => $program,
        'email' => sanitize_email($_POST['email'] ?? ''),
        'no_hp' => sanitize_phone($_POST['no_hp'] ?? ''),
        'alamat' => sanitize_text($_POST['alamat'] ?? ''),
        'status' => $status,
    ];
}

/**
 * Validasi server-side dengan percabangan if/elseif untuk setiap aturan.
 *
 * @return array<string, string> Pesan error per field.
 */
function validate_student(PDO $pdo, array $data, ?int $excludeId = null): array
{
    $errors = [];

    $nim = trim((string) ($data['nim'] ?? ''));
    if ($nim === '') {
        $errors['nim'] = t('error_nim_required');
    } elseif (!preg_match('/^[0-9]{8,15}$/', $nim)) {
        $errors['nim'] = t('error_nim_format');
    } elseif (student_field_exists($pdo, 'nim', $nim, $excludeId)) {
        $errors['nim'] = t('error_nim_duplicate');
    }

    $name = trim((string) ($data['nama'] ?? ''));
    if ($name === '') {
        $errors['nama'] = t('error_name_required');
    } elseif (mb_strlen($name) < 3) {
        $errors['nama'] = t('error_name_min');
    } elseif (mb_strlen($name) > 100) {
        $errors['nama'] = t('error_name_max');
    } elseif (!preg_match("/^[\p{L}\p{M}\s.'-]+$/u", $name)) {
        $errors['nama'] = t('error_name_format');
    }

    $gender = (string) ($data['jenis_kelamin'] ?? '');
    if ($gender === '') {
        $errors['jenis_kelamin'] = t('error_gender_required');
    } elseif (!array_key_exists($gender, gender_options())) {
        $errors['jenis_kelamin'] = t('error_gender_invalid');
    }

    $birthDate = (string) ($data['tanggal_lahir'] ?? '');
    if ($birthDate === '') {
        $errors['tanggal_lahir'] = t('error_birth_required');
    } else {
        $parsedDate = DateTimeImmutable::createFromFormat('!Y-m-d', $birthDate);
        if (!$parsedDate || $parsedDate->format('Y-m-d') !== $birthDate) {
            $errors['tanggal_lahir'] = t('error_birth_invalid');
        } elseif ($parsedDate > new DateTimeImmutable('today')) {
            $errors['tanggal_lahir'] = t('error_birth_future');
        } elseif ((int) $parsedDate->format('Y') < 1950) {
            $errors['tanggal_lahir'] = t('error_birth_old');
        }
    }

    $program = (string) ($data['program_studi'] ?? '');
    if ($program === '') {
        $errors['program_studi'] = t('error_program_required');
    } elseif (!array_key_exists($program, program_options())) {
        $errors['program_studi'] = t('error_program_invalid');
    }

    $email = trim((string) ($data['email'] ?? ''));
    if ($email === '') {
        $errors['email'] = t('error_email_required');
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = t('error_email_invalid');
    } elseif (mb_strlen($email) > 120) {
        $errors['email'] = t('error_email_invalid');
    } elseif (student_field_exists($pdo, 'email', $email, $excludeId)) {
        $errors['email'] = t('error_email_duplicate');
    }

    $phone = trim((string) ($data['no_hp'] ?? ''));
    if ($phone === '') {
        $errors['no_hp'] = t('error_phone_required');
    } elseif (!preg_match('/^\+?[0-9][0-9\s\-()]{7,19}$/', $phone)) {
        $errors['no_hp'] = t('error_phone_invalid');
    }

    $address = trim((string) ($data['alamat'] ?? ''));
    if ($address === '') {
        $errors['alamat'] = t('error_address_required');
    } elseif (mb_strlen($address) < 5) {
        $errors['alamat'] = t('error_address_min');
    } elseif (mb_strlen($address) > 255) {
        $errors['alamat'] = t('error_address_max');
    }

    $status = (string) ($data['status'] ?? '');
    if ($status === '') {
        $errors['status'] = t('error_status_required');
    } elseif (!array_key_exists($status, status_options())) {
        $errors['status'] = t('error_status_invalid');
    }

    return $errors;
}

/**
 * Cek duplikasi nilai unik dengan nama kolom yang telah di-whitelist.
 */
function student_field_exists(PDO $pdo, string $column, string $value, ?int $excludeId = null): bool
{
    if (!in_array($column, ['nim', 'email'], true)) {
        return false;
    }

    $sql = "SELECT COUNT(*) FROM students WHERE {$column} = :value";
    $params = [':value' => $value];

    if ($excludeId !== null) {
        $sql .= ' AND id <> :exclude_id';
        $params[':exclude_id'] = $excludeId;
    }

    $statement = $pdo->prepare($sql);
    $statement->execute($params);

    return (int) $statement->fetchColumn() > 0;
}

function find_student(PDO $pdo, int $id): ?array
{
    $statement = $pdo->prepare('SELECT * FROM students WHERE id = :id LIMIT 1');
    $statement->execute([':id' => $id]);
    $student = $statement->fetch();

    return $student ?: null;
}
