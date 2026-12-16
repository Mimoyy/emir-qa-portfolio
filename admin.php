<?php
require_once __DIR__ . '/auth_bootstrap.php';

ensureDefaultAdmin($conn);
$currentAdmin = getAuthenticatedAdmin();
$isAuthenticated = $currentAdmin !== null;

$profile = [];
$stats = [
    'total_skills' => 0,
    'total_projects' => 0,
    'total_experiences' => 0,
    'total_messages' => 0,
    'unread_messages' => 0
];

if ($isAuthenticated) {
    $profileRes = $conn->query("SELECT * FROM profile WHERE id = 1");
    $profile = $profileRes ? ($profileRes->fetch_assoc() ?: []) : [];

    $statsRes = $conn->query("SELECT * FROM v_portfolio_stats");
    if ($statsRes && ($sRow = $statsRes->fetch_assoc())) {
        $stats = $sRow;
    }
}
?>
<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio CMS — Control Panel</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect width='100' height='100' rx='22' fill='%237e2f4c'/><text x='50%' y='56%' dominant-baseline='middle' text-anchor='middle' font-family='sans-serif' font-weight='800' font-size='54' fill='white'>E</text></svg>">
    <script>
        (function () {
            try {
                if (localStorage.getItem('emir-portfolio:theme') === 'light') {
                    document.documentElement.removeAttribute('data-theme');
                } else {
                    document.documentElement.setAttribute('data-theme', 'dark');
                }
            } catch (e) {}
        })();
    </script>
</head>
<body>

<?php if (!$isAuthenticated): ?>
    <!-- Authenticated Login Gate -->
    <div class="login-shell">
        <div class="login-card">
            <div style="margin-bottom: 20px;">
                <div class="site-logo" style="margin-bottom: 8px;">
                    <span class="accent">&gt;</span> EMIR.<span class="accent">qa</span>
                </div>
                <span class="section-tag">Sentinel CMS // Auth Gate</span>
                <h1 style="font-size: 1.5rem; margin-bottom: 6px;">Admin Authentication</h1>
                <p style="font-size: 0.88rem; margin-bottom: 0;">Sign in to manage portfolio content, QA projects, skills, and inbound messages.</p>
            </div>

            <form id="login-form">
                <div class="form-group">
                    <label class="input-label" for="login-username">Username</label>
                    <input type="text" id="login-username" class="terminal-input" placeholder="admin" required autocomplete="username">
                </div>
                <div class="form-group">
                    <label class="input-label" for="login-password">Password</label>
                    <input type="password" id="login-password" class="terminal-input" placeholder="••••••••" required autocomplete="current-password">
                </div>
                <div class="form-status" id="login-status" style="margin-bottom: 14px;"></div>
                <button type="submit" id="login-submit-btn" class="btn btn-solid" style="width: 100%; justify-content: center;">
                    Authenticate Session
                </button>
            </form>

            <div style="margin-top: 18px; text-align: center;">
                <a href="index.php" style="font-family: var(--mono-font); font-size: 0.8rem;">&larr; Return to Public Portfolio</a>
            </div>
        </div>
    </div>

    <script>
    document.getElementById('login-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('login-submit-btn');
        const statusEl = document.getElementById('login-status');
        const username = document.getElementById('login-username').value.trim();
        const password = document.getElementById('login-password').value;

        btn.disabled = true;
        btn.textContent = 'Verifying...';
        statusEl.textContent = '';
        statusEl.className = 'form-status';

        try {
            const res = await fetch('api/auth.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'login', username, password })
            });
            const data = await res.json();
            if (res.ok && data.success) {
                window.location.reload();
            } else {
                statusEl.textContent = data.error || 'Authentication failed.';
                statusEl.className = 'form-status error';
            }
        } catch (err) {
            statusEl.textContent = 'Network error communicating with auth API.';
            statusEl.className = 'form-status error';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Authenticate Session';
        }
    });
    </script>
<?php else: ?>
    <div class="admin-layout">
        <!-- Sidebar Navigation -->
        <aside class="admin-sidebar">
            <div class="admin-sidebar-header">
                <div class="site-logo">
                    <span class="accent">&gt;</span> <?= htmlspecialchars($profile['brand_handle'] ?? 'EMIR.qa') ?>
                </div>
                <div style="font-family: var(--mono-font); font-size: 0.75rem; color: var(--subtle); margin-top: 4px;">
                    Bento CMS // Authenticated
                </div>
            </div>

            <ul class="admin-sidebar-menu">
                <li><a href="#sec-profile" class="admin-sidebar-link active">&bull; Profile Info</a></li>
                <li><a href="#sec-experience" class="admin-sidebar-link">&bull; Education &amp; Exp</a></li>
                <li><a href="#sec-skills" class="admin-sidebar-link">&bull; Skills &amp; Tech</a></li>
                <li><a href="#sec-projects" class="admin-sidebar-link">&bull; Projects</a></li>
                <li><a href="#sec-messages" class="admin-sidebar-link">&bull; Messages (<span id="sidebar-msg-count"><?= (int)$stats['total_messages'] ?></span>)</a></li>
                <li><a href="#sec-security" class="admin-sidebar-link">&bull; Security</a></li>
            </ul>

            <div class="admin-sidebar-footer" style="display: flex; flex-direction: column; gap: 10px;">
                <a href="index.php" target="_blank" class="btn btn-sm btn-outline" style="width: 100%; justify-content: center;">
                    &nearr; Live Portfolio
                </a>
                <button type="button" id="logout-btn" class="btn btn-sm btn-danger" style="width: 100%; justify-content: center;">
                    Logout (<?= htmlspecialchars($currentAdmin['username'] ?? 'admin') ?>)
                </button>
            </div>
        </aside>

        <!-- Main Workspace -->
        <main class="admin-main">
            <div class="admin-topbar">
                <div class="admin-topbar-left">
                    <span class="section-tag">ADS 123 // Relational Portfolio CMS</span>
                    <h1>Your portfolio, under control.</h1>
                    <p>Manage profile identity, education &amp; coursework experience, QA skills, projects, and contact messages via authenticated REST APIs.</p>
                </div>
                <div style="display: flex; align-items: center; gap: 10px;">
                    <button type="button" id="admin-theme-toggle" class="theme-toggle" role="switch" aria-checked="false" aria-label="Toggle dark theme">
                        <span class="theme-track"><span class="theme-thumb"></span></span>
                        <span id="admin-theme-label">Light</span>
                    </button>
                    <span class="admin-status-pill">
                        <span class="admin-status-dot"></span>
                        AUTHENTICATED
                    </span>
                </div>
            </div>

            <div class="admin-content-grid">
                <div class="admin-main-column">

                    <!-- Section 1: Profile Info -->
                    <section id="sec-profile" class="admin-card">
                        <div class="admin-card-header">
                            <div>
                                <span class="section-tag">Identity Configuration</span>
                                <h2>Profile &amp; About Details</h2>
                            </div>
                        </div>

                        <form id="profile-form">
                            <div class="grid grid-2">
                                <div class="form-group">
                                    <label class="input-label">Brand Handle (Navbar Logo)</label>
                                    <input type="text" id="profile-brand" class="terminal-input" value="<?= htmlspecialchars($profile['brand_handle'] ?? 'EMIR.qa') ?>" required>
                                </div>
                                <div class="form-group">
                                    <label class="input-label">Full Name</label>
                                    <input type="text" id="profile-name" class="terminal-input" value="<?= htmlspecialchars($profile['name'] ?? '') ?>" required>
                                </div>
                            </div>

                            <div class="grid grid-2">
                                <div class="form-group">
                                    <label class="input-label">Headline / Title</label>
                                    <input type="text" id="profile-title" class="terminal-input" value="<?= htmlspecialchars($profile['title'] ?? '') ?>" required>
                                </div>
                                <div class="form-group">
                                    <label class="input-label">System Status Text</label>
                                    <input type="text" id="profile-status" class="terminal-input" value="<?= htmlspecialchars($profile['status'] ?? 'System Status: Online') ?>">
                                </div>
                            </div>

                            <div class="grid grid-2">
                                <div class="form-group">
                                    <label class="input-label">Email Address</label>
                                    <input type="email" id="profile-email" class="terminal-input" value="<?= htmlspecialchars($profile['email'] ?? '') ?>" required>
                                </div>
                                <div class="form-group">
                                    <label class="input-label">Phone Contact</label>
                                    <input type="text" id="profile-phone" class="terminal-input" value="<?= htmlspecialchars($profile['phone'] ?? '') ?>">
                                </div>
                            </div>

                            <div class="grid grid-2">
                                <div class="form-group">
                                    <label class="input-label">Location</label>
                                    <input type="text" id="profile-location" class="terminal-input" value="<?= htmlspecialchars($profile['location'] ?? '') ?>">
                                </div>
                                <div class="form-group">
                                    <label class="input-label">Avatar Image Path / URL</label>
                                    <input type="text" id="profile-avatar-url" class="terminal-input" value="<?= htmlspecialchars($profile['avatar_url'] ?? 'img/profile.jpg') ?>">
                                </div>
                            </div>

                            <div class="grid grid-2">
                                <div class="form-group">
                                    <label class="input-label">GitHub URL (optional)</label>
                                    <input type="url" id="profile-github" class="terminal-input" value="<?= htmlspecialchars($profile['github_url'] ?? '') ?>" placeholder="https://github.com/username">
                                </div>
                                <div class="form-group">
                                    <label class="input-label">LinkedIn URL (optional)</label>
                                    <input type="url" id="profile-linkedin" class="terminal-input" value="<?= htmlspecialchars($profile['linkedin_url'] ?? '') ?>" placeholder="https://linkedin.com/in/username">
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="input-label">Hero Introduction Subtitle</label>
                                <input type="text" id="profile-hero-desc" class="terminal-input" value="<?= htmlspecialchars($profile['hero_description'] ?? '') ?>">
                            </div>

                            <div class="grid grid-2">
                                <div class="form-group">
                                    <label class="input-label">About Me: Who I Am</label>
                                    <textarea id="profile-who" rows="4" class="terminal-input"><?= htmlspecialchars($profile['bio_who'] ?? '') ?></textarea>
                                </div>
                                <div class="form-group">
                                    <label class="input-label">About Me: My Vision</label>
                                    <textarea id="profile-vision" rows="4" class="terminal-input"><?= htmlspecialchars($profile['bio_vision'] ?? '') ?></textarea>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-solid">Save Profile Information</button>
                        </form>
                    </section>

                    <!-- Section 2: Education & Experience -->
                    <section id="sec-experience" class="admin-card">
                        <div class="admin-card-header">
                            <div>
                                <span class="section-tag">Academic &amp; SE Timeline</span>
                                <h2>Education &amp; Experience</h2>
                                <p>Manage schools, degree progress, coursework roles (e.g. Software Engineering), and certifications.</p>
                            </div>
                            <button type="button" class="btn btn-sm btn-solid" id="btn-add-exp-toggle">
                                + Add Entry
                            </button>
                        </div>

                        <div id="exp-form-wrapper" style="display: none; background: var(--subcard); border: 1px solid var(--border-strong); border-top: 3px solid var(--accent); border-radius: 10px; padding: 20px; margin-bottom: 20px;">
                            <h2 id="exp-form-heading" style="font-family: var(--mono-font); font-size: 1.05rem; margin-bottom: 14px;">
                                Add Education / Experience Entry
                            </h2>
                            <form id="exp-form">
                                <input type="hidden" id="exp-id" value="">
                                <div class="grid grid-2">
                                    <div class="form-group">
                                        <label class="input-label">Type</label>
                                        <select id="exp-type" class="terminal-input">
                                            <option value="experience">Experience / Coursework</option>
                                            <option value="education">Education</option>
                                            <option value="certification">Certification</option>
                                        </select>
                                    </div>
                                    <div class="form-group">
                                        <label class="input-label">Period / Year</label>
                                        <input type="text" id="exp-period" class="terminal-input" placeholder="e.g. 2023 - Present" required>
                                    </div>
                                </div>
                                <div class="grid grid-2">
                                    <div class="form-group">
                                        <label class="input-label">Role / Degree / Title</label>
                                        <input type="text" id="exp-role" class="terminal-input" placeholder="e.g. BSCS (3rd Year)" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="input-label">School / Organization</label>
                                        <input type="text" id="exp-org" class="terminal-input" placeholder="e.g. Western Mindanao State University" required>
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="input-label">Description</label>
                                    <textarea id="exp-desc" rows="3" class="terminal-input" placeholder="Key focus, responsibilities, or highlights..."></textarea>
                                </div>
                                <div class="form-group" style="max-width: 160px;">
                                    <label class="input-label">Sort Order</label>
                                    <input type="number" id="exp-sort" class="terminal-input" value="0">
                                </div>
                                <div style="display: flex; gap: 10px;">
                                    <button type="submit" id="exp-submit-btn" class="btn btn-solid">Save Entry</button>
                                    <button type="button" id="exp-cancel-btn" class="btn btn-outline">Cancel</button>
                                </div>
                            </form>
                        </div>

                        <div id="cms-exp-list">
                            <div style="color: var(--subtle); font-family: var(--mono-font); padding: 12px;">
                                [ Loading timeline entries... ]
                            </div>
                        </div>
                    </section>

                    <!-- Section 3: Skills & Technology -->
                    <section id="sec-skills" class="admin-card">
                        <div class="admin-card-header">
                            <div>
                                <span class="section-tag">Normalized Categories // SkillIcons</span>
                                <h2>Skills &amp; Technology</h2>
                                <p>Add QA methods, database tools, or tech stacks. Matching icons load automatically with SVG fallbacks.</p>
                            </div>
                        </div>

                        <div id="cms-skills-container">
                            <div style="color: var(--subtle); font-family: var(--mono-font); padding: 12px;">
                                [ Loading skills from REST API... ]
                            </div>
                        </div>
                    </section>

                    <!-- Section 4: Portfolio Projects -->
                    <section id="sec-projects" class="admin-card">
                        <div class="admin-card-header">
                            <div>
                                <span class="section-tag">CRUD Manager</span>
                                <h2>Portfolio Projects</h2>
                                <p>Replace sample entries with your real Software Engineering, QA, or ADS 123 database projects anytime.</p>
                            </div>
                            <button type="button" class="btn btn-sm btn-solid" id="btn-add-project-toggle">
                                + Add Project
                            </button>
                        </div>

                        <div id="project-form-wrapper" style="display: none; background: var(--subcard); border: 1px solid var(--border-strong); border-top: 3px solid var(--accent); border-radius: 10px; padding: 20px; margin-bottom: 20px;">
                            <h2 id="project-form-heading" style="font-family: var(--mono-font); font-size: 1.1rem; margin-bottom: 14px;">
                                Add New Project Deployment
                            </h2>
                            <form id="project-form">
                                <input type="hidden" id="project-id" value="">

                                <div class="grid grid-2">
                                    <div class="form-group">
                                        <label class="input-label">Project Title</label>
                                        <input type="text" id="project-title" class="terminal-input" placeholder="e.g. Student Enrollment QA & DB Audit" required>
                                    </div>
                                    <div class="form-group">
                                        <label class="input-label">Visibility Status</label>
                                        <select id="project-status" class="terminal-input">
                                            <option value="published">Published (Visible on Site)</option>
                                            <option value="draft">Draft (Hidden)</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="input-label">Description</label>
                                    <textarea id="project-desc" rows="3" class="terminal-input" placeholder="Summary of the project and your QA/DB contribution..." required></textarea>
                                </div>

                                <div class="form-group">
                                    <label class="input-label">Tags (comma separated)</label>
                                    <input type="text" id="project-tags" class="terminal-input" placeholder="MySQL, Postman, Test Cases, QA" required>
                                </div>

                                <div class="grid grid-2">
                                    <div class="form-group">
                                        <label class="input-label">GitHub Repository URL (optional)</label>
                                        <input type="url" id="project-github" class="terminal-input" placeholder="https://github.com/username/project">
                                    </div>
                                    <div class="form-group">
                                        <label class="input-label">Live Demo URL (optional)</label>
                                        <input type="url" id="project-demo" class="terminal-input" placeholder="https://demo.example.com">
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="input-label">Image Banner URL / Path (optional)</label>
                                    <input type="text" id="project-img" class="terminal-input" placeholder="img/project-banner.png">
                                </div>

                                <div style="display: flex; gap: 10px; margin-top: 10px;">
                                    <button type="submit" id="project-submit-btn" class="btn btn-solid">Execute: Insert Project</button>
                                    <button type="button" id="project-cancel-btn" class="btn btn-outline">Cancel</button>
                                </div>
                            </form>
                        </div>

                        <div id="cms-projects-list">
                            <div style="color: var(--subtle); font-family: var(--mono-font); padding: 12px;">
                                [ Loading deployments from REST API... ]
                            </div>
                        </div>
                    </section>

                    <!-- Section 5: Contact Messages -->
                    <section id="sec-messages" class="admin-card">
                        <div class="admin-card-header">
                            <div>
                                <span class="section-tag">Inbound Transmissions</span>
                                <h2>Contact Messages</h2>
                                <p>Inquiries submitted from your public portfolio contact form.</p>
                            </div>
                        </div>

                        <div id="cms-messages-list">
                            <div style="color: var(--subtle); font-family: var(--mono-font); padding: 12px;">
                                [ Loading messages from REST API... ]
                            </div>
                        </div>
                    </section>

                    <!-- Section 6: Admin Password Security -->
                    <section id="sec-security" class="admin-card">
                        <div class="admin-card-header">
                            <div>
                                <span class="section-tag">Account Security</span>
                                <h2>Change Admin Password</h2>
                                <p>Update the default Admin CMS password stored as a salted hash in <code>admin_users</code>.</p>
                            </div>
                        </div>
                        <form id="password-form">
                            <div class="grid grid-2">
                                <div class="form-group">
                                    <label class="input-label">Current Password</label>
                                    <input type="password" id="current-password" class="terminal-input" required>
                                </div>
                                <div class="form-group">
                                    <label class="input-label">New Password (min 6 chars)</label>
                                    <input type="password" id="new-password" class="terminal-input" minlength="6" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-solid">Update Password</button>
                        </form>
                    </section>
                </div>

                <!-- Right Sticky Summary Panel -->
                <div class="admin-side-panel">
                    <div class="admin-summary-card">
                        <div style="font-family: var(--mono-font); font-size: 0.75rem; color: var(--accent); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;">
                            // Database View Stats
                        </div>
                        <div class="summary-stat-row">
                            <span class="summary-stat-label">Auth State</span>
                            <span class="summary-stat-val" style="display: flex; align-items: center; gap: 6px;">
                                <span class="admin-status-dot"></span> Online
                            </span>
                        </div>
                        <div class="summary-stat-row">
                            <span class="summary-stat-label">Total Projects</span>
                            <span class="summary-stat-val" id="stat-projects-count"><?= (int)$stats['total_projects'] ?></span>
                        </div>
                        <div class="summary-stat-row">
                            <span class="summary-stat-label">Total Skills</span>
                            <span class="summary-stat-val" id="stat-skills-count"><?= (int)$stats['total_skills'] ?></span>
                        </div>
                        <div class="summary-stat-row">
                            <span class="summary-stat-label">Timeline Entries</span>
                            <span class="summary-stat-val" id="stat-exp-count"><?= (int)$stats['total_experiences'] ?></span>
                        </div>
                        <div class="summary-stat-row">
                            <span class="summary-stat-label">Unread Messages</span>
                            <span class="summary-stat-val" id="stat-unread-count"><?= (int)$stats['unread_messages'] ?></span>
                        </div>
                        <div style="margin-top: 18px;">
                            <a href="index.php" target="_blank" class="btn btn-solid" style="width: 100%; justify-content: center;">
                                Open Public Site &nearr;
                            </a>
                        </div>
                    </div>

                    <div class="admin-summary-card">
                        <div style="font-family: var(--mono-font); font-size: 0.75rem; color: var(--accent); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;">
                            // SkillIcon Tester
                        </div>
                        <p style="font-size: 0.8rem; margin-bottom: 10px; color: var(--muted);">Test how any skill string renders an icon or initials SVG:</p>
                        <input type="text" id="tester-input" class="terminal-input" placeholder="e.g. Postman, MySQL, Jira">
                        <div style="display: flex; align-items: center; gap: 10px; margin-top: 12px;">
                            <img id="tester-img" src="" style="width: 28px; height: 28px; display: none; object-fit: contain;" alt="">
                            <span id="tester-code" style="font-family: var(--mono-font); font-size: 0.75rem; color: var(--muted);"></span>
                        </div>
                    </div>

                    <div class="admin-summary-card">
                        <div style="font-family: var(--mono-font); font-size: 0.75rem; color: var(--accent); text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px;">
                            // Quick Jump
                        </div>
                        <ul style="list-style: none; display: flex; flex-direction: column; gap: 8px; font-family: var(--mono-font); font-size: 0.82rem;">
                            <li><a href="#sec-profile">&gt; Profile Details</a></li>
                            <li><a href="#sec-experience">&gt; Education &amp; Exp</a></li>
                            <li><a href="#sec-skills">&gt; Skills &amp; Tech</a></li>
                            <li><a href="#sec-projects">&gt; Portfolio Projects</a></li>
                            <li><a href="#sec-messages">&gt; Inbound Messages</a></li>
                            <li><a href="#sec-security">&gt; Change Password</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div id="toast-container" class="toast-container"></div>
    <script src="javascript/skill-icons.js"></script>
    <script src="javascript/admin.js"></script>
<?php endif; ?>
</body>
</html>
