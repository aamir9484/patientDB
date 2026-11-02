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
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* Login page — scoped, does not leak into the app shell */
body:has(.login-page) {
	margin: 0;
	overflow-x: hidden;
	background: #e8eef5;
}

body:has(.login-page) .mirror {
	display: none !important;
}

body:has(.login-page) .notification {
	position: fixed;
	top: 1rem;
	right: 1rem;
	left: 1rem;
	z-index: 10000;
	pointer-events: none;
}

body:has(.login-page) .notification .alert {
	pointer-events: auto;
	max-width: 420px;
	margin-left: auto;
}

.login-page {
	--lp-ink: #0f2744;
	--lp-muted: #5b6b7c;
	--lp-line: #d5dee8;
	--lp-surface: #ffffff;
	--lp-accent: #0d9488;
	--lp-accent-deep: #0f766e;
	--lp-soft: #ecf7f5;
	--lp-font: "Outfit", "Segoe UI", sans-serif;
	--lp-display: "Fraunces", Georgia, serif;
	--lp-pad: clamp(1.25rem, 3.5vw, 2.75rem);
	--lp-radius: 22px;

	min-height: 100vh;
	min-height: 100dvh;
	display: grid;
	place-items: center;
	padding: clamp(1rem, 3vw, 2rem);
	font-family: var(--lp-font);
	color: var(--lp-ink);
	background:
		radial-gradient(ellipse 70% 55% at 12% 18%, rgba(13, 148, 136, 0.16), transparent 55%),
		radial-gradient(ellipse 55% 45% at 88% 82%, rgba(15, 39, 68, 0.10), transparent 50%),
		linear-gradient(160deg, #f4f7fb 0%, #e7eef6 48%, #dfe9f2 100%);
	position: relative;
	isolation: isolate;
}

.login-page::before {
	content: "";
	position: absolute;
	inset: 0;
	z-index: -1;
	opacity: 0.35;
	background-image:
		linear-gradient(rgba(15, 39, 68, 0.03) 1px, transparent 1px),
		linear-gradient(90deg, rgba(15, 39, 68, 0.03) 1px, transparent 1px);
	background-size: 28px 28px;
	mask-image: radial-gradient(ellipse 75% 70% at 50% 50%, #000 40%, transparent 100%);
	-webkit-mask-image: radial-gradient(ellipse 75% 70% at 50% 50%, #000 40%, transparent 100%);
	pointer-events: none;
}

.login-shell {
	width: min(920px, 100%);
	display: grid;
	grid-template-columns: 1fr 1fr;
	background: var(--lp-surface);
	border: 1px solid rgba(15, 39, 68, 0.08);
	border-radius: var(--lp-radius);
	box-shadow: 0 18px 50px rgba(15, 39, 68, 0.10);
	overflow: hidden;
	animation: loginRise 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
}

@keyframes loginRise {
	from { opacity: 0; transform: translateY(16px); }
	to   { opacity: 1; transform: translateY(0); }
}

.login-brand,
.login-form-side {
	padding: var(--lp-pad);
	min-height: 0;
}

.login-brand {
	display: flex;
	flex-direction: column;
	justify-content: space-between;
	gap: 1.75rem;
	background:
		linear-gradient(165deg, rgba(255,255,255,0.18) 0%, transparent 42%),
		linear-gradient(145deg, #0f2744 0%, #163a5c 55%, #0d9488 140%);
	color: #f8fafc;
	position: relative;
}

.login-brand::after {
	content: "";
	position: absolute;
	inset: auto -20% -30% auto;
	width: 220px;
	height: 220px;
	border-radius: 50%;
	background: rgba(255, 255, 255, 0.06);
	pointer-events: none;
}

.login-brand-top {
	display: flex;
	flex-direction: column;
	gap: 1.35rem;
	position: relative;
	z-index: 1;
}

.login-logo {
	width: min(100%, 280px);
	height: auto;
	display: block;
	border-radius: 12px;
	background: rgba(255, 255, 255, 0.96);
	padding: 8px 10px;
	box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
	animation: loginFade 0.7s ease 0.12s both;
}

@keyframes loginFade {
	from { opacity: 0; transform: translateY(8px); }
	to   { opacity: 1; transform: translateY(0); }
}

.login-brand-name {
	margin: 0;
	font-family: var(--lp-display);
	font-size: clamp(1.65rem, 2.6vw, 2.15rem);
	font-weight: 700;
	line-height: 1.2;
	letter-spacing: -0.02em;
	color: #ffffff;
	animation: loginFade 0.7s ease 0.2s both;
}

.login-brand-tag {
	margin: 0.35rem 0 0;
	font-size: 0.95rem;
	font-weight: 500;
	color: rgba(226, 232, 240, 0.82);
	letter-spacing: 0.02em;
	animation: loginFade 0.7s ease 0.28s both;
}

.login-brand-foot {
	position: relative;
	z-index: 1;
	margin: 0;
	font-size: 0.88rem;
	line-height: 1.55;
	color: rgba(226, 232, 240, 0.78);
	max-width: 28ch;
	animation: loginFade 0.7s ease 0.36s both;
}

.login-form-side {
	display: flex;
	flex-direction: column;
	justify-content: center;
	gap: 1.5rem;
	background: var(--lp-surface);
	animation: loginFade 0.7s ease 0.22s both;
}

.login-form-intro h2 {
	margin: 0;
	font-family: var(--lp-display);
	font-size: clamp(1.35rem, 2.2vw, 1.7rem);
	font-weight: 700;
	color: var(--lp-ink);
	letter-spacing: -0.02em;
}

.login-form-intro p {
	margin: 0.4rem 0 0;
	font-size: 0.95rem;
	color: var(--lp-muted);
	line-height: 1.5;
}

.login-form {
	display: grid;
	gap: 1rem;
}

.login-label {
	display: grid;
	gap: 0.4rem;
}

.login-label span {
	font-size: 0.8rem;
	font-weight: 600;
	color: var(--lp-muted);
	letter-spacing: 0.02em;
}

.login-field {
	display: flex;
	align-items: center;
	gap: 0.65rem;
	min-height: 48px;
	padding: 0 0.9rem;
	border: 1.5px solid var(--lp-line);
	border-radius: 12px;
	background: #f8fafc;
	transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
}

.login-field:focus-within {
	border-color: var(--lp-accent);
	background: #fff;
	box-shadow: 0 0 0 3px rgba(13, 148, 136, 0.14);
}

.login-field > i {
	color: #7b8a9a;
	width: 1.1rem;
	text-align: center;
	flex-shrink: 0;
}

.login-field:focus-within > i {
	color: var(--lp-accent);
}

.login-input {
	flex: 1;
	width: 100%;
	min-width: 0;
	border: 0;
	outline: none !important;
	background: transparent;
	color: var(--lp-ink);
	font-family: inherit;
	font-size: 1rem;
	padding: 0.7rem 0;
	-webkit-appearance: none;
	appearance: none;
	box-shadow: none !important;
}

.login-input::placeholder {
	color: #94a3b4;
}

.login-toggle {
	border: 0;
	background: transparent;
	color: #7b8a9a;
	cursor: pointer;
	width: 36px;
	height: 36px;
	display: inline-flex;
	align-items: center;
	justify-content: center;
	border-radius: 8px;
	flex-shrink: 0;
	transition: color 0.15s ease, background-color 0.15s ease;
}

.login-toggle:hover,
.login-toggle:focus-visible {
	color: var(--lp-accent);
	background: var(--lp-soft);
	outline: none;
}

.login-row {
	display: flex;
	align-items: center;
	justify-content: space-between;
	gap: 0.75rem;
	flex-wrap: wrap;
	min-height: 28px;
}

.login-check {
	display: inline-flex;
	align-items: center;
	gap: 0.5rem;
	font-size: 0.88rem;
	color: var(--lp-muted);
	cursor: pointer;
	user-select: none;
	-webkit-user-select: none;
}

.login-check input {
	width: 16px;
	height: 16px;
	accent-color: var(--lp-accent);
	cursor: pointer;
}

.login-help {
	font-size: 0.88rem;
	color: var(--lp-muted);
}

.login-submit {
	width: 100%;
	min-height: 50px;
	margin-top: 0.25rem;
	border: 0;
	border-radius: 12px;
	padding: 0.85rem 1rem;
	background: linear-gradient(135deg, var(--lp-accent) 0%, var(--lp-accent-deep) 100%);
	color: #fff;
	font-family: inherit;
	font-size: 0.98rem;
	font-weight: 700;
	letter-spacing: 0.02em;
	cursor: pointer;
	box-shadow: 0 10px 22px rgba(13, 148, 136, 0.22);
	transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
	-webkit-appearance: none;
	appearance: none;
}

.login-submit:hover {
	transform: translateY(-1px);
	box-shadow: 0 14px 28px rgba(13, 148, 136, 0.28);
	filter: brightness(1.03);
}

.login-submit:active {
	transform: translateY(0);
	box-shadow: 0 6px 14px rgba(13, 148, 136, 0.2);
}

.login-submit:focus-visible {
	outline: 2px solid var(--lp-accent);
	outline-offset: 3px;
}

.login-note {
	margin: 0;
	text-align: center;
	font-size: 0.8rem;
	color: #8a97a6;
}

@media (max-width: 860px) {
	.login-shell {
		grid-template-columns: 1fr;
		width: min(440px, 100%);
	}

	.login-brand {
		gap: 1.1rem;
		padding-bottom: calc(var(--lp-pad) * 0.85);
	}

	.login-brand-name {
		font-size: clamp(1.4rem, 5.5vw, 1.75rem);
	}

	.login-brand-foot {
		max-width: none;
	}

	.login-logo {
		width: min(100%, 220px);
	}
}

@media (max-width: 480px) {
	.login-page {
		padding: 0.75rem;
		align-items: stretch;
	}

	.login-shell {
		width: 100%;
		border-radius: 18px;
		min-height: calc(100dvh - 1.5rem);
		grid-template-rows: auto 1fr;
	}

	.login-brand,
	.login-form-side {
		padding: 1.25rem;
	}

	.login-form-side {
		justify-content: flex-start;
		padding-top: 1.5rem;
	}

	.login-input {
		font-size: 16px; /* prevent iOS zoom */
	}

	.login-row {
		flex-direction: column;
		align-items: flex-start;
	}
}

@media (max-height: 560px) and (min-width: 861px) {
	.login-page {
		place-items: start center;
		padding-top: 1rem;
		padding-bottom: 1rem;
	}

	.login-brand,
	.login-form-side {
		padding: 1.25rem 1.5rem;
	}

	.login-logo {
		max-width: 200px;
	}
}

@media (prefers-reduced-motion: reduce) {
	.login-shell,
	.login-logo,
	.login-brand-name,
	.login-brand-tag,
	.login-brand-foot,
	.login-form-side {
		animation: none !important;
	}
}
</style>

<div class="login-page">
	<div class="login-shell">
		<aside class="login-brand" aria-label="Brand">
			<div class="login-brand-top">
				<img src="images/logo2.png" alt="Clinic logo" class="login-logo" width="280" height="132">
				<div>
					<h1 class="login-brand-name">Hakeem Sarfraz Ahmad Faisal</h1>
					<p class="login-brand-tag">Patient Management System</p>
				</div>
			</div>
			<p class="login-brand-foot">Secure clinic access for patient records, visits, and daily care workflows.</p>
		</aside>

		<section class="login-form-side" aria-label="Sign in">
			<div class="login-form-intro">
				<h2>Welcome back</h2>
				<p>Sign in with your admin credentials to continue.</p>
			</div>

			<form method="post" action="" class="login-form" autocomplete="on">
				<label class="login-label">
					<span>Username</span>
					<div class="login-field">
						<i class="fa fa-user" aria-hidden="true"></i>
						<input
							type="text"
							name="username"
							required
							value="<?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>"
							placeholder="Enter username"
							class="login-input"
							autofocus
							autocomplete="username"
						>
					</div>
				</label>

				<label class="login-label">
					<span>Password</span>
					<div class="login-field">
						<i class="fa fa-lock" aria-hidden="true"></i>
						<input
							type="password"
							name="password"
							required
							placeholder="Enter password"
							class="login-input"
							id="authPassword"
							autocomplete="current-password"
						>
						<button type="button" class="login-toggle" id="authToggle" aria-label="Show password">
							<i class="fa fa-eye" aria-hidden="true"></i>
						</button>
					</div>
				</label>

				<div class="login-row">
					<label class="login-check">
						<input type="checkbox" name="remember" value="1" <?php echo (!empty($_COOKIE['remember_me']) ? 'checked' : ''); ?>>
						Remember me
					</label>
					<span class="login-help">Need help? Contact admin</span>
				</div>

				<button type="submit" name="submit" class="login-submit">Sign in</button>
			</form>

			<p class="login-note">Admin access only. Keep your password secure.</p>
		</section>
	</div>
</div>

<script>
(function () {
	var toggle = document.getElementById('authToggle');
	var pwd = document.getElementById('authPassword');
	if (!toggle || !pwd) return;
	toggle.addEventListener('click', function () {
		var show = pwd.getAttribute('type') === 'password';
		pwd.setAttribute('type', show ? 'text' : 'password');
		toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
		var ico = toggle.querySelector('i');
		if (ico) ico.className = show ? 'fa fa-eye-slash' : 'fa fa-eye';
	});
})();
</script>
