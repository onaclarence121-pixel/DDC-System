<?php require __DIR__ . '/api/config.php'; ddc_require_role(['procurement']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<title>DDC Procurement — Cash Flow Forecasting</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/react/18.3.1/umd/react.production.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/react-dom/18.3.1/umd/react-dom.production.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js"></script>
<style>
  :root{
    --yellow-light:#FFF3B0; --green-pale:#E8F5E9; --shadow:rgba(0,0,0,0.18); --sidebar-w:250px;
    --yellow:#F5C200; --orange:#E07B00;
    --green-dark:#1B4D1E; --green-mid:#2A6B2F; --green-light:#3D8C44;
    --border:#C8DBC9; --border-dark:#9EBF9F;
    --text:#1A2E1C; --text-mid:#3D5E40; --muted:#6B8E6E;
    --bg:#F3F6F3; --card:#FFFFFF; --input-bg:#F9FBF9;
    --red:#C62828; --red-bg:#FFEBEE;
  }
  *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
  html,body{height:100%}
  body{font-family:'Source Sans 3',sans-serif;color:var(--text);background:#f4f7f4;overflow-x:hidden}
  #root{min-height:100%;display:flex;flex-direction:column}

  main{flex:1;padding:22px 26px 40px;overflow-x:hidden;min-width:0}
  .page-title{font-family:'Poppins',sans-serif;font-weight:700;font-size:1.3rem;color:var(--green-dark)}
  .page-sub{font-size:.8rem;color:var(--muted);margin-top:2px}

  .draft-banner{display:flex;align-items:center;gap:8px;background:#FFF6E0;border:1px solid #F0DFA0;
    border-left:4px solid var(--orange);border-radius:10px;padding:9px 14px;margin-top:14px;font-size:.78rem;color:#8a5a00;font-weight:600}

  .period-row{display:flex;align-items:center;justify-content:space-between;margin:18px 0 10px}
  .period-label{font-size:.72rem;color:var(--text-mid);font-weight:600;letter-spacing:.5px}
  .period-toggle{display:flex;background:#fff;border:1px solid var(--border);border-radius:10px;padding:3px;gap:2px}
  .period-toggle button{border:none;background:none;padding:6px 14px;font-size:.76rem;font-weight:600;
    border-radius:8px;color:var(--text-mid);cursor:pointer;font-family:'Source Sans 3',sans-serif}
  .period-toggle button.active{background:var(--green-dark);color:var(--yellow)}

  .kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
  .kpi-card{background:#fff;border:1px solid var(--border);border-top:4px solid var(--green-light);
    border-radius:14px;padding:16px 16px 14px}
  .kpi-card.warn{border-top-color:var(--orange)}
  .kpi-top{display:flex;align-items:center;justify-content:space-between}
  .kpi-label{font-size:.66rem;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:var(--muted)}
  .kpi-icon{width:26px;height:26px;border-radius:8px;background:var(--input-bg);display:flex;align-items:center;justify-content:center;font-size:.85rem}
  .kpi-value{font-family:'Poppins',sans-serif;font-size:1.35rem;font-weight:700;color:var(--green-dark);margin-top:8px}
  .kpi-delta{font-size:.72rem;color:var(--green-mid);font-weight:600;margin-top:4px}
  .kpi-delta.down{color:var(--red)}

  .panel-grid{display:grid;grid-template-columns:1.5fr 1fr;gap:14px;margin-top:16px}
  .card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:16px 18px}
  .card-title{font-family:'Poppins',sans-serif;font-size:.85rem;font-weight:700;color:var(--green-dark);letter-spacing:.5px;text-transform:uppercase}
  .legend{display:flex;gap:14px;margin-top:6px;flex-wrap:wrap}
  .legend span{font-size:.72rem;color:var(--text-mid);display:flex;align-items:center;gap:5px}
  .legend i{width:9px;height:9px;border-radius:50%;display:inline-block}

  .breakdown-list{margin-top:10px;display:flex;flex-direction:column;gap:8px}
  .breakdown-row{display:flex;align-items:center;justify-content:space-between;font-size:.78rem}
  .breakdown-row .lbl{display:flex;align-items:center;gap:8px;color:var(--text-mid)}
  .breakdown-row i{width:9px;height:9px;border-radius:50%;display:inline-block}
  .breakdown-row .amt{font-weight:700;color:var(--text)}
  .breakdown-row .pct{color:var(--muted);width:34px;text-align:right}

  .table-card{margin-top:16px}
  .table-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px}
  .tabs{display:flex;gap:6px}
  .tabs button{border:1px solid var(--border);background:var(--input-bg);padding:6px 14px;border-radius:9px;
    font-size:.76rem;font-weight:600;color:var(--text-mid);cursor:pointer;font-family:'Source Sans 3',sans-serif}
  .tabs button.active{background:var(--green-dark);color:var(--yellow);border-color:var(--green-dark)}
  .freq-select{border:1px solid var(--border);border-radius:9px;padding:6px 10px;font-size:.76rem;color:var(--text-mid);background:#fff;font-family:'Source Sans 3',sans-serif}

  table{width:100%;border-collapse:collapse;margin-top:12px;font-size:.8rem}
  th{text-align:left;color:var(--muted);font-size:.66rem;text-transform:uppercase;letter-spacing:.5px;
    padding:6px 8px;border-bottom:1.5px solid var(--border)}
  td{padding:9px 8px;border-bottom:1px solid #EEF3EE;color:var(--text-mid)}
  td.amt{font-weight:700;text-align:right}
  td.amt.out{color:var(--red)}
  td.amt.in{color:var(--green-mid)}
  .type-badge{font-size:.65rem;font-weight:700;padding:2px 8px;border-radius:6px;text-transform:uppercase}
  .type-badge.out{background:var(--red-bg);color:var(--red)}
  .type-badge.in{background:#E7F3E8;color:var(--green-mid)}
  .status-badge{font-size:.65rem;font-weight:700;padding:2px 9px;border-radius:6px;white-space:nowrap}
  .view-all{display:block;text-align:right;font-size:.75rem;color:var(--orange);font-weight:600;text-decoration:none;margin-top:10px}

  .alerts-card{margin-top:16px}
  .alert-row{display:flex;gap:10px;align-items:flex-start;padding:10px 0;border-bottom:1px solid #EEF3EE}
  .alert-row:last-child{border-bottom:none}
  .alert-icn{font-size:.95rem;margin-top:1px}
  .alert-txt{font-size:.78rem;color:var(--text-mid);line-height:1.35}
  .alert-txt b{color:var(--text)}
  .actions{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-top:14px}
  .action-btn{border:1px solid var(--border);background:var(--input-bg);border-radius:10px;padding:10px 8px;
    font-size:.74rem;font-weight:600;color:var(--green-dark);cursor:pointer;text-align:center;font-family:'Source Sans 3',sans-serif}
  .action-btn:hover{border-color:var(--green-mid)}

  .mini-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:12px;margin-top:14px}
  .mini-kpi{background:var(--input-bg);border:1px solid var(--border);border-radius:10px;padding:12px 14px}
  .mini-kpi .lbl{font-size:.66rem;text-transform:uppercase;letter-spacing:.5px;color:var(--muted);font-weight:700}
  .mini-kpi .val{font-family:'Poppins',sans-serif;font-size:1.1rem;font-weight:700;color:var(--green-dark);margin-top:4px}


  @media(max-width:1100px){.kpi-grid{grid-template-columns:repeat(2,1fr)}.panel-grid{grid-template-columns:1fr}}

  /* ── Admin-dashboard look: top nav, accent stripe, dark sidebar, content cards ── */
  .accent-stripe{position:fixed;left:0;top:0;width:6px;height:100%;background:linear-gradient(to bottom,#F5C200,#2A6B2F,#F5C200);z-index:200}
  nav{position:fixed;top:0;left:0;right:0;z-index:100;height:62px;display:flex;align-items:center;justify-content:space-between;padding:0 32px 0 24px;background:rgba(15,35,16,.97);border-bottom:3px solid var(--yellow);box-shadow:0 2px 20px rgba(0,0,0,.4)}
  .nav-left,.nav-right{display:flex;align-items:center;gap:14px}
  .hamburger{background:none;border:none;color:rgba(255,255,255,.7);font-size:1.4rem;cursor:pointer;padding:4px 8px;line-height:1}
  .hamburger:hover{color:var(--yellow)}
  .nav-brand{display:flex;align-items:center;gap:10px;font-family:'Poppins',sans-serif;font-size:1.15rem;font-weight:700;color:var(--yellow);letter-spacing:2px;text-transform:uppercase}
  .nav-brand small{display:block;font-size:.6rem;letter-spacing:2px;color:rgba(255,255,255,.6);font-weight:400}
  .nav-logo{width:36px;height:36px;border-radius:3px;object-fit:cover;border:2px solid var(--yellow);background:var(--green-dark);display:flex;align-items:center;justify-content:center;font-size:1.2rem}
  .bell{color:rgba(255,255,255,.75);font-size:1.3rem}
  .acct{position:relative}
  .user-chip{display:flex;align-items:center;gap:8px;cursor:pointer;padding:4px 10px 4px 4px;border-radius:24px;border:1.5px solid rgba(245,194,0,.3);background:none;font-family:inherit;user-select:none}
  .user-chip:hover,.acct.open .user-chip{background:rgba(245,194,0,.12)}
  .avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--green-mid),var(--green-light));border:2px solid var(--yellow);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:.8rem}
  .user-info{display:flex;flex-direction:column;line-height:1.2;text-align:left}
  .user-name{font-size:.8rem;font-weight:700;color:#fff;font-family:'Poppins',sans-serif;letter-spacing:.5px}
  .user-role{font-size:.6rem;color:rgba(245,194,0,.75);letter-spacing:1px;text-transform:uppercase}
  .caret{font-size:.7rem;color:rgba(245,194,0,.8);transition:transform .2s}
  .acct.open .caret{transform:rotate(180deg)}
  .acct-menu{display:none;position:absolute;top:calc(100% + 10px);right:0;min-width:190px;background:#fff;border-radius:6px;box-shadow:0 8px 32px rgba(0,0,0,.25);border-top:3px solid var(--yellow);overflow:hidden}
  .acct.open .acct-menu{display:block}
  .acct-item{display:flex;align-items:center;gap:10px;padding:12px 16px;font-family:'Poppins',sans-serif;font-size:.8rem;letter-spacing:1.2px;text-transform:uppercase;color:var(--text);text-decoration:none;cursor:pointer;border:none;border-bottom:1px solid var(--border);background:none;width:100%;text-align:left}
  .acct-item:last-child{border-bottom:none}
  .acct-item:hover{background:var(--green-pale)}
  .acct-item.danger:hover{background:var(--red-bg);color:var(--red)}
  .shell{display:flex;margin-top:62px;flex:1}
  .sidebar{width:var(--sidebar-w);flex-shrink:0;background:linear-gradient(180deg,rgba(15,35,16,.97) 0%,rgba(27,77,30,.92) 42%,rgba(15,35,16,.55) 100%),url('sidemenu_bg.png') center bottom/cover no-repeat,#0f2310;border-right:1px solid rgba(245,194,0,.15);display:flex;flex-direction:column;padding-top:8px;position:sticky;top:62px;height:calc(100vh - 62px);overflow-y:auto;transition:width .3s}
  .sidebar.collapsed{width:0;overflow:hidden}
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
  main{padding:32px 36px 48px}
  .breadcrumb{font-size:.72rem;color:var(--muted);letter-spacing:1px;text-transform:uppercase;margin-bottom:18px}
  .breadcrumb span{color:var(--orange)}
  .page-title{font-size:1.4rem;letter-spacing:2px;text-transform:uppercase}
  .page-sub{font-size:.75rem;letter-spacing:1px;text-transform:uppercase;margin-top:4px}
  .page-head{display:flex;align-items:flex-start;justify-content:space-between;gap:16px;flex-wrap:wrap;margin-bottom:22px}
  .period-toggle{margin:0}
  .content-card{background:#fff;border-radius:6px;border-top:5px solid var(--yellow);box-shadow:0 4px 20px var(--shadow);overflow:hidden;margin-top:20px}
  .content-card.green{border-top-color:var(--green-light)}.content-card.orange{border-top-color:var(--orange)}
  .cc-head{background:linear-gradient(135deg,var(--green-dark),var(--green-mid));padding:16px 22px;display:flex;align-items:center;gap:12px}
  .orange .cc-head{background:linear-gradient(135deg,#4E2000,var(--orange))}.green .cc-head{background:linear-gradient(135deg,#163d19,var(--green-light))}
  .cc-ic{font-size:1.4rem}
  .cc-title{font-family:'Poppins',sans-serif;font-size:1rem;font-weight:700;color:#fff;letter-spacing:1.5px;text-transform:uppercase}
  .cc-sub{font-size:.72rem;color:rgba(255,255,255,.65);margin-top:2px}
  .cc-act{margin-left:auto}
  .cc-body{padding:18px 22px}
  .kpi-card{border-radius:6px;box-shadow:0 4px 20px var(--shadow);border-top-width:5px}
  thead tr{background:var(--green-pale)}
  th{padding:10px 12px;font-size:.68rem;letter-spacing:1.2px;color:var(--text-mid)}
  td{padding:10px 12px}
  tbody tr:hover{background:#f6fbf6}
  th.r,td.r{text-align:right}
  .tbl{overflow-x:auto}
  .btn{display:inline-flex;align-items:center;gap:6px;padding:8px 16px;background:linear-gradient(135deg,var(--green-dark),var(--green-mid));color:var(--yellow);border:1.5px solid rgba(245,194,0,.35);border-radius:3px;font-family:'Poppins',sans-serif;font-size:.76rem;letter-spacing:1.5px;text-transform:uppercase;cursor:pointer}
  .btn:hover{filter:brightness(1.15)}
  .btn.ghost{background:none;color:var(--text-mid);border-color:var(--border-dark)}
  .btn.ghost:hover{background:var(--green-pale)}
  .lnk{background:none;border:none;color:var(--green-mid);font-weight:700;font-size:.76rem;cursor:pointer;padding:2px 6px;font-family:inherit}
  .lnk:hover{text-decoration:underline}.lnk.del{color:var(--red)}
  .note{font-size:.76rem;color:var(--muted);margin-top:10px;line-height:1.5}
  .empty{text-align:center;color:var(--muted);padding:26px}
  .grid2{display:grid;grid-template-columns:1.5fr 1fr;gap:20px}
  .chart-box{position:relative;height:280px;margin-top:10px}
  .donut-box{position:relative;height:170px}
  .ovr{color:var(--orange);font-weight:700}
  .modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.6);z-index:500;display:flex;align-items:center;justify-content:center;padding:20px}
  .modal{background:#fff;border-radius:8px;border-top:5px solid var(--yellow);width:100%;max-width:480px;max-height:90vh;overflow-y:auto;box-shadow:0 20px 60px rgba(0,0,0,.3)}
  .modal-body{padding:20px 22px;display:grid;grid-template-columns:1fr 1fr;gap:14px}
  .modal-body .full{grid-column:1/-1}
  .modal label{display:block;font-size:.66rem;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:var(--muted);margin-bottom:4px}
  .modal input,.modal select{width:100%;padding:9px 10px;border:1.5px solid var(--border-dark);border-radius:4px;background:var(--input-bg);font-size:.85rem;font-family:inherit}
  .modal .err{grid-column:1/-1;background:var(--red-bg);color:var(--red);padding:8px 12px;border-radius:4px;font-size:.78rem}
  .modal-act{display:flex;gap:10px;justify-content:flex-end;padding:0 22px 18px}
  footer{display:flex;justify-content:center;padding:14px;font-size:.7rem;color:rgba(255,255,255,.6);letter-spacing:1px;text-transform:uppercase;background:rgba(10,25,11,.95);border-top:1px solid rgba(245,194,0,.3)}
  @media(max-width:1100px){.grid2{grid-template-columns:1fr}}
  @media(max-width:760px){main{padding:22px 16px 40px}.modal-body{grid-template-columns:1fr}}
</style>
</head>
<body>
<div id="root"></div>
<script>
const { useState, useEffect, useRef } = React;
const h = React.createElement;
const peso = n => '₱' + Math.round(n).toLocaleString('en-PH');

function statusColor(s){
  const t = s.toLowerCase();
  if (t.includes('approved') || t.includes('active') || t.includes('paid') || t.includes('completed') || t.includes('on track')) return {bg:'#E7F3E8', c:'#2A6B2F'};
  if (t.includes('pending') || t.includes('review') || t.includes('in transit') || t.includes('due')) return {bg:'#FFF6E0', c:'#8a5a00'};
  if (t.includes('overdue') || t.includes('rejected') || t.includes('cancelled') || t.includes('expired')) return {bg:'#FFEBEE', c:'#C62828'};
  return {bg:'#EEF3EE', c:'#3D5E40'};
}
function StatusBadge(s){
  const c = statusColor(s);
  return h('span', { className:'status-badge', style:{background:c.bg, color:c.c} }, s);
}

/* ---- Draft page data for every module except Cash Flow Forecast ---- */
const DRAFTS = {
  'Dashboard': {
    sub: 'Snapshot across all procurement modules.',
    kpis: [
      { label:'Open Purchase Requests', value:'14' },
      { label:'Open Purchase Orders', value:'32' },
      { label:'Active Suppliers', value:'58' },
      { label:'Payments Due (7 days)', value: peso(2430000) },
    ],
    columns: ['Module','This Month','Last Month','Trend'],
    rows: [
      ['Purchase Requests','14 open','11 open','▲'],
      ['Purchase Orders','32 open','29 open','▲'],
      ['Deliveries','9 pending','13 pending','▼'],
      ['Payments','₱2,430,000 due','₱1,980,000 due','▲'],
    ],
  },
  'Purchase Requests': {
    sub: 'Requests raised by project sites, pending approval or conversion to a PO.',
    columns: ['PR No.','Requested By','Department','Date','Status'],
    rows: [
      ['PR-2026-0141','J. Santos','Site — New Office Bldg.','May 18, 2026','Pending Approval'],
      ['PR-2026-0140','M. Cruz','Warehouse Project','May 16, 2026','Approved'],
      ['PR-2026-0139','R. Bautista','Road Development','May 14, 2026','Converted to PO'],
      ['PR-2026-0138','A. Reyes','Commercial Bldg.','May 12, 2026','Rejected'],
    ],
  },
  'Purchase Orders': {
    sub: 'Issued POs and their fulfillment status against each project.',
    columns: ['PO No.','Supplier','Project','Amount','Status'],
    rows: [
      ['PO-2026-0322','ABC Steel Corp.','New Office Bldg.', peso(1840000), 'In Transit'],
      ['PO-2026-0321','Concrete Pro','Commercial Bldg.', peso(950000), 'Delivered'],
      ['PO-2026-0320','BuildEquip Supply','Warehouse Project', peso(580000), 'Pending Approval'],
      ['PO-2026-0319','XYZ Builders','Road Development', peso(1250000), 'Delivered'],
    ],
  },
  'Deliveries': {
    sub: 'Incoming deliveries tracked against open purchase orders.',
    columns: ['Delivery No.','PO No.','Supplier','Expected Date','Status'],
    rows: [
      ['DL-1042','PO-2026-0322','ABC Steel Corp.','May 24, 2026','In Transit'],
      ['DL-1041','PO-2026-0321','Concrete Pro','May 20, 2026','Delivered'],
      ['DL-1040','PO-2026-0319','XYZ Builders','May 18, 2026','Delivered'],
      ['DL-1039','PO-2026-0320','BuildEquip Supply','May 27, 2026','Pending'],
    ],
  },
  'Payments': {
    sub: 'Payables to suppliers and subcontractors linked to open POs.',
    columns: ['Payment No.','Supplier','PO No.','Amount','Due Date','Status'],
    rows: [
      ['PMT-3301','ABC Steel Corp.','PO-2026-0322', peso(1840000), 'May 25, 2026', 'Due'],
      ['PMT-3298','Concrete Pro','PO-2026-0321', peso(950000), 'May 20, 2026', 'Paid'],
      ['PMT-3295','BuildEquip Supply','PO-2026-0320', peso(580000), 'Jun 03, 2026', 'Pending'],
      ['PMT-3290','XYZ Builders','PO-2026-0319', peso(1250000), 'May 10, 2026', 'Overdue'],
    ],
  },
  'Reports': {
    sub: 'Generated and scheduled procurement reports.',
    columns: ['Report Name','Type','Last Generated','Generated By'],
    rows: [
      ['Monthly Procurement Summary','Summary','May 01, 2026','System'],
      ['Cash Flow Forecast Export','Cash Flow','May 19, 2026','J. Dela Cruz'],
      ['Supplier Spend Analysis','Analytics','Apr 30, 2026','J. Dela Cruz'],
    ],
  },
  'Analytics': {
    sub: 'High-level trends across procurement activity.',
    kpis: [
      { label:'Avg. PO Processing Time', value:'4.2 days' },
      { label:'On-Time Delivery Rate', value:'87%' },
      { label:'Top Spend Category', value:'Materials' },
    ],
    columns: ['Metric','This Quarter','Last Quarter','Trend'],
    rows: [
      ['Total PO Spend', peso(38900000), peso(34200000), '▲'],
      ['Active Suppliers Used','41','37','▲'],
      ['Avg. Delivery Delay','2.1 days','3.4 days','▼'],
    ],
  },
  'Settings': {
    sub: 'Workspace and notification preferences for the Procurement module.',
    columns: ['Setting','Description','Status'],
    rows: [
      ['Email Notifications','Alerts for approvals and payment due dates','Enabled'],
      ['Auto Cash Flow Refresh','Refresh forecast daily at 6:00 AM','Enabled'],
      ['Two-Factor Login','Extra verification step at sign-in','Disabled'],
    ],
  },
};

function DraftPage({ name }){
  const d = DRAFTS[name];
  return h('div', null,
    h('div', { className:'page-title' }, name),
    h('div', { className:'page-sub' }, d.sub),
    h('div', { className:'draft-banner' }, '✎ Draft layout — content and fields pending confirmation from the Procurement team.'),
    d.kpis && h('div', { className:'mini-kpis' },
      d.kpis.map(k => h('div', { key:k.label, className:'mini-kpi' },
        h('div', { className:'lbl' }, k.label), h('div', { className:'val' }, k.value)))
    ),
    h('div', { className:'card table-card' },
      h('div', { className:'card-title' }, name + ' — Overview'),
      h('table', null,
        h('thead', null, h('tr', null, d.columns.map(c => h('th', { key:c }, c)))),
        h('tbody', null,
          d.rows.map((r,i) => h('tr', { key:i },
            r.map((cell,j) => {
              const isLast = j === r.length - 1;
              const looksStatus = isLast && typeof cell === 'string' && /^[A-Za-z ]+$/.test(cell) && !/^[₱▲▼]/.test(cell);
              return h('td', { key:j }, looksStatus ? StatusBadge(cell) : cell);
            })
          ))
        )
      )
    )
  );
}



/* ═════ Cash flow model ═════
   Predicted period = model baseline (or your edited baseline) + manual entries dated today or later.
   Entries dated before today are recorded as actuals (used for Last Week Expenses only). */
const CATS = ['Supplier Payments','Subcontractor Payments','Materials & Supplies','Equipment / Rental','Other Expenses'];
const CAT_COLOR = ['#1B4D1E','#3D8C44','#F5C200','#E07B00','#9EBF9F'];
const IN_CATS = ['Progress Billing','Downpayment','Retention Release','Other Income'];
const BASE_IN  = [24.8,21,23,26,25,27,24,29,25,26,28,30].map(v=>v*1e6);
const BASE_OUT = [18.4,17,19,20,19,21,20,22,19,20,21,23].map(v=>v*1e6);
const VIEWS = ['Weekly','Monthly','Annually'];
const LS_KEY = 'ddc_proc_cashflow_v1';
const T = new Date(); T.setHours(0,0,0,0);
const fmt = d => d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0');
const parse = s => { const [y,m,d] = s.split('-').map(Number); return new Date(y,m-1,d); };
const addDays = (d,n) => { const x = new Date(d); x.setDate(x.getDate()+n); return x; };
const weekStart = d => addDays(d, -((d.getDay()+6)%7));
const W0 = weekStart(T), TODAY = fmt(T);
const niceDate = s => parse(s).toLocaleDateString('en-PH',{month:'short',day:'numeric',year:'numeric'});
const M = n => '₱'+(n/1e6).toFixed(1)+'M';

function seed(){
  const e = (off,type,category,description,party,amount) => ({ date:fmt(addDays(W0,off)), type, category, description, party, amount });
  const list = [
    e(-6,'outflow','Supplier Payments','Steel Bars (Rebar)','ABC Steel Corp.',1840000),
    e(-5,'outflow','Supplier Payments','Concrete Works','Concrete Pro',950000),
    e(-4,'outflow','Other Expenses','Site Payroll','Various Sites',620000),
    e(-3,'outflow','Equipment / Rental','Equipment Rental','BuildEquip Supply',580000),
    e(-2,'outflow','Subcontractor Payments','Formwork Subcontract','XYZ Builders',1250000),
    e(-1,'outflow','Materials & Supplies','Electrical Supplies','Metro Electrical',210000),
    e(2,'outflow','Supplier Payments','Steel Bars (Rebar)','ABC Steel Corp.',1840000),
    e(5,'outflow','Other Expenses','Site Payroll','Various Sites',620000),
    e(9,'outflow','Equipment / Rental','Equipment Rental','BuildEquip Supply',580000),
    e(1,'inflow','Progress Billing','Progress Billing','New Office Bldg.',1840000),
    e(4,'inflow','Progress Billing','Progress Billing','Commercial Bldg.',2400000),
    e(8,'inflow','Downpayment','Downpayment','Warehouse Project',1250000),
    e(14,'inflow','Retention Release','Retention Release','New Office Bldg.',580000),
  ];
  return { entries:list.map((x,i)=>({id:i+1,...x})), overrides:{}, nextId:list.length+1 };
}
function loadStore(){
  try { const s = JSON.parse(localStorage.getItem(LS_KEY)||'null'); if (s && Array.isArray(s.entries)) return s; } catch(e){}
  return seed();
}
const keyOf = (view,s) => view==='Weekly' ? fmt(weekStart(parse(s))) : view==='Monthly' ? s.slice(0,7) : s.slice(0,4);

function periods(view){
  const out = [], sumIn = BASE_IN.reduce((a,b)=>a+b,0), sumOut = BASE_OUT.reduce((a,b)=>a+b,0);
  if (view==='Weekly') for (let i=0;i<12;i++){
    const ws = addDays(W0,7*i), mi = Math.min(11,Math.max(0,(ws.getFullYear()-T.getFullYear())*12+ws.getMonth()-T.getMonth()));
    out.push({ key:fmt(ws), label:ws.toLocaleDateString('en-PH',{month:'short',day:'numeric'}), baseIn:Math.round(BASE_IN[mi]/4.345/1000)*1000, baseOut:Math.round(BASE_OUT[mi]/4.345/1000)*1000 });
  }
  else if (view==='Monthly') for (let i=0;i<12;i++){
    const d = new Date(T.getFullYear(),T.getMonth()+i,1);
    out.push({ key:fmt(d).slice(0,7), label:d.toLocaleDateString('en-PH',{month:'short',year:'2-digit'}), baseIn:BASE_IN[i], baseOut:BASE_OUT[i] });
  }
  else for (let i=0;i<5;i++){
    const y = T.getFullYear()+i;
    out.push({ key:''+y, label:''+y, baseIn:Math.round(sumIn*Math.pow(1.06,i)), baseOut:Math.round(sumOut*Math.pow(1.06,i)) });
  }
  return out;
}
function predict(view, store){
  return periods(view).map(p => {
    const ov = store.overrides[view+':'+p.key];
    const bIn = ov ? ov.in : p.baseIn, bOut = ov ? ov.out : p.baseOut;
    let aIn = 0, aOut = 0;
    store.entries.forEach(en => { if (en.date >= TODAY && keyOf(view,en.date)===p.key) { if (en.type==='inflow') aIn += en.amount; else aOut += en.amount; } });
    return { ...p, ovr:!!ov, bIn, bOut, aIn, aOut, inflow:bIn+aIn, outflow:bOut+aOut, net:bIn+aIn-bOut-aOut };
  });
}
function lastWeek(store){
  const a = fmt(addDays(W0,-7)), b = fmt(addDays(W0,-1));
  const rows = store.entries.filter(x => x.type==='outflow' && x.date>=a && x.date<=b).sort((x,y)=>x.date.localeCompare(y.date));
  const total = rows.reduce((s,r)=>s+r.amount,0);
  const byCat = CATS.map((c,i)=>({ label:c, color:CAT_COLOR[i], amt:rows.filter(r=>r.category===c).reduce((s,r)=>s+r.amount,0) })).filter(x=>x.amt>0);
  byCat.forEach(c => c.pct = total ? Math.round(c.amt/total*100) : 0);
  return { rows, total, byCat, from:a, to:b };
}

/* ═════ Reusable bits ═════ */
function Card({ title, sub, icon, cls, action, children }){
  return h('div', { className:'content-card '+(cls||'') },
    h('div', { className:'cc-head' }, h('span',{className:'cc-ic'},icon),
      h('div',null,h('div',{className:'cc-title'},title), sub && h('div',{className:'cc-sub'},sub)),
      action && h('div',{className:'cc-act'},action)),
    h('div', { className:'cc-body' }, children));
}
function Chart2({ type, data, options, cls }){
  const ref = useRef(null), sig = JSON.stringify(data);
  useEffect(() => {
    if (typeof Chart === 'undefined' || !ref.current) return;
    let c; try { c = new Chart(ref.current, { type, data, options:{ responsive:true, maintainAspectRatio:false, ...options } }); } catch(e){ console.error(e); }
    return () => { if (c) c.destroy(); };
  }, [type, sig]);
  return h('div', { className:cls }, h('canvas', { ref }));
}
function ViewToggle({ view, setView }){
  return h('div', { className:'period-toggle' }, VIEWS.map(v => h('button', { key:v, className:view===v?'active':'', onClick:()=>setView(v) }, v)));
}
const unit = v => v==='Weekly'?'week':v==='Monthly'?'month':'year';

/* ═════ Dashboard ═════ */
function DashboardPage({ store, view, setView }){
  const pred = predict(view, store), cur = pred[0], lw = lastWeek(store);
  const chartData = { labels:pred.map(p=>p.label), datasets:[
    { label:'Predicted Inflow', data:pred.map(p=>p.inflow), borderColor:'#2A6B2F', backgroundColor:'transparent', tension:.35, pointRadius:2 },
    { label:'Predicted Outflow', data:pred.map(p=>p.outflow), borderColor:'#E07B00', backgroundColor:'transparent', tension:.35, pointRadius:2, borderDash:[5,3] },
    { label:'Net Cash Flow', data:pred.map(p=>p.net), borderColor:'#1B4D1E', backgroundColor:'rgba(27,77,30,0.08)', tension:.35, pointRadius:2, fill:true } ] };
  const lineOpts = { plugins:{ legend:{display:false} }, scales:{ y:{ ticks:{ callback:v=>'₱'+(v/1e6).toFixed(0)+'M', font:{size:10} }, grid:{color:'#EEF3EE'} }, x:{ ticks:{font:{size:10}}, grid:{display:false} } } };
  const kpi = (label,icon,val,sub,warn) => h('div',{className:'kpi-card'+(warn?' warn':'')}, h('div',{className:'kpi-top'},h('span',{className:'kpi-label'},label),h('span',{className:'kpi-icon'},icon)), h('div',{className:'kpi-value'},val), h('div',{className:'kpi-delta'+(warn?' down':'')},sub));
  return h('div', null,
    h('div', { className:'breadcrumb' }, 'Overview › ', h('span',null,'Dashboard')),
    h('div', { className:'page-head' },
      h('div', null, h('div',{className:'page-title'},'Dashboard'), h('div',{className:'page-sub'},'Predicted cash flow and last week’s expenses')),
      h(ViewToggle, { view, setView })),
    h('div', { className:'kpi-grid' },
      kpi('Predicted Inflow','⬆',peso(cur.inflow),'This '+unit(view)),
      kpi('Predicted Outflow','⬇',peso(cur.outflow),'This '+unit(view),true),
      kpi('Net Cash Flow','⚖',peso(cur.net),'This '+unit(view)),
      kpi('Last Week Expenses','🧾',peso(lw.total),niceDate(lw.from)+' – '+niceDate(lw.to),true)),
    h(Card, { title:'Predicted Cash Flow ('+view+')', sub:'Baseline forecast plus manual entries from Cash Flow Forecast', icon:'📈', cls:'green' },
      h('div',{className:'legend'}, h('span',null,h('i',{style:{background:'#2A6B2F'}}),'Inflow'), h('span',null,h('i',{style:{background:'#E07B00'}}),'Outflow'), h('span',null,h('i',{style:{background:'#1B4D1E'}}),'Net')),
      h(Chart2, { type:'line', data:chartData, options:lineOpts, cls:'chart-box' })),
    h('div', { className:'grid2' },
      h(Card, { title:'Last Week Expenses', sub:niceDate(lw.from)+' – '+niceDate(lw.to), icon:'🧾', cls:'orange' },
        lw.rows.length ? h('div', { className:'tbl' }, h('table', null,
          h('thead',null,h('tr',null,['Date','Description','Supplier / Project','Category'].map(c=>h('th',{key:c},c)),h('th',{className:'r'},'Amount'))),
          h('tbody',null,lw.rows.map(r=>h('tr',{key:r.id},h('td',null,niceDate(r.date)),h('td',null,r.description),h('td',null,r.party),h('td',null,r.category),h('td',{className:'amt out r'},'-'+peso(r.amount))))))
        ) : h('div',{className:'empty'},'No expenses recorded last week.')),
      h(Card, { title:'Expense Breakdown', sub:'By category', icon:'🥧', cls:'' },
        lw.byCat.length ? h('div',null,
          h(Chart2, { type:'doughnut', data:{ labels:lw.byCat.map(b=>b.label), datasets:[{ data:lw.byCat.map(b=>b.amt), backgroundColor:lw.byCat.map(b=>b.color), borderWidth:2, borderColor:'#fff' }] }, options:{ cutout:'68%', plugins:{legend:{display:false}} }, cls:'donut-box' }),
          h('div',{className:'breakdown-list'}, lw.byCat.map(b=>h('div',{key:b.label,className:'breakdown-row'}, h('span',{className:'lbl'},h('i',{style:{background:b.color}}),b.label), h('span',{className:'amt'},peso(b.amt)), h('span',{className:'pct'},b.pct+'%'))))
        ) : h('div',{className:'empty'},'Nothing to break down.'))));
}

/* ═════ Cash Flow Forecast (manual add / edit) ═════ */
function EntryModal({ entry, onSave, onClose }){
  const [f, setF] = useState(entry || { date:TODAY, type:'outflow', category:CATS[0], description:'', party:'', amount:'' });
  const [err, setErr] = useState('');
  const set = (k,v) => setF(p => { const n = { ...p, [k]:v }; if (k==='type') n.category = v==='inflow' ? IN_CATS[0] : CATS[0]; return n; });
  const save = () => {
    const amt = parseFloat(f.amount);
    if (!f.date) return setErr('Please pick a date.');
    if (!f.description.trim()) return setErr('Please enter a description.');
    if (!(amt>0)) return setErr('Amount must be greater than zero.');
    onSave({ ...f, description:f.description.trim(), party:f.party.trim(), amount:amt });
  };
  const fld = (label,node,full) => h('div',{className:full?'full':''}, h('label',null,label), node);
  return h('div', { className:'modal-bg', onClick:e=>{ if(e.target===e.currentTarget) onClose(); } },
    h('div', { className:'modal' },
      h('div', { className:'cc-head' }, h('div',{className:'cc-title'}, entry ? 'Edit Cash Flow Entry' : 'Add Cash Flow Entry')),
      h('div', { className:'modal-body' },
        fld('Date', h('input',{type:'date',value:f.date,onChange:e=>set('date',e.target.value)})),
        fld('Type', h('select',{value:f.type,onChange:e=>set('type',e.target.value)}, h('option',{value:'outflow'},'Outflow (expense)'), h('option',{value:'inflow'},'Inflow (income)'))),
        fld('Category', h('select',{value:f.category,onChange:e=>set('category',e.target.value)}, (f.type==='inflow'?IN_CATS:CATS).map(c=>h('option',{key:c},c))), true),
        fld('Description', h('input',{type:'text',value:f.description,onChange:e=>set('description',e.target.value),placeholder:'e.g. Steel Bars (Rebar)'}), true),
        fld('Supplier / Project', h('input',{type:'text',value:f.party,onChange:e=>set('party',e.target.value)})),
        fld('Amount (₱)', h('input',{type:'number',min:0,step:'0.01',value:f.amount,onChange:e=>set('amount',e.target.value)})),
        err && h('div',{className:'err'},err)),
      h('div', { className:'modal-act' }, h('button',{className:'btn ghost',onClick:onClose},'Cancel'), h('button',{className:'btn',onClick:save},'💾 Save'))));
}
function PeriodModal({ row, view, onSave, onReset, onClose }){
  const [i, setI] = useState(row.bIn), [o, setO] = useState(row.bOut), [err, setErr] = useState('');
  const save = () => { const a = parseFloat(i), b = parseFloat(o); if (!(a>=0)||!(b>=0)) return setErr('Enter valid amounts (0 or more).'); onSave(a,b); };
  return h('div', { className:'modal-bg', onClick:e=>{ if(e.target===e.currentTarget) onClose(); } },
    h('div', { className:'modal' },
      h('div', { className:'cc-head' }, h('div',null,h('div',{className:'cc-title'},'Edit Predicted Baseline'),h('div',{className:'cc-sub'},view+' · '+row.label))),
      h('div', { className:'modal-body' },
        h('div',null,h('label',null,'Baseline Inflow (₱)'),h('input',{type:'number',min:0,value:i,onChange:e=>setI(e.target.value)})),
        h('div',null,h('label',null,'Baseline Outflow (₱)'),h('input',{type:'number',min:0,value:o,onChange:e=>setO(e.target.value)})),
        h('div',{className:'full note',style:{marginTop:0}},'Manual entries dated today or later are added on top of this baseline.'),
        err && h('div',{className:'err'},err)),
      h('div', { className:'modal-act' }, row.ovr && h('button',{className:'btn ghost',onClick:onReset},'↺ Reset to model'), h('button',{className:'btn ghost',onClick:onClose},'Cancel'), h('button',{className:'btn',onClick:save},'💾 Save'))));
}
function CashFlowPage({ store, setStore, view, setView }){
  const [tab, setTab] = useState('all'), [modal, setModal] = useState(null);
  const pred = predict(view, store);
  const rows = store.entries.filter(e => tab==='all' || e.type===tab).sort((a,b)=>a.date.localeCompare(b.date));
  const saveEntry = f => { setStore(s => f.id ? { ...s, entries:s.entries.map(e=>e.id===f.id?f:e) } : { ...s, entries:[...s.entries,{...f,id:s.nextId}], nextId:s.nextId+1 }); setModal(null); };
  const del = e => { if (confirm('Delete "'+e.description+'" ('+peso(e.amount)+')?')) setStore(s => ({ ...s, entries:s.entries.filter(x=>x.id!==e.id) })); };
  const saveBase = (key,a,b) => { setStore(s => ({ ...s, overrides:{ ...s.overrides, [view+':'+key]:{in:a,out:b} } })); setModal(null); };
  const resetBase = key => { setStore(s => { const o = { ...s.overrides }; delete o[view+':'+key]; return { ...s, overrides:o }; }); setModal(null); };
  return h('div', null,
    h('div', { className:'breadcrumb' }, 'Cash Flow › ', h('span',null,'Cash Flow Forecast')),
    h('div', { className:'page-head' },
      h('div', null, h('div',{className:'page-title'},'Cash Flow Forecast'), h('div',{className:'page-sub'},'Add or edit the predicted cash flow shown on the Dashboard')),
      h(ViewToggle, { view, setView })),
    h(Card, { title:'Predicted Cash Flow by Period', sub:view+' · edit a period’s baseline', icon:'📅', cls:'green' },
      h('div',{className:'tbl'}, h('table',null,
        h('thead',null,h('tr',null,h('th',null,'Period'),h('th',{className:'r'},'Inflow'),h('th',{className:'r'},'Outflow'),h('th',{className:'r'},'Net'),h('th',{className:'r'},'From entries (in / out)'),h('th',null,''))),
        h('tbody',null,pred.map(p=>h('tr',{key:p.key},
          h('td',null,p.label,p.ovr&&h('span',{className:'ovr',title:'Baseline edited'},' ✎')),
          h('td',{className:'amt in r'},peso(p.inflow)), h('td',{className:'amt out r'},peso(p.outflow)),
          h('td',{className:'amt r',style:{color:p.net<0?'var(--red)':'var(--green-dark)'}},peso(p.net)),
          h('td',{className:'r'},(p.aIn||p.aOut)?('+'+peso(p.aIn)+' / -'+peso(p.aOut)):'—'),
          h('td',null,h('button',{className:'lnk',onClick:()=>setModal({kind:'period',row:p})},'Edit'))))))),
      h('div',{className:'note'},'✎ = baseline edited by you. Totals include manual entries dated today or later.')),
    h(Card, { title:'Cash Flow Entries', sub:'Manual inflows and outflows', icon:'✍️', cls:'orange',
        action:h('button',{className:'btn',onClick:()=>setModal({kind:'entry'})},'＋ Add Entry') },
      h('div',{className:'tabs',style:{marginBottom:'6px'}}, [['all','All'],['outflow','Outflow'],['inflow','Inflow']].map(([k,l])=>h('button',{key:k,className:tab===k?'active':'',onClick:()=>setTab(k)},l))),
      h('div',{className:'tbl'}, h('table',null,
        h('thead',null,h('tr',null,['Date','Type','Category','Description','Supplier / Project'].map(c=>h('th',{key:c},c)),h('th',{className:'r'},'Amount'),h('th',null,'Status'),h('th',null,''))),
        h('tbody',null,rows.length?rows.map(e=>h('tr',{key:e.id},
          h('td',null,niceDate(e.date)), h('td',null,h('span',{className:'type-badge '+(e.type==='outflow'?'out':'in')},e.type)),
          h('td',null,e.category), h('td',null,e.description), h('td',null,e.party||'—'),
          h('td',{className:'amt r '+(e.type==='outflow'?'out':'in')},(e.type==='outflow'?'-':'+')+peso(e.amount)),
          h('td',null,StatusBadge(e.date<TODAY?'Completed':'Pending')),
          h('td',{style:{whiteSpace:'nowrap'}},h('button',{className:'lnk',onClick:()=>setModal({kind:'entry',entry:e})},'Edit'),h('button',{className:'lnk del',onClick:()=>del(e)},'Delete'))
        )):h('tr',null,h('td',{colSpan:8,className:'empty'},'No entries yet. Press “Add Entry”.'))))),
      h('div',{className:'note'},'Past-dated outflows count as actual expenses (Dashboard › Last Week Expenses). Today/future entries adjust the forecast. ',
        h('button',{className:'lnk del',onClick:()=>{ if(confirm('Reset all entries and edits to the sample data?')) setStore(seed()); }},'↺ Reset to sample data'))),
    modal && modal.kind==='entry' && h(EntryModal,{ entry:modal.entry, onSave:saveEntry, onClose:()=>setModal(null) }),
    modal && modal.kind==='period' && h(PeriodModal,{ row:modal.row, view, onSave:(a,b)=>saveBase(modal.row.key,a,b), onReset:()=>resetBase(modal.row.key), onClose:()=>setModal(null) }));
}

/* ═════ Shell ═════ */
const GROUPS = [
  { name:'Overview', icon:'🏠', items:['Dashboard'] },
  { name:'Procurement', icon:'🛒', items:['Purchase Requests','Purchase Orders','Deliveries','Payments'] },
  { name:'Cash Flow', icon:'💰', items:['Cash Flow Forecast'] },
  { name:'Insights', icon:'📊', items:['Reports','Analytics'] },
];
function Logo(){
  const [bad, setBad] = useState(false);
  return bad ? h('div',{className:'nav-logo'},'🏗') : h('img',{src:'DDC-LOGO.png',alt:'DDC',className:'nav-logo',onError:()=>setBad(true)});
}
function App(){
  const [page, setPage] = useState('Dashboard'), [view, setView] = useState('Monthly');
  const [store, setStore] = useState(loadStore), [collapsed, setCollapsed] = useState(window.innerWidth<760);
  const [open, setOpen] = useState({ Overview:true, Procurement:true, 'Cash Flow':true, Insights:true }), [acct, setAcct] = useState(false);
  useEffect(() => { try { localStorage.setItem(LS_KEY, JSON.stringify(store)); } catch(e){} }, [store]);
  useEffect(() => {
    const close = () => setAcct(false), esc = e => { if (e.key==='Escape') setAcct(false); };
    document.addEventListener('click', close); document.addEventListener('keydown', esc);
    return () => { document.removeEventListener('click', close); document.removeEventListener('keydown', esc); };
  }, []);
  const go = p => { setPage(p); setAcct(false); window.scrollTo(0,0); };
  const group = GROUPS.find(g => g.items.includes(page));
  const body = page==='Dashboard' ? h(DashboardPage,{store,view,setView})
    : page==='Cash Flow Forecast' ? h(CashFlowPage,{store,setStore,view,setView})
    : h('div',null, h('div',{className:'breadcrumb'}, (group?group.name:'Account')+' › ', h('span',null,page)), h(DraftPage,{name:page}));
  return h('div', { style:{display:'flex',flexDirection:'column',minHeight:'100vh'} },
    h('div', { className:'accent-stripe' }),
    h('nav', null,
      h('div',{className:'nav-left'}, h('button',{className:'hamburger',onClick:()=>setCollapsed(c=>!c)},'☰'),
        h('div',{className:'nav-brand'}, h(Logo), h('div',null,'DDC Portal', h('small',null,'Procurement')))),
      h('div',{className:'nav-right'}, h('span',{className:'bell'},'🔔'),
        h('div',{className:'acct'+(acct?' open':''), onClick:e=>e.stopPropagation()},
          h('button',{className:'user-chip','aria-haspopup':'true','aria-expanded':acct,onClick:()=>setAcct(a=>!a)},
            h('div',{className:'avatar'},'PR'), h('div',{className:'user-info'},h('span',{className:'user-name'},'Account'),h('span',{className:'user-role'},'Procurement')), h('span',{className:'caret'},'▾')),
          h('div',{className:'acct-menu',role:'menu'},
            h('button',{className:'acct-item',role:'menuitem',onClick:()=>go('Settings')},'⚙️ Settings'),
            h('a',{className:'acct-item danger',role:'menuitem',href:'api/logout.php'},'🚪 Logout'))))),
    h('div', { className:'shell' },
      h('aside', { className:'sidebar'+(collapsed?' collapsed':'') },
        GROUPS.map(g => h('div',{key:g.name,className:'role-group'+(open[g.name]?' open':'')},
          h('div',{className:'role-header'+(group===g?' active':''),onClick:()=>setOpen(o=>({...o,[g.name]:!o[g.name]}))}, h('span',null,g.icon), h('span',{className:'role-label'},g.name), h('span',{className:'role-chevron'},'▶')),
          h('div',{className:'role-sub'}, g.items.map(n => h('a',{key:n,className:'sub-item'+(page===n?' active':''),onClick:()=>go(n)},n))))),
        h('div',{className:'sidebar-footer'},'Construction FMS · FY '+T.getFullYear())),
      h('main', { style:{flex:1,minWidth:0} }, body)),
    h('footer', null, '© '+T.getFullYear()+' Delden Construction Corporation. All rights reserved.'));
}

ReactDOM.createRoot(document.getElementById('root')).render(h(App));
</script>
</body>
</html>