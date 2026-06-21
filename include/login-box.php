	<?php
	require_once 'config.php';
	require_once 'functions.php';
	
	// Prefill username from cookie if available
	$username = isset($username) ? $username : '';
	if (empty($username) && isset($_COOKIE['remember_username'])) {
		$username = cleanStr($_COOKIE['remember_username']);
	}
	
	if(isset($_POST['submit'])){
		$username	= cleanStr($_POST['username']);
		$password	= cleanStr($_POST['password']);
	
		$password = salt($password);
	
		$query = "select * FROM admin where username='$username' AND password = '$password'";
		$res = mysqli_query($connection_database, $query);
		
			if(mysqli_num_rows($res) >=1){
				
				while($row = mysqli_fetch_assoc($res)){
					$admin_id = $row['id'];
				}
				$_SESSION['admin_id'] = $admin_id;
				// Handle remember-me cookies for 30 days
				if (!empty($_POST['remember'])) {
					setcookie('remember_username', $username, time() + (30*24*60*60), '/');
					setcookie('remember_me', '1', time() + (30*24*60*60), '/');
				} else {
					setcookie('remember_username', '', time() - 3600, '/');
					setcookie('remember_me', '', time() - 3600, '/');
				}
				location('dashboard.php');
			} 
			else{
				$error[] = "Invalid username or password == info-circle == danger"; 
			}
	}
?>
<style>
:root {
    --page-bg: #c3cbf0;
    --card-bg: rgba(72, 109, 197, 0.92);
    --accent: #38bdf8;
    --accent-dark: #0ea5e9;
    --text-primary: #eef2ff;
    --text-secondary: #94a3b8;
    --border: rgba(148, 163, 184, 0.18);
}

.login-page {
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 32px;
    background: radial-gradient(circle at top left, rgba(56, 189, 248, 0.18), transparent 26%),
                radial-gradient(circle at bottom right, rgba(16, 185, 129, 0.12), transparent 28%),
                linear-gradient(135deg, #020617 0%, #0b1220 100%);
}

.login-card {
    width: 100%;
    max-width: 900px;
    display: grid;
    grid-template-columns: 1.5fr 1.5fr;
    border-radius: 28px;
    overflow: hidden;
    background: var(--card-bg);
    border: 1px solid var(--border);
    box-shadow: 0 24px 70px rgba(0, 0, 0, 0.28);
}

.login-panel {
    padding: 20px 18px;
    background: linear-gradient(180deg, rgba(56, 189, 248, 0.12), rgba(15, 23, 42, 0.84));
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    text-align: center;
    gap: 14px;
}

.login-panel h1 {
    margin: 0;
    font-size: clamp(1.4rem, 2.5vw, 1.8rem);
    line-height: 1.08;
    color: #ffffff;
}

.login-panel p {
    margin: 0;
    max-width: 280px;
    color: rgba(226, 232, 240, 0.84);
    font-size: 0.86rem;
    line-height: 1.5;
}

.login-pill-list {
    display: grid;
    gap: 12px;
}

.login-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 12px;
    border-radius: 14px;
    background: rgba(255, 255, 255, 0.04);
    border: 1px solid rgba(148, 163, 184, 0.12);
    color: var(--text-primary);
    font-size: 0.82rem;
}

.login-pill i {
    color: var(--accent);
}

.login-form-panel {
    padding: 20px 18px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    gap: 12px;
    background: rgba(2, 6, 23, 0.98);
}

.login-form-header {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.login-form-header h2 {
    margin: 0;
    font-size: 1.2rem;
    color: var(--text-primary);
}

.login-form-header p {
    margin: 0;
    color: var(--text-secondary);
    font-size: 0.84rem;
}

.login-form {
    display: grid;
    gap: 12px;
}

.login-field {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 0 14px;
    min-height: 42px;
    border-radius: 16px;
    background: rgba(255, 255, 255, 0.04);
    border: 2px solid rgba(148, 163, 184, 0.14);
    transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
}

.login-field:focus-within {
    border-color: rgba(56, 189, 248, 0.4);
    background: rgba(56, 189, 248, 0.05);
    box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.08);
}

.login-input {
    width: 100%;
    border: none;
    outline: none !important;
    background: transparent;
    color: var(--text-primary);
    padding: 10px 0;
    font-size: 1rem;
    -webkit-appearance: none;
    appearance: none;
}

.login-input:focus,
.login-input:focus-visible,
.login-action-btn:focus,
.login-toggle:focus,
.login-field:focus-within {
    outline: none !important;
    box-shadow: none !important;
}

.login-input::-moz-focus-inner {
    border: 0;
}

.login-field i {
    color: #94a3b8;
    min-width: 18px;
    text-align: center;
    flex-shrink: 0;
}

.login-input::placeholder {
    color: #64748b;
}

.login-actions {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 14px;
}

.login-checkbox {
    display: flex;
    align-items: center;
    gap: 8px;
    color: #cbd5e1;
    font-size: 0.82rem;
    cursor: pointer;
    padding: 4px 0;
    -webkit-user-select: none;
    user-select: none;
}

.login-checkbox input {
    width: 18px;
    height: 18px;
    accent-color: var(--accent);
    cursor: pointer;
}

.login-forgot {
    color: #94a3b8;
    font-size: 0.82rem;
    text-decoration: none;
    transition: all 0.2s ease;
    cursor: pointer;
}

.login-forgot:hover,
.login-forgot:active {
    color: var(--accent);
    text-decoration: underline;
}

.login-action-btn {
    width: 100%;
    border: none;
    border-radius: 18px;
    padding: 12px 14px;
    min-height: 44px;
    background: linear-gradient(135deg, var(--accent), var(--accent-dark));
    color: #ffffff;
    font-size: 0.88rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 12px 22px rgba(56, 189, 248, 0.18);
    transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease;
    -webkit-appearance: none;
    appearance: none;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.login-action-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 18px 32px rgba(56, 189, 248, 0.24);
}

.login-action-btn:active {
    transform: translateY(0px);
    box-shadow: 0 6px 16px rgba(56, 189, 248, 0.18);
}

.login-action-btn:focus {
    outline: 2px solid rgba(56, 189, 248, 0.3);
    outline-offset: 2px;
}

.login-meta {
    margin: 0;
    color: #64748b;
    font-size: 0.82rem;
    text-align: center;
}

.login-toggle {
    background: transparent;
    border: none;
    color: #94a3b8;
    cursor: pointer;
    padding: 4px 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    min-width: 32px;
    min-height: 32px;
    transition: all 0.2s ease;
}

.login-toggle:hover,
.login-toggle:active {
    color: var(--accent);
    background: rgba(56, 189, 248, 0.08);
}

.login-toggle:focus {
    outline: 2px solid rgba(56, 189, 248, 0.3);
    outline-offset: 2px;
}

.login-brand {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 18px;
    width: 100%;
    margin-bottom: 16px;
}

.login-brand-logo {
    width: 100%;
    max-width: 380px;
    height: auto;
    aspect-ratio: 380 / 180;
    border-radius: 12px;
    /* object-fit: contain; */
    background: rgba(255, 255, 255, 0.02);
    border: 1px solid rgba(255, 255, 255, 0.08);
    padding: 2px;
}

.login-brand-title {
    color: #ffffff;
    font-weight: 800;
    font-size: clamp(0.9rem, 2.5vw, 1.1rem);
}

.login-brand-sub {
    color: #94a3b8;
    font-size: clamp(0.8rem, 2vw, 0.95rem);
}

/* Large Desktop (1024px and up) */
@media (max-width: 1024px) {
    .login-card {
        grid-template-columns: 1fr;
    }
    .login-panel,
    .login-form-panel {
        padding: 32px 28px;
    }
}

/* Tablet and smaller screens (768px and below) */
@media (max-width: 768px) {
    .login-page {
        padding: 20px;
        min-height: auto;
        padding-top: 30px;
        padding-bottom: 30px;
    }
    .login-card {
        grid-template-columns: 1fr;
        border-radius: 20px;
    }
    .login-panel,
    .login-form-panel {
        padding: 28px 20px;
    }
    .login-panel {
        display: flex;
        flex-direction: column;
        justify-content: flex-start;
        padding: 24px 20px;
    }
    .login-brand {
        margin-bottom: 12px;
    }
    .login-panel h1 {
        font-size: clamp(1.2rem, 2.2vw, 1.6rem);
    }
    .login-form-header h2 {
        font-size: clamp(1.1rem, 2vw, 1.3rem);
    }
    .login-actions {
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
    }
    .login-pill-list {
        gap: 10px;
    }
    .login-pill {
        padding: 6px 10px;
        font-size: 0.78rem;
    }
}

/* Small mobile devices (480px and below) */
@media (max-width: 480px) {
    .login-page {
        padding: 12px;
        padding-top: 20px;
        padding-bottom: 20px;
    }
    .login-card {
        border-radius: 16px;
        grid-template-columns: 1fr;
    }
    .login-panel,
    .login-form-panel {
        padding: 18px 14px;
    }
    .login-brand {
        margin-bottom: 8px;
        gap: 12px;
    }
    .login-brand-logo {
        max-width: 280px;
    }
    .login-brand-title {
        font-size: clamp(0.8rem, 2.5vw, 1rem);
        text-align: center;
    }
    .login-brand-sub {
        font-size: clamp(0.7rem, 2vw, 0.8rem);
    }
    .login-panel h1 {
        font-size: clamp(1rem, 2.2vw, 1.3rem);
    }
    .login-panel p {
        font-size: 0.8rem;
        max-width: 100%;
    }
    .login-pill {
        padding: 6px 8px;
        font-size: 0.75rem;
    }
    .login-form-header h2 {
        font-size: clamp(1rem, 2vw, 1.1rem);
    }
    .login-form-header p {
        font-size: 0.78rem;
    }
    .login-field {
        min-height: 44px;
        padding: 0 12px;
        gap: 8px;
    }
    .login-input {
        font-size: 16px;
        padding: 10px 0;
    }
    .login-actions {
        gap: 8px;
    }
    .login-checkbox {
        font-size: 0.78rem;
    }
    .login-checkbox input {
        width: 20px;
        height: 20px;
    }
    .login-forgot {
        font-size: 0.78rem;
        text-align: center;
        width: 100%;
    }
    .login-action-btn {
        min-height: 48px;
        font-size: 0.85rem;
        padding: 12px 12px;
    }
    .login-toggle {
        min-width: 36px;
        min-height: 36px;
    }
    .login-meta {
        font-size: 0.75rem;
        padding: 0 4px;
    }
}

/* Extra small devices (360px and below) */
@media (max-width: 360px) {
    .login-page {
        padding: 8px;
        padding-top: 16px;
        padding-bottom: 16px;
    }
    .login-card {
        border-radius: 14px;
    }
    .login-panel,
    .login-form-panel {
        padding: 16px 12px;
    }
    .login-brand-logo {
        max-width: 240px;
    }
    .login-panel {
        gap: 8px;
    }
    .login-brand {
        gap: 10px;
        margin-bottom: 6px;
    }
    .login-panel h1 {
        font-size: 1.1rem;
    }
    .login-form-header h2 {
        font-size: 1rem;
    }
    .login-action-btn {
        min-height: 46px;
        font-size: 0.8rem;
        padding: 10px 10px;
    }
}

/* Landscape mode adjustments */
@media (max-height: 500px) {
    .login-page {
        min-height: auto;
        padding-top: 10px;
        padding-bottom: 10px;
    }
    .login-panel,
    .login-form-panel {
        padding: 15px 12px;
    }
    .login-brand {
        margin-bottom: 6px;
        gap: 10px;
    }
    .login-brand-logo {
        max-width: 200px;
    }
}
</style>

<div class="login-page">
    <div class="login-card">
        <div class="login-panel">
            <div class="login-brand">
                <img src="images/logo2.png" alt="Brand logo" class="login-brand-logo">
                <div class="login-brand-title">Hakeem Sarfraz Ahmad Faisal</div>
                <div class="login-brand-sub mb-0">Patient management System</div>
            </div>

            <h1>Sign in to your App</h1>
            <p>Welcome back! Enter your admin credentials.</p>

            <div class="login-pill-list">
                <div class="login-pill"><i class="fa fa-check"></i> Secure access</div>
                <!-- <div class="login-pill"><i class="fa fa-check"></i> Fast dashboard login</div> -->
                <div class="login-pill"><i class="fa fa-check"></i> Mobile friendly</div>
            </div>
        </div>

        <div class="login-form-panel">
            <div class="login-form-header">
                <h2>Admin login</h2>
                <p>Enter your username and password to continue.</p>
            </div>

            <form method="post" action="" class="login-form" autocomplete="on">
                <label class="login-field">
                    <i class="fa fa-user"></i>
                    <input type="text" name="username" required value="<?php echo $username;?>" placeholder="Username" class="login-input" autofocus>
                </label>

                <label class="login-field">
                    <i class="fa fa-lock"></i>
                    <input type="password" name="password" required placeholder="Password" class="login-input" id="authPassword">
                    <button type="button" class="login-toggle" id="authToggle"><i class="fa fa-eye"></i></button>
                </label>

                <div class="login-actions mb-4">
                    <label class="login-checkbox"><input type="checkbox" name="remember" value="1" <?php echo (!empty($_COOKIE['remember_me']) ? 'checked' : ''); ?>> Remember me</label>
                    <span class="login-forgot">Need help? Contact admin</span>
                </div>

                <button type="submit" name="submit" class="login-action-btn">Login</button>
            </form>

            <p class="login-meta">Admin access only. Keep your password secure.</p>
        </div>
    </div>
</div>

<script>
// Toggle password visibility
$('#authToggle').on('click', function(){
	var $pwd = $('#authPassword');
	var $ico = $(this).find('i');
	if($pwd.attr('type') === 'password'){
		$pwd.attr('type','text');
		$ico.attr('class','fa fa-eye-slash');
	}else{
		$pwd.attr('type','password');
		$ico.attr('class','fa fa-eye');
	}
});
</script>

