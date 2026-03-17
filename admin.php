<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | SIVS</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2.0">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="dashboard-wrapper" style="display: flex; min-height: 100vh;">
        <!-- Persistent Sidebar -->
        <aside class="sidebar" style="position: fixed; left: 0; top: 0; width: 260px; height: 100vh; background: #4f46e5; padding: 40px 24px; z-index: 9999; display: flex; flex-direction: column;">
            <a href="admin.php" class="sidebar-logo" style="color: white; text-decoration: none; font-size: 1.5rem; font-weight: 900; margin-bottom: 50px; display: block;">SIVS.ADMIN</a>
            
            <nav class="sidebar-nav" style="display: flex; flex-direction: column; gap: 10px;">
                <a href="#" onclick="switchAdminSection('overview', this); return false;" class="active">SYSTEM OVERVIEW</a>
                <a href="#" onclick="switchAdminSection('pending', this); return false;">PENDING APPROVALS</a>
                <a href="#" onclick="switchAdminSection('directory', this); return false;">STUDENT DIRECTORY</a>
                <a href="#" onclick="handleLogout(); return false;" style="margin-top: auto; color: #f87171; text-decoration: none; font-weight: 600;">LOGOUT</a>
            </nav>
        </aside>

        <!-- Main Workspace -->
        <main class="main-workspace" style="flex: 1; margin-left: 260px; padding: 60px 80px; background: #f8fafc; min-height: 100vh;">
            <header class="workspace-header" style="margin-bottom: 48px; border-bottom: 1px solid #e2e8f0; padding-bottom: 24px;">
                <h1 id="current-section-title" style="font-size: 2.25rem; font-weight: 900; letter-spacing: -1px;">ADMINISTRATIVE CONSOLE</h1>
                <p id="current-section-desc" style="color: #64748b; font-weight: 500;">Manage student verifications and system overview.</p>
            </header>

            <div id="alert-box" class="alert animate-fade" style="display: none; padding: 20px; border-radius: 8px; margin-bottom: 30px;"></div>

            <!-- Overview Section -->
            <div id="section-overview" class="admin-section animate-fade">
                <h3 style="margin-bottom: 24px; font-weight: 800; color: var(--text-light); font-size: 0.8rem; letter-spacing: 1px;">SYSTEM ANALYTICS</h3>
                <div class="stats-grid" id="stats-container">
                    <!-- Stats loaded asynchronously -->
                </div>
            </div>

            <!-- Pending Section -->
            <div id="section-pending" class="admin-section animate-fade" style="display: none;">
                <h3 style="margin-bottom: 24px; font-weight: 800; color: var(--text-light); font-size: 0.8rem; letter-spacing: 1px;">PENDING VERIFICATIONS</h3>
                <div id="pending-list" class="data-card">
                    <p style="padding: 40px; color: var(--text-light); font-weight: 500;">Loading pending requests...</p>
                </div>
            </div>

            <!-- Directory Section -->
            <div id="section-directory" class="admin-section animate-fade" style="display: none;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                    <h3 style="font-weight: 800; color: var(--text-light); font-size: 0.8rem; letter-spacing: 1px;">STUDENT DIRECTORY</h3>
                    <input type="text" id="directory-search" placeholder="Search by name, email, or username..." 
                           style="width: 350px; padding: 12px 20px; border: 1px solid var(--border); border-radius: 8px; font-size: 0.9rem;" 
                           onkeyup="filterStudents()">
                </div>
                <div id="all-list" class="data-card">
                    <p style="padding: 40px; color: var(--text-light); font-weight: 500;">Loading student directory...</p>
                </div>
            </div>
        </main>
    </div>

    <!-- Professional Integrated Modal -->
    <div id="document-modal" class="modal-overlay">
        <div class="modal-box animate-fade">
            <header class="modal-header">
                <h2 id="modal-title">REVIEW SUBMISSION</h2>
                <span class="modal-close" onclick="closeModal()">&times;</span>
            </header>
            <div class="modal-body">
                <div id="modal-body-content" class="doc-viewer">
                    <!-- Document content loaded here -->
                </div>
                <div class="action-panel">
                    <h4 style="font-size: 0.75rem; font-weight: 800; color: var(--text-light); text-transform: uppercase;">Decision Feedback</h4>
                    <p style="margin-top: 8px; font-size: 0.85rem; color: var(--text-light);">Provide the student with instructions or reasons for your decision.</p>
                    <textarea id="admin-comment" placeholder="Type here..."></textarea>
                    
                    <input type="hidden" id="current-request-id" value="">
                    <div style="display: flex; flex-direction: column; gap: 12px;">
                        <button onclick="submitDecision('verified')" class="btn-action btn-primary" style="padding: 16px; font-weight: 800;">APPROVE STUDENT</button>
                        <button onclick="submitDecision('rejected')" class="btn-action" style="padding: 16px; font-weight: 800; background: #f8fafc;">REJECT SUBMISSION</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        let globalStudentList = [];
        let pendingRequests = [];

        window.addEventListener('load', async () => {
            const user = JSON.parse(localStorage.getItem('user'));
            if (!user || user.role !== 'admin') {
                window.location.href = 'login.php';
                return;
            }
            loadAdminStats();
        });

        async function viewDocument(requestId) {
            const request = pendingRequests.find(r => r.id === requestId);
            if (!request) return;

            const modal = document.getElementById('document-modal');
            const body = document.getElementById('modal-body-content');
            document.getElementById('modal-title').textContent = `${request.full_name.toUpperCase()} - VERIFICATION`;
            
            body.innerHTML = '<div style="text-align:center;"><p style="font-weight:700; color:var(--text-light);">Fetching document...</p></div>';
            document.getElementById('current-request-id').value = requestId;
            document.getElementById('admin-comment').value = '';
            
            modal.style.display = 'flex';

            try {
                const response = await getData(`${API_URL}/get_document.php?id=${requestId}`);
                if (response.status === 'success') {
                    const docData = response.document_data;
                    if (!docData) {
                        body.innerHTML = `<div style="padding:40px; color:var(--error);">Document source missing.</div>`;
                    } else if (docData.startsWith('data:image')) {
                        body.innerHTML = `<img src="${docData}" alt="Verification Document">`;
                    } else {
                        body.innerHTML = `<iframe src="${docData}" style="width:100%; height:500px; border:none;"></iframe>`;
                    }
                } else {
                    body.innerHTML = `<div style="color:var(--error);">${response.message}</div>`;
                }
            } catch (e) {
                body.innerHTML = `<div style="color:var(--error);">Failed to load document.</div>`;
            }
        }

        function closeModal() {
            document.getElementById('document-modal').style.display = 'none';
        }

        function switchAdminSection(sectionId, element) {
            document.querySelectorAll('.sidebar-nav a').forEach(a => a.classList.remove('active'));
            element.classList.add('active');

            const titles = {
                'overview': 'ADMINISTRATIVE CONSOLE',
                'pending': 'PENDING APPROVALS',
                'directory': 'STUDENT DIRECTORY'
            };
            const descs = {
                'overview': 'Monitor system performance and student statistics.',
                'pending': 'Review and verify submitted student documents.',
                'directory': 'Search and manage all registered students.'
            };
            
            document.getElementById('current-section-title').textContent = titles[sectionId];
            document.getElementById('current-section-desc').textContent = descs[sectionId];

            document.querySelectorAll('.admin-section').forEach(s => s.style.display = 'none');
            document.getElementById(`section-${sectionId}`).style.display = 'block';

            loadAdminStats();
        }

        async function loadAdminStats() {
            try {
                const result = await getData(`${API_URL}/admin_stats.php`);
                globalStudentList = result.all_students;
                pendingRequests = result.pending_list || [];

                // Render Stats
                document.getElementById('stats-container').innerHTML = `
                    <div class="stat-box">
                        <h4>Total Students</h4>
                        <div class="count">${result.stats.total_users}</div>
                    </div>
                    <div class="stat-box">
                        <h4>Pending Review</h4>
                        <div class="count" style="color: var(--accent);">${result.stats.pending}</div>
                    </div>
                    <div class="stat-box">
                        <h4>Verified</h4>
                        <div class="count" style="color: var(--success);">${result.stats.verified}</div>
                    </div>
                    <div class="stat-box">
                        <h4>Rejected</h4>
                        <div class="count" style="color: var(--error);">${result.stats.rejected}</div>
                    </div>
                `;

                // Render Pending
                if (pendingRequests.length > 0) {
                    let html = `<table class="data-table"><thead><tr><th>Name</th><th>Document</th><th>Date</th><th style="text-align:right;">Actions</th></tr></thead><tbody>`;
                    pendingRequests.forEach(item => {
                        html += `
                            <tr>
                                <td><a href="#" onclick="viewDocument(${item.id}); return false;" style="color: var(--text-dark); font-weight:700; text-decoration:none; border-bottom: 2px solid var(--border);">${item.full_name}</a></td>
                                <td><span class="status-label" style="background:#f1f5f9; color:var(--text-light);">${item.document_type.replace(/_/g, ' ')}</span></td>
                                <td>${new Date(item.created_at).toLocaleDateString()}</td>
                                <td style="text-align:right;">
                                    <button onclick="updateStatus(${item.id}, 'verified')" class="btn-action btn-primary">APPROVE</button>
                                    <button onclick="updateStatus(${item.id}, 'rejected')" class="btn-action">REJECT</button>
                                </td>
                            </tr>
                        `;
                    });
                    html += `</tbody></table>`;
                    document.getElementById('pending-list').innerHTML = html;
                } else {
                    document.getElementById('pending-list').innerHTML = '<div style="padding:40px; color:var(--text-light);">No pending requests.</div>';
                }

                renderStudentList(globalStudentList);
            } catch (e) {
                console.error(e);
            }
        }

        function renderStudentList(students) {
            if (students.length > 0) {
                let html = `<table class="data-table"><thead><tr><th>Full Name</th><th>Username</th><th>Email Address</th><th style="text-align:right;">Status</th></tr></thead><tbody>`;
                students.forEach(s => {
                    const status = s.v_status || 'not_submitted';
                    html += `
                        <tr>
                            <td style="font-weight:700;">${s.full_name}</td>
                            <td>${s.username}</td>
                            <td>${s.email}</td>
                            <td style="text-align:right;"><span class="status-label status-${status}">${status.replace(/_/g, ' ')}</span></td>
                        </tr>
                    `;
                });
                html += `</tbody></table>`;
                document.getElementById('all-list').innerHTML = html;
            } else {
                document.getElementById('all-list').innerHTML = '<div style="padding:40px; color:var(--text-light);">No students found.</div>';
            }
        }

        function filterStudents() {
            const query = document.getElementById('directory-search').value.toLowerCase();
            const filtered = globalStudentList.filter(s => 
                s.full_name.toLowerCase().includes(query) || 
                s.email.toLowerCase().includes(query) || 
                s.username.toLowerCase().includes(query)
            );
            renderStudentList(filtered);
        }

        async function submitDecision(status) {
            const id = document.getElementById('current-request-id').value;
            const notes = document.getElementById('admin-comment').value;
            if (!id) return;

            const result = await Swal.fire({
                title: 'Are you sure?',
                text: `You are about to ${status} this submission.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: `Yes, ${status} it!`
            });

            if (result.isConfirmed) {
                try {
                    const res = await postData(`${API_URL}/update_status.php`, {
                        verification_id: id,
                        status: status,
                        notes: notes
                    });
                    if (res.status === 'success') {
                        closeModal();
                        loadAdminStats();
                        showAlert(`Student successfully ${status}.`, 'success');
                    }
                } catch (e) {
                    console.error(e);
                }
            }
        }

        async function updateStatus(id, status) {
            const result = await Swal.fire({
                title: 'Are you sure?',
                text: `You want to mark this as ${status}?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, proceed'
            });

            if (result.isConfirmed) {
                try {
                    const res = await postData(`${API_URL}/update_status.php`, {
                        verification_id: id,
                        status: status,
                        notes: ""
                    });
                    if (res.status === 'success') {
                        loadAdminStats();
                        showAlert('Status updated successfully.', 'success');
                    }
                } catch (e) {
                    console.error(e);
                }
            }
        }
    </script>
</body>

</html>