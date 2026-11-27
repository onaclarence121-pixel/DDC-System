<?php require __DIR__ . '/api/config.php'; ddc_require_role(['executive']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>DDC Executive Dashboard</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/react/18.3.1/umd/react.production.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/react-dom/18.3.1/umd/react-dom.production.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js"></script>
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
body{font-family:'Source Sans 3',sans-serif;color:var(--text);background:#f4f7f4}
#root{min-height:100%;display:flex}

:root{--green-pale:#E8F5E9;--shadow:rgba(0,0,0,.18);--sidebar-w:250px}
body{background:#f4f7f4}
.accent-stripe{position:fixed;left:0;top:0;width:6px;height:100%;background:linear-gradient(to bottom,#F5C200,#2A6B2F,#F5C200);z-index:200}
nav{position:fixed;top:0;left:0;right:0;z-index:100;height:62px;display:flex;align-items:center;justify-content:space-between;gap:12px;padding:0 32px 0 24px;background:rgba(15,35,16,.97);border-bottom:3px solid var(--yellow);box-shadow:0 2px 20px rgba(0,0,0,.4)}
.nav-left,.nav-right{display:flex;align-items:center;gap:14px}
.hamburger{display:flex;align-items:center;background:none;border:none;color:rgba(255,255,255,.7);font-size:1.4rem;cursor:pointer;padding:4px 8px;line-height:1}
.hamburger:hover{color:var(--yellow)}
.nav-brand{display:flex;align-items:center;gap:10px;font-family:'Poppins',sans-serif;font-size:1.15rem;font-weight:700;color:var(--yellow);letter-spacing:2px;text-transform:uppercase;white-space:nowrap}
.nav-brand small{display:block;font-size:.6rem;letter-spacing:2px;color:rgba(255,255,255,.6);font-weight:400}
.nav-logo{width:36px;height:36px;border-radius:3px;object-fit:cover;border:2px solid var(--yellow);background:var(--green-dark)}
.hsearch{width:300px;max-width:30vw;display:flex;align-items:center;gap:8px;background:rgba(255,255,255,.1);border:1px solid rgba(255,255,255,.2);border-radius:20px;padding:6px 14px;color:#cfe3d0;font-size:.82rem}
.hsearch input{border:none;outline:none;background:none;font-size:.82rem;width:100%;color:#fff}
.hsearch input::placeholder{color:#9fc0a1}
.bellwrap{position:relative}
.hicon{font-size:1.3rem;color:rgba(255,255,255,.75);cursor:pointer;position:relative;background:none;border:none}
.hicon:hover{color:var(--yellow)}
.hicon .badge{position:absolute;top:-6px;right:-8px;background:var(--orange);color:#fff;font-size:.6rem;font-weight:700;border-radius:50%;min-width:16px;height:16px;display:flex;align-items:center;justify-content:center;padding:0 3px;border:2px solid #0f2310}
.dropdown{position:absolute;right:-10px;top:42px;width:320px;max-width:90vw;background:#fff;border-radius:6px;border-top:3px solid var(--orange);box-shadow:0 8px 32px rgba(0,0,0,.25);padding:12px 14px;z-index:200}
.dropdown .dh{font-family:'Poppins',sans-serif;font-size:.78rem;color:var(--text-mid);text-transform:uppercase;letter-spacing:1.5px;margin-bottom:6px}
.acct{position:relative}
.user-chip{display:flex;align-items:center;gap:8px;cursor:pointer;padding:4px 10px 4px 4px;border-radius:24px;border:1.5px solid rgba(245,194,0,.3);background:none;font-family:inherit;user-select:none}
.user-chip:hover,.acct.open .user-chip{background:rgba(245,194,0,.12)}
.avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--green-mid),var(--green-light));border:2px solid var(--yellow);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.8rem}
.user-info{display:flex;flex-direction:column;line-height:1.2;text-align:left}
.user-name{font-size:.8rem;font-weight:700;color:#fff;font-family:'Poppins',sans-serif;letter-spacing:.5px}
.user-role{font-size:.6rem;color:rgba(245,194,0,.75);letter-spacing:1px;text-transform:uppercase}
.caret{font-size:.7rem;color:rgba(245,194,0,.8);transition:transform .2s}
.acct.open .caret{transform:rotate(180deg)}
.acct-menu{display:none;position:absolute;top:calc(100% + 10px);right:0;min-width:190px;background:#fff;border-radius:6px;box-shadow:0 8px 32px rgba(0,0,0,.25);border-top:3px solid var(--yellow);overflow:hidden;z-index:200}
.acct.open .acct-menu{display:block}
.acct-item{display:flex;align-items:center;gap:10px;padding:12px 16px;font-family:'Poppins',sans-serif;font-size:.8rem;letter-spacing:1.2px;text-transform:uppercase;color:var(--text);text-decoration:none;cursor:pointer;border:none;border-bottom:1px solid var(--border);background:none;width:100%;text-align:left}
.acct-item:last-child{border-bottom:none}
.acct-item:hover{background:var(--green-pale)}
.acct-item.danger:hover{background:var(--red-bg);color:var(--red)}
.shell{display:flex;margin-top:62px;flex:1;min-width:0;width:100%}
.backdrop{display:none}
.sidebar{width:var(--sidebar-w);flex-shrink:0;background:linear-gradient(180deg,rgba(15,35,16,.97) 0%,rgba(27,77,30,.92) 42%,rgba(15,35,16,.55) 100%),url('sidemenu_bg.png') center bottom/cover no-repeat,#0f2310;border-right:1px solid rgba(245,194,0,.15);display:flex;flex-direction:column;padding-top:8px;position:sticky;top:62px;height:calc(100vh - 62px);overflow-y:auto;overflow-x:hidden;transition:width .3s;z-index:90}
.sidebar.collapsed{width:0}
.role-header{display:flex;align-items:center;gap:10px;padding:14px 20px 10px;cursor:pointer;user-select:none;border-left:3px solid transparent}
.role-header:hover{background:rgba(255,255,255,.05)}
.role-header.active{border-left-color:var(--yellow);background:rgba(245,194,0,.08)}
.role-label{font-family:'Poppins',sans-serif;font-size:.85rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.9);flex:1;white-space:nowrap}
.role-chevron{font-size:.65rem;color:rgba(255,255,255,.4);transition:transform .25s}
.role-group.open .role-chevron{transform:rotate(90deg)}
.role-sub{max-height:0;overflow:hidden;transition:max-height .4s ease}
.role-group.open .role-sub{max-height:500px}
.sub-item{display:flex;align-items:center;padding:9px 20px 9px 38px;font-size:.82rem;font-weight:500;color:rgba(255,255,255,.65);cursor:pointer;border-left:3px solid transparent;position:relative;white-space:nowrap}
.sub-item::before{content:'';position:absolute;left:22px;width:6px;height:6px;border-radius:50%;background:rgba(255,255,255,.2)}
.sub-item:hover,.sub-item.active{background:rgba(255,255,255,.07);color:#fff;border-left-color:var(--yellow)}
.sub-item.active::before,.sub-item:hover::before{background:var(--yellow)}
.sidebar-footer{margin-top:auto;padding:16px 20px;border-top:1px solid rgba(255,255,255,.08);font-size:.68rem;color:rgba(255,255,255,.3);letter-spacing:1px;text-transform:uppercase;white-space:nowrap}
.mainwrap{flex:1;min-width:0;display:flex;flex-direction:column}
.breadcrumb{font-size:.72rem;color:var(--muted);letter-spacing:1px;text-transform:uppercase;margin-bottom:16px}
.breadcrumb span{color:var(--orange)}

main{flex:1;padding:22px 26px 40px;min-width:0}

.banner{position:relative;border-radius:16px;overflow:hidden;padding:26px 28px;color:#fff;
  background:linear-gradient(90deg,rgba(10,38,14,.97) 0%,rgba(15,46,18,.93) 36%,rgba(15,46,18,.50) 68%,rgba(15,46,18,.12) 100%),url('pannel_bg.png') right 40%/72% auto no-repeat,#0F2E12}
.banner::after{content:'';position:absolute;right:-30px;bottom:-40px;width:230px;height:230px;
  background:radial-gradient(circle,rgba(245,194,0,.18),transparent 70%)}
.banner-row{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;position:relative;z-index:1}
.banner h1{font-family:'Poppins',sans-serif;font-size:1.45rem;font-weight:700}
.banner p{font-size:.82rem;color:#d8ead9;margin-top:4px}
.banner-date{background:rgba(255,255,255,.12);border-radius:10px;padding:8px 14px;font-size:.76rem;text-align:right;flex-shrink:0}

.kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:18px}
.kpi-card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:16px;display:flex;gap:12px;align-items:flex-start}
.kpi-ic{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem;flex-shrink:0}
.kpi-label{font-size:.68rem;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.4px}
.kpi-value{font-family:'Poppins',sans-serif;font-size:1.2rem;font-weight:700;color:var(--text);margin-top:3px}
.kpi-delta{font-size:.7rem;color:var(--green-mid);font-weight:600;margin-top:3px}

.grid3{display:grid;grid-template-columns:1.6fr 1fr 1fr;gap:14px;margin-top:16px}
.card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:16px 18px}
.card-title{font-family:'Poppins',sans-serif;font-size:.85rem;font-weight:700;color:var(--green-dark);text-transform:uppercase;letter-spacing:.4px}
.card-link{font-size:.72rem;color:var(--orange);font-weight:600;text-decoration:none}
.card-head{display:flex;align-items:center;justify-content:space-between}
.legend{display:flex;gap:14px;margin-top:6px}
.legend span{font-size:.7rem;color:var(--text-mid);display:flex;align-items:center;gap:5px}
.legend i{width:8px;height:8px;border-radius:50%;display:inline-block}

.donut-wrap{position:relative;display:flex;justify-content:center;margin-top:6px}
.donut-center{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center}
.donut-center .pct{font-family:'Poppins',sans-serif;font-size:1.15rem;font-weight:700;color:var(--green-dark)}
.donut-center .lbl{font-size:.6rem;color:var(--muted)}
.dist-list{margin-top:10px;display:flex;flex-direction:column;gap:6px}
.dist-row{display:flex;align-items:center;justify-content:space-between;font-size:.75rem;color:var(--text-mid)}
.dist-row .lbl{display:flex;align-items:center;gap:7px}
.dist-row i{width:8px;height:8px;border-radius:50%;display:inline-block}

.qa{display:flex;flex-direction:column;gap:8px;margin-top:8px}
.qa button{display:flex;align-items:center;gap:10px;border:none;border-radius:10px;padding:10px 12px;
  color:#fff;font-size:.78rem;font-weight:600;cursor:pointer;font-family:'Source Sans 3',sans-serif}

.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;min-width:560px;border-collapse:collapse;margin-top:10px;font-size:.78rem}
th{text-align:left;color:var(--muted);font-size:.64rem;text-transform:uppercase;letter-spacing:.4px;padding:6px 8px;border-bottom:1.5px solid var(--border)}
td{padding:9px 8px;border-bottom:1px solid #EEF3EE;color:var(--text-mid);vertical-align:middle}
.proj-name{font-weight:700;color:var(--text)}
.proj-loc{font-size:.68rem;color:var(--muted)}
.progress-bar{width:70px;height:6px;background:#EEF3EE;border-radius:4px;overflow:hidden;display:inline-block;margin-right:6px}
.progress-fill{height:100%;background:var(--green-mid)}
.status-badge{font-size:.63rem;font-weight:700;padding:3px 9px;border-radius:6px;white-space:nowrap}

.grid2{display:grid;grid-template-columns:1.6fr 1fr 1fr;gap:14px;margin-top:14px}
.stat-row{display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid #EEF3EE}
.stat-row:last-of-type{border-bottom:none}
.stat-ic{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:.8rem;flex-shrink:0}
.stat-lbl{font-size:.68rem;color:var(--muted);font-weight:600}
.stat-val{font-family:'Poppins',sans-serif;font-size:.92rem;font-weight:700;color:var(--text)}
.quote{margin-top:10px;background:var(--input-bg);border-left:3px solid var(--yellow);border-radius:8px;padding:9px 12px;font-size:.72rem;font-style:italic;color:var(--text-mid)}

.act-row{display:flex;gap:9px;padding:8px 0;border-bottom:1px solid #EEF3EE;font-size:.75rem}
.act-row:last-child{border-bottom:none}
.act-dot{width:8px;height:8px;border-radius:50%;margin-top:5px;flex-shrink:0}
.act-txt b{color:var(--text)}
.act-time{color:var(--muted);font-size:.66rem;margin-top:1px}

.risk-row{display:flex;align-items:center;gap:10px;padding:9px 0;border-bottom:1px solid #EEF3EE;font-size:.76rem}
.risk-row:last-child{border-bottom:none}
.sev{font-size:.62rem;font-weight:700;padding:2px 9px;border-radius:6px;width:52px;text-align:center;flex-shrink:0}

.draft-banner{display:flex;align-items:center;gap:8px;background:#FFF6E0;border:1px solid #F0DFA0;
  border-left:4px solid var(--orange);border-radius:10px;padding:9px 14px;margin:14px 0;font-size:.78rem;color:#8a5a00;font-weight:600}
.mini-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin-bottom:14px}
.mini-kpi{background:var(--input-bg);border:1px solid var(--border);border-radius:10px;padding:12px 14px}
.mini-kpi .lbl{font-size:.64rem;text-transform:uppercase;letter-spacing:.4px;color:var(--muted);font-weight:700}
.mini-kpi .val{font-family:'Poppins',sans-serif;font-size:1.1rem;font-weight:700;color:var(--green-dark);margin-top:4px}
.page-title{font-family:'Poppins',sans-serif;font-weight:700;font-size:1.3rem;color:var(--green-dark)}
.page-sub{font-size:.8rem;color:var(--muted);margin-top:2px}


/* ── admin-dashboard look ── */
main{padding:32px 36px 48px}
.card{border:none;border-top:5px solid var(--yellow);border-radius:6px;box-shadow:0 4px 20px var(--shadow)}
.card-title{letter-spacing:1.5px}
.kpi-card{border:none;border-top:5px solid var(--green-light);border-radius:6px;box-shadow:0 4px 20px var(--shadow)}
.kpi-ic{border-radius:6px}
.banner{border-radius:6px;border-top:5px solid var(--yellow);box-shadow:0 4px 20px var(--shadow)}
.page-title{font-size:1.4rem;letter-spacing:2px;text-transform:uppercase}
.page-sub{font-size:.75rem;letter-spacing:1px;text-transform:uppercase;margin-top:4px}
th{background:var(--green-pale);color:var(--text-mid);padding:10px 12px;letter-spacing:1.2px;border-bottom:2px solid var(--border)}
td{padding:10px 12px}
tbody tr:hover td{background:#f6fbf6}
.mini-kpi{border-radius:6px}
footer{display:flex;align-items:center;justify-content:center;gap:24px;padding:14px;font-size:.7rem;color:rgba(255,255,255,.6);letter-spacing:1px;text-transform:uppercase;background:rgba(10,25,11,.95);border-top:1px solid rgba(245,194,0,.3);margin-top:auto}
@media(max-width:760px){
  nav{padding:0 12px}
  .nav-brand small,.user-info,.hsearch{display:none}
  .sidebar{position:fixed;left:0;top:62px}
  .backdrop{display:block;position:fixed;inset:62px 0 0 0;background:rgba(0,0,0,.4);z-index:80}
  main{padding:20px 16px 40px}
}
@media(max-width:1150px){
  .grid3,.grid2{grid-template-columns:1fr}
  .kpi-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:760px){
  .banner{padding:20px}
  .banner h1{font-size:1.2rem}
}
@media(max-width:520px){
  .kpi-grid{grid-template-columns:1fr}
  .kpi-card{padding:14px}
  .banner-row{align-items:flex-start}
  .banner-date{width:100%;text-align:left;display:flex;gap:10px;align-items:center}
}
</style>
</head>
<body>
<div id="root"></div>
<script>
const { useState, useEffect, useRef } = React;
const h = React.createElement;
const peso = n => '₱' + n.toLocaleString('en-PH');
const GROUPS = [
  { name:'Overview', ic:'🏠', items:['Dashboard'] },
  { name:'Management', ic:'🏢', items:['Projects','Financials','Users & Roles'] },
  { name:'Insights', ic:'📊', items:['Reports','Analytics'] },
];

function statusColor(s){
  const t = s.toLowerCase();
  if (t.includes('on going')||t.includes('active')||t.includes('approved')||t.includes('paid')||t.includes('on track')) return {bg:'#E7F3E8',c:'#2A6B2F'};
  if (t.includes('delayed')||t.includes('overdue')||t.includes('high')||t.includes('critical')) return {bg:'#FFEBEE',c:'#C62828'};
  if (t.includes('pending')||t.includes('review')||t.includes('medium')||t.includes('planning')) return {bg:'#FFF6E0',c:'#8a5a00'};
  if (t.includes('low')||t.includes('completed')) return {bg:'#E7F3E8',c:'#2A6B2F'};
  return {bg:'#EEF3EE',c:'#3D5E40'};
}
const Badge = s => { const c = statusColor(s); return h('span',{className:'status-badge',style:{background:c.bg,color:c.c}}, s); };

/* ---------------- Dashboard data ---------------- */
const PROJECTS = [
  { name:'Vista Residences', loc:'Calmyao, Laguna', code:'PRJ-001', status:'On Going', budget:6500000, spent:5720000, prog:87 },
  { name:'Laguna Commercial Center', loc:'Laguna', code:'PRJ-002', status:'On Going', budget:12000000, spent:7840000, prog:65 },
  { name:'Brgy Hall Extension', loc:'Laguna', code:'PRJ-003', status:'On Going', budget:4200000, spent:2380000, prog:57 },
  { name:'Industrial Warehouse', loc:'Laguna', code:'PRJ-004', status:'Pending', budget:15000000, spent:1280000, prog:12 },
  { name:'Road Expansion', loc:'Laguna', code:'PRJ-005', status:'On Going', budget:8500000, spent:6300000, prog:74 },
  { name:'Townhouse Project', loc:'Laguna', code:'PRJ-006', status:'Delayed', budget:7300000, spent:4900000, prog:48 },
];
const ACTIVITY = [
  { c:'#2A6B2F', t:'Financial report (Q3 2026) generated', by:'by Accountant', time:'2 hours ago' },
  { c:'#E07B00', t:'Budget approval for Project PRJ-004', by:'by Executive', time:'4 hours ago' },
  { c:'#2A6B2F', t:'Forecast analysis completed', by:'by Procurement', time:'6 hours ago' },
  { c:'#F5C200', t:'New project "Townhouse Project" added', by:'by Admin', time:'1 day ago' },
  { c:'#9EBF9F', t:'System backup completed', by:'', time:'1 day ago' },
];
const RISKS = [
  { sev:'High', txt:'Project PRJ-006 is 15% behind schedule', time:'2 days ago' },
  { sev:'Medium', txt:'Material cost increase (Steel)', time:'3 days ago' },
  { sev:'Medium', txt:'Cash flow forecast shows potential shortfall', time:'4 days ago' },
  { sev:'Low', txt:'Budget variance on PRJ-003 (5%)', time:'5 days ago' },
];

function LineChart({ id, labels, datasets, money }){
  const ref = useRef(null);
  useEffect(() => {
    if (typeof Chart==='undefined' || !ref.current) return;
    let chart;
    try {
      chart = new Chart(ref.current, { type:'line', data:{ labels, datasets },
        options:{ responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}},
          scales:{ y:{ ticks:{ callback:v=> money ? '₱'+(v/1e6).toFixed(0)+'M' : v, font:{size:10} }, grid:{color:'#EEF3EE'} },
                   x:{ ticks:{font:{size:10}}, grid:{display:false} } } } });
    } catch(e){ console.error(e); }
    return () => { if (chart) chart.destroy(); };
  }, []);
  return h('canvas', { ref, height:170 });
}
function DonutChart({ data, colors }){
  const ref = useRef(null);
  useEffect(() => {
    if (typeof Chart==='undefined' || !ref.current) return;
    let chart;
    try {
      chart = new Chart(ref.current, { type:'doughnut',
        data:{ datasets:[{ data, backgroundColor:colors, borderWidth:2, borderColor:'#fff' }] },
        options:{ responsive:true, maintainAspectRatio:false, cutout:'72%', plugins:{legend:{display:false}} } });
    } catch(e){ console.error(e); }
    return () => { if (chart) chart.destroy(); };
  }, []);
  return h('canvas', { ref, height:150 });
}

function DashboardPage(){
  const [now] = useState(new Date());
  const dist = [ {l:'Residential',v:32,c:'#1B4D1E'}, {l:'Commercial',v:28,c:'#2A6B2F'}, {l:'Infrastructure',v:22,c:'#F5C200'}, {l:'Ongoing',v:18,c:'#E07B00'} ];

  return h('div', null,
    h('div', { className:'banner' },
      h('div', { className:'banner-row' },
        h('div', null,
          h('h1', null, 'Welcome back, Juan!'),
          h('p', null, "Here's an overview of DDC's financial performance and project status.")
        ),
        h('div', { className:'banner-date' },
          h('div', null, now.toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'})),
          h('div', null, now.toLocaleTimeString('en-US',{hour:'numeric',minute:'2-digit'}))
        )
      )
    ),

    h('div', { className:'kpi-grid' },
      h('div', { className:'kpi-card' }, h('div',{className:'kpi-ic',style:{background:'#2A6B2F'}},'₱'),
        h('div', null, h('div',{className:'kpi-label'},'Total Revenue'), h('div',{className:'kpi-value'},peso(28450000)), h('div',{className:'kpi-delta'},'▲ 12.5% vs last quarter'))),
      h('div', { className:'kpi-card' }, h('div',{className:'kpi-ic',style:{background:'#E07B00'}},'💸'),
        h('div', null, h('div',{className:'kpi-label'},'Total Expenses'), h('div',{className:'kpi-value'},peso(18230000)), h('div',{className:'kpi-delta'},'▲ 8.3% vs last quarter'))),
      h('div', { className:'kpi-card' }, h('div',{className:'kpi-ic',style:{background:'#1B4D1E'}},'📈'),
        h('div', null, h('div',{className:'kpi-label'},'Net Profit'), h('div',{className:'kpi-value'},peso(10220000)), h('div',{className:'kpi-delta'},'▲ 15.7% vs last quarter'))),
      h('div', { className:'kpi-card' }, h('div',{className:'kpi-ic',style:{background:'#3D8C44'}},'🏗'),
        h('div', null, h('div',{className:'kpi-label'},'Active Projects'), h('div',{className:'kpi-value'},'6'), h('div',{className:'kpi-delta'},'of 8 total projects')))
    ),

    h('div', { className:'grid3' },
      h('div', { className:'card' },
        h('div', { className:'card-title' }, 'Financial Performance'),
        h('div', { className:'legend' }, h('span',null,h('i',{style:{background:'#2A6B2F'}}),'Revenue'), h('span',null,h('i',{style:{background:'#E07B00'}}),'Expenses')),
        h(LineChart, { money:true, labels:['Apr','May','Jun','Jul','Aug','Sep'],
          datasets:[
            { label:'Revenue', data:[18,21,24,26,25,28].map(v=>v*1e6), borderColor:'#2A6B2F', backgroundColor:'rgba(42,107,47,.12)', fill:true, tension:.35, pointRadius:2 },
            { label:'Expenses', data:[13,15,16,17,17.5,18].map(v=>v*1e6), borderColor:'#E07B00', backgroundColor:'transparent', borderDash:[5,3], fill:false, tension:.35, pointRadius:2 },
          ] })
      ),
      h('div', { className:'card' },
        h('div', { className:'card-title' }, 'Project Distribution'),
        h('div', { style:{fontSize:'.68rem',color:'var(--muted)',marginTop:'2px'} }, 'Budget Utilization'),
        h('div', { className:'donut-wrap' }, h(DonutChart,{ data:dist.map(d=>d.v), colors:dist.map(d=>d.c) }),
          h('div', { className:'donut-center' }, h('div',{className:'pct'},'68%'), h('div',{className:'lbl'},'Total Budget Used'))),
        h('div', { className:'dist-list' }, dist.map(d => h('div',{key:d.l,className:'dist-row'},
          h('span',{className:'lbl'},h('i',{style:{background:d.c}}),d.l), h('span',null,d.v+'%'))))
      ),
      h('div', { className:'card' },
        h('div', { className:'card-title' }, 'Quick Actions'),
        h('div', { className:'qa' },
          h('button',{style:{background:'#1B4D1E'}},'📄 View Financial Reports'),
          h('button',{style:{background:'#E07B00'}},'📁 Check Project Status'),
          h('button',{style:{background:'#2A6B2F'}},'📈 Run Forecast Analysis'),
          h('button',{style:{background:'#3D8C44'}},'💹 View ROI Report'),
        )
      )
    ),

    h('div', { className:'grid2' },
      h('div', { className:'card' },
        h('div', { className:'card-head' }, h('div',{className:'card-title'},'Project Overview'), h('a',{href:'#',className:'card-link'},'View All Projects →')),
        h('div', { className:'table-wrap' }, h('table', null,
          h('thead', null, h('tr', null, h('th',null,'Project Name'), h('th',null,'Code'), h('th',null,'Status'), h('th',null,'Budget'), h('th',null,'Spent'), h('th',null,'Progress'))),
          h('tbody', null, PROJECTS.map(p => h('tr',{key:p.code},
            h('td', null, h('div',{className:'proj-name'},p.name), h('div',{className:'proj-loc'},p.loc)),
            h('td', null, p.code),
            h('td', null, Badge(p.status)),
            h('td', null, peso(p.budget)),
            h('td', null, peso(p.spent)),
            h('td', null, h('span',{className:'progress-bar'},h('span',{className:'progress-fill',style:{width:p.prog+'%'}})), p.prog+'%')
          )))
        ))
      ),
      h('div', { className:'card' },
        h('div', { className:'card-head' }, h('div',{className:'card-title'},'Financial Highlights'), h('span',{style:{fontSize:'.68rem',color:'var(--muted)'}},'This Quarter')),
        h('div', { className:'stat-row' }, h('div',{className:'stat-ic',style:{background:'#2A6B2F'}},'💰'),
          h('div', null, h('div',{className:'stat-lbl'},'Total Income'), h('div',{className:'stat-val'},peso(7250000)), h('div',{style:{fontSize:'.66rem',color:'#2A6B2F'}},'▲ 14.2%'))),
        h('div', { className:'stat-row' }, h('div',{className:'stat-ic',style:{background:'#E07B00'}},'💸'),
          h('div', null, h('div',{className:'stat-lbl'},'Total Expenses'), h('div',{className:'stat-val'},peso(4860000)), h('div',{style:{fontSize:'.66rem',color:'#8a5a00'}},'▲ 5.8%'))),
        h('div', { className:'stat-row' }, h('div',{className:'stat-ic',style:{background:'#1B4D1E'}},'📊'),
          h('div', null, h('div',{className:'stat-lbl'},'ROI'), h('div',{className:'stat-val'},'12.4%'), h('div',{style:{fontSize:'.66rem',color:'#2A6B2F'}},'▲ 2.4%'))),
        h('div', { className:'quote' }, '"Better financial visibility leads to stronger decisions and greater project success." — DDC Executive Team')
      ),
      h('div', { className:'card' },
        h('div', { className:'card-head' }, h('div',{className:'card-title'},'Recent Activity'), h('a',{href:'#',className:'card-link'},'View All →')),
        ACTIVITY.map((a,i) => h('div', { key:i, className:'act-row' },
          h('span', { className:'act-dot', style:{background:a.c} }),
          h('div', null, h('div',{className:'act-txt'}, a.t, a.by ? h('span',{style:{color:'var(--muted)'}}, ' '+a.by) : null), h('div',{className:'act-time'},a.time))
        ))
      )
    ),

    h('div', { className:'grid3', style:{gridTemplateColumns:'1.6fr 1fr'} },
      h('div', { className:'card' },
        h('div', { className:'card-title' }, 'Financial Forecast (Next 6 Months)'),
        h('div', { className:'legend' }, h('span',null,h('i',{style:{background:'#2A6B2F'}}),'Projected Revenue'), h('span',null,h('i',{style:{background:'#E07B00'}}),'Projected Expenses')),
        h(LineChart, { money:true, labels:['Oct','Nov','Dec','Jan','Feb','Mar'],
          datasets:[
            { label:'Projected Revenue', data:[24,26,27,29,31,33].map(v=>v*1e6), borderColor:'#2A6B2F', backgroundColor:'rgba(42,107,47,.10)', fill:true, tension:.35, pointRadius:2 },
            { label:'Projected Expenses', data:[16,17,17,18,19,20].map(v=>v*1e6), borderColor:'#E07B00', backgroundColor:'transparent', borderDash:[5,3], fill:false, tension:.35, pointRadius:2 },
          ] })
      ),
      h('div', { className:'card' },
        h('div', { className:'card-title' }, '⚠ Top Risks & Alerts'),
        RISKS.map((r,i) => { const c = statusColor(r.sev);
          return h('div', { key:i, className:'risk-row' },
            h('span', { className:'sev', style:{background:c.bg,color:c.c} }, r.sev),
            h('div', null, h('div', null, r.txt), h('div',{className:'act-time'}, r.time))
          ); })
      )
    )
  );
}

/* ---------------- Draft pages for the other categories ---------------- */
const DRAFTS = {
  'Projects': {
    sub: 'Project management — timeline, budget and delivery status per project.',
    kpis: [ {label:'Active Projects',value:'6'}, {label:'On Track',value:'4'}, {label:'Delayed',value:'1'}, {label:'Avg. Progress',value:'61%'} ],
    columns: ['Project Name','Code','Location','Status','Target Completion','Progress'],
    rows: PROJECTS.map(p => [p.name, p.code, p.loc, p.status, 'Q4 2026', p.prog+'%']),
  },
  'Financials': {
    sub: 'Financial management — income, expenses and budget entries by project.',
    kpis: [ {label:'Total Revenue',value:peso(28450000)}, {label:'Total Expenses',value:peso(18230000)}, {label:'Net Profit',value:peso(10220000)}, {label:'Outstanding Invoices',value:peso(1940000)} ],
    columns: ['Entry No.','Project','Type','Amount','Date','Status'],
    rows: [
      ['FIN-2201','Vista Residences','Income', peso(1840000),'Sep 18, 2026','Received'],
      ['FIN-2200','Laguna Commercial Center','Expense', peso(950000),'Sep 15, 2026','Paid'],
      ['FIN-2199','Industrial Warehouse','Income', peso(2400000),'Sep 12, 2026','Pending'],
      ['FIN-2198','Road Expansion','Expense', peso(580000),'Sep 09, 2026','Paid'],
    ],
  },
  'Reports': {
    sub: 'Generated financial and project reports.',
    columns: ['Report Name','Type','Period','Last Generated','Generated By'],
    rows: [
      ['Executive Financial Summary','Financial','Q3 2026','Sep 20, 2026','System'],
      ['Project Status Report','Project','Sep 2026','Sep 19, 2026','Juan Dela Cruz'],
      ['Cash Flow Report','Financial','Sep 2026','Sep 15, 2026','Accountant'],
      ['ROI Analysis','Financial','Q3 2026','Sep 10, 2026','Juan Dela Cruz'],
    ],
  },
  'Analytics': {
    sub: 'Trends across financial performance and project delivery.',
    kpis: [ {label:'Avg. Project Margin',value:'21.4%'}, {label:'Revenue Growth',value:'+12.5%'}, {label:'Cost Variance',value:'+4.1%'} ],
    columns: ['Metric','This Quarter','Last Quarter','Trend'],
    rows: [
      ['Total Revenue', peso(28450000), peso(25300000),'▲'],
      ['Total Expenses', peso(18230000), peso(16840000),'▲'],
      ['Net Profit Margin','35.9%','33.1%','▲'],
      ['Avg. Project Delay','1.8 days','3.2 days','▼'],
    ],
  },
  'Users & Roles': {
    sub: 'Team members and their access levels.',
    columns: ['Name','Role','Department','Status'],
    rows: [
      ['Juan Dela Cruz','Executive','Management','Active'],
      ['Liza Fernandez','Accountant','Financials','Active'],
      ['Noel Garcia','Procurement Officer','Procurement','Active'],
      ['Dan Villareal','Project Manager','Projects','Active'],
    ],
  },
  'Settings': {
    sub: 'Workspace and notification preferences.',
    columns: ['Setting','Description','Status'],
    rows: [
      ['Email Notifications','Alerts for approvals and risk flags','Enabled'],
      ['Auto Report Generation','Weekly executive summary every Monday','Enabled'],
      ['Two-Factor Login','Extra verification step at sign-in','Disabled'],
    ],
  },
};

function DraftPage({ name }){
  const d = DRAFTS[name];
  return h('div', null,
    h('div', { className:'page-title' }, name),
    h('div', { className:'page-sub' }, d.sub),
    h('div', { className:'draft-banner' }, '✎ Draft layout — fields shown are a starting point and can be refined once confirmed.'),
    d.kpis && h('div', { className:'mini-kpis' }, d.kpis.map(k => h('div',{key:k.label,className:'mini-kpi'},
      h('div',{className:'lbl'},k.label), h('div',{className:'val'},k.value)))),
    h('div', { className:'card' },
      h('div', { className:'card-title' }, name + ' — Overview'),
      h('div', { className:'table-wrap' }, h('table', null,
        h('thead', null, h('tr', null, d.columns.map(c => h('th',{key:c},c)))),
        h('tbody', null, d.rows.map((r,i) => h('tr',{key:i}, r.map((cell,j) => {
          const isLast = j === r.length-1;
          const looksStatus = isLast && typeof cell==='string' && /^[A-Za-z ]+$/.test(cell) && !/^[₱▲▼]/.test(cell);
          return h('td', { key:j }, looksStatus ? Badge(cell) : cell);
        })))
      )))
    )
  );
}

function App(){
  const [page, setPage] = useState('Dashboard'), [side, setSide] = useState(window.innerWidth>760), [acct, setAcct] = useState(false);
  const [open, setOpen] = useState({ Overview:true, Management:true, Insights:true });
  useEffect(() => {
    const close = () => setAcct(false), esc = ev => { if (ev.key==='Escape') setAcct(false); };
    document.addEventListener('click', close); document.addEventListener('keydown', esc);
    return () => { document.removeEventListener('click', close); document.removeEventListener('keydown', esc); };
  }, []);
  const goTo = n => { setPage(n); setAcct(false); if (window.innerWidth<=760) setSide(false); window.scrollTo(0,0); };
  const grp = GROUPS.find(g => g.items.includes(page));
  return h('div', { style:{display:'flex',flexDirection:'column',minHeight:'100vh',width:'100%'} },
    h('div', { className:'accent-stripe' }),
    h('nav', null,
      h('div', { className:'nav-left' }, h('button',{className:'hamburger','aria-label':'Menu',onClick:()=>setSide(s=>!s)},'☰'),
        h('div', { className:'nav-brand' }, h('img',{src:'DDC-LOGO.png',alt:'DDC',className:'nav-logo'}), h('div',null,'DDC Portal',h('small',null,'Executive')))),
      h('div', { className:'hsearch' }, '🔍', h('input',{placeholder:'Search projects, reports…'})),
      h('div', { className:'nav-right' },
        h('span', { className:'hicon' }, '🔔', h('span',{className:'badge'},'3')),
        h('div', { className:'acct'+(acct?' open':''), onClick:ev=>ev.stopPropagation() },
          h('button', { className:'user-chip','aria-haspopup':'true','aria-expanded':acct,onClick:()=>setAcct(a=>!a) },
            h('div',{className:'avatar'},'JD'), h('div',{className:'user-info'},h('span',{className:'user-name'},'Account'),h('span',{className:'user-role'},'Executive')), h('span',{className:'caret'},'▾')),
          h('div', { className:'acct-menu', role:'menu' },
            h('button',{className:'acct-item',role:'menuitem',onClick:()=>goTo('Settings')},'⚙️ Settings'),
            h('a',{className:'acct-item danger',role:'menuitem',href:'api/logout.php'},'🚪 Logout'))))),
    h('div', { className:'shell' },
      side && h('div', { className:'backdrop', onClick:()=>setSide(false) }),
      h('aside', { className:'sidebar'+(side?'':' collapsed') },
        GROUPS.map(g => h('div',{key:g.name,className:'role-group'+(open[g.name]?' open':'')},
          h('div',{className:'role-header'+(grp===g?' active':''),onClick:()=>setOpen(o=>({...o,[g.name]:!o[g.name]}))}, h('span',null,g.ic), h('span',{className:'role-label'},g.name), h('span',{className:'role-chevron'},'▶')),
          h('div',{className:'role-sub'}, g.items.map(n => h('a',{key:n,className:'sub-item'+(page===n?' active':''),onClick:()=>goTo(n)},n))))),
        h('div',{className:'sidebar-footer'},'Building Today for a Stronger Tomorrow')),
      h('div', { className:'mainwrap' },
        h('main', null,
          h('div',{className:'breadcrumb'}, (grp?grp.name:'Account')+' › ', h('span',null,page)),
          page==='Dashboard' ? h(DashboardPage) : h(DraftPage,{name:page})),
        h('footer', null, h('span',null,'Delden Construction Corporation | Executive Dashboard'), h('span',null,'Building. Managing. Growing.')))));
}

ReactDOM.createRoot(document.getElementById('root')).render(h(App));
</script>
</body>
</html>