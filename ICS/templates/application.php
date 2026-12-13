<!-- --- SECTION 4: USER INTERFACE (LYRA) --- -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="ICS Digital Attendance System — officers' dashboard.">
    <link rel="icon" href="ics-logo.png">
    <title>Digital Attendance System</title>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script src="assets/js/onepass-qr.js?v=20261213-onepass-native"></script>
    <link rel="stylesheet" href="assets/css/lyra.css?v=20261213-lyra1">
    <link rel="stylesheet" href="assets/css/application.css?v=20261213-lyra1">
    <link rel="stylesheet" href="assets/css/onepass-button.css?v=20261213-official-btn">
</head>
<body>
    <?php $is_admin = $is_admin ?? (($_SESSION['role'] ?? '') !== 'Staff'); ?>
    <?php
        $nav_items = [
            ['dashboard', 'Dashboard', '01', 'index.php?page=dashboard'],
            ['members', 'Information Management', '02', 'index.php?page=members'],
            ['events', 'Events & Take Attendance', '03', 'index.php?page=events'],
            ['reports', 'Reports', '04', 'index.php?page=reports'],
            ['users', 'Officers', '05', 'index.php?page=users'],
            ['logs', 'Activity Logs', '06', 'index.php?page=logs'],
        ];
        $page_titles = [
            'dashboard' => 'Dashboard',
            'members' => 'Information Management',
            'events' => 'Events & Take Attendance',
            'event_attendance' => 'Event Attendance',
            'attendance' => 'Take Attendance',
            'reports' => 'Reports',
            'users' => 'Officers',
            'logs' => 'Activity Logs',
        ];
    ?>

    <div class="app-shell">
        <aside class="app-sidebar">
            <div class="sidebar-brand">
                <img class="sidebar-logo" src="ics-logo.png" alt="Integrated Computer Society logo">
                <div class="sidebar-brand-text">
                    <strong>ICS Attendance</strong>
                    <span>Digital Attendance</span>
                </div>
            </div>
            <nav class="app-nav" aria-label="Primary">
                <?php foreach ($nav_items as [$nav_page, $nav_label, $nav_index, $nav_href]): ?>
                    <?php $nav_active = $nav_page === 'events' ? in_array($page, ['events', 'event_attendance'], true) : $page === $nav_page; ?>
                    <a class="nav-link<?= $nav_active ? ' active' : '' ?>" href="<?= $nav_href ?>"<?= $nav_active ? ' aria-current="page"' : '' ?>>
                        <span class="nav-index" aria-hidden="true"><?= $nav_index ?></span>
                        <span><?= htmlspecialchars($nav_label, ENT_QUOTES, 'UTF-8') ?></span>
                    </a>
                <?php endforeach; ?>
            </nav>
            <div class="sidebar-footer">
                <div class="sidebar-user">
                    <span class="user-name"><?= htmlspecialchars((string)($_SESSION['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                    <span class="user-role"><?= htmlspecialchars((string)($_SESSION['role'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <a class="logout-link" href="index.php?action=logout">Logout</a>
            </div>
        </aside>

        <div class="app-main">
            <header class="topbar">
                <div class="topbar-title">
                    <span class="topbar-eyebrow">ICS · Digital Attendance System</span>
                    <strong><?= htmlspecialchars($page_titles[$page] ?? 'Dashboard', ENT_QUOTES, 'UTF-8') ?></strong>
                </div>
                <div class="topbar-meta">
                    <span class="topbar-date"><?= htmlspecialchars(date('l, F j, Y'), ENT_QUOTES, 'UTF-8') ?> (PHT)</span>
                    <span class="topbar-user"><?= htmlspecialchars((string)($_SESSION['username'] ?? ''), ENT_QUOTES, 'UTF-8') ?><span class="topbar-role"> · <?= htmlspecialchars((string)($_SESSION['role'] ?? ''), ENT_QUOTES, 'UTF-8') ?></span></span>
                    <a class="logout-link topbar-logout" href="index.php?action=logout">Logout</a>
                </div>
            </header>

            <main class="container">

                <div class="page-alerts">
                    <?php if (!$is_admin): ?>
                        <div class="alert-info" role="status">Staff access is view-only. A management-role account is required to make changes.</div>
                    <?php endif; ?>

                    <!-- Notifications -->
                    <?php if (isset($_SESSION['msg'])): ?>
                        <?php
                            $flash_message = $_SESSION['msg'];
                            $flash_status = $_SESSION['msg_status'] ?? null;
                            unset($_SESSION['msg'], $_SESSION['msg_status']);
                        ?>
                        <div class="alert-success<?= $flash_status !== null ? ' checkin-success' : '' ?>"<?= $flash_status !== null ? ' role="status" aria-live="polite"' : '' ?>>
                            <span><?= htmlspecialchars($flash_message, ENT_QUOTES, 'UTF-8') ?></span>
                            <?php if ($flash_status !== null): ?>
                                <span class="checkin-result">
                                    <strong>Status:</strong>
                                    <span class="status-badge result-status <?= attendance_status_class((string)$flash_status) ?>"><?= htmlspecialchars((string)$flash_status, ENT_QUOTES, 'UTF-8') ?></span>
                                </span>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($_SESSION['msg_err'])): ?>
                        <div class="alert-danger" role="alert"><?= $_SESSION['msg_err']; unset($_SESSION['msg_err']); ?></div>
                    <?php endif; ?>
                </div>
                <?php if (isset($_SESSION['event_checkin_result'])): ?>
                    <?php
                        $event_checkin_result = $_SESSION['event_checkin_result'];
                        unset($_SESSION['event_checkin_result']);
                        $event_checkin_success = ($event_checkin_result['type'] ?? '') === 'success';
                    ?>
                    <div id="event-checkin-modal" class="event-checkin-modal" role="presentation">
                        <section class="event-checkin-dialog<?= $event_checkin_success ? '' : ' is-error' ?>" role="dialog" aria-modal="true" aria-labelledby="event-checkin-title" aria-describedby="event-checkin-message">
                            <div class="dialog-icon<?= $event_checkin_success ? '' : ' is-error' ?>" aria-hidden="true">
                                <?php if ($event_checkin_success): ?>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="square" stroke-linejoin="miter"><path d="M20 6 9 17l-5-5"/></svg>
                                <?php else: ?>
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="square"><path d="M12 8v5"/><path d="M12 16.5v.5"/><path d="M10.3 3.9 2.6 17a2 2 0 0 0 1.7 3h15.4a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/></svg>
                                <?php endif; ?>
                            </div>
                            <h2 id="event-checkin-title"><?= $event_checkin_success ? 'Event Check-in Successful' : 'Event Check-in Failed' ?></h2>
                            <p id="event-checkin-message"><?= htmlspecialchars((string)($event_checkin_result['message'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                            <?php if ($event_checkin_success): ?>
                                <?php $event_result_status = (string)($event_checkin_result['status'] ?? 'Present'); ?>
                                <div><span class="status-badge result-status <?= attendance_status_class($event_result_status) ?>"><?= htmlspecialchars($event_result_status, ENT_QUOTES, 'UTF-8') ?></span></div>
                            <?php endif; ?>
                            <button type="button" class="btn" id="event-checkin-close">Close</button>
                        </section>
                    </div>
                    <script src="assets/js/event-checkin-modal.js?v=20261027"></script>
                <?php endif; ?>

                <!-- --- SECTION 5: MODULES --- -->

                <?php if ($page === 'dashboard'): ?>
                    <!-- MODULE 1: DASHBOARD -->
                    <div class="page-header">
                        <div>
                            <p class="eyebrow">Overview</p>
                            <h2>Dashboard</h2>
                            <p>Attendance and event activity at a glance.</p>
                        </div>
                        <div class="page-header-actions">
                            <span class="badge badge-outline"><?= htmlspecialchars(date('l, F j, Y'), ENT_QUOTES, 'UTF-8') ?> · PHT</span>
                        </div>
                    </div>
                    <?php /* Dashboard figures are prepared by index.php (Firestore store). */ ?>
                    <section class="card dashboard-section-card" aria-labelledby="dashboard-organization-title">
                        <div class="card-header">
                            <div>
                                <h3 id="dashboard-organization-title">Organization</h3>
                                <p>Members and system access</p>
                            </div>
                        </div>
                        <div class="dashboard-stats-grid">
                            <div class="dashboard-stat-card">
                                <span class="dashboard-stat-label">Total Members</span>
                                <strong class="dashboard-stat-value"><?= (int)$total_members ?></strong>
                                <span class="dashboard-stat-detail">Registered in the member directory</span>
                            </div>
                            <div class="dashboard-stat-card">
                                <span class="dashboard-stat-label">Officers</span>
                                <strong class="dashboard-stat-value"><?= (int)$total_users ?></strong>
                                <span class="dashboard-stat-detail">Accounts with system access</span>
                            </div>
                        </div>
                    </section>
                    <section class="card attendance-timeline" aria-labelledby="dashboard-timeline-title">
                        <div class="card-header">
                            <div>
                                <h3 id="dashboard-timeline-title">Attendance Timeline</h3>
                                <p>Daily percentage of members over the last 8 days.</p>
                            </div>
                            <label class="attendance-timeline-filter">
                                <span>Show</span>
                                <select id="attendance-timeline-metric" aria-label="Attendance timeline status">
                                    <option value="attendance">Attendance</option>
                                    <option value="present">Present</option>
                                    <option value="late">Late</option>
                                    <option value="absent">Absent</option>
                                </select>
                            </label>
                        </div>
                        <p id="attendance-timeline-status" class="attendance-timeline-status" role="status" aria-live="polite">
                            Auto-refreshes every minute.
                        </p>
                        <div
                            id="attendance-timeline-chart"
                            class="attendance-timeline-chart"
                            data-points="<?= htmlspecialchars(json_encode($dashboard_attendance_points, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT), ENT_QUOTES, 'UTF-8') ?>"
                        >
                            <svg class="attendance-timeline-svg" viewBox="0 0 760 300" role="img" aria-labelledby="attendance-timeline-svg-title attendance-timeline-svg-description">
                                <title id="attendance-timeline-svg-title">Attendance percentage over the last 8 days</title>
                                <desc id="attendance-timeline-svg-description">A line chart showing the selected attendance status as a percentage of all members.</desc>
                                <g class="attendance-chart-grid" aria-hidden="true"></g>
                                <g class="attendance-chart-y-labels" aria-hidden="true"></g>
                                <path class="attendance-chart-line" aria-hidden="true"></path>
                                <g class="attendance-chart-points" aria-hidden="true"></g>
                                <g class="attendance-chart-x-labels" aria-hidden="true"></g>
                            </svg>
                            <p class="attendance-chart-empty" hidden>No attendance records are available for this period.</p>
                        </div>
                    </section>
                    <section class="card dashboard-section-card" aria-labelledby="dashboard-attendance-title">
                        <div class="card-header">
                            <div>
                                <h3 id="dashboard-attendance-title">Today's Attendance</h3>
                                <p>Daily check-ins recorded so far</p>
                            </div>
                            <?php if ($is_admin): ?><a class="btn btn-outline btn-sm" href="index.php?page=attendance">Take Attendance</a><?php endif; ?>
                        </div>
                        <div class="dashboard-stats-grid">
                            <div class="dashboard-stat-card stat-green">
                                <span class="dashboard-stat-label">Present</span>
                                <strong class="dashboard-stat-value"><?= (int)$today_present ?></strong>
                                <span class="dashboard-stat-detail">Checked in on time</span>
                            </div>
                            <div class="dashboard-stat-card stat-amber">
                                <span class="dashboard-stat-label">Late</span>
                                <strong class="dashboard-stat-value"><?= (int)$today_late ?></strong>
                                <span class="dashboard-stat-detail">Checked in after the cutoff</span>
                            </div>
                            <div class="dashboard-stat-card">
                                <span class="dashboard-stat-label">Total Check-ins</span>
                                <strong class="dashboard-stat-value"><?= (int)$today_attendance_records ?></strong>
                                <span class="dashboard-stat-detail">All attendance records for today</span>
                            </div>
                        </div>
                    </section>
                    <section class="card dashboard-section-card" aria-labelledby="dashboard-events-title">
                        <div class="card-header">
                            <div>
                                <h3 id="dashboard-events-title">Events and Registration</h3>
                                <p>Upcoming events and requests that still occupy a slot</p>
                            </div>
                        </div>
                        <div class="dashboard-stats-grid">
                            <div class="dashboard-stat-card stat-blue">
                                <span class="dashboard-stat-label">Upcoming Events</span>
                                <strong class="dashboard-stat-value"><?= (int)$upcoming_events ?></strong>
                                <span class="dashboard-stat-detail">Scheduled today or later</span>
                            </div>
                            <div class="dashboard-stat-card stat-green">
                                <span class="dashboard-stat-label">Event Registrations</span>
                                <strong class="dashboard-stat-value"><?= (int)$event_registrations ?></strong>
                                <span class="dashboard-stat-detail">Pending and approved requests</span>
                            </div>
                            <div class="dashboard-stat-card stat-green">
                                <span class="dashboard-stat-label">Approved Registrations</span>
                                <strong class="dashboard-stat-value"><?= (int)$approved_event_registrations ?></strong>
                                <span class="dashboard-stat-detail">Approved requests for upcoming events</span>
                            </div>
                            <div class="dashboard-stat-card stat-amber">
                                <span class="dashboard-stat-label">Awaiting Approval</span>
                                <strong class="dashboard-stat-value"><?= (int)$pending_event_approvals ?></strong>
                                <span class="dashboard-stat-detail">Pending requests for upcoming events</span>
                                <?php if ($is_admin): ?>
                                    <a class="btn btn-outline btn-sm dashboard-stat-action" href="index.php?page=reports&amp;approval_status=Pending">Review pending</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </section>
                    <div class="dashboard-actions">
                        <a class="btn" href="index.php?page=events">Open Event Dashboard</a>
                        <a class="btn btn-outline" href="index.php?page=reports">View Reports</a>
                    </div>
                    <script src="assets/js/dashboard-attendance.js?v=20261208-live-refresh"></script>

                <?php elseif ($page === 'events'): ?>
                    <div class="page-header">
                        <div>
                            <p class="eyebrow">Events</p>
                            <h2>Events &amp; Take Attendance<?= $is_admin ? '' : ' <span class="muted">(View Only)</span>' ?></h2>
                            <p>Create events, manage registration, and open an event roster to scan OnePass check-ins.</p>
                        </div>
                    </div>
                    <div class="stack">
                    <?php if ($is_admin): ?>
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3>Create Event</h3>
                                    <p>New events are listed on the public directory while registration is open.</p>
                                </div>
                            </div>
                            <form method="POST" action="index.php?page=events" enctype="multipart/form-data">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                <div class="form-grid">
                                    <div class="field">
                                        <label for="event-title">Event title</label>
                                        <input id="event-title" type="text" name="title" maxlength="150" placeholder="e.g. General Assembly" required>
                                    </div>
                                    <div class="field">
                                        <label for="event-location">Location</label>
                                        <input id="event-location" type="text" name="location" maxlength="150" placeholder="Venue" required>
                                    </div>
                                    <div class="field">
                                        <label for="event-date">Date</label>
                                        <input id="event-date" type="date" name="event_date" required>
                                    </div>
                                    <div class="field">
                                        <label for="event-time">Time (optional)</label>
                                        <input id="event-time" type="time" name="event_time">
                                    </div>
                                    <div class="field">
                                        <label for="event-slots">Slot limit</label>
                                        <input id="event-slots" type="number" name="slot_limit" min="1" step="1" placeholder="e.g. 100" required>
                                    </div>
                                    <div class="field">
                                        <label for="event-description">Description (optional)</label>
                                        <input id="event-description" type="text" name="description" maxlength="500" placeholder="Short description">
                                    </div>
                                    <div class="field field-span">
                                        <label for="event-image">Event image (optional, JPG/PNG/WebP, max 5 MB)</label>
                                        <input id="event-image" type="file" name="event_image" accept="image/jpeg,image/png,image/webp">
                                    </div>
                                </div>
                                <div class="form-actions">
                                    <button type="submit" name="action_event_create" class="btn">Create Event</button>
                                </div>
                            </form>
                        </div>
                    <?php endif; ?>
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3>Events, Capacity &amp; Registration</h3>
                                    <p><?= $is_admin ? 'Use the public link on an event row to share its registration page.' : 'Rosters and capacity for every event.' ?></p>
                                </div>
                            </div>
                            <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr><th scope="col">Event</th><th scope="col">Date / Time</th><th scope="col">Location</th><th scope="col">Registered / Slots</th><th scope="col">Checked In</th><th scope="col">Registration</th><th scope="col"><?= $is_admin ? 'Actions' : 'View' ?></th></tr>
                                </thead>
                                <tbody>
                                <?php /* $events (with counts) prepared by index.php */
                                if (empty($events)):
                                ?>
                                    <tr class="empty-row"><td colspan="7">Wala pang event.</td></tr>
                                <?php else: foreach ($events as $event): ?>
                                    <?php
                                        $capacity_total = (int)$event['slot_limit'];
                                        $capacity_used = (int)$event['registration_count'];
                                        $capacity_pct = $capacity_total > 0 ? min(100, (int)round($capacity_used / $capacity_total * 100)) : 0;
                                        $public_event_href = 'index.php?action=register_event&event_id=' . htmlspecialchars((string)$event['id'], ENT_QUOTES, 'UTF-8');
                                    ?>
                                    <tr>
                                        <td>
                                            <div class="cell-title">
                                                <?php if (!empty($event['image_path'])): ?>
                                                    <img class="event-thumbnail" src="<?= htmlspecialchars($event['image_path'], ENT_QUOTES, 'UTF-8') ?>" alt="">
                                                <?php endif; ?>
                                                <div class="cell-title-text">
                                                    <strong><?= htmlspecialchars($event['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                                                    <?php if (!empty($event['description'])): ?><small><?= htmlspecialchars($event['description'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                                                </div>
                                            </div>
                                            <?php if ($is_admin): ?>
                                                <form method="POST" action="index.php?page=events" class="event-image-form" enctype="multipart/form-data">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="event_id" value="<?= htmlspecialchars((string)$event['id'], ENT_QUOTES, 'UTF-8') ?>">
                                                    <label for="event-image-<?= htmlspecialchars((string)$event['id'], ENT_QUOTES, 'UTF-8') ?>"><?= !empty($event['image_path']) ? 'Replace image' : 'Add image' ?></label>
                                                    <input id="event-image-<?= htmlspecialchars((string)$event['id'], ENT_QUOTES, 'UTF-8') ?>" type="file" name="event_image" accept="image/jpeg,image/png,image/webp" required>
                                                    <button type="submit" name="action_event_image_update" class="btn btn-outline btn-sm">Upload</button>
                                                </form>
                                            <?php endif; ?>
                                        </td>
                                        <td class="mono" style="white-space:nowrap"><?= htmlspecialchars($event['event_date'], ENT_QUOTES, 'UTF-8') ?><?= $event['event_time'] ? '<br>' . htmlspecialchars(substr($event['event_time'], 0, 5), ENT_QUOTES, 'UTF-8') : '' ?></td>
                                        <td><?= htmlspecialchars($event['location'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td>
                                            <div class="capacity">
                                                <span><strong><?= (int)$event['registration_count'] ?></strong> / <?= (int)$event['slot_limit'] ?> registered</span>
                                                <span class="capacity-bar" role="img" aria-label="<?= $capacity_pct ?>% of slots filled"><span class="capacity-fill" style="width: <?= $capacity_pct ?>%"></span></span>
                                                <small class="cell-muted"><?= (int)$event['pending_count'] ?> pending approval</small>
                                            </div>
                                        </td>
                                        <td><strong><?= (int)$event['checked_in_count'] ?></strong></td>
                                        <td><span class="status-badge <?= (int)$event['registration_open'] ? 'status-present' : 'status-absent' ?>"><?= (int)$event['registration_open'] ? 'Open' : 'Closed' ?></span></td>
                                        <td>
                                            <div class="row-actions">
                                                <a class="btn btn-sm" href="index.php?page=event_attendance&amp;event_id=<?= htmlspecialchars((string)$event['id'], ENT_QUOTES, 'UTF-8') ?>"><?= $is_admin ? 'Take Attendance' : 'View Roster' ?></a>
                                                <?php if ($is_admin): ?>
                                                    <a class="btn btn-outline btn-sm" href="<?= $public_event_href ?>" target="_blank" rel="noopener">Public Event Link</a>
                                                    <button type="button" class="btn btn-ghost btn-sm" data-copy-href="<?= $public_event_href ?>">Copy link</button>
                                                    <form method="POST" action="index.php?page=events">
                                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                                        <input type="hidden" name="event_id" value="<?= htmlspecialchars((string)$event['id'], ENT_QUOTES, 'UTF-8') ?>">
                                                        <input type="hidden" name="registration_open" value="<?= (int)$event['registration_open'] ? '0' : '1' ?>">
                                                        <button type="submit" name="action_event_toggle" class="btn btn-sm <?= (int)$event['registration_open'] ? 'btn-destructive' : 'btn-success' ?>"><?= (int)$event['registration_open'] ? 'Close Registration' : 'Open Registration' ?></button>
                                                    </form>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                            </div>
                        </div>
                    </div>

                <?php elseif ($page === 'event_attendance'): ?>
                    <?php /* $selected_event / $event_roster / roster counts prepared by index.php */
                        $event_id = request_event_id($_GET['event_id'] ?? null);
                    ?>
                    <div class="page-header">
                        <div>
                            <p class="eyebrow">Event roster</p>
                            <h2><?= $is_admin ? 'Event Take Attendance &amp; Roster' : 'Event Roster <span class="muted">(View Only)</span>' ?></h2>
                            <p>Scan OnePass Digital ID QR codes to check in approved attendees.</p>
                        </div>
                        <div class="page-header-actions">
                            <a class="btn btn-outline btn-sm" href="index.php?page=events">← Back to Events</a>
                        </div>
                    </div>
                    <?php if (!$selected_event): ?>
                        <div class="card"><p>Hindi nahanap ang event.</p><a class="btn" href="index.php?page=events">Back to Events</a></div>
                    <?php else: ?>
                        <?php /* $event_roster + $roster_active_count/$roster_pending_count prepared by index.php */ ?>
                        <div class="stack">
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3><?= htmlspecialchars($selected_event['title'], ENT_QUOTES, 'UTF-8') ?></h3>
                                    <p><?= (int)$roster_active_count ?> / <?= (int)$selected_event['slot_limit'] ?> slots · <?= (int)$roster_pending_count ?> pending approval</p>
                                </div>
                                <span class="status-badge <?= (int)$selected_event['registration_open'] ? 'status-present' : 'status-absent' ?>"><?= (int)$selected_event['registration_open'] ? 'Registration open' : 'Registration closed' ?></span>
                            </div>
                            <dl class="meta-grid">
                                <div><dt>Date</dt><dd class="mono"><?= htmlspecialchars($selected_event['event_date'], ENT_QUOTES, 'UTF-8') ?></dd></div>
                                <div><dt>Time</dt><dd class="mono"><?= $selected_event['event_time'] ? htmlspecialchars(substr($selected_event['event_time'], 0, 5), ENT_QUOTES, 'UTF-8') : 'Not set' ?></dd></div>
                                <div><dt>Location</dt><dd><?= htmlspecialchars($selected_event['location'], ENT_QUOTES, 'UTF-8') ?></dd></div>
                            </dl>
                        </div>
                        <?php if ($is_admin): ?>
                        <div class="checkin-layout">
                            <div class="card">
                                <div class="card-header">
                                    <div>
                                        <h3>Scan OnePass QR</h3>
                                        <p>Point the camera at the student's OnePass Digital ID.</p>
                                    </div>
                                </div>
                                <div id="event-reader" class="qr-reader"></div>
                                <p id="event-scan-status" class="scan-status" role="status" aria-live="polite">
                                    OnePass Digital ID QR codes only. The server verifies membership with OnePass and enforces approved registration before check-in.
                                </p>
                            </div>
                            <div class="card">
                                <div class="card-header">
                                    <div>
                                        <h3>Scanned OnePass Check-in</h3>
                                        <p>The scanned serial appears here before submission.</p>
                                    </div>
                                </div>
                                <form id="event-checkin-form" class="checkin-form" method="POST" action="index.php?page=event_attendance&amp;event_id=<?= $event_id ?>">
                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="event_id" value="<?= $event_id ?>">
                                    <input type="hidden" name="onepass_query" maxlength="100">
                                    <input type="hidden" name="onepass_sig" maxlength="500">
                                    <div class="field">
                                        <label for="event_member_code">OnePass QR / Serial</label>
                                        <input type="text" id="event_member_code" name="member_code" maxlength="50" placeholder="Scan OnePass QR" required>
                                    </div>
                                    <button type="submit" name="action_event_checkin" class="btn btn-success btn-block">Check In to This Event</button>
                                </form>
                            </div>
                        </div>
                        <?php endif; ?>
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3>Registered Members</h3>
                                    <p><?= (int)$roster_active_count ?> active registration(s) · <?= (int)$roster_pending_count ?> pending approval</p>
                                </div>
                            </div>
                            <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr><th scope="col">Member ID</th><th scope="col">Name</th><th scope="col">Department</th><th scope="col">Registered</th><th scope="col">Approval</th><th scope="col">Event Attendance</th><?php if ($is_admin): ?><th scope="col">Actions</th><?php endif; ?></tr>
                                </thead>
                                <tbody>
                                <?php if (empty($event_roster)): ?>
                                    <tr class="empty-row"><td colspan="<?= $is_admin ? '7' : '6' ?>">Wala pang member na naka-register sa event na ito.</td></tr>
                                <?php else: foreach ($event_roster as $roster_member): ?>
                                    <?php $event_status = event_checkin_status($roster_member['checked_in_at'], $selected_event['event_date'], $selected_event['event_time']); ?>
                                    <tr>
                                        <td class="cell-id"><?= htmlspecialchars($roster_member['member_code'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><strong><?= htmlspecialchars($roster_member['first_name'] . ' ' . $roster_member['last_name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                        <td><?= htmlspecialchars($roster_member['department'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td class="cell-muted mono" style="white-space:nowrap"><?= htmlspecialchars($roster_member['registered_at'], ENT_QUOTES, 'UTF-8') ?></td>
                                        <td><span class="status-badge <?= $roster_member['approval_status'] === 'Approved' ? 'status-present' : ($roster_member['approval_status'] === 'Rejected' ? 'status-absent' : 'status-late') ?>"><?= htmlspecialchars($roster_member['approval_status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                        <td>
                                            <span class="status-badge <?= attendance_status_class($event_status) ?>"><?= htmlspecialchars($event_status, ENT_QUOTES, 'UTF-8') ?></span>
                                            <?php if ($roster_member['checked_in_at']): ?><br><small class="cell-muted mono"><?= htmlspecialchars($roster_member['checked_in_at'], ENT_QUOTES, 'UTF-8') ?></small><?php endif; ?>
                                        </td>
                                        <?php if ($is_admin): ?><td>
                                            <div class="row-actions">
                                                <?php if ($roster_member['approval_status'] === 'Pending'): ?>
                                                    <div style="display:flex;gap:8px;flex-wrap:wrap">
                                                    <?php foreach (['Approved' => 'Approve', 'Rejected' => 'Reject'] as $next_status => $button_label): ?>
                                                        <form method="POST" action="index.php?page=event_attendance&amp;event_id=<?= $event_id ?>" class="inline-registration-form">
                                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                                            <input type="hidden" name="event_id" value="<?= $event_id ?>">
                                                            <input type="hidden" name="registration_id" value="<?= htmlspecialchars((string)$roster_member['registration_id'], ENT_QUOTES, 'UTF-8') ?>">
                                                            <input type="hidden" name="approval_status" value="<?= $next_status ?>">
                                                            <button type="submit" name="action_event_registration_approval" class="btn btn-sm <?= $next_status === 'Approved' ? 'btn-success' : 'btn-destructive' ?>"><?= $button_label ?></button>
                                                        </form>
                                                    <?php endforeach; ?>
                                                    </div>
                                                <?php endif; ?>
                                                <form method="POST" action="index.php?page=event_attendance&amp;event_id=<?= $event_id ?>" data-confirm="Sigurado ka bang aalisin ang member na ito sa event roster? Mabubura rin ang check-in record nito.">
                                                    <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                                    <input type="hidden" name="event_id" value="<?= $event_id ?>">
                                                    <input type="hidden" name="registration_id" value="<?= htmlspecialchars((string)$roster_member['registration_id'], ENT_QUOTES, 'UTF-8') ?>">
                                                    <button type="submit" name="action_event_registration_delete" class="btn btn-destructive btn-sm">Delete</button>
                                                </form>
                                            </div>
                                        </td><?php endif; ?>
                                    </tr>
                                <?php endforeach; endif; ?>
                                </tbody>
                            </table>
                            </div>
                            <p class="table-note">Event status: Present kung naka-check in bago o eksakto sa oras ng event; Late kung pagkatapos ng oras ng event. Kung walang itinakdang oras ang event, Present ang status ng naka-check in.</p>
                            <?php if ($is_admin): ?><p class="table-note">Pending registrations reserve a slot. Only approved members can check in; rejecting a request releases its reserved slot.</p><?php endif; ?>
                        </div>
                        </div>
                        <?php if ($is_admin): ?>
                        <script src="assets/js/event-qr-scanner.js?v=20261213-onepass-only"></script>
                        <?php endif; ?>
                    <?php endif; ?>

                <?php elseif ($page === 'members'): ?>
                    <!-- MODULE 2: INFORMATION MANAGEMENT (OnePass-provisioned members) -->
                    <div class="page-header">
                        <div>
                            <p class="eyebrow">Directory</p>
                            <h2>Information Management<?= $is_admin ? '' : ' <span class="muted">(View Only)</span>' ?></h2>
                            <p>OnePass-provisioned member records. Records are created when a student first signs in with OnePass.</p>
                        </div>
                    </div>

                    <div class="stack">
                    <?php if ($is_admin): ?>
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3>OnePass Member Sync</h3>
                                <p>Student members are OnePass-only: a member record is auto-created when a student first signs in with OnePass. Share the sign-in page (<span class="mono">index.php?action=register_member</span>), or sync the directory here to link existing records to OnePass serials so OnePass QR codes resolve at check-in.</p>
                            </div>
                        </div>
                        <div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center">
                            <?php $onepass_button_href = 'index.php?action=onepass_login&return=member'; $onepass_button_target = '_blank'; include __DIR__ . '/onepass-button.php'; unset($onepass_button_href, $onepass_button_target); ?>
                            <form method="POST" action="index.php?page=members">
                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                <button type="submit" name="action_onepass_member_sync" class="btn btn-outline">Sync OnePass Directory</button>
                            </form>
                        </div>
                        <p class="table-note">Requires <span class="mono">ONEPASS_PAT_TOKEN</span> in <span class="mono">.env</span> (or <span class="mono">personal_access_token</span> in <span class="mono">onepass-config.php</span>).</p>
                    </div>
                    <?php endif; ?>

                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3>Members Directory</h3>
                                <p><?= count($members) ?> member(s) · OnePass serials resolve QR check-ins</p>
                            </div>
                        </div>
                        <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th scope="col">OnePass Serial</th>
                                    <th scope="col">Student ID</th>
                                    <th scope="col">Full Name</th>
                                    <th scope="col">Department</th>
                                    <th scope="col">Year &amp; Section</th>
                                    <?php if ($is_admin): ?><th scope="col">Actions</th><?php endif; ?>
                                </tr>
                            </thead>
                            <tbody>
                            <?php /* $members prepared by index.php */
                            if (empty($members)):
                            ?>
                                <tr class="empty-row"><td colspan="<?= $is_admin ? '6' : '5' ?>">Wala pang member records.</td></tr>
                            <?php else: foreach ($members as $m):
                            ?>
                            <tr>
                                <td><?= !empty($m['onepass_member_number']) ? '<span class="cell-id">' . htmlspecialchars($m['onepass_member_number'], ENT_QUOTES, 'UTF-8') . '</span>' : '<span class="status-badge status-pending">Not linked</span>' ?></td>
                                <td class="cell-id"><?= htmlspecialchars($m['member_code'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><strong><?= htmlspecialchars($m['first_name'] . ' ' . $m['last_name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars($m['department'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= $m['year_level'] !== null && $m['section'] !== null ? '<span class="badge badge-outline">' . (int)$m['year_level'] . htmlspecialchars($m['section'], ENT_QUOTES, 'UTF-8') . '</span>' : '<span class="cell-muted">Not set</span>' ?></td>
                                <?php if ($is_admin): ?>
                                <td>
                                    <form method="POST" action="index.php?page=members" data-confirm="Sigurado ka bang gusto mong burahin ito?">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="action_member_delete" value="<?= htmlspecialchars((string)$m['member_code'], ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" class="btn btn-destructive btn-sm">Delete</button>
                                    </form>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                    </div>


                <?php elseif ($page === 'attendance'): ?>
                    <!-- MODULE: QR SCANNER & MANUAL ATTENDANCE -->
                    <div class="page-header">
                        <div>
                            <p class="eyebrow">Daily attendance</p>
                            <h2>Take Attendance</h2>
                            <p>Scan the student's OnePass Digital ID QR. One record per member per day; status is derived from the PHT cutoff.</p>
                        </div>
                    </div>
                    <?php if ($is_admin): ?>
                    <div class="checkin-layout">
                        <!-- Camera Scanner Card -->
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3>Scan OnePass QR Code</h3>
                                    <p>Membership is verified with OnePass on the server.</p>
                                </div>
                            </div>
                            <div id="reader" class="qr-reader"></div>
                            <p id="attendance-scan-status" class="scan-status" role="status" aria-live="polite">
                                OnePass Digital ID QR codes only; membership is verified with OnePass on the server.
                            </p>
                        </div>

                        <!-- Scanned OnePass Submission Form -->
                        <div class="card">
                            <div class="card-header">
                                <div>
                                    <h3>Scanned OnePass Entry</h3>
                                    <p>The scanned serial appears here before submission.</p>
                                </div>
                            </div>
                            <form id="attendance-form" class="checkin-form" method="POST" action="index.php?page=attendance">
                                <input type="hidden" name="onepass_query" maxlength="100">
                                <input type="hidden" name="onepass_sig" maxlength="500">
                                <div class="field">
                                    <label for="member_code_input">OnePass QR / Serial</label>
                                    <input type="text" id="member_code_input" name="member_code" placeholder="Scan OnePass QR" required>
                                </div>
                                <ul class="checkin-notes">
                                    <li>Local QR codes and manually typed Student IDs are no longer accepted.</li>
                                    <li>Time In and automatic status use Philippine Time (PHT, UTC+8). Present before <?= htmlspecialchars(ATTENDANCE_LATE_CUTOFF, ENT_QUOTES, 'UTF-8') ?>; Late after that.</li>
                                </ul>
                                <button type="submit" name="action_take_attendance" class="btn btn-success btn-block">Submit Attendance</button>
                            </form>
                        </div>
                    </div>

                    <script src="assets/js/attendance-qr-scanner.js?v=20261213-onepass-only"></script>
                    <?php else: ?>
                    <div class="card">
                        <p>Staff accounts cannot record or edit attendance. Use Reports to view attendance records.</p>
                        <a class="btn btn-outline" href="index.php?page=reports">View Attendance Reports</a>
                    </div>
                    <?php endif; ?>


                <?php elseif ($page === 'reports'): ?>
                    <!-- MODULE 3: REPORTS -->
                    <div class="page-header">
                        <div>
                            <p class="eyebrow">Reports</p>
                            <h2>Attendance Reports</h2>
                            <p>Daily attendance records and the full event registration report.</p>
                        </div>
                    </div>
                    <?php $selected_date = $_GET['filter_date'] ?? date('Y-m-d'); ?>
                    <div class="stack">
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3>Daily Attendance</h3>
                                <p>Records for <?= htmlspecialchars($selected_date, ENT_QUOTES, 'UTF-8') ?> (PHT)</p>
                            </div>
                        </div>
                        <form method="GET" action="index.php" class="filter-bar" style="margin-bottom:20px">
                            <input type="hidden" name="page" value="reports">
                            <div class="field">
                                <label for="filter-date">Filter Date</label>
                                <input id="filter-date" type="date" name="filter_date" value="<?= htmlspecialchars((string)$selected_date, ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <button type="submit" class="btn btn-outline">Apply Filter</button>
                        </form>
                        <div class="table-wrap">
                        <table>
                            <thead>
                                <tr><th scope="col">Member Code</th><th scope="col">Name</th><th scope="col">Department</th><th scope="col">Status</th><th scope="col">Time In (PHT, UTC+8)</th><?php if ($is_admin): ?><th scope="col">Action</th><?php endif; ?></tr>
                            </thead>
                            <tbody>
                            <?php /* $records prepared by index.php */
                            if (empty($records)) {
                                echo "<tr class='empty-row'><td colspan='" . ($is_admin ? '6' : '5') . "'>Walang records para sa petsang ito.</td></tr>";
                            } else {
                                foreach ($records as $r):
                            ?>
                            <tr>
                                <td class="cell-id"><?= htmlspecialchars($r['member_code'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><strong><?= htmlspecialchars($r['first_name'] . ' ' . $r['last_name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><?= htmlspecialchars($r['department'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><span class="status-badge <?= attendance_status_class($r['status']) ?>"><?= htmlspecialchars($r['status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="mono"><?= htmlspecialchars($r['time_in'], ENT_QUOTES, 'UTF-8') ?></td>
                                <?php if ($is_admin): ?>
                                <td>
                                    <form method="POST" action="index.php?page=reports" data-confirm="Sigurado ka bang buburahin ang attendance record na ito?">
                                        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="attendance_id" value="<?= htmlspecialchars((string)$r['id'], ENT_QUOTES, 'UTF-8') ?>">
                                        <input type="hidden" name="filter_date" value="<?= htmlspecialchars($selected_date, ENT_QUOTES, 'UTF-8') ?>">
                                        <button type="submit" name="action_attendance_delete" class="btn btn-destructive btn-sm">Delete</button>
                                    </form>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; } ?>
                            </tbody>
                        </table>
                        </div>
                    </div>

                    <?php /* $report_events / $event_report_records / filter values prepared by index.php */ ?>
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3>Event Registration Report</h3>
                                <p>Filter by event, date range, and approval status.</p>
                            </div>
                        </div>
                        <form method="GET" action="index.php" class="filter-bar" style="margin-bottom:20px">
                            <input type="hidden" name="page" value="reports">
                            <input type="hidden" name="filter_date" value="<?= htmlspecialchars((string)$selected_date, ENT_QUOTES, 'UTF-8') ?>">
                            <div class="field field-grow">
                                <label for="report-event-id">Event</label>
                                <select id="report-event-id" name="event_id">
                                    <option value="0">All events</option>
                                    <?php foreach ($report_events as $report_event): ?>
                                        <option value="<?= htmlspecialchars((string)$report_event['id'], ENT_QUOTES, 'UTF-8') ?>" <?= $report_event_id === (string)$report_event['id'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($report_event['title'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($report_event['event_date'], ENT_QUOTES, 'UTF-8') ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="field">
                                <label for="event-date-from">Event date from</label>
                                <input id="event-date-from" type="date" name="event_date_from" value="<?= htmlspecialchars($event_date_from, ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="field">
                                <label for="event-date-to">Event date to</label>
                                <input id="event-date-to" type="date" name="event_date_to" value="<?= htmlspecialchars($event_date_to, ENT_QUOTES, 'UTF-8') ?>">
                            </div>
                            <div class="field">
                                <label for="approval-status-filter">Approval</label>
                                <select id="approval-status-filter" name="approval_status">
                                    <option value="">All statuses</option>
                                    <?php foreach (['Pending', 'Approved', 'Rejected'] as $status_option): ?>
                                        <option value="<?= $status_option ?>" <?= $report_approval_status === $status_option ? 'selected' : '' ?>><?= $status_option ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" class="btn">Filter Event Report</button>
                            <a class="btn btn-ghost" href="index.php?page=reports">Clear Filters</a>
                        </form>
                        <div class="table-wrap">
                        <table>
                            <thead>
                                <tr><th scope="col">Event</th><th scope="col">Event Date</th><th scope="col">Member ID</th><th scope="col">Name</th><th scope="col">Department</th><th scope="col">Registered</th><th scope="col">Approval</th><th scope="col">Event Check-in</th><?php if ($is_admin): ?><th scope="col">Action</th><?php endif; ?></tr>
                            </thead>
                            <tbody>
                            <?php if (!$event_report_records): ?>
                                <tr class="empty-row"><td colspan="<?= $is_admin ? '9' : '8' ?>">Walang event registration na tumutugma sa filters.</td></tr>
                            <?php else: foreach ($event_report_records as $event_record): ?>
                                <tr>
                                    <td><strong><?= htmlspecialchars($event_record['event_title'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                    <td class="mono" style="white-space:nowrap"><?= htmlspecialchars($event_record['event_date'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="cell-id"><?= htmlspecialchars($event_record['member_code'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($event_record['first_name'] . ' ' . $event_record['last_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($event_record['department'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="cell-muted mono" style="white-space:nowrap"><?= htmlspecialchars($event_record['registered_at'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><span class="status-badge <?= $event_record['approval_status'] === 'Approved' ? 'status-present' : ($event_record['approval_status'] === 'Rejected' ? 'status-absent' : 'status-late') ?>"><?= htmlspecialchars($event_record['approval_status'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                    <td><?= $event_record['checked_in_at'] ? '<span class="mono">' . htmlspecialchars($event_record['checked_in_at'], ENT_QUOTES, 'UTF-8') . '</span>' : '<span class="cell-muted">Not checked in</span>' ?></td>
                                    <?php if ($is_admin): ?>
                                        <td><a class="btn btn-outline btn-sm" href="index.php?page=event_attendance&amp;event_id=<?= rawurlencode((string)$event_record['event_id']) ?>">Manage</a></td>
                                    <?php endif; ?>
                                </tr>
                            <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                    </div>

                <?php elseif ($page === 'users'): ?>
                    <!-- MODULE 4: USER MANAGEMENT -->
                    <div class="page-header">
                        <div>
                            <p class="eyebrow">Access control</p>
                            <h2>Officers<?= $is_admin ? '' : ' <span class="muted">(View Only)</span>' ?></h2>
                            <p>System accounts and roles. Only the Super Admin can create or delete accounts.</p>
                        </div>
                    </div>

                    <div class="stack">
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3>Change My Password</h3>
                                <p>Update your own <?= $is_super_admin ? 'primary or second ' : '' ?>login password.</p>
                            </div>
                        </div>
                        <form method="POST" action="index.php?page=users">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                            <div class="form-grid">
                                <?php if ($is_super_admin): ?>
                                <div class="field">
                                    <label for="change-pw-target">Password to change</label>
                                    <select id="change-pw-target" name="password_target">
                                        <option value="primary">Primary Login Password (min 8 chars)</option>
                                        <option value="second">Super Admin Second Password (min 12 chars)</option>
                                    </select>
                                </div>
                                <?php endif; ?>
                                <div class="field">
                                    <label for="current-password">Current password</label>
                                    <input id="current-password" type="password" name="current_password" autocomplete="current-password" maxlength="4096" required>
                                </div>
                                <div class="field">
                                    <label for="change-new-password">New password</label>
                                    <input id="change-new-password" type="password" name="new_password" autocomplete="new-password" minlength="8" maxlength="4096" required>
                                </div>
                                <div class="field">
                                    <label for="confirm-new-password">Confirm new password</label>
                                    <input id="confirm-new-password" type="password" name="confirm_password" autocomplete="new-password" minlength="8" maxlength="4096" required>
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="submit" name="action_change_own_password" class="btn">Update Password</button>
                            </div>
                        </form>
                    </div>

                    <?php if ($is_super_admin): ?>
                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3>Create Officer</h3>
                                <p>The Super Admin role is not assignable here.</p>
                            </div>
                        </div>
                        <form method="POST" action="index.php?page=users">
                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                            <div class="form-grid">
                                <div class="field">
                                    <label for="new-username">Username</label>
                                    <input id="new-username" type="text" name="username" placeholder="e.g. jdelacruz" required>
                                </div>
                                <div class="field">
                                    <label for="new-full-name">Full name</label>
                                    <input id="new-full-name" type="text" name="full_name" placeholder="Full name" required>
                                </div>
                                <div class="field">
                                    <label for="new-password">Password</label>
                                    <input id="new-password" type="password" name="password" autocomplete="new-password" required>
                                </div>
                                <div class="field">
                                    <label for="new-role">Role</label>
                                    <select id="new-role" name="role">
                                        <option value="Staff">Staff</option>
                                        <option value="Committees">Committees</option>
                                        <option value="President">President</option>
                                        <option value="Vice President">Vice President</option>
                                    </select>
                                </div>
                            </div>
                            <div class="form-actions">
                                <button type="submit" name="action_user_add" class="btn">Create Account</button>
                            </div>
                        </form>
                    </div>
                    <?php endif; ?>

                    <div class="card">
                        <div class="card-header">
                            <div>
                                <h3>Officers List</h3>
                                <p><?= count($users) ?> account(s)<?= $is_admin ? ' · Edit details inline below' : '' ?></p>
                            </div>
                        </div>
                        <div class="table-wrap">
                        <table>
                            <thead>
                                <tr><th scope="col">Username</th><th scope="col">Full Name</th><th scope="col">Role</th><th scope="col">Created At</th><?php if ($is_admin): ?><th scope="col">Actions</th><?php endif; ?></tr>
                            </thead>
                            <tbody>
                            <?php /* $users prepared by index.php */
                            foreach ($users as $u):
                            ?>
                            <tr>
                                <td class="cell-id"><?= htmlspecialchars($u['username'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><strong><?= htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><span class="badge <?= $u['role'] === 'Super Admin' ? 'badge-danger' : 'badge-outline' ?>"><?= htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td class="cell-muted mono" style="white-space:nowrap"><?= htmlspecialchars((string)$u['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                                <?php if ($is_admin): ?>
                                <td>
                                    <?php if ($u['role'] !== 'Super Admin'): ?>
                                        <div class="row-actions">
                                        <form method="POST" action="index.php?page=users" class="officer-edit-form">
                                            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="hidden" name="action_user_update" value="<?= htmlspecialchars((string)$u['id'], ENT_QUOTES, 'UTF-8') ?>">
                                            <input type="text" name="username" value="<?= htmlspecialchars($u['username'], ENT_QUOTES, 'UTF-8') ?>" maxlength="50" required aria-label="Username">
                                            <input type="text" name="full_name" value="<?= htmlspecialchars($u['full_name'], ENT_QUOTES, 'UTF-8') ?>" maxlength="100" required aria-label="Full name">
                                            <select name="role" aria-label="Role">
                                                <option value="Staff" <?= $u['role'] === 'Staff' ? 'selected' : '' ?>>Staff</option>
                                                <option value="Committees" <?= $u['role'] === 'Committees' ? 'selected' : '' ?>>Committees</option>
                                                <option value="President" <?= $u['role'] === 'President' ? 'selected' : '' ?>>President</option>
                                                <option value="Vice President" <?= $u['role'] === 'Vice President' ? 'selected' : '' ?>>Vice President</option>
                                            </select>
                                            <input type="password" name="password" placeholder="New password (optional)" maxlength="4096" aria-label="New password, optional">
                                            <button type="submit" class="btn btn-outline btn-sm">Save Changes</button>
                                        </form>
                                        <?php if ($is_super_admin && (string)$u['id'] !== (string)$_SESSION['user_id']): ?>
                                            <form method="POST" action="index.php?page=users" data-confirm="Burahin ang user?">
                                                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>">
                                                <input type="hidden" name="action_user_delete" value="<?= htmlspecialchars((string)$u['id'], ENT_QUOTES, 'UTF-8') ?>">
                                                <button type="submit" class="btn btn-destructive btn-sm">Delete</button>
                                            </form>
                                        <?php endif; ?>
                                        </div>
                                    <?php else: ?>
                                        <em class="protected-account-label">Protected Super Admin</em>
                                    <?php endif; ?>
                                </td>
                                <?php endif; ?>
                            </tr>
                            <?php endforeach; ?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                    </div>


                <?php elseif ($page === 'logs'): ?>
                    <!-- MODULE 5: AUDIT TRAIL / ACTIVITY LOGS -->
                    <div class="page-header">
                        <div>
                            <p class="eyebrow">Audit trail</p>
                            <h2>Activity Logs</h2>
                            <p>Latest <?= count($logs) ?> entries, newest first.</p>
                        </div>
                    </div>
                    <div class="card">
                        <div class="table-wrap">
                        <table>
                            <thead>
                                <tr><th scope="col">Timestamp</th><th scope="col">User</th><th scope="col">Action</th><th scope="col">Details</th><th scope="col">Date</th></tr>
                            </thead>
                            <tbody>
                            <?php /* $logs (latest 50, username resolved) prepared by index.php */
                            if (empty($logs)):
                            ?>
                                <tr class="empty-row"><td colspan="5">Walang activity logs.</td></tr>
                            <?php else: foreach ($logs as $log):
                            ?>
                            <tr>
                                <td class="mono cell-muted" style="white-space:nowrap"><?= htmlspecialchars((string)$log['created_at'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><strong><?= htmlspecialchars($log['username'] ?? 'System', ENT_QUOTES, 'UTF-8') ?></strong></td>
                                <td><span class="log-action"><?= htmlspecialchars($log['action'], ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><?= htmlspecialchars($log['details'] ?? '', ENT_QUOTES, 'UTF-8') ?></td>
                                <td class="mono cell-muted"><?= htmlspecialchars(substr((string)$log['created_at'], 0, 10), ENT_QUOTES, 'UTF-8') ?></td>
                            </tr>
                            <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                        </div>
                    </div>
                <?php endif; ?>

            </main>
            <footer class="app-footer">Integrated Computer Society · Digital Attendance System · Philippine Time (UTC+08:00)</footer>
        </div>
    </div>

    <div id="confirm-dialog" class="confirm-dialog" role="presentation" hidden>
        <section class="confirm-dialog-panel" role="alertdialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-message">
            <h2 id="confirm-title">Are you sure?</h2>
            <p id="confirm-message"></p>
            <div class="confirm-actions">
                <button type="button" class="btn btn-outline" id="confirm-cancel">Cancel</button>
                <button type="button" class="btn btn-destructive" id="confirm-accept">Continue</button>
            </div>
        </section>
    </div>
    <script src="assets/js/ui-actions.js?v=20261213-lyra1"></script>
</body>
</html>
