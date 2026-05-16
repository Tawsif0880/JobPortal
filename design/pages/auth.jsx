// auth.jsx — Login + Register

function AuthLogin() {
  return (
    <div className="jp full">
      <div className="jp-auth">
        <div className="panel">
          <div style={{ display: 'flex', alignItems: 'center', gap: 10, marginBottom: 40 }}>
            <div style={{ width: 30, height: 30, borderRadius: 8, background: 'var(--ink)', color: 'var(--bg)', display: 'grid', placeItems: 'center', fontFamily: 'var(--mono)', fontSize: 13 }}>jp</div>
            <span style={{ fontSize: 16, fontWeight: 600, letterSpacing: '-0.02em' }}>JobPortal</span>
          </div>
          <h1>Welcome back.</h1>
          <p className="muted" style={{ margin: '0 0 32px', fontSize: 14 }}>Sign in to continue your job search.</p>

          <div className="col" style={{ gap: 14, maxWidth: 360 }}>
            <Field label="Email"><input className="input" defaultValue="maya@example.com" /></Field>
            <Field label="Password"><input className="input" type="password" defaultValue="••••••••••" /></Field>
            <div className="row" style={{ justifyContent: 'space-between', fontSize: 12, marginTop: 4 }}>
              <label className="row" style={{ gap: 6 }}><input type="checkbox" defaultChecked /> Remember me</label>
              <a href="#" style={{ color: 'var(--accent-ink)', textDecoration: 'none' }}>Forgot password?</a>
            </div>
            <button className="btn primary" style={{ height: 38, marginTop: 8, justifyContent: 'center' }}>Sign in</button>
            <div className="muted" style={{ fontSize: 12.5, textAlign: 'center', marginTop: 4 }}>
              New to JobPortal? <a href="#" style={{ color: 'var(--accent-ink)' }}>Create an account</a>
            </div>
          </div>
        </div>
        <div className="marketing">
          <div className="row" style={{ gap: 6 }}>
            <Pill kind="ok">v2.0</Pill>
            <span className="mono muted" style={{ fontSize: 11.5 }}>2,431 active jobs · 184 hiring teams</span>
          </div>
          <div>
            <div className="mono muted" style={{ fontSize: 11, letterSpacing: '0.08em', textTransform: 'uppercase', marginBottom: 18 }}>One platform · four roles</div>
            <h2 style={{ fontSize: 34, fontWeight: 500, letterSpacing: '-0.025em', margin: 0, maxWidth: 480, lineHeight: 1.15 }}>
              Where careers and companies grow together.
            </h2>
            <p className="muted" style={{ maxWidth: 440, marginTop: 18, fontSize: 14 }}>
              Seekers find roles. Employers post and shortlist. Recruiters place candidates.
              Admins keep it honest.
            </p>
            <div className="row" style={{ gap: 28, marginTop: 36, fontFamily: 'var(--mono)', fontSize: 12, color: 'var(--muted)' }}>
              <div><div style={{ fontSize: 22, color: 'var(--ink)' }} className="tab-num">12.4k</div>seekers</div>
              <div><div style={{ fontSize: 22, color: 'var(--ink)' }} className="tab-num">2.4k</div>open roles</div>
              <div><div style={{ fontSize: 22, color: 'var(--ink)' }} className="tab-num">94%</div>response rate</div>
            </div>
          </div>
          <div className="mono muted" style={{ fontSize: 11 }}>© 2026 JobPortal · A capstone project</div>
        </div>
      </div>
    </div>
  );
}

function AuthRegister() {
  const [role, setRole] = React.useState('seeker');
  const roles = [
    { id: 'seeker', label: 'Job Seeker', desc: 'I want to find work.' },
    { id: 'employer', label: 'Employer', desc: 'I want to hire for my company.' },
    { id: 'recruiter', label: 'Recruiter', desc: 'I place candidates for clients.' },
  ];
  return (
    <div className="jp full">
      <div className="jp-auth">
        <div className="panel" style={{ overflow: 'auto' }}>
          <div style={{ display: 'flex', alignItems: 'center', gap: 10, marginBottom: 28 }}>
            <div style={{ width: 30, height: 30, borderRadius: 8, background: 'var(--ink)', color: 'var(--bg)', display: 'grid', placeItems: 'center', fontFamily: 'var(--mono)', fontSize: 13 }}>jp</div>
            <span style={{ fontSize: 16, fontWeight: 600, letterSpacing: '-0.02em' }}>JobPortal</span>
          </div>
          <h1>Create your account</h1>
          <p className="muted" style={{ margin: '0 0 24px', fontSize: 14 }}>Choose how you'll use JobPortal — you can change this later.</p>

          <div className="section-h">1 · I am a</div>
          <div className="col" style={{ gap: 8, marginBottom: 20 }}>
            {roles.map(r => (
              <div key={r.id} onClick={() => setRole(r.id)}
                style={{
                  padding: '12px 14px',
                  border: '1px solid ' + (role === r.id ? 'var(--accent)' : 'var(--border)'),
                  background: role === r.id ? 'var(--accent-soft)' : 'var(--surface)',
                  borderRadius: 9,
                  display: 'flex', alignItems: 'center', gap: 12, cursor: 'pointer',
                }}>
                <div style={{
                  width: 18, height: 18, borderRadius: 99,
                  border: '1.5px solid ' + (role === r.id ? 'var(--accent)' : 'var(--border)'),
                  background: role === r.id ? 'var(--accent)' : 'var(--surface)',
                  display: 'grid', placeItems: 'center'
                }}>
                  {role === r.id && <div style={{ width: 6, height: 6, borderRadius: 99, background: '#fff' }} />}
                </div>
                <div>
                  <div style={{ fontWeight: 500, fontSize: 13.5 }}>{r.label}</div>
                  <div className="muted" style={{ fontSize: 12 }}>{r.desc}</div>
                </div>
                {(r.id === 'employer' || r.id === 'recruiter') && <Pill kind="warn" dot={false} style={{ marginLeft: 'auto' }}>Requires approval</Pill>}
              </div>
            ))}
          </div>

          <div className="section-h">2 · Account details</div>
          <div className="col" style={{ gap: 12 }}>
            <div className="row" style={{ gap: 12 }}>
              <Field label="Full name"><input className="input" defaultValue="Maya Reyes" /></Field>
              <Field label="Phone"><input className="input" defaultValue="+234 801 234 5678" /></Field>
            </div>
            <Field label="Email"><input className="input" defaultValue="maya@example.com" /></Field>
            <div className="row" style={{ gap: 12 }}>
              <Field label="Password"><input className="input" type="password" defaultValue="••••••••" /></Field>
              <Field label="Confirm password"><input className="input" type="password" defaultValue="••••••••" /></Field>
            </div>
            <label className="row" style={{ fontSize: 12, gap: 8, marginTop: 4 }}>
              <input type="checkbox" defaultChecked /> I agree to the <a href="#" style={{ color: 'var(--accent-ink)' }}>Terms</a> and <a href="#" style={{ color: 'var(--accent-ink)' }}>Privacy Policy</a>.
            </label>
            <button className="btn primary" style={{ height: 38, justifyContent: 'center', marginTop: 6 }}>Create account</button>
            <div className="muted" style={{ fontSize: 12.5, textAlign: 'center' }}>
              Already have an account? <a href="#" style={{ color: 'var(--accent-ink)' }}>Sign in</a>
            </div>
          </div>
        </div>
        <div className="marketing">
          <div className="mono muted" style={{ fontSize: 11, letterSpacing: '0.08em', textTransform: 'uppercase' }}>What you get</div>
          <div className="col" style={{ gap: 14, maxWidth: 380 }}>
            {[
              ['Seeker', 'Apply, save, track applications, set alerts, message hiring teams.'],
              ['Employer', 'Post jobs, manage applicants, shortlist, view analytics.'],
              ['Recruiter', 'Manage clients, search candidates, run a pipeline across companies.'],
            ].map(([k, v]) => (
              <div key={k} style={{ borderTop: '1px solid var(--border)', paddingTop: 14 }}>
                <div className="mono" style={{ fontSize: 11, color: 'var(--accent-ink)', textTransform: 'uppercase', letterSpacing: '0.08em' }}>{k}</div>
                <div style={{ fontSize: 14, marginTop: 4 }}>{v}</div>
              </div>
            ))}
          </div>
          <div className="mono muted" style={{ fontSize: 11 }}>Admin accounts are pre-seeded — contact platform@jobportal</div>
        </div>
      </div>
    </div>
  );
}

Object.assign(window, { AuthLogin, AuthRegister });
