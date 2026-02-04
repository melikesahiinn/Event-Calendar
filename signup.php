<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Join ChronoSphere</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="display: flex; justify-content: center; align-items: center;">

    <div class="glass-panel animate-float" style="padding: 3rem; width: 100%; max-width: 400px; text-align: center;">
        <h1 style="font-family: var(--font-heading); font-size: 2.5rem; margin-bottom: 0.5rem;" class="neon-text-purple">Join The Grid</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Create your temporal signature.</p>

        <form id="signupForm" onsubmit="handleSignup(event)">
            <input type="hidden" name="action" value="signup">
            
            <div style="margin-bottom: 1.5rem; text-align: left;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--neon-purple); font-size: 0.9rem;">USERNAME</label>
                <input type="text" name="username" placeholder="Choose a handle" required>
            </div>

            <div style="margin-bottom: 1.5rem; text-align: left;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--neon-purple); font-size: 0.9rem;">PASSWORD</label>
                <input type="password" name="password" placeholder="Secure code" required>
            </div>

            <div style="margin-bottom: 2rem; text-align: left;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--neon-purple); font-size: 0.9rem;">CONFIRM</label>
                <input type="password" name="confirm_password" placeholder="Repeat code" required>
            </div>

            <button type="submit" class="btn-neon secondary" style="width: 100%;">
                Establish Link
            </button>
        </form>

        <p id="errorMsg" style="margin-top: 1.5rem; color: var(--neon-red); display: none;"></p>

        <div style="margin-top: 2rem; font-size: 0.9rem; color: var(--text-muted);">
            Already have a signature? <a href="login.php" style="color: var(--neon-blue); text-decoration: none;">Login</a>
        </div>
    </div>

    <script>
        async function handleSignup(e) {
            e.preventDefault();
            const form = e.target;
            const btn = form.querySelector('button');
            const errorMsg = document.getElementById('errorMsg');
            
            btn.innerHTML = 'PROCESSING...';
            btn.style.opacity = '0.7';
            errorMsg.style.display = 'none';

            const formData = new FormData(form);

            try {
                const res = await fetch('auth_action.php', {
                    method: 'POST',
                    body: formData
                });
                const data = await res.json();

                if (data.success) {
                    btn.innerHTML = 'LINK ESTABLISHED';
                    window.location.href = data.redirect;
                } else {
                    btn.innerHTML = 'ESTABLISH LINK';
                    btn.style.opacity = '1';
                    errorMsg.textContent = 'ERROR: ' + data.message;
                    errorMsg.style.display = 'block';
                    form.parentElement.classList.add('animate-shake');
                    setTimeout(() => form.parentElement.classList.remove('animate-shake'), 300);
                }
            } catch (err) {
                console.error(err);
                btn.innerHTML = 'SYSTEM FAILURE';
            }
        }
    </script>
</body>
</html>
