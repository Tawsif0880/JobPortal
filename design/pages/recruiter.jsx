// recruiter.jsx — 9 pages

const CLIENTS = [
  { name: 'Northwind Logistics', industry: 'Logistics', jobs: 5,  apps: 84,  placed: 3, since: 'Jan 2025' },
  { name: 'Halcyon Studio',      industry: 'Design',    jobs: 3,  apps: 51,  placed: 2, since: 'Feb 2025' },
  { name: 'Stellaris Bank',      industry: 'Finance',   jobs: 4,  apps: 142, placed: 4, since: 'Sep 2024' },
  { name: 'Verdant Health',      industry: 'Health',    jobs: 2,  apps: 39,  placed: 1, since: 'Apr 2026' },
  { name: 'Mosaic Foods',        industry: 'CPG',       jobs: 1,  apps: 18,  placed: 0, since: 'May 2026' },
];

const CANDIDATES = [
  { name: 'Aisha Bello',     skills: 'PHP · MySQL · AWS',      exp: '6 yrs', loc: 'Lagos',  salary: '₦14M', match: 92, status: 'New' },
  { name: 'Tunde Adeyemi',   skills: 'Node · Postgres · K8s',  exp: '5 yrs', loc: 'Abuja',  salary: '₦12M', match: 88, status: 'Outreached' },
  { name: 'Chinwe Okafor',   skills: 'Figma · UX research',    exp: '4 yrs', loc: 'Remote', salary: '₦9M',  match: 84, status: 'Responded' },
  { name: 'David Mensah',    skills: 'SQL · Python · Tableau', exp: '3 yrs', loc: 'Accra',  salary: '₦7M',  match: 79, status: 'New' },
  { name: 'Fatima Sule',     skills: 'PHP · Laravel · MySQL',  exp: '7 yrs', loc: 'Lagos',  salary: '₦16M', match: 91, status: 'Outreached' },
  { name: 'Ibrahim Yusuf',   skills: 'AWS · K8s · Terraform',  exp: '5 yrs', loc: 'Remote', salary: '₦15M', match: 86, status: 'New' },
];

// 1. Dashboard
function RecruiterDashboard() {
  return (
    <Page role="recruiter" active="Dashboard" crumb="RECRUITER · BRIDGEPOINT TALENT" title="Dashboard"
      topRight={<><button className="btn">{I.send}Outreach</button><button className="btn accent">{I.plus}Post for a client</button></>}>
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(4, 1fr)', gap: 12, marginBottom: 16 }}>
        <Stat k="Active clients" v="5" d="+1 this month" dir="up" />
        <Stat k="Open jobs" v="15" d="across 5 clients" />
        <Stat k="In pipeline" v="48" d="11 in interview" />
        <Stat k="Placed (90d)" v="10" d="₦14M avg fee" />
      </div>

      <div style={{ display: 'grid', gridTemplateColumns: '1.4fr 1fr', gap: 16 }}>
        <div className="card flush">
          <div className="card-h"><h3>Pipeline by client</h3>
            <button className="btn ghost sm" style={{ marginLeft: 'auto' }}>Open pipeline</button></div>
          <table className="tbl">
            <thead><tr><th>Client</th><th>Open roles</th><th>Sourced</th><th>Interview</th><th>Offer</th><th>Placed</th></tr></thead>
            <tbody>
              {CLIENTS.map((c, i) => (
                <tr key={i}>
                  <td><div className="row" style={{ gap: 10 }}><Avatar name={c.name} kind="sq" /><span style={{ fontWeight: 500 }}>{c.name}</span></div></td>
                  <td className="num">{c.jobs}</td>
                  <td className="num">{c.apps}</td>
                  <td className="num">{Math.max(1, Math.floor(c.apps / 9))}</td>
                  <td className="num">{Math.max(0, Math.floor(c.apps / 30))}</td>
                  <td className="num">{c.placed}</td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        <div className="col" style={{ gap: 16 }}>
          <div className="card">
            <div className="section-h">Outreach this week</div>
            <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr 1fr', gap: 8 }}>
              <Stat k="Sent" v="42" />
              <Stat k="Read" v="31" />
              <Stat k="Replied" v="14" />
            </div>
            <div className="mono muted" style={{ marginTop: 10, fontSize: 11 }}>Response rate · 33%</div>
          </div>
          <div className="card">
            <div className="section-h">Upcoming interviews</div>
            {[
              ['Aisha Bello',   'Tue 2:00pm', 'Northwind · Backend'],
              ['Tunde Adeyemi', 'Wed 10:00am', 'Northwind · Backend'],
              ['Chinwe Okafor', 'Wed 3:00pm', 'Halcyon · Designer'],
            ].map((r, i) => (
              <div key={i} className="row" style={{ padding: '8px 0', borderTop: i ? '1px solid var(--border-2)' : 'none', gap: 10 }}>
                <Avatar name={r[0]} />
                <div style={{ flex: 1, minWidth: 0 }}>
                  <div style={{ fontSize: 13, fontWeight: 500 }}>{r[0]}</div>
                  <div className="muted" style={{ fontSize: 12 }}>{r[2]}</div>
                </div>
                <span className="mono" style={{ fontSize: 12 }}>{r[1]}</span>
              </div>
            ))}
          </div>
        </div>
      </div>
    </Page>
  );
}

// 2. Clients
function RecruiterClients() {
  return (
    <Page role="recruiter" active="Clients" crumb="RECRUITER" title="Clients"
      topRight={<button className="btn accent">{I.plus}Add client</button>}>
      <div className="row" style={{ marginBottom: 12, gap: 8 }}>
        <span className="chip on">All ({CLIENTS.length})</span>
        <span className="chip">Linked (3)</span>
        <span className="chip">Standalone (2)</span>
        <div className="input-wrap" style={{ marginLeft: 'auto', width: 240 }}>
          <span className="ico">{I.search}</span><input className="input with-ico" placeholder="Search clients" />
        </div>
      </div>
      <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr 1fr', gap: 12 }}>
        {CLIENTS.map((c, i) => (
          <div key={i} className="card">
            <div className="row" style={{ gap: 12, marginBottom: 12 }}>
              <div className="av lg sq" style={{ background: 'var(--surface-2)' }}>{c.name[0]}</div>
              <div style={{ flex: 1, minWidth: 0 }}>
                <div className="row" style={{ gap: 6 }}>
                  <span style={{ fontWeight: 500 }}>{c.name}</span>
                  {i < 3 && <Pill kind="ok" dot={false}>Linked</Pill>}
                </div>
                <div className="muted" style={{ fontSize: 12 }}>{c.industry} · since {c.since}</div>
              </div>
              <button className="btn icon ghost sm">{I.more}</button>
            </div>
            <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr 1fr', gap: 8 }}>
              <div><div className="mono muted" style={{ fontSize: 11 }}>OPEN</div><div className="mono" style={{ fontSize: 18 }}>{c.jobs}</div></div>
              <div><div className="mono muted" style={{ fontSize: 11 }}>APPS</div><div className="mono" style={{ fontSize: 18 }}>{c.apps}</div></div>
              <div><div className="mono muted" style={{ fontSize: 11 }}>PLACED</div><div className="mono" style={{ fontSize: 18 }}>{c.placed}</div></div>
            </div>
            <div className="row" style={{ gap: 6, marginTop: 12 }}>
              <button className="btn sm grow" style={{ justifyContent: 'center' }}>View jobs</button>
              <button className="btn sm grow" style={{ justifyContent: 'center' }}>Post for client</button>
            </div>
          </div>
        ))}
      </div>
    </Page>
  );
}

// 3. Jobs list (recruiter-side, filtered by client)
function RecruiterJobsList() {
  const rows = [
    { t: 'Senior Backend Engineer', client: 'Northwind Logistics', cat: 'Engineering', apps: 47, status: 'Active' },
    { t: 'DevOps Engineer (Contract)', client: 'Northwind Logistics', cat: 'Engineering', apps: 12, status: 'Active' },
    { t: 'Product Designer', client: 'Halcyon Studio', cat: 'Design', apps: 31, status: 'Active' },
    { t: 'Senior Designer', client: 'Halcyon Studio', cat: 'Design', apps: 12, status: 'Active' },
    { t: 'Data Analyst', client: 'Stellaris Bank', cat: 'Data', apps: 88, status: 'Active' },
    { t: 'Risk Analyst', client: 'Stellaris Bank', cat: 'Data', apps: 24, status: 'Active' },
    { t: 'Director, Operations', client: 'Verdant Health', cat: 'Operations', apps: 9, status: 'Draft' },
    { t: 'Food Scientist', client: 'Mosaic Foods', cat: 'R&D', apps: 18, status: 'Active' },
  ];
  return (
    <Page role="recruiter" active="Jobs" crumb="RECRUITER" title="Jobs across clients"
      topRight={<button className="btn accent">{I.plus}New posting</button>}>
      <div className="row" style={{ marginBottom: 12, gap: 8 }}>
        <select className="select" style={{ width: 200 }}><option>All clients</option>{CLIENTS.map(c => <option key={c.name}>{c.name}</option>)}</select>
        <select className="select" style={{ width: 160 }}><option>All statuses</option><option>Active</option><option>Draft</option><option>Closed</option></select>
        <select className="select" style={{ width: 160 }}><option>All categories</option><option>Engineering</option><option>Design</option></select>
        <span className="muted mono" style={{ marginLeft: 'auto', fontSize: 12 }}>{rows.length} jobs</span>
      </div>
      <div className="card flush">
        <table className="tbl">
          <thead><tr><th>Role</th><th>Client</th><th>Category</th><th>Apps</th><th>Status</th><th></th></tr></thead>
          <tbody>
            {rows.map((r, i) => (
              <tr key={i}>
                <td style={{ fontWeight: 500 }}>{r.t}</td>
                <td><div className="row" style={{ gap: 8 }}><Avatar name={r.client} /><span>{r.client}</span></div></td>
                <td>{r.cat}</td>
                <td className="num">{r.apps}</td>
                <td><Pill kind={statusKind(r.status)}>{r.status}</Pill></td>
                <td className="row" style={{ gap: 4 }}>
                  <button className="btn sm">View</button>
                  <button className="btn icon ghost sm">{I.more}</button>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </Page>
  );
}

// 4. Job form (recruiter, with client selector)
function RecruiterJobForm() {
  return (
    <Page role="recruiter" active="Jobs" crumb="RECRUITER · JOBS" title="Post on behalf of client"
      topRight={<><button className="btn ghost">Cancel</button><button className="btn">Save draft</button><button className="btn accent">Publish</button></>}>
      <div style={{ display: 'grid', gridTemplateColumns: '1fr 320px', gap: 18 }}>
        <div className="col" style={{ gap: 16 }}>
          <div className="card">
            <div className="section-h">Client</div>
            <Field label="Posting on behalf of">
              <select className="select" defaultValue="Northwind Logistics">{CLIENTS.map(c => <option key={c.name}>{c.name}</option>)}</select>
            </Field>
            <div className="mono muted" style={{ fontSize: 11, marginTop: 8 }}>Job will appear on Northwind's company profile and is attributable to you.</div>
          </div>
          <div className="card">
            <div className="section-h">Basics</div>
            <Field label="Job title"><input className="input" defaultValue="Mid-level Backend Engineer" /></Field>
            <div style={{ height: 12 }} />
            <div className="row" style={{ gap: 12 }}>
              <Field label="Category"><select className="select"><option>Engineering</option></select></Field>
              <Field label="Job type"><select className="select"><option>Full-time</option></select></Field>
              <Field label="Experience"><select className="select"><option>Mid</option></select></Field>
            </div>
            <div style={{ height: 12 }} />
            <div className="row" style={{ gap: 12 }}>
              <Field label="Location"><input className="input" defaultValue="Lagos · Hybrid" /></Field>
              <Field label="Deadline"><input className="input" defaultValue="Jun 15, 2026" /></Field>
            </div>
          </div>
          <div className="card">
            <div className="section-h">Description &amp; requirements</div>
            <textarea className="textarea" rows="6" placeholder="Describe the role…" defaultValue="On behalf of Northwind, we're looking for a backend engineer to join the logistics dispatch team…" />
            <div style={{ height: 12 }} />
            <textarea className="textarea" rows="4" placeholder="Requirements" defaultValue="• 3+ years PHP / MySQL\n• Strong SQL fundamentals\n• Comfort with AWS or similar cloud" />
          </div>
        </div>
        <div className="col" style={{ gap: 16, alignSelf: 'flex-start' }}>
          <div className="card">
            <div className="section-h">Salary &amp; fee</div>
            <div className="row" style={{ gap: 12 }}>
              <Field label="Min"><input className="input" defaultValue="₦7M" /></Field>
              <Field label="Max"><input className="input" defaultValue="₦10M" /></Field>
            </div>
            <div style={{ height: 12 }} />
            <Field label="Recruiter fee"><input className="input" defaultValue="15% of base" /></Field>
          </div>
          <div className="card">
            <div className="section-h">Distribution</div>
            <label className="row" style={{ gap: 8, marginBottom: 6 }}><input type="checkbox" defaultChecked /> Public listing</label>
            <label className="row" style={{ gap: 8, marginBottom: 6 }}><input type="checkbox" defaultChecked /> Auto-outreach matched candidates</label>
            <label className="row" style={{ gap: 8 }}><input type="checkbox" /> Featured slot (₦5k)</label>
          </div>
        </div>
      </div>
    </Page>
  );
}

// 5. Candidate search (AJAX)
function RecruiterCandidateSearch() {
  return (
    <Page role="recruiter" active="Candidate Search" crumb="RECRUITER" title="Search candidates"
      topRight={<button className="btn">Save search</button>}>
      <div style={{ display: 'grid', gridTemplateColumns: '260px 1fr', gap: 18, height: 'calc(100% - 8px)' }}>
        <aside className="card" style={{ padding: 16, alignSelf: 'flex-start' }}>
          <div className="section-h">Search criteria</div>
          <Field label="Keyword / skill">
            <div className="input-wrap"><span className="ico">{I.search}</span><input className="input with-ico" defaultValue="php, mysql" /></div>
          </Field>
          <div style={{ height: 10 }} />
          <Field label="Job title contains"><input className="input" defaultValue="backend" /></Field>
          <div style={{ height: 10 }} />
          <Field label="Location"><input className="input" defaultValue="Lagos / Remote" /></Field>
          <div style={{ height: 10 }} />
          <Field label="Min experience">
            <div className="chip-list"><span className="chip">0</span><span className="chip">2</span><span className="chip on">4</span><span className="chip">6</span><span className="chip">8+</span></div>
          </Field>
          <div style={{ height: 10 }} />
          <Field label="Expected salary (₦M)">
            <div className="row" style={{ gap: 8 }}>
              <input className="input" defaultValue="6" />
              <span className="muted">—</span>
              <input className="input" defaultValue="18" />
            </div>
          </Field>
          <div className="divider" />
          <div className="col" style={{ gap: 8 }}>
            <label className="row" style={{ gap: 8, fontSize: 12.5 }}><input type="checkbox" defaultChecked /> Open to opportunities</label>
            <label className="row" style={{ gap: 8, fontSize: 12.5 }}><input type="checkbox" /> Has resume uploaded</label>
            <label className="row" style={{ gap: 8, fontSize: 12.5 }}><input type="checkbox" /> Not contacted in 30d</label>
          </div>
          <button className="btn primary" style={{ marginTop: 14, width: '100%', justifyContent: 'center' }}>Search</button>
          <div className="mono muted" style={{ fontSize: 10.5, marginTop: 10, textTransform: 'uppercase', letterSpacing: '0.08em' }}>↻ AJAX · live results</div>
        </aside>

        <div style={{ overflow: 'hidden' }}>
          <div className="row" style={{ marginBottom: 12 }}>
            <span><b className="tab-num">316</b> candidates · sorted by <a href="#" style={{ color: 'var(--accent-ink)' }}>match</a></span>
            <div className="row" style={{ marginLeft: 'auto', gap: 6 }}>
              <button className="btn sm">Select all</button>
              <button className="btn sm">{I.send}Bulk outreach</button>
            </div>
          </div>
          <div className="card flush">
            <table className="tbl">
              <thead><tr><th></th><th>Candidate</th><th>Skills</th><th>Exp.</th><th>Location</th><th>Expected</th><th>Match</th><th>Status</th><th></th></tr></thead>
              <tbody>
                {CANDIDATES.map((c, i) => (
                  <tr key={i}>
                    <td><input type="checkbox" /></td>
                    <td>
                      <div className="row" style={{ gap: 10 }}>
                        <Avatar name={c.name} />
                        <div>
                          <div style={{ fontWeight: 500 }}>{c.name}</div>
                          <div className="muted" style={{ fontSize: 11.5 }}>Open to opportunities</div>
                        </div>
                      </div>
                    </td>
                    <td className="mono" style={{ fontSize: 12 }}>{c.skills}</td>
                    <td>{c.exp}</td>
                    <td>{c.loc}</td>
                    <td className="mono">{c.salary}</td>
                    <td><Pill kind={c.match >= 85 ? 'ok' : ''}>{c.match}%</Pill></td>
                    <td><Pill kind={c.status === 'Responded' ? 'ok' : c.status === 'Outreached' ? 'info' : ''}>{c.status}</Pill></td>
                    <td><button className="btn sm">{I.send}Reach out</button></td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </Page>
  );
}

// 6. Outreach
function RecruiterOutreach() {
  const items = [
    { name: 'Aisha Bello',     subject: 'Senior Backend role at Northwind',  sent: 'May 14', status: 'Responded', preview: 'Thanks — happy to chat. Tue 2pm works.' },
    { name: 'Tunde Adeyemi',   subject: 'Backend opening at Northwind',      sent: 'May 13', status: 'Read',      preview: '—' },
    { name: 'Fatima Sule',     subject: 'Senior Backend role at Northwind',  sent: 'May 13', status: 'Sent',      preview: '—' },
    { name: 'Chinwe Okafor',   subject: 'Product Designer at Halcyon',       sent: 'May 10', status: 'Responded', preview: 'Yes — I\'d like to learn more.' },
    { name: 'David Mensah',    subject: 'Data Analyst at Stellaris',         sent: 'May 9',  status: 'Read',      preview: '—' },
    { name: 'Ibrahim Yusuf',   subject: 'DevOps contract — Northwind',       sent: 'May 8',  status: 'Sent',      preview: '—' },
  ];
  return (
    <Page role="recruiter" active="Outreach" crumb="RECRUITER" title="Outreach"
      topRight={<button className="btn accent">{I.plus}New message</button>}>
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(4, 1fr)', gap: 12, marginBottom: 16 }}>
        <Stat k="Sent (30d)" v="124" />
        <Stat k="Read rate"  v="73%" d="industry avg 64%" dir="up" />
        <Stat k="Response rate" v="33%" d="industry avg 22%" dir="up" />
        <Stat k="Avg first reply" v="11h" />
      </div>
      <div className="card flush">
        <div className="card-h">
          <h3>Recent outreach</h3>
          <div className="row" style={{ marginLeft: 'auto', gap: 6 }}>
            <span className="chip on">All</span>
            <span className="chip">Responded</span>
            <span className="chip">Read</span>
            <span className="chip">Sent</span>
          </div>
        </div>
        <table className="tbl">
          <thead><tr><th>Candidate</th><th>Subject</th><th>Preview</th><th>Sent</th><th>Status</th><th></th></tr></thead>
          <tbody>
            {items.map((m, i) => (
              <tr key={i}>
                <td><div className="row" style={{ gap: 10 }}><Avatar name={m.name} /><span style={{ fontWeight: 500 }}>{m.name}</span></div></td>
                <td>{m.subject}</td>
                <td className="muted" style={{ fontSize: 12.5, maxWidth: 280, overflow: 'hidden', textOverflow: 'ellipsis', whiteSpace: 'nowrap' }}>{m.preview}</td>
                <td className="num muted">{m.sent}</td>
                <td><Pill kind={m.status === 'Responded' ? 'ok' : m.status === 'Read' ? 'info' : ''}>{m.status}</Pill></td>
                <td><button className="btn sm">Open thread</button></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </Page>
  );
}

// 7. Pipeline (kanban)
function RecruiterPipeline() {
  const cols = [
    { name: 'Sourced',     n: 22, items: [['Ibrahim Yusuf', 'Northwind · Backend', 86], ['David Mensah', 'Stellaris · Data', 79], ['Joy Adekunle', 'Halcyon · Designer', 81]] },
    { name: 'Outreached',  n: 14, items: [['Tunde Adeyemi', 'Northwind · Backend', 88], ['Fatima Sule',   'Northwind · Backend', 91]] },
    { name: 'Responded',   n: 8,  items: [['Chinwe Okafor', 'Halcyon · Designer', 84], ['Sarah Nwoke',   'Verdant · Ops Mgr',  77]] },
    { name: 'Interview',   n: 5,  items: [['Aisha Bello',   'Northwind · Backend', 92], ['Kemi Olatunji', 'Stellaris · Risk',  85]] },
    { name: 'Offer',       n: 2,  items: [['Bashir Lawal',  'Mosaic · Food Sci.', 88]] },
    { name: 'Placed',      n: 10, items: [['Emeka Obi',     'Halcyon · Designer · ₦9M',  90]] },
  ];
  return (
    <Page role="recruiter" active="Pipeline" crumb="RECRUITER" title="Candidate pipeline"
      topRight={<><select className="select" style={{ width: 200 }}><option>All clients</option></select><button className="btn">{I.dl}Export</button></>}>
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(6, 1fr)', gap: 10, height: 'calc(100% - 10px)' }}>
        {cols.map((c, i) => (
          <div key={i} style={{ background: 'var(--surface-2)', border: '1px solid var(--border)', borderRadius: 10, padding: 10, display: 'flex', flexDirection: 'column' }}>
            <div className="row" style={{ justifyContent: 'space-between', marginBottom: 8 }}>
              <span style={{ fontWeight: 500, fontSize: 13 }}>{c.name}</span>
              <span className="mono muted" style={{ fontSize: 11 }}>{c.n}</span>
            </div>
            <div className="col" style={{ gap: 8, overflow: 'auto' }}>
              {c.items.map((it, j) => (
                <div key={j} className="card" style={{ padding: 10 }}>
                  <div className="row" style={{ gap: 8 }}>
                    <Avatar name={it[0]} />
                    <div style={{ minWidth: 0, flex: 1 }}>
                      <div style={{ fontSize: 12.5, fontWeight: 500 }}>{it[0]}</div>
                      <div className="muted" style={{ fontSize: 11 }}>{it[1]}</div>
                    </div>
                  </div>
                  <div className="row" style={{ marginTop: 8, justifyContent: 'space-between' }}>
                    <Pill kind={it[2] >= 85 ? 'ok' : ''} dot={false}>{it[2]}%</Pill>
                    <span className="muted mono" style={{ fontSize: 10.5 }}>{j === 0 ? '2d' : '4d'}</span>
                  </div>
                </div>
              ))}
              <button className="btn ghost sm" style={{ justifyContent: 'center', borderStyle: 'dashed', borderColor: 'var(--border)' }}>{I.plus}Add</button>
            </div>
          </div>
        ))}
      </div>
    </Page>
  );
}

// 8. Analytics
function RecruiterAnalytics() {
  return (
    <Page role="recruiter" active="Analytics" crumb="RECRUITER" title="Analytics"
      topRight={<><select className="select"><option>Last 90 days</option></select><button className="btn">{I.dl}Per-client report</button></>}>
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(4, 1fr)', gap: 12, marginBottom: 16 }}>
        <Stat k="Outreach sent" v="412" d="+24% vs prev." dir="up" />
        <Stat k="Response rate" v="33%" />
        <Stat k="Placements" v="10" d="₦142M total fee" />
        <Stat k="Avg time-to-fill" v="22d" d="-4d vs prev." dir="up" />
      </div>
      <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 16 }}>
        <div className="card">
          <div className="section-h">Funnel — across all clients</div>
          <Funnel steps={[
            { label: 'Sourced', n: 412 }, { label: 'Outreached', n: 412 },
            { label: 'Responded', n: 136 }, { label: 'Interview', n: 58 },
            { label: 'Placed', n: 10 },
          ]} />
        </div>
        <div className="card">
          <div className="section-h">Placements over time</div>
          <div style={{ height: 180 }}><SparkLine points={[10, 14, 12, 22, 18, 28, 24, 35, 30, 42, 48, 56]} /></div>
        </div>
      </div>
      <div className="card flush" style={{ marginTop: 16 }}>
        <div className="card-h"><h3>Per-client performance</h3></div>
        <table className="tbl">
          <thead><tr><th>Client</th><th>Open</th><th>Sourced</th><th>Interview</th><th>Placed</th><th>Time-to-fill</th><th>Fee earned</th></tr></thead>
          <tbody>
            {CLIENTS.map((c, i) => (
              <tr key={i}>
                <td><div className="row" style={{ gap: 10 }}><Avatar name={c.name} /><span style={{ fontWeight: 500 }}>{c.name}</span></div></td>
                <td className="num">{c.jobs}</td>
                <td className="num">{c.apps}</td>
                <td className="num">{Math.max(1, Math.floor(c.apps / 9))}</td>
                <td className="num">{c.placed}</td>
                <td className="num">{[18, 22, 25, 30, '—'][i]}d</td>
                <td className="mono">₦{[42, 28, 56, 14, 0][i]}M</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </Page>
  );
}

// 9. Profile edit (recruiter / agency)
function RecruiterProfileEdit() {
  return (
    <Page role="recruiter" active="Profile" crumb="RECRUITER" title="Agency profile"
      topRight={<><button className="btn ghost">Cancel</button><button className="btn accent">Save</button></>}>
      <div style={{ display: 'grid', gridTemplateColumns: '1fr 320px', gap: 18 }}>
        <div className="col" style={{ gap: 16 }}>
          <div className="card">
            <div className="row" style={{ gap: 16, alignItems: 'flex-start' }}>
              <div className="ph" style={{ width: 80, height: 80, borderRadius: 14 }}>logo</div>
              <div style={{ flex: 1 }}>
                <div className="row" style={{ gap: 12, marginBottom: 12 }}>
                  <Field label="Agency name"><input className="input" defaultValue="Bridgepoint Talent" /></Field>
                  <Field label="Specialization"><input className="input" defaultValue="Engineering & Product · Africa" /></Field>
                </div>
                <div className="row" style={{ gap: 12 }}>
                  <Field label="Website"><input className="input" defaultValue="https://bridgepoint.example" /></Field>
                  <Field label="Founded"><input className="input" defaultValue="2021" /></Field>
                </div>
              </div>
            </div>
          </div>
          <div className="card">
            <div className="section-h">Description</div>
            <textarea className="textarea" rows="5" defaultValue="We place engineering, product, and design leaders into scaling African tech companies. Our placements stay an average of 2.7 years." />
          </div>
          <div className="card">
            <div className="section-h">Recruiters on team</div>
            <div className="col" style={{ gap: 10 }}>
              {[
                ['Idris Okafor', 'Founder · Engineering placements'],
                ['Sade Adetola', 'Senior Recruiter · Product placements'],
                ['Kunle Ojo',    'Associate · Sourcing'],
              ].map(r => (
                <div key={r[0]} className="row" style={{ gap: 10 }}>
                  <Avatar name={r[0]} />
                  <div style={{ flex: 1 }}>
                    <div style={{ fontWeight: 500, fontSize: 13 }}>{r[0]}</div>
                    <div className="muted" style={{ fontSize: 12 }}>{r[1]}</div>
                  </div>
                  <button className="btn ghost sm">{I.more}</button>
                </div>
              ))}
            </div>
          </div>
        </div>
        <div className="col" style={{ gap: 16, alignSelf: 'flex-start' }}>
          <div className="card">
            <div className="section-h">Verification</div>
            <div className="row" style={{ gap: 8, marginBottom: 8 }}><Pill kind="ok">Approved</Pill><span className="muted" style={{ fontSize: 12 }}>by admin · Mar 14, 2026</span></div>
            <div className="muted" style={{ fontSize: 12 }}>Your agency can post on behalf of linked clients and contact candidates.</div>
          </div>
          <div className="card">
            <div className="section-h">Placement record</div>
            <div className="row" style={{ justifyContent: 'space-between', fontSize: 13, marginBottom: 6 }}><span className="muted">Lifetime placements</span><span className="mono">38</span></div>
            <div className="row" style={{ justifyContent: 'space-between', fontSize: 13, marginBottom: 6 }}><span className="muted">Active clients</span><span className="mono">5</span></div>
            <div className="row" style={{ justifyContent: 'space-between', fontSize: 13 }}><span className="muted">Retention (12mo)</span><span className="mono">94%</span></div>
          </div>
        </div>
      </div>
    </Page>
  );
}

Object.assign(window, {
  RecruiterDashboard, RecruiterClients, RecruiterJobsList, RecruiterJobForm,
  RecruiterCandidateSearch, RecruiterOutreach, RecruiterPipeline,
  RecruiterAnalytics, RecruiterProfileEdit, CLIENTS, CANDIDATES,
});
