<?php
require_once __DIR__ . '/security.php';

$errors = [];
$success = false;

// Get form information
$name = trim((string) filter_input(INPUT_POST, 'name'));
$email = trim((string) filter_input(INPUT_POST, 'email'));
$phone = trim((string) filter_input(INPUT_POST, 'phone'));
$age = filter_input(INPUT_POST, 'age', FILTER_VALIDATE_INT);
$gender = trim((string) filter_input(INPUT_POST, 'gender'));
$course = trim((string) filter_input(INPUT_POST, 'course'));
$rating = filter_input(INPUT_POST, 'rating', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1, 'max_range' => 5],
]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // CSRF protection
    if (!isValidToken((string) filter_input(INPUT_POST, 'token'))) {
        http_response_code(403);
        exit('Permintaan tidak sah. Token keselamatan tidak sah.');
    }

    // Name validation
    if ($name === '' || mb_strlen($name) > 50) {
        $errors[] = 'Nama diperlukan dan tidak boleh melebihi 50 aksara.';
    }

    // Email validation
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Masukkan alamat e-mel yang sah.';
    }

    // Phone number validation
    if (!preg_match('/^[0-9]{10,11}$/', $phone)) {
        $errors[] = 'Nombor telefon mestilah 10 hingga 11 digit.';
    }

    // Age validation
    if ($age === false || $age === null || $age < 13 || $age > 100) {
        $errors[] = 'Umur mestilah antara 13 hingga 100 tahun.';
    }

    // Gender validation
    if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
        $errors[] = 'Sila pilih jantina yang sah.';
    }

    // Course validation
    if ($course === '' || mb_strlen($course) > 100) {
        $errors[] = 'Sila masukkan nama kursus (maksimum 100 aksara).';
    }

    // Rating validation
    if ($rating === false || $rating === null) {
        $errors[] = 'Beri penilaian dari 1 hingga 5.';
    }

    // CAPTCHA validation
    if (!isCorrectCaptcha(trim((string) filter_input(INPUT_POST, 'captcha')))) {
        $errors[] = 'Jawapan CAPTCHA salah.';
    }

    $success = empty($errors);
}
?>

<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Borang Maklum Balas Kursus</title>
</head>

<body>

<h1>Borang Maklum Balas Kursus</h1>

<?php if ($success): ?>

    <h2>Maklum Balas Berjaya Dihantar!</h2>

    <p>Terima kasih, <?= escape($name) ?>.</p>

    <h3>Maklumat Anda</h3>

    <p>Nama: <?= escape($name) ?></p>
    <p>E-mel: <?= escape($email) ?></p>
    <p>Nombor Telefon: <?= escape($phone) ?></p>
    <p>Umur: <?= escape((string) $age) ?></p>
    <p>Jantina: <?= escape($gender) ?></p>
    <p>Nama Kursus: <?= escape($course) ?></p>
    <p>Penilaian: <?= escape((string) $rating) ?>/5</p>

<?php else: ?>

    <?php foreach ($errors as $error): ?>
        <p style="color:red">
            <?= escape($error) ?>
        </p>
    <?php endforeach; ?>

    <form method="post" action="">

        <input type="hidden" name="token"
               value="<?= escape(csrfToken()) ?>">

        <p>
            Nama Penuh:
            <input type="text" name="name"
                   maxlength="50"
                   value="<?= escape($name) ?>">
        </p>

        <p>
            Alamat E-mel:
            <input type="email" name="email"
                   value="<?= escape($email) ?>">
        </p>

        <p>
            Nombor Telefon:
            <input type="tel" name="phone"
                   maxlength="11"
                   value="<?= escape($phone) ?>">
        </p>

        <p>
            Umur:
            <input type="number" name="age"
                   min="13" max="100"
                   value="<?= escape((string) ($age === false ? '' : $age ?? '')) ?>">
        </p>

        <p>
            Jantina:
            <select name="gender">
                <option value="">-- Pilih Jantina --</option>
                <option value="Male"
                    <?= $gender === 'Male' ? 'selected' : '' ?>>
                    Lelaki
                </option>
                <option value="Female"
                    <?= $gender === 'Female' ? 'selected' : '' ?>>
                    Perempuan
                </option>
                <option value="Other"
                    <?= $gender === 'Other' ? 'selected' : '' ?>>
                    Lain-lain
                </option>
            </select>
        </p>

        <p>
            Nama Kursus:
            <input type="text" name="course"
                   maxlength="100"
                   value="<?= escape($course) ?>">
        </p>

        <p>
            Penilaian (1–5):
            <select name="rating">
                <option value="">-- Pilih Penilaian --</option>
                <?php for ($i = 1; $i <= 5; $i++): ?>
                    <option value="<?= $i ?>"
                        <?= $rating === $i ? 'selected' : '' ?>>
                        <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>
        </p>

        <p>
            Berapakah <?= escape(newCaptcha()) ?>?
            <input type="number" name="captcha">
        </p>

        <button type="submit">Hantar Maklum Balas</button>

    </form>

<?php endif; ?>

</body>
</html>
