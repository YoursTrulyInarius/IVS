<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Control Center | IVS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px;
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 40px;
        }

        .dashboard-sidebar {
            background: white;
            border: 1px solid var(--border);
            padding: 30px;
        }

        .dashboard-sidebar h2 {
            font-size: 0.8rem;
            font-weight: 900;
            color: var(--text-light);
            letter-spacing: 2px;
            margin-bottom: 20px;
        }

        .sidebar-nav a {
            display: block;
            padding: 12px 15px;
            color: var(--text-dark);
            text-decoration: none;
            font-weight: 700;
            margin-bottom: 5px;
            border-left: 4px solid transparent;
            font-size: 0.9rem;
        }

        .sidebar-nav a:hover,
        .sidebar-nav a.active {
            background: var(--bg-light);
            border-left-color: var(--primary);
            color: var(--primary);
        }

        .content-card {
            background: white;
            border: 1px solid var(--border);
            padding: 40px;
        }

        .content-title {
            font-size: 2rem;
            font-weight: 900;
            color: var(--primary);
            margin-bottom: 30px;
            border-bottom: 4px solid var(--primary);
            display: inline-block;
            padding-bottom: 5px;
        }

        @media (max-width: 1024px) {
            .dashboard-container {
                grid-template-columns: 1fr;
                padding: 20px;
            }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="index.php" class="auth-logo" style="margin-bottom: 0;">IVS.SYSTEM</a>
            <div style="display: flex; align-items: center; gap: 20px;">
                <span id="user-name-display"
                    style="font-weight: 900; color: var(--primary); font-size: 0.8rem; letter-spacing: 1px;">USERID:
                    LOADING</span>
                <button onclick="handleLogout()" class="btn btn-primary"
                    style="padding: 8px 15px; font-size: 0.7rem;">TERMINATE SESSION</button>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <aside class="dashboard-sidebar">
            <h2>NAVIGATION</h2>
            <nav class="sidebar-nav">
                <a href="#" class="active">OVERVIEW</a>
                <a href="#">ACTIVITY LOG</a>
                <a href="#">SECURITY SETTINGS</a>
                <a href="#">API ACCESS</a>
            </nav>
        </aside>

        <main class="content-card">
            <h1 class="content-title">IDENTITY VERIFICATION</h1>

            <div id="alert-box" class="alert" style="display: none;"></div>

            <div id="verification-content">
                <p style="color: var(--text-light); margin-bottom: 30px;">Initialize your identity verification by
                    uploading official government documentation below.</p>
            </div>

            <div id="verification-form-container" style="display: none;">
                <form onsubmit="handleVerification(event)">
                    <div class="form-group">
                        <label>DOCUMENT TYPE</label>
                        <select id="doc_type" class="form-control">
                            <option value="PASSPORT">PASSPORT</option>
                            <option value="ID_CARD">ID CARD / DRIVER'S LICENSE</option>
                            <option value="BIOMETRIC_DATA">BIOMETRIC ENROLLMENT</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>DOCUMENT UPLOAD</label>
                        <div style="border: 2px solid var(--border); padding: 50px; text-align: center; background: var(--bg-light); cursor: pointer;"
                            onclick="document.getElementById('document').click()">
                            <p style="font-weight: 900; font-size: 0.8rem; color: var(--primary);">SELECT OFFICIAL
                                DOCUMENT</p>
                            <p style="color: var(--text-light); font-size: 0.8rem; margin-top: 10px;">PDF, JPG, or PNG
                                (MAX 10MB)</p>
                            <input type="file" id="document" style="display: none;" accept="image/*,.pdf" required
                                onchange="this.previousElementSibling.previousElementSibling.textContent = this.files[0].name">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>ADDITIONAL CONTEXT</label>
                        <textarea id="notes" class="form-control" rows="4"
                            placeholder="Enter any relevant comments for verification officers..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width: 100%;">SUBMIT FOR REVIEW</button>
                </form>
            </div>
        </main>
    </div>

    <script src="assets/js/main.js"></script>
    <script>
        // Initialize dashboard and update UI for new theme
        window.addEventListener('load', () => {
            loadDashboard();
            const user = JSON.parse(localStorage.getItem('user'));
            if (user) {
                document.getElementById('user-name-display').innerHTML = `
                    ${user.full_name.toUpperCase()} <br>
                    <span style="font-size: 0.6rem; opacity: 0.8;">
                        ${user.role.toUpperCase()} 
                        ${user.student_id ? '| ID: ' + user.student_id : ''}
                        ${user.department ? '| DEPT: ' + user.department : ''}
                    </span>
                `;
            }
        });
    </script>
</body>

</html>