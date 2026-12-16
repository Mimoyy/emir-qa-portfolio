<?php
header('Content-Type: text/html; charset=UTF-8');
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datu Emir C. Bahjin III — BSCS Student &amp; QA Analyst</title>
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
    <a href="#main" class="skip-link">Skip to content</a>

    <div class="page-shell">
        <!-- Profile Header Bento Card -->
        <header class="bento-card profile-header">
            <div class="profile-identity">
                <div class="profile-avatar-frame">
                    <img src="img/profile.jpg" alt="Datu Emir C. Bahjin III" class="profile-img" id="profile-avatar">
                </div>
                <div class="profile-meta">
                    <div class="profile-name-row">
                        <h1 id="hero-name">Datu Emir C. Bahjin III</h1>
                        <span class="verified-badge" title="Verified BSCS Student Profile">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M9 16.17 4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
                            BSCS-3 · QA
                        </span>
                    </div>

                    <div class="profile-location">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                        <span id="hero-location">Zamboanga City, Philippines</span>
                    </div>

                    <div class="profile-role" id="hero-title">BSCS Student &amp; QA Analyst · Western Mindanao State University</div>

                    <div class="profile-status-pill">
                        <span class="status-dot"></span>
                        <span id="hero-status">System Status: Open to QA &amp; Tech Roles</span>
                    </div>

                    <div class="profile-actions">
                        <a href="#projects" class="btn btn-primary">
                            View Projects
                        </a>
                        <button type="button" class="btn btn-outline" data-open-contact>
                            Contact Me
                        </button>
                    </div>
                </div>
            </div>

            <div class="header-controls">
                <a href="admin.php" class="btn btn-sm btn-outline">Admin CMS</a>
                <button type="button" id="theme-toggle" class="theme-toggle" role="switch" aria-checked="false" aria-label="Toggle dark theme">
                    <span class="theme-track"><span class="theme-thumb"></span></span>
                    <span id="theme-label">Light</span>
                </button>
            </div>
        </header>

        <!-- Main Bento Grid -->
        <main id="main" class="bento-grid">

            <!-- Row 1: About + Skills (Left) | Education & Experience Timeline (Right) -->
            <div class="bento-row-main">
                <div class="bento-stack">
                    <!-- About Me -->
                    <section id="about" class="bento-card">
                        <div class="card-header-row">
                            <h2 class="card-title">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                                About Me
                            </h2>
                            <span class="card-tag">WMSU · BSCS</span>
                        </div>
                        <div class="about-copy">
                            <p id="hero-description">
                                Ensuring software reliability, database integrity, and bug-free user experiences through structured testing and quality assurance.
                            </p>
                            <p id="bio-who">
                                I am a 3rd-year Bachelor of Science in Computer Science (BSCS) student at Western Mindanao State University (WMSU). Rather than focusing purely on coding, my strength lies in Software Quality Assurance—analyzing requirements, designing test cases, validating database behavior, and catching edge-case bugs before systems ship.
                            </p>
                            <p id="bio-vision">
                                My goal is to bridge the gap between users and engineering teams by championing thorough testing, clean relational database verification, and reliable software engineering practices across every stage of the SDLC.
                            </p>
                        </div>
                    </section>

                    <!-- Skills -->
                    <section id="skills" class="bento-card">
                        <div class="card-header-row">
                            <h2 class="card-title">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m12 2 3 7 7 3-7 3-3 7-3-7-7-3 7-3z"/></svg>
                                QA &amp; Technical Stack
                            </h2>
                            <span class="card-tag">MySQL Driven</span>
                        </div>
                        <div id="skills-container" class="skill-groups">
                            <div style="color: var(--subtle); font-family: var(--mono-font); font-size: 0.82rem;">
                                Loading skills from REST API...
                            </div>
                        </div>
                    </section>
                </div>

                <!-- Education & Experience Timeline -->
                <section id="experience" class="bento-card">
                    <div class="card-header-row">
                        <h2 class="card-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                            Education &amp; Experience
                        </h2>
                        <span class="card-tag">Timeline</span>
                    </div>
                    <div id="experience-container" class="timeline-list">
                        <div style="color: var(--subtle); font-family: var(--mono-font); font-size: 0.82rem;">
                            Loading timeline from REST API...
                        </div>
                    </div>
                </section>
            </div>

            <!-- Row 2: Projects (Left) | Coursework Focus & Career Goals (Right) -->
            <div class="bento-row-main">
                <section id="projects" class="bento-card">
                    <div class="card-header-row">
                        <h2 class="card-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M3 7v10a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-6l-2-2H5a2 2 0 0 0-2 2z"/></svg>
                            Projects &amp; QA Artifacts
                        </h2>
                        <span class="card-tag">CMS Managed</span>
                    </div>
                    <div id="projects-container" class="project-subgrid">
                        <div style="color: var(--subtle); font-family: var(--mono-font); font-size: 0.82rem;">
                            Loading projects from REST API...
                        </div>
                    </div>
                </section>

                <div class="bento-stack">
                    <!-- Coursework Focus -->
                    <section id="coursework" class="bento-card">
                        <div class="card-header-row">
                            <h2 class="card-title">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
                                Academic Focus
                            </h2>
                            <span class="card-tag">WMSU · 3rd Yr</span>
                        </div>
                        <div class="mini-list">
                            <div class="mini-box">
                                <div class="mini-box-top">
                                    <span class="mini-box-title">ADS 123 — Advanced Database</span>
                                    <span class="mini-box-badge">Current</span>
                                </div>
                                <p>Normalized MySQL schemas, foreign key integrity, SQL views, and prepared-statement API persistence.</p>
                            </div>
                            <div class="mini-box">
                                <div class="mini-box-top">
                                    <span class="mini-box-title">Software Engineering (SE)</span>
                                    <span class="mini-box-badge">Ongoing</span>
                                </div>
                                <p>Team SDLC workflow, test plan authoring, edge-case bug reporting, and regression verification.</p>
                            </div>
                        </div>
                    </section>

                    <!-- Career Goals -->
                    <section id="goals" class="bento-card">
                        <div class="card-header-row">
                            <h2 class="card-title">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
                                Goals
                            </h2>
                            <span class="card-tag">Roadmap</span>
                        </div>
                        <div class="mini-list">
                            <div class="mini-box">
                                <div class="mini-box-top">
                                    <span class="mini-box-title">QA / Testing OJT Readiness</span>
                                    <span class="mini-box-badge">2026+</span>
                                </div>
                                <p>Apply structured manual testing, API verification, and SQL data checks in a real engineering team.</p>
                            </div>
                            <div class="mini-box">
                                <div class="mini-box-top">
                                    <span class="mini-box-title">Reliable Data-Driven Systems</span>
                                    <span class="mini-box-badge">Focus</span>
                                </div>
                                <p>Grow in test automation and database QA to catch defects early and protect production data.</p>
                            </div>
                        </div>
                    </section>
                </div>
            </div>

            <!-- Row 3: Full-Width Connect Bento Card -->
            <section id="contact" class="bento-card bento-connect">
                <!-- Direct Channels -->
                <div>
                    <div class="card-header-row">
                        <h2 class="card-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                            Direct Channels
                        </h2>
                    </div>
                    <div class="channel-list">
                        <a href="mailto:jnniemy@gmail.com" id="contact-mail-btn" class="channel-tile">
                            <div>
                                <span class="channel-label">Email</span>
                                <span class="channel-val" id="contact-email">jnniemy@gmail.com</span>
                            </div>
                            <span>&nearr;</span>
                        </a>
                        <div class="channel-tile">
                            <div>
                                <span class="channel-label">Phone</span>
                                <span class="channel-val" id="contact-phone">09474727644</span>
                            </div>
                        </div>
                        <div class="channel-tile">
                            <div>
                                <span class="channel-label">Location</span>
                                <span class="channel-val" id="contact-location">Zamboanga City, Philippines</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Profiles & Academic Info -->
                <div>
                    <div class="card-header-row">
                        <h2 class="card-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                            Profiles
                        </h2>
                    </div>
                    <div class="social-stack">
                        <div class="channel-tile">
                            <div>
                                <span class="channel-label">University</span>
                                <span class="channel-val">WMSU · BSCS 3rd Year</span>
                            </div>
                        </div>
                        <a href="#" target="_blank" rel="noopener noreferrer" id="contact-github-btn" class="channel-tile" style="display: none;">
                            <div>
                                <span class="channel-label">GitHub</span>
                                <span class="channel-val">View Repositories</span>
                            </div>
                            <span>&nearr;</span>
                        </a>
                        <a href="#" target="_blank" rel="noopener noreferrer" id="contact-linkedin-btn" class="channel-tile" style="display: none;">
                            <div>
                                <span class="channel-label">LinkedIn</span>
                                <span class="channel-val">Connect Profile</span>
                            </div>
                            <span>&nearr;</span>
                        </a>
                    </div>
                </div>

                <!-- Inquiry CTA -->
                <div>
                    <div class="card-header-row">
                        <h2 class="card-title">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                            Send a Message
                        </h2>
                    </div>
                    <div class="connect-cta-box">
                        <p>Looking for a detail-oriented QA student for Software Engineering collaboration, testing support, or upcoming OJT opportunities? Send a direct message stored straight to my MySQL inbox.</p>
                        <button type="button" class="btn btn-primary btn-full" data-open-contact>
                            Open Contact Form &rarr;
                        </button>
                    </div>
                </div>
            </section>
        </main>

        <!-- Footer -->
        <footer class="site-footer">
            <span>&copy; <span id="current-year">2026</span> <span id="footer-copy-name">Datu Emir C. Bahjin III</span>. All rights reserved.</span>
            <span class="footer-mono">Pure HTML · CSS · JS · PHP &amp; MySQL</span>
        </footer>
    </div>

    <!-- Floating Contact CTA -->
    <button type="button" class="floating-cta" data-open-contact>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        Ask Emir?
    </button>

    <!-- Native Contact Modal -->
    <dialog id="contact-dialog" class="bento-dialog" aria-labelledby="contact-dialog-title">
        <div class="dialog-inner">
            <div class="dialog-head">
                <h2 id="contact-dialog-title">Send a Message</h2>
                <button type="button" id="contact-dialog-close" class="dialog-close" aria-label="Close modal">&times;</button>
            </div>
            <form id="contact-form">
                <input type="text" name="website" tabindex="-1" autocomplete="off" style="display: none;">
                <div class="form-group">
                    <label class="input-label" for="contact-name">Your Name</label>
                    <input type="text" id="contact-name" name="name" class="bento-input" placeholder="e.g. Maria Santos" required>
                </div>
                <div class="form-group">
                    <label class="input-label" for="contact-input-email">Email Address</label>
                    <input type="email" id="contact-input-email" name="email" class="bento-input" placeholder="e.g. maria@example.com" required>
                </div>
                <div class="form-group">
                    <label class="input-label" for="contact-message">Message / Concern</label>
                    <textarea id="contact-message" name="message" rows="4" class="bento-input" placeholder="Write your inquiry or message here..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-full" id="contact-submit-btn">Send Message</button>
                <div class="form-status" id="contact-form-status"></div>
            </form>
        </div>
    </dialog>

    <script src="javascript/skill-icons.js"></script>
    <script src="javascript/main.js"></script>
</body>
</html>
