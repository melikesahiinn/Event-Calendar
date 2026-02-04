<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enter ChronoSphere</title>
    <link rel="stylesheet" href="style.css">
</head>
<body style="display: flex; justify-content: center; align-items: center;">

    <div class="glass-panel animate-float" style="padding: 3rem; width: 100%; max-width: 400px; text-align: center;">
        <h1 style="font-family: var(--font-heading); font-size: 2.5rem; margin-bottom: 0.5rem;" class="neon-text-blue">ChronoSphere</h1>
        <p style="color: var(--text-muted); margin-bottom: 2rem;">Bend time to your will.</p>

        <form id="loginForm" onsubmit="handleLogin(event)">
            <input type="hidden" name="action" value="login">
            
            <div style="margin-bottom: 1.5rem; text-align: left;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--neon-blue); font-size: 0.9rem;">IDENTIFIER</label>
                <input type="text" name="username" placeholder="Username" required>
            </div>

            <div style="margin-bottom: 2rem; text-align: left;">
                <label style="display: block; margin-bottom: 0.5rem; color: var(--neon-blue); font-size: 0.9rem;">ACCESS CODE</label>
                <input type="password" name="password" placeholder="Password" required>
            </div>

            <button type="submit" class="btn-neon" style="width: 100%;">
                Initialize Session
            </button>
        </form>

        <p id="errorMsg" style="margin-top: 1.5rem; color: var(--neon-red); display: none;"></p>

        <div style="margin-top: 2rem; font-size: 0.9rem; color: var(--text-muted);">
            New to the timeline? <a href="signup.php" style="color: var(--neon-purple); text-decoration: none;">Register Signal</a>
        </div>
    </div>

    <script>
        async function handleLogin(e) {
            e.preventDefault();
            const form = e.target;
            const btn = form.querySelector('button');
            const errorMsg = document.getElementById('errorMsg');
            
            btn.innerHTML = 'AUTHENTICATING...';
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
                    btn.innerHTML = 'ACCESS GRANTED';
                    window.location.href = data.redirect;
                } else {
                    btn.innerHTML = 'INITIALIZE SESSION';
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
