
<?php
require_once __DIR__ . '/security.php';

$errors = [];
$success = false;

// Get form information
$name = trim((string) filter_input(INPUT_POST, 'name'));
$email = trim((string) filter_input(INPUT_POST, 'email'));
$phone = trim((string) filter_input(INPUT_POST, 'phone'));
$age = trim((string) filter_input(INPUT_POST, 'age'));
$gender = trim((string) filter_input(INPUT_POST, 'gender'));
$course = trim((string) filter_input(INPUT_POST, 'course'));
$rating = trim((string) filter_input(INPUT_POST, 'rating'));

// Process form submission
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
    if (!ctype_digit($age) || (int)$age < 13 || (int)$age > 100) {
        $errors[] = 'Umur mestilah antara 13 hingga 100 tahun.';
    }

    // Gender validation
    if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
        $errors[] = 'Sila masukkan Male, Female atau Other.';
    }

    // Course validation
    if ($course === '' || mb_strlen($course) > 100) {
        $errors[] = 'Sila masukkan nama kursus (maksimum 100 aksara).';
    }

    // Rating validation
    if (!ctype_digit($rating) || (int)$rating < 1 || (int)$rating > 5) {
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
    <p>Umur: <?= escape($age) ?></p>
    <p>Jantina: <?= escape($gender) ?></p>
    <p>Nama Kursus: <?= escape($course) ?></p>
    <p>Penilaian: <?= escape($rating) ?>/5</p>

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
                   value="<?= escape($name) ?>">
        </p>

        <p>
            Alamat E-mel:
            <input type="text" name="email"
                   value="<?= escape($email) ?>">
        </p>

        <p>
            Nombor Telefon:
            <input type="text" name="phone"
                   value="<?= escape($phone) ?>">
        </p>

        <p>
            Umur:
            <input type="text" name="age"
                   value="<?= escape($age) ?>">
        </p>

        <p>
            Jantina (Male/Female/Other):
            <input type="text" name="gender"
                   value="<?= escape($gender) ?>">
        </p>

        <p>
            Nama Kursus:
            <input type="text" name="course"
                   value="<?= escape($course) ?>">
        </p>

        <p>
            Penilaian (1-5):
            <input type="text" name="rating"
                   value="<?= escape($rating) ?>">
        </p>

        <p>
            Berapakah <?= escape(newCaptcha()) ?>?
            <input type="text" name="captcha">
        </p>

        <button type="submit">Hantar Maklum Balas</button>

    </form>

<?php endif; ?>

</body>
</html>
