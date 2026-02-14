const API_URL = "http://localhost/IVS/api";

// Utils
function showAlert(message, type = 'error', containerId = 'alert-box') {
    const alert = document.getElementById(containerId);
    if (!alert) return;

    alert.textContent = message;
    alert.className = `alert alert-${type}`;
    alert.style.display = 'block';

    setTimeout(() => {
        alert.style.display = 'none';
        alert.className = 'alert';
    }, 5000);
}

function togglePassword(inputId, toggleEl) {
    const input = document.getElementById(inputId);
    const isVisible = input.type === "text";

    if (isVisible) {
        input.type = "password";
        toggleEl.innerHTML = `<svg viewBox="0 0 24 24"><path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/></svg>`;
    } else {
        input.type = "text";
        toggleEl.innerHTML = `<svg viewBox="0 0 24 24"><path d="M12 7c2.76 0 5 2.24 5 5 0 .65-.13 1.26-.36 1.82l2.92 2.92c1.51-1.26 2.7-2.89 3.44-4.74-1.73-4.39-6-7.5-11-7.5-1.4 0-2.74.25-3.98.7l2.16 2.16C10.74 7.13 11.35 7 12 7zM2 4.27l2.28 2.28.46.46C3.08 8.3 1.78 10.02 1 12c1.73 4.39 6 7.5 11 7.5 1.55 0 3.03-.3 4.38-.84l.42.42L19.73 22 21 20.73 3.27 3 2 4.27zM7.53 9.8l1.55 1.55c-.05.21-.08.43-.08.65 0 1.66 1.34 3 3 3 .22 0 .44-.03.65-.08l1.55 1.55c-.67.33-1.41.53-2.2.53-2.76 0-5-2.24-5-5 0-.79.2-1.53.53-2.2zm4.31-.78l3.15 3.15.02-.16c0-1.66-1.34-3-3-3l-.17.01z"/></svg>`;
    }
}


async function postData(url, data) {
    const response = await fetch(url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(data)
    });

    const text = await response.text();
    try {
        return JSON.parse(text);
    } catch (e) {
        console.error("Server response was not JSON:", text);
        throw new Error("Server Error: " + text.substring(0, 100)); // Show start of error
    }
}

async function getData(url) {
    const response = await fetch(url);
    const text = await response.text();
    try {
        return JSON.parse(text);
    } catch (e) {
        console.error("Server response was not JSON:", text);
        return { status: "error", message: "Server Error" };
    }
}

// Auth Handlers
async function handleRegister(e) {
    e.preventDefault();
    const btn = e.target.querySelector('button');
    const originalText = btn.textContent;
    btn.textContent = 'CREATING ACCOUNT...';
    btn.disabled = true;

    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    if (password !== confirmPassword) {
        showAlert('Passwords do not match.', 'error');
        btn.textContent = originalText;
        btn.disabled = false;
        return;
    }

    const data = {
        username: document.getElementById('username').value,
        email: document.getElementById('email').value,
        password: password,
        full_name: document.getElementById('full_name').value,
        role: document.getElementById('role').value,
        student_id: document.getElementById('student_id').value,
        department: document.getElementById('department').value
    };


    try {
        const result = await postData(`${API_URL}/register.php`, data);
        if (result.status === 'success') {
            showAlert('Registration successful! Redirecting...', 'success');
            setTimeout(() => window.location.href = 'login.php', 1500);
        } else {
            showAlert(result.message, 'error');
        }
    } catch (error) {
        showAlert('An error occurred. Please try again.', 'error');
        console.error(error);
    } finally {
        btn.textContent = originalText;
        btn.disabled = false;
    }
}

async function handleLogin(e) {
    e.preventDefault();
    const btn = e.target.querySelector('button');
    const originalText = btn.textContent;
    btn.textContent = 'ACCESSING...';
    btn.disabled = true;

    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;

    if (password !== confirmPassword) {
        showAlert('Verification password does not match.', 'error');
        btn.textContent = originalText;
        btn.disabled = false;
        return;
    }

    const data = {
        username: document.getElementById('username').value,
        password: password
    };


    try {
        const result = await postData(`${API_URL}/login.php`, data);
        if (result.status === 'success') {
            // Save user info to local storage for convenience
            localStorage.setItem('user', JSON.stringify(result.user));
            showAlert('Login successful!', 'success');

            if (result.user.role === 'admin') {
                window.location.href = 'admin.php';
            } else {
                window.location.href = 'dashboard.php';
            }
        } else {
            showAlert(result.message, 'error');
        }
    } catch (error) {
        console.error(error);
        showAlert(error.message, 'error');
    } finally {
        btn.textContent = originalText;
        btn.disabled = false;
    }
}

async function handleVerification(e) {
    e.preventDefault();
    const btn = e.target.querySelector('button');
    btn.textContent = 'PROCESSING...';
    btn.disabled = true;

    // Retrieve user id from localStorage or session check via earlier status call
    const user = JSON.parse(localStorage.getItem('user'));

    // Convert file to base64
    const fileInput = document.getElementById('document');
    const file = fileInput.files[0];
    const reader = new FileReader();

    reader.onload = async function () {
        const base64Data = reader.result;

        const data = {
            user_id: user ? user.id : null,
            document_type: document.getElementById('doc_type').value,
            notes: document.getElementById('notes').value,
            document_data: base64Data
        };

        try {
            const result = await postData(`${API_URL}/verify.php`, data);
            if (result.status === 'success') {
                showAlert('Verification submitted successfully!', 'success');
                setTimeout(() => window.location.reload(), 1500);
            } else {
                showAlert(result.message, 'error');
            }
        } catch (error) {
            showAlert('Submission failed.', 'error');
        } finally {
            btn.textContent = 'SUBMIT FOR REVIEW';
            btn.disabled = false;
        }
    };

    if (file) {
        reader.readAsDataURL(file);
    } else {
        showAlert("Please select a file", 'error');
        btn.disabled = false;
    }
}

async function handleLogout() {
    await fetch(`${API_URL}/logout.php`);
    localStorage.removeItem('user');
    window.location.href = 'login.php';
}

// Load status
async function loadDashboard() {
    const user = JSON.parse(localStorage.getItem('user'));
    if (!user) {
        window.location.href = 'login.php';
        return;
    }

    document.getElementById('user-name-display').textContent = user.full_name;

    try {
        const result = await getData(`${API_URL}/status.php?user_id=${user.id}`);
        const content = document.getElementById('verification-content');

        if (result.data) {
            const statusClass = `status-${result.data.status}`;
            content.innerHTML = `
                <div style="border: 2px solid var(--border); padding: 40px; text-align: center; background: var(--bg-light);">
                    <h3 style="font-weight: 900; color: var(--primary); margin-bottom: 20px;">CURRENT STATUS</h3>
                    <div style="margin-bottom: 20px;">
                        <span class="status-badge ${statusClass}" style="font-size: 1.5rem; padding: 15px 30px;">
                            ${result.data.status.toUpperCase()}
                        </span>
                    </div>
                    <p style="font-weight: 700;">SUBMITTED ON: ${new Date(result.data.created_at).toLocaleDateString()}</p>
                    <p style="color: var(--text-light);">DOCUMENT TYPE: ${result.data.document_type.toUpperCase()}</p>
                </div>
            `;
        } else {
            // Show form
            document.getElementById('verification-form-container').style.display = 'block';
        }
    } catch (e) {
        console.error(e);
    }
}
