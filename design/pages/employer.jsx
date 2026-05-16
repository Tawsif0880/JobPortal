// employer.jsx — 9 pages

// 1. Employer dashboard
function EmployerDashboard() {
  return (
    <Page role="employer" active="Dashboard" crumb="EMPLOYER · NORTHWIND LOGISTICS" title="Dashboard"
      topRight={<button className="btn accent">{I.plus}Post a job</button>}>
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(4, 1fr)', gap: 12, marginBottom: 16 }}>
        <Stat k="Active jobs" v="12" d="2 closing this week" />
        <Stat k="New applicants" v="47" d="+18 vs last week" dir="up" />
        <Stat k="Shortlisted" v="11" d="across 6 roles" />
        <Stat k="Hires (30d)" v="3" d="₦2.4M avg salary" />
      </div>

      <div style={{ display: 'grid', gridTemplateColumns: '1.5fr 1fr', gap: 16 }}>
        <div className="card flush">
          <div className="card-h"><h3>Open jobs</h3><span className="sub">Sorted by deadline</span>
            <button className="btn ghost sm" style={{ marginLeft: 'auto' }}>Manage all</button></div>
          <table className="tbl">
            <thead><tr><th>Role</th><th>Apps</th><th>Shortlisted</th><th>Deadline</th><th>Status</th></tr></thead>
            <tbody>
              {[
                ['Senior Backend Engineer', 47, 4, 'May 30', 'Active'],
                ['DevOps Engineer (Contract)', 12, 2, 'May 25', 'Active'],
                ['Warehouse Operations Manager', 24, 3, 'Jun 04', 'Active'],
                ['Junior Dispatcher', 88, 1, 'Jun 12', 'Active'],
                ['Director, Last-Mile', 6, 1, 'May 22', 'Draft'],
              ].map((r, i) => (
                <tr key={i}>
                  <td style={{ fontWeight: 500 }}>{r[0]}</td>
                  <td className="num">{r[1]}</td>
                  <td className="num">{r[2]}</td>
                  <td className="num muted">{r[3]}</td>
                  <td><Pill kind={statusKind(r[4])}>{r[4]}</Pill></td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>

        <div className="col" style={{ gap: 16 }}>
          <div className="card">
            <div className="section-h">Applicants — last 30 days</div>
            <Bars data={[28, 35, 30, 42, 38, 48, 52, 47, 58, 62, 55, 70]} />
            <div className="row" style={{ justifyContent: 'space-between', marginTop: 8, fontSize: 11, color: 'var(--muted)', fontFamily: 'var(--mono)' }}>
              <span>Apr 18</span><span>May 03</span><span>May 18</span>
            </div>
          </div>
          <div className="card">
            <div className="section-h">Recent activity</div>
            {[
              ['Aisha Bello applied', 'Senior Backend Engineer', '12m'],
              ['Idris Okafor posted on your behalf', 'DevOps Engineer (Contract)', '1h'],
              ['Tunde Adeyemi moved to Interview', 'Senior Backend Engineer', '3h'],
              ['New complaint resolved', 'Compliance', '8h'],
            ].map((a, i) => (
              <div key={i} className="row" style={{ padding: '8px 0', borderTop: i ? '1px solid var(--border-2)' : 'none', gap: 10 }}>
                <div className="av" style={{ width: 26, height: 26, fontSize: 10 }}>{a[0][0]}</div>
                <div style={{ flex: 1, minWidth: 0 }}>
                  <div style={{ fontSize: 13 }}>{a[0]}</div>
                  <div className="muted" style={{ fontSize: 11.5 }}>{a[1]}</div>
                </div>
                <span className="muted mono" style={{ fontSize: 11 }}>{a[2]}</span>
              </div>
            ))}
          </div>
        </div>
      </div>
    </Page>
  );
}

// 2. Jobs list
function EmployerJobsList() {
  const rows = [
    { t: 'Senior Backend Engineer', cat: 'Engineering', apps: 47, ship: 4, deadline: 'May 30', status: 'Active', featured: true },
    { t: 'DevOps Engineer (Contract)', cat: 'Engineering', apps: 12, ship: 2, deadline: 'May 25', status: 'Active' },
    { t: 'Warehouse Operations Manager', cat: 'Operations', apps: 24, ship: 3, deadline: 'Jun 04', status: 'Active' },
    { t: 'Junior Dispatcher', cat: 'Operations', apps: 88, ship: 1, deadline: 'Jun 12', status: 'Active' },
    { t: 'Director, Last-Mile', cat: 'Operations', apps: 6, ship: 1, deadline: 'May 22', status: 'Draft' },
    { t: 'Customer Support Rep', cat: 'Support', apps: 134, ship: 8, deadline: '—', status: 'Closed' },
    { t: 'Mobile Engineer (iOS)', cat: 'Engineering', apps: 19, ship: 2, deadline: '—', status: 'Closed' },
  ];
  return (
    <Page role="employer" active="Jobs" crumb="EMPLOYER" title="Jobs"
      topRight={<><button className="btn">{I.dl}Export</button><button className="btn accent">{I.plus}New job</button></>}>
      <div className="row" style={{ marginBottom: 12, gap: 8 }}>
        <span className="chip on">All ({rows.length})</span>
        <span className="chip">Active (4)</span>
        <span className="chip">Draft (1)</span>
        <span className="chip">Closed (2)</span>
        <div className="input-wrap" style={{ marginLeft: 'auto', width: 240 }}>
          <span className="ico">{I.search}</span>
          <input className="input with-ico" placeholder="Search jobs…" />
        </div>
      </div>
      <div className="card flush">
        <table className="tbl">
          <thead><tr><th>Role</th><th>Category</th><th>Applicants</th><th>Shortlisted</th><th>Deadline</th><th>Status</th><th>Featured</th><th></th></tr></thead>
          <tbody>
            {rows.map((r, i) => (
              <tr key={i}>
                <td>
                  <div style={{ fontWeight: 500 }}>{r.t}</div>
                  <div className="muted" style={{ fontSize: 11.5 }}>Full-time · Lagos</div>
                </td>
                <td>{r.cat}</td>
                <td className="num">{r.apps}</td>
                <td className="num">{r.ship}</td>
                <td className="num muted">{r.deadline}</td>
                <td><Pill kind={statusKind(r.status)}>{r.status}</Pill></td>
                <td>
                  <label className="row" style={{ gap: 6, cursor: 'pointer' }}>
                    <span style={{
                      width: 30, height: 18, borderRadius: 99,
                      background: r.featured ? 'var(--accent)' : 'var(--border)',
                      position: 'relative', flexShrink: 0,
                    }}>
                      <span style={{ position: 'absolute', top: 2, left: r.featured ? 14 : 2, width: 14, height: 14, borderRadius: 99, background: '#fff' }} />
                    </span>
                  </label>
                </td>
                <td>
                  <div className="row" style={{ gap: 4 }}>
                    <button className="btn sm">{r.status === 'Active' ? 'Close' : 'Reopen'}</button>
                    <button className="btn icon ghost sm">{I.more}</button>
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      <div className="mono muted" style={{ marginTop: 10, fontSize: 11, textTransform: 'uppercase', letterSpacing: '0.08em' }}>↻ Toggle status — AJAX, no reload</div>
    </Page>
  );
}

// 3. Job form (create / edit)
function EmployerJobForm() {
  return (
    <Page role="employer" active="Jobs" crumb="EMPLOYER · JOBS" title="New job posting"
      topRight={<><button className="btn ghost">Cancel</button><button className="btn">Save as draft</button><button className="btn accent">Publish</button></>}>
      <div style={{ display: 'grid', gridTemplateColumns: '1fr 320px', gap: 18 }}>
        <div className="col" style={{ gap: 16 }}>
          <div className="card">
            <div className="section-h">Basics</div>
            <Field label="Job title"><input className="input" defaultValue="Senior Backend Engineer" /></Field>
            <div style={{ height: 12 }} />
            <div className="row" style={{ gap: 12 }}>
              <Field label="Category"><select className="select"><option>Engineering</option><option>Design</option></select></Field>
              <Field label="Job type"><select className="select"><option>Full-time</option><option>Part-time</option><option>Remote</option><option>Contract</option></select></Field>
              <Field label="Experience"><select className="select"><option>Entry</option><option>Mid</option><option selected>Senior</option></select></Field>
            </div>
            <div style={{ height: 12 }} />
            <div className="row" style={{ gap: 12 }}>
              <Field label="Location"><input className="input" defaultValue="Lagos · Hybrid" /></Field>
              <Field label="Application deadline"><input className="input" defaultValue="May 30, 2026" /></Field>
            </div>
            <div style={{ height: 12 }} />
            <div className="row" style={{ gap: 12 }}>
              <Field label="Salary min (₦/yr)"><input className="input" defaultValue="12,000,000" /></Field>
              <Field label="Salary max (₦/yr)"><input className="input" defaultValue="18,000,000" /></Field>
            </div>
          </div>

          <div className="card">
            <div className="section-h">Description</div>
            <textarea className="textarea" rows="6" defaultValue="Northwind is hiring a senior backend engineer to lead the next generation of our logistics dispatch platform. You'll own services handling ~2M shipments/month and partner with product on customer-facing APIs." />
          </div>
          <div className="card">
            <div className="section-h">Requirements</div>
            <textarea className="textarea" rows="5" defaultValue="• 5+ years building production backend systems\n• Strong SQL — schema design, query optimization\n• Comfort with AWS, prepared statements, secure auth flows" />
          </div>
          <div className="card">
            <div className="section-h">Benefits</div>
            <textarea className="textarea" rows="4" defaultValue="• Hybrid (2 days in Lagos HQ)\n• Private health + dental\n• Annual learning budget ₦400k" />
          </div>
        </div>

        <div className="col" style={{ gap: 16, alignSelf: 'flex-start' }}>
          <div className="card">
            <div className="section-h">Publishing</div>
            <div className="col" style={{ gap: 10 }}>
              <label className="row" style={{ gap: 8 }}><input type="radio" defaultChecked /> Publish immediately</label>
              <label className="row" style={{ gap: 8 }}><input type="radio" /> Save as draft</label>
              <label className="row" style={{ gap: 8 }}><input type="radio" /> Schedule for…</label>
            </div>
          </div>
          <div className="card">
            <div className="section-h">Visibility</div>
            <label className="row" style={{ gap: 8, marginBottom: 8 }}><input type="checkbox" /> Apply for featured slot</label>
            <label className="row" style={{ gap: 8, marginBottom: 8 }}><input type="checkbox" defaultChecked /> Allow recruiter outreach</label>
            <label className="row" style={{ gap: 8 }}><input type="checkbox" defaultChecked /> Show salary range publicly</label>
          </div>
          <div className="card">
            <div className="section-h">Preview snippet</div>
            <div className="mono muted" style={{ fontSize: 11, marginBottom: 6 }}>How seekers will see it</div>
            <div style={{ border: '1px solid var(--border)', borderRadius: 8, padding: 10, fontSize: 12.5 }}>
              <div style={{ fontWeight: 500 }}>Senior Backend Engineer</div>
              <div className="muted">Northwind Logistics · Lagos · Hybrid</div>
              <div className="mono" style={{ marginTop: 4 }}>₦12M – ₦18M</div>
            </div>
          </div>
        </div>
      </div>
    </Page>
  );
}

// 4. Applicants list (per job) — AJAX status dropdown
function EmployerApplicants() {
  return (
    <Page role="employer" active="Applicants" crumb="EMPLOYER · JOBS · SENIOR BACKEND ENGINEER" title="Applicants"
      topRight={<><button className="btn">{I.filter}Filter</button><button className="btn">{I.dl}Export</button></>}>
      <div className="row" style={{ marginBottom: 14, gap: 8 }}>
        <span className="chip on">All (47)</span>
        <span className="chip">New (12)</span>
        <span className="chip">Reviewed (18)</span>
        <span className="chip">Shortlisted (8)</span>
        <span className="chip">Interview (5)</span>
        <span className="chip">Rejected (4)</span>
        <div className="input-wrap" style={{ marginLeft: 'auto', width: 220 }}>
          <span className="ico">{I.search}</span>
          <input className="input with-ico" placeholder="Search by name or skill" />
        </div>
      </div>
      <div className="card flush">
        <table className="tbl">
          <thead><tr><th><input type="checkbox" /></th><th>Candidate</th><th>Match</th><th>Experience</th><th>Location</th><th>Applied</th><th>Status</th><th></th></tr></thead>
          <tbody>
            {APPLICANTS.filter(a => a.role.startsWith('Senior Backend')).concat(APPLICANTS.slice(0, 3)).map((a, i) => (
              <tr key={i}>
                <td><input type="checkbox" /></td>
                <td>
                  <div className="row" style={{ gap: 10 }}>
                    <Avatar name={a.name} />
                    <div>
                      <div style={{ fontWeight: 500 }}>{a.name}</div>
                      <div className="muted" style={{ fontSize: 11.5 }}>Backend · PHP · MySQL · AWS</div>
                    </div>
                  </div>
                </td>
                <td>
                  <div className="row" style={{ gap: 8 }}>
                    <div style={{ width: 60, height: 6, background: 'var(--surface-2)', borderRadius: 99, overflow: 'hidden' }}>
                      <div style={{ width: `${a.match}%`, height: '100%', background: 'var(--accent)' }} />
                    </div>
                    <span className="mono">{a.match}%</span>
                  </div>
                </td>
                <td>{a.exp}</td>
                <td>{a.loc}</td>
                <td className="num muted">{a.applied}</td>
                <td>
                  <div className="row" style={{ gap: 6, padding: '3px 8px', border: '1px solid var(--border)', borderRadius: 6, background: 'var(--surface)', width: 'fit-content' }}>
                    <Pill kind={statusKind(a.status)} dot>{a.status}</Pill>
                    <span style={{ color: 'var(--muted)' }}>{I.chevD}</span>
                  </div>
                </td>
                <td>
                  <div className="row" style={{ gap: 4 }}>
                    <button className="btn sm">View</button>
                    <button className="btn icon ghost sm">{I.more}</button>
                  </div>
                </td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
      <div className="mono muted" style={{ marginTop: 10, fontSize: 11, textTransform: 'uppercase', letterSpacing: '0.08em' }}>↻ Status dropdown — AJAX, no reload</div>
    </Page>
  );
}

// 5. Applicant view
function EmployerApplicantView() {
  return (
    <Page role="employer" active="Applicants" crumb="EMPLOYER · APPLICANTS" title="Aisha Bello"
      topRight={<>
        <button className="btn">{I.msg}Message</button>
        <button className="btn">{I.dl}Resume</button>
        <button className="btn accent">{I.star}Shortlist</button>
      </>}>
      <div style={{ display: 'grid', gridTemplateColumns: '1fr 320px', gap: 18 }}>
        <div className="col" style={{ gap: 16 }}>
          <div className="card">
            <div className="row" style={{ gap: 16 }}>
              <Avatar name="Aisha Bello" size="xl" />
              <div style={{ flex: 1 }}>
                <h2 style={{ margin: 0, fontSize: 22, fontWeight: 500, letterSpacing: '-0.02em' }}>Aisha Bello</h2>
                <div className="muted" style={{ marginTop: 4 }}>Senior Backend Engineer · 6 yrs experience · Lagos</div>
                <div className="row" style={{ gap: 6, marginTop: 12 }}>
                  <Pill kind="ok">Shortlisted</Pill>
                  <Pill dot={false}>Match · 92%</Pill>
                  <Pill dot={false}>Applied May 12</Pill>
                </div>
              </div>
            </div>
          </div>

          <div className="card">
            <div className="section-h">Cover letter</div>
            <p style={{ color: 'var(--ink-2)', margin: 0 }}>
              I've been following Northwind for two years — the operational complexity you've quietly tamed is exactly the kind of problem I want to work on next.
              At Paystack I led the team that rebuilt our subscription billing pipeline (200k events/min, &lt;120ms p95), and I'm comfortable owning a service end-to-end…
            </p>
          </div>

          <div className="card">
            <div className="section-h">Experience</div>
            {[
              ['Senior Engineer · Paystack', '2022 – Present', 'Owned billing platform: 200k events/min, multi-region failover.'],
              ['Backend Engineer · Flutterwave', '2020 – 2022', 'Built KYC verification service and reconciliation tooling.'],
              ['Software Engineer · ALC', '2018 – 2020', 'Internal tooling for cohort tracking.'],
            ].map((e, i) => (
              <div key={i} style={{ padding: '12px 0', borderTop: i ? '1px solid var(--border-2)' : 'none' }}>
                <div className="row" style={{ justifyContent: 'space-between' }}>
                  <span style={{ fontWeight: 500 }}>{e[0]}</span>
                  <span className="mono muted" style={{ fontSize: 12 }}>{e[1]}</span>
                </div>
                <div className="muted" style={{ fontSize: 13, marginTop: 3 }}>{e[2]}</div>
              </div>
            ))}
          </div>
        </div>

        <div className="col" style={{ gap: 16 }}>
          <div className="card">
            <div className="section-h">Update status</div>
            <select className="select" defaultValue="Shortlisted">
              <option>Submitted</option><option>Reviewed</option>
              <option>Shortlisted</option><option>Interview</option>
              <option>Rejected</option>
            </select>
            <div className="mono muted" style={{ fontSize: 11, marginTop: 8 }}>↻ AJAX update — applicant gets notified</div>
          </div>
          <div className="card">
            <div className="section-h">Skills match</div>
            {[['PHP', 95], ['MySQL', 92], ['AWS', 88], ['Docker', 70], ['Redis', 60]].map(([s, p], i) => (
              <div key={i} style={{ marginBottom: 8 }}>
                <div className="row" style={{ justifyContent: 'space-between', fontSize: 12, marginBottom: 4 }}>
                  <span>{s}</span><span className="mono">{p}%</span>
                </div>
                <div style={{ height: 4, background: 'var(--surface-2)', borderRadius: 99 }}>
                  <div style={{ width: `${p}%`, height: '100%', background: 'var(--accent)', borderRadius: 99 }} />
                </div>
              </div>
            ))}
          </div>
          <div className="card">
            <div className="section-h">Notes</div>
            <textarea className="textarea" rows="4" defaultValue="Strong on the billing systems experience. Need to verify breadth on AWS infra in screening call." />
          </div>
        </div>
      </div>
    </Page>
  );
}

// 6. Shortlisted (cross-job aggregated)
function EmployerShortlisted() {
  return (
    <Page role="employer" active="Shortlisted" crumb="EMPLOYER" title="Shortlisted candidates"
      topRight={<button className="btn">{I.dl}Export</button>}>
      <div className="row" style={{ marginBottom: 12, gap: 8 }}>
        <span className="chip on">All roles (11)</span>
        <span className="chip">Senior Backend (4)</span>
        <span className="chip">Operations Mgr (3)</span>
        <span className="chip">Dispatcher (1)</span>
        <span className="chip">DevOps (2)</span>
        <span className="chip">Director (1)</span>
      </div>
      <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr 1fr', gap: 12 }}>
        {APPLICANTS.slice(0, 6).map((a, i) => (
          <div key={i} className="card">
            <div className="row" style={{ gap: 12 }}>
              <Avatar name={a.name} size="lg" />
              <div style={{ flex: 1, minWidth: 0 }}>
                <div style={{ fontWeight: 500 }}>{a.name}</div>
                <div className="muted" style={{ fontSize: 12 }}>{a.role}</div>
              </div>
              <Pill kind="ok">{a.match}%</Pill>
            </div>
            <div className="divider" />
            <div className="row" style={{ justifyContent: 'space-between', fontSize: 12 }}>
              <span className="muted">{a.exp} · {a.loc}</span>
              <span className="mono muted">Applied {a.applied}</span>
            </div>
            <div className="row" style={{ gap: 6, marginTop: 12 }}>
              <button className="btn sm grow" style={{ justifyContent: 'center' }}>{I.msg}Message</button>
              <button className="btn sm grow" style={{ justifyContent: 'center' }}>{I.cal}Schedule</button>
            </div>
          </div>
        ))}
      </div>
    </Page>
  );
}

// 7. Per-job analytics
function EmployerAnalytics() {
  const funnel = [
    { label: 'Applied',     n: 47 },
    { label: 'Reviewed',    n: 36 },
    { label: 'Shortlisted', n: 18 },
    { label: 'Interview',   n: 8 },
    { label: 'Offer',       n: 2 },
  ];
  return (
    <Page role="employer" active="Analytics" crumb="EMPLOYER" title="Analytics"
      topRight={<><select className="select" style={{ width: 200 }}><option>Senior Backend Engineer</option><option>All open roles</option></select><button className="btn">{I.dl}Report</button></>}>
      <div style={{ display: 'grid', gridTemplateColumns: 'repeat(4, 1fr)', gap: 12, marginBottom: 16 }}>
        <Stat k="Job views" v="2,431" d="+18% vs prev." dir="up" />
        <Stat k="Apply rate" v="1.9%" d="industry avg 1.4%" dir="up" />
        <Stat k="Time-to-shortlist" v="3.2d" d="-1.1d vs prev." dir="up" />
        <Stat k="Offer-accept rate" v="67%" d="2 of 3" />
      </div>

      <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: 16 }}>
        <div className="card">
          <div className="section-h">Funnel — Senior Backend Engineer</div>
          <Funnel steps={funnel} />
        </div>
        <div className="card">
          <div className="section-h">Applicants over time</div>
          <div style={{ height: 180 }}><SparkLine points={[20, 28, 22, 35, 30, 42, 38, 48, 55, 60, 72, 80]} /></div>
          <div className="row" style={{ justifyContent: 'space-between', fontSize: 11, color: 'var(--muted)', fontFamily: 'var(--mono)' }}>
            <span>Apr 18</span><span>May 03</span><span>May 18</span>
          </div>
        </div>
      </div>
      <div className="row" style={{ gap: 16, marginTop: 16 }}>
        <div className="card grow">
          <div className="section-h">Top applicant sources</div>
          {[['Direct search', 41], ['Job alert match', 33], ['Recruiter outreach', 18], ['Featured slot', 8]].map(([s, p], i) => (
            <div key={i} style={{ marginBottom: 10 }}>
              <div className="row" style={{ justifyContent: 'space-between', fontSize: 12.5 }}>
                <span>{s}</span><span className="mono">{p}%</span>
              </div>
              <div style={{ height: 6, background: 'var(--surface-2)', borderRadius: 99, marginTop: 4 }}>
                <div style={{ width: `${p}%`, height: '100%', background: 'var(--accent)', borderRadius: 99 }} />
              </div>
            </div>
          ))}
        </div>
        <div className="card grow">
          <div className="section-h">Conversion by stage</div>
          <table className="tbl"><tbody>
            {[['Applied → Reviewed', '77%'], ['Reviewed → Shortlist', '50%'], ['Shortlist → Interview', '44%'], ['Interview → Offer', '25%']].map((r, i) => (
              <tr key={i}><td>{r[0]}</td><td className="mono num" style={{ textAlign: 'right' }}>{r[1]}</td></tr>
            ))}
          </tbody></table>
        </div>
      </div>
    </Page>
  );
}

// 8. Employer messages — reuse seeker message UI variant
function EmployerMessages() {
  const threads = [
    { name: 'Aisha Bello',     role: 'Senior Backend Engineer · Shortlisted', preview: 'Yes — Tuesday 2pm works great…', when: '10:42', unread: true, active: true },
    { name: 'Tunde Adeyemi',   role: 'Senior Backend Engineer · Interview',   preview: 'Thanks, I\'ll prep a system design walk-through.', when: '9:18',  unread: true },
    { name: 'Chinwe Okafor',   role: 'Product Designer · Reviewed',           preview: 'Sharing the case study link below.', when: 'Yest.', unread: false },
    { name: 'David Mensah',    role: 'Data Analyst · Submitted',              preview: 'Hello, looking forward to learning more.', when: 'Mon', unread: false },
    { name: 'Idris Okafor',    role: 'Recruiter · Bridgepoint Talent',        preview: 'Two more candidates queued for review.', when: 'May 8', unread: false },
  ];
  const msgs = [
    { who: 'them', text: 'Hi — confirming Tuesday 2pm for the first round. Will you be sending a calendar invite?' },
    { who: 'me',   text: 'Yes, sending it in a moment. The call link is in the invite, plus a short bio of who you\'ll meet.' },
    { who: 'them', text: 'Perfect — talk Tuesday!' },
  ];
  return (
    <Page role="employer" active="Messages" crumb="EMPLOYER" title="Messages">
      <div className="card flush" style={{ display: 'grid', gridTemplateColumns: '300px 1fr', height: 'calc(100% - 8px)' }}>
        <div style={{ borderRight: '1px solid var(--border)', overflow: 'auto' }}>
          <div className="kbar"><span style={{ color: 'var(--muted)' }}>{I.search}</span><span className="muted">Search applicants</span></div>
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
            <Avatar name="Aisha Bello" />
            <div>
              <div style={{ fontWeight: 500 }}>Aisha Bello</div>
              <div className="muted" style={{ fontSize: 12 }}>Senior Backend Engineer · App #A-1029</div>
            </div>
            <div style={{ marginLeft: 'auto' }} className="row">
              <Pill kind="ok">Shortlisted</Pill>
              <button className="btn sm">View profile</button>
            </div>
          </div>
          <div style={{ flex: 1, overflow: 'auto', padding: '20px 24px', display: 'flex', flexDirection: 'column', gap: 10 }}>
            <div style={{ textAlign: 'center', fontSize: 11, color: 'var(--muted)', fontFamily: 'var(--mono)' }}>—— Today ——</div>
            {msgs.map((m, i) => (
              <div key={i} style={{ alignSelf: m.who === 'me' ? 'flex-end' : 'flex-start', maxWidth: '70%' }}>
                <div style={{
                  padding: '10px 14px', borderRadius: 12,
                  background: m.who === 'me' ? 'var(--ink)' : 'var(--surface-2)',
                  color: m.who === 'me' ? 'var(--bg)' : 'var(--ink)',
                  border: m.who === 'me' ? 'none' : '1px solid var(--border)',
                  fontSize: 13.5,
                }}>{m.text}</div>
              </div>
            ))}
          </div>
          <div style={{ borderTop: '1px solid var(--border)', padding: 12, display: 'flex', gap: 8 }}>
            <input className="input" placeholder="Reply to Aisha…" />
            <button className="btn accent">{I.send}Send</button>
          </div>
        </div>
      </div>
    </Page>
  );
}

// 9. Company profile (edit)
function EmployerProfileEdit() {
  return (
    <Page role="employer" active="Company" crumb="EMPLOYER" title="Company profile"
      topRight={<><button className="btn ghost">Cancel</button><button className="btn accent">Save changes</button></>}>
      <div style={{ display: 'grid', gridTemplateColumns: '1fr 320px', gap: 18 }}>
        <div className="col" style={{ gap: 16 }}>
          <div className="card">
            <div className="row" style={{ gap: 16, alignItems: 'flex-start' }}>
              <div className="ph" style={{ width: 80, height: 80, borderRadius: 14 }}>logo</div>
              <div style={{ flex: 1 }}>
                <div className="row" style={{ gap: 12, marginBottom: 12 }}>
                  <Field label="Company name"><input className="input" defaultValue="Northwind Logistics" /></Field>
                  <Field label="Industry"><select className="select"><option>Logistics & Supply Chain</option></select></Field>
                </div>
                <div className="row" style={{ gap: 12 }}>
                  <Field label="Company size"><select className="select"><option>500–1,000</option></select></Field>
                  <Field label="Website"><input className="input" defaultValue="https://northwind.example" /></Field>
                </div>
              </div>
            </div>
          </div>
          <div className="card">
            <div className="section-h">Description</div>
            <textarea className="textarea" rows="5" defaultValue="Northwind builds the operating system for African last-mile delivery. We move ~2M shipments a month across 6 markets and we're hiring across engineering, operations, and customer support." />
          </div>
          <div className="card">
            <div className="section-h">Address</div>
            <div className="row" style={{ gap: 12 }}>
              <Field label="Address line"><input className="input" defaultValue="14 Akin Adesola, Victoria Island" /></Field>
              <Field label="City"><input className="input" defaultValue="Lagos" /></Field>
              <Field label="Country"><input className="input" defaultValue="Nigeria" /></Field>
            </div>
          </div>
        </div>
        <div className="col" style={{ gap: 16, alignSelf: 'flex-start' }}>
          <div className="card">
            <div className="section-h">Verification</div>
            <div className="row" style={{ gap: 8, marginBottom: 8 }}><Pill kind="ok">Approved</Pill><span className="muted" style={{ fontSize: 12 }}>by admin · Apr 02, 2026</span></div>
            <div className="muted" style={{ fontSize: 12 }}>Your company is verified. New job posts are published immediately.</div>
          </div>
          <div className="card">
            <div className="section-h">Recruiter partners</div>
            <div className="col" style={{ gap: 10 }}>
              {['Bridgepoint Talent', 'CrescentHR'].map(n => (
                <div key={n} className="row" style={{ gap: 8 }}>
                  <Avatar name={n} />
                  <div style={{ flex: 1, fontSize: 13 }}>{n}</div>
                  <button className="btn ghost sm">Remove</button>
                </div>
              ))}
            </div>
          </div>
          <div className="card">
            <div className="section-h">Complaints filed</div>
            <div className="row" style={{ justifyContent: 'space-between', fontSize: 12 }}>
              <span className="muted">Open</span><span className="mono">1</span>
            </div>
            <button className="btn sm" style={{ marginTop: 10 }}>{I.flag}File a complaint</button>
          </div>
        </div>
      </div>
    </Page>
  );
}

Object.assign(window, {
  EmployerDashboard, EmployerJobsList, EmployerJobForm,
  EmployerApplicants, EmployerApplicantView, EmployerShortlisted,
  EmployerAnalytics, EmployerMessages, EmployerProfileEdit,
});
