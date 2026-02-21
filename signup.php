<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
<title>NeoSure — ANC Risk Intelligence</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet"/>
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --peach: #F9EDE4;
  --peach-mid: #F0D9C8;
  --terracotta: #C4612A;
  --terracotta-dark: #A04E20;
  --gold: #C8960C;
  --cream: #FDF6F0;
  --brown-deep: #3B1F0E;
  --text-muted: #8B6F5E;
  --border: rgba(196,97,42,.18);
  --white: #FFFFFF;
}

html, body {
  min-height: 100%;
  font-family: 'DM Sans', sans-serif;
  background: var(--peach);
  color: var(--brown-deep);
}

/* ── Background dotted pattern (matches Sophia site) ── */
.bg-dots {
  position: fixed; inset: 0; z-index: 0; pointer-events: none;
  background-image: radial-gradient(circle, rgba(196,97,42,.15) 1.5px, transparent 1.5px);
  background-size: 22px 22px;
  mask-image: radial-gradient(ellipse 55% 55% at 10% 50%, black 30%, transparent 75%),
              radial-gradient(ellipse 50% 50% at 92% 30%, black 20%, transparent 70%);
  mask-composite: add;
  -webkit-mask-image: radial-gradient(ellipse 55% 55% at 10% 50%, black 30%, transparent 75%),
              radial-gradient(ellipse 50% 50% at 92% 30%, black 20%, transparent 70%);
}
.bg-overlay {
  position: fixed; inset: 0; z-index: 0;
  background:
    radial-gradient(ellipse 60% 50% at 8% 45%, rgba(240,217,200,.6) 0%, transparent 55%),
    radial-gradient(ellipse 50% 45% at 95% 25%, rgba(240,217,200,.5) 0%, transparent 55%);
}

/* ── Page layout ── */
.page {
  position: relative; z-index: 1;
  min-height: 100vh;
  display: flex; flex-direction: column;
}

/* ── Navbar ── */
nav {
  display: flex; align-items: center; justify-content: space-between;
  padding: 18px 48px;
  background: rgba(249,237,228,.85);
  backdrop-filter: blur(10px);
  border-bottom: 1px solid var(--border);
}
.nav-logo { display: flex; align-items: center; gap: 10px; text-decoration: none; }
.nav-logo-icon {
  width: 38px; height: 38px;
  background: var(--gold);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: 1.1rem;
}
.nav-logo-text {
  display: flex; flex-direction: column;
  font-family: 'Playfair Display', serif;
  font-size: 1.25rem; color: var(--brown-deep);
  line-height: 1.1;
}
.nav-logo-sub { font-family: 'DM Sans', sans-serif; font-size: .58rem; color: var(--text-muted); letter-spacing: .14em; text-transform: uppercase; font-weight: 500; }
.nav-links { display: flex; align-items: center; gap: 28px; }
.nav-links a { text-decoration: none; font-size: .85rem; font-weight: 500; color: var(--brown-deep); transition: color .2s; }
.nav-links a:hover { color: var(--terracotta); }
.nav-cta {
  background: var(--terracotta); color: white;
  padding: 10px 22px; border-radius: 100px;
  font-size: .82rem; font-weight: 600; text-decoration: none;
  transition: all .2s; letter-spacing: .02em;
}
.nav-cta:hover { background: var(--terracotta-dark); transform: translateY(-1px); }

/* ── Tab switcher ── */
.auth-wrapper {
  flex: 1; display: flex; align-items: center; justify-content: center;
  padding: 48px 16px;
}

.auth-container {
  width: 100%; max-width: 480px;
  animation: fadeUp .55s ease both;
}

.auth-header { text-align: center; margin-bottom: 32px; }
.auth-eyebrow {
  font-size: .72rem; font-weight: 600; letter-spacing: .14em; text-transform: uppercase;
  color: var(--terracotta); margin-bottom: 10px;
}
.auth-title {
  font-family: 'Playfair Display', serif;
  font-size: 2.1rem; color: var(--brown-deep); line-height: 1.2; margin-bottom: 8px;
}
.auth-sub { font-size: .9rem; color: var(--text-muted); line-height: 1.6; }

/* Tab pills */
.tab-pills {
  display: flex; background: var(--peach-mid); border-radius: 100px;
  padding: 4px; margin-bottom: 32px; gap: 4px;
}
.tab-pill {
  flex: 1; padding: 10px; border-radius: 100px; border: none;
  font-family: 'DM Sans', sans-serif; font-size: .88rem; font-weight: 600;
  cursor: pointer; transition: all .25s; color: var(--text-muted); background: transparent;
}
.tab-pill.active { background: var(--terracotta); color: white; box-shadow: 0 4px 12px rgba(196,97,42,.35); }

/* Card */
.auth-card {
  background: var(--cream);
  border: 1px solid rgba(196,97,42,.12);
  border-radius: 24px;
  padding: 36px 40px;
  box-shadow: 0 12px 48px rgba(59,31,14,.1), 0 2px 8px rgba(59,31,14,.05);
}

/* Form sections */
.form-section { display: none; }
.form-section.active { display: block; animation: fadeIn .3s ease; }

/* Fields */
.field { margin-bottom: 18px; }
.field label {
  display: block; font-size: .78rem; font-weight: 600; color: var(--brown-deep);
  margin-bottom: 6px; letter-spacing: .03em; text-transform: uppercase;
}
.field input, .field select {
  width: 100%; padding: 13px 16px;
  border: 1.5px solid rgba(196,97,42,.2);
  border-radius: 12px;
  font-family: 'DM Sans', sans-serif; font-size: .95rem;
  color: var(--brown-deep); background: white;
  transition: all .2s; outline: none;
}
.field input::placeholder { color: #C4A898; }
.field input:focus, .field select:focus {
  border-color: var(--terracotta);
  box-shadow: 0 0 0 3px rgba(196,97,42,.12);
}
.field input.error { border-color: #E53935; background: #FFF5F5; }
.field-error { font-size: .73rem; color: #C62828; margin-top: 4px; display: none; }
.field-error.show { display: block; }

/* Two column */
.field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }

/* Password wrapper */
.pwd-wrap { position: relative; }
.pwd-wrap input { padding-right: 44px; }
.pwd-toggle {
  position: absolute; right: 14px; top: 50%; transform: translateY(-50%);
  background: none; border: none; cursor: pointer; color: var(--text-muted);
  display: flex; padding: 4px;
}

/* Divider */
.divider {
  display: flex; align-items: center; gap: 12px;
  margin: 20px 0; font-size: .75rem; color: var(--text-muted);
}
.divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }

/* Checkbox */
.check-row { display: flex; align-items: flex-start; gap: 10px; margin-bottom: 20px; }
.check-row input[type="checkbox"] { width: 16px; height: 16px; margin-top: 1px; accent-color: var(--terracotta); cursor: pointer; flex-shrink: 0; }
.check-row label { font-size: .82rem; color: var(--text-muted); line-height: 1.5; cursor: pointer; }
.check-row a { color: var(--terracotta); text-decoration: none; font-weight: 500; }

/* Forgot */
.forgot-row { display: flex; justify-content: flex-end; margin-top: -10px; margin-bottom: 16px; }
.forgot-row a { font-size: .8rem; color: var(--terracotta); text-decoration: none; font-weight: 500; }
.forgot-row a:hover { text-decoration: underline; }

/* Submit button */
.btn-submit {
  width: 100%; padding: 15px; border-radius: 100px; border: none;
  background: var(--terracotta); color: white;
  font-family: 'DM Sans', sans-serif; font-size: .97rem; font-weight: 600;
  cursor: pointer; transition: all .22s;
  display: flex; align-items: center; justify-content: center; gap: 10px;
  box-shadow: 0 6px 20px rgba(196,97,42,.4);
  letter-spacing: .02em;
}
.btn-submit:hover { background: var(--terracotta-dark); transform: translateY(-2px); box-shadow: 0 10px 28px rgba(196,97,42,.45); }
.btn-submit:disabled { opacity: .65; cursor: not-allowed; transform: none; }
.btn-submit .loader { width: 18px; height: 18px; border: 2.5px solid rgba(255,255,255,.4); border-top-color: white; border-radius: 50%; animation: spin .7s linear infinite; display: none; }
.btn-submit.loading .loader { display: block; }
.btn-submit.loading .btn-text { display: none; }

/* Social */
.social-row { display: flex; gap: 12px; margin-bottom: 16px; }
.social-btn {
  flex: 1; display: flex; align-items: center; justify-content: center; gap: 8px;
  padding: 11px; border-radius: 12px; border: 1.5px solid var(--border);
  background: white; cursor: pointer; font-family: 'DM Sans', sans-serif;
  font-size: .82rem; font-weight: 500; color: var(--brown-deep); transition: all .2s;
}
.social-btn:hover { border-color: var(--terracotta); background: rgba(196,97,42,.04); }
.social-btn svg { width: 18px; height: 18px; }

/* Switch text */
.switch-text { text-align: center; margin-top: 22px; font-size: .85rem; color: var(--text-muted); }
.switch-text a { color: var(--terracotta); font-weight: 600; text-decoration: none; cursor: pointer; }
.switch-text a:hover { text-decoration: underline; }

/* Password strength */
.strength-bar { height: 3px; border-radius: 2px; background: #E8D5C8; margin-top: 6px; overflow: hidden; }
.strength-fill { height: 100%; border-radius: 2px; width: 0; transition: all .3s; }
.strength-label { font-size: .7rem; color: var(--text-muted); margin-top: 3px; }
.rules { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
.rule { display: flex; align-items: center; gap: 4px; font-size: .72rem; color: var(--text-muted); }
.rule.pass { color: #2E7D32; }
.rule-dot { width: 6px; height: 6px; border-radius: 50%; border: 1.5px solid #CCC; flex-shrink: 0; }
.rule.pass .rule-dot { background: #2E7D32; border-color: #2E7D32; }

/* ── Step indicator ── */
.step-indicator {
  display: flex; align-items: center; margin-bottom: 28px;
}
.step-item {
  display: flex; flex-direction: column; align-items: center; gap: 5px; flex-shrink: 0;
}
.step-num {
  width: 32px; height: 32px; border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  font-size: .82rem; font-weight: 700;
  border: 2px solid rgba(196,97,42,.25); color: var(--text-muted); background: white;
  transition: all .3s;
}
.step-item.active .step-num { background: var(--terracotta); border-color: var(--terracotta); color: white; box-shadow: 0 4px 12px rgba(196,97,42,.35); }
.step-item.done .step-num { background: #2E7D32; border-color: #2E7D32; color: white; }
.step-lbl { font-size: .68rem; font-weight: 600; color: var(--text-muted); text-transform: uppercase; letter-spacing: .06em; }
.step-item.active .step-lbl { color: var(--terracotta); }
.step-line-bar { flex: 1; height: 2px; background: rgba(196,97,42,.18); margin: 0 10px; margin-bottom: 16px; transition: background .3s; }
.step-line-bar.done { background: #2E7D32; }

/* Req asterisk */
.req { color: var(--terracotta); margin-left: 1px; }

/* Field hint */
.field-hint { font-size: .72rem; color: var(--text-muted); margin-top: 5px; line-height: 1.5; }
.field-hint strong { color: var(--brown-deep); }

/* Select styling */
.field select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='none' stroke='%238B6F5E' stroke-width='2' viewBox='0 0 24 24'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 40px; }
.field select.error { border-color: #E53935; background-color: #FFF5F5; }

/* Verified badge */
.verified-badge {
  display: flex; align-items: center; gap: 12px;
  background: #F1FBF3; border: 1px solid #A5D6A7; border-radius: 12px;
  padding: 14px 18px; margin-bottom: 22px;
}
.vb-icon { font-size: 1.5rem; line-height: 1; }
.vb-title { font-weight: 700; font-size: .88rem; color: #2E7D32; }
.vb-id { font-size: .75rem; color: #4CAF50; font-family: monospace; margin-top: 2px; letter-spacing: .05em; }

/* Back button */
.btn-back {
  padding: 14px 20px; border-radius: 100px; border: 1.5px solid var(--border);
  background: transparent; color: var(--text-muted);
  font-family: 'DM Sans', sans-serif; font-size: .9rem; font-weight: 600;
  cursor: pointer; transition: all .2s; white-space: nowrap;
}
.btn-back:hover { border-color: var(--terracotta); color: var(--terracotta); background: rgba(196,97,42,.05); }

/* max-width override for signup (wider card) */
#section-signup ~ * {}
.auth-container { max-width: 520px; }

/* Toast */
.toast {
  position: fixed; bottom: 28px; left: 50%; transform: translateX(-50%) translateY(80px);
  background: var(--brown-deep); color: white;
  padding: 12px 24px; border-radius: 100px; font-size: .88rem; font-weight: 500;
  z-index: 200; transition: transform .3s ease; white-space: nowrap; display: flex; align-items: center; gap: 8px;
}
.toast.show { transform: translateX(-50%) translateY(0); }

/* Decorative side images */
.auth-decor { display: flex; justify-content: center; gap: 24px; margin-top: 28px; }
.decor-blob {
  width: 64px; height: 64px; border-radius: 50%;
  background: var(--peach-mid);
  border: 3px solid var(--peach);
  display: flex; align-items: center; justify-content: center;
  font-size: 1.8rem; box-shadow: 0 4px 12px rgba(59,31,14,.1);
}

/* Footer */
footer { text-align: center; padding: 20px; font-size: .78rem; color: var(--text-muted); border-top: 1px solid var(--border); }

@keyframes fadeUp { from { opacity: 0; transform: translateY(28px); } to { opacity: 1; transform: translateY(0); } }
@keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
@keyframes spin { to { transform: rotate(360deg); } }

@media (max-width: 520px) {
  nav { padding: 14px 20px; }
  .nav-links { display: none; }
  .auth-card { padding: 28px 20px; }
  .field-row { grid-template-columns: 1fr; }
}
</style>
</head>
<body>

<div class="bg-overlay"></div>
<div class="bg-dots"></div>

<div class="page">
  <!-- Navbar -->
  <nav>
    <a class="nav-logo" href="#">
      <div class="nav-logo-icon">
        <!-- Parent & child icon matching NeoSure logo -->
        <svg width="22" height="22" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
          <!-- Adult figure -->
          <circle cx="14" cy="8" r="5" fill="white"/>
          <path d="M6 28 C6 20 22 20 22 28 L22 36 L6 36 Z" fill="white"/>
          <!-- Child figure -->
          <circle cx="27" cy="14" r="3.5" fill="rgba(255,255,255,0.75)"/>
          <path d="M21 34 C21 27 33 27 33 34 L33 38 L21 38 Z" fill="rgba(255,255,255,0.75)"/>
        </svg>
      </div>
      <div class="nav-logo-text">
        NeoSure
        <span class="nav-logo-sub">ANC Risk Intelligence</span>
      </div>
    </a>
    <div class="nav-links">
      <a href="#">Home</a>
      <a href="#">About Us</a>
      <a href="#">Services</a>
      <a href="#">Pricing</a>
      <a href="#">Gallery</a>
      <a href="#">Blog</a>
      <a href="#">Contact Us</a>
    </div>
    <a class="nav-cta" href="#">Book Online</a>
  </nav>

  <!-- Auth -->
  <div class="auth-wrapper">
    <div class="auth-container">

      <div class="auth-header">
        <div class="auth-eyebrow">Welcome to NeoSure</div>
        <h1 class="auth-title" id="auth-title">Empowering Care,<br><em style="font-style:italic;color:var(--terracotta)">One Mother at a Time</em></h1>
        <p class="auth-sub" id="auth-sub">Register as a certified ANC Worker to monitor maternal health, assess pregnancy risks, and protect every mother and child in your care.</p>
      </div>

      <!-- Tab Pills -->
      <div class="tab-pills">
        <button class="tab-pill active" id="tab-signup" onclick="switchTab('signup')">Create Account</button>
        <button class="tab-pill" id="tab-login" onclick="switchTab('login')">Sign In</button>
      </div>

      <div class="auth-card">

        <!-- ── SIGN UP ── -->
        <div class="form-section active" id="section-signup">

          <!-- Step indicator -->
          <div class="step-indicator">
            <div class="step-item active" id="si-1">
              <div class="step-num">1</div>
              <div class="step-lbl">Personal Details</div>
            </div>
            <div class="step-line-bar" id="slb-1"></div>
            <div class="step-item" id="si-2">
              <div class="step-num">2</div>
              <div class="step-lbl">Set Password</div>
            </div>
          </div>

          <!-- STEP 1: ANC Worker Details -->
          <div id="signup-step1">
            <form id="form-signup-1" novalidate>

              <!-- Name row -->
              <div class="field-row">
                <div class="field">
                  <label>First Name <span class="req">*</span></label>
                  <input type="text" id="su-fname" placeholder="e.g. Priya"/>
                  <div class="field-error" id="err-su-fname">First name is required.</div>
                </div>
                <div class="field">
                  <label>Last Name <span class="req">*</span></label>
                  <input type="text" id="su-lname" placeholder="e.g. Sharma"/>
                  <div class="field-error" id="err-su-lname">Last name is required.</div>
                </div>
              </div>

              <!-- Age + Gender row -->
              <div class="field-row">
                <div class="field">
                  <label>Age <span class="req">*</span></label>
                  <input type="number" id="su-age" placeholder="e.g. 28" min="18" max="70"/>
                  <div class="field-error" id="err-su-age">Enter valid age (18–70).</div>
                </div>
                <div class="field">
                  <label>Gender <span class="req">*</span></label>
                  <select id="su-gender">
                    <option value="">— Select —</option>
                    <option>Female</option>
                    <option>Male</option>
                    <option>Other</option>
                    <option>Prefer not to say</option>
                  </select>
                  <div class="field-error" id="err-su-gender">Please select a gender.</div>
                </div>
              </div>

              <!-- DOB + Email row -->
              <div class="field-row">
                <div class="field">
                  <label>Date of Birth <span class="req">*</span></label>
                  <input type="date" id="su-dob"/>
                  <div class="field-error" id="err-su-dob">Date of birth is required.</div>
                </div>
                <div class="field">
                  <label>Email Address <span class="req">*</span></label>
                  <input type="email" id="su-email" placeholder="priya@example.com"/>
                  <div class="field-error" id="err-su-email">Enter a valid email.</div>
                </div>
              </div>

              <!-- Address -->
              <div class="field">
                <label>Address <span class="req">*</span></label>
                <input type="text" id="su-address" placeholder="e.g. 123, MG Road, Bengaluru, Karnataka"/>
                <div class="field-error" id="err-su-address">Address is required.</div>
              </div>

              <!-- ANC Worker ID -->
              <div class="field">
                <label>ANC Worker ID <span class="req">*</span></label>
                <input type="text" id="su-ancid" placeholder="ANM/KA/BLR/2024/0178" style="font-family:monospace;letter-spacing:.05em;text-transform:uppercase"/>
                <div class="field-hint">Format: ANM / State / District / Year / Serial — e.g. <strong>ANM/KA/BLR/2024/0178</strong></div>
                <div class="field-error" id="err-su-ancid">Invalid ID format. Use ANM/XX/XXX/YYYY/NNNN.</div>
              </div>

              <button type="submit" class="btn-submit" id="btn-step1">
                <span class="btn-text">Verify &amp; Continue →</span>
                <div class="loader"></div>
              </button>
            </form>
          </div>

          <!-- STEP 2: Create Password -->
          <div id="signup-step2" style="display:none;">

            <!-- Verified badge -->
            <div class="verified-badge" id="verified-badge">
              <div class="vb-icon">✅</div>
              <div>
                <div class="vb-title">Identity Verified</div>
                <div class="vb-id" id="vb-id-text"></div>
              </div>
            </div>

            <form id="form-signup-2" novalidate>
              <div class="field">
                <label>Password <span class="req">*</span></label>
                <div class="pwd-wrap">
                  <input type="password" id="su-pwd" placeholder="Create a strong password" oninput="checkStrength()"/>
                  <button type="button" class="pwd-toggle" onclick="togglePwd('su-pwd', this)">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                </div>
                <div class="strength-bar"><div class="strength-fill" id="strength-fill"></div></div>
                <div class="strength-label" id="strength-label">Enter a password</div>
                <div class="rules">
                  <div class="rule" id="r-len"><div class="rule-dot"></div>8+ chars</div>
                  <div class="rule" id="r-upper"><div class="rule-dot"></div>Uppercase</div>
                  <div class="rule" id="r-num"><div class="rule-dot"></div>Number</div>
                </div>
                <div class="field-error" id="err-su-pwd">Password doesn't meet requirements.</div>
              </div>

              <div class="field">
                <label>Confirm Password <span class="req">*</span></label>
                <div class="pwd-wrap">
                  <input type="password" id="su-pwd2" placeholder="Repeat your password"/>
                  <button type="button" class="pwd-toggle" onclick="togglePwd('su-pwd2', this)">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                  </button>
                </div>
                <div class="field-error" id="err-su-pwd2">Passwords do not match.</div>
              </div>

              <div class="check-row">
                <input type="checkbox" id="agree"/>
                <label for="agree">I agree to NeoSure's <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.</label>
              </div>

              <div style="display:flex;gap:10px;">
                <button type="button" class="btn-back" onclick="goBackStep()">← Back</button>
                <button type="submit" class="btn-submit" id="btn-signup" style="flex:1">
                  <span class="btn-text">Create My Account</span>
                  <div class="loader"></div>
                </button>
              </div>
            </form>
          </div>

          <div class="switch-text" style="margin-top:20px">Already have an account? <a onclick="switchTab('login')">Sign in here</a></div>
        </div>

        <!-- ── SIGN IN ── -->
        <div class="form-section" id="section-login">
          <div class="social-row">
            <button class="social-btn">
              <svg viewBox="0 0 24 24" fill="none"><path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/><path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/><path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" fill="#FBBC05"/><path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/></svg>
              Continue with Google
            </button>
            <button class="social-btn">
              <svg viewBox="0 0 24 24" fill="#1877F2"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
              Continue with Facebook
            </button>
          </div>

          <div class="divider">or sign in with email</div>

          <form id="form-login" novalidate>
            <div class="field">
              <label>ANC Worker ID <span class="req">*</span></label>
              <input type="text" id="li-ancid" placeholder="ANM/KA/BLR/2024/0178" style="font-family:monospace;letter-spacing:.05em;text-transform:uppercase"/>
              <div class="field-hint">Format: ANM / State / District / Year / Serial</div>
              <div class="field-error" id="err-li-ancid">Invalid ANC Worker ID format.</div>
            </div>
            <div class="field">
              <label>Password</label>
              <div class="pwd-wrap">
                <input type="password" id="li-pwd" placeholder="Your password"/>
                <button type="button" class="pwd-toggle" onclick="togglePwd('li-pwd', this)">
                  <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
              </div>
              <div class="field-error" id="err-li-pwd">Password is required.</div>
            </div>

            <div class="forgot-row"><a href="#">Forgot your password?</a></div>

            <div class="check-row">
              <input type="checkbox" id="remember"/>
              <label for="remember">Remember me on this device</label>
            </div>

            <button type="submit" class="btn-submit" id="btn-login">
              <span class="btn-text">Sign In to My Account</span>
              <div class="loader"></div>
            </button>
          </form>

          <div class="switch-text">New to Sophia? <a onclick="switchTab('signup')">Create a free account</a></div>

          <!-- Trust badges -->
          <div style="margin-top:24px;padding-top:20px;border-top:1px solid var(--border);display:flex;align-items:center;justify-content:center;gap:20px;">
            <div style="text-align:center;">
              <div style="font-size:1.1rem">🔒</div>
              <div style="font-size:.68rem;color:var(--text-muted);margin-top:2px;font-weight:500">Secure Login</div>
            </div>
            <div style="text-align:center;">
              <div style="font-size:1.1rem">🌿</div>
              <div style="font-size:.68rem;color:var(--text-muted);margin-top:2px;font-weight:500">Trusted by 2000+</div>
            </div>
            <div style="text-align:center;">
              <div style="font-size:1.1rem">⭐</div>
              <div style="font-size:.68rem;color:var(--text-muted);margin-top:2px;font-weight:500">5-Star Rated</div>
            </div>
            <div style="text-align:center;">
              <div style="font-size:1.1rem">🤱</div>
              <div style="font-size:.68rem;color:var(--text-muted);margin-top:2px;font-weight:500">ANC Focused</div>
            </div>
          </div>
        </div>

      </div><!-- /auth-card -->
    </div><!-- /auth-container -->
  </div>

  <footer>© 2024 NeoSure — ANC Risk Intelligence. All rights reserved. · <a href="#" style="color:var(--terracotta);text-decoration:none">Privacy Policy</a> · <a href="#" style="color:var(--terracotta);text-decoration:none">Terms of Service</a></footer>
</div>

<!-- Toast -->
<div class="toast" id="toast"></div>

<script>
// ═══════════════════════════════════════
// TAB SWITCH
// ═══════════════════════════════════════
const titles = {
  signup: { h: 'Empowering Care,<br><em style="font-style:italic;color:var(--terracotta)">One Mother at a Time</em>', s: 'Register as a certified ANC Worker to monitor maternal health, assess pregnancy risks, and protect every mother and child in your care.' },
  login:  { h: 'Welcome Back,<br><em style="font-style:italic;color:var(--terracotta)">Care Provider</em>',           s: 'Sign in to access your maternal health dashboard, patient records, and ANC risk intelligence tools.' }
};
function switchTab(tab) {
  document.getElementById('tab-signup').classList.toggle('active', tab === 'signup');
  document.getElementById('tab-login').classList.toggle('active', tab === 'login');
  document.getElementById('section-signup').classList.toggle('active', tab === 'signup');
  document.getElementById('section-login').classList.toggle('active', tab === 'login');
  document.getElementById('auth-title').innerHTML = titles[tab].h;
  document.getElementById('auth-sub').textContent = titles[tab].s;
}

// ═══════════════════════════════════════
// ANC REGISTRY (demo — matches DB data)
// ═══════════════════════════════════════
const REGISTRY = {
  'ANM/KA/BLR/2024/0178': { first_name:'Priya',   last_name:'Sharma',    state:'Karnataka',      district:'BLR' },
  'ANM/KA/MYS/2023/0042': { first_name:'Lakshmi', last_name:'Nair',      state:'Karnataka',      district:'MYS' },
  'ANM/MH/PUN/2022/0315': { first_name:'Sneha',   last_name:'Patil',     state:'Maharashtra',    district:'PUN' },
  'ANM/MH/MUM/2024/0089': { first_name:'Anita',   last_name:'Desai',     state:'Maharashtra',    district:'MUM' },
  'ANM/TN/CHE/2021/0201': { first_name:'Kavitha', last_name:'Rajan',     state:'Tamil Nadu',     district:'CHE' },
  'ANM/AP/VIZ/2022/0078': { first_name:'Sunita',  last_name:'Reddy',     state:'Andhra Pradesh', district:'VIZ' },
  'ANM/GJ/AHM/2020/0067': { first_name:'Heena',   last_name:'Patel',     state:'Gujarat',        district:'AHM' },
  'ANM/WB/KOL/2022/0222': { first_name:'Rina',    last_name:'Das',       state:'West Bengal',    district:'KOL' },
};
const ANC_REGEX = /^ANM\/[A-Z]{2}\/[A-Z]{3}\/\d{4}\/\d{4}$/;

// ═══════════════════════════════════════
// HELPERS
// ═══════════════════════════════════════
function togglePwd(id, btn) {
  const inp = document.getElementById(id);
  inp.type = inp.type === 'password' ? 'text' : 'password';
  btn.querySelector('svg').style.opacity = inp.type === 'text' ? '.5' : '1';
}

function checkStrength() {
  const val = document.getElementById('su-pwd').value;
  const len = val.length >= 8, upper = /[A-Z]/.test(val), num = /[0-9]/.test(val);
  document.getElementById('r-len').classList.toggle('pass', len);
  document.getElementById('r-upper').classList.toggle('pass', upper);
  document.getElementById('r-num').classList.toggle('pass', num);
  const score = [len, upper, num].filter(Boolean).length;
  const fill = document.getElementById('strength-fill');
  const label = document.getElementById('strength-label');
  const clrs = ['#E53935','#FF9800','#2E7D32'], lbls = ['Weak','Moderate','Strong'];
  fill.style.width = (score / 3 * 100) + '%';
  fill.style.background = clrs[score-1] || '#E8D5C8';
  label.textContent = score ? lbls[score-1] + ' password' : 'Enter a password';
  label.style.color = clrs[score-1] || 'var(--text-muted)';
}

function setErr(id, show) {
  const err = document.getElementById('err-' + id);
  const inp = document.getElementById(id);
  if (err) err.classList.toggle('show', show);
  if (inp) inp.classList.toggle('error', show);
}
function clearAllErrors() {
  document.querySelectorAll('.field-error').forEach(e => e.classList.remove('show'));
  document.querySelectorAll('input,select').forEach(e => e.classList.remove('error'));
}

function showToast(msg, icon = '✨') {
  const t = document.getElementById('toast');
  t.innerHTML = icon + ' ' + msg;
  t.classList.add('show');
  setTimeout(() => t.classList.remove('show'), 3800);
}

function setLoading(btnId, on) {
  const btn = document.getElementById(btnId);
  if (!btn) return;
  btn.classList.toggle('loading', on);
  btn.disabled = on;
}

// ═══════════════════════════════════════
// STEP 1 — Personal Details + ANC ID
// ═══════════════════════════════════════
document.getElementById('form-signup-1').addEventListener('submit', async function(e) {
  e.preventDefault();
  clearAllErrors();
  let ok = true;

  const fn    = document.getElementById('su-fname').value.trim();
  const ln    = document.getElementById('su-lname').value.trim();
  const age   = parseInt(document.getElementById('su-age').value);
  const gen   = document.getElementById('su-gender').value;
  const dob   = document.getElementById('su-dob').value;
  const em    = document.getElementById('su-email').value.trim();
  const addr  = document.getElementById('su-address').value.trim();
  const ancid = document.getElementById('su-ancid').value.trim().toUpperCase();

  if (!fn)  { setErr('su-fname', true);  ok = false; }
  if (!ln)  { setErr('su-lname', true);  ok = false; }
  if (!age || age < 18 || age > 70) { setErr('su-age', true); ok = false; }
  if (!gen) { setErr('su-gender', true); ok = false; }
  if (!dob) { setErr('su-dob', true);    ok = false; }
  if (!em || !/\S+@\S+\.\S+/.test(em)) { setErr('su-email', true); ok = false; }
  if (!addr){ setErr('su-address', true);ok = false; }

  // ANC ID format check
  if (!ANC_REGEX.test(ancid)) {
    setErr('su-ancid', true);
    showToast('❌ Invalid ANC Worker ID format. Use ANM/XX/XXX/YYYY/NNNN', '');
    return;
  }

  if (!ok) return;

  // Verify against registry
  setLoading('btn-step1', true);
  await new Promise(r => setTimeout(r, 1400));
  setLoading('btn-step1', false);

  const found = REGISTRY[ancid];
  if (!found) {
    setErr('su-ancid', true);
    document.getElementById('err-su-ancid').textContent = 'ID not found in official registry.';
    showToast('❌ User details not found in official ANC registry.', '');
    return;
  }

  // Advance to step 2
  document.getElementById('vb-id-text').textContent = ancid;
  document.getElementById('signup-step1').style.display = 'none';
  document.getElementById('signup-step2').style.display = 'block';

  // Update step indicator
  const si1 = document.getElementById('si-1');
  si1.classList.remove('active'); si1.classList.add('done');
  si1.querySelector('.step-num').textContent = '✓';
  document.getElementById('slb-1').classList.add('done');
  document.getElementById('si-2').classList.add('active');
});

// ═══════════════════════════════════════
// STEP 2 — Password
// ═══════════════════════════════════════
document.getElementById('form-signup-2').addEventListener('submit', async function(e) {
  e.preventDefault();
  clearAllErrors();
  let ok = true;

  const pw  = document.getElementById('su-pwd').value;
  const pw2 = document.getElementById('su-pwd2').value;
  const agr = document.getElementById('agree').checked;

  const pwOk = pw.length >= 8 && /[A-Z]/.test(pw) && /[0-9]/.test(pw);
  if (!pwOk)  { setErr('su-pwd',  true); ok = false; }
  if (pw !== pw2) { setErr('su-pwd2', true); ok = false; }
  if (!ok) return;

  setLoading('btn-signup', true);
  await new Promise(r => setTimeout(r, 1600));
  setLoading('btn-signup', false);

  const fn = document.getElementById('su-fname').value.trim();
  showToast('Account created! Welcome to NeoSure, ' + fn + ' 🌸', '✅');
  setTimeout(() => switchTab('login'), 2200);
});

// ═══════════════════════════════════════
// GO BACK to Step 1
// ═══════════════════════════════════════
function goBackStep() {
  document.getElementById('signup-step2').style.display = 'none';
  document.getElementById('signup-step1').style.display = 'block';
  const si1 = document.getElementById('si-1');
  si1.classList.add('active'); si1.classList.remove('done');
  si1.querySelector('.step-num').textContent = '1';
  document.getElementById('slb-1').classList.remove('done');
  document.getElementById('si-2').classList.remove('active');
}

// ═══════════════════════════════════════
// LOGIN
// ═══════════════════════════════════════
document.getElementById('form-login').addEventListener('submit', async function(e) {
  e.preventDefault();
  clearAllErrors();
  let ok = true;
  const ancid = document.getElementById('li-ancid').value.trim().toUpperCase();
  const pw    = document.getElementById('li-pwd').value;

  if (!ANC_REGEX.test(ancid)) { setErr('li-ancid', true); ok = false; }
  if (!pw) { setErr('li-pwd', true); ok = false; }
  if (!ok) return;

  setLoading('btn-login', true);
  await new Promise(r => setTimeout(r, 1500));
  setLoading('btn-login', false);
  showToast('Welcome back! Redirecting to your dashboard…', '🌿');
});

// Auto uppercase ANC ID fields as user types
document.getElementById('li-ancid').addEventListener('input', function() {
  const pos = this.selectionStart;
  this.value = this.value.toUpperCase();
  this.setSelectionRange(pos, pos);
});

// Auto uppercase ANC ID as user types
document.getElementById('su-ancid').addEventListener('input', function() {
  const pos = this.selectionStart;
  this.value = this.value.toUpperCase();
  this.setSelectionRange(pos, pos);
});
</script>
</body>
</html>
