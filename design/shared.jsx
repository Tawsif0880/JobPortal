// shared.jsx — base components for Job Portal pages
// Icons + Shell (Sidebar + TopBar) + small reusables

const I = {
  // Minimal stroke icons, 16x16
  search:  <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><circle cx="7" cy="7" r="4.5"/><path d="m10.5 10.5 3 3"/></svg>,
  bell:    <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M3.5 11.5h9l-1-1.5V7a3.5 3.5 0 0 0-7 0v3l-1 1.5Z"/><path d="M6.5 13.5a1.5 1.5 0 0 0 3 0"/></svg>,
  plus:    <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.5"><path d="M8 3v10M3 8h10"/></svg>,
  filter:  <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M2.5 4h11M4.5 8h7M6.5 12h3"/></svg>,
  dl:      <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M8 2.5v8m0 0 3-3m-3 3-3-3M3 13.5h10"/></svg>,
  more:    <svg className="ico" viewBox="0 0 16 16" fill="currentColor"><circle cx="3.5" cy="8" r="1.2"/><circle cx="8" cy="8" r="1.2"/><circle cx="12.5" cy="8" r="1.2"/></svg>,
  chev:    <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.5"><path d="m6 4 4 4-4 4"/></svg>,
  chevD:   <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.5"><path d="m4 6 4 4 4-4"/></svg>,
  check:   <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.7"><path d="m3 8.5 3.2 3L13 4.5"/></svg>,
  x:       <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.5"><path d="M4 4l8 8M12 4l-8 8"/></svg>,
  pin:     <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M8 14V9.5M5 9.5h6l-1-2V4l1-1H5l1 1v3.5l-1 2Z"/></svg>,
  bookmark:<svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M4 2.5h8v11l-4-3-4 3v-11Z"/></svg>,
  msg:     <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M2.5 3.5h11v8H6l-3 2.5v-2.5h0v-8Z"/></svg>,
  paper:   <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M4 2.5h6l2.5 2.5v9H4v-11Z"/><path d="M10 2.5V5h2.5"/></svg>,
  bag:     <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M3 5.5h10v8H3z"/><path d="M6 5.5v-2h4v2"/></svg>,
  home:    <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="m2.5 7.5 5.5-5 5.5 5v6H2.5v-6Z"/><path d="M6.5 13.5v-4h3v4"/></svg>,
  user:    <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><circle cx="8" cy="5.5" r="2.5"/><path d="M3 13.5c0-2.5 2.2-4 5-4s5 1.5 5 4"/></svg>,
  users:   <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><circle cx="6" cy="5.5" r="2"/><path d="M2 13c0-2 1.8-3.5 4-3.5S10 11 10 13"/><circle cx="11.5" cy="6" r="1.7"/><path d="M11.5 9.5c1.5 0 2.5 1 2.5 2.5"/></svg>,
  bolt:    <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M9 2 4 9h3l-1 5 5-7H8l1-5Z"/></svg>,
  star:    <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="m8 2 1.7 3.7 4 .5-3 2.8.9 4L8 11l-3.6 2 .9-4-3-2.8 4-.5L8 2Z"/></svg>,
  chart:   <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M2.5 13.5h11M4 11V7m3 4V4m3 7V8m3 3v-6"/></svg>,
  tag:     <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M2.5 2.5h5l6 6-5 5-6-6v-5Z"/><circle cx="5.5" cy="5.5" r="0.8" fill="currentColor"/></svg>,
  flag:    <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M3.5 13.5v-11M3.5 3.5h8l-1.5 2.5 1.5 2.5h-8"/></svg>,
  cog:     <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><circle cx="8" cy="8" r="2"/><path d="M8 1.5v2M8 12.5v2M1.5 8h2M12.5 8h2M3.3 3.3l1.4 1.4M11.3 11.3l1.4 1.4M3.3 12.7l1.4-1.4M11.3 4.7l1.4-1.4"/></svg>,
  loc:     <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M8 14s5-4.5 5-8a5 5 0 1 0-10 0c0 3.5 5 8 5 8Z"/><circle cx="8" cy="6" r="2"/></svg>,
  cal:     <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><rect x="2.5" y="3.5" width="11" height="10" rx="1"/><path d="M2.5 6.5h11M5.5 2v3M10.5 2v3"/></svg>,
  funnel:  <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="M2.5 3.5h11l-4 5v5l-3-1.5V8.5l-4-5Z"/></svg>,
  send:    <svg className="ico" viewBox="0 0 16 16" fill="none" stroke="currentColor" strokeWidth="1.4"><path d="m2 14 12-6L2 2l2 6-2 6Zm2-6h6"/></svg>,
};

function Sidebar({ role, items, badges = {}, user, active }) {
  const initials = user ? user.name.split(' ').map(s => s[0]).slice(0, 2).join('') : '';
  return (
    <aside className="jp-sb">
      <div className="jp-sb-brand">
        <div className="mark">jp</div>
        <span>JobPortal</span>
      </div>
      <div className="jp-sb-role">{role}</div>
      {items.map((it, i) => (
        <div key={i} className={'jp-sb-item' + (it.label === active ? ' active' : '')}>
          {I[it.icon]}
          <span>{it.label}</span>
          {badges[it.label] && <span className="jp-sb-badge">{badges[it.label]}</span>}
        </div>
      ))}
      <div className="jp-sb-spacer" />
      <div className="jp-sb-user">
        <div className="av">{initials}</div>
        <div style={{ minWidth: 0 }}>
          <div className="name">{user.name}</div>
          <div className="sub">{user.sub}</div>
        </div>
      </div>
    </aside>
  );
}

function TopBar({ crumb, title, search = 'Search…', right }) {
  return (
    <header className="jp-top">
      {crumb && <div className="crumb">{crumb}</div>}
      {title && <h1>{title}</h1>}
      <div className="jp-top-search" style={{ marginLeft: 16 }}>
        {I.search}<span>{search}</span>
      </div>
      <div className="jp-top-right">
        {right}
        <button className="btn icon ghost">{I.bell}</button>
      </div>
    </header>
  );
}

function Pill({ kind = '', children, dot = true }) {
  return (
    <span className={'pill ' + kind}>
      {dot && kind && <i className="dot" />}
      {children}
    </span>
  );
}

function Avatar({ name, kind = '', size = '' }) {
  const i = name.split(' ').map(s => s[0]).slice(0, 2).join('');
  return <div className={'av ' + size + ' ' + kind}>{i}</div>;
}

function Stat({ k, v, d, dir }) {
  return (
    <div className="stat">
      <div className="k">{k}</div>
      <div className="v">{v}</div>
      {d && <div className={'d ' + (dir || '')}>{d}</div>}
    </div>
  );
}

function Field({ label, children }) {
  return <div className="field"><label>{label}</label>{children}</div>;
}

function Ph({ w, h, label, style }) {
  return <div className="ph" style={{ width: w, height: h, ...(style || {}) }}>{label}</div>;
}

// Tiny SVG spark line — deterministic
function SparkLine({ points = [30, 50, 36, 60, 48, 72, 65, 88, 78, 96], color = 'var(--accent)' }) {
  const w = 100, h = 60;
  const xs = points.map((_, i) => (i / (points.length - 1)) * w);
  const ys = points.map(p => h - (p / 100) * h);
  const d = xs.map((x, i) => (i ? 'L' : 'M') + x.toFixed(1) + ' ' + ys[i].toFixed(1)).join(' ');
  const area = d + ` L${w} ${h} L0 ${h} Z`;
  return (
    <svg viewBox={`0 0 ${w} ${h}`} preserveAspectRatio="none">
      <path d={area} fill={color} opacity="0.12" />
      <path d={d} fill="none" stroke={color} strokeWidth="1.4" />
    </svg>
  );
}

function Bars({ data = [40, 62, 48, 70, 82, 60, 90, 76, 88, 95, 72, 84] }) {
  const max = Math.max(...data);
  return (
    <div className="chart-bars">
      {data.map((v, i) => <div key={i} className="b" style={{ height: `${(v / max) * 100}%`, opacity: 0.4 + (i / data.length) * 0.6 }} />)}
    </div>
  );
}

function Funnel({ steps }) {
  const max = Math.max(...steps.map(s => s.n));
  return (
    <div className="funnel">
      {steps.map((s, i) => (
        <div className="step" key={i}>
          <div className="lbl">{s.label}</div>
          <div className="bar" style={{ width: `${(s.n / max) * 100}%` }} />
          <div className="n">{s.n.toLocaleString()}</div>
        </div>
      ))}
    </div>
  );
}

// A page frame: sidebar + topbar + content. role config drives nav.
function Page({ role, active, crumb, title, search, topRight, children, padLg }) {
  const cfg = ROLE_NAV[role];
  return (
    <div className="jp">
      <Sidebar role={cfg.label} items={cfg.items} badges={cfg.badges} user={cfg.user} active={active} />
      <div className="jp-main">
        <TopBar crumb={crumb} title={title} search={search} right={topRight} />
        <div className={'jp-content' + (padLg ? ' pad-lg' : '')}>{children}</div>
      </div>
    </div>
  );
}

const ROLE_NAV = {
  seeker: {
    label: 'Job Seeker',
    user: { name: 'Maya Reyes', sub: 'maya@example.com' },
    badges: { 'Messages': 3, 'Applications': 7 },
    items: [
      { icon: 'home',     label: 'Dashboard' },
      { icon: 'search',   label: 'Browse Jobs' },
      { icon: 'paper',    label: 'Applications' },
      { icon: 'bookmark', label: 'Saved' },
      { icon: 'bolt',     label: 'Alerts' },
      { icon: 'msg',      label: 'Messages' },
      { icon: 'user',     label: 'Profile' },
    ],
  },
  employer: {
    label: 'Employer',
    user: { name: 'Northwind HR', sub: 'Northwind Logistics' },
    badges: { 'Applicants': 24 },
    items: [
      { icon: 'home',   label: 'Dashboard' },
      { icon: 'bag',    label: 'Jobs' },
      { icon: 'users',  label: 'Applicants' },
      { icon: 'star',   label: 'Shortlisted' },
      { icon: 'chart',  label: 'Analytics' },
      { icon: 'msg',    label: 'Messages' },
      { icon: 'user',   label: 'Company' },
    ],
  },
  recruiter: {
    label: 'Recruiter',
    user: { name: 'Idris Okafor', sub: 'Bridgepoint Talent' },
    badges: { 'Outreach': 12 },
    items: [
      { icon: 'home',   label: 'Dashboard' },
      { icon: 'users',  label: 'Clients' },
      { icon: 'bag',    label: 'Jobs' },
      { icon: 'search', label: 'Candidate Search' },
      { icon: 'send',   label: 'Outreach' },
      { icon: 'funnel', label: 'Pipeline' },
      { icon: 'chart',  label: 'Analytics' },
      { icon: 'user',   label: 'Profile' },
    ],
  },
  admin: {
    label: 'Administrator',
    user: { name: 'Admin', sub: 'platform@jobportal' },
    badges: { 'Complaints': 5, 'Approvals': 8 },
    items: [
      { icon: 'home',   label: 'Dashboard' },
      { icon: 'bag',    label: 'Employers' },
      { icon: 'users',  label: 'Recruiters' },
      { icon: 'user',   label: 'Seekers' },
      { icon: 'tag',    label: 'Categories' },
      { icon: 'paper',  label: 'Jobs' },
      { icon: 'flag',   label: 'Complaints' },
      { icon: 'chart',  label: 'Analytics' },
    ],
  },
};

// Sample job dataset for reuse
const JOBS = [
  { id: 1, title: 'Senior Backend Engineer',     company: 'Northwind Logistics', loc: 'Lagos · Hybrid',  type: 'Full-time', exp: 'Senior', salary: '₦12M – ₦18M', tags: ['PHP', 'MySQL', 'AWS'], days: 2,  apps: 47, featured: true },
  { id: 2, title: 'Product Designer',            company: 'Halcyon Studio',      loc: 'Remote (West Africa)', type: 'Full-time', exp: 'Mid', salary: '₦8M – ₦11M',  tags: ['Figma', 'UX', 'Prototyping'], days: 1, apps: 31, featured: false },
  { id: 3, title: 'Data Analyst',                company: 'Stellaris Bank',      loc: 'Abuja · On-site', type: 'Full-time', exp: 'Mid',    salary: '₦7M – ₦10M',  tags: ['SQL', 'Tableau', 'Python'], days: 4, apps: 88, featured: true },
  { id: 4, title: 'Customer Success Lead',       company: 'Halcyon Studio',      loc: 'Remote',          type: 'Full-time', exp: 'Senior', salary: '₦10M – ₦14M', tags: ['SaaS', 'CSM'],              days: 5, apps: 19 },
  { id: 5, title: 'Junior Frontend Developer',   company: 'Verdant Health',      loc: 'Lagos · On-site', type: 'Full-time', exp: 'Entry',  salary: '₦4M – ₦6M',   tags: ['React', 'TypeScript'],     days: 0, apps: 124 },
  { id: 6, title: 'DevOps Engineer (Contract)',  company: 'Northwind Logistics', loc: 'Remote',          type: 'Contract',  exp: 'Senior', salary: '₦15k / hr',   tags: ['K8s', 'Terraform', 'CI'],  days: 7, apps: 12 },
];

const APPLICANTS = [
  { name: 'Aisha Bello',     role: 'Senior Backend Engineer', exp: '6 yrs', loc: 'Lagos',  status: 'Shortlisted', applied: 'May 12', match: 92 },
  { name: 'Tunde Adeyemi',   role: 'Senior Backend Engineer', exp: '5 yrs', loc: 'Abuja',  status: 'Interview',   applied: 'May 11', match: 88 },
  { name: 'Chinwe Okafor',   role: 'Product Designer',        exp: '4 yrs', loc: 'Remote', status: 'Reviewed',    applied: 'May 10', match: 84 },
  { name: 'David Mensah',    role: 'Data Analyst',            exp: '3 yrs', loc: 'Accra',  status: 'Submitted',   applied: 'May 14', match: 79 },
  { name: 'Fatima Sule',     role: 'Senior Backend Engineer', exp: '7 yrs', loc: 'Lagos',  status: 'Submitted',   applied: 'May 14', match: 91 },
  { name: 'Ibrahim Yusuf',   role: 'DevOps Engineer',         exp: '5 yrs', loc: 'Remote', status: 'Rejected',    applied: 'May 9',  match: 62 },
];

const statusKind = s => ({
  Shortlisted: 'ok', Interview: 'info', Reviewed: 'warn',
  Submitted:   '',   Rejected: 'bad',   Withdrawn: 'bad',
  Active: 'ok', Closed: '', Draft: 'warn',
  Open: 'warn', Resolved: 'ok',
  Pending: 'warn', Approved: 'ok',
}[s] || '');

Object.assign(window, {
  I, Sidebar, TopBar, Pill, Avatar, Stat, Field, Ph, SparkLine, Bars, Funnel,
  Page, ROLE_NAV, JOBS, APPLICANTS, statusKind,
});
