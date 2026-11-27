<?php require __DIR__ . '/api/config.php'; ddc_require_role(['engineer']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>DDC Engineer Dashboard</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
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
.role-label{font-family:'Poppins',sans-serif;font-size:.70rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,.9);flex:1;white-space:nowrap}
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
.page-title{font-family:'Poppins',sans-serif;font-weight:700;font-size:1.3rem;color:var(--green-dark)}
.page-sub{font-size:.8rem;color:var(--muted);margin-top:2px}

.grid2{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:18px}
.card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:16px 18px}
.card-head{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap}
.card-title{font-family:'Poppins',sans-serif;font-size:.88rem;font-weight:700;color:var(--green-dark);text-transform:uppercase;letter-spacing:.4px}
.card-link{font-size:.72rem;color:var(--orange);font-weight:600;text-decoration:none;white-space:nowrap}

.task-row{display:flex;align-items:flex-start;gap:10px;padding:9px 0;border-bottom:1px solid #EEF3EE}
.task-row:last-child{border-bottom:none}
.task-row input[type=checkbox]{width:16px;height:16px;margin-top:2px;accent-color:var(--green-dark);cursor:pointer;flex-shrink:0}
.task-txt{font-size:.82rem;color:var(--text-mid);cursor:pointer}
.task-txt.done{text-decoration:line-through;color:var(--muted)}
.task-count{font-size:.7rem;color:var(--muted);margin-top:10px}

.brq-row{display:flex;align-items:center;justify-content:space-between;gap:10px;padding:9px 0;border-bottom:1px solid #EEF3EE;font-size:.78rem}
.brq-row:last-child{border-bottom:none}
.brq-main{min-width:0}
.brq-title{font-weight:700;color:var(--text);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
.brq-sub{font-size:.68rem;color:var(--muted)}
.brq-amt{font-weight:700;color:var(--text);white-space:nowrap}

.status-badge{font-size:.63rem;font-weight:700;padding:3px 9px;border-radius:6px;white-space:nowrap}

.filters{display:flex;gap:6px;margin:16px 0 4px;flex-wrap:wrap}
.filters button{border:1px solid var(--border);background:#fff;padding:6px 14px;border-radius:9px;
  font-size:.76rem;font-weight:600;color:var(--text-mid);cursor:pointer;font-family:'Source Sans 3',sans-serif}
.filters button.active{background:var(--green-dark);color:var(--yellow);border-color:var(--green-dark)}

.table-wrap{overflow-x:auto;-webkit-overflow-scrolling:touch}
table{width:100%;min-width:620px;border-collapse:collapse;margin-top:10px;font-size:.8rem}
th{text-align:left;color:var(--muted);font-size:.64rem;text-transform:uppercase;letter-spacing:.4px;padding:7px 8px;border-bottom:1.5px solid var(--border)}
td{padding:10px 8px;border-bottom:1px solid #EEF3EE;color:var(--text-mid);vertical-align:middle}
.cell-title{font-weight:700;color:var(--text)}
.cell-sub{font-size:.68rem;color:var(--muted)}
.progress-bar{width:90px;height:7px;background:#EEF3EE;border-radius:4px;overflow:hidden;display:inline-block;margin-right:6px;vertical-align:middle}
.progress-fill{height:100%;background:var(--green-mid)}
.row-actions{display:flex;gap:6px}
.icon-btn{border:1px solid var(--border);background:var(--input-bg);border-radius:8px;padding:5px 9px;
  font-size:.72rem;cursor:pointer;color:var(--text-mid);font-family:'Source Sans 3',sans-serif}
.icon-btn:hover{border-color:var(--green-mid)}
.icon-btn.danger:hover{border-color:var(--red);color:var(--red)}
.btn-primary{background:var(--green-dark);color:var(--yellow);border:none;border-radius:10px;padding:9px 18px;
  font-size:.82rem;font-weight:700;letter-spacing:.5px;cursor:pointer;font-family:'Poppins',sans-serif}
.btn-primary:hover{background:var(--green-mid)}
.btn-ghost{background:none;border:1px solid var(--border);border-radius:10px;padding:9px 16px;
  font-size:.8rem;font-weight:600;cursor:pointer;color:var(--text-mid);font-family:'Source Sans 3',sans-serif}
.thumb{width:40px;height:40px;border-radius:6px;object-fit:cover;border:1px solid var(--border)}
.thumb-ph{width:40px;height:40px;border-radius:6px;background:var(--input-bg);border:1px dashed var(--border-dark);
  display:flex;align-items:center;justify-content:center;font-size:.9rem;color:var(--muted)}
.archived-tag{font-size:.6rem;color:var(--muted);font-weight:700;margin-left:6px;text-transform:uppercase}
.toggle-archived{display:flex;align-items:center;gap:6px;font-size:.76rem;color:var(--text-mid);cursor:pointer}
.toggle-archived input{accent-color:var(--green-dark)}

.form-grid{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:14px}
.form-group{display:flex;flex-direction:column;gap:5px}
.form-group.full{grid-column:1 / -1}
.form-group label{font-size:.7rem;font-weight:700;letter-spacing:.4px;text-transform:uppercase;color:var(--text-mid)}
.form-input,.form-select,.form-textarea{border:1.5px solid var(--border);border-left:3px solid var(--green-light);
  border-radius:8px;padding:10px 12px;font-size:.84rem;font-family:'Source Sans 3',sans-serif;background:var(--input-bg);
  color:var(--text);outline:none}
.form-input:focus,.form-select:focus,.form-textarea:focus{border-color:var(--green-mid);border-left-color:var(--yellow);background:#fff}
.form-textarea{resize:vertical;min-height:72px}
.upload-box{border:1.5px dashed var(--border-dark);border-radius:10px;padding:14px;text-align:center;background:var(--input-bg);
  font-size:.78rem;color:var(--muted);cursor:pointer}
.upload-preview{display:flex;align-items:center;gap:10px;margin-top:8px}
.upload-preview img{width:64px;height:64px;object-fit:cover;border-radius:8px;border:1px solid var(--border)}
.form-error{font-size:.76rem;color:var(--red);font-weight:600}
.form-actions{display:flex;gap:10px;margin-top:4px;grid-column:1 / -1}

.modal-backdrop{position:fixed;inset:0;background:rgba(10,25,11,.5);display:flex;align-items:center;justify-content:center;
  padding:20px;z-index:60}
.modal{background:#fff;border-radius:16px;max-width:520px;width:100%;max-height:85vh;overflow-y:auto;
  padding:22px 24px;border-top:5px solid var(--yellow)}
.modal-head{display:flex;align-items:flex-start;justify-content:space-between;gap:10px}
.modal-title{font-family:'Poppins',sans-serif;font-size:1.05rem;font-weight:700;color:var(--green-dark)}
.modal-sub{font-size:.76rem;color:var(--muted);margin-top:2px}
.modal-close{border:none;background:var(--input-bg);border-radius:8px;width:30px;height:30px;cursor:pointer;
  font-size:.9rem;color:var(--text-mid);flex-shrink:0}
.report-item{border:1px solid var(--border);border-radius:10px;padding:10px 12px;margin-top:10px;background:var(--input-bg)}
.report-item .rh{display:flex;justify-content:space-between;font-size:.76rem;font-weight:700;color:var(--text)}
.report-item .rb{font-size:.76rem;color:var(--text-mid);margin-top:4px}
.report-empty{font-size:.78rem;color:var(--muted);margin-top:10px;text-align:center;padding:10px}
.new-report-form{margin-top:16px;padding-top:14px;border-top:1px solid var(--border)}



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
.btn-primary{background:linear-gradient(135deg,var(--green-dark),var(--green-mid));color:var(--yellow);border:1.5px solid rgba(245,194,0,.35);border-radius:3px;font-family:'Poppins',sans-serif;font-weight:600;letter-spacing:1.2px;text-transform:uppercase}
.btn-primary:hover{filter:brightness(1.15)}
.btn-ghost{border-radius:3px;font-family:'Poppins',sans-serif;letter-spacing:1.2px;text-transform:uppercase}
.modal{border-radius:8px}
.modal-title{letter-spacing:1.5px;text-transform:uppercase}
.modal-close{border-radius:3px}
@media(max-width:760px){
  nav{padding:0 12px}
  .nav-brand small,.user-info,.hsearch{display:none}
  .sidebar{position:fixed;left:0;top:62px}
  .backdrop{display:block;position:fixed;inset:62px 0 0 0;background:rgba(0,0,0,.4);z-index:80}
  main{padding:20px 16px 40px}
}
@media(max-width:1000px){.grid2{grid-template-columns:1fr}.form-grid{grid-template-columns:1fr}}
@media(max-width:760px){
}
</style>
</head>
<body>
<div id="root"></div>
<script>
const { useState, useEffect, useRef } = React;
const h = React.createElement;
const peso = n => '₱' + Number(n||0).toLocaleString('en-PH');
const todayISO = () => new Date().toISOString().slice(0,10);
const fmtDate = iso => { try { return new Date(iso+'T00:00:00').toLocaleDateString('en-US',{month:'short',day:'numeric',year:'numeric'}); } catch(e){ return iso; } };
const uid = () => Math.random().toString(36).slice(2,10);

const GROUPS = [
  { name:'Overview', ic:'🏠', items:['Dashboard'] },
  { name:'Project Management', ic:'📁', items:['Projects','Budget Requests'] },
];

function statusColor(s){
  const t = (s||'').toLowerCase();
  if (t.includes('ongoing')||t.includes('approved')) return {bg:'#E7F3E8',c:'#2A6B2F'};
  if (t.includes('pending')) return {bg:'#FFF6E0',c:'#8a5a00'};
  if (t.includes('stop')||t.includes('rejected')) return {bg:'#FFEBEE',c:'#C62828'};
  return {bg:'#EEF3EE',c:'#3D5E40'};
}
const Badge = s => { const c = statusColor(s); return h('span',{className:'status-badge',style:{background:c.bg,color:c.c}}, s); };

/* ---------------- initial data ---------------- */
const INITIAL_PROJECTS = [
  { id:'p1', title:'Vista Residences', formNo:'FRM-2026-0101', status:'Ongoing', progress:62, reports:[
    { id:'r1', date:'2026-09-10', accomplished:10, notes:'Foundation works completed for Block A.' },
    { id:'r2', date:'2026-09-01', accomplished:8, notes:'Site clearing and layout staking done.' },
  ]},
  { id:'p2', title:'Laguna Commercial Center', formNo:'FRM-2026-0098', status:'Ongoing', progress:48, reports:[
    { id:'r3', date:'2026-09-05', accomplished:6, notes:'Column formworks installed, ground floor.' },
  ]},
  { id:'p3', title:'Brgy Hall Extension', formNo:'FRM-2026-0076', status:'Pending', progress:0, reports:[] },
  { id:'p4', title:'Road Expansion', formNo:'FRM-2026-0122', status:'Temporarily Stopped', progress:35, reports:[
    { id:'r4', date:'2026-08-20', accomplished:15, notes:'Base course laid on Phase 1, 400m stretch.' },
  ]},
  { id:'p5', title:'Townhouse Project', formNo:'FRM-2026-0140', status:'Ongoing', progress:20, reports:[
    { id:'r5', date:'2026-09-12', accomplished:20, notes:'Site mobilization and excavation started.' },
  ]},
];
const INITIAL_REQUESTS = [
  { id:'b1', projectId:'p1', projectTitle:'Vista Residences', date:'2026-09-14', amount:450000, description:'Purchase of rebar and cement for Block A foundation.', image:null, status:'Pending', archived:false },
  { id:'b2', projectId:'p4', projectTitle:'Road Expansion', date:'2026-09-08', amount:180000, description:'Asphalt materials replenishment for Phase 2.', image:null, status:'Approved', archived:false },
  { id:'b3', projectId:'p2', projectTitle:'Laguna Commercial Center', date:'2026-08-29', amount:92000, description:'Electrical conduit and wiring supplies.', image:null, status:'Rejected', archived:false },
];
const INITIAL_TASKS = [
  { id:'t1', text:'Submit progress report — Vista Residences', done:false },
  { id:'t2', text:'Prepare quotation for Brgy Hall Extension materials', done:false },
  { id:'t3', text:'Site inspection — Laguna Commercial Center', done:true },
  { id:'t4', text:'Follow up budget request status — Road Expansion', done:false },
  { id:'t5', text:'Update site photos — Townhouse Project', done:false },
];

/* ---------------- Progress report modal ---------------- */
function ProgressModal({ project, onClose, onAddReport }){
  const [accomplished, setAccomplished] = useState('');
  const [notes, setNotes] = useState('');
  const [err, setErr] = useState('');

  function submit(){
    const val = Number(accomplished);
    if (!accomplished || isNaN(val) || val <= 0 || val > 100){ setErr('Enter a valid percentage between 1 and 100.'); return; }
    if (!notes.trim()){ setErr('Please describe what was accomplished.'); return; }
    setErr('');
    onAddReport(project.id, val, notes.trim());
    setAccomplished(''); setNotes('');
  }

  return h('div', { className:'modal-backdrop', onClick:onClose },
    h('div', { className:'modal', onClick:e=>e.stopPropagation() },
      h('div', { className:'modal-head' },
        h('div', null, h('div',{className:'modal-title'}, project.title), h('div',{className:'modal-sub'}, project.formNo + ' · Current progress ' + project.progress + '%')),
        h('button', { className:'modal-close', onClick:onClose }, '✕')
      ),
      h('div', { className:'card-title', style:{marginTop:'16px'} }, 'Previous Reports'),
      project.reports.length === 0
        ? h('div', { className:'report-empty' }, 'No progress reports submitted yet.')
        : project.reports.map(r => h('div', { key:r.id, className:'report-item' },
            h('div', { className:'rh' }, h('span', null, fmtDate(r.date)), h('span', null, '+' + r.accomplished + '%')),
            h('div', { className:'rb' }, r.notes)
          )),
      h('div', { className:'new-report-form' },
        h('div', { className:'card-title' }, 'Submit New Report'),
        h('div', { className:'form-grid' },
          h('div', { className:'form-group' },
            h('label', null, 'Accomplished (%)'),
            h('input', { className:'form-input', type:'number', min:1, max:100, placeholder:'e.g. 10',
              value:accomplished, onChange:e=>setAccomplished(e.target.value) })
          ),
          h('div', { className:'form-group full' },
            h('label', null, 'Description of Work Done'),
            h('textarea', { className:'form-textarea', placeholder:'Describe the progress accomplished…',
              value:notes, onChange:e=>setNotes(e.target.value) })
          ),
          err && h('div', { className:'form-error form-group full' }, err),
          h('div', { className:'form-actions' },
            h('button', { className:'btn-primary', onClick:submit }, 'Add Report'),
            h('button', { className:'btn-ghost', onClick:onClose }, 'Close')
          )
        )
      )
    )
  );
}

/* ---------------- Dashboard page ---------------- */
function DashboardPage({ tasks, toggleTask, requests }){
  const doneCount = tasks.filter(t=>t.done).length;
  const recent = requests.filter(r=>!r.archived).slice().sort((a,b)=> b.date.localeCompare(a.date)).slice(0,5);
  return h('div', null,
    h('div', { className:'page-title' }, 'Engineer Dashboard'),
    h('div', { className:'page-sub' }, "Today's tasks and the status of your budget requests."),
    h('div', { className:'grid2' },
      h('div', { className:'card' },
        h('div', { className:'card-title' }, 'Tasks for the Day'),
        tasks.map(t => h('div', { key:t.id, className:'task-row' },
          h('input', { type:'checkbox', checked:t.done, onChange:()=>toggleTask(t.id) }),
          h('span', { className:'task-txt' + (t.done ? ' done' : ''), onClick:()=>toggleTask(t.id) }, t.text)
        )),
        h('div', { className:'task-count' }, doneCount + ' of ' + tasks.length + ' tasks completed today')
      ),
      h('div', { className:'card' },
        h('div', { className:'card-head' }, h('div',{className:'card-title'},'Budget Request Status'), h('span',{className:'card-link'},'Budget Requests →')),
        recent.length === 0 ? h('div', { className:'report-empty' }, 'No budget requests yet.') :
          recent.map(r => h('div', { key:r.id, className:'brq-row' },
            h('div', { className:'brq-main' },
              h('div', { className:'brq-title' }, r.projectTitle),
              h('div', { className:'brq-sub' }, fmtDate(r.date) + ' · ' + peso(r.amount))
            ),
            Badge(r.status)
          ))
      )
    )
  );
}

/* ---------------- Projects page ---------------- */
function ProjectsPage({ projects, onOpenProgress }){
  const [filter, setFilter] = useState('All');
  const filters = ['All','Pending','Ongoing','Temporarily Stopped'];
  const shown = filter === 'All' ? projects : projects.filter(p => p.status === filter);

  return h('div', null,
    h('div', { className:'page-title' }, 'Projects'),
    h('div', { className:'page-sub' }, 'Projects that have been started, including pending and temporarily stopped.'),
    h('div', { className:'filters' }, filters.map(f => h('button', {
      key:f, className: filter===f ? 'active':'', onClick:()=>setFilter(f)
    }, f))),
    h('div', { className:'card', style:{marginTop:'10px'} },
      h('div', { className:'table-wrap' }, h('table', null,
        h('thead', null, h('tr', null,
          h('th',null,'Project Title'), h('th',null,'Form No.'), h('th',null,'Progress'), h('th',null,'Status'), h('th',null,'')
        )),
        h('tbody', null, shown.map(p => h('tr', { key:p.id },
          h('td', { className:'cell-title' }, p.title),
          h('td', null, p.formNo),
          h('td', null, h('span',{className:'progress-bar'},h('span',{className:'progress-fill',style:{width:p.progress+'%'}})), p.progress+'%'),
          h('td', null, Badge(p.status)),
          h('td', null, h('button', { className:'icon-btn', onClick:()=>onOpenProgress(p.id) }, '📝 Submit Progress Report'))
        )))
      ))
    )
  );
}

/* ---------------- Budget Requests page ---------------- */
function BudgetRequestForm({ projects, editing, onSubmit, onCancel }){
  const blank = { projectId:'', date:todayISO(), amount:'', description:'', image:null };
  const [form, setForm] = useState(editing ? {
    projectId:editing.projectId, date:editing.date, amount:editing.amount, description:editing.description, image:editing.image
  } : blank);
  const [err, setErr] = useState('');
  const fileRef = useRef(null);

  function handleFile(e){
    const file = e.target.files && e.target.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = () => setForm(f => ({ ...f, image: reader.result }));
    reader.readAsDataURL(file);
  }

  function submit(){
    if (!form.projectId || !form.date || !form.amount || !form.description.trim()){
      setErr('Please fill in project, date, amount, and description.'); return;
    }
    if (Number(form.amount) <= 0){ setErr('Amount must be greater than 0.'); return; }
    setErr('');
    const project = projects.find(p => p.id === form.projectId);
    onSubmit({ ...form, amount:Number(form.amount), projectTitle: project ? project.title : '' });
    if (!editing) setForm(blank);
  }

  return h('div', { className:'card', style:{marginTop:'10px'} },
    h('div', { className:'card-title' }, editing ? 'Edit Budget Request' : 'New Budget Request'),
    h('div', { className:'form-grid' },
      h('div', { className:'form-group' },
        h('label', null, 'Project'),
        h('select', { className:'form-select', value:form.projectId, onChange:e=>setForm(f=>({...f,projectId:e.target.value})) },
          h('option', { value:'' }, 'Select a project…'),
          projects.map(p => h('option', { key:p.id, value:p.id }, p.title))
        )
      ),
      h('div', { className:'form-group' },
        h('label', null, 'Date of Request'),
        h('input', { className:'form-input', type:'date', value:form.date, onChange:e=>setForm(f=>({...f,date:e.target.value})) })
      ),
      h('div', { className:'form-group' },
        h('label', null, 'Amount Needed'),
        h('input', { className:'form-input', type:'number', min:1, placeholder:'e.g. 150000',
          value:form.amount, onChange:e=>setForm(f=>({...f,amount:e.target.value})) })
      ),
      h('div', { className:'form-group' },
        h('label', null, 'Quotation Image'),
        h('div', { className:'upload-box', onClick:()=>fileRef.current && fileRef.current.click() }, '📎 Click to upload quotation image'),
        h('input', { ref:fileRef, type:'file', accept:'image/*', style:{display:'none'}, onChange:handleFile }),
        form.image && h('div', { className:'upload-preview' },
          h('img', { src:form.image, alt:'Quotation' }),
          h('button', { className:'icon-btn danger', onClick:()=>setForm(f=>({...f,image:null})) }, 'Remove')
        )
      ),
      h('div', { className:'form-group full' },
        h('label', null, 'Description'),
        h('textarea', { className:'form-textarea', placeholder:'Describe what the budget will be used for…',
          value:form.description, onChange:e=>setForm(f=>({...f,description:e.target.value})) })
      ),
      err && h('div', { className:'form-error form-group full' }, err),
      h('div', { className:'form-actions' },
        h('button', { className:'btn-primary', onClick:submit }, editing ? 'Save Changes' : 'Submit Request'),
        editing && h('button', { className:'btn-ghost', onClick:onCancel }, 'Cancel')
      )
    )
  );
}

function BudgetRequestsPage({ projects, requests, onCreate, onUpdate, onArchive }){
  const [editingId, setEditingId] = useState(null);
  const [showArchived, setShowArchived] = useState(false);
  const editing = requests.find(r => r.id === editingId) || null;
  const list = requests.filter(r => showArchived ? true : !r.archived)
    .slice().sort((a,b)=> b.date.localeCompare(a.date));

  return h('div', null,
    h('div', { className:'page-title' }, 'Budget Requests'),
    h('div', { className:'page-sub' }, 'Create a new budget request and manage the full request history.'),
    h(BudgetRequestForm, {
      projects, editing,
      onSubmit: data => { editing ? onUpdate(editing.id, data) : onCreate(data); setEditingId(null); },
      onCancel: () => setEditingId(null),
    }),
    h('div', { className:'card', style:{marginTop:'16px'} },
      h('div', { className:'card-head' },
        h('div', { className:'card-title' }, 'Request History'),
        h('label', { className:'toggle-archived' },
          h('input', { type:'checkbox', checked:showArchived, onChange:e=>setShowArchived(e.target.checked) }),
          'Show archived')
      ),
      h('div', { className:'table-wrap' }, h('table', null,
        h('thead', null, h('tr', null,
          h('th',null,'Project'), h('th',null,'Date'), h('th',null,'Quotation'), h('th',null,'Amount'), h('th',null,'Status'), h('th',null,'')
        )),
        h('tbody', null, list.map(r => h('tr', { key:r.id },
          h('td', null, h('div',{className:'cell-title'}, r.projectTitle), h('div',{className:'cell-sub'}, r.description.slice(0,42) + (r.description.length>42 ? '…' : ''))),
          h('td', null, fmtDate(r.date)),
          h('td', null, r.image ? h('img',{src:r.image,className:'thumb',alt:'Quotation'}) : h('span',{className:'thumb-ph'},'—')),
          h('td', null, peso(r.amount)),
          h('td', null, Badge(r.status), r.archived && h('span',{className:'archived-tag'},'Archived')),
          h('td', null, h('div', { className:'row-actions' },
            h('button', { className:'icon-btn', onClick:()=>setEditingId(r.id) }, '✎ Edit'),
            h('button', { className:'icon-btn danger', onClick:()=>onArchive(r.id) }, r.archived ? 'Unarchive' : 'Archive')
          ))
        )))
      ))
    )
  );
}

/* ---------------- App ---------------- */
function App(){
  const [page, setPage] = useState('Dashboard');
  const [side, setSide] = useState(window.innerWidth>760), [acct, setAcct] = useState(false), [settings, setSettings] = useState(false);
  const [open, setOpen] = useState({ Overview:true, 'Project Management':true });
  useEffect(() => {
    const close = () => setAcct(false), esc = ev => { if (ev.key==='Escape') setAcct(false); };
    document.addEventListener('click', close); document.addEventListener('keydown', esc);
    return () => { document.removeEventListener('click', close); document.removeEventListener('keydown', esc); };
  }, []);
  const [projects, setProjects] = useState(INITIAL_PROJECTS);
  const [requests, setRequests] = useState(INITIAL_REQUESTS);
  const [tasks, setTasks] = useState(INITIAL_TASKS);
  const [progressProjectId, setProgressProjectId] = useState(null);

  const goTo = n => { setPage(n); setAcct(false); if (window.innerWidth<=760) setSide(false); window.scrollTo(0,0); };
  const grp = GROUPS.find(g => g.items.includes(page));
  const toggleTask = id => setTasks(ts => ts.map(t => t.id===id ? {...t, done:!t.done} : t));

  function addReport(projectId, accomplished, notes){
    setProjects(ps => ps.map(p => p.id !== projectId ? p : {
      ...p,
      progress: Math.min(100, p.progress + accomplished),
      reports: [{ id:uid(), date:todayISO(), accomplished, notes }, ...p.reports],
    }));
  }
  function createRequest(data){
    setRequests(rs => [{ id:uid(), status:'Pending', archived:false, ...data }, ...rs]);
  }
  function updateRequest(id, data){
    setRequests(rs => rs.map(r => r.id===id ? { ...r, ...data } : r));
  }
  function archiveRequest(id){
    setRequests(rs => rs.map(r => r.id===id ? { ...r, archived: !r.archived } : r));
  }

  const pendingCount = requests.filter(r => r.status === 'Pending' && !r.archived).length;
  const progressProject = projects.find(p => p.id === progressProjectId) || null;

  return h('div', { style:{display:'flex',flexDirection:'column',minHeight:'100vh',width:'100%'} },
    h('div', { className:'accent-stripe' }),
    h('nav', null,
      h('div', { className:'nav-left' }, h('button',{className:'hamburger','aria-label':'Menu',onClick:()=>setSide(o=>!o)},'☰'),
        h('div', { className:'nav-brand' }, h('img',{src:'DDC-LOGO.png',alt:'DDC',className:'nav-logo'}), h('div',null,'DDC Portal',h('small',null,'Engineer')))),
      h('div', { className:'hsearch' }, '🔍', h('input',{placeholder:'Search projects or requests…'})),
      h('div', { className:'nav-right' },
        h('span', { className:'hicon' }, '🔔', pendingCount > 0 && h('span',{className:'badge'}, pendingCount)),
        h('div', { className:'acct'+(acct?' open':''), onClick:ev=>ev.stopPropagation() },
          h('button', { className:'user-chip','aria-haspopup':'true','aria-expanded':acct,onClick:()=>setAcct(a=>!a) },
            h('div',{className:'avatar'},'MR'), h('div',{className:'user-info'},h('span',{className:'user-name'},'Account'),h('span',{className:'user-role'},'Site Engineer')), h('span',{className:'caret'},'▾')),
          h('div', { className:'acct-menu', role:'menu' },
            h('button',{className:'acct-item',role:'menuitem',onClick:()=>{ setAcct(false); setSettings(true); }},'⚙️ Settings'),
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
          h('div',{className:'breadcrumb'}, (grp?grp.name:'Home')+' › ', h('span',null,page)),
          page === 'Dashboard' && h(DashboardPage, { tasks, toggleTask, requests }),
          page === 'Projects' && h(ProjectsPage, { projects, onOpenProgress: setProgressProjectId }),
          page === 'Budget Requests' && h(BudgetRequestsPage, { projects, requests, onCreate:createRequest, onUpdate:updateRequest, onArchive:archiveRequest })
        ),
        h('footer', null, h('span',null,'Delden Construction Corporation | Engineer Dashboard'), h('span',null,'Building. Managing. Growing.')))),
    progressProject && h(ProgressModal, { project:progressProject, onClose:()=>setProgressProjectId(null), onAddReport:addReport }),
    settings && h('div', { className:'modal-backdrop', onClick:()=>setSettings(false) },
      h('div', { className:'modal', onClick:e=>e.stopPropagation() },
        h('div', { className:'modal-head' }, h('div',null,h('div',{className:'modal-title'},'Settings'),h('div',{className:'modal-sub'},'Account')), h('button',{className:'modal-close',onClick:()=>setSettings(false)},'✕')),
        h('div', { style:{marginTop:'16px',fontSize:'.85rem',lineHeight:1.7} }, h('b',null,'Engr. Marco Reyes'), h('br'), 'Site Engineer'),
        h('div', { className:'modal-sub', style:{marginTop:'10px'} }, 'No account settings are available yet.'),
        h('div', { style:{marginTop:'16px',textAlign:'right'} }, h('button',{className:'btn-ghost',onClick:()=>setSettings(false)},'Close'))))
  );
}

ReactDOM.createRoot(document.getElementById('root')).render(h(App));
</script>
</body>
</html>