<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Sign in to the ICS Digital Attendance System.">
    <link rel="icon" href="ics-logo.png">
    <title>Login - Digital Attendance System</title>
    <link rel="stylesheet" href="assets/css/lyra.css?v=20261213-lyra2">
    <link rel="stylesheet" href="assets/css/auth.css?v=20261213-lyra2">
    <link rel="stylesheet" href="assets/css/login.css?v=20261213-lyra2">
    <link rel="stylesheet" href="assets/css/onepass-button.css?v=20261213-official-btn">
</head>
<body>
    <div class="auth-shell">
        <aside class="auth-brand" aria-label="About the Integrated Computer Society attendance system">
            <div class="auth-brand-head">
                <img class="auth-brand-logo" src="ics-logo.png" alt="Integrated Computer Society logo">
                <div>
                    <strong>Integrated Computer Society</strong>
                    <span>Digital Attendance System</span>
                </div>
            </div>
            <div class="auth-brand-body">
                <p class="eyebrow">OnePass-verified attendance</p>
                <h2>Check in with your OnePass Digital ID.</h2>
                <p>Daily attendance and event check-in are verified against OnePass on the server — no local QR cards, no manual ID entry.</p>
                <ul class="auth-brand-list">
                    <li><span class="list-index">01</span> Scan your OnePass QR at the door</li>
                    <li><span class="list-index">02</span> Register for events with remaining slots</li>
                    <li><span class="list-index">03</span> Officers approve and track rosters live</li>
                </ul>
                <p class="auth-brand-foot">Philippine Time · UTC+08:00</p>
            </div>
        </aside>

        <main class="auth-panel">
            <div class="auth-panel-inner">
                <div class="auth-kicker">
                    <img src="ics-logo.png" alt="" aria-hidden="true">
                    <span><?= $pending_super_admin ? 'ICS · Officer sign-in' : 'ICS · OnePass Portal' ?></span>
                </div>
                <h2><?= $pending_super_admin ? 'Super Admin Security Check' : 'Sign in' ?></h2>
                <?php if ($login_error): ?>
                    <div class="alert" role="alert"><?= htmlspecialchars($login_error, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>
                <?php if ($pending_super_admin): ?>
                    <p class="auth-lead">Account: <strong><?= htmlspecialchars($pending_super_admin['username'], ENT_QUOTES, 'UTF-8') ?></strong></p>
                    <?php if ($pending_super_admin['super_admin_password_hash'] === null): ?>
                        <p class="auth-lead">Itakda ang hiwalay na pangalawang password. Kailangan itong hindi bababa sa 12 character at iba sa iyong login password.</p>
                        <form method="POST" action="index.php?super_admin_step=1">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                            <div class="form-group">
                                <label for="primary_password">Kasalukuyang login password</label>
                                <div class="password-field">
                                    <input id="primary_password" type="password" name="primary_password" autocomplete="current-password" maxlength="4096" required>
                                    <button type="button" class="password-toggle" data-password-toggle="primary_password" aria-label="Show password" aria-pressed="false">Show</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="second_password">Bagong pangalawang password</label>
                                <div class="password-field">
                                    <input id="second_password" type="password" name="second_password" autocomplete="new-password" minlength="12" maxlength="4096" required>
                                    <button type="button" class="password-toggle" data-password-toggle="second_password" aria-label="Show password" aria-pressed="false">Show</button>
                                </div>
                            </div>
                            <div class="form-group">
                                <label for="confirm_second_password">Kumpirmahin ang pangalawang password</label>
                                <div class="password-field">
                                    <input id="confirm_second_password" type="password" name="confirm_second_password" autocomplete="new-password" minlength="12" maxlength="4096" required>
                                    <button type="button" class="password-toggle" data-password-toggle="confirm_second_password" aria-label="Show password" aria-pressed="false">Show</button>
                                </div>
                            </div>
                            <button type="submit" name="super_admin_setup_btn" class="btn btn-submit">I-save at Magpatuloy</button>
                        </form>
                    <?php else: ?>
                        <p class="auth-lead">Ilagay ang hiwalay mong pangalawang password upang magpatuloy.</p>
                        <form method="POST" action="index.php?super_admin_step=1">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                            <div class="form-group">
                                <label for="second_password">Pangalawang password</label>
                                <div class="password-field">
                                    <input id="second_password" type="password" name="second_password" autocomplete="current-password" maxlength="4096" required autofocus>
                                    <button type="button" class="password-toggle" data-password-toggle="second_password" aria-label="Show password" aria-pressed="false">Show</button>
                                </div>
                            </div>
                            <button type="submit" name="super_admin_verify_btn" class="btn btn-submit">I-verify at Mag-login</button>
                        </form>
                    <?php endif; ?>
                    <p class="back-login"><a class="back-login-btn" href="index.php?cancel_super_admin_login=1">Kanselahin at bumalik sa login</a></p>
                <?php else: ?>
                    <p class="auth-lead">Students and members sign in with OnePass to register for events and sync their Digital ID.</p>
                    <?php if (!empty($onepass_configured)): ?>
                        <p class="onepass-primary-cta"><?php $onepass_button_href = 'index.php?action=onepass_login&return=member'; include __DIR__ . '/onepass-button.php'; unset($onepass_button_href); ?></p>
                    <?php endif; ?>
                    <div class="member-quick-links">
                        <a class="member-option-link" href="index.php?action=register_event">
                            Sign up for an event
                            <span>Choose an available event and register with OnePass.</span>
                        </a>
                        <a class="member-option-link" href="index.php?page=public_events">
                            View upcoming events
                            <span>Browse event details and remaining slots.</span>
                        </a>
                    </div>
                    <?php $officer_drawer_open = (bool)$login_error; ?>
                    <button type="button" class="member-drawer-toggle" aria-expanded="<?= $officer_drawer_open ? 'true' : 'false' ?>" aria-controls="officer-drawer">
                        Officer / Admin Login
                        <span class="toggle-chevron" aria-hidden="true">›</span>
                    </button>
                    <section id="officer-drawer" class="member-drawer<?= $officer_drawer_open ? ' is-open' : '' ?>" aria-labelledby="officer-drawer-title" aria-hidden="<?= $officer_drawer_open ? 'false' : 'true' ?>"<?= $officer_drawer_open ? '' : ' inert' ?>>
                        <button type="button" class="member-drawer-close" aria-label="Close officer login">×</button>
                        <h3 id="officer-drawer-title">Officer / Admin Login</h3>
                        <p>Authorized officers and administrators only.</p>
                        <form id="login-form" method="POST" action="index.php">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                            <div class="form-group">
                                <label for="username">Username</label>
                                <input id="username" type="text" name="username" autocomplete="username" required>
                            </div>
                            <div class="form-group">
                                <label for="password">Password</label>
                                <div class="password-field">
                                    <input id="password" type="password" name="password" autocomplete="current-password" required>
                                    <button type="button" class="password-toggle" data-password-toggle="password" aria-label="Show password" aria-pressed="false">Show</button>
                                </div>
                            </div>
                            <button type="submit" name="login_btn" class="btn btn-submit">Login</button>
                        </form>
                    </section>
                <?php endif; ?>
                <?php if (!empty($onepass_trust_badge_url)): ?>
                    <p class="onepass-badge"><img src="<?= htmlspecialchars($onepass_trust_badge_url, ENT_QUOTES, 'UTF-8') ?>" alt="Verified by ICS OnePass" height="24" loading="lazy" onerror="this.parentElement.style.display='none'"></p>
                <?php endif; ?>
            </div>
        </main>
    </div>
    <div id="login-loading" class="login-loading" role="status" aria-live="polite" hidden>
        <img src="ics-logo.png" alt="">
        <span class="login-loading-spinner" aria-hidden="true"></span>
        <p>Logging in, please wait...</p>
    </div>
    <script src="assets/js/login.js?v=20261213-lyra1"></script>
</body>
</html>
