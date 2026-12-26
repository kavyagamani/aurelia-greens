<?php
session_start();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$allowedPreferences = ['2 BHK Apartment', '3 BHK Apartment', '3 BHK + Study', 'Not sure yet'];
$errors = [];
$isPost = ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
$name = '';
$phone = '';
$email = '';
$preference = '';
$message = '';
$csrfToken = $_SESSION['csrf_token'];

if (!$isPost) {
    http_response_code(405);
    $errors[] = 'Submit the enquiry form to continue.';
} else {
    $cleanField = static function (string $field): string {
        $value = $_POST[$field] ?? '';
        if (!is_string($value)) {
            return '';
        }
        $value = str_replace("\0", '', $value);
        return trim(strip_tags($value));
    };

    $name = $cleanField('name');
    $phone = $cleanField('phone');
    $email = $cleanField('email');
    $preference = $cleanField('preference');
    $message = $cleanField('message');

    $submittedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($submittedToken) || !hash_equals($csrfToken, $submittedToken)) {
        http_response_code(403);
        $errors[] = 'Your form session could not be verified. Review your details and submit again.';
    } else {
        preg_match_all('/./us', $name, $nameCharacters);
        $nameLength = isset($nameCharacters[0]) ? count($nameCharacters[0]) : PHP_INT_MAX;
        preg_match_all('/./us', $message, $messageCharacters);
        $messageLength = isset($messageCharacters[0]) ? count($messageCharacters[0]) : PHP_INT_MAX;

        if ($name === '' || $nameLength > 100) {
            $errors[] = 'Enter your full name (up to 100 characters).';
        }
        $phoneDigits = preg_replace('/\D+/', '', $phone);
        if (!is_string($phoneDigits) || strlen($phoneDigits) < 7 || strlen($phoneDigits) > 15 || !preg_match('/^[0-9+().\-\s]+$/', $phone)) {
            $errors[] = 'Enter a valid mobile number with 7 to 15 digits.';
        }
        if (strlen($email) > 254 || filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
            $errors[] = 'Enter a valid email address.';
        }
        if (!in_array($preference, $allowedPreferences, true)) {
            $errors[] = 'Choose a residence preference from the list.';
        }
        if ($messageLength > 1000) {
            $errors[] = 'Keep your message to 1,000 characters or fewer.';
        }

        if ($errors) {
            http_response_code(422);
        }
    }
}

$pageTitle = 'Enquiry form – Aurelia Greens';
require __DIR__ . '/includes/header.php';
?>
<main id="main-content" class="response-page">
    <div class="response-card">
        <?php if ($errors): ?>
            <p class="eyebrow">A quick check</p>
            <h1 class="section-title">Let's get this<br><em>right.</em></h1>
            <p class="body-copy">We couldn't validate the enquiry yet. Your entries are below so you can correct them and try again.</p>
            <ul class="response-errors" role="alert">
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
            <form class="response-form" action="process-form.php" method="post">
                <h2>Review your enquiry</h2>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrfToken, ENT_QUOTES, 'UTF-8') ?>">
                <div class="form-field"><label for="retry-name">Full name</label><input id="retry-name" name="name" value="<?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?>" maxlength="100" autocomplete="name" required></div>
                <div class="form-row">
                    <div class="form-field"><label for="retry-email">Email address</label><input id="retry-email" name="email" type="email" value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" maxlength="254" autocomplete="email" required></div>
                    <div class="form-field"><label for="retry-phone">Mobile number</label><input id="retry-phone" name="phone" type="tel" value="<?= htmlspecialchars($phone, ENT_QUOTES, 'UTF-8') ?>" maxlength="20" autocomplete="tel" required></div>
                </div>
                <div class="form-field"><label for="retry-preference">Residence preference</label>
                    <select id="retry-preference" name="preference" required>
                        <option value="" disabled <?= $preference === '' || !in_array($preference, $allowedPreferences, true) ? 'selected' : '' ?>>Choose a configuration</option>
                        <?php foreach ($allowedPreferences as $option): ?>
                            <option value="<?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?>" <?= $preference === $option ? 'selected' : '' ?>><?= htmlspecialchars($option, ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-field"><label for="retry-message">Your message <span>(optional)</span></label><textarea id="retry-message" name="message" maxlength="1000" rows="3"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></textarea></div>
                <button class="button button--navy button--full" type="submit">Validate enquiry <span aria-hidden="true">→</span></button>
            </form>
        <?php else: ?>
            <p class="eyebrow">Thank you for trying the demo</p>
            <h1 class="section-title">Details look<br><em>good.</em></h1>
            <p class="body-copy">The enquiry fields validated successfully for <strong><?= htmlspecialchars($name, ENT_QUOTES, 'UTF-8') ?></strong> with a preference for <strong><?= htmlspecialchars($preference, ENT_QUOTES, 'UTF-8') ?></strong>.</p>
            <div class="response-notice"><strong>This is a demonstration only.</strong> No enquiry was sent or stored. No email or WhatsApp message was sent, and no appointment or booking was created.</div>
            <a class="button button--navy" href="index.php">Back to Aurelia Greens <span aria-hidden="true">→</span></a>
        <?php endif; ?>
    </div>
</main>
<?php require __DIR__ . '/includes/footer.php'; ?>
