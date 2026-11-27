<?php
// DDC Accountant Dashboard — only accountant (and admin) accounts may open this page.
require __DIR__ . '/api/config.php';

if (empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}
if (!in_array($_SESSION['role'] ?? '', ['accountant', 'admin'], true)) {
    http_response_code(403);
    echo 'Access denied. This page is for Accountant accounts.';
    exit;
}
$USER_JSON = json_encode([
    'name'     => $_SESSION['full_name'] ?? 'Accountant',
    'role'     => $_SESSION['role'] ?? 'accountant',
    'username' => $_SESSION['username'] ?? '',
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>DDC Accountant Dashboard</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Oswald:wght@400;600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/react/18.3.1/umd/react.production.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/react-dom/18.3.1/umd/react-dom.production.min.js"></script>
<style>
:root{
  --yellow:#F5C200; --orange:#E07B00;
  --green-dark:#1B4D1E; --green-mid:#2A6B2F; --green-light:#3D8C44;
  --border:#C8DBC9; --border-dark:#9EBF9F;
  --text:#1A2E1C; --text-mid:#3D5E40; --muted:#6B8E6E;
  --bg:#F3F6F3; --card:#FFFFFF; --input-bg:#F9FBF9;
  --red:#C62828; --red-bg:#FFEBEE;
  --sidebar:#0F2E12;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
html,body{height:100%}
body{font-family:'Source Sans 3',sans-serif;color:var(--text);background:var(--bg);
  padding-top:env(safe-area-inset-top,0px);padding-bottom:env(safe-area-inset-bottom,0px)}
#root{min-height:100%;display:flex}

aside{width:216px;background:var(--sidebar);flex-shrink:0;display:flex;flex-direction:column;
  padding:18px 12px;position:sticky;top:0;height:100vh;height:100dvh;transition:transform .25s ease;z-index:40}
.backdrop{display:none}
.hamburger{display:none;background:none;border:none;font-size:1.15rem;color:var(--text-mid);cursor:pointer;padding:4px}
.brand{display:flex;align-items:center;gap:9px;padding:6px 8px 18px}
.brand img{width:34px;height:34px;border-radius:8px;border:2px solid var(--yellow);background:#fff;object-fit:cover}
.brand .b1{font-family:'Oswald',sans-serif;font-weight:700;color:var(--yellow);font-size:1.05rem;line-height:1}
.brand .b2{font-size:.58rem;color:#9fc0a1;letter-spacing:1px;text-transform:uppercase}
.snav{display:flex;flex-direction:column;gap:2px;flex:1}
.snav button,.snav a.logout{display:flex;align-items:center;gap:11px;padding:10px 12px;border-radius:9px;border:none;
  background:none;color:#bcd4bd;font-size:.83rem;font-weight:600;cursor:pointer;text-align:left;text-decoration:none;
  font-family:'Source Sans 3',sans-serif}
.snav button:hover,.snav a.logout:hover{background:rgba(255,255,255,.06)}
.snav button.active{background:var(--orange);color:#fff}
.snav .ic{width:16px;text-align:center;font-size:.9rem}
.sfoot{padding:14px 10px 4px;border-top:1px solid rgba(255,255,255,.08);margin-top:10px}
.sfoot .t1{font-family:'Oswald',sans-serif;color:#fff;font-size:.92rem;font-weight:700;line-height:1.25}
.sfoot .t2{color:var(--yellow);font-family:'Oswald',sans-serif;font-weight:700;font-size:.92rem}

.mainwrap{flex:1;min-width:0;display:flex;flex-direction:column}
header{display:flex;align-items:center;gap:14px;padding:0 24px;height:58px;background:#fff;
  border-bottom:1px solid var(--border);position:sticky;top:0;z-index:10}
.hright{margin-left:auto;display:flex;align-items:center;gap:16px}
.hicon{font-size:1.05rem;color:var(--text-mid);cursor:pointer;position:relative;background:none;border:none}
.hicon .badge{position:absolute;top:-6px;right:-8px;background:var(--red);color:#fff;font-size:.55rem;
  border-radius:50%;min-width:15px;height:15px;display:flex;align-items:center;justify-content:center;padding:0 3px}
.huser{display:flex;align-items:center;gap:8px}
.huser .av{width:32px;height:32px;border-radius:50%;background:var(--orange);color:#fff;display:flex;
  align-items:center;justify-content:center;font-weight:700;font-size:.8rem}
.huser .nm{font-size:.8rem;font-weight:700;color:var(--text);line-height:1.1}
.huser .rl{font-size:.66rem;color:var(--muted)}
.bellwrap{position:relative}
.dropdown{position:absolute;right:-10px;top:34px;width:320px;max-width:90vw;background:#fff;border:1px solid var(--border);
  border-radius:12px;box-shadow:0 10px 30px rgba(0,0,0,.18);padding:12px 14px;z-index:60}
.dropdown .dh{font-family:'Oswald',sans-serif;font-size:.78rem;color:var(--green-dark);text-transform:uppercase;letter-spacing:.4px;margin-bottom:6px}

main{flex:1;padding:22px 26px 40px;min-width:0}

.banner{position:relative;border-radius:16px;overflow:hidden;padding:26px 28px;color:#fff;
  background:linear-gradient(120deg,#0F2E12 15%,#1B4D1E 55%,#2A6B2F 100%);
  background-image:linear-gradient(100deg,rgba(15,46,18,.94) 25%,rgba(27,77,30,.55) 65%,rgba(224,123,0,.25) 100%),
    repeating-linear-gradient(115deg,rgba(245,194,0,.05) 0 2px,transparent 2px 40px)}
.banner::after{content:'';position:absolute;right:-30px;bottom:-40px;width:230px;height:230px;
  background:radial-gradient(circle,rgba(245,194,0,.18),transparent 70%)}
.banner-row{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;position:relative;z-index:1}
.banner h1{font-family:'Oswald',sans-serif;font-size:1.45rem;font-weight:700}
.banner p{font-size:.82rem;color:#d8ead9;margin-top:4px}
.banner-date{background:rgba(255,255,255,.12);border-radius:10px;padding:8px 14px;font-size:.76rem;text-align:right;flex-shrink:0}

.kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:18px}
.kpi-card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:16px;display:flex;gap:12px;align-items:flex-start}
.kpi-ic{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem;flex-shrink:0}
.kpi-label{font-size:.68rem;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.4px}
.kpi-value{font-family:'Oswald',sans-serif;font-size:1.2rem;font-weight:700;color:var(--text);margin-top:3px}
.kpi-delta{font-size:.7rem;color:var(--green-mid);font-weight:600;margin-top:3px}

.g12{display:grid;grid-template-columns:1fr 1.5fr;gap:14px;margin-top:16px}
.card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:16px 18px;min-width:0}
.card.mt{margin-top:16px}
.card-title{font-family:'Oswald',sans-serif;font-size:.85rem;font-weight:700;color:var(--green-dark);text-transform:uppercase;letter-spacing:.4px}
.card-link{font-size:.72rem;color:var(--orange);font-weight:600;text-decoration:none}
.card-head{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
.card-sub{font-size:.72rem;color:var(--muted);margin-top:2px}

.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;min-width:560px;border-collapse:collapse;margin-top:10px;font-size:.78rem}
th{text-align:left;color:var(--muted);font-size:.64rem;text-transform:uppercase;letter-spacing:.4px;padding:6px 8px;border-bottom:1.5px solid var(--border);white-space:nowrap}
td{padding:9px 8px;border-bottom:1px solid #EEF3EE;color:var(--text-mid);vertical-align:middle}
tfoot td{font-weight:700;color:var(--text);border-top:2px solid var(--border-dark);border-bottom:none;background:var(--input-bg)}
.num{text-align:right;font-variant-numeric:tabular-nums}
td.empty{text-align:center;color:var(--muted);padding:22px}
td.act{white-space:nowrap;text-align:right}
.proj-name{font-weight:700;color:var(--text)}
.proj-loc{font-size:.68rem;color:var(--muted)}
.status-badge{font-size:.63rem;font-weight:700;padding:3px 9px;border-radius:6px;white-space:nowrap;display:inline-block}
.bar{height:9px;background:#EEF3EE;border-radius:6px;overflow:hidden;min-width:90px}
.bar>i{display:block;height:100%;border-radius:6px}
.barcell{min-width:170px}
.barcell .bl{display:flex;justify-content:space-between;font-size:.68rem;margin-top:3px;color:var(--text-mid);gap:8px}

.page-title{font-family:'Oswald',sans-serif;font-weight:700;font-size:1.3rem;color:var(--green-dark)}
.page-sub{font-size:.8rem;color:var(--muted);margin-top:2px}
.page-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap}
.mini-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin:14px 0}
.mini-kpi{background:#fff;border:1px solid var(--border);border-radius:10px;padding:12px 14px}
.mini-kpi .lbl{font-size:.64rem;text-transform:uppercase;letter-spacing:.4px;color:var(--muted);font-weight:700}
.mini-kpi .val{font-family:'Oswald',sans-serif;font-size:1.1rem;font-weight:700;color:var(--green-dark);margin-top:4px}

.tabs{display:flex;gap:6px;border-bottom:1.5px solid var(--border);margin:16px 0 14px;flex-wrap:wrap}
.tab{padding:9px 16px;border:none;background:none;font:700 .82rem 'Source Sans 3',sans-serif;color:var(--muted);cursor:pointer;
  border-bottom:3px solid transparent;margin-bottom:-1.5px}
.tab.active{color:var(--green-dark);border-bottom-color:var(--orange)}

.btn{display:inline-flex;align-items:center;gap:6px;border:none;border-radius:9px;padding:9px 15px;font:700 .78rem 'Source Sans 3',sans-serif;
  cursor:pointer;color:#fff;background:var(--green-mid);text-decoration:none}
.btn:hover{filter:brightness(1.08)}
.btn.primary{background:var(--green-dark)}
.btn.orange{background:var(--orange)}
.btn.ghost{background:#fff;color:var(--text-mid);border:1px solid var(--border-dark)}
.btn.danger{background:#fff;color:var(--red);border:1px solid #EF9A9A}
.btn.sm{padding:5px 10px;font-size:.7rem;border-radius:7px}
.btn:disabled{opacity:.5;cursor:not-allowed}
.act .btn{margin-left:5px}

.fgrid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:10px;align-items:end}
.f label{display:block;font-size:.64rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:var(--text-mid);margin-bottom:4px}
.f input,.f select,.f textarea,.cell-in{width:100%;padding:8px 10px;border:1.5px solid var(--border);border-left:3px solid var(--green-light);
  border-radius:9px;background:var(--input-bg);font:.82rem 'Source Sans 3',sans-serif;color:var(--text);outline:none}
.f input:focus,.f select:focus,.f textarea:focus,.cell-in:focus{border-color:var(--green-mid);border-left-color:var(--yellow);background:#fff;box-shadow:0 0 0 3px rgba(245,194,0,.12)}
.cell-in{padding:6px 8px;min-width:90px}
.f textarea{min-height:80px;resize:vertical}
.form-actions{display:flex;gap:8px;margin-top:12px;flex-wrap:wrap}
.err{color:var(--red);font-size:.74rem;font-weight:700;margin-top:8px}
.note{background:#FFF6E0;border:1px solid #F0DFA0;border-left:4px solid var(--orange);border-radius:10px;padding:9px 14px;margin:12px 0;font-size:.77rem;color:#8a5a00;font-weight:600}
.note.ok{background:#E7F3E8;border-color:#bfdcc1;border-left-color:var(--green-mid);color:var(--green-dark)}
.note.bad{background:var(--red-bg);border-color:#EF9A9A;border-left-color:var(--red);color:#B71C1C}
.toolbar{display:flex;gap:8px;align-items:center;flex-wrap:wrap}
.toolbar .f{min-width:150px}
.spacer{flex:1}

.day-nav{display:flex;align-items:center;gap:8px;margin:10px 0}
.day-nav .dt{font-weight:700;font-size:.82rem;color:var(--text);flex:1;text-align:center}
.task-row{display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid #EEF3EE;font-size:.8rem}
.task-row:last-child{border-bottom:none}
.task-row input{width:16px;height:16px;accent-color:var(--green-dark);cursor:pointer}
.task-row .tx{flex:1;color:var(--text)}
.task-row.done .tx{text-decoration:line-through;color:var(--muted)}
.xbtn{background:none;border:none;color:var(--muted);cursor:pointer;font-size:.9rem}
.xbtn:hover{color:var(--red)}
.add-line{display:flex;gap:8px;margin-top:10px}
.add-line input{flex:1;padding:8px 10px;border:1.5px solid var(--border);border-radius:9px;background:var(--input-bg);font:.82rem 'Source Sans 3',sans-serif;outline:none}

.chips{display:flex;gap:6px;flex-wrap:wrap;margin:10px 0 0}
.chip{background:var(--input-bg);border:1px solid var(--border);border-radius:20px;padding:4px 11px;font-size:.7rem;color:var(--text-mid);font-weight:600}
.chip b{color:var(--green-dark)}

.totalbar{display:flex;justify-content:space-between;align-items:center;background:var(--green-dark);color:#fff;border-radius:10px;padding:12px 16px;margin-top:12px}
.totalbar .l{font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;color:#cfe4d0;font-weight:700}
.totalbar .v{font-family:'Oswald',sans-serif;font-size:1.25rem;font-weight:700;color:var(--yellow)}

.proj-card-head{display:flex;gap:14px;align-items:center;flex-wrap:wrap}

.bs{margin-top:10px}
.bs-sec{font-family:'Oswald',sans-serif;font-size:.78rem;color:var(--green-dark);text-transform:uppercase;letter-spacing:.5px;
  background:var(--input-bg);border-left:3px solid var(--yellow);padding:6px 10px;margin-top:12px}
.bs-line{display:flex;justify-content:space-between;padding:7px 10px;border-bottom:1px solid #EEF3EE;font-size:.8rem;color:var(--text-mid)}
.bs-tot{display:flex;justify-content:space-between;padding:8px 10px;font-weight:700;color:var(--text);font-size:.82rem;border-top:2px solid var(--border-dark)}
.bs-wrap{position:relative}
.ro-mark{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none;
  font-family:'Oswald',sans-serif;font-size:3.2rem;color:rgba(27,77,30,.06);transform:rotate(-18deg);letter-spacing:6px;text-transform:uppercase}

.modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:100;display:flex;align-items:flex-start;justify-content:center;padding:28px 12px;overflow:auto}
.modal-card{background:#fff;border-radius:14px;width:100%;max-width:560px;box-shadow:0 20px 60px rgba(0,0,0,.3)}
.modal-card.wide{max-width:880px}
.modal-head{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--border)}
.modal-head .x{background:none;border:none;font-size:1rem;cursor:pointer;color:var(--muted)}
.modal-body{padding:16px 18px}
.modal-foot{display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap;padding:12px 18px;border-top:1px solid var(--border);background:var(--input-bg);border-radius:0 0 14px 14px}
.doc-head{text-align:center;margin-bottom:10px}
.doc-head .co{font-family:'Oswald',sans-serif;font-weight:700;color:var(--green-dark);font-size:1.05rem;letter-spacing:1px;text-transform:uppercase}
.doc-head .dt{font-size:.74rem;color:var(--muted)}
.kv{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:8px 16px;font-size:.78rem;margin:10px 0}
.kv span{display:block;font-size:.62rem;text-transform:uppercase;letter-spacing:.4px;color:var(--muted);font-weight:700}
.kv div{color:var(--text);font-weight:600}
.scan-img{max-width:100%;border:1px solid var(--border);border-radius:8px;margin-top:10px}

.toast{position:fixed;top:70px;right:20px;background:var(--green-dark);color:#fff;padding:10px 16px;border-radius:10px;
  font-size:.8rem;font-weight:600;z-index:300;box-shadow:0 8px 24px rgba(0,0,0,.25);border-left:4px solid var(--yellow)}
.nrow{padding:7px 0;border-bottom:1px solid #EEF3EE;font-size:.74rem;color:var(--text-mid)}
.nrow:last-child{border-bottom:none}
.nrow b{color:var(--text)}
.nrow .tm{font-size:.64rem;color:var(--muted)}

footer{display:flex;align-items:center;justify-content:space-between;padding:14px 26px;font-size:.68rem;color:#9fc0a1;background:var(--sidebar)}

@media(max-width:1150px){
  .g12{grid-template-columns:1fr}
  .kpi-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:760px){
  .hamburger{display:flex;align-items:center}
  aside{position:fixed;left:0;top:0;transform:translateX(-100%);box-shadow:0 0 30px rgba(0,0,0,.35)}
  aside.open{transform:translateX(0)}
  .backdrop{display:block;position:fixed;inset:0;background:rgba(0,0,0,.4);z-index:30}
  header{padding:0 14px}
  main{padding:16px}
  .banner{padding:20px}
  .banner h1{font-size:1.2rem}
  footer{flex-direction:column;gap:4px;text-align:center;padding:12px}
  .huser .tx{display:none}
}
@media(max-width:520px){
  .kpi-grid{grid-template-columns:1fr}
  .banner-row{align-items:flex-start}
  .banner-date{width:100%;text-align:left;display:flex;gap:10px;align-items:center}
}
@media print{
  aside,header,footer,.noprint,.backdrop,.tabs{display:none!important}
  body{background:#fff}
  main{padding:0}
  .card{border:none;padding:0}
  body.pm #root>div>.mainwrap{display:none}
  body.pm .modal-bg{position:static;background:none;padding:0;display:block}
  body.pm .modal-card{box-shadow:none;max-width:none}
}
</style>
</head>
<body>
<div id="root"></div>
<script>
const USER = <?= $USER_JSON ?>;
const { useState, useEffect, useRef, useContext, createContext } = React;
const h = React.createElement;
const el = t => (p, ...c) => h(t, p, ...c);
const div=el('div'), span=el('span'), btn=el('button'), table=el('table'), thead=el('thead'), tbody=el('tbody'),
      tfoot=el('tfoot'), tr=el('tr'), th=el('th'), td=el('td'), input=el('input'), select=el('select'),
      option=el('option'), label=el('label'), textarea=el('textarea'), p=el('p');

/* ------------------------------ helpers ------------------------------ */
const round2 = n => Math.round((Number(n)||0)*100)/100;
const peso = n => (n<0?'-':'') + '₱' + Math.abs(Number(n)||0).toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2});
const peso0 = n => '₱' + Math.round(Number(n)||0).toLocaleString('en-PH');
const pad = n => String(n).padStart(2,'0');
const fmtDate = d => d.getFullYear()+'-'+pad(d.getMonth()+1)+'-'+pad(d.getDate());
const parseD = s => { const [y,m,d]=s.split('-').map(Number); return new Date(y,m-1,d); };
const addDays = (s,n) => { const d=parseD(s); d.setDate(d.getDate()+n); return fmtDate(d); };
const TODAY = fmtDate(new Date());
const weekStart = s => { const d=parseD(s); d.setDate(d.getDate()-((d.getDay()+6)%7)); return fmtDate(d); };
const nice = s => parseD(s).toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'});
const niceTime = iso => new Date(iso).toLocaleString('en-US',{month:'short',day:'numeric',hour:'numeric',minute:'2-digit'});
const uid = () => Math.random().toString(36).slice(2,10)+Date.now().toString(36).slice(-3);
const sum = (arr,f) => arr.reduce((t,x)=>t+(Number(f?f(x):x)||0),0);
const initials = n => n.split(/\s+/).filter(Boolean).slice(0,2).map(s=>s[0].toUpperCase()).join('');

function statusColor(s){
  const t=s.toLowerCase();
  if (/not submitted|none/.test(t)) return {bg:'#EEF3EE',c:'#3D5E40'};
  if (/rejected|delayed|overdue|high|unbalanced/.test(t)) return {bg:'#FFEBEE',c:'#C62828'};
  if (/pending|review|medium|requested|staging|draft/.test(t)) return {bg:'#FFF6E0',c:'#8a5a00'};
  if (/on going|approved|paid|committed|submitted|completed|balanced|done|low|open/.test(t)) return {bg:'#E7F3E8',c:'#2A6B2F'};
  return {bg:'#EEF3EE',c:'#3D5E40'};
}
const Badge = s => { const c=statusColor(s); return span({className:'status-badge',style:{background:c.bg,color:c.c}}, s); };
const F = (lbl, child, style) => div({className:'f',style}, label(null,lbl), child);

function useStored(key, init){
  const [v,setV] = useState(() => {
    try { const s=localStorage.getItem(key); if (s) return JSON.parse(s); } catch(e){}
    return typeof init==='function' ? init() : init;
  });
  useEffect(() => { try { localStorage.setItem(key, JSON.stringify(v)); } catch(e){} }, [key,v]);
  useEffect(() => {
    const f = e => { if (e.key===key && e.newValue) { try { setV(JSON.parse(e.newValue)); } catch(_){} } };
    window.addEventListener('storage', f);
    return () => window.removeEventListener('storage', f);
  }, [key]);
  return [v,setV];
}

/* ------------------------------ reference data ------------------------------ */
const CAT_GENERAL = ['Office Supplies','Utilities','Fuel & Transportation','Salaries & Wages','Repairs & Maintenance','Meals & Allowances','Taxes & Licenses','Professional Fees','Other'];
const CAT_PROJECT = ['Materials','Labor','Equipment & Rental','Subcontractor','Permits & Fees','Overhead','Other'];
const BASE_ACCOUNTS = [['Cash','asset'],['Accounts Receivable','asset'],['Materials Inventory','asset'],['Equipment','asset'],
  ['Accounts Payable','liability'],['Loans Payable','liability'],['Project Funding','equity'],['Contract Revenue','revenue']];
const expAcct = c => c+' Expense';
const ACCOUNT_NAMES = [...BASE_ACCOUNTS.map(a=>a[0]), ...CAT_PROJECT.map(expAcct)];
const acctType = n => { const b=BASE_ACCOUNTS.find(a=>a[0]===n); return b ? b[1] : (/ Expense$/.test(n)?'expense':'asset'); };
const SECTIONS = ['Assets','Liabilities','Equity'];

function computeSheet(entries){
  const net = {};
  entries.forEach(j => { const a=Number(j.amount)||0; net[j.debit]=(net[j.debit]||0)+a; net[j.credit]=(net[j.credit]||0)-a; });
  const lines = []; let earn = 0;
  Object.keys(net).forEach(n => {
    const t=acctType(n), v=net[n];
    if (t==='asset' && Math.abs(v)>=.005) lines.push({id:uid(),section:'Assets',account:n,amount:round2(v)});
    else if (t==='liability' && Math.abs(v)>=.005) lines.push({id:uid(),section:'Liabilities',account:n,amount:round2(-v)});
    else if (t==='equity' && Math.abs(v)>=.005) lines.push({id:uid(),section:'Equity',account:n,amount:round2(-v)});
    else if (t==='expense') earn -= v;
    else if (t==='revenue') earn += -v;
  });
  if (Math.abs(earn)>=.005) lines.push({id:uid(),section:'Equity',account:'Current Period Earnings',amount:round2(earn)});
  return lines.sort((x,y)=>SECTIONS.indexOf(x.section)-SECTIONS.indexOf(y.section));
}
function sheetTotals(lines){
  const A=sum(lines.filter(l=>l.section==='Assets'),l=>l.amount);
  const L=sum(lines.filter(l=>l.section==='Liabilities'),l=>l.amount);
  const E=sum(lines.filter(l=>l.section==='Equity'),l=>l.amount);
  return {A:round2(A),L:round2(L),E:round2(E),LE:round2(L+E),balanced:Math.abs(A-(L+E))<0.01};
}

/* ------------------------------ seed data ------------------------------ */
const PROJECTS = [
  { name:'Vista Residences', loc:'Calmyao, Laguna', code:'PRJ-001', status:'On Going', budget:6500000, spent:5720000, prog:87 },
  { name:'Laguna Commercial Center', loc:'Laguna', code:'PRJ-002', status:'On Going', budget:12000000, spent:7840000, prog:65 },
  { name:'Brgy Hall Extension', loc:'Laguna', code:'PRJ-003', status:'On Going', budget:4200000, spent:2380000, prog:57 },
  { name:'Industrial Warehouse', loc:'Laguna', code:'PRJ-004', status:'Pending', budget:15000000, spent:1280000, prog:12 },
  { name:'Road Expansion', loc:'Laguna', code:'PRJ-005', status:'On Going', budget:8500000, spent:6300000, prog:74 },
  { name:'Townhouse Project', loc:'Laguna', code:'PRJ-006', status:'Delayed', budget:7300000, spent:4900000, prog:48 },
  { name:'Subdivision Drainage', loc:'Calamba, Laguna', code:'PRJ-007', status:'Completed', budget:5800000, spent:5452000, prog:100, completed:'2026-08-14' },
  { name:'Covered Court Phase 1', loc:'Laguna', code:'PRJ-008', status:'Completed', budget:3200000, spent:3008000, prog:100, completed:'2026-06-30' },
];
const SPLITS = [['Materials',.42],['Labor',.30],['Equipment & Rental',.10],['Subcontractor',.12],['Overhead',.06]];

function seedFinance(){
  const expenses=[], journal=[];
  PROJECTS.forEach(pr => {
    const base = pr.completed || TODAY;
    journal.push({id:uid(),project:pr.code,date:addDays(base,-120),desc:'Project funding received',debit:'Cash',credit:'Project Funding',amount:pr.budget,auto:false});
    const payable = Math.round(pr.budget*0.03);
    journal.push({id:uid(),project:pr.code,date:addDays(base,-40),desc:'Materials delivered on credit',debit:'Materials Inventory',credit:'Accounts Payable',amount:payable,auto:false});
    if (pr.completed) journal.push({id:uid(),project:pr.code,date:addDays(base,-3),desc:'Supplier balance settled',debit:'Accounts Payable',credit:'Cash',amount:payable,auto:false});
    let left = pr.spent, n = 0;
    SPLITS.forEach(([cat,share],si) => {
      const catTotal = si===SPLITS.length-1 ? left : Math.round(pr.spent*share);
      left -= catTotal;
      const half = Math.round(catTotal/2);
      [half, catTotal-half].forEach((amt,k) => {
        const id=uid(), jid=uid(), date=addDays(base,-(n*6+3)); n++;
        expenses.push({id,jid,project:pr.code,date,category:cat,cost:amt,remarks:k?'Second release':'First release'});
        journal.push({id:jid,project:pr.code,date,desc:cat+(k?' – second release':' – first release'),debit:expAcct(cat),credit:'Cash',amount:amt,auto:true,expId:id});
      });
    });
  });
  const committed = {};
  PROJECTS.filter(pr=>pr.completed).forEach(pr => {
    committed[pr.code] = { lines:computeSheet(journal.filter(j=>j.project===pr.code)), version:1,
      submittedAt:pr.completed+'T09:30:00', submittedBy:'Liza Fernandez', note:'Final balance sheet at project completion.' };
  });
  return {expenses,journal,committed};
}
let _seed=null; const SEED=()=> _seed || (_seed=seedFinance());

const SEED_TASKS = () => [
  {id:uid(),date:TODAY,text:'Review pending budget requests from engineers',done:false},
  {id:uid(),date:TODAY,text:'Encode yesterday\'s supplier receipts',done:false},
  {id:uid(),date:TODAY,text:'Prepare payroll for this cut-off',done:false},
  {id:uid(),date:TODAY,text:'Reconcile petty cash',done:true},
  {id:uid(),date:addDays(TODAY,1),text:'Submit Road Expansion balance sheet for review',done:false},
  {id:uid(),date:addDays(TODAY,1),text:'Check supplier payments due this week',done:false},
  {id:uid(),date:addDays(TODAY,-1),text:'File weekly expense summary',done:true},
];
const SEED_REQUESTS = () => [
  {id:'BR-2026-00021',project:'PRJ-001',engineer:'Eng. Mark Reyes',purpose:'Finishing materials – tiles and paint',amount:285000,date:addDays(TODAY,-1),status:'Pending'},
  {id:'BR-2026-00020',project:'PRJ-002',engineer:'Eng. Carla Mendoza',purpose:'Rebar and cement – 3rd floor slab',amount:640000,date:addDays(TODAY,-2),status:'Pending'},
  {id:'BR-2026-00019',project:'PRJ-006',engineer:'Eng. Dan Villareal',purpose:'Roofing materials',amount:198500,date:addDays(TODAY,-3),status:'Pending'},
  {id:'BR-2026-00018',project:'PRJ-005',engineer:'Eng. Paolo Cruz',purpose:'Asphalt and aggregate',amount:420000,date:addDays(TODAY,-5),status:'Approved'},
  {id:'BR-2026-00017',project:'PRJ-003',engineer:'Eng. Mark Reyes',purpose:'Electrical conduits and wiring',amount:96000,date:addDays(TODAY,-6),status:'Rejected'},
];
const SEED_FORMS = () => [
  {id:'FRM-2026-00112',project:'PRJ-001',type:'Daily Site Report',by:'Eng. Mark Reyes',date:addDays(TODAY,-1),data:{'Weather':'Fair','Manpower on site':'42','Work done':'Interior plastering, 2nd floor','Issues':'None'}},
  {id:'FRM-2026-00111',project:'PRJ-002',type:'Material Inspection Report',by:'Eng. Carla Mendoza',date:addDays(TODAY,-1),data:{'Supplier':'Calamba Steel Supply','Item':'16mm deformed bar','Quantity received':'1,200 pcs','Result':'Passed inspection'}},
  {id:'FRM-2026-00109',project:'PRJ-006',type:'Change Order Request',by:'Eng. Dan Villareal',date:addDays(TODAY,-2),data:{'Description':'Additional retaining wall','Cost impact':'₱185,000','Schedule impact':'+6 days','Status':'Awaiting client approval'}},
  {id:'FRM-2026-00107',project:'PRJ-005',type:'Daily Site Report',by:'Eng. Paolo Cruz',date:addDays(TODAY,-2),data:{'Weather':'Light rain','Manpower on site':'35','Work done':'Base course compaction, Sta. 2+100 to 2+400','Issues':'Rain delay of 3 hours'}},
  {id:'FRM-2026-00104',project:'PRJ-003',type:'Request for Information',by:'Eng. Mark Reyes',date:addDays(TODAY,-4),data:{'Subject':'Door schedule conflict, Drawing A-12','Directed to':'Architect','Response needed by':nice(addDays(TODAY,3))}},
  {id:'FRM-2026-00101',project:'PRJ-004',type:'Safety Incident Report',by:'Eng. Carla Mendoza',date:addDays(TODAY,-6),data:{'Incident':'Near miss, falling formwork','Injuries':'None','Corrective action':'Toolbox meeting held, area barricaded'}},
];
const EMPLOYEES = [
  {id:'E001',name:'Roberto Santos',pos:'Foreman',rate:850},
  {id:'E002',name:'Maria Lopez',pos:'Timekeeper',rate:700},
  {id:'E003',name:'Jose Ramirez',pos:'Mason',rate:650},
  {id:'E004',name:'Eduardo Navarro',pos:'Carpenter',rate:650},
  {id:'E005',name:'Ricardo Dizon',pos:'Electrician',rate:720},
  {id:'E006',name:'Teresita Garcia',pos:'Admin Assistant',rate:600},
  {id:'E007',name:'Antonio Bautista',pos:'Heavy Equipment Operator',rate:900},
  {id:'E008',name:'Ramon Aquino',pos:'Laborer',rate:610},
];

/* ------------------------------ payroll helpers ------------------------------ */
function mkPeriod(y,m,half){
  const last=new Date(y,m+1,0).getDate();
  const start=fmtDate(new Date(y,m,half?16:1)), end=fmtDate(new Date(y,m,half?last:15));
  return {key:y+'-'+pad(m+1)+'-'+(half?'B':'A'),start,end,label:nice(start)+' – '+nice(end)};
}
function periodList(){
  const d=parseD(TODAY); let yy=d.getFullYear(), mm=d.getMonth(), half=d.getDate()<=15?0:1; const out=[];
  for (let k=0;k<4;k++){ out.push(mkPeriod(yy,mm,half)); if (half===1) half=0; else { half=1; mm--; if (mm<0){mm=11;yy--;} } }
  return out;
}
function hashStr(s){ let x=2166136261; for (let i=0;i<s.length;i++){ x^=s.charCodeAt(i); x=Math.imul(x,16777619); } return x>>>0; }
const hhmm = m => pad(Math.floor(m/60))+':'+pad(m%60);
function attendance(emp,period){
  const rows=[];
  for (let d=period.start; d<=period.end; d=addDays(d,1)){
    if (d>TODAY || parseD(d).getDay()===0) continue;
    const r=hashStr(emp.id+d);
    if (r%17===0){ rows.push({date:d,status:'Absent',inT:'—',outT:'—',ot:0,value:0}); continue; }
    const ot = (r>>8)%5===0 ? ((r>>11)%3)+1 : 0;
    const inM = 7*60+48+((r>>3)%18), outM = 17*60+((r>>5)%9)+ot*60;
    rows.push({date:d,status:'Present',inT:hhmm(inM),outT:hhmm(outM),ot,value:round2(emp.rate+ot*(emp.rate/8)*1.25)});
  }
  return rows;
}
function annualTax(x){
  if (x<=250000) return 0; if (x<=400000) return (x-250000)*.15; if (x<=800000) return 22500+(x-400000)*.2;
  if (x<=2000000) return 102500+(x-800000)*.25; if (x<=8000000) return 402500+(x-2000000)*.3; return 2202500+(x-8000000)*.35;
}
function suggestDed(emp){
  const monthly=emp.rate*26;
  const sss=round2(Math.min(monthly,35000)*.05/2), ph=round2(Math.min(Math.max(monthly,10000),100000)*.025/2), pi=round2(Math.min(monthly,10000)*.02/2);
  const tax=round2(annualTax((monthly-(sss+ph+pi)*2)*12)/24);
  return {sss,philhealth:ph,pagibig:pi,tax,loans:[]};
}
const dedTotal = d => round2((Number(d.sss)||0)+(Number(d.philhealth)||0)+(Number(d.pagibig)||0)+(Number(d.tax)||0)+sum(d.loans||[],l=>l.amount));

/* ------------------------------ shared UI ------------------------------ */
const Ctx = createContext(null);

function Modal({title,onClose,children,wide,footer}){
  return div({className:'modal-bg',onClick:onClose},
    div({className:'modal-card'+(wide?' wide':''),onClick:e=>e.stopPropagation()},
      div({className:'modal-head noprint'}, div({className:'card-title'},title), btn({className:'x',onClick:onClose,'aria-label':'Close'},'✕')),
      div({className:'modal-body'},children),
      footer && div({className:'modal-foot noprint'},footer)));
}
const printModal = () => { document.body.classList.add('pm'); window.print(); setTimeout(()=>document.body.classList.remove('pm'),300); };
const DocHead = (title,sub) => div({className:'doc-head'}, div({className:'co'},'Delden Construction Corporation'), div({style:{fontWeight:700,color:'var(--text)',fontSize:'.9rem'}},title), sub&&div({className:'dt'},sub));

function ExpenseForm({cats,initial,onSubmit,submitLabel,onCancel}){
  const [v,setV]=useState(initial||{date:TODAY,category:cats[0],cost:'',remarks:''});
  const [err,setErr]=useState('');
  const set=k=>e=>setV(x=>({...x,[k]:e.target.value}));
  const go=e=>{
    e.preventDefault();
    const cost=parseFloat(v.cost);
    if(!v.date){setErr('Date is required.');return;}
    if(!(cost>0)){setErr('Enter a cost greater than zero.');return;}
    setErr('');
    onSubmit({...v,cost:round2(cost),remarks:(v.remarks||'').trim()});
    if(!initial) setV({date:v.date,category:v.category,cost:'',remarks:''});
  };
  return h('form',{onSubmit:go,noValidate:true},
    div({className:'fgrid'},
      F('Date',input({type:'date',value:v.date,onChange:set('date'),'aria-label':'Date'})),
      F('Category of expense',select({value:v.category,onChange:set('category'),'aria-label':'Category'},cats.map(c=>option({key:c,value:c},c)))),
      F('Cost of expense (₱)',input({type:'number',step:'0.01',min:'0',placeholder:'0.00',value:v.cost,onChange:set('cost'),'aria-label':'Cost'})),
      F('Remarks',input({type:'text',placeholder:'Optional note',value:v.remarks,onChange:set('remarks'),'aria-label':'Remarks'}))),
    err&&div({className:'err'},err),
    div({className:'form-actions'},
      btn({type:'submit',className:'btn primary'},submitLabel),
      onCancel&&btn({type:'button',className:'btn ghost',onClick:onCancel},'Cancel')));
}

function ExpenseTable({rows,onEdit,onDelete,empty}){
  const total=sum(rows,r=>r.cost), hasAct=!!(onEdit||onDelete);
  return div({className:'table-wrap'}, table(null,
    thead(null,tr(null,th(null,'Date'),th(null,'Category of Expense'),th({className:'num'},'Cost of Expense'),th(null,'Remarks'),hasAct&&th({className:'noprint'},''))),
    tbody(null, rows.length ? rows.map(r=>tr({key:r.id},
      td(null,nice(r.date)),td(null,r.category),td({className:'num'},peso(r.cost)),td(null,r.remarks||'—'),
      hasAct&&td({className:'act noprint'},
        onEdit&&btn({className:'btn ghost sm',onClick:()=>onEdit(r)},'Edit'),
        onDelete&&btn({className:'btn danger sm',onClick:()=>onDelete(r)},'Delete')))) :
      tr(null,td({colSpan:hasAct?5:4,className:'empty'},empty||'No records yet.'))),
    tfoot(null,tr(null,td({colSpan:2},'Total Expenses'),td({className:'num'},peso(total)),td({colSpan:hasAct?2:1},'')))));
}

function BalanceSheetView({lines,readOnly}){
  const t=sheetTotals(lines);
  return div({className:'bs-wrap'}, readOnly&&div({className:'ro-mark'},'Read-only'),
    div({className:'bs'},
      SECTIONS.map(sec=>{ const ls=lines.filter(l=>l.section===sec); return div({key:sec},
        div({className:'bs-sec'},sec),
        ls.length?ls.map(l=>div({key:l.id,className:'bs-line'},span(null,l.account),span({className:'num'},peso(l.amount)))):div({className:'bs-line'},span({style:{color:'var(--muted)'}},'No entries')),
        div({className:'bs-tot'},span(null,'Total '+sec),span({className:'num'},peso(sec==='Assets'?t.A:sec==='Liabilities'?t.L:t.E)))); }),
      div({className:'totalbar'},
        div(null,div({className:'l'},'Total Assets'),div({className:'v'},peso(t.A))),
        div({style:{textAlign:'right'}},div({className:'l'},'Liabilities + Equity'),div({className:'v'},peso(t.LE)))),
      div({style:{marginTop:8}}, Badge(t.balanced?'Balanced':'Unbalanced'))));
}

/* ------------------------------ DASHBOARD ------------------------------ */
function DashboardPage(){
  const C=useContext(Ctx);
  const [day,setDay]=useState(TODAY), [newTask,setNewTask]=useState(''), [fp,setFp]=useState('all'), [viewForm,setViewForm]=useState(null);
  const dayTasks=C.tasks.filter(t=>t.date===day);
  const open=C.tasks.filter(t=>t.date===TODAY&&!t.done).length;
  const pend=C.requests.filter(r=>r.status==='Pending');
  const ongoing=PROJECTS.filter(x=>!x.completed);
  const wk=weekStart(TODAY);
  const weekTotal=sum(C.expenses.filter(e=>e.date>=wk&&e.date<=addDays(wk,6)&&!e.project),e=>e.cost);
  const forms=C.forms.filter(f=>fp==='all'||f.project===fp);
  const addTask=e=>{e.preventDefault(); if(!newTask.trim())return; C.setTasks(t=>[...t,{id:uid(),date:day,text:newTask.trim(),done:false}]); setNewTask('');};
  const decide=(id,status)=>{C.setRequests(r=>r.map(x=>x.id===id?{...x,status,reviewedBy:USER.name}:x)); C.toast('Budget request '+id+' '+status.toLowerCase()+'.');};
  const now=new Date();
  return div(null,
    div({className:'banner'},div({className:'banner-row'},
      div(null,h('h1',null,'Welcome back, '+USER.name.split(' ')[0]+'!'),p(null,'Here are your tasks, budget requests and project forms for today.')),
      div({className:'banner-date'},div(null,now.toLocaleDateString('en-US',{weekday:'long',month:'short',day:'numeric',year:'numeric'}))))),
    div({className:'kpi-grid'},
      div({className:'kpi-card'},div({className:'kpi-ic',style:{background:'#E07B00'}},'✔'),div(null,div({className:'kpi-label'},'Open Tasks Today'),div({className:'kpi-value'},String(open)),div({className:'kpi-delta'},'of '+C.tasks.filter(t=>t.date===TODAY).length+' for today'))),
      div({className:'kpi-card'},div({className:'kpi-ic',style:{background:'#1B4D1E'}},'📝'),div(null,div({className:'kpi-label'},'Pending Budget Requests'),div({className:'kpi-value'},String(pend.length)),div({className:'kpi-delta'},peso0(sum(pend,r=>r.amount))+' requested'))),
      div({className:'kpi-card'},div({className:'kpi-ic',style:{background:'#3D8C44'}},'🏗'),div(null,div({className:'kpi-label'},'Ongoing Projects'),div({className:'kpi-value'},String(ongoing.length)),div({className:'kpi-delta'},PROJECTS.filter(x=>x.completed).length+' completed'))),
      div({className:'kpi-card'},div({className:'kpi-ic',style:{background:'#2A6B2F'}},'₱'),div(null,div({className:'kpi-label'},'Expenses This Week'),div({className:'kpi-value'},peso0(weekTotal)),div({className:'kpi-delta'},'General records')))),
    div({className:'g12'},
      div({className:'card'},
        div({className:'card-title'},'Tasks Per Day'),
        div({className:'day-nav'},btn({className:'btn ghost sm','aria-label':'Previous day',onClick:()=>setDay(addDays(day,-1))},'◀'),
          div({className:'dt'},(day===TODAY?'Today · ':'')+nice(day)),
          btn({className:'btn ghost sm','aria-label':'Next day',onClick:()=>setDay(addDays(day,1))},'▶')),
        dayTasks.length?dayTasks.map(t=>div({key:t.id,className:'task-row'+(t.done?' done':'')},
          input({type:'checkbox',checked:t.done,onChange:()=>C.setTasks(a=>a.map(x=>x.id===t.id?{...x,done:!x.done}:x)),'aria-label':'Done: '+t.text}),
          span({className:'tx'},t.text),
          btn({className:'xbtn','aria-label':'Remove task',onClick:()=>C.setTasks(a=>a.filter(x=>x.id!==t.id))},'✕'))):
          div({style:{color:'var(--muted)',fontSize:'.8rem',padding:'14px 0'}},'No tasks for this day.'),
        h('form',{className:'add-line',onSubmit:addTask},input({value:newTask,onChange:e=>setNewTask(e.target.value),placeholder:'Add a task for this day…','aria-label':'New task'}),btn({type:'submit',className:'btn primary sm'},'Add'))),
      div({className:'card'},
        div({className:'card-head'},div({className:'card-title'},'Budget Requests'),span({className:'card-sub'},'From engineers')),
        div({className:'table-wrap'},table(null,
          thead(null,tr(null,th(null,'Request'),th(null,'Project'),th(null,'Purpose'),th({className:'num'},'Amount'),th(null,'Status'),th({className:'noprint'},''))),
          tbody(null,C.requests.map(r=>tr({key:r.id},
            td(null,div({className:'proj-name'},r.id),div({className:'proj-loc'},r.engineer+' · '+nice(r.date))),
            td(null,r.project),td(null,r.purpose),td({className:'num'},peso0(r.amount)),td(null,Badge(r.status)),
            td({className:'act'},r.status==='Pending'&&[
              btn({key:'a',className:'btn primary sm',onClick:()=>decide(r.id,'Approved')},'Approve'),
              btn({key:'r',className:'btn danger sm',onClick:()=>decide(r.id,'Rejected')},'Reject')]))))))),
    ),
    div({className:'card mt'},
      div({className:'card-head'},div(null,div({className:'card-title'},'Copy of Forms – Ongoing Projects'),div({className:'card-sub'},'Forms submitted by engineers')),
        div({className:'f',style:{minWidth:200}},select({value:fp,onChange:e=>setFp(e.target.value),'aria-label':'Filter project'},
          option({value:'all'},'All ongoing projects'),ongoing.map(x=>option({key:x.code,value:x.code},x.code+' – '+x.name))))),
      div({className:'table-wrap'},table(null,
        thead(null,tr(null,th(null,'Form No.'),th(null,'Form Type'),th(null,'Project'),th(null,'Submitted By'),th(null,'Date'),th(null,''))),
        tbody(null,forms.length?forms.map(f=>tr({key:f.id},td(null,f.id),td(null,f.type),
          td(null,f.project+' · '+(PROJECTS.find(x=>x.code===f.project)||{}).name),td(null,f.by),td(null,nice(f.date)),
          td({className:'act'},btn({className:'btn ghost sm',onClick:()=>setViewForm(f)},'View copy')))):
          tr(null,td({colSpan:6,className:'empty'},'No forms for this project.')))))),
    viewForm&&h(Modal,{title:'Form Copy',wide:false,onClose:()=>setViewForm(null),
      footer:[btn({key:'p',className:'btn ghost',onClick:printModal},'🖨 Print'),btn({key:'c',className:'btn primary',onClick:()=>setViewForm(null)},'Close')]},
      DocHead(viewForm.type,viewForm.id),
      div({className:'kv'},
        div(null,span(null,'Project'),div(null,viewForm.project+' – '+(PROJECTS.find(x=>x.code===viewForm.project)||{}).name)),
        div(null,span(null,'Submitted by'),div(null,viewForm.by)),
        div(null,span(null,'Date'),div(null,nice(viewForm.date)))),
      table(null,tbody(null,Object.keys(viewForm.data).map(k=>tr({key:k},td({style:{fontWeight:700,color:'var(--text)',width:'38%'}},k),td(null,viewForm.data[k])))))));
}

/* ------------------------------ GENERAL FINANCIAL ------------------------------ */
function GeneralPage(){
  const C=useContext(Ctx);
  const [tab,setTab]=useState('summary');
  return div(null,
    div({className:'page-head'},div(null,div({className:'page-title'},'General Financial Management'),div({className:'page-sub'},'Company-wide expenses — weekly summary and daily records.'))),
    div({className:'tabs'},
      btn({className:'tab'+(tab==='summary'?' active':''),onClick:()=>setTab('summary')},'Summary of Expenses'),
      btn({className:'tab'+(tab==='records'?' active':''),onClick:()=>setTab('records')},'Records of Expenses')),
    tab==='summary'?h(SummaryTab):h(RecordsTab));
}

function RecordsTab(){
  const C=useContext(Ctx);
  const [cat,setCat]=useState('all'), [edit,setEdit]=useState(null), [q,setQ]=useState('');
  const all=C.expenses.filter(e=>!e.project);
  const rows=all.filter(e=>(cat==='all'||e.category===cat)&&(!q||(e.remarks||'').toLowerCase().includes(q.toLowerCase()))).sort((x,y)=>y.date.localeCompare(x.date));
  return div(null,
    div({className:'card'},div({className:'card-title'},'Add Expense Record'),div({style:{marginTop:10}},
      h(ExpenseForm,{cats:CAT_GENERAL,submitLabel:'+ Add Record',onSubmit:v=>{C.setExpenses(x=>[{id:uid(),...v},...x]);C.toast('Expense recorded.');}}))),
    div({className:'card mt'},
      div({className:'card-head'},div({className:'card-title'},'Records of Expenses'),
        div({className:'toolbar noprint'},
          F('Category',select({value:cat,onChange:e=>setCat(e.target.value),'aria-label':'Filter category'},option({value:'all'},'All categories'),CAT_GENERAL.map(c=>option({key:c,value:c},c)))),
          F('Search remarks',input({value:q,onChange:e=>setQ(e.target.value),placeholder:'Search…','aria-label':'Search remarks'})))),
      h(ExpenseTable,{rows,empty:'No expense records match.',onEdit:r=>setEdit(r),
        onDelete:r=>{if(window.confirm('Delete this expense record?')){C.setExpenses(x=>x.filter(e=>e.id!==r.id));C.toast('Record deleted.');}}})),
    edit&&h(Modal,{title:'Edit Expense Record',onClose:()=>setEdit(null)},
      h(ExpenseForm,{cats:CAT_GENERAL,initial:edit,submitLabel:'Save changes',onCancel:()=>setEdit(null),
        onSubmit:v=>{C.setExpenses(x=>x.map(e=>e.id===edit.id?{...e,...v}:e));setEdit(null);C.toast('Record updated.');}})));
}

function SummaryTab(){
  const C=useContext(Ctx);
  const [weekOf,setWeekOf]=useState(weekStart(TODAY));
  const wEnd=addDays(weekOf,6);
  const rows=C.expenses.filter(e=>!e.project&&e.date>=weekOf&&e.date<=wEnd).sort((x,y)=>x.date.localeCompare(y.date));
  const total=round2(sum(rows,r=>r.cost));
  const saved=C.summaries.find(s=>s.week===weekOf);
  const changed=saved&&(saved.total!==total||saved.rows.length!==rows.length);
  const byCat={}; rows.forEach(r=>{byCat[r.category]=(byCat[r.category]||0)+r.cost;});
  const save=()=>{
    C.setSummaries(s=>[{week:weekOf,end:wEnd,rows:rows.map(r=>({...r})),total,savedAt:new Date().toISOString(),auto:false},...s.filter(x=>x.week!==weekOf)].sort((x,y)=>y.week.localeCompare(x.week)));
    C.toast('Weekly summary saved ('+nice(weekOf)+' – '+nice(wEnd)+').');
  };
  return div(null,
    div({className:'card'},
      div({className:'card-head'},div(null,div({className:'card-title'},'Weekly Summary of Expenses'),div({className:'card-sub'},nice(weekOf)+' – '+nice(wEnd))),
        div({className:'toolbar noprint'},
          btn({className:'btn ghost sm','aria-label':'Previous week',onClick:()=>setWeekOf(addDays(weekOf,-7))},'◀ Prev'),
          F('Week of',input({type:'date',value:weekOf,onChange:e=>e.target.value&&setWeekOf(weekStart(e.target.value)),'aria-label':'Week of'})),
          btn({className:'btn ghost sm','aria-label':'Next week',onClick:()=>setWeekOf(addDays(weekOf,7))},'Next ▶'))),
      saved&&!changed&&div({className:'note ok'},'✔ Saved on '+niceTime(saved.savedAt)+(saved.auto?' (auto-saved)':'')+' · '+saved.rows.length+' entries · '+peso(saved.total)),
      saved&&changed&&div({className:'note'},'Records changed since this week was saved ('+niceTime(saved.savedAt)+'). Click “Update saved summary” to save the current figures.'),
      !saved&&rows.length>0&&div({className:'note'},'This week has not been saved yet. It is saved automatically once the week has passed, or you can save it now.'),
      h(ExpenseTable,{rows,empty:'No expenses recorded for this week.'}),
      Object.keys(byCat).length>0&&div({className:'chips'},Object.keys(byCat).map(k=>span({key:k,className:'chip'},k+': ',h('b',null,peso(byCat[k]))))),
      div({className:'totalbar'},div({className:'l'},'Total expenses for the week'),div({className:'v'},peso(total))),
      div({className:'form-actions noprint'},
        btn({className:'btn primary',disabled:!rows.length,onClick:save},saved?'Update saved summary':'Save weekly summary'),
        btn({className:'btn ghost',onClick:()=>window.print()},'🖨 Print'))),
    div({className:'card mt'},
      div({className:'card-title'},'Saved Weekly Summaries'),
      div({className:'table-wrap'},table(null,
        thead(null,tr(null,th(null,'Week'),th({className:'num'},'Entries'),th({className:'num'},'Total Expenses'),th(null,'Saved'),th(null,''))),
        tbody(null,C.summaries.length?C.summaries.map(s=>tr({key:s.week},
          td(null,nice(s.week)+' – '+nice(s.end)),td({className:'num'},String(s.rows.length)),td({className:'num'},peso(s.total)),
          td(null,niceTime(s.savedAt)+(s.auto?' · auto':'')),
          td({className:'act'},btn({className:'btn ghost sm',onClick:()=>{setWeekOf(s.week);window.scrollTo(0,0);}},'Open')))):
          tr(null,td({colSpan:5,className:'empty'},'No saved summaries yet.')))))));
}

/* ------------------------------ PAYROLL ------------------------------ */
function PayrollPage(){
  const C=useContext(Ctx);
  const periods=periodList();
  const [pk,setPk]=useState(periods[0].key);
  const period=periods.find(x=>x.key===pk);
  const [att,setAtt]=useState(null), [edit,setEdit]=useState(null);
  const getDed=emp=>C.deductions[emp.id+'|'+pk]||suggestDed(emp);
  const data=EMPLOYEES.map(emp=>{
    const rows=attendance(emp,period), present=rows.filter(r=>r.status==='Present').length, ot=sum(rows,r=>r.ot);
    const gross=round2(sum(rows,r=>r.value)), ded=getDed(emp), dt=dedTotal(ded);
    return {emp,rows,present,ot,gross,ded,dt,net:round2(gross-dt),custom:!!C.deductions[emp.id+'|'+pk]};
  });
  return div(null,
    div({className:'page-head'},div(null,div({className:'page-title'},'Payroll'),div({className:'page-sub'},'Attendance copies with computed payroll value. Deductions are editable per employee.')),
      div({className:'toolbar noprint'},F('Pay period',select({value:pk,onChange:e=>setPk(e.target.value),'aria-label':'Pay period'},periods.map(x=>option({key:x.key,value:x.key},x.label)))),
        btn({className:'btn ghost',onClick:()=>window.print()},'🖨 Print payroll'))),
    div({className:'mini-kpis'},
      div({className:'mini-kpi'},div({className:'lbl'},'Employees'),div({className:'val'},String(data.length))),
      div({className:'mini-kpi'},div({className:'lbl'},'Total Gross'),div({className:'val'},peso(sum(data,d=>d.gross)))),
      div({className:'mini-kpi'},div({className:'lbl'},'Total Deductions'),div({className:'val'},peso(sum(data,d=>d.dt)))),
      div({className:'mini-kpi'},div({className:'lbl'},'Total Net Pay'),div({className:'val'},peso(sum(data,d=>d.net))))),
    div({className:'card'},
      div({className:'card-title'},'Payroll – '+period.label),
      div({className:'table-wrap'},table({style:{minWidth:820}},
        thead(null,tr(null,th(null,'Employee'),th({className:'num'},'Days'),th({className:'num'},'OT hrs'),th({className:'num'},'Rate/day'),th({className:'num'},'Gross'),th({className:'num'},'Deductions'),th({className:'num'},'Net Pay'),th({className:'noprint'},''))),
        tbody(null,data.map(d=>tr({key:d.emp.id},
          td(null,div({className:'proj-name'},d.emp.name),div({className:'proj-loc'},d.emp.pos)),
          td({className:'num'},String(d.present)),td({className:'num'},String(d.ot)),td({className:'num'},peso0(d.emp.rate)),
          td({className:'num'},peso(d.gross)),
          td({className:'num'},peso(d.dt),d.custom&&div({className:'proj-loc'},'edited')),
          td({className:'num',style:{fontWeight:700,color:d.net<0?'var(--red)':'var(--text)'}},peso(d.net)),
          td({className:'act noprint'},btn({className:'btn ghost sm',onClick:()=>setAtt(d)},'Attendance copy'),btn({className:'btn orange sm',onClick:()=>setEdit(d)},'Edit deductions'))))),
        tfoot(null,tr(null,td({colSpan:4},'Totals'),td({className:'num'},peso(sum(data,d=>d.gross))),td({className:'num'},peso(sum(data,d=>d.dt))),td({className:'num'},peso(sum(data,d=>d.net))),td({className:'noprint'},'')))))),
      div({className:'note'},'Deductions start from suggested amounts (SSS 5% and PhilHealth 2.5% employee shares, Pag-IBIG 2%, withholding tax). Please confirm the current rates before releasing payroll, then use “Edit deductions” to adjust.')),
    att&&h(AttendanceModal,{d:att,period,onClose:()=>setAtt(null)}),
    edit&&h(DeductionModal,{d:edit,pk,onClose:()=>setEdit(null)}));
}

function AttendanceModal({d,period,onClose}){
  const C=useContext(Ctx);
  const key=d.emp.id+'|'+period.key, img=C.scans[key];
  const onFile=e=>{ const f=e.target.files&&e.target.files[0]; if(!f)return; const r=new FileReader(); r.onload=()=>C.setScans(s=>({...s,[key]:r.result})); r.readAsDataURL(f); };
  return h(Modal,{title:'Scanned Attendance Copy',wide:true,onClose,
    footer:[btn({key:'p',className:'btn ghost',onClick:printModal},'🖨 Print'),btn({key:'c',className:'btn primary',onClick:onClose},'Close')]},
    DocHead('Attendance & Computed Payroll',period.label),
    div({className:'kv'},div(null,span(null,'Employee'),div(null,d.emp.name)),div(null,span(null,'Position'),div(null,d.emp.pos)),div(null,span(null,'Daily rate'),div(null,peso(d.emp.rate)))),
    div({className:'table-wrap'},table(null,
      thead(null,tr(null,th(null,'Date'),th(null,'Status'),th(null,'Time in'),th(null,'Time out'),th({className:'num'},'OT hrs'),th({className:'num'},'Computed pay'))),
      tbody(null,d.rows.map(r=>tr({key:r.date},td(null,parseD(r.date).toLocaleDateString('en-US',{weekday:'short',month:'short',day:'numeric'})),
        td(null,r.status),td(null,r.inT),td(null,r.outT),td({className:'num'},String(r.ot)),td({className:'num'},peso(r.value))))),
      tfoot(null,tr(null,td({colSpan:4},'Days present: '+d.present),td({className:'num'},String(d.ot)),td({className:'num'},peso(d.gross)))))),
    div({className:'kv',style:{marginTop:14}},
      div(null,span(null,'Gross pay'),div(null,peso(d.gross))),
      div(null,span(null,'SSS'),div(null,peso(d.ded.sss))),div(null,span(null,'PhilHealth'),div(null,peso(d.ded.philhealth))),
      div(null,span(null,'Pag-IBIG'),div(null,peso(d.ded.pagibig))),div(null,span(null,'Withholding tax'),div(null,peso(d.ded.tax))),
      (d.ded.loans||[]).map(l=>div({key:l.id},span(null,'Loan: '+l.name),div(null,peso(l.amount))))),
    div({className:'totalbar'},div({className:'l'},'Computed net pay'),div({className:'v'},peso(d.net))),
    div({className:'noprint',style:{marginTop:14}},
      F('Attach scanned attendance sheet (image)',input({type:'file',accept:'image/*',onChange:onFile,'aria-label':'Attach scan'})),
      div({className:'proj-loc',style:{marginTop:4}},'The attached scan is shown only in this session (not stored in the database).')),
    img&&h('img',{src:img,alt:'Scanned attendance',className:'scan-img'}));
}

function DeductionModal({d,pk,onClose}){
  const C=useContext(Ctx);
  const [v,setV]=useState({sss:d.ded.sss,philhealth:d.ded.philhealth,pagibig:d.ded.pagibig,tax:d.ded.tax,loans:(d.ded.loans||[]).map(l=>({...l}))});
  const set=k=>e=>setV(x=>({...x,[k]:e.target.value}));
  const setLoan=(id,k,val)=>setV(x=>({...x,loans:x.loans.map(l=>l.id===id?{...l,[k]:val}:l)}));
  const clean={sss:round2(v.sss),philhealth:round2(v.philhealth),pagibig:round2(v.pagibig),tax:round2(v.tax),loans:v.loans.filter(l=>l.name.trim()||Number(l.amount)).map(l=>({id:l.id,name:l.name.trim()||'Loan',amount:round2(l.amount)}))};
  const tot=dedTotal(clean), neg=[v.sss,v.philhealth,v.pagibig,v.tax,...v.loans.map(l=>l.amount)].some(x=>Number(x)<0);
  const save=()=>{ if(neg)return; C.setDeductions(m=>({...m,[d.emp.id+'|'+pk]:clean})); C.toast('Deductions saved for '+d.emp.name+'.'); onClose(); };
  return h(Modal,{title:'Edit Deductions – '+d.emp.name,onClose,
    footer:[btn({key:'r',className:'btn ghost',onClick:()=>{const s=suggestDed(d.emp);setV({...s,loans:v.loans});}},'Reset to suggested'),
      btn({key:'s',className:'btn primary',disabled:neg,onClick:save},'Save deductions')]},
    div({className:'fgrid'},
      F('SSS (₱)',input({type:'number',step:'0.01',min:'0',value:v.sss,onChange:set('sss'),'aria-label':'SSS'})),
      F('PhilHealth (₱)',input({type:'number',step:'0.01',min:'0',value:v.philhealth,onChange:set('philhealth'),'aria-label':'PhilHealth'})),
      F('Pag-IBIG (₱)',input({type:'number',step:'0.01',min:'0',value:v.pagibig,onChange:set('pagibig'),'aria-label':'Pag-IBIG'})),
      F('Withholding tax (₱)',input({type:'number',step:'0.01',min:'0',value:v.tax,onChange:set('tax'),'aria-label':'Tax'}))),
    div({className:'card-title',style:{marginTop:16}},'Loans & other deductions'),
    v.loans.length===0&&div({className:'proj-loc',style:{marginTop:6}},'No loans added.'),
    v.loans.map(l=>div({key:l.id,className:'add-line'},
      input({value:l.name,placeholder:'Loan name (e.g. SSS Salary Loan)',onChange:e=>setLoan(l.id,'name',e.target.value),'aria-label':'Loan name'}),
      input({type:'number',step:'0.01',min:'0',style:{maxWidth:130},value:l.amount,placeholder:'0.00',onChange:e=>setLoan(l.id,'amount',e.target.value),'aria-label':'Loan amount'}),
      btn({className:'xbtn',onClick:()=>setV(x=>({...x,loans:x.loans.filter(y=>y.id!==l.id)})),'aria-label':'Remove loan'},'✕'))),
    btn({className:'btn ghost sm',style:{marginTop:10},onClick:()=>setV(x=>({...x,loans:[...x.loans,{id:uid(),name:'',amount:''}]}))},'+ Add loan / deduction'),
    neg&&div({className:'err'},'Deductions cannot be negative.'),
    div({className:'totalbar'},div({className:'l'},'Total deductions'),div({className:'v'},peso(tot))),
    div({className:'proj-loc',style:{marginTop:8}},'Gross '+peso(d.gross)+' → Net pay '+peso(round2(d.gross-tot))));
}

/* ------------------------------ PER PROJECT ------------------------------ */
function projStats(pr,expenses){
  const spent=round2(sum(expenses.filter(e=>e.project===pr.code),e=>e.cost));
  const remaining=round2(pr.budget-spent);
  const remPct=Math.max(0,Math.round(remaining/pr.budget*100));
  return {spent,remaining,remPct};
}
const remColor = pct => pct>=40?'#2A6B2F':pct>=20?'#E07B00':'#C62828';

function ProjectsPage(){
  const C=useContext(Ctx);
  const ongoing=PROJECTS.filter(x=>!x.completed);
  const st=ongoing.map(x=>({pr:x,...projStats(x,C.expenses)}));
  return div(null,
    div({className:'page-head'},div(null,div({className:'page-title'},'Per Project Financial Management'),div({className:'page-sub'},'Ongoing projects — progress and remaining budget. Open a project to manage its expenses, journal entries and balance sheet.'))),
    div({className:'mini-kpis'},
      div({className:'mini-kpi'},div({className:'lbl'},'Ongoing Projects'),div({className:'val'},String(ongoing.length))),
      div({className:'mini-kpi'},div({className:'lbl'},'Total Budget'),div({className:'val'},peso0(sum(ongoing,x=>x.budget)))),
      div({className:'mini-kpi'},div({className:'lbl'},'Total Spent'),div({className:'val'},peso0(sum(st,x=>x.spent)))),
      div({className:'mini-kpi'},div({className:'lbl'},'Total Remaining'),div({className:'val'},peso0(sum(st,x=>x.remaining))))),
    div({className:'card'},
      div({className:'card-title'},'Ongoing Projects'),
      div({className:'table-wrap'},table({style:{minWidth:900}},
        thead(null,tr(null,th(null,'Project'),th(null,'Status'),th(null,'Progress'),th({className:'num'},'Total Budget'),th(null,'Remaining Budget'),th(null,'Balance Sheet'),th(null,''))),
        tbody(null,st.map(({pr,spent,remaining,remPct})=>{
          const cm=C.committed[pr.code], sg=C.staged[pr.code];
          return tr({key:pr.code},
            td(null,div({className:'proj-name'},pr.name),div({className:'proj-loc'},pr.code+' · '+pr.loc)),
            td(null,Badge(pr.status)),
            td({className:'barcell'},div({className:'bar'},div(null,null),h('i',{style:{width:pr.prog+'%',background:'#2A6B2F'}})),div({className:'bl'},span(null,'Progress'),b2(pr.prog+'%'))),
            td({className:'num'},peso0(pr.budget),div({className:'proj-loc'},'Spent '+peso0(spent))),
            td({className:'barcell'},div({className:'bar'},h('i',{style:{width:remPct+'%',background:remColor(remPct)}})),div({className:'bl'},b2(remPct+'% left'),span(null,peso0(remaining)))),
            td(null,sg?Badge('Staging'):cm?Badge('Submitted v'+cm.version):Badge('Not submitted')),
            td({className:'act'},btn({className:'btn primary sm',onClick:()=>C.openProject(pr.code,'records')},'Open Financial Records →')));
        }))))));
}
const b2 = t => h('b',{style:{color:'var(--text)'}},t);

function ProjectRecords({project}){
  const C=useContext(Ctx);
  const [tab,setTab]=useState('expenses'), [edit,setEdit]=useState(null);
  const code=project.code;
  const st=projStats(project,C.expenses);
  const rows=C.expenses.filter(e=>e.project===code).sort((x,y)=>y.date.localeCompare(x.date));
  const jrows=C.journal.filter(j=>j.project===code).sort((x,y)=>y.date.localeCompare(x.date));
  const addExp=v=>{
    const id=uid(), jid=uid();
    C.setExpenses(x=>[{id,jid,project:code,...v},...x]);
    C.setJournal(j=>[{id:jid,project:code,date:v.date,desc:v.category+(v.remarks?' – '+v.remarks:''),debit:expAcct(v.category),credit:'Cash',amount:v.cost,auto:true,expId:id},...j]);
    C.toast('Expense added and journalized (Dr '+expAcct(v.category)+' / Cr Cash).');
  };
  const updExp=(r,v)=>{
    C.setExpenses(x=>x.map(e=>e.id===r.id?{...e,...v}:e));
    C.setJournal(j=>j.map(y=>y.id===r.jid?{...y,date:v.date,desc:v.category+(v.remarks?' – '+v.remarks:''),debit:expAcct(v.category),amount:v.cost}:y));
    setEdit(null); C.toast('Expense updated.');
  };
  const delExp=r=>{ if(!window.confirm('Delete this expense and its journal entry?'))return; C.setExpenses(x=>x.filter(e=>e.id!==r.id)); C.setJournal(j=>j.filter(y=>y.id!==r.jid)); C.toast('Expense deleted.'); };
  const cm=C.committed[code], sg=C.staged[code];
  return div(null,
    div({className:'page-head'},
      div(null,btn({className:'btn ghost sm noprint',onClick:C.closeProject},'← Back to projects'),
        div({className:'page-title',style:{marginTop:8}},project.name),div({className:'page-sub'},project.code+' · '+project.loc+' · ',Badge(project.status))),
      div({className:'toolbar noprint'},btn({className:'btn orange',onClick:()=>C.openProject(code,'balance')},'Go to Balance Sheet →'))),
    div({className:'mini-kpis'},
      div({className:'mini-kpi'},div({className:'lbl'},'Total Budget'),div({className:'val'},peso0(project.budget))),
      div({className:'mini-kpi'},div({className:'lbl'},'Spent'),div({className:'val'},peso0(st.spent))),
      div({className:'mini-kpi'},div({className:'lbl'},'Remaining'),div({className:'val',style:{color:remColor(st.remPct)}},peso0(st.remaining)+' ('+st.remPct+'%)')),
      div({className:'mini-kpi'},div({className:'lbl'},'Project Progress'),div({className:'val'},project.prog+'%')),
      div({className:'mini-kpi'},div({className:'lbl'},'Balance Sheet'),div({style:{marginTop:6}},sg?Badge('Staging'):cm?Badge('Submitted v'+cm.version):Badge('Not submitted')))),
    div({className:'tabs'},
      btn({className:'tab'+(tab==='expenses'?' active':''),onClick:()=>setTab('expenses')},'Expenses'),
      btn({className:'tab'+(tab==='journal'?' active':''),onClick:()=>setTab('journal')},'Journal Entries')),
    tab==='expenses'?div(null,
      div({className:'card'},div({className:'card-title'},'Add Project Expense'),div({style:{marginTop:10}},h(ExpenseForm,{cats:CAT_PROJECT,submitLabel:'+ Add Expense',onSubmit:addExp}))),
      div({className:'card mt'},div({className:'card-title'},'Project Expenses'),h(ExpenseTable,{rows,empty:'No expenses recorded for this project.',onEdit:r=>setEdit(r),onDelete:delExp}))):
    h(JournalTab,{code,jrows}),
    edit&&h(Modal,{title:'Edit Project Expense',onClose:()=>setEdit(null)},
      h(ExpenseForm,{cats:CAT_PROJECT,initial:edit,submitLabel:'Save changes',onCancel:()=>setEdit(null),onSubmit:v=>updExp(edit,v)})));
}

function JournalTab({code,jrows}){
  const C=useContext(Ctx);
  const blank={date:TODAY,desc:'',debit:'Cash',credit:'Project Funding',amount:''};
  const [v,setV]=useState(blank), [err,setErr]=useState('');
  const set=k=>e=>setV(x=>({...x,[k]:e.target.value}));
  const add=e=>{
    e.preventDefault(); const amt=parseFloat(v.amount);
    if(!v.date)return setErr('Date is required.');
    if(!v.desc.trim())return setErr('Enter a description.');
    if(v.debit===v.credit)return setErr('Debit and credit accounts must be different.');
    if(!(amt>0))return setErr('Enter an amount greater than zero.');
    setErr(''); C.setJournal(j=>[{id:uid(),project:code,date:v.date,desc:v.desc.trim(),debit:v.debit,credit:v.credit,amount:round2(amt),auto:false},...j]);
    setV({...v,desc:'',amount:''}); C.toast('Journal entry added.');
  };
  const totalDr=sum(jrows,j=>j.amount);
  return div(null,
    div({className:'card'},div({className:'card-title'},'Add Journal Entry'),
      h('form',{onSubmit:add,noValidate:true,style:{marginTop:10}},
        div({className:'fgrid'},
          F('Date',input({type:'date',value:v.date,onChange:set('date'),'aria-label':'Journal date'})),
          F('Description',input({value:v.desc,onChange:set('desc'),placeholder:'e.g. Client progress billing received','aria-label':'Journal description'})),
          F('Debit account',select({value:v.debit,onChange:set('debit'),'aria-label':'Debit account'},ACCOUNT_NAMES.map(a=>option({key:a,value:a},a)))),
          F('Credit account',select({value:v.credit,onChange:set('credit'),'aria-label':'Credit account'},ACCOUNT_NAMES.map(a=>option({key:a,value:a},a)))),
          F('Amount (₱)',input({type:'number',step:'0.01',min:'0',value:v.amount,onChange:set('amount'),placeholder:'0.00','aria-label':'Journal amount'}))),
        err&&div({className:'err'},err),
        div({className:'form-actions'},btn({type:'submit',className:'btn primary'},'+ Add Entry')))),
    div({className:'card mt'},div({className:'card-title'},'Journal Entries'),
      div({className:'proj-loc',style:{marginTop:4}},'Every entry posts equal debit and credit. Expenses added in the Expenses tab are journalized automatically.'),
      div({className:'table-wrap'},table(null,
        thead(null,tr(null,th(null,'Date'),th(null,'Description'),th(null,'Debit'),th(null,'Credit'),th({className:'num'},'Amount'),th(null,''))),
        tbody(null,jrows.length?jrows.map(j=>tr({key:j.id},td(null,nice(j.date)),td(null,j.desc,j.auto&&span({className:'proj-loc'},' · auto')),td(null,j.debit),td(null,j.credit),td({className:'num'},peso(j.amount)),
          td({className:'act'},!j.auto&&btn({className:'btn danger sm',onClick:()=>{if(window.confirm('Delete this journal entry?'))C.setJournal(x=>x.filter(y=>y.id!==j.id));}},'Delete')))):
          tr(null,td({colSpan:6,className:'empty'},'No journal entries yet.'))),
        tfoot(null,tr(null,td({colSpan:4},'Total debits = total credits'),td({className:'num'},peso(totalDr)),td(null,'')))))));
}

/* ---- balance sheet with staging ---- */
function BalanceSheetPage({project,completedMode}){
  const C=useContext(Ctx);
  const code=project.code, cm=C.committed[code], sg=C.staged[code];
  const [confirm,setConfirm]=useState(false), [errs,setErrs]=useState([]);
  const entries=C.journal.filter(j=>j.project===code);
  const lines=sg?sg.lines:[];
  const totals=sheetTotals(lines);
  const setStaged=lns=>C.setStaged(s=>({...s,[code]:{...(s[code]||{}),lines:lns,updatedAt:new Date().toISOString()}}));
  const pull=()=>{ if(sg&&!window.confirm('Replace the current staged lines with figures from the journal entries?'))return; C.setStaged(s=>({...s,[code]:{lines:computeSheet(entries),updatedAt:new Date().toISOString()}})); setErrs([]); C.toast('Staged from journal entries. Review and edit before submitting.'); };
  const restage=()=>{ C.setStaged(s=>({...s,[code]:{lines:cm.lines.map(l=>({...l,id:uid()})),updatedAt:new Date().toISOString(),from:cm.version}})); setErrs([]); C.toast('Submitted version copied into staging for editing.'); };
  const upd=(id,k,val)=>setStaged(lines.map(l=>l.id===id?{...l,[k]:val}:l));
  const validate=()=>{
    const e=[];
    if(!lines.length)e.push('Add at least one line.');
    if(lines.some(l=>!l.account.trim()))e.push('Every line needs an account name.');
    if(lines.some(l=>l.amount===''||isNaN(Number(l.amount))))e.push('Every line needs a valid amount.');
    if(!totals.balanced)e.push('Total Assets ('+peso(totals.A)+') must equal Liabilities + Equity ('+peso(totals.LE)+'). Difference: '+peso(round2(totals.A-totals.LE))+'.');
    return e;
  };
  const trySubmit=()=>{ const e=validate(); setErrs(e); if(!e.length)setConfirm(true); };
  return div(null,
    div({className:'page-head'},
      div(null,btn({className:'btn ghost sm noprint',onClick:()=>completedMode?C.closeProject():C.openProject(code,'records')},completedMode?'← Back to completed projects':'← Back to financial records'),
        div({className:'page-title',style:{marginTop:8}},'Balance Sheet – '+project.name),div({className:'page-sub'},project.code+' · Staging area: review and correct before committing.'))),
    sg?div(null,
      div({className:'note'},'Staging — these figures are not yet part of the balance sheet. Edit anything that looks wrong, then submit.'+(sg.from?' (Editing a copy of submitted version '+sg.from+'.)':'')),
      div({className:'card'},
        div({className:'card-head'},div({className:'card-title'},'Staged Balance Sheet'),
          div({className:'toolbar noprint'},btn({className:'btn ghost sm',onClick:pull},'↻ Re-pull from journal'),
            btn({className:'btn ghost sm',onClick:()=>{if(window.confirm('Discard the staged changes?')){C.setStaged(s=>{const n={...s};delete n[code];return n;});setErrs([]);}}},'Discard staging'))),
        SECTIONS.map(sec=>div({key:sec},
          div({className:'bs-sec'},sec),
          div({className:'table-wrap'},table({style:{minWidth:420,marginTop:0}},tbody(null,
            lines.filter(l=>l.section===sec).map(l=>tr({key:l.id},
              td(null,input({className:'cell-in',value:l.account,onChange:e=>upd(l.id,'account',e.target.value),'aria-label':'Account name'})),
              td({style:{width:140}},select({className:'cell-in',value:l.section,onChange:e=>upd(l.id,'section',e.target.value),'aria-label':'Section'},SECTIONS.map(s=>option({key:s,value:s},s)))),
              td({style:{width:170}},input({className:'cell-in num',type:'number',step:'0.01',value:l.amount,onChange:e=>upd(l.id,'amount',e.target.value),'aria-label':'Amount'})),
              td({className:'act',style:{width:60}},btn({className:'xbtn',onClick:()=>setStaged(lines.filter(x=>x.id!==l.id)),'aria-label':'Remove line'},'✕')))),
            lines.filter(l=>l.section===sec).length===0&&tr(null,td({colSpan:4,className:'empty',style:{padding:10}},'No lines')))))),
          div({className:'bs-tot'},span(null,'Total '+sec),span({className:'num'},peso(sec==='Assets'?totals.A:sec==='Liabilities'?totals.L:totals.E))))),
        div({className:'form-actions noprint'},SECTIONS.map(sec=>btn({key:sec,className:'btn ghost sm',onClick:()=>setStaged([...lines,{id:uid(),section:sec,account:'',amount:''}])},'+ Add '+sec.replace(/s$/,'')+' line'))),
        div({className:'totalbar'},div(null,div({className:'l'},'Total Assets'),div({className:'v'},peso(totals.A))),div({style:{textAlign:'right'}},div({className:'l'},'Liabilities + Equity'),div({className:'v'},peso(totals.LE)))),
        div({style:{marginTop:8}},Badge(totals.balanced?'Balanced':'Unbalanced')),
        errs.length>0&&div({className:'note bad'},errs.map((x,k)=>div({key:k},'• '+x))),
        div({className:'form-actions noprint'},btn({className:'btn primary',onClick:trySubmit},'Submit to Balance Sheet')))):
    div({className:'card'},
      div({className:'card-title'},'No staged balance sheet'),
      div({className:'proj-loc',style:{margin:'6px 0 12px'}},'Pull the latest figures from this project\'s journal entries into the staging area. Nothing is committed until you submit.'),
      div({className:'form-actions'},
        btn({className:'btn primary',onClick:pull,disabled:!entries.length},'Stage from journal entries'),
        cm&&btn({className:'btn ghost',onClick:restage},'Edit submitted version (v'+cm.version+')'))),
    cm&&div({className:'card mt'},
      div({className:'card-head'},div(null,div({className:'card-title'},'Committed Balance Sheet – Version '+cm.version),div({className:'card-sub'},'Submitted '+niceTime(cm.submittedAt)+' by '+cm.submittedBy)),
        div({className:'toolbar noprint'},Badge('Submitted'),btn({className:'btn ghost sm',onClick:()=>window.print()},'🖨 Print'))),
      cm.note&&div({className:'proj-loc',style:{margin:'6px 0'}},'Note: '+cm.note),
      h(BalanceSheetView,{lines:cm.lines})),
    confirm&&h(CommitModal,{project,lines,totals,onClose:()=>setConfirm(false),onDone:()=>setConfirm(false)}));
}

function CommitModal({project,lines,totals,onClose,onDone}){
  const C=useContext(Ctx);
  const [note,setNote]=useState('');
  const go=()=>{ C.commitSheet(project,lines,note.trim()); onDone(); };
  return h(Modal,{title:'Submit to Balance Sheet',onClose,
    footer:[btn({key:'c',className:'btn ghost',onClick:onClose},'Cancel'),btn({key:'s',className:'btn primary',onClick:go},'Confirm & submit')]},
    p({style:{fontSize:'.84rem',color:'var(--text-mid)'}},'This commits the staged figures for ',h('b',null,project.name),' as the new balance sheet and sends a notification to the ',h('b',null,'Admin and Executive'),'.'),
    div({className:'kv',style:{marginTop:12}},div(null,span(null,'Total assets'),div(null,peso(totals.A))),div(null,span(null,'Liabilities + equity'),div(null,peso(totals.LE)))),
    F('Note for reviewers (optional)',textarea({value:note,onChange:e=>setNote(e.target.value),placeholder:'e.g. Updated after October billing','aria-label':'Submission note'})));
}

/* ------------------------------ COMPLETED ------------------------------ */
function CompletedPage(){
  const C=useContext(Ctx);
  const [view,setView]=useState(null), [reqFor,setReqFor]=useState(null);
  const done=PROJECTS.filter(x=>x.completed);
  const reqOf=code=>C.editReqs.find(r=>r.project===code&&(r.status==='Pending'||r.status==='Approved'));
  return div(null,
    div({className:'page-head'},div(null,div({className:'page-title'},'Completed Projects'),div({className:'page-sub'},'Complete expense copies and read-only balance sheets. Changes need approval.'))),
    div({className:'card',style:{marginTop:14}},
      div({className:'card-title'},'Completed Projects'),
      div({className:'table-wrap'},table({style:{minWidth:820}},
        thead(null,tr(null,th(null,'Project'),th(null,'Completed'),th({className:'num'},'Total Budget'),th({className:'num'},'Total Expenses'),th({className:'num'},'Variance'),th(null,'Edit request'),th(null,''))),
        tbody(null,done.map(pr=>{ const s=projStats(pr,C.expenses), rq=reqOf(pr.code);
          return tr({key:pr.code},
            td(null,div({className:'proj-name'},pr.name),div({className:'proj-loc'},pr.code+' · '+pr.loc)),
            td(null,nice(pr.completed)),td({className:'num'},peso0(pr.budget)),td({className:'num'},peso0(s.spent)),
            td({className:'num',style:{color:s.remaining>=0?'var(--green-mid)':'var(--red)',fontWeight:700}},peso0(s.remaining)),
            td(null,rq?Badge('Edit '+(rq.status==='Pending'?'requested':'approved')):'—'),
            td({className:'act'},btn({className:'btn ghost sm',onClick:()=>setView({pr,kind:'exp'})},'Expenses copy'),btn({className:'btn primary sm',onClick:()=>setView({pr,kind:'bs'})},'Balance sheet')));
        }))))),
    view&&view.kind==='exp'&&h(Modal,{title:'Complete Copy of Expenses',wide:true,onClose:()=>setView(null),
      footer:[btn({key:'p',className:'btn ghost',onClick:printModal},'🖨 Print'),btn({key:'c',className:'btn primary',onClick:()=>setView(null)},'Close')]},
      DocHead('Project Expense Ledger',view.pr.name+' ('+view.pr.code+')'),
      h(ExpenseTable,{rows:C.expenses.filter(e=>e.project===view.pr.code).sort((x,y)=>x.date.localeCompare(y.date))})),
    view&&view.kind==='bs'&&(()=>{ const pr=view.pr, cm=C.committed[pr.code], rq=reqOf(pr.code);
      return h(Modal,{title:'Balance Sheet (Read-only)',wide:true,onClose:()=>setView(null),
        footer:[btn({key:'p',className:'btn ghost',onClick:printModal},'🖨 Print'),
          !rq&&btn({key:'r',className:'btn orange',onClick:()=>{setReqFor(pr);setView(null);}},'Request edit'),
          rq&&rq.status==='Pending'&&span({key:'b'},Badge('Edit requested – waiting for admin approval')),
          rq&&rq.status==='Approved'&&btn({key:'e',className:'btn primary',onClick:()=>{C.reopenForEdit(pr.code);setView(null);}},'Open for editing'),
          btn({key:'c',className:'btn ghost',onClick:()=>setView(null)},'Close')]},
        DocHead('Balance Sheet',pr.name+' ('+pr.code+')'),
        cm?div(null,div({className:'proj-loc',style:{textAlign:'center',marginBottom:6}},'Version '+cm.version+' · Submitted '+niceTime(cm.submittedAt)+' by '+cm.submittedBy),h(BalanceSheetView,{lines:cm.lines,readOnly:true})):div({className:'note'},'No balance sheet has been submitted for this project.')); })(),
    reqFor&&h(EditRequestModal,{pr:reqFor,onClose:()=>setReqFor(null)}));
}

function EditRequestModal({pr,onClose}){
  const C=useContext(Ctx);
  const [reason,setReason]=useState(''), [err,setErr]=useState('');
  const send=()=>{ if(reason.trim().length<5){setErr('Please explain why the balance sheet needs to be edited.');return;} C.requestEdit(pr,reason.trim()); onClose(); };
  return h(Modal,{title:'Request Edit – '+pr.name,onClose,
    footer:[btn({key:'c',className:'btn ghost',onClick:onClose},'Cancel'),btn({key:'s',className:'btn primary',onClick:send},'Send request')]},
    p({style:{fontSize:'.84rem',color:'var(--text-mid)',marginBottom:10}},'Completed balance sheets are locked. Your request goes to the Admin and Executive for approval.'),
    F('Reason for edit',textarea({value:reason,onChange:e=>setReason(e.target.value),placeholder:'e.g. Supplier invoice was posted to the wrong account','aria-label':'Reason'})),
    err&&div({className:'err'},err));
}

/* ------------------------------ APP ------------------------------ */
const NAV=[{k:'dashboard',n:'Dashboard',ic:'🏠'},{k:'general',n:'General Financial',ic:'💳'},{k:'payroll',n:'Payroll',ic:'👥'},{k:'projects',n:'Per Project Financial',ic:'📁'},{k:'completed',n:'Completed Projects',ic:'✅'}];

function App(){
  const [page,setPage]=useState('dashboard'), [pv,setPv]=useState(null), [navOpen,setNavOpen]=useState(false), [bell,setBell]=useState(false), [msg,setMsg]=useState('');
  const [tasks,setTasks]=useStored('ddc_acct_tasks',SEED_TASKS);
  const [requests,setRequests]=useStored('ddc_acct_requests',SEED_REQUESTS);
  const [forms]=useState(SEED_FORMS);
  const [expenses,setExpenses]=useStored('ddc_acct_expenses',()=>{
    const gen=[ ['Fuel & Transportation',4850,'Service vehicle fuel'],['Office Supplies',2380,'Printer paper and ink'],['Utilities',18420,'Electricity – main office'],['Meals & Allowances',3600,'Site visit meals'],['Repairs & Maintenance',7250,'Generator servicing'],['Professional Fees',15000,'Retainer – legal'] ];
    const out=gen.map((g,k)=>({id:uid(),date:addDays(TODAY,-k),category:g[0],cost:g[1],remarks:g[2]}));
    gen.slice(0,4).forEach((g,k)=>out.push({id:uid(),date:addDays(weekStart(TODAY),-(k+2)),category:g[0],cost:round2(g[1]*0.8),remarks:g[2]}));
    return [...out,...SEED().expenses];
  });
  const [summaries,setSummaries]=useStored('ddc_acct_summaries',[]);
  const [journal,setJournal]=useStored('ddc_acct_journal',()=>SEED().journal);
  const [staged,setStaged]=useStored('ddc_acct_staged',{});
  const [committed,setCommitted]=useStored('ddc_acct_committed',()=>SEED().committed);
  const [deductions,setDeductions]=useStored('ddc_acct_deductions',{});
  const [notifs,setNotifs]=useStored('ddc_notifications',[]);
  const [editReqs,setEditReqs]=useStored('ddc_edit_requests',[]);
  const [scans,setScans]=useState({});

  const toast=m=>{setMsg(m);clearTimeout(window.__tt);window.__tt=setTimeout(()=>setMsg(''),3400);};
  const notify=(title,message,project)=>setNotifs(n=>[{id:uid(),to:['admin','executive'],from:USER.name,fromRole:'accountant',title,message,project,createdAt:new Date().toISOString(),read:false},...n]);

  /* auto-save weekly summaries for weeks that have already ended */
  useEffect(()=>{
    const weeks={}; expenses.filter(e=>!e.project).forEach(e=>{const w=weekStart(e.date); if(addDays(w,6)<TODAY) (weeks[w]=weeks[w]||[]).push(e);});
    const add=Object.keys(weeks).filter(w=>!summaries.some(s=>s.week===w)).map(w=>({week:w,end:addDays(w,6),rows:weeks[w].map(r=>({...r})),total:round2(sum(weeks[w],r=>r.cost)),savedAt:addDays(w,7)+'T08:00:00',auto:true}));
    if(add.length) setSummaries(s=>[...add,...s].sort((x,y)=>y.week.localeCompare(x.week)));
  },[]);

  const goTo=k=>{setPage(k);setPv(null);setNavOpen(false);setBell(false);window.scrollTo(0,0);};
  const openProject=(code,sub)=>{setPv({code,sub});window.scrollTo(0,0);};
  const closeProject=()=>{setPv(null);window.scrollTo(0,0);};
  const commitSheet=(project,lines,note)=>{
    const prev=committed[project.code], version=(prev?prev.version:0)+1;
    setCommitted(c=>({...c,[project.code]:{lines:lines.map(l=>({...l,amount:round2(l.amount),account:l.account.trim()})),version,submittedAt:new Date().toISOString(),submittedBy:USER.name,note}}));
    setStaged(s=>{const n={...s};delete n[project.code];return n;});
    setEditReqs(r=>r.map(x=>x.project===project.code&&x.status==='Approved'?{...x,status:'Done'}:x));
    notify('Balance sheet submitted – '+project.name,'Version '+version+' of the balance sheet for '+project.code+' was submitted by '+USER.name+'.'+(note?' Note: '+note:''),project.code);
    toast('Balance sheet v'+version+' submitted. Admin and Executive notified.');
  };
  const requestEdit=(pr,reason)=>{
    setEditReqs(r=>[{id:uid(),project:pr.code,projectName:pr.name,reason,requestedBy:USER.name,requestedAt:new Date().toISOString(),status:'Pending'},...r]);
    notify('Edit requested – '+pr.name,USER.name+' requests to edit the completed balance sheet of '+pr.code+'. Reason: '+reason,pr.code);
    toast('Edit request sent to Admin and Executive.');
  };
  const reopenForEdit=code=>{
    const cm=committed[code]; if(!cm)return;
    setStaged(s=>({...s,[code]:{lines:cm.lines.map(l=>({...l,id:uid()})),updatedAt:new Date().toISOString(),from:cm.version}}));
    setPage('completed'); setPv({code,sub:'balance'});
  };

  const ctx={tasks,setTasks,requests,setRequests,forms,expenses,setExpenses,summaries,setSummaries,journal,setJournal,staged,setStaged,committed,deductions,setDeductions,
    notifs,editReqs,scans,setScans,toast,openProject,closeProject,commitSheet,requestEdit,reopenForEdit};

  const openTasks=tasks.filter(t=>t.date===TODAY&&!t.done).length, pendReq=requests.filter(r=>r.status==='Pending').length;
  const pendEdit=editReqs.filter(r=>r.status==='Pending'||r.status==='Approved').length;
  const badge=openTasks+pendReq;

  let content;
  if(pv){ const pr=PROJECTS.find(x=>x.code===pv.code); content=pv.sub==='balance'?h(BalanceSheetPage,{project:pr,completedMode:page==='completed'}):h(ProjectRecords,{project:pr}); }
  else content={dashboard:h(DashboardPage),general:h(GeneralPage),payroll:h(PayrollPage),projects:h(ProjectsPage),completed:h(CompletedPage)}[page];

  return h(Ctx.Provider,{value:ctx},
    div({style:{display:'flex',width:'100%'}},
      navOpen&&div({className:'backdrop',onClick:()=>setNavOpen(false)}),
      h('aside',{className:navOpen?'open':''},
        div({className:'brand'},h('img',{src:'DDC-LOGO.png',alt:'DDC'}),div(null,div({className:'b1'},'DDC'),div({className:'b2'},'Delden Construction Corporation'))),
        div({className:'snav'},NAV.map(n=>btn({key:n.k,className:page===n.k?'active':'',onClick:()=>goTo(n.k)},span({className:'ic'},n.ic),n.n)),
          h('a',{className:'logout',href:'api/logout.php',style:{marginTop:'auto'}},span({className:'ic'},'⎋'),'Log out')),
        div({className:'sfoot'},div({className:'t1'},'Building Today for a'),div({className:'t2'},'Stronger Tomorrow'))),
      div({className:'mainwrap'},
        h('header',null,
          btn({className:'hamburger',onClick:()=>setNavOpen(o=>!o),'aria-label':'Menu'},'☰'),
          div({className:'hright'},
            div({className:'bellwrap'},btn({className:'hicon','aria-label':'Notifications',onClick:()=>setBell(b=>!b)},'🔔',badge>0&&span({className:'badge'},String(badge))),
              bell&&div({className:'dropdown'},
                div({className:'dh'},'Alerts'),
                div({className:'nrow'},b2(String(openTasks)),' open task(s) today'),
                div({className:'nrow'},b2(String(pendReq)),' pending budget request(s)'),
                pendEdit>0&&div({className:'nrow'},b2(String(pendEdit)),' balance sheet edit request(s)'),
                div({className:'dh',style:{marginTop:10}},'Sent to Admin & Executive'),
                notifs.length?notifs.slice(0,5).map(n=>div({key:n.id,className:'nrow'},b2(n.title),div({className:'tm'},niceTime(n.createdAt)))):div({className:'nrow'},'Nothing sent yet.'))),
            div({className:'huser'},div({className:'av'},initials(USER.name)),div({className:'tx'},div({className:'nm'},USER.name),div({className:'rl'},USER.role==='admin'?'Admin (Accountant view)':'Accountant'))))),
        h('main',null,content),
        h('footer',null,span(null,'Delden Construction Corporation | Accountant Dashboard'),span(null,'Building. Managing. Growing.'))),
      msg&&div({className:'toast',role:'status'},msg)));
}

ReactDOM.createRoot(document.getElementById('root')).render(h(App));
</script>
</body>
</html>