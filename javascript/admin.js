/**
 * Admin CMS Interactivity & Authenticated REST API CRUD Handler
 */

let cachedProjects = [];
let cachedExperiences = [];

document.addEventListener('DOMContentLoaded', () => {
    initAdminThemeToggle();
    loadExperiencesCMS();
    loadSkillsCMS();
    loadProjectsCMS();
    loadMessagesCMS();

    bindProfileForm();
    bindExperienceForm();
    bindProjectForm();
    bindPasswordForm();
    bindLogout();
    initSkillTester();
});

// ============================================================================
// EDUCATION & EXPERIENCE CRUD
// ============================================================================
async function loadExperiencesCMS() {
    const container = document.getElementById('cms-exp-list');
    if (!container) return;

    try {
        const res = await fetch('api/experiences.php');
        const json = await res.json();
        if (json.success && Array.isArray(json.data)) {
            cachedExperiences = json.data;
            renderExperiencesList(json.data);
            updateStat('stat-exp-count', json.data.length);
        } else {
            container.innerHTML = '<div style="color:var(--subtle); padding:10px;">Failed to load timeline entries.</div>';
        }
    } catch (err) {
        console.error(err);
        container.innerHTML = '<div style="color:var(--danger); padding:10px;">Error loading timeline entries.</div>';
    }
}

function renderExperiencesList(items) {
    const container = document.getElementById('cms-exp-list');
    if (!container) return;

    if (items.length === 0) {
        container.innerHTML = '<div style="color:var(--subtle); font-family:var(--mono-font); padding:12px;">No education or experience entries yet.</div>';
        return;
    }

    container.innerHTML = '';
    items.forEach(item => {
        const row = document.createElement('div');
        row.className = 'cms-item-row';

        const left = document.createElement('div');
        left.style.flex = '1';

        const meta = document.createElement('div');
        meta.style.display = 'flex';
        meta.style.gap = '10px';
        meta.style.alignItems = 'center';
        meta.style.marginBottom = '6px';

        const badge = document.createElement('span');
        badge.className = `timeline-badge ${item.type || 'experience'}`;
        badge.textContent = item.type || 'experience';

        const period = document.createElement('span');
        period.className = 'timeline-period';
        period.textContent = item.period || '';

        meta.appendChild(badge);
        meta.appendChild(period);

        const title = document.createElement('div');
        title.className = 'project-cms-title';
        title.textContent = item.role_title;

        const org = document.createElement('div');
        org.style.fontFamily = 'var(--mono-font)';
        org.style.fontSize = '0.8rem';
        org.style.color = 'var(--accent)';
        org.style.margin = '4px 0';
        org.textContent = item.organization;

        const desc = document.createElement('div');
        desc.style.fontSize = '0.85rem';
        desc.style.color = 'var(--muted)';
        desc.textContent = item.description || '';

        left.appendChild(meta);
        left.appendChild(title);
        left.appendChild(org);
        left.appendChild(desc);

        const actions = document.createElement('div');
        actions.className = 'project-cms-actions';

        const editBtn = document.createElement('button');
        editBtn.type = 'button';
        editBtn.className = 'btn btn-sm btn-outline';
        editBtn.textContent = 'Edit';
        editBtn.addEventListener('click', () => openEditExperience(item.id));

        const delBtn = document.createElement('button');
        delBtn.type = 'button';
        delBtn.className = 'btn btn-sm btn-danger';
        delBtn.textContent = 'Delete';
        delBtn.addEventListener('click', () => deleteExperience(item.id, item.role_title));

        actions.appendChild(editBtn);
        actions.appendChild(delBtn);

        row.appendChild(left);
        row.appendChild(actions);
        container.appendChild(row);
    });
}

function bindExperienceForm() {
    const toggleBtn = document.getElementById('btn-add-exp-toggle');
    const wrapper = document.getElementById('exp-form-wrapper');
    const cancelBtn = document.getElementById('exp-cancel-btn');
    const form = document.getElementById('exp-form');

    if (toggleBtn && wrapper) {
        toggleBtn.addEventListener('click', () => {
            resetExperienceForm();
            wrapper.style.display = 'block';
            wrapper.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    }
    if (cancelBtn && wrapper) {
        cancelBtn.addEventListener('click', () => {
            wrapper.style.display = 'none';
            resetExperienceForm();
        });
    }

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('exp-id').value;
            const isEdit = Boolean(id);
            const payload = {
                id: isEdit ? parseInt(id, 10) : undefined,
                type: document.getElementById('exp-type').value,
                period: document.getElementById('exp-period').value.trim(),
                role_title: document.getElementById('exp-role').value.trim(),
                organization: document.getElementById('exp-org').value.trim(),
                description: document.getElementById('exp-desc').value.trim(),
                sort_order: parseInt(document.getElementById('exp-sort').value || '0', 10)
            };

            try {
                const res = await fetch('api/experiences.php', {
                    method: isEdit ? 'PUT' : 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    showToast(isEdit ? 'Timeline entry updated' : 'Timeline entry added');
                    wrapper.style.display = 'none';
                    resetExperienceForm();
                    loadExperiencesCMS();
                } else {
                    showToast(data.error || 'Failed to save entry', 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Network error saving timeline entry', 'error');
            }
        });
    }
}

function openEditExperience(id) {
    const item = cachedExperiences.find(e => Number(e.id) === Number(id));
    if (!item) return;

    document.getElementById('exp-id').value = item.id;
    document.getElementById('exp-type').value = item.type || 'experience';
    document.getElementById('exp-period').value = item.period || '';
    document.getElementById('exp-role').value = item.role_title || '';
    document.getElementById('exp-org').value = item.organization || '';
    document.getElementById('exp-desc').value = item.description || '';
    document.getElementById('exp-sort').value = item.sort_order ?? 0;

    document.getElementById('exp-form-heading').textContent = `Edit Entry: ${item.role_title}`;
    document.getElementById('exp-submit-btn').textContent = 'Update Entry';
    const wrapper = document.getElementById('exp-form-wrapper');
    wrapper.style.display = 'block';
    wrapper.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function resetExperienceForm() {
    document.getElementById('exp-form').reset();
    document.getElementById('exp-id').value = '';
    document.getElementById('exp-form-heading').textContent = 'Add Education / Experience Entry';
    document.getElementById('exp-submit-btn').textContent = 'Save Entry';
}

async function deleteExperience(id, title) {
    if (!confirm(`Delete timeline entry "${title}"?`)) return;
    try {
        const res = await fetch(`api/experiences.php?id=${id}`, { method: 'DELETE' });
        const data = await res.json();
        if (res.ok && data.success) {
            showToast(`Deleted "${title}"`);
            loadExperiencesCMS();
        } else {
            showToast(data.error || 'Failed to delete entry', 'error');
        }
    } catch (err) {
        console.error(err);
        showToast('Network error deleting entry', 'error');
    }
}

// ============================================================================
// SKILLS CRUD
// ============================================================================
async function loadSkillsCMS() {
    const container = document.getElementById('cms-skills-container');
    if (!container) return;

    try {
        const res = await fetch('api/skills.php');
        const json = await res.json();
        if (json.success && Array.isArray(json.data)) {
            renderSkillsPills(json.data);
            updateStat('stat-skills-count', json.data.length);
        } else {
            container.innerHTML = '<div style="color:var(--subtle); padding:10px;">Failed to load skills.</div>';
        }
    } catch (err) {
        console.error(err);
        container.innerHTML = '<div style="color:var(--danger); padding:10px;">Error communicating with REST API.</div>';
    }
}

function renderSkillsPills(skills) {
    const container = document.getElementById('cms-skills-container');
    if (!container) return;

    const defaultCategories = [
        'QA & SOFTWARE TESTING',
        'DATABASE & TECHNICAL',
        'TOOLS & WORKFLOW'
    ];

    const grouped = {};
    defaultCategories.forEach(c => grouped[c] = []);
    skills.forEach(s => {
        const cat = (s.category || 'OTHER').trim();
        if (!grouped[cat]) grouped[cat] = [];
        grouped[cat].push(s);
    });

    container.innerHTML = '';

    for (const [category, items] of Object.entries(grouped)) {
        const catIdSafe = category.replace(/[^a-zA-Z0-9]/g, '_');

        const block = document.createElement('div');
        block.className = 'skills-category-block';

        const titleRow = document.createElement('div');
        titleRow.className = 'skills-category-title';
        titleRow.innerHTML = `<span style="color: var(--accent);">&gt;</span> <span>${escapeHtml(category)}</span> <span style="color: var(--subtle); font-size: 0.72rem;">(${items.length})</span>`;
        block.appendChild(titleRow);

        const pillsRow = document.createElement('div');
        pillsRow.className = 'skills-pills-row';

        items.forEach(skill => {
            const pill = document.createElement('div');
            pill.className = 'skill-pill';
            pill.title = skill.name;

            const img = document.createElement('img');
            img.src = getSkillIconUrl(skill.name, skill.icon);
            img.alt = skill.name;
            img.loading = 'lazy';
            img.addEventListener('error', () => handleSkillIconError(img, skill.name));

            const label = document.createElement('span');
            label.textContent = skill.name;

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'skill-pill-del';
            delBtn.title = `Remove ${skill.name}`;
            delBtn.innerHTML = '&times;';
            delBtn.addEventListener('click', () => deleteSkill(skill.id, skill.name));

            pill.appendChild(img);
            pill.appendChild(label);
            pill.appendChild(delBtn);
            pillsRow.appendChild(pill);
        });

        const addTrigger = document.createElement('button');
        addTrigger.type = 'button';
        addTrigger.className = 'skill-add-trigger';
        addTrigger.id = `add-btn-${catIdSafe}`;
        addTrigger.textContent = '+ Add Skill';

        const inlineBox = document.createElement('div');
        inlineBox.className = 'skill-inline-add';
        inlineBox.id = `inline-add-${catIdSafe}`;

        const previewImg = document.createElement('img');
        previewImg.style.width = '18px';
        previewImg.style.height = '18px';
        previewImg.style.display = 'none';
        previewImg.alt = '';

        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'skill-inline-input';
        input.placeholder = 'e.g. Selenium';

        const confirmBtn = document.createElement('button');
        confirmBtn.type = 'button';
        confirmBtn.className = 'btn btn-sm btn-solid';
        confirmBtn.style.padding = '2px 8px';
        confirmBtn.style.fontSize = '0.72rem';
        confirmBtn.textContent = 'Add';

        const cancelBtn = document.createElement('button');
        cancelBtn.type = 'button';
        cancelBtn.className = 'btn btn-sm btn-outline';
        cancelBtn.style.padding = '2px 6px';
        cancelBtn.style.fontSize = '0.72rem';
        cancelBtn.innerHTML = '&times;';

        addTrigger.addEventListener('click', () => {
            addTrigger.style.display = 'none';
            inlineBox.style.display = 'inline-flex';
            input.value = '';
            previewImg.style.display = 'none';
            input.focus();
        });

        cancelBtn.addEventListener('click', () => {
            inlineBox.style.display = 'none';
            addTrigger.style.display = 'inline-flex';
        });

        input.addEventListener('input', () => {
            const val = input.value.trim();
            if (val) {
                previewImg.src = getSkillIconUrl(val);
                previewImg.onerror = () => handleSkillIconError(previewImg, val);
                previewImg.style.display = 'inline-block';
            } else {
                previewImg.style.display = 'none';
            }
        });

        const submitAction = () => submitInlineSkill(input.value.trim(), category);
        confirmBtn.addEventListener('click', submitAction);
        input.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.preventDefault();
                submitAction();
            }
        });

        inlineBox.appendChild(previewImg);
        inlineBox.appendChild(input);
        inlineBox.appendChild(confirmBtn);
        inlineBox.appendChild(cancelBtn);

        pillsRow.appendChild(addTrigger);
        pillsRow.appendChild(inlineBox);
        block.appendChild(pillsRow);
        container.appendChild(block);
    }
}

async function submitInlineSkill(skillName, categoryName) {
    if (!skillName) {
        showToast('Please enter a skill name', 'error');
        return;
    }

    const iconSlug = getSkillIconName(skillName);

    try {
        const res = await fetch('api/skills.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                name: skillName,
                category: categoryName,
                icon: iconSlug,
                sort_order: 0
            })
        });
        const data = await res.json();
        if (res.ok && data.success) {
            showToast(`Added "${skillName}" to ${categoryName}`);
            loadSkillsCMS();
        } else {
            showToast(data.error || 'Failed to add skill', 'error');
        }
    } catch (err) {
        console.error(err);
        showToast('Network error adding skill', 'error');
    }
}

async function deleteSkill(id, name) {
    if (!confirm(`Remove skill "${name}"?`)) return;
    try {
        const res = await fetch(`api/skills.php?id=${id}`, { method: 'DELETE' });
        const data = await res.json();
        if (res.ok && data.success) {
            showToast(`Removed "${name}"`);
            loadSkillsCMS();
        } else {
            showToast(data.error || 'Failed to delete skill', 'error');
        }
    } catch (err) {
        console.error(err);
        showToast('Network error deleting skill', 'error');
    }
}

// ============================================================================
// PROJECTS CRUD
// ============================================================================
async function loadProjectsCMS() {
    const container = document.getElementById('cms-projects-list');
    if (!container) return;

    try {
        const res = await fetch('api/projects.php');
        const json = await res.json();
        if (json.success && Array.isArray(json.data)) {
            cachedProjects = json.data;
            renderProjectsList(json.data);
            updateStat('stat-projects-count', json.data.length);
        } else {
            container.innerHTML = '<div style="color:var(--subtle); padding:10px;">Failed to load projects.</div>';
        }
    } catch (err) {
        console.error(err);
        container.innerHTML = '<div style="color:var(--danger); padding:10px;">Error loading projects from REST API.</div>';
    }
}

function renderProjectsList(projects) {
    const container = document.getElementById('cms-projects-list');
    if (!container) return;

    if (projects.length === 0) {
        container.innerHTML = '<div style="color:var(--subtle); font-family:var(--mono-font); padding:14px;">No projects yet. Click "+ Add Project" to create one.</div>';
        return;
    }

    container.innerHTML = '';
    projects.forEach(p => {
        const card = document.createElement('div');
        card.className = 'project-cms-card';

        const header = document.createElement('div');
        header.className = 'project-cms-header';

        const info = document.createElement('div');
        const title = document.createElement('div');
        title.className = 'project-cms-title';
        title.textContent = p.status === 'draft' ? `[DRAFT] ${p.title}` : p.title;

        const tagsDiv = document.createElement('div');
        tagsDiv.className = 'project-cms-tags';
        (p.tags || '').split(',').map(t => t.trim()).filter(Boolean).forEach(tag => {
            const sp = document.createElement('span');
            sp.className = 'project-cms-tag';
            sp.textContent = tag;
            tagsDiv.appendChild(sp);
        });

        info.appendChild(title);
        info.appendChild(tagsDiv);

        const actions = document.createElement('div');
        actions.className = 'project-cms-actions';

        const editBtn = document.createElement('button');
        editBtn.type = 'button';
        editBtn.className = 'btn btn-sm btn-outline';
        editBtn.textContent = 'Edit';
        editBtn.addEventListener('click', () => openEditProject(p.id));

        const delBtn = document.createElement('button');
        delBtn.type = 'button';
        delBtn.className = 'btn btn-sm btn-danger';
        delBtn.textContent = 'Delete';
        delBtn.addEventListener('click', () => deleteProject(p.id, p.title));

        actions.appendChild(editBtn);
        actions.appendChild(delBtn);

        header.appendChild(info);
        header.appendChild(actions);

        const body = document.createElement('div');
        body.style.padding = '0 18px 14px 18px';
        body.style.fontSize = '0.84rem';
        body.style.color = 'var(--muted)';
        body.textContent = p.description || '';

        card.appendChild(header);
        card.appendChild(body);
        container.appendChild(card);
    });
}

function bindProjectForm() {
    const toggleBtn = document.getElementById('btn-add-project-toggle');
    const wrapper = document.getElementById('project-form-wrapper');
    const cancelBtn = document.getElementById('project-cancel-btn');
    const form = document.getElementById('project-form');

    if (toggleBtn && wrapper) {
        toggleBtn.addEventListener('click', () => {
            resetProjectForm();
            wrapper.style.display = 'block';
            wrapper.scrollIntoView({ behavior: 'smooth', block: 'center' });
        });
    }
    if (cancelBtn && wrapper) {
        cancelBtn.addEventListener('click', () => {
            wrapper.style.display = 'none';
            resetProjectForm();
        });
    }

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = document.getElementById('project-id').value;
            const isEdit = Boolean(id);

            const payload = {
                id: isEdit ? parseInt(id, 10) : undefined,
                title: document.getElementById('project-title').value.trim(),
                status: document.getElementById('project-status').value,
                description: document.getElementById('project-desc').value.trim(),
                tags: document.getElementById('project-tags').value.trim(),
                github_url: document.getElementById('project-github').value.trim(),
                demo_url: document.getElementById('project-demo').value.trim(),
                image_url: document.getElementById('project-img').value.trim()
            };

            try {
                const res = await fetch('api/projects.php', {
                    method: isEdit ? 'PUT' : 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (res.ok && data.success) {
                    showToast(isEdit ? 'Project updated successfully!' : 'Project added successfully!');
                    wrapper.style.display = 'none';
                    resetProjectForm();
                    loadProjectsCMS();
                } else {
                    showToast(data.error || 'Failed to save project', 'error');
                }
            } catch (err) {
                console.error(err);
                showToast('Network error saving project', 'error');
            }
        });
    }
}

function openEditProject(id) {
    const project = cachedProjects.find(p => Number(p.id) === Number(id));
    if (!project) return;

    document.getElementById('project-id').value = project.id;
    document.getElementById('project-title').value = project.title || '';
    document.getElementById('project-status').value = project.status || 'published';
    document.getElementById('project-desc').value = project.description || '';
    document.getElementById('project-tags').value = project.tags || '';
    document.getElementById('project-github').value = project.github_url || '';
    document.getElementById('project-demo').value = project.demo_url || '';
    document.getElementById('project-img').value = project.image_url || '';

    document.getElementById('project-form-heading').textContent = `Edit Project: ${project.title}`;
    document.getElementById('project-submit-btn').textContent = 'Execute: Update Project';
    const wrapper = document.getElementById('project-form-wrapper');
    wrapper.style.display = 'block';
    wrapper.scrollIntoView({ behavior: 'smooth', block: 'center' });
}

function resetProjectForm() {
    document.getElementById('project-form').reset();
    document.getElementById('project-id').value = '';
    document.getElementById('project-form-heading').textContent = 'Add New Project Deployment';
    document.getElementById('project-submit-btn').textContent = 'Execute: Insert Project';
}

async function deleteProject(id, title) {
    if (!confirm(`Confirm deletion of project "${title}"?`)) return;
    try {
        const res = await fetch(`api/projects.php?id=${id}`, { method: 'DELETE' });
        const data = await res.json();
        if (res.ok && data.success) {
            showToast(`Deleted "${title}"`);
            loadProjectsCMS();
        } else {
            showToast(data.error || 'Failed to delete project', 'error');
        }
    } catch (err) {
        console.error(err);
        showToast('Network error deleting project', 'error');
    }
}

// ============================================================================
// MESSAGES MANAGEMENT
// ============================================================================
async function loadMessagesCMS() {
    const container = document.getElementById('cms-messages-list');
    if (!container) return;

    try {
        const res = await fetch('api/messages.php');
        const json = await res.json();
        if (json.success && Array.isArray(json.data)) {
            renderMessagesList(json.data);
            const unread = json.data.filter(m => !m.is_read).length;
            updateStat('stat-unread-count', unread);
            updateStat('sidebar-msg-count', json.data.length);
        } else {
            container.innerHTML = '<div style="color:var(--subtle); padding:10px;">Failed to load messages.</div>';
        }
    } catch (err) {
        console.error(err);
        container.innerHTML = '<div style="color:var(--danger); padding:10px;">Error loading messages.</div>';
    }
}

function renderMessagesList(messages) {
    const container = document.getElementById('cms-messages-list');
    if (!container) return;

    if (messages.length === 0) {
        container.innerHTML = '<div style="color:var(--subtle); font-family:var(--mono-font); padding:18px; text-align:center;">[ NO TRANSMISSIONS RECEIVED YET ]</div>';
        return;
    }

    container.innerHTML = '';
    messages.forEach(m => {
        const card = document.createElement('div');
        card.className = `msg-card ${m.is_read ? '' : 'unread'}`;
        card.style.marginBottom = '12px';

        const top = document.createElement('div');
        top.style.display = 'flex';
        top.style.justifyContent = 'space-between';
        top.style.alignItems = 'center';
        top.style.gap = '10px';
        top.style.marginBottom = '8px';
        top.style.flexWrap = 'wrap';

        const sender = document.createElement('div');
        const nameEl = document.createElement('strong');
        nameEl.style.color = 'var(--accent)';
        nameEl.style.fontFamily = 'var(--mono-font)';
        nameEl.textContent = m.name;
        const emailEl = document.createElement('span');
        emailEl.style.color = 'var(--subtle)';
        emailEl.style.fontSize = '0.8rem';
        emailEl.style.marginLeft = '8px';
        emailEl.textContent = `<${m.email}>`;
        sender.appendChild(nameEl);
        sender.appendChild(emailEl);

        const rightMeta = document.createElement('div');
        rightMeta.style.display = 'flex';
        rightMeta.style.alignItems = 'center';
        rightMeta.style.gap = '8px';

        const dateEl = document.createElement('span');
        dateEl.style.fontFamily = 'var(--mono-font)';
        dateEl.style.fontSize = '0.72rem';
        dateEl.style.color = 'var(--subtle)';
        dateEl.textContent = m.created_at;

        const toggleReadBtn = document.createElement('button');
        toggleReadBtn.type = 'button';
        toggleReadBtn.className = 'btn btn-sm btn-outline';
        toggleReadBtn.textContent = m.is_read ? 'Mark Unread' : 'Mark Read';
        toggleReadBtn.addEventListener('click', () => toggleMessageRead(m.id, !m.is_read));

        const delBtn = document.createElement('button');
        delBtn.type = 'button';
        delBtn.className = 'btn btn-sm btn-danger';
        delBtn.textContent = 'Delete';
        delBtn.addEventListener('click', () => deleteMessage(m.id));

        rightMeta.appendChild(dateEl);
        rightMeta.appendChild(toggleReadBtn);
        rightMeta.appendChild(delBtn);

        top.appendChild(sender);
        top.appendChild(rightMeta);

        const body = document.createElement('p');
        body.style.marginBottom = '0';
        body.style.fontSize = '0.88rem';
        body.style.color = 'var(--ink)';
        body.style.whiteSpace = 'pre-wrap';
        body.textContent = m.message;

        card.appendChild(top);
        card.appendChild(body);
        container.appendChild(card);
    });
}

async function toggleMessageRead(id, isRead) {
    try {
        const res = await fetch('api/messages.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id, is_read: isRead ? 1 : 0 })
        });
        const data = await res.json();
        if (res.ok && data.success) {
            loadMessagesCMS();
        }
    } catch (err) {
        console.error(err);
    }
}

async function deleteMessage(id) {
    if (!confirm('Delete this message?')) return;
    try {
        const res = await fetch(`api/messages.php?id=${id}`, { method: 'DELETE' });
        const data = await res.json();
        if (res.ok && data.success) {
            showToast('Message deleted');
            loadMessagesCMS();
        }
    } catch (err) {
        console.error(err);
    }
}

// ============================================================================
// PROFILE, PASSWORD & LOGOUT
// ============================================================================
function bindProfileForm() {
    const profileForm = document.getElementById('profile-form');
    if (!profileForm) return;

    profileForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        const submitBtn = profileForm.querySelector('button[type="submit"]');
        const payload = {
            brand_handle: document.getElementById('profile-brand').value.trim(),
            name: document.getElementById('profile-name').value.trim(),
            title: document.getElementById('profile-title').value.trim(),
            status: document.getElementById('profile-status').value.trim(),
            email: document.getElementById('profile-email').value.trim(),
            phone: document.getElementById('profile-phone').value.trim(),
            location: document.getElementById('profile-location').value.trim(),
            avatar_url: document.getElementById('profile-avatar-url').value.trim(),
            github_url: document.getElementById('profile-github').value.trim(),
            linkedin_url: document.getElementById('profile-linkedin').value.trim(),
            hero_description: document.getElementById('profile-hero-desc').value.trim(),
            bio_who: document.getElementById('profile-who').value.trim(),
            bio_vision: document.getElementById('profile-vision').value.trim()
        };

        submitBtn.disabled = true;
        try {
            const res = await fetch('api/profile.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (res.ok && data.success) {
                showToast('Profile configuration saved!');
            } else {
                showToast(data.error || 'Failed to update profile', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('Network error updating profile', 'error');
        } finally {
            submitBtn.disabled = false;
        }
    });
}

function bindPasswordForm() {
    const form = document.getElementById('password-form');
    if (!form) return;

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        const current_password = document.getElementById('current-password').value;
        const new_password = document.getElementById('new-password').value;

        try {
            const res = await fetch('api/auth.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'change_password', current_password, new_password })
            });
            const data = await res.json();
            if (res.ok && data.success) {
                showToast('Admin password updated!');
                form.reset();
            } else {
                showToast(data.error || 'Failed to update password', 'error');
            }
        } catch (err) {
            console.error(err);
            showToast('Network error updating password', 'error');
        }
    });
}

function initAdminThemeToggle() {
    const toggle = document.getElementById('admin-theme-toggle');
    const label = document.getElementById('admin-theme-label');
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

    applyState(document.documentElement.getAttribute('data-theme') === 'dark');

    toggle.addEventListener('click', () => {
        const nextDark = document.documentElement.getAttribute('data-theme') !== 'dark';
        applyState(nextDark);
        try {
            localStorage.setItem('emir-portfolio:theme', nextDark ? 'dark' : 'light');
        } catch (e) {}
    });
}

function bindLogout() {
    const btn = document.getElementById('logout-btn');
    if (!btn) return;

    btn.addEventListener('click', async () => {
        try {
            await fetch('api/auth.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ action: 'logout' })
            });
        } finally {
            window.location.reload();
        }
    });
}

function initSkillTester() {
    const input = document.getElementById('tester-input');
    const img = document.getElementById('tester-img');
    const code = document.getElementById('tester-code');
    if (!input || !img) return;

    input.addEventListener('input', () => {
        const val = input.value.trim();
        if (val) {
            img.src = getSkillIconUrl(val);
            img.onerror = () => handleSkillIconError(img, val);
            img.style.display = 'block';
            if (code) {
                const slug = getSkillIconName(val);
                code.textContent = slug ? `CDN: ?i=${slug}` : 'Fallback: Neon SVG Initials';
            }
        } else {
            img.style.display = 'none';
            if (code) code.textContent = '';
        }
    });
}

function updateStat(id, val) {
    const el = document.getElementById(id);
    if (el) el.textContent = val;
}

function showToast(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    toast.className = `toast ${type}`;

    const arrow = document.createElement('span');
    arrow.style.color = type === 'error' ? 'var(--danger)' : 'var(--accent)';
    arrow.textContent = '>';

    const text = document.createElement('span');
    text.textContent = message;

    toast.appendChild(arrow);
    toast.appendChild(text);
    container.appendChild(toast);

    setTimeout(() => {
        toast.style.transition = 'all 0.3s ease';
        toast.style.opacity = '0';
        toast.style.transform = 'translateX(100%)';
        setTimeout(() => toast.remove(), 300);
    }, 3500);
}

function escapeHtml(str) {
    if (!str) return '';
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}
