/**
 * Bento Portfolio Frontend Logic (Pure Vanilla JS)
 * Handles Light/Dark Theme Toggle, Contact Dialog Modal, and PHP/MySQL REST API hydration.
 */

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initContactDialog();
    initContactForm();
    fetchPortfolioData();

    const yearEl = document.getElementById('current-year');
    if (yearEl) {
        yearEl.textContent = new Date().getFullYear();
    }
});

function initThemeToggle() {
    const toggle = document.getElementById('theme-toggle');
    const label = document.getElementById('theme-label');
    if (!toggle) return;

    const applyState = (isDark) => {
        if (isDark) {
            document.documentElement.setAttribute('data-theme', 'dark');
            toggle.setAttribute('aria-checked', 'true');
            if (label) label.textContent = 'Dark';
        } else {
            document.documentElement.removeAttribute('data-theme');
            toggle.setAttribute('aria-checked', 'false');
            if (label) label.textContent = 'Light';
        }
    };

    const initialDark = document.documentElement.getAttribute('data-theme') === 'dark';
    applyState(initialDark);

    toggle.addEventListener('click', () => {
        const nextDark = document.documentElement.getAttribute('data-theme') !== 'dark';
        applyState(nextDark);
        try {
            localStorage.setItem('emir-portfolio:theme', nextDark ? 'dark' : 'light');
        } catch (e) {}
    });
}

function initContactDialog() {
    const dialog = document.getElementById('contact-dialog');
    const closeBtn = document.getElementById('contact-dialog-close');
    const triggers = document.querySelectorAll('[data-open-contact]');
    if (!dialog) return;

    triggers.forEach(btn => {
        btn.addEventListener('click', () => {
            if (typeof dialog.showModal === 'function') {
                dialog.showModal();
            } else {
                dialog.setAttribute('open', '');
            }
        });
    });

    if (closeBtn) {
        closeBtn.addEventListener('click', () => dialog.close());
    }

    dialog.addEventListener('click', (e) => {
        const rect = dialog.getBoundingClientRect();
        const outside =
            e.clientX < rect.left ||
            e.clientX > rect.right ||
            e.clientY < rect.top ||
            e.clientY > rect.bottom;
        if (outside) dialog.close();
    });
}

async function fetchPortfolioData() {
    try {
        const response = await fetch('api/portfolio.php', {
            method: 'GET',
            headers: { 'Accept': 'application/json' }
        });

        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }

        const result = await response.json();
        if (!result.success || !result.data) {
            throw new Error(result.error || 'Failed to load portfolio data');
        }

        const data = result.data;
        renderProfile(data.profile);
        renderExperiences(data.experiences);
        renderSkills(data.skills);
        renderProjects(data.projects);
    } catch (error) {
        console.error('Error fetching portfolio data:', error);
        displayApiError('experience-container', 'Could not load timeline from REST API.');
        displayApiError('skills-container', 'Could not load skills from REST API.');
        displayApiError('projects-container', 'Could not load projects from REST API.');
    }
}

function renderProfile(profile) {
    if (!profile) return;

    if (profile.name) {
        document.title = `${profile.name} — ${profile.title || 'Portfolio'}`;
        setElementText('hero-name', profile.name);
        setElementText('footer-copy-name', profile.name);
    }
    if (profile.title) setElementText('hero-title', profile.title);
    if (profile.status) setElementText('hero-status', profile.status);
    if (profile.hero_description) setElementText('hero-description', profile.hero_description);
    if (profile.bio_who) setElementText('bio-who', profile.bio_who);
    if (profile.bio_vision) setElementText('bio-vision', profile.bio_vision);

    const avatar = document.getElementById('profile-avatar');
    if (avatar && profile.avatar_url && isSafeAssetOrHttpUrl(profile.avatar_url)) {
        avatar.src = profile.avatar_url;
        avatar.onerror = () => {
            avatar.onerror = null;
            avatar.src = 'img/profile-placeholder.svg';
        };
    }

    if (profile.email) {
        setElementText('contact-email', profile.email);
        const mailBtn = document.getElementById('contact-mail-btn');
        if (mailBtn) mailBtn.href = `mailto:${profile.email}`;
    }
    if (profile.phone) setElementText('contact-phone', profile.phone);
    if (profile.location) {
        setElementText('contact-location', profile.location);
        setElementText('hero-location', profile.location);
    }

    const githubBtn = document.getElementById('contact-github-btn');
    if (githubBtn) {
        if (isSafeHttpUrl(profile.github_url)) {
            githubBtn.href = profile.github_url;
            githubBtn.style.display = 'flex';
        } else {
            githubBtn.style.display = 'none';
        }
    }

    const linkedinBtn = document.getElementById('contact-linkedin-btn');
    if (linkedinBtn) {
        if (isSafeHttpUrl(profile.linkedin_url)) {
            linkedinBtn.href = profile.linkedin_url;
            linkedinBtn.style.display = 'flex';
        } else {
            linkedinBtn.style.display = 'none';
        }
    }
}

function renderExperiences(experiences) {
    const container = document.getElementById('experience-container');
    if (!container) return;

    if (!experiences || experiences.length === 0) {
        container.innerHTML = '<div style="color:var(--subtle); font-size:0.84rem;">No education or experience entries configured yet.</div>';
        return;
    }

    container.innerHTML = '';
    experiences.forEach((item, idx) => {
        const isCurrent = idx === 0 || /present|ongoing|current/i.test(item.period || '');
        const row = document.createElement('div');
        row.className = `timeline-item ${isCurrent ? 'is-active' : ''}`;

        const node = document.createElement('span');
        node.className = 'timeline-node';
        row.appendChild(node);

        const top = document.createElement('div');
        top.className = 'timeline-top';

        const role = document.createElement('div');
        role.className = 'timeline-role';
        role.textContent = item.role_title;

        const period = document.createElement('span');
        period.className = 'timeline-period-pill';
        period.textContent = item.period;

        top.appendChild(role);
        top.appendChild(period);
        row.appendChild(top);

        const org = document.createElement('div');
        org.className = 'timeline-org';
        org.textContent = item.organization;
        row.appendChild(org);

        if (item.description) {
            const desc = document.createElement('p');
            desc.className = 'timeline-desc';
            desc.textContent = item.description;
            row.appendChild(desc);
        }

        const typeTag = document.createElement('span');
        typeTag.className = 'timeline-type-tag';
        typeTag.textContent = item.type || 'experience';
        row.appendChild(typeTag);

        container.appendChild(row);
    });
}

function renderSkills(skillGroups) {
    const container = document.getElementById('skills-container');
    if (!container) return;

    if (!skillGroups || skillGroups.length === 0) {
        container.innerHTML = '<div style="color:var(--subtle); font-size:0.84rem;">No skills configured yet.</div>';
        return;
    }

    container.innerHTML = '';
    skillGroups.forEach(group => {
        const wrapper = document.createElement('div');

        const label = document.createElement('div');
        label.className = 'skill-group-label';
        label.textContent = `${group.category || 'Skills'} (${(group.items || []).length})`;
        wrapper.appendChild(label);

        const grid = document.createElement('div');
        grid.className = 'skill-pill-grid';

        (group.items || []).forEach(skill => {
            const chip = document.createElement('div');
            chip.className = 'skill-chip';
            chip.title = skill.name;

            const img = document.createElement('img');
            img.src = getSkillIconUrl(skill.name, skill.icon);
            img.alt = `${skill.name} icon`;
            img.loading = 'lazy';
            img.addEventListener('error', () => handleSkillIconError(img, skill.name));

            const nameSpan = document.createElement('span');
            nameSpan.textContent = skill.name;

            chip.appendChild(img);
            chip.appendChild(nameSpan);
            grid.appendChild(chip);
        });

        wrapper.appendChild(grid);
        container.appendChild(wrapper);
    });
}

function renderProjects(projects) {
    const container = document.getElementById('projects-container');
    if (!container) return;

    if (!projects || projects.length === 0) {
        container.innerHTML = '<div style="color:var(--subtle); font-size:0.84rem; grid-column: 1 / -1;">No projects published yet. Add projects in Admin CMS.</div>';
        return;
    }

    container.innerHTML = '';
    projects.forEach(project => {
        const card = document.createElement('article');
        card.className = 'subcard';

        const preview = document.createElement('div');
        preview.className = 'project-preview';

        const buildFallback = () => {
            preview.innerHTML = '';
            const fb = document.createElement('div');
            fb.className = 'project-preview-fallback';
            const tag = document.createElement('span');
            tag.textContent = '// QA & SYSTEM BUILD';
            const strong = document.createElement('strong');
            strong.textContent = project.title;
            fb.appendChild(tag);
            fb.appendChild(strong);
            preview.appendChild(fb);
        };

        if (project.image_url && isSafeAssetOrHttpUrl(project.image_url)) {
            const img = document.createElement('img');
            img.src = project.image_url;
            img.alt = project.title;
            img.loading = 'lazy';
            img.addEventListener('error', buildFallback, { once: true });
            preview.appendChild(img);
        } else {
            buildFallback();
        }
        card.appendChild(preview);

        const body = document.createElement('div');
        body.className = 'project-body';

        const h3 = document.createElement('h3');
        h3.textContent = project.title;
        body.appendChild(h3);

        const desc = document.createElement('p');
        desc.textContent = project.description || 'No description provided.';
        body.appendChild(desc);

        const tags = Array.isArray(project.tags) ? project.tags : [];
        if (tags.length > 0) {
            const tagsDiv = document.createElement('div');
            tagsDiv.className = 'project-tags';
            tags.forEach(t => {
                const s = document.createElement('span');
                s.textContent = t;
                tagsDiv.appendChild(s);
            });
            body.appendChild(tagsDiv);
        }

        const linksDiv = document.createElement('div');
        linksDiv.className = 'project-links';

        if (isSafeHttpUrl(project.github_url)) {
            const gh = document.createElement('a');
            gh.href = project.github_url;
            gh.target = '_blank';
            gh.rel = 'noopener noreferrer';
            gh.className = 'link-chip';
            gh.textContent = 'GitHub ↗';
            linksDiv.appendChild(gh);
        }

        if (isSafeHttpUrl(project.demo_url)) {
            const demo = document.createElement('a');
            demo.href = project.demo_url;
            demo.target = '_blank';
            demo.rel = 'noopener noreferrer';
            demo.className = 'link-chip';
            demo.textContent = 'Live Demo ↗';
            linksDiv.appendChild(demo);
        }

        if (linksDiv.children.length > 0) {
            body.appendChild(linksDiv);
        }

        card.appendChild(body);
        container.appendChild(card);
    });
}

function initContactForm() {
    const form = document.getElementById('contact-form');
    const statusBox = document.getElementById('contact-form-status');
    const submitBtn = document.getElementById('contact-submit-btn');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        const name = form.querySelector('[name="name"]').value.trim();
        const email = form.querySelector('[name="email"]').value.trim();
        const message = form.querySelector('[name="message"]').value.trim();
        const website = form.querySelector('[name="website"]')?.value || '';

        if (!name || !email || !message) {
            showStatus(statusBox, 'Please complete all required fields.', 'error');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = 'Sending...';
        showStatus(statusBox, 'Submitting message to MySQL...', '');

        try {
            const response = await fetch('api/contact.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ name, email, message, website })
            });

            const result = await response.json();
            if (response.ok && result.success) {
                showStatus(statusBox, result.message || 'Message sent successfully!', 'success');
                form.reset();
            } else {
                showStatus(statusBox, result.error || 'Failed to send message.', 'error');
            }
        } catch (error) {
            console.error('Contact error:', error);
            showStatus(statusBox, 'Network error. Please try emailing directly.', 'error');
        } finally {
            submitBtn.disabled = false;
            submitBtn.textContent = 'Send Message';
        }
    });
}

function showStatus(element, message, type) {
    if (!element) return;
    element.textContent = message;
    element.className = 'form-status';
    if (type) element.classList.add(type);
}

function isSafeHttpUrl(url) {
    if (!url) return false;
    try {
        const parsed = new URL(url, window.location.origin);
        return parsed.protocol === 'http:' || parsed.protocol === 'https:';
    } catch {
        return false;
    }
}

function isSafeAssetOrHttpUrl(val) {
    if (!val) return false;
    if (/^https?:\/\//i.test(val)) return isSafeHttpUrl(val);
    return !val.includes('..') && !val.includes(':');
}

function setElementText(id, text) {
    const el = document.getElementById(id);
    if (el) el.textContent = text;
}

function displayApiError(containerId, message) {
    const container = document.getElementById(containerId);
    if (container) {
        const div = document.createElement('div');
        div.style.color = 'var(--danger)';
        div.style.fontFamily = 'var(--mono-font)';
        div.style.fontSize = '0.82rem';
        div.textContent = message;
        container.innerHTML = '';
        container.appendChild(div);
    }
}
