<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration | IVS</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;900&display=swap" rel="stylesheet">
</head>

<body>
    <div class="auth-wrapper">
        <div class="auth-side-image animate-fade">
            <a href="index.php"
                style="color: white; text-decoration: none; font-weight: 900; margin-bottom: 2rem; display: block;">IVS.SYSTEM</a>
            <h1>SECURE<br>ENROLLMENT</h1>
            <p>Register your account today to begin the secure identity verification process. Join thousands of verified
                users globally.</p>
        </div>
        <div class="auth-side-form animate-slide-right">
            <div class="auth-form-container">
                <h2 style="font-weight: 900; font-size: 2rem; margin-bottom: 0.5rem; color: var(--primary);">REGISTER
                </h2>
                <p style="color: var(--text-light); margin-bottom: 2rem;">Create your secure profile to continue.</p>

                <div id="alert-box" class="alert" style="display: none;"></div>

                <form onsubmit="handleRegister(event)">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" id="full_name" class="form-control" placeholder="Enter Full Name" required>
                    </div>

                    <div class="form-group">
                        <label>Role</label>
                        <select id="role" class="form-control" onchange="toggleRoleFields()" required>
                            <option value="student">Student</option>
                            <option value="teacher">Teacher</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>

                    <div class="form-group" id="student_id_group">
                        <label>Student ID</label>
                        <input type="text" id="student_id" class="form-control" placeholder="Enter Student ID">
                    </div>

                    <div class="form-group" id="department_group" style="display: none;">
                        <label>Department</label>
                        <input type="text" id="department" class="form-control"
                            placeholder="Enter Department (e.g. Science)">
                    </div>

                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" id="username" class="form-control" placeholder="Choose Username" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" id="email" class="form-control" placeholder="Enter Email" required>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <div class="password-container">
                            <input type="password" id="password" class="form-control" placeholder="••••••••" required>
                            <span class="toggle-password" onclick="togglePassword('password', this)">
                                <svg viewBox="0 0 24 24">
                                    <path
                                        d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <div class="password-container">
                            <input type="password" id="confirm_password" class="form-control" placeholder="••••••••"
                                required>
                            <span class="toggle-password" onclick="togglePassword('confirm_password', this)">
                                <svg viewBox="0 0 24 24">
                                    <path
                                        d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z" />
                                </svg>
                            </span>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">CREATE ACCOUNT</button>
                </form>

                <script>
                    function toggleRoleFields() {
                        const role = document.getElementById('role').value;
                        const studentGroup = document.getElementById('student_id_group');
                        const deptGroup = document.getElementById('department_group');

                        studentGroup.style.display = 'none';
                        deptGroup.style.display = 'none';

                        if (role === 'student') {
                            studentGroup.style.display = 'block';
                        } else if (role === 'teacher') {
                            deptGroup.style.display = 'block';
                        }
                    }
                </script>

                <p style="margin-top: 2rem; font-weight: 700; font-size: 0.9rem;">
                    ALREADY VERIFIED? <a href="login.php" style="color: var(--accent); text-decoration: none;">LOGIN
                        HERE</a>
                </p>
            </div>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>

</html>