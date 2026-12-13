<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Create your ICS member profile with OnePass sign-in.">
    <link rel="icon" href="ics-logo.png">
    <title>New Member Registration - Digital Attendance System</title>
    <link rel="stylesheet" href="assets/css/lyra.css?v=20261213-lyra2">
    <link rel="stylesheet" href="assets/css/auth.css?v=20261213-lyra2">
    <link rel="stylesheet" href="assets/css/member-registration.css?v=20261213-lyra2">
    <link rel="stylesheet" href="assets/css/onepass-button.css?v=20261213-official-btn">
</head>
<body>
    <div class="auth-shell auth-shell-single">
        <header class="page-topbar">
            <a class="page-topbar-brand" href="index.php">
                <img src="ics-logo.png" alt="Integrated Computer Society logo">
                <div>
                    <strong>Integrated Computer Society</strong>
                    <span>Member Registration</span>
                </div>
            </a>
            <a class="page-topbar-back" href="index.php">← Back to Login</a>
        </header>
        <main class="auth-panel">
            <div class="auth-panel-inner">
                <h2>New Member Registration</h2>
                <?php if (!empty($onepass_error)): ?>
                    <div class="alert" role="alert"><?= htmlspecialchars($onepass_error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <?php if ($member_registration_success): ?>
                    <div class="qr-result">
                        <div class="alert success" role="status">Matagumpay na na-sync ang OnePass member record mo. Maaari mo nang gamitin ito sa event registration at attendance gamit ang iyong OnePass Digital ID QR.</div>
                        <?php if (!empty($registered_member)): ?>
                            <dl class="member-record-summary">
                                <div class="summary-row">
                                    <dt>Student ID</dt>
                                    <dd><?= htmlspecialchars((string)$registered_member['member_code'], ENT_QUOTES, 'UTF-8') ?></dd>
                                </div>
                                <div class="summary-row">
                                    <dt>Name</dt>
                                    <dd><?= htmlspecialchars(trim((string)$registered_member['first_name'] . ' ' . (string)$registered_member['last_name']), ENT_QUOTES, 'UTF-8') ?></dd>
                                </div>
                                <div class="summary-row">
                                    <dt>Department/Course</dt>
                                    <dd><?= htmlspecialchars((string)$registered_member['department'], ENT_QUOTES, 'UTF-8') ?></dd>
                                </div>
                                <div class="summary-row">
                                    <dt>Year &amp; Section</dt>
                                    <dd><?= $registered_member['year_level'] !== null && $registered_member['section'] !== null ? (int)$registered_member['year_level'] . htmlspecialchars((string)$registered_member['section'], ENT_QUOTES, 'UTF-8') : 'Not set in OnePass' ?></dd>
                                </div>
                                <?php if (!empty($registered_member['onepass_member_number'])): ?>
                                    <div class="summary-row">
                                        <dt>OnePass Serial</dt>
                                        <dd class="mono"><?= htmlspecialchars((string)$registered_member['onepass_member_number'], ENT_QUOTES, 'UTF-8') ?></dd>
                                    </div>
                                <?php endif; ?>
                            </dl>
                        <?php endif; ?>
                        <div class="qr-actions">
                            <a href="index.php?action=register_event"><span class="qr-action-label">Sign Up for an Event</span></a>
                        </div>
                        <p class="qr-note">Para sa attendance at event check-in, gamitin ang QR sa iyong OnePass Digital ID — hindi na ginagamit ang local QR codes dito.</p>
                    </div>
                <?php elseif ($onepass_configured && $onepass_student_id !== ''): ?>
                    <div class="onepass-verified">
                        <?php if (!empty($onepass_verified_photo_url)): ?>
                            <img class="onepass-avatar" src="<?= htmlspecialchars($onepass_verified_photo_url, ENT_QUOTES, 'UTF-8') ?>" alt="" loading="lazy" referrerpolicy="no-referrer">
                        <?php endif; ?>
                        <span>Verified with OnePass<?= !empty($onepass_verified_name) ? ' — ' . htmlspecialchars($onepass_verified_name, ENT_QUOTES, 'UTF-8') : '' ?><?= !empty($onepass_verified_member_number) ? ' · ' . htmlspecialchars($onepass_verified_member_number, ENT_QUOTES, 'UTF-8') : '' ?></span>
                        <a href="index.php?action=onepass_clear&amp;return=member&amp;add_account=1">Use another account</a>
                    </div>
                    <div class="alert success" role="status">Naka-sync na ang verified OnePass record mo bilang member. <a href="index.php?action=register_event" style="color:#14532d;text-decoration:underline">Sign up for an event</a> na.</div>
                <?php elseif ($onepass_configured): ?>
                    <p class="auth-lead">Ang member registration ay OnePass-only. Mag-sign in gamit ang iyong OnePass account at awtomatikong gagawin o i-a-update ang member record mo mula sa verified OnePass profile mo — wala nang manual na form na pupunan.</p>
                    <ol class="auth-steps">
                        <li>
                            <span class="step-index" aria-hidden="true">1</span>
                            <span><strong>Sign in with OnePass</strong><span>Active, verified account required.</span></span>
                        </li>
                        <li>
                            <span class="step-index" aria-hidden="true">2</span>
                            <span><strong>Auto-sync your profile</strong><span>Student ID, name, course, year level, and section come from OnePass.</span></span>
                        </li>
                        <li>
                            <span class="step-index" aria-hidden="true">3</span>
                            <span><strong>Use your Digital ID QR</strong><span>Present it for attendance and event check-in.</span></span>
                        </li>
                    </ol>
                    <p><?php $onepass_button_href = 'index.php?action=onepass_login&return=member'; include __DIR__ . '/onepass-button.php'; unset($onepass_button_href); ?></p>
                    <p class="onepass-help">Kailangan ng active, verified OnePass account. Ang Student ID, pangalan, course, year level, at section ay manggagaling sa OnePass.</p>
                <?php else: ?>
                    <div class="alert" role="alert">Hindi pa naka-configure ang OnePass sign-in. Kailangang mag-sign in gamit ang OnePass para maging member — subukan ulit mamaya.</div>
                <?php endif; ?>
                <?php if (!empty($onepass_trust_badge_url)): ?>
                    <p class="onepass-badge"><img src="<?= htmlspecialchars($onepass_trust_badge_url, ENT_QUOTES, 'UTF-8') ?>" alt="Verified by ICS OnePass" height="24" loading="lazy" onerror="this.parentElement.style.display='none'"></p>
                <?php endif; ?>
            </div>
        </main>
    </div>
    <script src="assets/js/ui-actions.js?v=20261213-lyra1"></script>
</body>
</html>
