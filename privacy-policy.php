<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$isLoggedIn = is_logged_in();
$backPath = $isLoggedIn ? user_home() : 'login.php';
$backLabel = $isLoggedIn ? 'Back to Dashboard' : 'Back to Login';

$lastUpdated = PRIVACY_LAST_UPDATED;
$showLastUpdated = $lastUpdated !== '' && is_valid_date($lastUpdated);

$contactOffice = PRIVACY_CONTACT_OFFICE;
$contactEmail = PRIVACY_CONTACT_EMAIL;
$contactPhone = PRIVACY_CONTACT_PHONE;
$contactAddress = PRIVACY_CONTACT_ADDRESS;
$contactDpo = PRIVACY_DPO_NAME;
$hasContact = $contactOffice !== '' || $contactEmail !== '' || $contactPhone !== '' || $contactAddress !== '' || $contactDpo !== '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#1a73e8">
    <meta name="description" content="Privacy Policy for <?= e(APP_NAME) ?>, the student attendance management system of <?= e(SCHOOL_NAME) ?>.">
    <title>Privacy Policy · <?= e(APP_NAME) ?></title>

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

<a class="privacy-skip" href="#policy-content">Skip to policy content</a>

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
            <span class="material-icons-round" aria-hidden="true">shield</span>
            Privacy &amp; Data Protection
        </span>
        <h1>Privacy Policy</h1>
        <p class="privacy-lead">
            This Privacy Policy explains how <?= e(APP_NAME) ?>, the student attendance
            management system used by <?= e(SCHOOL_NAME) ?>, collects, uses, stores, shares,
            and protects the personal information of students, teachers, and school administrators.
        </p>

        <div class="privacy-meta">
            <span class="privacy-meta-item">
                <span class="material-icons-round" aria-hidden="true">groups</span>
                Covers students, teachers, and administrators
            </span>
            <span class="privacy-meta-item">
                <span class="material-icons-round" aria-hidden="true">gavel</span>
                Aligned with RA 10173 (Data Privacy Act of 2012)
            </span>
            <?php if ($showLastUpdated): ?>
                <span class="privacy-meta-item">
                    <span class="material-icons-round" aria-hidden="true">event_available</span>
                    Last updated <?= e(format_date($lastUpdated, 'F j, Y')) ?>
                </span>
            <?php endif; ?>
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
                <a href="#introduction">Introduction</a>
                <a href="#information-we-collect">Information we collect</a>
                <a href="#how-we-use">How we use information</a>
                <a href="#storage-security">Storage and security</a>
                <a href="#information-sharing">Information sharing</a>
                <a href="#roles-access">User roles and access</a>
                <a href="#retention-deletion">Retention and deletion</a>
                <a href="#your-rights">Your data privacy rights</a>
                <a href="#cookies">Cookies and technical information</a>
                <a href="#changes">Changes to this policy</a>
                <a href="#contact">Contact information</a>
            </nav>
        </div>
    </aside>

    <main id="policy-content" class="privacy-content">
        <div class="privacy-intro-card">
            <span class="material-icons-round" aria-hidden="true">info</span>
            <div>
                <strong>About this policy</strong>
                <p>
                    <?= e(APP_NAME) ?> is an internal school system for recording and monitoring daily
                    attendance. It is used to keep attendance records accurate and organized, and it is
                    not a public social network. This policy describes how the system handles personal
                    information, based on the features currently available.
                </p>
            </div>
        </div>

        <section class="privacy-section" id="introduction">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">description</span>
                <div>
                    <span class="privacy-kicker">Section A</span>
                    <h2>Introduction</h2>
                </div>
            </div>

            <p>
                <?= e(SCHOOL_NAME) ?> uses <?= e(APP_NAME) ?> to manage student attendance and related
                school records. This Privacy Policy explains what information the system collects, why it
                is collected, how it is used and protected, and the choices and rights available to the
                people whose information is stored in it.
            </p>
            <p>
                The school is responsible for the personal information processed through
                <?= e(APP_NAME) ?>. This policy covers the following users of the system:
            </p>
            <ul class="privacy-list">
                <li><strong>Students</strong> — learners enrolled in the school with an attendance record</li>
                <li><strong>Teachers</strong> — school personnel who record and monitor attendance</li>
                <li><strong>School administrators</strong> — personnel who manage accounts, classes, and school-wide records</li>
            </ul>
            <p>
                Personal information is handled in line with the Philippine Data Privacy Act of 2012
                (Republic Act No. 10173), its Implementing Rules and Regulations, and applicable school
                policies. By using <?= e(APP_NAME) ?>, you acknowledge that your information will be
                processed as described in this policy.
            </p>
        </section>

        <section class="privacy-section" id="information-we-collect">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">folder_shared</span>
                <div>
                    <span class="privacy-kicker">Section B</span>
                    <h2>Information We Collect</h2>
                </div>
            </div>

            <p>
                The system only collects information that is entered through its account, enrollment,
                class, and attendance features. The categories below reflect what the current system
                actually stores.
            </p>

            <h3>Account and credential information</h3>
            <ul class="privacy-list">
                <li>Full name, email address, and username</li>
                <li>Password, stored only as a one-way hash and never in plain text</li>
                <li>Optional phone number, account role, and account status (active or inactive)</li>
                <li>Profile avatar color, last sign-in time, and account creation and update timestamps</li>
            </ul>

            <h3>Student information</h3>
            <p>Student records are created and managed by school administrators and may include:</p>
            <ul class="privacy-list">
                <li>Student number and assigned class</li>
                <li>Optional gender, date of birth, address, guardian name, and guardian phone number</li>
                <li>Enrollment status</li>
            </ul>

            <h3>Teacher and administrator information</h3>
            <ul class="privacy-list">
                <li>Account and contact information described above</li>
                <li>Class and subject assignments, and classes where a teacher is recorded as adviser</li>
                <li>A record of which account recorded or last updated an attendance entry</li>
            </ul>

            <h3>Class, subject, and enrollment information</h3>
            <ul class="privacy-list">
                <li>Class name, grade level, section, school year, and adviser</li>
                <li>Subject code, name, and description</li>
                <li>Which teacher is assigned to a class and subject, and each student's class assignment</li>
            </ul>

            <h3>Attendance records</h3>
            <ul class="privacy-list">
                <li>Attendance date, class, and student</li>
                <li>Attendance status (Present, Late, Absent, or Excused where applicable)</li>
                <li>Optional remarks entered by the teacher or administrator</li>
                <li>The account that recorded or last updated the entry, and record timestamps</li>
            </ul>

            <h3>System activity and technical information</h3>
            <ul class="privacy-list">
                <li>Session information used to keep you signed in and to protect forms with security tokens</li>
                <li>Your most recent sign-in time and record creation and update timestamps</li>
                <li>A theme preference (light or dark) saved in your browser</li>
            </ul>

            <div class="privacy-callout">
                <span class="material-icons-round" aria-hidden="true">verified</span>
                <p>
                    The current system does not collect government identification numbers, biometric data,
                    grades, medical records, or payment information, and it does not maintain a separate
                    detailed access log beyond the timestamps described above.
                </p>
            </div>
        </section>

        <section class="privacy-section" id="how-we-use">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">insights</span>
                <div>
                    <span class="privacy-kicker">Section C</span>
                    <h2>How We Use Information</h2>
                </div>
            </div>

            <p>Information is processed for the following school purposes:</p>
            <ul class="privacy-list">
                <li>Recording and managing daily student attendance</li>
                <li>Creating and managing student and teacher accounts</li>
                <li>Managing classes, subjects, enrollment, and teacher assignments</li>
                <li>Monitoring attendance and identifying attendance patterns</li>
                <li>Generating attendance reports, summaries, and CSV exports for school use</li>
                <li>Supporting school administration and official record keeping</li>
                <li>Maintaining system security, preventing unauthorized access, and correcting technical problems</li>
            </ul>
            <p>
                The system does not use personal information for advertising, marketing, or profiling, and
                it does not make automated decisions that produce legal or similarly significant effects.
                Information is used only for legitimate school attendance and administration purposes.
            </p>
        </section>

        <section class="privacy-section" id="storage-security">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">lock</span>
                <div>
                    <span class="privacy-kicker">Section D</span>
                    <h2>Information Storage and Security</h2>
                </div>
            </div>

            <p>
                The school and the system implement the following safeguards to protect personal
                information. These descriptions reflect features that are actually present in the system.
            </p>
            <ul class="privacy-list">
                <li><strong>Secure authentication</strong> — users sign in with an email address or username and a password, and the session is renewed at sign-in to reduce session fixation risks.</li>
                <li><strong>Password hashing</strong> — passwords are stored using PHP's one-way password hashing and verified without exposing the original password.</li>
                <li><strong>Role-based access permissions</strong> — the system enforces administrator, teacher, and student roles on the server, so users can only reach the pages and records their role allows.</li>
                <li><strong>Protection against common web attacks</strong> — database queries use prepared statements, forms include cross-site request forgery (CSRF) tokens, and displayed data is escaped to reduce cross-site scripting risks.</li>
                <li><strong>Restricted database access</strong> — the database is accessed through the application's configured credentials and is not directly reachable through the public interface.</li>
                <li><strong>Session protections</strong> — the session cookie is marked HttpOnly and SameSite=Lax, and it is marked Secure when the site is served over HTTPS.</li>
                <li><strong>Server-side validation</strong> — input and attendance dates are validated on the server, including a restriction against future attendance dates.</li>
            </ul>

            <div class="privacy-callout privacy-callout-warning">
                <span class="material-icons-round" aria-hidden="true">report</span>
                <p>
                    No system is completely secure. The school should serve <?= e(APP_NAME) ?> over HTTPS and
                    keep accounts limited to authorized users. This policy does not claim an independent
                    security certification, and it does not claim that the system has completed a formal
                    privacy or legal compliance assessment. Users should keep their credentials
                    confidential, use a strong and unique password, and sign out when using a shared device.
                </p>
            </div>
        </section>

        <section class="privacy-section" id="information-sharing">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">share</span>
                <div>
                    <span class="privacy-kicker">Section E</span>
                    <h2>Information Sharing</h2>
                </div>
            </div>

            <p>
                Access to personal information is limited to authorized school personnel who need it to
                perform their responsibilities. Administrators may access school-wide records; teachers may
                access the classes and students assigned to them; students may access their own records.
            </p>
            <ul class="privacy-list">
                <li>Personal information is <strong>not sold, rented, or shared with advertising or marketing companies</strong>.</li>
                <li>Authorized staff may generate attendance reports and CSV exports for official school purposes. Anyone who receives an export must handle it according to school policy and RA 10173.</li>
                <li>Information may be disclosed when required by Philippine law, a lawful order, or a valid legal process, or when necessary to protect the safety and rights of students, personnel, or the school.</li>
                <li>Information may be disclosed with the consent of the person concerned or their authorized representative, where consent is required.</li>
            </ul>
            <p>
                The interface loads fonts and icons from Google's content delivery network. As part of serving
                those files, Google may receive standard technical request information such as your IP address
                and browser details. The system does not send account or attendance data to these services.
            </p>
        </section>

        <section class="privacy-section" id="roles-access">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">admin_panel_settings</span>
                <div>
                    <span class="privacy-kicker">Section F</span>
                    <h2>User Roles and Access</h2>
                </div>
            </div>

            <p>
                Each role is limited to the information permitted by its assigned permissions. Access outside
                these responsibilities should not be requested or granted and should be reported to the school.
            </p>

            <div class="privacy-role-grid">
                <div class="privacy-role">
                    <span class="privacy-role-icon material-icons-round" aria-hidden="true">school</span>
                    <h3>Students</h3>
                    <ul class="privacy-list">
                        <li>Sign in and view their own attendance history</li>
                        <li>View and update their own permitted contact information</li>
                        <li>Change their own password</li>
                        <li>Cannot view other students' records or manage classes</li>
                    </ul>
                </div>

                <div class="privacy-role">
                    <span class="privacy-role-icon material-icons-round" aria-hidden="true">co_present</span>
                    <h3>Teachers</h3>
                    <ul class="privacy-list">
                        <li>Record and update attendance for classes they teach or advise</li>
                        <li>View students and attendance in those classes</li>
                        <li>Generate reports for those classes</li>
                        <li>Cannot access unrelated classes or administrative account management</li>
                    </ul>
                </div>

                <div class="privacy-role">
                    <span class="privacy-role-icon material-icons-round" aria-hidden="true">shield_person</span>
                    <h3>School Administrators</h3>
                    <ul class="privacy-list">
                        <li>Manage accounts, classes, subjects, and assignments</li>
                        <li>Access attendance records and reports across the school</li>
                        <li>Grant or change access and respond to privacy requests</li>
                        <li>Are responsible for using access only for official school purposes</li>
                    </ul>
                </div>
            </div>

            <p>
                All users are responsible for keeping their sign-in credentials confidential and for reporting
                suspected unauthorized access to the school administration.
            </p>
        </section>

        <section class="privacy-section" id="retention-deletion">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">schedule</span>
                <div>
                    <span class="privacy-kicker">Section G</span>
                    <h2>Data Retention and Deletion</h2>
                </div>
            </div>

            <p>
                Account information and attendance records are retained while the account or class remains
                active and for as long as the school needs them for official records and applicable legal
                requirements. The system does not currently delete records automatically after a fixed
                period; there is no automated retention schedule configured.
            </p>
            <ul class="privacy-list">
                <li>Authorized administrators can permanently delete accounts and records through the management pages.</li>
                <li>Deleting a student account removes the linked student profile and that student's attendance records.</li>
                <li>Deleting a class removes the class's attendance records and class-subject assignments.</li>
                <li>Deleting a teacher account can remove that teacher's assignments and leave advised classes without an adviser.</li>
            </ul>
            <p>
                Deletion is permanent, so administrators should confirm before proceeding. To request the
                deletion or blocking of personal information, contact the school using the details in
                <a href="#contact">Section K</a>. The school will review the request, verify the requester's
                identity, and approve or decline it according to RA 10173 and applicable school records
                policies. Some records may need to be retained where the law requires or allows it. The
                system does not provide a self-service account deletion option.
            </p>
        </section>

        <section class="privacy-section" id="your-rights">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">gavel</span>
                <div>
                    <span class="privacy-kicker">Section H</span>
                    <h2>Your Data Privacy Rights</h2>
                </div>
            </div>

            <p>
                Under the Philippine Data Privacy Act of 2012 (RA 10173), you have the following rights,
                subject to the conditions and exceptions provided by law:
            </p>

            <div class="privacy-rights">
                <div class="privacy-right">
                    <span class="material-icons-round" aria-hidden="true">campaign</span>
                    <div>
                        <strong>Right to be informed</strong>
                        <p>You have the right to know whether your personal information is being processed and how it is used.</p>
                    </div>
                </div>
                <div class="privacy-right">
                    <span class="material-icons-round" aria-hidden="true">visibility</span>
                    <div>
                        <strong>Right to access</strong>
                        <p>You may request access to the personal information the school holds about you.</p>
                    </div>
                </div>
                <div class="privacy-right">
                    <span class="material-icons-round" aria-hidden="true">block</span>
                    <div>
                        <strong>Right to object</strong>
                        <p>You may object to certain processing of your personal information, subject to legal and school requirements.</p>
                    </div>
                </div>
                <div class="privacy-right">
                    <span class="material-icons-round" aria-hidden="true">delete_forever</span>
                    <div>
                        <strong>Right to erasure or blocking</strong>
                        <p>You may request the removal or blocking of your information, subject to applicable conditions and retention requirements.</p>
                    </div>
                </div>
                <div class="privacy-right">
                    <span class="material-icons-round" aria-hidden="true">edit_note</span>
                    <div>
                        <strong>Right to correct inaccurate information</strong>
                        <p>You may request correction of inaccurate or incomplete personal information. Some contact details can be updated in your profile.</p>
                    </div>
                </div>
                <div class="privacy-right">
                    <span class="material-icons-round" aria-hidden="true">swap_horiz</span>
                    <div>
                        <strong>Right to data portability</strong>
                        <p>Where applicable, you may request a copy of your information in a commonly used format. School staff can also export attendance reports when authorized.</p>
                    </div>
                </div>
                <div class="privacy-right">
                    <span class="material-icons-round" aria-hidden="true">support_agent</span>
                    <div>
                        <strong>Right to file a complaint</strong>
                        <p>You may raise concerns with the school and, if needed, file a complaint with the National Privacy Commission.</p>
                    </div>
                </div>
                <div class="privacy-right">
                    <span class="material-icons-round" aria-hidden="true">balance</span>
                    <div>
                        <strong>Right to damages</strong>
                        <p>You may claim compensation for damages sustained due to inaccurate, incomplete, outdated, false, unlawfully obtained, or unauthorized use of your personal information, as allowed by law.</p>
                    </div>
                </div>
            </div>

            <p>
                To exercise these rights, contact the school using the details in <a href="#contact">Section K</a>.
                The school may ask you to verify your identity before acting on a request and will explain any
                legal limitation that applies.
            </p>
        </section>

        <section class="privacy-section" id="cookies">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">cookie</span>
                <div>
                    <span class="privacy-kicker">Section I</span>
                    <h2>Cookies and Technical Information</h2>
                </div>
            </div>

            <p>
                <?= e(APP_NAME) ?> uses only the technical storage needed to operate the system securely and
                to remember your display preference.
            </p>
            <ul class="privacy-list">
                <li><strong>Session cookie</strong> — a required cookie that keeps you signed in. It is marked HttpOnly and SameSite=Lax, and Secure when the site uses HTTPS. It expires when your browser session ends.</li>
                <li><strong>Security token</strong> — forms use a token stored in your session to help prevent cross-site request forgery.</li>
                <li><strong>Theme preference</strong> — your light or dark mode choice is saved in your browser's local storage. It stays on your device and is not sent to the server.</li>
            </ul>
            <p>
                The system does not use advertising or analytics cookies. Depending on the hosting
                configuration, the web server may record standard technical information such as IP address
                and request time in server logs. You can clear cookies and site data through your browser
                settings, but clearing the session cookie will sign you out.
            </p>
        </section>

        <section class="privacy-section" id="changes">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">update</span>
                <div>
                    <span class="privacy-kicker">Section J</span>
                    <h2>Changes to This Privacy Policy</h2>
                </div>
            </div>

            <p>
                The school may update this Privacy Policy when the system, school practices, or applicable
                laws change. The latest version will always be published on this page. When changes are
                significant, the school may also announce them through the system or its usual school
                communication channels.
            </p>
            <p>
                You are encouraged to review this page from time to time so that you remain aware of how your
                information is handled. The date at the top of this page is shown only after the school has
                verified and approved the current version.
            </p>
        </section>

        <section class="privacy-section" id="contact">
            <div class="privacy-section-head">
                <span class="privacy-section-icon material-icons-round" aria-hidden="true">contact_mail</span>
                <div>
                    <span class="privacy-kicker">Section K</span>
                    <h2>Contact Information</h2>
                </div>
            </div>

            <p>
                For questions, requests, or concerns about privacy and the handling of personal information,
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
                    <?php if ($contactDpo !== ''): ?>
                        <div class="privacy-contact-item">
                            <span class="material-icons-round" aria-hidden="true">badge</span>
                            <div><small>Data Protection Officer</small><strong><?= e($contactDpo) ?></strong></div>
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
                        The school has not yet published dedicated privacy contact details on this page.
                        Please contact the <?= e(SCHOOL_NAME) ?> administration office for privacy-related
                        questions or requests. Official contact details will be posted here once confirmed.
                    </p>
                </div>
            <?php endif; ?>

            <p>
                If you believe your data privacy rights have been violated and your concern is not resolved
                by the school, you may file a complaint with the National Privacy Commission (NPC).
            </p>

            <div class="privacy-disclaimer">
                <span class="material-icons-round" aria-hidden="true">info</span>
                <p>
                    This policy explains the system's current practices. It is not a certification of full
                    legal compliance. The school should have this policy and its privacy practices reviewed by
                    qualified personnel to confirm compliance with RA 10173 and other applicable requirements.
                </p>
            </div>
        </section>

        <div class="privacy-footer-cta">
            <a class="btn btn-filled" href="<?= e(url($backPath)) ?>">
                <span class="material-icons-round" aria-hidden="true">arrow_back</span>
                <?= e($backLabel) ?>
            </a>
            <?php if (!$isLoggedIn): ?>
                <a class="btn btn-outlined" href="<?= e(url('login.php')) ?>">
                    <span class="material-icons-round" aria-hidden="true">login</span>
                    Sign in
                </a>
            <?php endif; ?>
        </div>
    </main>
</div>

<footer class="privacy-footer">
    <div class="privacy-footer-inner">
        <p>&copy; <?= date('Y') ?> <?= e(SCHOOL_NAME) ?>. All rights reserved.</p>
        <p><?= e(APP_NAME) ?> · Student Attendance Management System</p>
    </div>
</footer>

<script src="<?= e(asset('js/app.js')) ?>"></script>
</body>
</html>
