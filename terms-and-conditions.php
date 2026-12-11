<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$isLoggedIn = is_logged_in();
$backPath = $isLoggedIn ? user_home() : 'login.php';
$backLabel = $isLoggedIn ? 'Back to Dashboard' : 'Back to Login';

$contactOffice = PRIVACY_CONTACT_OFFICE;
$contactEmail = PRIVACY_CONTACT_EMAIL;
$contactPhone = PRIVACY_CONTACT_PHONE;
$contactAddress = PRIVACY_CONTACT_ADDRESS;
$hasContact = $contactOffice !== '' || $contactEmail !== '' || $contactPhone !== '' || $contactAddress !== '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1a73e8">
    <meta name="description" content="Terms and Conditions for <?= e(APP_NAME) ?>, the student attendance management system of <?= e(SCHOOL_NAME) ?>.">
    <title>Terms and Conditions - <?= e(APP_NAME) ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/privacy.css')) ?>">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem("smartroll-theme");
                if (saved === "dark") document.documentElement.setAttribute("data-theme", "dark");
            } catch (e) { }
        })();
    </script>
</head>
<body class="privacy-body">

<a class="privacy-skip" href="#policy-content">Skip to terms content</a>

<header class="privacy-topbar">
    <div class="privacy-topbar-inner">
        <a class="privacy-brand" href="<?= e(url($backPath)) ?>">
            <span class="logo-mark"><span class="material-icons-round">how_to_reg</span></span>
            <span class="privacy-brand-text">
                <strong><?= e(APP_NAME) ?></strong>
                <small><?= e(SCHOOL_NAME) ?></small>
            </span>
        </a>

        <div class="privacy-topbar-actions">
            <button class="icon-btn" type="button" data-theme-toggle aria-label="Toggle dark mode" title="Toggle dark mode">
                <span class="material-icons-round">dark_mode</span>
            </button>
            <a class="privacy-back" href="<?= e(url($backPath)) ?>">
                <span class="material-icons-round" aria-hidden="true">arrow_back</span>
                <span><?= e($backLabel) ?></span>
            </a>
        </div>
    </div>
</header>

<section class="privacy-hero">
    <div class="privacy-hero-inner">
        <span class="privacy-eyebrow">
            <span class="material-icons-round" aria-hidden="true">gavel</span>
            System Use Agreement
        </span>
        <h1>Terms and Conditions</h1>
        <p class="privacy-lead">
            These Terms and Conditions govern the use of <?= e(APP_NAME) ?>, the student attendance
            management system of <?= e(SCHOOL_NAME) ?>. By accessing or using this system, you agree
            to use it responsibly and in accordance with these terms and applicable school policies.
        </p>

        <div class="privacy-meta">
            <span class="privacy-meta-item">
                <span class="material-icons-round" aria-hidden="true">groups</span>
                For authorized students, teachers, and administrators
            </span>
            <span class="privacy-meta-item">
                <span class="material-icons-round" aria-hidden="true">school</span>
                Official school attendance system
            </span>
            <span class="privacy-meta-item">
                <span class="material-icons-round" aria-hidden="true">verified_user</span>
                Use is subject to school rules and Philippine law
            </span>
        </div>
    </div>
</section>

<div class="privacy-layout">
    <aside class="privacy-toc" aria-label="On this page">
        <div class="privacy-toc-card">
            <div class="privacy-toc-title">
                <span class="material-icons-round" aria-hidden="true">toc</span>
                On this page
            </div>
            <nav>
                <a href="#acceptance">Acceptance of terms</a>
                <a href="#purpose">Purpose of the system</a>
                <a href="#accounts">Accounts and access</a>
                <a href="#acceptable-use">Acceptable use</a>
                <a href="#attendance-records">Attendance records</a>
                <a href="#privacy">Privacy and data</a>
                <a href="#availability">Availability and changes</a>
                <a href="#suspension">Suspension and termination</a>
                <a href="#liability">Disclaimer and liability</a>
                <a href="#governing-law">Governing law</a>
                <a href="#contact">Contact information</a>
            </nav>
        </div>
    </aside>

    <main id="policy-content" class="privacy-content">
        <div class="privacy-intro-card">
            <span class="material-icons-round" aria-hidden="true">info</span>
            <div>
                <strong>About these terms</strong>
                <p>
                    <?= e(APP_NAME) ?> is an internal school system used to record and monitor student
                    attendance. These terms explain the rules for using the system. They are intended to
                    support proper school use and do not replace official school policies, student handbooks,
                    or applicable laws.
                </p>
            </div>
        </div>

        <section class="privacy-section" id="acceptance">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">fact_check</span>
                <div>
                    <span class="privacy-kicker">Section 1</span>
                    <h2>Acceptance of Terms</h2>
                </div>
            </div>
            <p>
                By signing in to or using <?= e(APP_NAME) ?>, you confirm that you are an authorized user
                of <?= e(SCHOOL_NAME) ?> and that you agree to these Terms and Conditions. If you do not
                agree with these terms, do not use the system and contact the school administration for
                assistance.
            </p>
            <p>
                Your use of the system is also subject to school rules, administrative instructions, and
                applicable Philippine laws and regulations.
            </p>
        </section>

        <section class="privacy-section" id="purpose">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">assignment</span>
                <div>
                    <span class="privacy-kicker">Section 2</span>
                    <h2>Purpose of the System</h2>
                </div>
            </div>
            <p>
                <?= e(APP_NAME) ?> is provided by <?= e(SCHOOL_NAME) ?> for official school purposes,
                including:
            </p>
            <ul class="privacy-list">
                <li>Recording daily student attendance</li>
                <li>Managing class, subject, and attendance-related records</li>
                <li>Allowing teachers and administrators to monitor attendance</li>
                <li>Allowing students to view their own attendance records</li>
                <li>Generating attendance summaries and reports for school use</li>
            </ul>
            <p>
                The system is not intended for personal, commercial, or non-school use.
            </p>
        </section>

        <section class="privacy-section" id="accounts">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">manage_accounts</span>
                <div>
                    <span class="privacy-kicker">Section 3</span>
                    <h2>Accounts and Access</h2>
                </div>
            </div>
            <p>
                User accounts are created and managed by the school administration. You are responsible for
                all activity performed using your account.
            </p>
            <ul class="privacy-list">
                <li>Keep your username, email, and password confidential.</li>
                <li>Do not share your account or allow another person to use it.</li>
                <li>Provide accurate information when your profile or account details are requested.</li>
                <li>Sign out when using a shared or public device.</li>
                <li>Report suspected unauthorized access, lost credentials, or account issues to the school administration immediately.</li>
            </ul>
            <p>
                Access is granted based on your role (Student, Teacher, or Administrator). You may only
                access information and features that are assigned to your role.
            </p>
        </section>

        <section class="privacy-section" id="acceptable-use">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">rule</span>
                <div>
                    <span class="privacy-kicker">Section 4</span>
                    <h2>Acceptable Use</h2>
                </div>
            </div>
            <p>When using <?= e(APP_NAME) ?>, you agree not to:</p>
            <ul class="privacy-list">
                <li>Use the system for any unlawful, fraudulent, or unauthorized purpose</li>
                <li>Access, attempt to access, or modify records that you are not authorized to handle</li>
                <li>Submit false, misleading, or inaccurate attendance or account information</li>
                <li>Interfere with the system's operation, security, or availability</li>
                <li>Upload, transmit, or attempt to introduce malicious code or harmful content</li>
                <li>Copy, scrape, export, or share school records except as authorized by the school</li>
                <li>Use another person's account or impersonate another user</li>
            </ul>
            <div class="privacy-callout privacy-callout-warning">
                <span class="material-icons-round" aria-hidden="true">warning</span>
                <p>
                    Misuse of the system may result in account suspension, disciplinary action under school
                    policies, and other action allowed by law.
                </p>
            </div>
        </section>

        <section class="privacy-section" id="attendance-records">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">playlist_add_check</span>
                <div>
                    <span class="privacy-kicker">Section 5</span>
                    <h2>Attendance Records and Accuracy</h2>
                </div>
            </div>
            <p>
                Teachers and administrators are responsible for recording attendance accurately and in a
                timely manner. Attendance entries should reflect the actual attendance status of students
                based on school procedures.
            </p>
            <ul class="privacy-list">
                <li>Only authorized personnel may record or update attendance records.</li>
                <li>Corrections should be made promptly when an error is discovered.</li>
                <li>Students should review their attendance records and report possible errors to the appropriate teacher or school office.</li>
                <li>Attendance records stored in the system are school records and may be used for official school administration and reporting.</li>
            </ul>
            <p>
                The system is a tool to support attendance management. It does not replace the school's
                official policies for attendance, discipline, or academic records.
            </p>
        </section>

        <section class="privacy-section" id="privacy">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">shield</span>
                <div>
                    <span class="privacy-kicker">Section 6</span>
                    <h2>Privacy and Data</h2>
                </div>
            </div>
            <p>
                The collection and use of personal information in <?= e(APP_NAME) ?> are described in the
                <a href="<?= e(url('privacy-policy.php')) ?>">Privacy Policy</a>. By using the system, you
                acknowledge that personal information will be handled as described in that policy and in
                accordance with applicable school policies and the Data Privacy Act of 2012 (RA 10173).
            </p>
        </section>

        <section class="privacy-section" id="availability">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">build_circle</span>
                <div>
                    <span class="privacy-kicker">Section 7</span>
                    <h2>System Availability and Changes</h2>
                </div>
            </div>
            <p>
                The school aims to keep <?= e(APP_NAME) ?> available and functioning properly, but the
                system may be unavailable at times due to maintenance, updates, technical issues, internet
                or power interruptions, or other circumstances beyond the school's control.
            </p>
            <ul class="privacy-list">
                <li>The school may update, modify, suspend, or discontinue any part of the system when necessary.</li>
                <li>Features, forms, and reports may change as the system is improved.</li>
                <li>The school may update these Terms and Conditions when needed. The latest version will be posted on this page.</li>
            </ul>
        </section>

        <section class="privacy-section" id="suspension">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">person_off</span>
                <div>
                    <span class="privacy-kicker">Section 8</span>
                    <h2>Suspension and Termination of Access</h2>
                </div>
            </div>
            <p>
                The school may limit, suspend, or terminate a user's access to <?= e(APP_NAME) ?> at any
                time if:
            </p>
            <ul class="privacy-list">
                <li>The account is no longer authorized or needed for school purposes</li>
                <li>The user violates these terms or school policies</li>
                <li>There is a security concern or suspected unauthorized access</li>
                <li>The school is required to do so by policy, law, or official instruction</li>
            </ul>
            <p>
                Users may request account or access changes through the school administration.
            </p>
        </section>

        <section class="privacy-section" id="liability">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">balance</span>
                <div>
                    <span class="privacy-kicker">Section 9</span>
                    <h2>Disclaimer and Limitation of Liability</h2>
                </div>
            </div>
            <p>
                <?= e(APP_NAME) ?> is provided as a school attendance tool. While the school takes reasonable
                steps to maintain the system, it does not guarantee that the system will always be
                uninterrupted, error-free, or free from security risks.
            </p>
            <p>
                To the extent allowed by applicable law, <?= e(SCHOOL_NAME) ?> is not liable for losses or
                damages arising from unauthorized account use caused by a user's failure to protect their
                credentials, system downtime, or events outside the school's reasonable control. Nothing in
                these terms limits any responsibility that cannot be limited under applicable law.
            </p>
        </section>

        <section class="privacy-section" id="governing-law">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">account_balance</span>
                <div>
                    <span class="privacy-kicker">Section 10</span>
                    <h2>Governing Law</h2>
                </div>
            </div>
            <p>
                These Terms and Conditions are governed by the policies of <?= e(SCHOOL_NAME) ?> and the
                applicable laws of the Republic of the Philippines. Any concern related to the use of this
                system should first be raised with the school administration.
            </p>
        </section>

        <section class="privacy-section" id="contact">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">contact_mail</span>
                <div>
                    <span class="privacy-kicker">Section 11</span>
                    <h2>Contact Information</h2>
                </div>
            </div>
            <p>
                For questions about these Terms and Conditions, account access, or attendance records,
                please contact the school administration.
            </p>

            <?php if ($hasContact): ?>
                <div class="privacy-contact-grid">
                    <?php if ($contactOffice !== ''): ?>
                        <div class="privacy-contact-item">
                            <span class="material-icons-round" aria-hidden="true">apartment</span>
                            <div><small>Office</small><strong><?= e($contactOffice) ?></strong></div>
                        </div>
                    <?php endif; ?>
                    <?php if ($contactEmail !== ''): ?>
                        <div class="privacy-contact-item">
                            <span class="material-icons-round" aria-hidden="true">mail</span>
                            <div><small>Email</small><strong><?= e($contactEmail) ?></strong></div>
                        </div>
                    <?php endif; ?>
                    <?php if ($contactPhone !== ''): ?>
                        <div class="privacy-contact-item">
                            <span class="material-icons-round" aria-hidden="true">call</span>
                            <div><small>Phone</small><strong><?= e($contactPhone) ?></strong></div>
                        </div>
                    <?php endif; ?>
                    <?php if ($contactAddress !== ''): ?>
                        <div class="privacy-contact-item">
                            <span class="material-icons-round" aria-hidden="true">location_on</span>
                            <div><small>Address</small><strong><?= e($contactAddress) ?></strong></div>
                        </div>
                    <?php endif; ?>
                </div>
            <?php else: ?>
                <div class="privacy-callout">
                    <span class="material-icons-round" aria-hidden="true">info</span>
                    <p>
                        Official contact details have not yet been published on this page.
                        Please contact the <?= e(SCHOOL_NAME) ?> administration office for assistance.
                    </p>
                </div>
            <?php endif; ?>
        </section>

        <div class="privacy-footer-cta">
            <a class="btn btn-filled" href="<?= e(url($backPath)) ?>">
                <span class="material-icons-round" aria-hidden="true">arrow_back</span>
                <?= e($backLabel) ?>
            </a>
            <a class="btn btn-outlined" href="<?= e(url('privacy-policy.php')) ?>">
                <span class="material-icons-round" aria-hidden="true">shield</span>
                Privacy Policy
            </a>
        </div>
    </main>
</div>

<footer class="privacy-footer">
    <div class="privacy-footer-inner">
        <p>&copy; <?= date('Y') ?> <?= e(SCHOOL_NAME) ?>. All rights reserved.</p>
        <p><?= e(APP_NAME) ?> - Student Attendance Management System</p>
    </div>
</footer>

<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
