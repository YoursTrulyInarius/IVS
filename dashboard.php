<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard | SIVS</title>
    <link rel="stylesheet" href="assets/css/style.css?v=2.1">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="dashboard-wrapper" style="display: flex; min-height: 100vh;">
        <!-- Persistent Sidebar (Admin Style) -->
        <aside class="sidebar" style="position: fixed; left: 0; top: 0; width: 260px; height: 100vh; background: #4f46e5; padding: 40px 24px; z-index: 9999; display: flex; flex-direction: column;">
            <a href="index.php" class="sidebar-logo" style="color: white; text-decoration: none; font-size: 1.5rem; font-weight: 900; margin-bottom: 50px; display: block;">SIVS.STUDENT</a>
            
            <nav class="sidebar-nav" style="display: flex; flex-direction: column; gap: 10px;">
                <a href="#" onclick="switchSection('overview', this); return false;" class="active">VERIFICATION OVERVIEW</a>
                <a href="#" onclick="switchSection('profile', this); return false;">MY PROFILE</a>
                <a href="#" onclick="switchSection('campus', this); return false;">CAMPUS ACCESS</a>
                <a href="#" onclick="switchSection('support', this); return false;">SUPPORT</a>
                <a href="#" onclick="handleLogout(); return false;" style="margin-top: auto; color: #f87171; text-decoration: none; font-weight: 600;">LOGOUT</a>
            </nav>
        </aside>

        <!-- Main Workspace -->
        <main class="main-workspace" style="flex: 1; margin-left: 260px; padding: 60px 80px; background: #f8fafc; min-height: 100vh;">
            <header class="workspace-header" style="margin-bottom: 48px; border-bottom: 1px solid #e2e8f0; padding-bottom: 24px; display: flex; justify-content: space-between; align-items: flex-end;">
                <div>
                    <h1 class="content-title" style="font-size: 2.25rem; font-weight: 900; letter-spacing: -1px; margin-bottom: 8px;">VERIFICATION OVERVIEW</h1>
                    <p style="color: #64748b; font-weight: 500;">Manage your identity verification and access.</p>
                </div>
                <div style="text-align: right;">
                    <p id="user-name-display" style="font-weight: 900; color: var(--primary); font-size: 0.9rem; text-transform: uppercase;">STUDENT: LOADING</p>
                </div>
            </header>

            <div id="alert-box" class="alert animate-fade" style="display: none;"></div>

            <!-- Overview Section -->
            <div id="section-overview" class="dashboard-section animate-fade">
                <div id="verification-content" class="data-card" style="padding: 40px; text-align: center;">
                    <p style="color: var(--text-light); margin-bottom: 30px;">Complete your student identity verification by uploading your official school documents below.</p>
                </div>

                <div id="verification-form-container" class="data-card" style="padding: 40px; display: none;">
                    <form onsubmit="handleVerification(event)">
                        <div class="form-group">
                            <label>DOCUMENT TYPE</label>
                            <select id="doc_type" class="form-control">
                                <option value="STUDENT_ID">STUDENT ID CARD</option>
                                <option value="ENROLLMENT_FORM">OFFICIAL ENROLLMENT FORM</option>
                                <option value="ADMISSION_LETTER">ADMISSION LETTER</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label>DOCUMENT UPLOAD</label>
                            <div style="border: 2px dashed var(--border); padding: 50px; text-align: center; background: var(--bg-workspace); cursor: pointer; border-radius: 8px;"
                                onclick="document.getElementById('document').click()">
                                <p style="font-weight: 900; font-size: 0.8rem; color: var(--primary);">SELECT STUDENT DOCUMENT</p>
                                <p style="color: var(--text-light); font-size: 0.8rem; margin-top: 10px;">JPG, PNG or PDF (MAX 5MB)</p>
                                <input type="file" id="document" style="display: none;" accept="image/*,.pdf" required
                                    onchange="this.previousElementSibling.previousElementSibling.textContent = this.files[0].name">
                            </div>
                        </div>

                        <div class="form-group">
                            <label>ADDITIONAL NOTES</label>
                            <textarea id="notes" class="form-control" rows="4"
                                placeholder="Add any additional information for the verification office..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px;">SUBMIT VERIFICATION</button>
                    </form>
                </div>
            </div>

            <!-- Profile Section -->
            <div id="section-profile" class="dashboard-section animate-fade" style="display: none;">
                <div class="data-card" style="padding: 40px;">
                    <div style="display: flex; align-items: center; gap: 24px; margin-bottom: 40px;">
                        <div style="width: 80px; height: 80px; border-radius: 50%; background: var(--primary); color: white; display: flex; align-items: center; justify-content: center; font-size: 2rem; font-weight: 900;" id="profile-initials">S</div>
                        <div>
                            <h2 id="profile-name" style="margin: 0; font-weight: 900; font-size: 1.5rem;">...</h2>
                            <p id="profile-email" style="color: var(--text-light); margin: 0; font-weight: 500;">...</p>
                        </div>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                        <div class="form-group">
                            <label>USERNAME</label>
                            <input type="text" id="prof-username" class="form-control" readonly>
                        </div>
                        <div class="form-group">
                            <label>ACCOUNT STATUS</label>
                            <input type="text" id="prof-status" class="form-control" value="ACTIVE STUDENT" readonly>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Campus Access -->
            <div id="section-campus" class="dashboard-section animate-fade" style="display: none;">
                <div class="data-card" style="text-align: center; padding: 60px;">
                    <div style="font-size: 4rem; margin-bottom: 24px;">🔒</div>
                    <h3 style="font-weight: 900; color: var(--text-dark); margin-bottom: 16px;">ACCESS RESTRICTED</h3>
                    <p style="color: var(--text-light); max-width: 400px; margin: 0 auto; line-height: 1.6;">Your campus access pass will be generated automatically once your identity verification is approved by the administration.</p>
                </div>
            </div>

            <!-- Support -->
            <div id="section-support" class="dashboard-section animate-fade" style="display: none;">
                <div class="data-card" style="padding: 40px;">
                    <h3 style="font-weight: 900; margin-bottom: 16px;">NEED ASSISTANCE?</h3>
                    <p style="color: var(--text-light); margin-bottom: 32px;">If you have issues with your verification or account, please contact our support team.</p>
                    <div style="display: grid; gap: 16px;">
                        <div style="padding: 24px; background: var(--bg-workspace); border-radius: 8px; border: 1px solid var(--border); display: flex; align-items: center; gap: 20px;">
                            <span style="font-size: 1.8rem;">📧</span>
                            <div>
                                <p style="font-weight: 800; margin: 0; font-size: 0.9rem;">EMAIL SUPPORT</p>
                                <p style="color: var(--text-light); margin-top: 4px; font-size: 0.85rem;">support@sivs.edu.ph</p>
                            </div>
                        </div>
                        <div style="padding: 24px; background: var(--bg-workspace); border-radius: 8px; border: 1px solid var(--border); display: flex; align-items: center; gap: 20px;">
                            <span style="font-size: 1.8rem;">📞</span>
                            <div>
                                <p style="font-weight: 800; margin: 0; font-size: 0.9rem;">CAMPUS HELPLINE</p>
                                <p style="color: var(--text-light); margin-top: 4px; font-size: 0.85rem;">+63 (02) 8888-0000</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="assets/js/main.js?v=1.2"></script>
    <script>
        // Initialize dashboard and update UI for new theme
        window.addEventListener('load', () => {
            loadDashboard();
            const user = JSON.parse(localStorage.getItem('user'));
            if (user) {
                document.getElementById('user-name-display').innerHTML = `
                    ${user.full_name.toUpperCase()} <br>
                    <span style="font-size: 0.6rem; opacity: 0.8;">
                        STUDENT 
                    </span>
                `;

                // Populate profile section
                if (document.getElementById('profile-initials')) {
                    document.getElementById('profile-initials').textContent = user.full_name.charAt(0).toUpperCase();
                    document.getElementById('profile-name').textContent = user.full_name;
                    document.getElementById('profile-email').textContent = user.email;
                    document.getElementById('prof-username').value = user.username;
                }
            }
        });
    </script>
</body>

</html>