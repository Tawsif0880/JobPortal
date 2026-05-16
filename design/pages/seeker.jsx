// seeker.jsx — 8 pages

// 1. Dashboard
function SeekerDashboard() {
  const apps = [
    { co: 'Northwind Logistics', role: 'Senior Backend Engineer', date: 'May 12', status: 'Shortlisted' },
    { co: 'Halcyon Studio',      role: 'Product Designer',        date: 'May 10', status: 'Interview' },
    { co: 'Stellaris Bank',      role: 'Data Analyst',            date: 'May 8',  status: 'Reviewed' },
    { co: 'Verdant Health',      role: 'Junior Frontend Developer', date: 'May 6', status: 'Submitted' },
  ];
  return (
    <Page role="seeker" active="Dashboard" crumb="SEEKER" title="Dashboard"
      topRight={<button className="btn accent">{I.plus}Apply to a job</button>}>
      <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr 1fr 1fr', gap: 12, marginBottom: 18 }}>
        <Stat k="Applications" v="7" d="3 active · 1 interview" />
        <Stat k="Saved jobs"   v="14" d="+3 this week" dir="up" />
        <Stat k="Profile views" v="32" d="+12 in 7d" dir="up" />
        <Stat k="Active alerts" v="4" d="2 new matches" />
      </div>

      <div style={{ display: 'grid', gridTemplateColumns: '1.4fr 1fr', gap: 16 }}>
        <div className="card flush">
          <div className="card-h"><h3>Recent applications</h3><span className="sub">Updated 1 hr ago</span>
            <button className="btn ghost sm" style={{ marginLeft: 'auto' }}>View all</button></div>
          <table className="tbl">
            <thead><tr><th>Role</th><th>Company</th><th>Applied</th><th>Status</th></tr></thead>
            <tbody>
              {apps.map((a, i) => (
                <tr key={i}>
                  <td style={{ fontWeight: 500 }}>{a.role}</td>
                  <td>{a.co}</td>
                  <td className="num muted">{a.date}</td>
                  <td><Pill kind={statusKind(a.status)}>{a.status}</Pill></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        <div className="col" style={{ gap: 16 }}>
          <div className="card">
            <div className="row" style={{ justifyContent: 'space-between', marginBottom: 10 }}>
              <h3 style={{ margin: 0, fontSize: 14, fontWeight: 500 }}>Profile strength</h3>
              <span className="mono" style={{ fontSize: 12 }}>72%</span>
            </div>
            <div style={{ height: 8, background: 'var(--surface-2)', borderRadius: 99, overflow: 'hidden', border: '1px solid var(--border)' }}>
              <div style={{ width: '72%', height: '100%', background: 'var(--accent)' }} />
            </div>
            <ul style={{ margin: '12px 0 0', padding: 0, listStyle: 'none', fontSize: 12.5, color: 'var(--ink-2)' }}>
              <li className="row" style={{ gap: 8, padding: '4px 0' }}><span style={{ color: 'var(--ok)' }}>{I.check}</span> Resume uploaded</li>
              <li className="row" style={{ gap: 8, padding: '4px 0' }}><span style={{ color: 'var(--ok)' }}>{I.check}</span> Skills added (8)</li>
              <li className="row" style={{ gap: 8, padding: '4px 0', color: 'var(--muted)' }}><span>○</span> Add expected salary</li>
              <li className="row" style={{ gap: 8, padding: '4px 0', color: 'var(--muted)' }}><span>○</span> Verify phone number</li>
            </ul>
          </div>
          <div className="card">
            <h3 style={{ margin: 0, fontSize: 14, fontWeight: 500, marginBottom: 10 }}>New matches from alerts</h3>
            {JOBS.slice(0, 3).map(j => (
              <div key={j.id} className="row" style={{ padding: '10px 0', borderTop: '1px solid var(--border-2)', gap: 12 }}>
                <div className="av sq">{j.company[0]}</div>
                <div style={{ minWidth: 0 }}>
                  <div style={{ fontSize: 13, fontWeight: 500 }}>{j.title}</div>
                  <div className="muted" style={{ fontSize: 12 }}>{j.company} · {j.loc}</div>
                </div>
                <button className="btn sm" style={{ marginLeft: 'auto' }}>View</button>
              </div>
            ))}
          </div>
        </div>
      </div>
    </Page>
  );
}

// 2. Browse jobs (with AJAX filter UI)
function JobCard({ j, compact }) {
  return (
    <div className="card" style={{ padding: 16 }}>
      <div className="row" style={{ alignItems: 'flex-start', gap: 12 }}>
        <div className="av lg sq" style={{ background: 'var(--surface-2)' }}>{j.company[0]}</div>
        <div style={{ flex: 1, minWidth: 0 }}>
          <div className="row" style={{ gap: 8, marginBottom: 2 }}>
            <span style={{ fontSize: 14.5, fontWeight: 500 }}>{j.title}</span>
            {j.featured && <Pill kind="ok" dot={false}>★ Featured</Pill>}
          </div>
          <div className="muted" style={{ fontSize: 12.5 }}>{j.company} · {j.loc}</div>
        </div>
        <button className="btn icon ghost sm">{I.bookmark}</button>
      </div>
      <div className="row" style={{ gap: 6, marginTop: 12, flexWrap: 'wrap' }}>
        <Pill dot={false}>{j.type}</Pill>
        <Pill dot={false}>{j.exp}</Pill>
        {j.tags.slice(0, 3).map(t => <Pill key={t} dot={false}>{t}</Pill>)}
      </div>
      <div className="row" style={{ marginTop: 14, justifyContent: 'space-between', fontSize: 12.5 }}>
        <span className="mono">{j.salary}</span>
        <span className="muted">{j.days === 0 ? 'Today' : `${j.days}d ago`} · {j.apps} apps</span>
      </div>
    </div>
  );
}

function SeekerJobsBrowse() {
  return (
    <Page role="seeker" active="Browse Jobs" crumb="SEEKER / JOBS" title="Browse jobs"
      topRight={<><button className="btn">{I.filter}Save filter</button><button className="btn accent">{I.bolt}Create alert</button></>}>
      <div style={{ display: 'grid', gridTemplateColumns: '240px 1fr', gap: 18, height: 'calc(100% - 8px)' }}>
        <aside className="card" style={{ padding: 16, alignSelf: 'flex-start' }}>
          <div className="section-h">Filters</div>
          <Field label="Keyword">
            <div className="input-wrap"><span className="ico" style={{ display: 'inline-flex' }}>{I.search}</span>
              <input className="input with-ico" defaultValue="backend" /></div>
          </Field>
          <div className="divider" />
          <Field label="Category">
            <select className="select"><option>Engineering</option><option>Design</option><option>Data</option></select>
          </Field>
          <Field label="Location" >
            <input className="input" placeholder="City, country, remote" defaultValue="Lagos" />
          </Field>
          <Field label="Job type">
            <div className="chip-list" style={{ marginTop: 2 }}>
              <span className="chip on">Full-time</span>
              <span className="chip">Part-time</span>
              <span className="chip on">Remote</span>
              <span className="chip">Contract</span>
            </div>
          </Field>
          <Field label="Experience">
            <div className="chip-list">
              <span className="chip">Entry</span>
              <span className="chip on">Mid</span>
              <span className="chip on">Senior</span>
            </div>
          </Field>
          <Field label="Salary range (₦M)">
            <div className="row" style={{ gap: 8 }}>
              <input className="input" defaultValue="6" />
              <span className="muted">—</span>
              <input className="input" defaultValue="20" />
            </div>
          </Field>
          <div className="row" style={{ marginTop: 14, gap: 6 }}>
            <button className="btn primary grow" style={{ justifyContent: 'center' }}>Apply</button>
            <button className="btn ghost sm">Reset</button>
          </div>
          <div className="mono muted" style={{ fontSize: 10.5, marginTop: 12, textTransform: 'uppercase', letterSpacing: '0.08em' }}>↻ AJAX · no page reload</div>
        </aside>
        <div style={{ overflow: 'hidden' }}>
          <div className="row" style={{ marginBottom: 12, fontSize: 13 }}>
            <span><b className="tab-num">128</b> jobs · sorted by <a href="#" style={{ color: 'var(--accent-ink)' }}>relevance</a></span>
            <div className="row" style={{ marginLeft: 'auto', gap: 6 }}>
              <button className="btn sm">Newest</button>
              <button className="btn sm">Salary</button>
              <button className="btn sm ghost">View · cards</button>
            </div>
          </div>
          <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 12 }}>
            {JOBS.map(j => <JobCard key={j.id} j={j} />)}
          </div>
        </div>
      </div>
    </Page>
  );
}

// 3. Job detail
function SeekerJobDetail() {
  const j = JOBS[0];
  return (
    <Page role="seeker" active="Browse Jobs" crumb="SEEKER / JOBS / DETAIL" title={j.title}
      topRight={<><button className="btn">{I.bookmark}Save</button><button className="btn accent">Apply now</button></>}>
      <div style={{ display: 'grid', gridTemplateColumns: '1fr 320px', gap: 18, height: 'calc(100% - 8px)', overflow: 'hidden' }}>
        <div style={{ overflow: 'hidden' }}>
          <div className="card" style={{ marginBottom: 16 }}>
            <div className="row" style={{ gap: 16 }}>
              <div className="av xl sq" style={{ background: 'var(--surface-2)' }}>N</div>
              <div>
                <div className="row" style={{ gap: 8 }}>
                  <h2 style={{ margin: 0, fontSize: 22, fontWeight: 500, letterSpacing: '-0.02em' }}>{j.title}</h2>
                  {j.featured && <Pill kind="ok" dot={false}>★ Featured</Pill>}
                </div>
                <div className="muted" style={{ marginTop: 4 }}>{j.company} · {j.loc}</div>
                <div className="row" style={{ gap: 6, marginTop: 12 }}>
                  <Pill dot={false}>{j.type}</Pill>
                  <Pill dot={false}>{j.exp}</Pill>
                  <Pill dot={false}>Deadline · May 30</Pill>
                  <Pill dot={false}>{j.apps} applicants</Pill>
                </div>
              </div>
            </div>
          </div>
          <div className="card">
            <div className="section-h">About the role</div>
            <p style={{ margin: '0 0 14px', color: 'var(--ink-2)' }}>Northwind is hiring a senior backend engineer to lead the next generation of our logistics dispatch platform. You'll own services that handle ~2M shipments/month and partner with product on customer-facing APIs.</p>
            <div className="section-h">Responsibilities</div>
            <ul style={{ margin: '0 0 14px 16px', color: 'var(--ink-2)' }}>
              <li>Design and ship PHP/MySQL services with high reliability targets</li>
              <li>Mentor 2–3 mid-level engineers and own quarterly roadmaps</li>
              <li>Partner with platform team on observability and CI/CD</li>
            </ul>
            <div className="section-h">Requirements</div>
            <ul style={{ margin: '0 0 14px 16px', color: 'var(--ink-2)' }}>
              <li>5+ years building production backend systems</li>
              <li>Strong SQL — schema design, query optimization</li>
              <li>Comfort with AWS, prepared statements, secure auth flows</li>
            </ul>
            <div className="section-h">Benefits</div>
            <ul style={{ margin: '0 0 0 16px', color: 'var(--ink-2)' }}>
              <li>Hybrid · 2 days in Lagos HQ</li>
              <li>Private health + dental</li>
              <li>Annual learning budget ₦400k</li>
            </ul>
          </div>
        </div>

        <div className="col" style={{ gap: 16 }}>
          <div className="card">
            <div className="section-h">Compensation</div>
            <div className="mono" style={{ fontSize: 22 }}>{j.salary}</div>
            <div className="muted" style={{ fontSize: 12 }}>per year · plus equity</div>
            <div className="divider" />
            <div className="row" style={{ justifyContent: 'space-between', fontSize: 12.5, marginBottom: 6 }}>
              <span className="muted">Posted</span><span className="mono">May 14, 2026</span>
            </div>
            <div className="row" style={{ justifyContent: 'space-between', fontSize: 12.5, marginBottom: 6 }}>
              <span className="muted">Deadline</span><span className="mono">May 30, 2026</span>
            </div>
            <div className="row" style={{ justifyContent: 'space-between', fontSize: 12.5 }}>
              <span className="muted">Applicants</span><span className="mono">{j.apps}</span>
            </div>
          </div>
          <div className="card">
            <div className="section-h">About {j.company}</div>
            <p style={{ margin: 0, fontSize: 13, color: 'var(--ink-2)' }}>Logistics · 500–1,000 employees · founded 2014. Building the operating system for African last-mile delivery.</p>
            <button className="btn sm" style={{ marginTop: 12 }}>Visit profile</button>
          </div>
          <div className="card">
            <div className="section-h">Related roles</div>
            {JOBS.slice(5, 6).concat(JOBS.slice(0, 1)).map(rj => (
              <div key={rj.id} style={{ padding: '8px 0', borderTop: '1px solid var(--border-2)' }}>
                <div style={{ fontSize: 13, fontWeight: 500 }}>{rj.title}</div>
                <div className="muted" style={{ fontSize: 12 }}>{rj.company} · {rj.loc}</div>
              </div>
            ))}
          </div>
        </div>
      </div>
    </Page>
  );
}

// 4. Applications
function SeekerApplications() {
  const apps = [
    { co: 'Northwind Logistics', role: 'Senior Backend Engineer', date: 'May 12', status: 'Shortlisted', salary: '₦12M – ₦18M', stage: 3 },
    { co: 'Halcyon Studio',      role: 'Product Designer',        date: 'May 10', status: 'Interview',   salary: '₦8M – ₦11M',  stage: 4 },
    { co: 'Stellaris Bank',      role: 'Data Analyst',            date: 'May 8',  status: 'Reviewed',    salary: '₦7M – ₦10M',  stage: 2 },
    { co: 'Verdant Health',      role: 'Junior Frontend Developer', date: 'May 6', status: 'Submitted', salary: '₦4M – ₦6M',   stage: 1 },
    { co: 'Halcyon Studio',      role: 'Customer Success Lead',   date: 'Apr 30', status: 'Rejected',    salary: '₦10M – ₦14M', stage: 0 },
    { co: 'Northwind Logistics', role: 'DevOps Engineer',         date: 'Apr 28', status: 'Withdrawn',   salary: '₦15k/hr',     stage: 0 },
  ];
  const tabs = ['All', 'Active', 'Interview', 'Closed'];
  return (
    <Page role="seeker" active="Applications" crumb="SEEKER" title="My applications">
      <div className="row" style={{ marginBottom: 14 }}>
        {tabs.map((t, i) => <span key={t} className={'chip ' + (i === 0 ? 'on' : '')}>{t}</span>)}
        <span className="muted mono" style={{ marginLeft: 'auto', fontSize: 12 }}>{apps.length} applications</span>
      </div>
      <div className="card flush">
        <table className="tbl">
          <thead><tr><th>Role</th><th>Company</th><th>Salary</th><th>Stage</th><th>Status</th><th>Applied</th><th></th></tr></thead>
          <tbody>
            {apps.map((a, i) => (
              <tr key={i}>
                <td style={{ fontWeight: 500 }}>{a.role}</td>
                <td>{a.co}</td>
                <td className="num muted">{a.salary}</td>
                <td><div className="dot-row">{[0,1,2,3,4].map(n => <i key={n} className={n < a.stage ? 'on' : ''} />)}</div></td>
                <td><Pill kind={statusKind(a.status)}>{a.status}</Pill></td>
                <td className="num muted">{a.date}</td>
                <td><button className="btn ghost sm">{I.more}</button></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </Page>
  );
}

// 5. Bookmarks
function SeekerBookmarks() {
  return (
    <Page role="seeker" active="Saved" crumb="SEEKER" title="Saved jobs"
      topRight={<button className="btn">Export · CSV</button>}>
      <div className="row" style={{ marginBottom: 14, gap: 8 }}>
        <span className="chip on">All ({JOBS.length})</span>
        <span className="chip">Engineering (3)</span>
        <span className="chip">Design (1)</span>
        <span className="chip">Data (1)</span>
        <span className="chip">Operations (1)</span>
      </div>
      <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr 1fr', gap: 12 }}>
        {JOBS.map(j => <JobCard key={j.id} j={j} />)}
      </div>
    </Page>
  );
}

// 6. Job alerts
function SeekerAlerts() {
  const alerts = [
    { name: 'Senior backend · Lagos',  kw: 'backend, php, mysql', cat: 'Engineering', loc: 'Lagos / Remote', type: 'Full-time', matches: 12, frequency: 'Daily' },
    { name: 'Product design · Remote', kw: 'product designer',    cat: 'Design',      loc: 'Remote',         type: 'Full-time', matches: 4,  frequency: 'Instant' },
    { name: 'Data analyst · Junior',   kw: 'data analyst sql',    cat: 'Data',        loc: 'Any',            type: 'Full-time', matches: 8,  frequency: 'Weekly' },
    { name: 'DevOps contracts',        kw: 'devops kubernetes',   cat: 'Engineering', loc: 'Remote',         type: 'Contract',  matches: 2,  frequency: 'Instant' },
  ];
  return (
    <Page role="seeker" active="Alerts" crumb="SEEKER" title="Job alerts"
      topRight={<button className="btn accent">{I.plus}New alert</button>}>
      <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 14 }}>
        {alerts.map((a, i) => (
          <div key={i} className="card">
            <div className="row" style={{ justifyContent: 'space-between', marginBottom: 8 }}>
              <div className="row" style={{ gap: 8 }}>
                <span style={{ color: 'var(--accent)' }}>{I.bolt}</span>
                <span style={{ fontWeight: 500 }}>{a.name}</span>
              </div>
              <div className="row" style={{ gap: 4 }}>
                <button className="btn icon ghost sm">{I.cog}</button>
                <button className="btn icon ghost sm">{I.x}</button>
              </div>
            </div>
            <div className="mono muted" style={{ fontSize: 12, marginBottom: 10 }}>"{a.kw}"</div>
            <div className="row" style={{ gap: 6, flexWrap: 'wrap', marginBottom: 12 }}>
              <Pill dot={false}>{a.cat}</Pill>
              <Pill dot={false}>{a.loc}</Pill>
              <Pill dot={false}>{a.type}</Pill>
              <Pill dot={false}>{a.frequency}</Pill>
            </div>
            <div className="row" style={{ justifyContent: 'space-between', paddingTop: 10, borderTop: '1px solid var(--border-2)' }}>
              <span className="muted" style={{ fontSize: 12 }}>New matches</span>
              <span className="mono" style={{ fontSize: 18 }}>{a.matches}</span>
            </div>
          </div>
        ))}
      </div>
    </Page>
  );
}

// 7. Messages
function SeekerMessages() {
  const threads = [
    { name: 'Northwind HR',    role: 'Senior Backend Engineer', preview: 'Thanks Maya — we\'d love to schedule…', when: '10:42', unread: true,  active: true },
    { name: 'Idris Okafor',    role: 'Bridgepoint Talent · Outreach', preview: 'Saw your profile, an opportunity at…', when: 'Yest.', unread: true },
    { name: 'Halcyon Studio',  role: 'Product Designer', preview: 'Quick follow-up on the take-home.', when: 'Mon',   unread: false },
    { name: 'Stellaris Bank',  role: 'Data Analyst',     preview: 'Application moved to reviewed.',     when: 'May 9', unread: false },
    { name: 'Verdant Health',  role: 'Junior Frontend',  preview: 'Welcome to the applicant pool.',     when: 'May 6', unread: false },
  ];
  const msgs = [
    { who: 'them', text: 'Hi Maya — thanks for applying to the Senior Backend role.' },
    { who: 'them', text: 'We\'d love to schedule a 30-minute first round next week. Does Tues 2pm work?' },
    { who: 'me',   text: 'Hi! Tuesday 2pm works perfectly. Do I need to prep anything specific?' },
    { who: 'them', text: 'Just be ready to walk us through a recent backend system. We\'ll go from there.' },
  ];
  return (
    <Page role="seeker" active="Messages" crumb="SEEKER" title="Messages">
      <div className="card flush" style={{ display: 'grid', gridTemplateColumns: '300px 1fr', height: 'calc(100% - 8px)' }}>
        <div style={{ borderRight: '1px solid var(--border)', overflow: 'auto' }}>
          <div className="kbar">
            <span style={{ color: 'var(--muted)' }}>{I.search}</span>
            <span className="muted">Search messages</span>
          </div>
          {threads.map((t, i) => (
            <div key={i} className="row" style={{
              padding: '12px 14px', gap: 10,
              borderBottom: '1px solid var(--border-2)',
              background: t.active ? 'var(--surface-2)' : 'transparent',
              borderLeft: t.active ? '2px solid var(--accent)' : '2px solid transparent',
            }}>
              <Avatar name={t.name} />
              <div style={{ minWidth: 0, flex: 1 }}>
                <div className="row" style={{ justifyContent: 'space-between' }}>
                  <span style={{ fontWeight: t.unread ? 600 : 500, fontSize: 13 }}>{t.name}</span>
                  <span className="muted mono" style={{ fontSize: 11 }}>{t.when}</span>
                </div>
                <div className="muted" style={{ fontSize: 11.5, marginBottom: 3 }}>{t.role}</div>
                <div style={{ fontSize: 12.5, color: t.unread ? 'var(--ink)' : 'var(--muted)', overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap' }}>{t.preview}</div>
              </div>
              {t.unread && <span style={{ width: 7, height: 7, borderRadius: 99, background: 'var(--accent)' }} />}
            </div>
          ))}
        </div>
        <div style={{ display: 'flex', flexDirection: 'column', minWidth: 0 }}>
          <div className="kbar" style={{ background: 'var(--surface)' }}>
            <Avatar name="Northwind HR" />
            <div>
              <div style={{ fontWeight: 500 }}>Northwind HR</div>
              <div className="muted" style={{ fontSize: 12 }}>Re: Senior Backend Engineer · Application #A-1029</div>
            </div>
            <div style={{ marginLeft: 'auto' }}><Pill kind="ok">Active</Pill></div>
          </div>
          <div style={{ flex: 1, overflow: 'auto', padding: '20px 24px', display: 'flex', flexDirection: 'column', gap: 10 }}>
            <div style={{ textAlign: 'center', fontSize: 11, color: 'var(--muted)', fontFamily: 'var(--mono)' }}>—— May 14, 2026 ——</div>
            {msgs.map((m, i) => (
              <div key={i} style={{ alignSelf: m.who === 'me' ? 'flex-end' : 'flex-start', maxWidth: '70%' }}>
                <div style={{
                  padding: '10px 14px',
                  borderRadius: 12,
                  background: m.who === 'me' ? 'var(--ink)' : 'var(--surface-2)',
                  color: m.who === 'me' ? 'var(--bg)' : 'var(--ink)',
                  border: m.who === 'me' ? 'none' : '1px solid var(--border)',
                  fontSize: 13.5,
                }}>{m.text}</div>
              </div>
            ))}
          </div>
          <div style={{ borderTop: '1px solid var(--border)', padding: 12, display: 'flex', gap: 8 }}>
            <input className="input" placeholder="Write a reply…" defaultValue="Sounds good — confirming Tuesday." />
            <button className="btn accent">{I.send}Send</button>
          </div>
        </div>
      </div>
    </Page>
  );
}

// 8. Profile edit
function SeekerProfileEdit() {
  return (
    <Page role="seeker" active="Profile" crumb="SEEKER" title="Edit profile"
      topRight={<><button className="btn ghost">Cancel</button><button className="btn accent">Save changes</button></>}>
      <div style={{ display: 'grid', gridTemplateColumns: '240px 1fr', gap: 18 }}>
        <div className="col" style={{ gap: 4, alignSelf: 'flex-start' }}>
          {['Basics', 'Headline & summary', 'Skills', 'Experience', 'Resume', 'Salary & preferences', 'Account'].map((s, i) => (
            <div key={s} className={'jp-sb-item' + (i === 0 ? ' active' : '')} style={{ padding: '8px 10px' }}>
              <span style={{ fontFamily: 'var(--mono)', fontSize: 11, color: 'var(--muted)', width: 22 }}>{String(i + 1).padStart(2, '0')}</span>
              {s}
            </div>
          ))}
        </div>
        <div className="col" style={{ gap: 16 }}>
          <div className="card">
            <div className="section-h">Basics</div>
            <div className="row" style={{ gap: 16, alignItems: 'flex-start' }}>
              <div className="ph" style={{ width: 80, height: 80, borderRadius: 99 }}>MR</div>
              <div style={{ flex: 1 }}>
                <div className="row" style={{ gap: 12, marginBottom: 12 }}>
                  <Field label="Full name"><input className="input" defaultValue="Maya Reyes" /></Field>
                  <Field label="Phone"><input className="input" defaultValue="+234 801 234 5678" /></Field>
                </div>
                <div className="row" style={{ gap: 12 }}>
                  <Field label="Email"><input className="input" defaultValue="maya@example.com" /></Field>
                  <Field label="Location"><input className="input" defaultValue="Lagos, Nigeria" /></Field>
                </div>
              </div>
            </div>
          </div>

          <div className="card">
            <div className="section-h">Headline &amp; summary</div>
            <Field label="Headline"><input className="input" defaultValue="Senior backend engineer — PHP, MySQL, distributed systems" /></Field>
            <div style={{ height: 12 }} />
            <Field label="Summary"><textarea className="textarea" rows="4" defaultValue="6 years building dependable backend systems for logistics and fintech. I write boring code that scales and mentor engineers into senior roles." /></Field>
          </div>

          <div className="card">
            <div className="section-h">Skills</div>
            <div className="chip-list" style={{ marginBottom: 10 }}>
              {['PHP', 'MySQL', 'AWS', 'Docker', 'Linux', 'Redis', 'PHPUnit', 'CI/CD'].map(s =>
                <span key={s} className="chip on">{s}<span className="muted" style={{ marginLeft: 2 }}>×</span></span>)}
            </div>
            <div className="input-wrap"><span className="ico">{I.plus}</span><input className="input with-ico" placeholder="Add a skill, hit Enter" /></div>
          </div>

          <div className="card">
            <div className="section-h">Resume</div>
            <div className="row" style={{ padding: 14, border: '1.5px dashed var(--border)', borderRadius: 9, gap: 12, background: 'var(--surface-2)' }}>
              <div className="av sq" style={{ background: 'var(--accent-soft)', color: 'var(--accent-ink)' }}>{I.paper}</div>
              <div style={{ flex: 1 }}>
                <div style={{ fontWeight: 500 }}>maya-reyes-resume-2026.pdf</div>
                <div className="muted" style={{ fontSize: 12 }}>410 KB · uploaded May 9, 2026 · PDF</div>
              </div>
              <button className="btn sm">{I.dl}Download</button>
              <button className="btn sm">Replace</button>
            </div>
            <div className="mono muted" style={{ fontSize: 11, marginTop: 8 }}>PDF only · 5 MB max · server-validated</div>
          </div>
        </div>
      </div>
    </Page>
  );
}

Object.assign(window, {
  SeekerDashboard, SeekerJobsBrowse, SeekerJobDetail, SeekerApplications,
  SeekerBookmarks, SeekerAlerts, SeekerMessages, SeekerProfileEdit, JobCard,
});
