<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Register for an upcoming ICS event with verified OnePass sign-in.">
    <link rel="icon" href="ics-logo.png">
    <title>Event Registration - Digital Attendance System</title>
    <link rel="stylesheet" href="assets/css/lyra.css?v=20261213-lyra2">
    <link rel="stylesheet" href="assets/css/auth.css?v=20261213-lyra2">
    <link rel="stylesheet" href="assets/css/event-registration.css?v=20261213-lyra2">
    <link rel="stylesheet" href="assets/css/onepass-button.css?v=20261213-official-btn">
</head>
<body>
    <div class="auth-shell auth-shell-single">
        <header class="page-topbar">
            <a class="page-topbar-brand" href="index.php">
                <img src="ics-logo.png" alt="Integrated Computer Society logo">
                <div>
                    <strong>Integrated Computer Society</strong>
                    <span>Event Registration</span>
                </div>
            </a>
            <a class="page-topbar-back" href="index.php">← Back to Login</a>
        </header>
        <main class="auth-panel">
            <div class="auth-panel-inner auth-panel-inner-wide">
                <h2>Event Registration</h2>
                <?php if ($registered_event_member_code !== '' && $registered_event_title !== ''): ?>
                    <div class="alert success" role="status">Naisumite ang registration request mo para sa <?= htmlspecialchars($registered_event_title, ENT_QUOTES, 'UTF-8') ?>. Naka-reserve ang slot habang pending; hintayin ang approval ng officer bago mag-check in.</div>
                <?php else: ?>
                    <?php if ($event_registration_error !== ''): ?>
                        <div class="alert" role="alert"><?= htmlspecialchars($event_registration_error, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                    <?php if ($onepass_error !== ''): ?>
                        <div class="alert" role="alert"><?= htmlspecialchars($onepass_error, ENT_QUOTES, 'UTF-8') ?></div>
                    <?php endif; ?>
                    <?php if (empty($available_events)): ?>
                        <div class="alert-info alert" role="status">Walang available na event o ubos na ang slots.</div>
                    <?php else: ?>
                        <p class="auth-lead">Pumili ng event, mag-sign in with OnePass, at hintayin ang approval ng officer. Naka-reserve ang slot habang pending ang request mo.</p>
                        <form method="POST" action="index.php?action=register_event<?= $has_scoped_event ? '&amp;event_id=' . rawurlencode((string)$public_event_id) : '' ?>">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                            <fieldset class="form-group event-registration-fieldset">
                                <legend><?= $has_scoped_event ? 'Event' : 'Pumili ng Event' ?></legend>
                                <div class="event-choice-list">
                                    <?php foreach ($available_events as $event): ?>
                                        <label class="event-choice">
                                            <input type="radio" name="event_id" value="<?= htmlspecialchars((string)$event['id'], ENT_QUOTES, 'UTF-8') ?>" <?= (string)$selected_event_id === (string)$event['id'] ? 'checked' : '' ?> required>
                                            <?php if (!empty($event['image_path'])): ?>
                                                <img class="event-choice-image" src="<?= htmlspecialchars($event['image_path'], ENT_QUOTES, 'UTF-8') ?>" alt="" loading="lazy">
                                            <?php endif; ?>
                                            <span class="event-choice-title"><?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?></span>
                                            <span class="event-choice-details">
                                                <?php if (!empty($event['description'])): ?><?= htmlspecialchars($event['description'], ENT_QUOTES, 'UTF-8') ?><br><?php endif; ?>
                                                <span class="event-choice-meta">
                                                    <span><?= htmlspecialchars($event['event_date'], ENT_QUOTES, 'UTF-8') ?><?= $event['event_time'] ? ' · ' . htmlspecialchars(substr($event['event_time'], 0, 5), ENT_QUOTES, 'UTF-8') : '' ?></span>
                                                    <span><?= htmlspecialchars($event['location'], ENT_QUOTES, 'UTF-8') ?></span>
                                                    <span class="slots-badge"><?= (int)$event['slot_limit'] - (int)$event['registration_count'] ?> slots left</span>
                                                    <span>Officer approval required</span>
                                                </span>
                                            </span>
                                        </label>
                                    <?php endforeach; ?>
                                </div>
                            </fieldset>
                            <div class="form-group">
                                <label for="member_code">Member/Student ID</label>
                                <?php if ($onepass_configured && $onepass_student_id === ''): ?>
                                    <?php $onepass_button_href = 'index.php?action=onepass_login' . ($has_scoped_event ? '&event_id=' . rawurlencode((string)$public_event_id) : ''); include __DIR__ . '/onepass-button.php'; unset($onepass_button_href); ?>
                                    <p class="onepass-help">Event registration requires OnePass sign-in. Your verified OnePass profile also syncs your member record automatically.</p>
                                <?php elseif (!$onepass_configured): ?>
                                    <p class="onepass-setup-note">OnePass sign-in is being configured. Event registration requires OnePass — please try again later.</p>
                                <?php else: ?>
                                    <div class="onepass-verified">
                                        <?php if (!empty($onepass_verified_photo_url)): ?>
                                            <img class="onepass-avatar" src="<?= htmlspecialchars($onepass_verified_photo_url, ENT_QUOTES, 'UTF-8') ?>" alt="" loading="lazy" referrerpolicy="no-referrer">
                                        <?php endif; ?>
                                        <span>Verified with OnePass<?= !empty($onepass_verified_name) ? ' — ' . htmlspecialchars($onepass_verified_name, ENT_QUOTES, 'UTF-8') : '' ?><?= !empty($onepass_verified_member_number) ? ' · ' . htmlspecialchars($onepass_verified_member_number, ENT_QUOTES, 'UTF-8') : '' ?></span>
                                        <a href="index.php?action=onepass_clear&amp;return=event&amp;add_account=1<?= $has_scoped_event ? '&amp;event_id=' . rawurlencode((string)$public_event_id) : '' ?>">Use another account</a>
                                    </div>
                                <?php endif; ?>
                                <input id="member_code" type="text" name="member_code" maxlength="50" value="<?= htmlspecialchars($event_member_code, ENT_QUOTES, 'UTF-8') ?>" <?= $onepass_student_id !== '' ? 'readonly required' : 'disabled' ?>>
                            </div>
                            <button type="submit" name="register_event_btn" class="btn btn-submit" <?= $onepass_student_id === '' ? 'disabled' : '' ?>>Sign up for an event</button>
                        </form>
                    <?php endif; ?>
                <?php endif; ?>
                <?php if (!empty($onepass_trust_badge_url)): ?>
                    <p class="onepass-badge"><img src="<?= htmlspecialchars($onepass_trust_badge_url, ENT_QUOTES, 'UTF-8') ?>" alt="Verified by ICS OnePass" height="24" loading="lazy" onerror="this.parentElement.style.display='none'"></p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
