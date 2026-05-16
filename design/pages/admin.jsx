// admin.jsx — 8 pages

// 1. Admin dashboard
function AdminDashboard() {
  return (
    <Page role="admin" active="Dashboard" crumb="ADMIN" title="Platform overview"
      topRight={<><button className="btn">{I.dl}Monthly report</button><button className="btn accent">{I.plus}Announcement</button></>}>
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(4, 1fr)', gap: 12, marginBottom: 16 }}>
        <Stat k="Seekers" v="12,431" d="+312 this week" dir="up" />
        <Stat k="Employers" v="184" d="8 pending approval" dir="up" />
        <Stat k="Recruiters" v="46" d="3 pending approval" />
        <Stat k="Active jobs" v="2,431" d="148 today · 1,206 apps" />
      </div>

      <div style={{ display: 'grid', gridTemplateColumns: '1.4fr 1fr', gap: 16 }}>
        <div className="card">
          <div className="section-h">Growth — last 12 weeks</div>
          <div style={{ height: 200 }}><SparkLine points={[12, 18, 16, 22, 28, 26, 35, 42, 38, 52, 60, 72]} /></div>
          <div className="row" style={{ justifyContent: 'space-between', fontSize: 11, color: 'var(--muted)', fontFamily: 'var(--mono)' }}>
            <span>Wk 1</span><span>Wk 6</span><span>Wk 12</span>
          </div>
        </div>
        <div className="card">
          <div className="section-h">Pending queues</div>
          {[
            ['Employer approvals', 8, 'bag'],
            ['Recruiter approvals', 3, 'users'],
            ['Open complaints', 5, 'flag'],
            ['Reported jobs', 2, 'paper'],
          ].map((r, i) => (
            <div key={i} className="row" style={{ padding: '10px 0', borderTop: i ? '1px solid var(--border-2)' : 'none', gap: 10 }}>
              <span style={{ color: 'var(--ink-2)' }}>{I[r[2]]}</span>
              <span style={{ flex: 1, fontSize: 13 }}>{r[0]}</span>
              <span className="mono" style={{ fontSize: 16, color: r[1] > 0 ? 'var(--ink)' : 'var(--muted)' }}>{r[1]}</span>
              <button className="btn sm">Review</button>
            </div>
          ))}
        </div>
      </div>

      <div className="row" style={{ gap: 16, marginTop: 16 }}>
        <div className="card grow">
          <div className="section-h">Jobs by category</div>
          {[['Engineering', 642, 26], ['Operations', 411, 17], ['Sales', 368, 15], ['Design', 284, 12], ['Data', 244, 10], ['Finance', 232, 10], ['Other', 250, 10]].map((r, i) => (
            <div key={i} style={{ marginBottom: 8 }}>
              <div className="row" style={{ justifyContent: 'space-between', fontSize: 12.5 }}>
                <span>{r[0]}</span>
                <span><span className="mono">{r[1].toLocaleString()}</span> <span className="muted mono" style={{ fontSize: 11 }}>({r[2]}%)</span></span>
              </div>
              <div style={{ height: 6, background: 'var(--surface-2)', borderRadius: 99, marginTop: 4 }}>
                <div style={{ width: `${r[2] * 3.6}%`, height: '100%', background: 'var(--accent)', borderRadius: 99 }} />
              </div>
            </div>
          ))}
        </div>
        <div className="card grow">
          <div className="section-h">Top employers (by hires, 30d)</div>
          <table className="tbl"><tbody>
            {[
              ['Northwind Logistics', 12, 47],
              ['Stellaris Bank', 9, 88],
              ['Halcyon Studio', 6, 51],
              ['Verdant Health', 4, 39],
              ['Mosaic Foods', 2, 18],
            ].map((r, i) => (
              <tr key={i}>
                <td><div className="row" style={{ gap: 10 }}><Avatar name={r[0]} /><span style={{ fontWeight: 500 }}>{r[0]}</span></div></td>
                <td className="num" style={{ width: 80 }}>{r[1]} hires</td>
                <td className="num muted" style={{ textAlign: 'right' }}>{r[2]} active apps</td>
              </tr>
            ))}
          </tbody></table>
        </div>
      </div>
    </Page>
  );
}

// 2. Employers (approvals)
function AdminEmployers() {
  const rows = [
    { co: 'Mosaic Foods',          industry: 'CPG',         submitted: 'May 14', status: 'Pending',  jobs: 0,  apps: 0 },
    { co: 'Greenfield Renewables', industry: 'Energy',      submitted: 'May 13', status: 'Pending',  jobs: 0,  apps: 0 },
    { co: 'Argo Insurance',        industry: 'Insurance',   submitted: 'May 12', status: 'Pending',  jobs: 0,  apps: 0 },
    { co: 'Northwind Logistics',   industry: 'Logistics',   submitted: 'Apr 02', status: 'Approved', jobs: 12, apps: 187 },
    { co: 'Halcyon Studio',        industry: 'Design',      submitted: 'Mar 18', status: 'Approved', jobs: 5,  apps: 92 },
    { co: 'Stellaris Bank',        industry: 'Finance',     submitted: 'Feb 20', status: 'Approved', jobs: 8,  apps: 213 },
    { co: 'Verdant Health',        industry: 'Health',      submitted: 'Apr 08', status: 'Approved', jobs: 2,  apps: 39 },
  ];
  return (
    <Page role="admin" active="Employers" crumb="ADMIN" title="Employers"
      topRight={<button className="btn">{I.dl}Export</button>}>
      <div className="row" style={{ marginBottom: 12, gap: 8 }}>
        <span className="chip on">All ({rows.length})</span>
        <span className="chip">Pending (3)</span>
        <span className="chip">Approved (4)</span>
        <span className="chip">Rejected (0)</span>
        <div className="input-wrap" style={{ marginLeft: 'auto', width: 240 }}>
          <span className="ico">{I.search}</span><input className="input with-ico" placeholder="Search employers" />
        </div>
      </div>
      <div className="card flush">
        <table className="tbl">
          <thead><tr><th>Company</th><th>Industry</th><th>Submitted</th><th>Jobs</th><th>Apps</th><th>Status</th><th></th></tr></thead>
          <tbody>
            {rows.map((r, i) => (
              <tr key={i}>
                <td><div className="row" style={{ gap: 10 }}><Avatar name={r.co} kind="sq" /><div><div style={{ fontWeight: 500 }}>{r.co}</div><div className="muted" style={{ fontSize: 11.5 }}>{r.co.toLowerCase().replace(/\s+/g, '')}.example</div></div></div></td>
                <td>{r.industry}</td>
                <td className="num muted">{r.submitted}</td>
                <td className="num">{r.jobs}</td>
                <td className="num">{r.apps}</td>
                <td><Pill kind={statusKind(r.status)}>{r.status}</Pill></td>
                <td>
                  {r.status === 'Pending' ? (
                    <div className="row" style={{ gap: 4 }}>
                      <button className="btn sm" style={{ borderColor: 'var(--bad)', color: 'var(--bad)' }}>Reject</button>
                      <button className="btn sm accent">Approve</button>
                    </div>
                  ) : (
                    <div className="row" style={{ gap: 4 }}><button className="btn sm">View</button><button className="btn icon ghost sm">{I.more}</button></div>
                  )}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </Page>
  );
}

// 3. Recruiters (approvals)
function AdminRecruiters() {
  const rows = [
    { agency: 'CrescentHR',           special: 'Operations · Africa',    submitted: 'May 14', status: 'Pending',  clients: 0, placed: 0 },
    { agency: 'Northwave Talent',     special: 'Finance · Lagos',        submitted: 'May 13', status: 'Pending',  clients: 0, placed: 0 },
    { agency: 'PixelHire',            special: 'Design · Remote',        submitted: 'May 12', status: 'Pending',  clients: 0, placed: 0 },
    { agency: 'Bridgepoint Talent',   special: 'Engineering · Africa',   submitted: 'Mar 14', status: 'Approved', clients: 5, placed: 10 },
    { agency: 'Catalyst Search',      special: 'Sales · Africa',         submitted: 'Feb 02', status: 'Approved', clients: 3, placed: 6 },
  ];
  return (
    <Page role="admin" active="Recruiters" crumb="ADMIN" title="Recruiters">
      <div className="row" style={{ marginBottom: 12, gap: 8 }}>
        <span className="chip on">All ({rows.length})</span>
        <span className="chip">Pending (3)</span>
        <span className="chip">Approved (2)</span>
      </div>
      <div className="card flush">
        <table className="tbl">
          <thead><tr><th>Agency</th><th>Specialization</th><th>Submitted</th><th>Clients</th><th>Placed</th><th>Status</th><th></th></tr></thead>
          <tbody>
            {rows.map((r, i) => (
              <tr key={i}>
                <td><div className="row" style={{ gap: 10 }}><Avatar name={r.agency} kind="sq" /><span style={{ fontWeight: 500 }}>{r.agency}</span></div></td>
                <td>{r.special}</td>
                <td className="num muted">{r.submitted}</td>
                <td className="num">{r.clients}</td>
                <td className="num">{r.placed}</td>
                <td><Pill kind={statusKind(r.status)}>{r.status}</Pill></td>
                <td>
                  {r.status === 'Pending' ? (
                    <div className="row" style={{ gap: 4 }}>
                      <button className="btn sm" style={{ borderColor: 'var(--bad)', color: 'var(--bad)' }}>Reject</button>
                      <button className="btn sm accent">Approve</button>
                    </div>
                  ) : <button className="btn sm">View</button>}
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </Page>
  );
}

// 4. Seekers
function AdminSeekers() {
  const rows = [
    { name: 'Maya Reyes',     email: 'maya@example.com',      joined: 'Apr 02', apps: 7,  active: true,  verified: true },
    { name: 'Aisha Bello',    email: 'aisha@example.com',     joined: 'Mar 18', apps: 12, active: true,  verified: true },
    { name: 'Tunde Adeyemi',  email: 'tunde@example.com',     joined: 'Mar 12', apps: 9,  active: true,  verified: false },
    { name: 'Chinwe Okafor',  email: 'chinwe@example.com',    joined: 'Feb 28', apps: 5,  active: true,  verified: true },
    { name: 'David Mensah',   email: 'd.mensah@example.com',  joined: 'Feb 14', apps: 3,  active: true,  verified: true },
    { name: 'Fatima Sule',    email: 'f.sule@example.com',    joined: 'Jan 30', apps: 14, active: true,  verified: true },
    { name: 'Spam Account',   email: 'qq@disposable.io',      joined: 'May 10', apps: 0,  active: false, verified: false },
  ];
  return (
    <Page role="admin" active="Seekers" crumb="ADMIN" title="Job seekers"
      topRight={<button className="btn">{I.dl}Export CSV</button>}>
      <div className="row" style={{ marginBottom: 12, gap: 8 }}>
        <div className="input-wrap" style={{ width: 280 }}>
          <span className="ico">{I.search}</span>
          <input className="input with-ico" placeholder="Search by name, email, skill" />
        </div>
        <select className="select" style={{ width: 160 }}><option>All statuses</option></select>
        <span className="muted mono" style={{ marginLeft: 'auto', fontSize: 12 }}>12,431 total seekers</span>
      </div>
      <div className="card flush">
        <table className="tbl">
          <thead><tr><th>Seeker</th><th>Email</th><th>Joined</th><th>Applications</th><th>Verified</th><th>Active</th><th></th></tr></thead>
          <tbody>
            {rows.map((r, i) => (
              <tr key={i}>
                <td><div className="row" style={{ gap: 10 }}><Avatar name={r.name} /><span style={{ fontWeight: 500 }}>{r.name}</span></div></td>
                <td className="muted">{r.email}</td>
                <td className="num muted">{r.joined}</td>
                <td className="num">{r.apps}</td>
                <td>{r.verified ? <Pill kind="ok" dot={false}>✓ Verified</Pill> : <Pill kind="warn" dot={false}>Unverified</Pill>}</td>
                <td>{r.active ? <Pill kind="ok">Active</Pill> : <Pill kind="bad">Disabled</Pill>}</td>
                <td><button className="btn sm">{r.active ? 'Deactivate' : 'Reactivate'}</button></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </Page>
  );
}

// 5. Categories
function AdminCategories() {
  const cats = [
    { name: 'Engineering',  desc: 'Backend, frontend, mobile, devops, data infra', jobs: 642, can: false },
    { name: 'Operations',   desc: 'Logistics, supply chain, ops mgmt',            jobs: 411, can: false },
    { name: 'Sales',        desc: 'Account exec, BD, partnerships',                jobs: 368, can: false },
    { name: 'Design',       desc: 'Product, brand, content design',                jobs: 284, can: false },
    { name: 'Data',         desc: 'Analysts, scientists, engineers',               jobs: 244, can: false },
    { name: 'Finance',      desc: 'Accounting, FP&A, treasury',                    jobs: 232, can: false },
    { name: 'Marketing',    desc: 'Growth, brand, content, comms',                 jobs: 189, can: false },
    { name: 'Customer Support', desc: 'CS reps, support engineers, CSMs',          jobs: 156, can: false },
    { name: 'Legal',        desc: 'In-house counsel, compliance',                  jobs: 14,  can: false },
    { name: 'Apprenticeship', desc: '(empty — safe to delete)',                    jobs: 0,   can: true },
  ];
  return (
    <Page role="admin" active="Categories" crumb="ADMIN" title="Job categories"
      topRight={<button className="btn accent">{I.plus}Add category</button>}>
      <div className="card flush">
        <table className="tbl">
          <thead><tr><th>Name</th><th>Description</th><th>Jobs</th><th></th></tr></thead>
          <tbody>
            {cats.map((c, i) => (
              <tr key={i}>
                <td><div className="row" style={{ gap: 8 }}><span style={{ color: 'var(--muted)' }}>{I.tag}</span><span style={{ fontWeight: 500 }}>{c.name}</span></div></td>
                <td className="muted">{c.desc}</td>
                <td className="num">{c.jobs.toLocaleString()}</td>
                <td>
                  <div className="row" style={{ gap: 4 }}>
                    <button className="btn sm">Rename</button>
                    <button className="btn sm" style={{ opacity: c.can ? 1 : 0.4, cursor: c.can ? 'pointer' : 'not-allowed' }}>Delete</button>
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      <div className="mono muted" style={{ marginTop: 10, fontSize: 11, textTransform: 'uppercase', letterSpacing: '0.08em' }}>Delete is blocked when active jobs reference the category.</div>
    </Page>
  );
}

// 6. All jobs (AJAX featured toggle)
function AdminJobs() {
  const rows = [
    { t: 'Senior Backend Engineer', co: 'Northwind Logistics', cat: 'Engineering', apps: 47, status: 'Active', featured: true,  flagged: false },
    { t: 'Product Designer',        co: 'Halcyon Studio',      cat: 'Design',      apps: 31, status: 'Active', featured: false, flagged: false },
    { t: 'Data Analyst',            co: 'Stellaris Bank',      cat: 'Data',        apps: 88, status: 'Active', featured: true,  flagged: false },
    { t: 'Customer Success Lead',   co: 'Halcyon Studio',      cat: 'Support',     apps: 19, status: 'Active', featured: false, flagged: false },
    { t: 'Junior Frontend Developer', co: 'Verdant Health',    cat: 'Engineering', apps: 124,status: 'Active', featured: false, flagged: false },
    { t: 'DevOps Engineer',         co: 'Northwind Logistics', cat: 'Engineering', apps: 12, status: 'Active', featured: false, flagged: false },
    { t: 'URGENT — Make $$$',       co: 'PhantomCorp',         cat: 'Sales',       apps: 2,  status: 'Active', featured: false, flagged: true  },
  ];
  return (
    <Page role="admin" active="Jobs" crumb="ADMIN" title="All jobs"
      topRight={<><button className="btn">{I.filter}Filter</button><button className="btn">{I.dl}Export</button></>}>
      <div className="row" style={{ marginBottom: 12, gap: 8 }}>
        <span className="chip on">All (2,431)</span>
        <span className="chip">Active (2,128)</span>
        <span className="chip">Draft (218)</span>
        <span className="chip">Closed (85)</span>
        <span className="chip">★ Featured (42)</span>
        <span className="chip">⚑ Flagged (2)</span>
      </div>
      <div className="card flush">
        <table className="tbl">
          <thead><tr><th>Role</th><th>Company</th><th>Category</th><th>Apps</th><th>Status</th><th>Featured</th><th></th></tr></thead>
          <tbody>
            {rows.map((r, i) => (
              <tr key={i} style={{ background: r.flagged ? 'oklch(0.97 0.04 30)' : '' }}>
                <td><div style={{ fontWeight: 500 }}>{r.t}{r.flagged && <span style={{ color: 'var(--bad)', marginLeft: 6 }}>⚑</span>}</div></td>
                <td>{r.co}</td>
                <td>{r.cat}</td>
                <td className="num">{r.apps}</td>
                <td><Pill kind={statusKind(r.status)}>{r.status}</Pill></td>
                <td>
                  <span style={{
                    display: 'inline-block', width: 30, height: 18, borderRadius: 99,
                    background: r.featured ? 'var(--accent)' : 'var(--border)',
                    position: 'relative', verticalAlign: 'middle',
                  }}>
                    <span style={{ position: 'absolute', top: 2, left: r.featured ? 14 : 2, width: 14, height: 14, borderRadius: 99, background: '#fff' }} />
                  </span>
                </td>
                <td>
                  <div className="row" style={{ gap: 4 }}>
                    <button className="btn sm">View</button>
                    {r.flagged ? <button className="btn sm" style={{ borderColor: 'var(--bad)', color: 'var(--bad)' }}>Remove</button>
                              : <button className="btn icon ghost sm">{I.more}</button>}
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      <div className="mono muted" style={{ marginTop: 10, fontSize: 11, textTransform: 'uppercase', letterSpacing: '0.08em' }}>↻ Featured toggle — AJAX, no reload</div>
    </Page>
  );
}

// 7. Complaints
function AdminComplaints() {
  const rows = [
    { id: 'C-2046', who: 'Maya Reyes (seeker)',          about: 'PhantomCorp (employer)',     subj: 'Misleading salary in posting',         status: 'Open',     when: 'May 14' },
    { id: 'C-2045', who: 'Aisha Bello (seeker)',         about: 'Bridgepoint Talent',         subj: 'Unsolicited contact after opt-out',    status: 'Open',     when: 'May 13' },
    { id: 'C-2044', who: 'Northwind HR (employer)',      about: 'Catalyst Search',            subj: 'Recruiter posted unapproved job',      status: 'Open',     when: 'May 12' },
    { id: 'C-2043', who: 'Tunde Adeyemi (seeker)',       about: 'Stellaris Bank',             subj: 'No response after 3 weeks',            status: 'Open',     when: 'May 11' },
    { id: 'C-2042', who: 'Halcyon Studio (employer)',    about: 'Spam Account',               subj: 'Bot applications',                     status: 'Open',     when: 'May 10' },
    { id: 'C-2041', who: 'Chinwe Okafor (seeker)',       about: 'Argo Insurance',             subj: 'Discriminatory question in form',      status: 'Resolved', when: 'May 5' },
    { id: 'C-2040', who: 'David Mensah (seeker)',        about: 'PhantomCorp',                subj: 'Ghost listing',                        status: 'Resolved', when: 'May 3' },
  ];
  return (
    <Page role="admin" active="Complaints" crumb="ADMIN" title="Complaints">
      <div className="row" style={{ marginBottom: 12, gap: 8 }}>
        <span className="chip on">Open (5)</span>
        <span className="chip">Resolved (38)</span>
        <span className="chip">All (43)</span>
        <span className="muted mono" style={{ marginLeft: 'auto', fontSize: 12 }}>SLA · resolve in 72h</span>
      </div>
      <div className="card flush">
        <table className="tbl">
          <thead><tr><th>ID</th><th>From</th><th>About</th><th>Subject</th><th>Filed</th><th>Status</th><th></th></tr></thead>
          <tbody>
            {rows.map((r, i) => (
              <tr key={i}>
                <td className="mono muted">{r.id}</td>
                <td>{r.who}</td>
                <td>{r.about}</td>
                <td style={{ fontWeight: 500 }}>{r.subj}</td>
                <td className="num muted">{r.when}</td>
                <td><Pill kind={statusKind(r.status)}>{r.status}</Pill></td>
                <td><button className="btn sm">{r.status === 'Open' ? 'Resolve' : 'View'}</button></td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </Page>
  );
}

// 8. Analytics
function AdminAnalytics() {
  return (
    <Page role="admin" active="Analytics" crumb="ADMIN" title="Platform analytics"
      topRight={<><select className="select"><option>Last 30 days</option><option>Last 90 days</option><option>Year-to-date</option></select><button className="btn">{I.dl}Monthly report</button></>}>
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(4, 1fr)', gap: 12, marginBottom: 16 }}>
        <Stat k="New seekers" v="312"   d="+18% vs prev." dir="up" />
        <Stat k="New employers" v="14"  d="+4 vs prev." dir="up" />
        <Stat k="Jobs posted" v="284"   d="2.1% featured" />
        <Stat k="Applications" v="6,401" d="22 apps/job avg" />
      </div>

      <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 16, marginBottom: 16 }}>
        <div className="card">
          <div className="section-h">User growth — registrations per role</div>
          <div style={{ height: 200 }}><Bars data={[180, 220, 195, 240, 260, 230, 280, 305, 290, 320, 340, 380]} /></div>
          <div className="row" style={{ gap: 12, fontSize: 11, color: 'var(--muted)', marginTop: 6 }}>
            <span><span style={{ display: 'inline-block', width: 8, height: 8, background: 'var(--accent)', borderRadius: 2 }}></span> Seekers</span>
            <span><span style={{ display: 'inline-block', width: 8, height: 8, background: 'oklch(0.65 0.09 155)', borderRadius: 2 }}></span> Employers</span>
            <span><span style={{ display: 'inline-block', width: 8, height: 8, background: 'oklch(0.75 0.06 155)', borderRadius: 2 }}></span> Recruiters</span>
          </div>
        </div>
        <div className="card">
          <div className="section-h">Jobs by category</div>
          {[['Engineering', 642, 26], ['Operations', 411, 17], ['Sales', 368, 15], ['Design', 284, 12], ['Data', 244, 10], ['Finance', 232, 10], ['Other', 250, 10]].map((r, i) => (
            <div key={i} style={{ marginBottom: 8 }}>
              <div className="row" style={{ justifyContent: 'space-between', fontSize: 12.5 }}>
                <span>{r[0]}</span>
                <span className="mono">{r[1]} · {r[2]}%</span>
              </div>
              <div style={{ height: 6, background: 'var(--surface-2)', borderRadius: 99, marginTop: 4 }}>
                <div style={{ width: `${r[2] * 3.6}%`, height: '100%', background: 'var(--accent)', borderRadius: 99 }} />
              </div>
            </div>
          ))}
        </div>
      </div>

      <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr 1fr', gap: 16 }}>
        <div className="card">
          <div className="section-h">Top employers</div>
          <table className="tbl"><tbody>
            {[['Stellaris Bank', 213], ['Northwind', 187], ['Halcyon', 92], ['Verdant', 39]].map((r, i) => (
              <tr key={i}><td>{r[0]}</td><td className="mono num" style={{ textAlign: 'right' }}>{r[1]}</td></tr>
            ))}
          </tbody></table>
        </div>
        <div className="card">
          <div className="section-h">Top recruiters</div>
          <table className="tbl"><tbody>
            {[['Bridgepoint Talent', 10], ['Catalyst Search', 6], ['Northwave', 0]].map((r, i) => (
              <tr key={i}><td>{r[0]}</td><td className="mono num" style={{ textAlign: 'right' }}>{r[1]} placed</td></tr>
            ))}
          </tbody></table>
        </div>
        <div className="card">
          <div className="section-h">Health</div>
          <div className="col" style={{ gap: 10 }}>
            <div className="row" style={{ justifyContent: 'space-between' }}><span className="muted">Avg time-to-fill</span><span className="mono">22d</span></div>
            <div className="row" style={{ justifyContent: 'space-between' }}><span className="muted">Apply rate</span><span className="mono">1.9%</span></div>
            <div className="row" style={{ justifyContent: 'space-between' }}><span className="muted">Complaint rate</span><span className="mono">0.07%</span></div>
            <div className="row" style={{ justifyContent: 'space-between' }}><span className="muted">SLA compliance</span><span className="mono">98.6%</span></div>
          </div>
        </div>
      </div>
    </Page>
  );
}

Object.assign(window, {
  AdminDashboard, AdminEmployers, AdminRecruiters, AdminSeekers,
  AdminCategories, AdminJobs, AdminComplaints, AdminAnalytics,
});
