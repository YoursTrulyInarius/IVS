<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Console | IVS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        .admin-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border: 1px solid var(--border);
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 900;
            color: var(--primary);
            display: block;
        }

        .stat-label {
            font-weight: 700;
            color: var(--text-light);
            font-size: 0.8rem;
            letter-spacing: 1px;
        }

        .verification-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border: 1px solid var(--border);
        }

        .verification-table th,
        .verification-table td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }

        .verification-table th {
            background: var(--bg-light);
            font-weight: 900;
            color: var(--text-light);
            font-size: 0.8rem;
        }

        .action-btn {
            padding: 5px 10px;
            border: none;
            cursor: pointer;
            font-weight: 700;
            font-size: 0.7rem;
        }

        .btn-approve {
            background: #d4edda;
            color: #155724;
        }

        .btn-reject {
            background: #f8d7da;
            color: #721c24;
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="auth-logo" style="margin-bottom: 0;">IVS.ADMIN</a>
            <div style="display: flex; align-items: center; gap: 20px;">
                <span id="user-name-display" style="font-weight: 900; color: var(--primary); font-size: 0.8rem;">ADMIN
                    ACCESS</span>
                <button onclick="handleLogout()" class="btn btn-primary"
                    style="padding: 8px 15px; font-size: 0.7rem;">LOGOUT</button>
            </div>
        </div>
    </nav>

    <div style="max-width: 1400px; margin: 0 auto; padding: 40px;">
        <h1 style="margin-bottom: 30px; font-weight: 900; color: var(--primary);">SYSTEM OVERVIEW</h1>

        <div class="admin-grid" id="stats-container">
            <!-- Stats will be loaded here -->
        </div>

        <h2 style="margin-bottom: 20px; font-weight: 900; color: var(--primary);">PENDING VERIFICATIONS</h2>
        <div id="pending-list">
            <p>Loading pending requests...</p>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        window.addEventListener('load', async () => {
            const user = JSON.parse(localStorage.getItem('user'));
            if (!user || user.role !== 'admin') {
                window.location.href = 'login.php';
                return;
            }
            document.getElementById('user-name-display').textContent = `ADMIN: ${user.full_name.toUpperCase()}`;
            loadAdminStats();
        });

        async function loadAdminStats() {
            try {
                const result = await getData(`${API_URL}/admin_stats.php`);

                // Render Stats
                const statsHtml = `
                    <div class="stat-card">
                        <span class="stat-number">${result.stats.total_users}</span>
                        <span class="stat-label">TOTAL USERS</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number" style="color: var(--accent);">${result.stats.pending}</span>
                        <span class="stat-label">PENDING REVIEW</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number" style="color: green;">${result.stats.verified}</span>
                        <span class="stat-label">VERIFIED</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number" style="color: red;">${result.stats.rejected}</span>
                        <span class="stat-label">REJECTED</span>
                    </div>
                `;
                document.getElementById('stats-container').innerHTML = statsHtml;

                // Render Pending List
                if (result.pending_list.length > 0) {
                    let tableHtml = `
                        <table class="verification-table">
                            <thead>
                                <tr>
                                    <th>USER</th>
                                    <th>ROLE</th>
                                    <th>ID / DEPT</th>
                                    <th>DOC TYPE</th>
                                    <th>DATE</th>
                                    <th>ACTIONS</th>
                                </tr>
                            </thead>
                            <tbody>
                    `;

                    result.pending_list.forEach(item => {
                        tableHtml += `
                            <tr>
                                <td>${item.full_name}</td>
                                <td><span class="status-badge" style="background:var(--bg-light); color:var(--text-dark);">${item.role.toUpperCase()}</span></td>
                                <td>${item.student_id ? 'ID: ' + item.student_id : (item.department ? 'DEPT: ' + item.department : 'N/A')}</td>
                                <td>${item.document_type}</td>
                                <td>${new Date(item.created_at).toLocaleDateString()}</td>
                                <td>
                                    <button onclick="updateStatus(${item.id}, 'verified')" class="action-btn btn-approve">APPROVE</button>
                                    <button onclick="updateStatus(${item.id}, 'rejected')" class="action-btn btn-reject">REJECT</button>
                                </td>
                            </tr>
                        `;
                    });

                    tableHtml += `</tbody></table>`;
                    document.getElementById('pending-list').innerHTML = tableHtml;
                } else {
                    document.getElementById('pending-list').innerHTML = '<div class="alert">No pending verifications.</div>';
                }

            } catch (e) {
                console.error(e);
                showAlert('Failed to load admin stats', 'error');
            }
        }

        async function updateStatus(id, status) {
            if (!confirm(`Are you sure you want to mark this as ${status.toUpperCase()}?`)) return;

            try {
                const result = await postData(`${API_URL}/update_status.php`, {
                    verification_id: id,
                    status: status
                });

                if (result.status === 'success') {
                    showAlert('Status updated!', 'success');
                    loadAdminStats(); // Reload
                } else {
                    showAlert(result.message, 'error');
                }
            } catch (e) {
                showAlert('Error updating status', 'error');
            }
        }
    </script>
</body>

</html>