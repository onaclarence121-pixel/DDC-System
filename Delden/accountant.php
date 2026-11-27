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
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet">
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

.g12{display:grid;grid-template-columns:1fr 1.5fr;gap:14px;margin-top:16px}
.card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:16px 18px;min-width:0}
.card.mt{margin-top:16px}
.card-title{font-family:'Poppins',sans-serif;font-size:.85rem;font-weight:700;color:var(--green-dark);text-transform:uppercase;letter-spacing:.4px}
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

.page-title{font-family:'Poppins',sans-serif;font-weight:700;font-size:1.3rem;color:var(--green-dark)}
.page-sub{font-size:.8rem;color:var(--muted);margin-top:2px}
.page-head{display:flex;align-items:flex-start;justify-content:space-between;gap:12px;flex-wrap:wrap}
.mini-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin:14px 0}
.mini-kpi{background:#fff;border:1px solid var(--border);border-radius:10px;padding:12px 14px}
.mini-kpi .lbl{font-size:.64rem;text-transform:uppercase;letter-spacing:.4px;color:var(--muted);font-weight:700}
.mini-kpi .val{font-family:'Poppins',sans-serif;font-size:1.1rem;font-weight:700;color:var(--green-dark);margin-top:4px}

.xl-head{font-style:italic;font-weight:700;font-size:.92rem;color:var(--text)}
.xl-sub{font-style:italic;font-size:.8rem;color:var(--text-mid)}
.xl-top{display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap}
.xl-totalcell{background:#FFD9BF;border:1px solid #E7B999;border-radius:4px;padding:6px 18px;font-weight:700;min-width:170px;text-align:right;color:var(--text)}
.xl-sum{width:100%;max-width:none;min-width:0;margin-top:12px;border-collapse:collapse}
.xl-bar{display:flex;align-items:center;gap:8px;font-size:.68rem;color:var(--muted);font-weight:700}
.xl-bar i{display:block;height:6px;border-radius:4px;background:var(--green-mid);flex:none;max-width:calc(100% - 40px)}
.xl-sum td{padding-top:9px;padding-bottom:9px}
.xl-grid.ro td{padding:8px 10px;height:auto;font-size:.82rem}
.xl-grid.ro td.n{text-align:right;font-variant-numeric:tabular-nums}
.xl-grid.ro td.empty{text-align:center;color:var(--muted);padding:22px}
.xl-grid.ro tfoot td{background:#FFD9BF;font-weight:700;font-style:italic;border-color:#E7B999}
.jt tfoot tr.xl-total td{background:#FFD9BF;font-weight:700;font-style:italic;border-top:2px solid var(--text);padding:10px 8px}
.catadd{display:flex;gap:6px;align-items:center;margin-top:6px;flex-wrap:wrap}
.catadd input{flex:1;min-width:130px}
.xl-sum td{padding:7px 10px;border-bottom:1px solid #E6ECE6;font-size:.86rem}
.xl-sum tr.xl-cat td{font-weight:600;color:var(--text)}
.xl-sum tr.xl-cat:hover td{background:#F4F9F4}
.xl-sum tr.xl-type td{font-size:.76rem;color:var(--text-mid);border-bottom:1px dashed #E6ECE6;padding-top:4px;padding-bottom:4px}
.xl-sum tr.xl-type td:first-child{padding-left:32px}
.xl-sum tr.xl-total td{background:#FFD9BF;font-weight:700;font-style:italic;border-top:2px solid var(--text);border-bottom:3px double var(--text)}
.xl-link{background:none;border:none;font:inherit;color:var(--green-dark);cursor:pointer;text-align:left;padding:0;display:inline-flex;gap:8px;align-items:center}
.xl-link:hover{color:var(--orange);text-decoration:underline}
.xl-link .go{color:var(--orange);font-weight:700}
.xl-grid{width:100%;min-width:780px;border-collapse:collapse;margin-top:12px;table-layout:fixed}
.xl-grid th{background:var(--green-dark);color:#fff;font-size:.68rem;letter-spacing:.6px;text-transform:uppercase;padding:9px 8px;border:1px solid #0F2E12;text-align:center}
.xl-grid td{border:1px solid #9EBF9F;padding:0;height:32px;background:#fff}
.xl-grid tbody tr:nth-child(even) td{background:#FAFCFA}
.xl-grid td.x{border:none;background:none!important;text-align:center}
.xl-in{width:100%;height:32px;border:none;background:transparent;padding:0 8px;font:inherit;font-size:.82rem;color:var(--text);outline:none;border-radius:0}
.xl-in.n{text-align:right}
.xl-in:focus{background:#FFFBE6;box-shadow:inset 0 0 0 2px var(--green-mid)}
.xdel{background:none;border:none;color:var(--muted);cursor:pointer;font-size:.8rem;padding:4px 6px;border-radius:6px}
.xdel:hover{color:var(--red);background:var(--red-bg)}
.xl-hint{font-size:.72rem;color:var(--muted);margin-top:10px}
.chk{display:inline-flex;align-items:center;gap:6px;font-size:.78rem;color:var(--text-mid);font-weight:600;margin:10px 0 0;cursor:pointer}
.chk input{width:auto}
.chipbtn{cursor:pointer;font-family:inherit}.chipbtn:hover{border-color:var(--green-mid);color:var(--green-dark)}
.crumbs{font-size:.7rem;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;font-weight:700;margin-bottom:10px;display:flex;gap:6px;flex-wrap:wrap;align-items:center}
.crumbs button{background:none;border:none;color:var(--orange);font:inherit;text-transform:inherit;letter-spacing:inherit;cursor:pointer;padding:0}
.crumbs button:hover{text-decoration:underline}
.jt th{background:var(--green-dark);color:#fff;border-bottom:none;white-space:nowrap}
.jt th:first-child{border-radius:8px 0 0 0}.jt th:last-child{border-radius:0 8px 0 0}
.jt td{padding:11px 8px}
.jt td.b{font-weight:700;color:var(--text)}
.jt .pct{font-weight:700;color:var(--green-mid)}.jt .pct.over{color:var(--red)}
.jt tbody tr:hover{background:#F9FBF9}
.jt tr.cr td.part{padding-left:34px}
.jt .dr-lbl{font-style:italic;color:var(--muted);font-size:.7rem;margin-left:6px}
.jt .desc{font-size:.68rem;color:var(--muted);margin-top:2px}
.listfoot{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-top:12px;font-size:.76rem;color:var(--muted)}
.listfoot b{color:var(--green-dark)}
.stage{border:1.5px dashed var(--border-dark);border-radius:12px;background:var(--input-bg);padding:14px;margin-top:10px}
.stage-foot{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-top:12px;font-size:.76rem;color:var(--text-mid)}
.step{background:var(--orange);color:#fff;border-radius:20px;padding:3px 11px;font-size:.62rem;font-weight:700;letter-spacing:.5px;text-transform:uppercase;white-space:nowrap}
.step.g{background:var(--green-mid)}
.drcr{display:flex}.drcr button{border:1px solid var(--border-dark);background:#fff;color:var(--text-mid);font:700 .78rem 'Source Sans 3',sans-serif;padding:9px 14px;cursor:pointer}
.drcr button:first-child{border-radius:9px 0 0 9px}.drcr button:last-child{border-radius:0 9px 9px 0;border-left:none}
.drcr button.on{background:var(--green-dark);color:#fff;border-color:var(--green-dark)}
.drcr button.on.cr{background:var(--orange);border-color:var(--orange)}
.cat-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(230px,1fr));gap:12px;margin-top:14px}
.cat-card{text-align:left;background:#fff;border:1px solid var(--border);border-radius:12px;padding:13px 15px;cursor:pointer;font-family:inherit;color:inherit;transition:border-color .15s,box-shadow .15s,transform .15s}
.cat-card:hover{border-color:var(--green-mid);box-shadow:0 4px 14px rgba(27,77,30,.12);transform:translateY(-1px)}
.cat-card:focus-visible{outline:2px solid var(--orange);outline-offset:2px}
.cat-top{display:flex;justify-content:space-between;align-items:center;gap:8px}
.cat-name{font-weight:700;color:var(--text);font-size:.84rem}
.cat-go{color:var(--orange);font-weight:700;font-size:.9rem}
.cat-amt{font-family:'Poppins',sans-serif;font-size:1.15rem;font-weight:700;color:var(--green-dark);margin-top:6px}
.cat-meta{font-size:.68rem;color:var(--muted);margin-top:2px}
.cat-bar{height:5px;background:#EEF3EE;border-radius:4px;overflow:hidden;margin-top:9px}
.cat-bar i{display:block;height:100%;background:var(--green-mid);border-radius:4px}
.cat-card.zero .cat-amt{color:var(--muted)}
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
.totalbar .v{font-family:'Poppins',sans-serif;font-size:1.25rem;font-weight:700;color:var(--yellow)}

.proj-card-head{display:flex;gap:14px;align-items:center;flex-wrap:wrap}

.bs{margin-top:10px}
.bs-sec{font-family:'Poppins',sans-serif;font-size:.78rem;color:var(--green-dark);text-transform:uppercase;letter-spacing:.5px;
  background:var(--input-bg);border-left:3px solid var(--yellow);padding:6px 10px;margin-top:12px}
.bs-line{display:flex;justify-content:space-between;padding:7px 10px;border-bottom:1px solid #EEF3EE;font-size:.8rem;color:var(--text-mid)}
.bs-tot{display:flex;justify-content:space-between;padding:8px 10px;font-weight:700;color:var(--text);font-size:.82rem;border-top:2px solid var(--border-dark)}
.bs-wrap{position:relative}
.ro-mark{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;pointer-events:none;
  font-family:'Poppins',sans-serif;font-size:3.2rem;color:rgba(27,77,30,.06);transform:rotate(-18deg);letter-spacing:6px;text-transform:uppercase}

.modal-bg{position:fixed;inset:0;background:rgba(0,0,0,.45);z-index:100;display:flex;align-items:flex-start;justify-content:center;padding:28px 12px;overflow:auto}
.modal-card{background:#fff;border-radius:14px;width:100%;max-width:560px;box-shadow:0 20px 60px rgba(0,0,0,.3)}
.modal-card.wide{max-width:880px}
.modal-head{display:flex;align-items:center;justify-content:space-between;padding:14px 18px;border-bottom:1px solid var(--border)}
.modal-head .x{background:none;border:none;font-size:1rem;cursor:pointer;color:var(--muted)}
.modal-body{padding:16px 18px}
.modal-foot{display:flex;gap:8px;justify-content:flex-end;flex-wrap:wrap;padding:12px 18px;border-top:1px solid var(--border);background:var(--input-bg);border-radius:0 0 14px 14px}
.doc-head{text-align:center;margin-bottom:10px}
.doc-head .co{font-family:'Poppins',sans-serif;font-weight:700;color:var(--green-dark);font-size:1.05rem;letter-spacing:1px;text-transform:uppercase}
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
.btn{border-radius:3px;font-family:'Poppins',sans-serif;font-weight:600;letter-spacing:1.2px;text-transform:uppercase}
.btn.primary{background:linear-gradient(135deg,var(--green-dark),var(--green-mid));color:var(--yellow);border:1.5px solid rgba(245,194,0,.35)}
.tab{font-family:'Poppins',sans-serif;letter-spacing:1px;text-transform:uppercase}
.modal-card{border-top:5px solid var(--yellow);border-radius:8px}
.modal-head{background:linear-gradient(135deg,var(--green-dark),var(--green-mid));border-radius:3px 3px 0 0}
.modal-head .card-title{color:#fff}.modal-head .x{color:rgba(255,255,255,.7)}
@media(max-width:1150px){
  .g12{grid-template-columns:1fr}
  .kpi-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:760px){
  .banner{padding:20px}
  .banner h1{font-size:1.2rem}
}
@media(max-width:520px){
  .kpi-grid{grid-template-columns:1fr}
  .banner-row{align-items:flex-start}
  .banner-date{width:100%;text-align:left;display:flex;gap:10px;align-items:center}
}
@media print{
  aside,nav,.sidebar,.accent-stripe,header,footer,.noprint,.backdrop,.tabs{display:none!important}
  body{background:#fff}
  main{padding:0}
  .card{border:none;padding:0}
  body.pm .mainwrap{display:none}
  body.pm .modal-bg{position:static;background:none;padding:0;display:block}
  body.pm .modal-card{box-shadow:none;max-width:none}
  /* Summary Expenses: print the percentage only (no graph bar) so the printed format stays clean */
  .xl-bar i{display:none!important}
  .xl-bar{justify-content:flex-end;gap:0;font-size:.78rem;color:var(--text-mid)}
  .xl-sum col.xl-barcol{width:110px!important}
  .xl-link .go{display:none}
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
/* General expense categories — taken from the "Summary" sheet of DDC_Expense (as of Aug 11, 2026) */
const DEFAULT_CATS = ['Marketing Expenses','Office Consumables','Miscellaneous','Travel Allowance','Auto: Gas & Oil','Auto: Repair & Maintenance','Materials','Utilities Expense','Donations','Representation','Monthly Premiums','Remittances'];
/* the live list — kept in sync with the user's custom categories by App (see syncing in App) */
const CAT_GENERAL = [...DEFAULT_CATS];
/* older records used a different category list — map them onto the new one */
const CAT_LEGACY = {'Office Supplies':'Office Consumables','Utilities':'Utilities Expense','Fuel & Transportation':'Auto: Gas & Oil','Salaries & Wages':'Remittances','Repairs & Maintenance':'Auto: Repair & Maintenance','Meals & Allowances':'Marketing Expenses','Taxes & Licenses':'Remittances','Professional Fees':'Miscellaneous','Other':'Miscellaneous'};
const migrateGeneral = e => {
  if (e.project) return e;
  const category = CAT_GENERAL.includes(e.category) ? e.category : (CAT_LEGACY[e.category]||'Miscellaneous');
  if (e.description===undefined) return {...e,category,description:e.remarks||'',remarks:''};
  return category===e.category ? e : {...e,category};
};
const DEFAULT_PROJECT_CATS = ['Materials','Labor','Equipment & Rental','Subcontractor','Permits & Fees','Overhead','Other'];
/* the live list of per-project categories — kept in step with the user's saved list by App */
const CAT_PROJECT = [...DEFAULT_PROJECT_CATS];
const BASE_ACCOUNTS = [['Cash','asset'],['Accounts Receivable','asset'],['Materials Inventory','asset'],['Equipment','asset'],
  ['Accounts Payable','liability'],['Loans Payable','liability'],['Project Funding','equity'],['Contract Revenue','revenue']];
const expAcct = c => c+' Expense';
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

/* category dropdown that lets the user add a new category on the spot */
function CatSelect({value,onChange,aria,scope}){
  const C=useContext(Ctx), sc=scope||'general', list=sc==='project'?CAT_PROJECT:CAT_GENERAL;
  const [adding,setAdding]=useState(false), [nm,setNm]=useState(''), [err,setErr]=useState('');
  const add=()=>{ const r=C.catApi[sc].add(nm); if(r.error){setErr(r.error);return;} onChange(r.name); setAdding(false); setNm(''); setErr(''); C.toast('Category “'+r.name+'” added.'); };
  return div(null,
    select({value:adding?'__new__':value,'aria-label':aria||'Category',onChange:e=>{ if(e.target.value==='__new__') setAdding(true); else {setAdding(false);setErr('');onChange(e.target.value);} }},
      list.map(c=>option({key:c,value:c},c)),option({value:'__new__'},'+ Add new category…')),
    adding&&div({className:'catadd'},
      input({value:nm,autoFocus:true,placeholder:'New category name','aria-label':'New category name',onChange:e=>setNm(e.target.value),onKeyDown:e=>{if(e.key==='Enter'){e.preventDefault();add();}}}),
      btn({type:'button',className:'btn primary sm',onClick:add},'Add'),
      btn({type:'button',className:'btn ghost sm',onClick:()=>{setAdding(false);setErr('');setNm('');}},'Cancel')),
    err&&div({className:'err'},err));
}

function ExpenseForm({cats,initial,onSubmit,submitLabel,onCancel,withDesc,catScope}){
  const [v,setV]=useState(initial||{date:TODAY,category:cats[0],cost:'',remarks:'',...(withDesc?{description:''}:{})});
  const [err,setErr]=useState('');
  const set=k=>e=>setV(x=>({...x,[k]:e.target.value}));
  const go=e=>{
    e.preventDefault();
    const cost=parseFloat(v.cost);
    if(!v.date){setErr('Date is required.');return;}
    if(!(cost>0)){setErr('Enter a cost greater than zero.');return;}
    setErr('');
    onSubmit({...v,cost:round2(cost),remarks:(v.remarks||'').trim(),...(withDesc?{description:(v.description||'').trim()}:{})});
    if(!initial) setV({date:v.date,category:v.category,cost:'',remarks:'',...(withDesc?{description:''}:{})});
  };
  return h('form',{onSubmit:go,noValidate:true},
    div({className:'fgrid'},
      F('Date',input({type:'date',value:v.date,onChange:set('date'),'aria-label':'Date'})),
      withDesc&&F('Description',input({type:'text',placeholder:'e.g. Printer paper and ink',value:v.description||'',onChange:set('description'),'aria-label':'Description'})),
      F('Category of expense',(withDesc||catScope)?h(CatSelect,{scope:catScope,value:v.category,onChange:c=>setV(x=>({...x,category:c})),aria:'Category'}):select({value:v.category,onChange:set('category'),'aria-label':'Category'},cats.map(c=>option({key:c,value:c},c)))),
      F('Cost of expense (₱)',input({type:'number',step:'0.01',min:'0',placeholder:'0.00',value:v.cost,onChange:set('cost'),'aria-label':'Cost'})),
      F('Remarks',input({type:'text',placeholder:'Optional note',value:v.remarks,onChange:set('remarks'),'aria-label':'Remarks'}))),
    err&&div({className:'err'},err),
    div({className:'form-actions'},
      btn({type:'submit',className:'btn primary'},submitLabel),
      onCancel&&btn({type:'button',className:'btn ghost',onClick:onCancel},'Cancel')));
}

function ExpenseTable({rows,onEdit,onDelete,empty,desc}){
  const total=sum(rows,r=>r.cost), hasAct=!!(onEdit||onDelete);
  const acts=r=>hasAct&&td({className:'act noprint'},
    onEdit&&btn({className:'btn ghost sm',onClick:()=>onEdit(r)},'Edit'),
    onDelete&&btn({className:'btn danger sm',onClick:()=>onDelete(r)},'Delete'));
  return div({className:'table-wrap'}, table(null,
    thead(null,tr(null,desc?[th({key:'d'},'Date'),th({key:'ds'},'Description'),th({key:'a',className:'num'},'Amount'),th({key:'c'},'Category'),th({key:'r'},'Remarks')]:
        [th({key:'d'},'Date'),th({key:'c'},'Category of Expense'),th({key:'a',className:'num'},'Cost of Expense'),th({key:'r'},'Remarks')],
      hasAct&&th({className:'noprint'},''))),
    tbody(null, rows.length ? rows.map(r=>tr({key:r.id},
      desc?[td({key:'d'},nice(r.date)),td({key:'ds'},r.description||'—'),td({key:'a',className:'num'},peso(r.cost)),td({key:'c'},r.category),td({key:'r'},r.remarks||'—')]:
           [td({key:'d'},nice(r.date)),td({key:'c'},r.category),td({key:'a',className:'num'},peso(r.cost)),td({key:'r'},r.remarks||'—')],
      acts(r))) :
      tr(null,td({colSpan:(desc?5:4)+(hasAct?1:0),className:'empty'},empty||'No records yet.'))),
    tfoot(null,tr(null,td({colSpan:2},'Total Expenses'),td({className:'num'},peso(total)),td({colSpan:(desc?2:1)+(hasAct?1:0)},'')))));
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
  const [tab,setTab]=useState('summary'), [rsub,setRsub]=useState('daily'), [subWeek,setSubWeek]=useState(null);
  const editWeek=id=>{setSubWeek(id);setRsub('submission');setTab('records');window.scrollTo(0,0);};
  return div(null,
    div({className:'page-head'},div(null,div({className:'page-title'},'General Financial Management'),div({className:'page-sub'},'Company-wide expenses — summary, records, submission of expenses and journal entries.'))),
    div({className:'tabs'},
      btn({className:'tab'+(tab==='summary'?' active':''),onClick:()=>setTab('summary')},'Summary of Expenses'),
      btn({className:'tab'+(tab==='records'?' active':''),onClick:()=>setTab('records')},'Records of Expenses'),
      btn({className:'tab'+(tab==='journal'?' active':''),onClick:()=>setTab('journal')},'Journal Entries')),
    tab==='summary'?h(SummaryTab,{onEditWeek:editWeek}):tab==='records'?h(RecordsHub,{sub:rsub,setSub:setRsub,week:subWeek,setWeek:setSubWeek}):h(JournalEntriesTab));
}

function RecordsTab(){
  const C=useContext(Ctx);
  const [cat,setCat]=useState('all'), [edit,setEdit]=useState(null), [q,setQ]=useState('');
  const all=C.expenses.filter(e=>!e.project);
  const rows=all.filter(e=>(cat==='all'||e.category===cat)&&(!q||((e.remarks||'')+' '+(e.description||'')).toLowerCase().includes(q.toLowerCase()))).sort((x,y)=>y.date.localeCompare(x.date));
  return div(null,
    div({className:'card'},div({className:'card-title'},'Add Expense Record'),div({style:{marginTop:10}},
      h(ExpenseForm,{cats:CAT_GENERAL,withDesc:true,submitLabel:'+ Add Record',onSubmit:v=>{C.setExpenses(x=>[{id:uid(),...v},...x]);C.toast('Expense recorded.');}}))),
    div({className:'card mt'},
      div({className:'card-head'},div({className:'card-title'},'Records of Expenses'),
        div({className:'toolbar noprint'},
          F('Category',select({value:cat,onChange:e=>setCat(e.target.value),'aria-label':'Filter category'},option({value:'all'},'All categories'),CAT_GENERAL.map(c=>option({key:c,value:c},c)))),
          F('Search',input({value:q,onChange:e=>setQ(e.target.value),placeholder:'Description or remarks…','aria-label':'Search records'})))),
      h(ExpenseTable,{desc:true,rows,empty:'No expense records match.',onEdit:r=>setEdit(r),
        onDelete:r=>{if(window.confirm('Delete this expense record?')){C.setExpenses(x=>x.filter(e=>e.id!==r.id));C.toast('Record deleted.');}}})),
    edit&&h(Modal,{title:'Edit Expense Record',onClose:()=>setEdit(null)},
      h(ExpenseForm,{cats:CAT_GENERAL,withDesc:true,initial:edit,submitLabel:'Save changes',onCancel:()=>setEdit(null),
        onSubmit:v=>{C.setExpenses(x=>x.map(e=>e.id===edit.id?{...e,...v}:e));setEdit(null);C.toast('Record updated.');}})));
}

/* ------------------------------ SUMMARY OF EXPENSES (client's Excel format) ------------------------------
   Weekly sheets hold the submitted expense rows (Date · Description · Amount · Category · Remarks).
   The Summary, Weekly and Monthly views are all computed from those rows. */
const mdy = s => s ? s.slice(5,7)+'/'+s.slice(8,10)+'/'+s.slice(0,4) : '';
const monthLabel = ym => new Date(ym+'-01T00:00:00').toLocaleDateString('en-US',{month:'long',year:'numeric'});
const lastDayOf = ym => { const d=new Date(+ym.slice(0,4),+ym.slice(5,7),0); return fmtDate(d); };
/* a weekly sheet runs from its date to the following Sunday (a full 7 days when it starts on a Monday) */
const wkEnd = s => addDays(weekStart(s),6);
const sEnd = sh => sh.end || wkEnd(sh.date);
const xAmt = n => n ? peso(n) : '-';
const typeKey = d => (d||'').trim() || '(No description)';
const sheetTotal = sh => round2(sum(sh.rows,r=>r.amount));
const isFilled = r => !!(String(r.description).trim()||String(r.amount).trim()||String(r.remarks).trim());
const stripRow = r => ({id:r.id,date:r.date,description:r.description,amount:r.amount,category:r.category,remarks:r.remarks});
const SheetBadge = sh => { const a=sh.archived, sub=sh.status==='Submitted';
  const c=a?{bg:'#EEF3EE',c:'#6B8E6E',t:'Archived'}:sub?{bg:'#E7F3E8',c:'#2A6B2F',t:'Submitted'}:{bg:'#FFF6E0',c:'#8a5a00',t:'Draft'};
  return span({className:'status-badge',style:{background:c.bg,color:c.c}},c.t); };

function buildSheets(expenses){
  const weeks={};
  expenses.filter(e=>!e.project).map(migrateGeneral).forEach(e=>{const w=weekStart(e.date);(weeks[w]=weeks[w]||[]).push(e);});
  return Object.keys(weeks).sort().reverse().map(w=>{
    const ended=addDays(w,6)<TODAY, list=weeks[w].sort((a,b)=>a.date.localeCompare(b.date));
    return {id:uid(),date:w,end:addDays(w,6),archived:false,status:ended?'Submitted':'Draft',submittedAt:ended?addDays(w,7)+'T08:00:00':null,updatedAt:null,
      srcIds:list.map(e=>e.id),
      rows:list.map(e=>({id:uid(),date:e.date,description:e.description||e.remarks||'',amount:e.cost,category:e.category,remarks:e.remarks||''}))};
  });
}
/* replace the edited rows of one sheet in place; rows that were cleared are removed; new rows are appended */
function applyRows(existing,draft,origIds,sheetId){
  const orig=new Set(origIds), dmap=new Map(draft.map(d=>[d.id,d]));
  const kept=existing.flatMap(r=>orig.has(r.id)?(dmap.has(r.id)?[stripRow(dmap.get(r.id))]:[]):[r]);
  const added=draft.filter(d=>!orig.has(d.id)&&(d.sheetId||sheetId)===sheetId).map(stripRow);
  return [...kept,...added];
}

/* ---- Excel-style sheet for one category.
        Editable under Records of Expenses › Submission of Expenses; display-only everywhere in Summary of Expenses. ---- */
function CategoryGrid({category,rows,label,canAdd,readOnly,addDate,addSheetId,range,cats,onSave,onBack}){
  const mk=r=>({id:r.id,sheetId:r.sheetId,date:r.date,description:r.description||'',amount:String(r.amount),category:r.category,remarks:r.remarks||''});
  const blank=()=>({id:uid(),sheetId:addSheetId,date:addDate||TODAY,description:'',amount:'',category,remarks:''});
  const [draft,setDraft]=useState(()=>{const d=rows.map(mk); if(canAdd&&!readOnly) while(d.length<Math.max(12,rows.length+3)) d.push(blank()); return d;});
  const sig=d=>JSON.stringify(d.filter(isFilled).map(r=>[r.id,r.date,r.description,r.amount,r.category,r.remarks]));
  const [initSig]=useState(()=>sig(draft));
  const [err,setErr]=useState('');
  const dirty=sig(draft)!==initSig;
  const total=round2(sum(readOnly?rows:draft,r=>parseFloat(r.amount)||0));
  const head=div({className:'xl-top',style:{marginTop:12}},
    div(null,div({className:'xl-head'},'DDC - DELDEN CONSTRUCTION CORP.'),div({className:'xl-head'},'SUMMARY OF '+category.toUpperCase()+' EXPENSES'),div({className:'xl-sub'},'as of '+label)),
    div({className:'xl-totalcell'},div({style:{fontSize:'.6rem',letterSpacing:'.5px',textTransform:'uppercase',fontWeight:700}},'Total'),xAmt(total)));
  if(readOnly){
    const list=[...rows].sort((a,b)=>a.date.localeCompare(b.date));
    return div({className:'card'},
      div({className:'card-head noprint'},btn({className:'btn ghost sm',onClick:onBack},'◀ Summary'),btn({className:'btn ghost sm',onClick:()=>window.print()},'🖨 Print')),
      head,
      div({className:'table-wrap'},h('table',{className:'xl-grid ro'},
        h('colgroup',null,h('col',{style:{width:128}}),h('col'),h('col',{style:{width:150}}),h('col',{style:{width:210}}),h('col',{style:{width:'20%'}})),
        thead(null,tr(null,['Date','Description','Amount','Category','Remarks'].map(c=>th({key:c},c)))),
        tbody(null,list.length?list.map(r=>tr({key:r.id},td(null,mdy(r.date)),td(null,r.description||'—'),td({className:'n'},peso(r.amount)),td(null,r.category),td(null,r.remarks||''))):
          tr(null,td({colSpan:5,className:'empty'},'No expenses recorded for this category.'))),
        tfoot(null,tr(null,td({colSpan:2},'Total'),td({className:'n'},peso(total)),td({colSpan:2},''))))),
      div({className:'xl-hint noprint'},'Display only. To add or correct expenses, go to Records of Expenses › Submission of Expenses.'));
  }
  const set=(id,k,v)=>setDraft(d=>d.map(r=>r.id===id?{...r,[k]:v}:r));
  const nav=e=>{ if(e.key!=='Enter') return; e.preventDefault(); const [r,c]=e.target.dataset.cell.split('-').map(Number);
    const nx=document.querySelector('[data-cell="'+(r+1)+'-'+c+'"]'); if(nx){nx.focus(); if(nx.select) nx.select();} };
  const types=[...new Set(rows.map(r=>(r.description||'').trim()).filter(Boolean))].sort();
  const save=()=>{
    const filled=draft.filter(isFilled);
    for(let i=0;i<filled.length;i++){ const r=filled[i], n=draft.indexOf(r)+1, o=rows.find(x=>x.id===r.id);
      if(!r.date){setErr('Row '+n+': enter a date.');return;}
      if(range&&(!o||o.date!==r.date)&&(r.date<range.from||r.date>range.to)){setErr('Row '+n+': the date must be within this week ('+mdy(range.from)+' to '+mdy(range.to)+').');return;}
      if(!r.description.trim()){setErr('Row '+n+': enter a description (the expense type).');return;}
      if(!(parseFloat(r.amount)>0)){setErr('Row '+n+': enter an amount greater than zero.');return;} }
    setErr('');
    onSave(filled.map(r=>({id:r.id,sheetId:r.sheetId,date:r.date,description:r.description.trim(),amount:round2(parseFloat(r.amount)),category:r.category,remarks:r.remarks.trim()})),rows.map(r=>r.id));
  };
  const dlId='dl-'+category.replace(/\W/g,'');
  const cols=[['date','Date'],['description','Description'],['amount','Amount'],['category','Category'],['remarks','Remarks']];
  return div({className:'card'},
    div({className:'card-head noprint'},
      btn({className:'btn ghost sm',onClick:()=>{ if(dirty&&!window.confirm('You have unsaved changes. Leave without saving?'))return; onBack(); }},'◀ Summary'),
      div({className:'toolbar'},
        dirty&&span({className:'status-badge',style:{background:'#FFF6E0',color:'#8a5a00'}},'Unsaved changes'),
        canAdd&&btn({className:'btn ghost sm',onClick:()=>setDraft(d=>[...d,blank(),blank(),blank(),blank(),blank()])},'+ 5 rows'),
        btn({className:'btn ghost sm',disabled:!dirty,onClick:()=>{setDraft(rows.map(mk).concat(canAdd?Array.from({length:Math.max(3,12-rows.length)},blank):[]));setErr('');}},'Discard'),
        btn({className:'btn ghost sm',onClick:()=>window.print()},'🖨 Print'),
        btn({className:'btn primary sm',disabled:!dirty,onClick:save},'💾 Save'))),
    head,
    h('datalist',{id:dlId},types.map(t=>h('option',{key:t,value:t}))),
    div({className:'table-wrap'},h('table',{className:'xl-grid'},
      h('colgroup',null,h('col',{style:{width:150}}),h('col'),h('col',{style:{width:130}}),h('col',{style:{width:190}}),h('col',{style:{width:'20%'}}),h('col',{style:{width:38},className:'noprint'})),
      thead(null,tr(null,cols.map(c=>th({key:c[0]},c[1])),th({className:'noprint'},''))),
      tbody(null,draft.map((r,i)=>tr({key:r.id},
        td(null,input({className:'xl-in','data-cell':i+'-0',type:'date',min:range?range.from:undefined,max:range?range.to:undefined,value:r.date,onChange:e=>set(r.id,'date',e.target.value),onKeyDown:nav,'aria-label':'Date, row '+(i+1)})),
        td(null,input({className:'xl-in','data-cell':i+'-1',list:dlId,value:r.description,onChange:e=>set(r.id,'description',e.target.value),onKeyDown:nav,'aria-label':'Description, row '+(i+1)})),
        td(null,input({className:'xl-in n','data-cell':i+'-2',type:'number',step:'0.01',min:'0',value:r.amount,onChange:e=>set(r.id,'amount',e.target.value),onKeyDown:nav,'aria-label':'Amount, row '+(i+1)})),
        td(null,select({className:'xl-in','data-cell':i+'-3',value:r.category,onChange:e=>set(r.id,'category',e.target.value),'aria-label':'Category, row '+(i+1)},(cats||CAT_GENERAL).map(c=>option({key:c,value:c},c)))),
        td(null,input({className:'xl-in','data-cell':i+'-4',value:r.remarks,onChange:e=>set(r.id,'remarks',e.target.value),onKeyDown:nav,'aria-label':'Remarks, row '+(i+1)})),
        td({className:'x noprint'},isFilled(r)?btn({className:'xdel','aria-label':'Delete row '+(i+1),onClick:()=>setDraft(d=>d.filter(x=>x.id!==r.id).concat(canAdd&&d.length<=Math.max(12,rows.length+3)?[blank()]:[]))},'✕'):null)))))),
    err&&div({className:'err'},err),
    div({className:'xl-hint noprint'},'Edit cells like in Excel — press Enter to move down. Clear a row to remove it. Click “Save” to keep your changes; saved records can always be edited again.'));
}

/* ---- Summary list (client's "Summary" sheet) — full width, with click-through to each category ---- */
function CategoryBook({rows,label,canAdd,readOnly,addDate,addSheetId,range,cats,onSave}){
  const [cat,setCat]=useState(null);
  const byCat=(cats||CAT_GENERAL).map(c=>{
    const r=rows.filter(x=>x.category===c), t={};
    r.forEach(x=>{const k=typeKey(x.description); t[k]=t[k]||{v:0,n:0}; t[k].v+=x.amount; t[k].n++;});
    return {c,r,total:round2(sum(r,x=>x.amount)),types:Object.keys(t).sort().map(k=>({k,v:round2(t[k].v),n:t[k].n}))};
  });
  const grand=round2(sum(byCat,x=>x.total));
  if(cat){
    const cur=byCat.find(x=>x.c===cat)||{c:cat,r:[]};
    const sig=JSON.stringify(cur.r.map(r=>[r.id,r.date,r.description,r.amount,r.category,r.remarks]));
    return h(CategoryGrid,{key:cat+'|'+sig,category:cat,rows:cur.r,label,canAdd,readOnly,addDate,addSheetId,range,cats,onBack:()=>setCat(null),onSave});
  }
  return div({className:'card'},
    div({className:'card-head noprint'},div(null,div({className:'card-title'},'Summary Expenses'),div({className:'card-sub'},'Click a category to open its sheet'+(readOnly?' (display only)':''))),
      btn({className:'btn ghost sm',onClick:()=>window.print()},'🖨 Print')),
    div({style:{marginTop:12}},div({className:'xl-head'},'Summary Expenses'),div({className:'xl-sub'},'as of '+label)),
    div({className:'table-wrap'},h('table',{className:'xl-sum'},
      h('colgroup',null,h('col'),h('col',{style:{width:250},className:'xl-barcol'}),h('col',{style:{width:170}})),
      tbody(null,byCat.flatMap(x=>{const pc=grand?Math.round(x.total/grand*100):0; return [
        tr({key:x.c,className:'xl-cat'},td(null,h('button',{type:'button',className:'xl-link',onClick:()=>setCat(x.c),'aria-label':'Open '+x.c+' sheet, '+peso(x.total)},x.c,span({className:'go'},'›'))),
          td({className:'xl-barcell'},x.total>0&&div({className:'xl-bar'},h('i',{style:{width:pc+'%'}}),span(null,pc+'%'))),td({className:'num'},xAmt(x.total))),
        ...x.types.map(t=>tr({key:x.c+'|'+t.k,className:'xl-type'},td(null,t.k+(t.n>1?'  ×'+t.n:'')),td(null,''),td({className:'num'},xAmt(t.v))))];})),
      tfoot(null,tr({className:'xl-total'},td({style:{textAlign:'center'}},'Total Amount:'),td(null,''),td({className:'num'},xAmt(grand)))))));
}

/* ---- Views that gather rows from the weekly sheets (display only) ---- */
function RangeBook({from,to,label}){
  const C=useSheets('');
  const live=C.sheets.filter(s=>!s.archived);
  const rows=live.flatMap(s=>s.rows.filter(r=>(!from||r.date>=from)&&(!to||r.date<=to)).map(r=>({...r,sheetId:s.id})));
  const weeks=live.filter(s=>s.rows.some(r=>(!from||r.date>=from)&&(!to||r.date<=to))).length;
  return div(null,
    div({className:'note ok noprint'},'Retrieved '+rows.length+(rows.length===1?' expense':' expenses')+' from '+weeks+(weeks===1?' weekly sheet':' weekly sheets')+'.'),
    h(CategoryBook,{rows,label,readOnly:true}));
}

function SummaryHome(){
  const [from,setFrom]=useState(''), [to,setTo]=useState(''), [applied,setApplied]=useState(null);
  const ws=weekStart(TODAY), ym=TODAY.slice(0,7);
  const prevYm=fmtDate(new Date(+ym.slice(0,4),+ym.slice(5,7)-2,1)).slice(0,7);
  const presets=[['Today',TODAY,TODAY],['This week',ws,addDays(ws,6)],['Last week',addDays(ws,-7),addDays(ws,-1)],['This month',ym+'-01',lastDayOf(ym)],['Last month',prevYm+'-01',lastDayOf(prevYm)],['All dates','','']];
  const view=()=>{
    if(from&&to&&to<from){window.alert('The end date cannot be earlier than the start date.');return;}
    setApplied({from,to:from&&!to?from:to});
  };
  const lbl=a=>!a.from&&!a.to?'all dates':a.from&&a.to?(a.from===a.to?mdy(a.from):mdy(a.from)+' – '+mdy(a.to)):a.from?'from '+mdy(a.from):'up to '+mdy(a.to);
  return div(null,
    div({className:'card noprint'},
      div({className:'card-title'},'Select Date or Date Range'),
      div({className:'card-sub'},'Choose when the expenses were submitted. Leave “To” empty for a single date.'),
      div({className:'toolbar',style:{marginTop:12}},
        F('From (MM/DD/YYYY)',input({type:'date',value:from,onChange:e=>setFrom(e.target.value),'aria-label':'From date'})),
        F('To (MM/DD/YYYY)',input({type:'date',value:to,min:from||undefined,onChange:e=>setTo(e.target.value),'aria-label':'To date'})),
        btn({className:'btn orange',onClick:view},'View Summary')),
      div({className:'chips'},presets.map(p=>h('button',{key:p[0],type:'button',className:'chip chipbtn',onClick:()=>{setFrom(p[1]);setTo(p[2]);setApplied({from:p[1],to:p[2]});}},p[0])))),
    applied?div({className:'mt'},h(RangeBook,{from:applied.from,to:applied.to,label:lbl(applied)})):
      div({className:'card mt noprint',style:{textAlign:'center',color:'var(--muted)',padding:'28px 18px'}},'Pick a date or date range above and click “View Summary” — or use a quick option such as “This week”.'));
}

/* ---- Weekly sheets ----
   General Financial sheets have no .project; a project's sheets carry its project code.
   useSheets(code) gives just the sheets of one scope, with a setter that leaves the others untouched. */
function useSheets(code){
  const C=useContext(Ctx), key=code||'';
  const sheets=C.sheets.filter(s=>(s.project||'')===key);
  const setSheets=fn=>C.setSheets(all=>{ const mine=all.filter(s=>(s.project||'')===key), rest=all.filter(s=>(s.project||'')!==key); return [...(typeof fn==='function'?fn(mine):fn),...rest]; });
  return {sheets,setSheets};
}
const rangeText = s => mdy(s.date)+' to '+mdy(sEnd(s));
const overlap = (a,b,c,d) => a<=d && c<=b;

function NewWeekModal({onClose,onCreated,project}){
  const C=useContext(Ctx), SH=useSheets(project&&project.code);
  const ws=weekStart(TODAY);
  const [from,setFrom]=useState(ws), [to,setTo]=useState(addDays(ws,6)), [imp,setImp]=useState(true), [err,setErr]=useState('');
  const used=new Set(SH.sheets.flatMap(s=>s.srcIds||[]));
  const cand=from&&to?C.expenses.filter(e=>(project?e.project===project.code:!e.project)&&!used.has(e.id)&&e.date>=from&&e.date<=to):[];
  const create=e=>{
    e.preventDefault();
    if(!from||!to){setErr('Choose both dates.');return;}
    if(to<from){setErr('The end date cannot be earlier than the start date.');return;}
    const clash=SH.sheets.find(s=>!s.archived&&overlap(from,to,s.date,sEnd(s)));
    if(clash){setErr('These dates overlap the existing week '+rangeText(clash)+'. Choose different dates.');return;}
    const list=imp?cand.map(migrateGeneral):[];
    const sh={id:uid(),...(project?{project:project.code}:{}),date:from,end:to,archived:false,status:'Draft',submittedAt:null,updatedAt:null,srcIds:list.map(x=>x.id),
      rows:list.map(x=>({id:uid(),date:x.date,description:x.description||x.remarks||x.category||'',amount:x.cost,category:x.category,remarks:x.remarks||''}))};
    SH.setSheets(a=>[sh,...a]); C.toast('New week created'+(list.length?' with '+list.length+' recorded expense'+(list.length===1?'':'s'):'')+'.'); onCreated(sh.id);
  };
  return h(Modal,{title:'New Week of Expenses',onClose},
    h('form',{onSubmit:create,noValidate:true},
      div({className:'fgrid'},
        F('From (MM/DD/YYYY)',input({type:'date',value:from,onChange:e=>{setFrom(e.target.value); if(e.target.value) setTo(addDays(e.target.value,6));},'aria-label':'From date'})),
        F('To (MM/DD/YYYY)',input({type:'date',value:to,min:from||undefined,onChange:e=>setTo(e.target.value),'aria-label':'To date'}))),
      div({className:'xl-hint'},from&&to&&to>=from?'Week: '+mdy(from)+' to '+mdy(to):'Pick the first and last day of the week.'),
      h('label',{className:'chk'},input({type:'checkbox',checked:imp,onChange:e=>setImp(e.target.checked)}),' Pull in recorded expenses from these dates ('+cand.length+' available from '+(project?'this project’s Expenses tab':'Daily Records')+')'),
      err&&div({className:'err'},err),
      div({className:'form-actions'},btn({type:'submit',className:'btn primary'},'Create Week'),btn({type:'button',className:'btn ghost',onClick:onClose},'Cancel'))));
}

function EditDateModal({sheet,onClose}){
  const C=useContext(Ctx), SH=useSheets(sheet.project);
  const [from,setFrom]=useState(sheet.date), [to,setTo]=useState(sEnd(sheet)), [err,setErr]=useState('');
  const outside=from&&to?sheet.rows.filter(r=>r.date<from||r.date>to).length:0;
  const save=e=>{
    e.preventDefault();
    if(!from||!to){setErr('Choose both dates.');return;}
    if(to<from){setErr('The end date cannot be earlier than the start date.');return;}
    const clash=SH.sheets.find(s=>s.id!==sheet.id&&!s.archived&&overlap(from,to,s.date,sEnd(s)));
    if(clash){setErr('These dates overlap the existing week '+rangeText(clash)+'.');return;}
    SH.setSheets(a=>a.map(s=>s.id===sheet.id?{...s,date:from,end:to,updatedAt:new Date().toISOString()}:s));
    C.toast('Dates updated: '+mdy(from)+' to '+mdy(to)+'.'); onClose();
  };
  return h(Modal,{title:'Edit Date',onClose},
    h('form',{noValidate:true,onSubmit:save},
      div({className:'fgrid'},
        F('From (MM/DD/YYYY)',input({type:'date',value:from,onChange:e=>setFrom(e.target.value),'aria-label':'From date'})),
        F('To (MM/DD/YYYY)',input({type:'date',value:to,min:from||undefined,onChange:e=>setTo(e.target.value),'aria-label':'To date'}))),
      div({className:'xl-hint'},'Only the dates of the week change. The expense rows inside it stay as entered.'),
      outside>0&&div({className:'note'},outside+(outside===1?' expense row falls':' expense rows fall')+' outside the new dates. They stay in this week — adjust their dates in the sheet if needed.'),
      err&&div({className:'err'},err),
      div({className:'form-actions'},btn({type:'submit',className:'btn primary'},'Save dates'),btn({type:'button',className:'btn ghost',onClick:onClose},'Cancel'))));
}

/* Summary › Weekly Summaries — display only */
function WeeklyList({onView}){
  const C=useSheets('');
  const [mon,setMon]=useState('all');
  const months=[...new Set(C.sheets.filter(s=>!s.archived).map(s=>s.date.slice(0,7)))].sort().reverse();
  const list=C.sheets.filter(s=>!s.archived&&(mon==='all'||s.date.slice(0,7)===mon)).sort((a,b)=>b.date.localeCompare(a.date));
  return div({className:'card'},
    div({className:'card-head'},div(null,div({className:'card-title'},'Weekly Expense Summaries'),div({className:'card-sub'},'Previous weeks — click View to see the summary (display only)')),
      div({className:'toolbar noprint'},F('Month',select({value:mon,onChange:e=>setMon(e.target.value),'aria-label':'Filter by month'},option({value:'all'},'All months'),months.map(m=>option({key:m,value:m},monthLabel(m))))))),
    div({className:'table-wrap'},table({className:'jt',style:{minWidth:620,marginTop:12}},
      thead(null,tr(null,th(null,'Date (MM/DD/YYYY to MM/DD/YYYY)'),th({className:'num'},'Total Expense'),th(null,'Status'),th(null,'View'))),
      tbody(null,list.length?list.map(s=>tr({key:s.id},
        td({className:'b'},rangeText(s)),
        td({className:'num',style:{fontWeight:700,color:'var(--green-dark)'}},peso(sheetTotal(s))),
        td(null,SheetBadge(s)),
        td(null,btn({className:'btn primary sm',onClick:()=>onView(s.id),'aria-label':'View week '+rangeText(s)},'View')))):
        tr(null,td({colSpan:4,className:'empty'},'No weekly sheets yet. Weeks are created under Records of Expenses › Submission of Expenses.'))))));
}

/* Records of Expenses › Submission of Expenses — create, edit and review weeks */
function SubmissionList({onView,project}){
  const C=useContext(Ctx), SH=useSheets(project&&project.code);
  const [showArch,setShowArch]=useState(false), [mon,setMon]=useState('all'), [modal,setModal]=useState(null);
  const months=[...new Set(SH.sheets.map(s=>s.date.slice(0,7)))].sort().reverse();
  const list=SH.sheets.filter(s=>(showArch||!s.archived)&&(mon==='all'||s.date.slice(0,7)===mon)).sort((a,b)=>b.date.localeCompare(a.date));
  const arch=(s,v)=>{ if(v&&!window.confirm('Archive the week '+rangeText(s)+'? It will be hidden and left out of the summaries until restored.'))return; SH.setSheets(a=>a.map(x=>x.id===s.id?{...x,archived:v}:x)); C.toast(v?'Week archived.':'Week restored.'); };
  return div(null,
    div({className:'card'},
      div({className:'card-head'},div(null,div({className:'card-title'},'Submission of Expenses'),div({className:'card-sub'},(project?'Create a week of expenses for this project and enter values. ':'Create a week of expenses and enter values. ')+'Previous weeks are listed below — click View to edit them.')),
        btn({className:'btn primary',onClick:()=>setModal('new')},'+ New Week')),
      div({className:'toolbar noprint',style:{margin:'12px 0 4px'}},
        F('Month',select({value:mon,onChange:e=>setMon(e.target.value),'aria-label':'Filter by month'},option({value:'all'},'All months'),months.map(m=>option({key:m,value:m},monthLabel(m))))),
        h('label',{className:'chk'},input({type:'checkbox',checked:showArch,onChange:e=>setShowArch(e.target.checked)}),' Show archived')),
      div({className:'table-wrap'},table({className:'jt',style:{minWidth:780}},
        thead(null,tr(null,th(null,'Date (MM/DD/YYYY to MM/DD/YYYY)'),th({className:'num'},'Total Expense'),th(null,'Status'),th(null,'View'),th(null,'Edit Date'),th(null,'Archive'))),
        tbody(null,list.length?list.map(s=>tr({key:s.id,style:s.archived?{opacity:.6}:null},
          td({className:'b'},rangeText(s)),
          td({className:'num',style:{fontWeight:700,color:'var(--green-dark)'}},peso(sheetTotal(s))),
          td(null,SheetBadge(s)),
          td(null,btn({className:'btn primary sm',onClick:()=>onView(s.id),'aria-label':'View week '+rangeText(s)},'View')),
          td(null,btn({className:'btn ghost sm',onClick:()=>setModal({edit:s}),'aria-label':'Edit dates of week '+rangeText(s)},'Edit')),
          td(null,s.archived?btn({className:'btn ghost sm',onClick:()=>arch(s,false)},'Restore'):btn({className:'btn danger sm',onClick:()=>arch(s,true)},'Archive')))):
          tr(null,td({colSpan:6,className:'empty'},'No weekly sheets yet. Click “+ New Week” to create one.')))))),
    modal==='new'&&h(NewWeekModal,{project,onClose:()=>setModal(null),onCreated:id=>{setModal(null);onView(id);}}),
    modal&&modal.edit&&h(EditDateModal,{sheet:modal.edit,onClose:()=>setModal(null)}));
}

/* One week: editable under Submission of Expenses, display-only under Summary */
function WeekSheetView({id,onBack,readOnly,crumbs,onEdit}){
  const C=useContext(Ctx);
  const [editDate,setEditDate]=useState(false);
  const sh=C.sheets.find(s=>s.id===id);
  if(!sh) return div({className:'card'},'This weekly sheet no longer exists. ',btn({className:'btn ghost sm',onClick:onBack},'◀ Back'));
  const rows=sh.rows.map(r=>({...r,sheetId:sh.id}));
  const onSave=(draft,origIds)=>{ C.setSheets(a=>a.map(s=>s.id!==id?s:{...s,rows:applyRows(s.rows,draft,origIds,s.id),updatedAt:new Date().toISOString()})); C.toast('Weekly sheet saved.'); };
  const submit=()=>{ C.setSheets(a=>a.map(s=>s.id===id?{...s,status:'Submitted',submittedAt:new Date().toISOString()}:s)); C.toast('Weekly summary submitted and saved. You can still edit it.'); };
  return div(null,
    div({className:'crumbs noprint'},crumbs.flatMap((c,i)=>[i?span({key:'s'+i},'›'):null,c[1]?h('button',{key:i,type:'button',onClick:c[1]},c[0]):span({key:i},c[0])]),span(null,'›'),span({style:{color:'var(--text-mid)'}},'Week '+rangeText(sh))),
    div({className:'card'},
      div({className:'card-head'},
        div(null,div({className:'card-title'},'Week '+rangeText(sh)),div({className:'card-sub'},'Total '+peso(sheetTotal(sh))+(sh.submittedAt?' · Submitted '+niceTime(sh.submittedAt):'')+(sh.updatedAt?' · Last edited '+niceTime(sh.updatedAt):''))),
        div({className:'toolbar noprint'},SheetBadge(sh),
          btn({className:'btn ghost sm',onClick:onBack},'◀ Back'),
          readOnly?btn({className:'btn orange sm',onClick:onEdit},'✎ Edit in Submission of Expenses'):[
            btn({key:'d',className:'btn ghost sm',onClick:()=>setEditDate(true)},'✎ Edit date'),
            btn({key:'s',className:'btn orange sm',onClick:submit},sh.status==='Submitted'?'Re-submit':'Submit Week')]))),
    div({className:'mt'},h(CategoryBook,{rows,cats:sh.project?CAT_PROJECT:CAT_GENERAL,label:rangeText(sh),canAdd:!readOnly,readOnly,addDate:sh.date,addSheetId:sh.id,range:{from:sh.date,to:sEnd(sh)},onSave})),
    editDate&&h(EditDateModal,{sheet:sh,onClose:()=>setEditDate(false)}));
}

/* ---- Monthly ---- */
function MonthlyList({onView}){
  const C=useSheets('');
  const [pick,setPick]=useState(TODAY.slice(0,7));
  const byM={};
  C.sheets.filter(s=>!s.archived).forEach(s=>s.rows.forEach(r=>{const m=r.date.slice(0,7); byM[m]=byM[m]||{n:0,v:0}; byM[m].n++; byM[m].v+=r.amount;}));
  const months=Object.keys(byM).sort().reverse();
  return div({className:'card'},
    div({className:'card-head'},div(null,div({className:'card-title'},'Monthly Expense Summaries'),div({className:'card-sub'},'Total expenses for a selected month')),
      div({className:'toolbar noprint'},F('Select month',input({type:'month',value:pick,onChange:e=>setPick(e.target.value),'aria-label':'Select month'})),btn({className:'btn orange',onClick:()=>pick&&onView(pick)},'View Month'))),
    div({className:'table-wrap'},table({className:'jt',style:{minWidth:520,marginTop:14}},
      thead(null,tr(null,th(null,'Month'),th({className:'num'},'Entries'),th({className:'num'},'Total Expense'),th(null,'View'))),
      tbody(null,months.length?months.map(m=>tr({key:m},td({className:'b'},monthLabel(m)),td({className:'num'},String(byM[m].n)),td({className:'num',style:{fontWeight:700,color:'var(--green-dark)'}},peso(round2(byM[m].v))),
          td(null,btn({className:'btn primary sm',onClick:()=>onView(m)},'View')))):
        tr(null,td({colSpan:4,className:'empty'},'No expenses submitted yet.'))),
      months.length>0&&tfoot(null,tr(null,td(null,'Total Amount'),td({className:'num'},String(sum(months,m=>byM[m].n))),td({className:'num'},peso(round2(sum(months,m=>byM[m].v)))),td(null,''))))));
}

function MonthView({ym,onBack,onOpenWeek}){
  const C=useSheets('');
  const from=ym+'-01', to=lastDayOf(ym);
  const live=C.sheets.filter(s=>!s.archived);
  const wk=live.map(s=>({s,v:round2(sum(s.rows.filter(r=>r.date>=from&&r.date<=to),r=>r.amount))})).filter(x=>x.v>0).sort((a,b)=>a.s.date.localeCompare(b.s.date));
  const byD={};
  live.forEach(s=>s.rows.forEach(r=>{ if(r.date<from||r.date>to) return; const d=byD[r.date]=byD[r.date]||{n:0,v:0,w:new Set()}; d.n++; d.v+=r.amount; d.w.add(s.id); }));
  const days=Object.keys(byD).sort();
  const mTotal=round2(sum(days,d=>byD[d].v)), mN=sum(days,d=>byD[d].n);
  const dow=d=>parseD(d).toLocaleDateString('en-US',{weekday:'long'});
  return div(null,
    div({className:'crumbs noprint'},'Summary of Expenses',span(null,'›'),h('button',{type:'button',onClick:onBack},'Monthly'),span(null,'›'),span({style:{color:'var(--text-mid)'}},monthLabel(ym))),
    div({className:'card'},div({className:'card-head'},div(null,div({className:'card-title'},'Monthly Summary — '+monthLabel(ym)),div({className:'card-sub'},mdy(from)+' – '+mdy(to)+' · Total '+peso(mTotal)+' · click a week to open it')),
      div({className:'toolbar noprint'},btn({className:'btn ghost sm',onClick:onBack},'◀ Monthly list'))),
      wk.length>0?div({className:'chips'},wk.map(x=>h('button',{key:x.s.id,type:'button',className:'chip chipbtn',onClick:()=>onOpenWeek(x.s.id),'aria-label':'Open week '+rangeText(x.s)},'Week of '+mdy(x.s.date)+': ',h('b',null,peso(x.v))))):
        div({style:{color:'var(--muted)',fontSize:'.8rem',marginTop:10}},'No weekly sheets have expenses in this month.')),
    div({className:'card mt'},
      div({className:'card-head'},div(null,div({className:'card-title'},'Total Amount by Date'),div({className:'card-sub'},monthLabel(ym)+' — organized by each date'))),
      div({className:'table-wrap'},table({className:'jt',style:{minWidth:620,marginTop:12}},
        thead(null,tr(null,th(null,'Date (MM/DD/YYYY)'),th(null,'Day'),th(null,'Week'),th({className:'num'},'Entries'),th({className:'num'},'Total Expense'))),
        tbody(null,days.length?days.map(d=>tr({key:d},td({className:'b'},mdy(d)),td(null,dow(d)),
          td(null,[...byD[d].w].map(id=>live.find(s=>s.id===id)).filter(Boolean).map(s=>h('button',{key:s.id,type:'button',className:'xl-link',onClick:()=>onOpenWeek(s.id)},mdy(s.date)))),
          td({className:'num'},String(byD[d].n)),td({className:'num',style:{fontWeight:700,color:'var(--green-dark)'}},peso(round2(byD[d].v))))):
          tr(null,td({colSpan:5,className:'empty'},'No expenses recorded in this month.'))),
        tfoot(null,tr({className:'xl-total'},td({colSpan:3,style:{textAlign:'center'}},'Total Amount — '+monthLabel(ym)),td({className:'num'},String(mN)),td({className:'num'},peso(mTotal))))))),
    div({className:'mt'},h(RangeBook,{from,to,label:monthLabel(ym)})));
}

function SummaryTab({onEditWeek}){
  const [view,setView]=useState('summary'), [week,setWeek]=useState(null), [month,setMonth]=useState(null);
  const go=v=>{setView(v);setWeek(null);setMonth(null);};
  const seg=[['summary','Summary'],['weekly','Weekly Summaries'],['monthly','Monthly Summaries']];
  const crumbs=view==='monthly'&&month?[['Summary of Expenses',null],['Monthly',()=>{setWeek(null);setMonth(null);}],[monthLabel(month),()=>setWeek(null)]]:[['Summary of Expenses',null],['Weekly',()=>setWeek(null)]];
  return div(null,
    div({className:'toolbar noprint',style:{marginBottom:12}},seg.map(s=>btn({key:s[0],className:'btn sm '+(view===s[0]?'primary':'ghost'),onClick:()=>go(s[0])},s[1]))),
    week?h(WeekSheetView,{key:week,id:week,readOnly:true,crumbs,onBack:()=>setWeek(null),onEdit:()=>onEditWeek(week)}):
    view==='summary'?h(SummaryHome):
    view==='weekly'?h(WeeklyList,{onView:setWeek}):
    (month?h(MonthView,{ym:month,onBack:()=>setMonth(null),onOpenWeek:setWeek}):h(MonthlyList,{onView:setMonth})));
}

/* ---- Records of Expenses hub: daily records · submission of expenses · categories ---- */
function CategoriesManager({scope}){
  const C=useContext(Ctx), api=C.catApi[scope||'general'], isProj=scope==='project';
  const [name,setName]=useState(''), [err,setErr]=useState(''), [ren,setRen]=useState(null), [rv,setRv]=useState(''), [rerr,setRerr]=useState('');
  const add=e=>{e.preventDefault(); const r=api.add(name); if(r.error){setErr(r.error);return;} setErr(''); setName(''); C.toast('Category “'+r.name+'” added.');};
  const doRename=e=>{e.preventDefault(); const r=api.rename(ren,rv); if(r.error){setRerr(r.error);return;} C.toast('Category renamed to “'+r.name+'”.'); setRen(null);};
  const del=c=>{ if(!window.confirm('Delete the category “'+c+'”?'))return; const r=api.del(c); if(r.error) window.alert(r.error); else C.toast('Category deleted.'); };
  return div(null,
    div({className:'card'},
      div({className:'card-title'},'Category of Expenses'),
      div({className:'card-sub'},isProj?'These categories appear in the Category of expense dropdown for every project’s expenses and journal entries, in the order shown.':'These categories appear in the Category dropdown and in the Summary of Expenses, in the order shown.'),
      h('form',{className:'toolbar',style:{marginTop:12},onSubmit:add,noValidate:true},
        F('New category',input({value:name,onChange:e=>setName(e.target.value),placeholder:isProj?'e.g. Safety Gear':'e.g. Office Rental','aria-label':'New category name'}),{minWidth:260}),
        btn({type:'submit',className:'btn primary'},'+ Add Category')),
      err&&div({className:'err'},err)),
    div({className:'card mt'},
      div({className:'table-wrap'},table({className:'jt',style:{minWidth:560}},
        thead(null,tr(null,th(null,'#'),th(null,'Category'),th({className:'num'},'Entries'),th(null,'Order'),th(null,'Edit'),th(null,'Delete'))),
        tbody(null,api.cats.map((c,i)=>{const n=api.usage(c); return tr({key:c},
          td(null,String(i+1)),td({className:'b'},c),td({className:'num'},String(n)),
          td(null,btn({className:'btn ghost sm',disabled:i===0,'aria-label':'Move '+c+' up',onClick:()=>api.move(c,-1)},'▲'),' ',btn({className:'btn ghost sm',disabled:i===api.cats.length-1,'aria-label':'Move '+c+' down',onClick:()=>api.move(c,1)},'▼')),
          td(null,btn({className:'btn ghost sm',onClick:()=>{setRen(c);setRv(c);setRerr('');}},'Edit')),
          td(null,btn({className:'btn danger sm',disabled:n>0,title:n>0?'In use by '+n+' entries — cannot delete':'Delete category',onClick:()=>del(c)},'Delete')));})))),
      div({className:'xl-hint'},isProj?'Renaming a category updates every project expense and journal entry that uses it. A category that is in use cannot be deleted.':'Renaming a category updates every record, weekly sheet and journal entry that uses it. A category that is in use cannot be deleted.')),
    ren&&h(Modal,{title:'Edit Category',onClose:()=>setRen(null)},
      h('form',{onSubmit:doRename,noValidate:true},F('Category name',input({value:rv,onChange:e=>setRv(e.target.value),autoFocus:true,'aria-label':'Category name'})),
        rerr&&div({className:'err'},rerr),
        div({className:'form-actions'},btn({type:'submit',className:'btn primary'},'Save'),btn({type:'button',className:'btn ghost',onClick:()=>setRen(null)},'Cancel')))));
}

function RecordsHub({sub,setSub,week,setWeek}){
  const seg=[['daily','Daily Records'],['submission','Submission of Expenses'],['categories','Categories']];
  return div(null,
    div({className:'toolbar noprint',style:{marginBottom:12}},seg.map(s=>btn({key:s[0],className:'btn sm '+(sub===s[0]?'primary':'ghost'),onClick:()=>{setSub(s[0]);setWeek(null);}},s[1]))),
    sub==='daily'?h(RecordsTab):sub==='categories'?h(CategoriesManager,{scope:'general'}):
    (week?h(WeekSheetView,{key:week,id:week,crumbs:[['Records of Expenses',null],['Submission of Expenses',()=>setWeek(null)]],onBack:()=>setWeek(null)}):h(SubmissionList,{onView:setWeek})));
}

/* ------------------------------ JOURNAL ENTRIES (General Financial) ------------------------------ */
const SEED_JENTRIES = () => [
  {id:uid(),date:addDays(TODAY,-1),budget:150000,spent:10000,category:'Materials',remarks:'Office renovation',rows:[
    {id:uid(),account:'Materials Expense',type:'Dr',lf:'1',debit:10000,credit:0,desc:'Purchase of materials for office renovation'},
    {id:uid(),account:'Cash',type:'Cr',lf:'2',debit:0,credit:10000,desc:''}]},
  {id:uid(),date:addDays(TODAY,-3),budget:80000,spent:6435,category:'Auto: Gas & Oil',remarks:'',rows:[]},
  {id:uid(),date:addDays(TODAY,-6),budget:200000,spent:18420,category:'Utilities Expense',remarks:'Electricity – main office',rows:[
    {id:uid(),account:'Utilities Expense',type:'Dr',lf:'1',debit:18420,credit:0,desc:'Electricity bill – main office'},
    {id:uid(),account:'Cash',type:'Cr',lf:'2',debit:0,credit:18420,desc:''}]},
];
const jDebit = rows => round2(sum(rows,r=>r.debit));
const jCredit = rows => round2(sum(rows,r=>r.credit));
const jPct = (spent,budget) => budget>0 ? Math.round(spent/budget*1000)/10 : 0;

function JournalEntryForm({initial,onSave,onCancel,scope}){
  const [v,setV]=useState(initial?{date:initial.date,category:initial.category,budget:String(initial.budget),spent:String(initial.spent),remarks:initial.remarks||''}:{date:TODAY,category:(scope==='project'?CAT_PROJECT:CAT_GENERAL)[0],budget:'',spent:'',remarks:''});
  const [err,setErr]=useState('');
  const set=k=>e=>setV(x=>({...x,[k]:e.target.value}));
  const go=e=>{
    e.preventDefault();
    const b=parseFloat(v.budget), sp=parseFloat(v.spent);
    if(!v.date){setErr('Date is required.');return;}
    if(!(b>0)){setErr('Enter a daily budget greater than zero.');return;}
    if(!(sp>=0)){setErr('Enter the amount spent (0 or more).');return;}
    onSave({date:v.date,category:v.category,budget:round2(b),spent:round2(sp),remarks:v.remarks.trim()});
  };
  return h('form',{onSubmit:go,noValidate:true},
    div({className:'fgrid'},
      F('Date',input({type:'date',value:v.date,onChange:set('date'),'aria-label':'Date'})),
      F('Category',h(CatSelect,{scope,value:v.category,onChange:c=>setV(x=>({...x,category:c})),aria:'Category'})),
      F('Daily budget (₱)',input({type:'number',step:'0.01',min:'0',placeholder:'0.00',value:v.budget,onChange:set('budget'),'aria-label':'Daily budget'})),
      F('Amount spent (₱)',input({type:'number',step:'0.01',min:'0',placeholder:'0.00',value:v.spent,onChange:set('spent'),'aria-label':'Amount spent'})),
      F('Remarks',input({type:'text',placeholder:'Optional note',value:v.remarks,onChange:set('remarks'),'aria-label':'Remarks'}))),
    err&&div({className:'err'},err),
    div({className:'form-actions'},btn({type:'submit',className:'btn primary'},initial?'Save changes':'+ Add Entry'),btn({type:'button',className:'btn ghost',onClick:onCancel},'Cancel')));
}

function JournalEntriesTab({project}){
  const C=useContext(Ctx), scope=project?'project':'general', catList=project?CAT_PROJECT:CAT_GENERAL;
  const mine=C.jentries.filter(e=>(e.project||'')===(project?project.code:''));
  const thisYear=TODAY.slice(0,4);
  const [openId,setOpenId]=useState(null), [modal,setModal]=useState(null);
  const [fy,setFy]=useState(thisYear), [fc,setFc]=useState('all'), [ap,setAp]=useState({y:thisYear,c:'all'});
  if(openId) return h(JournalSheet,{key:openId,id:openId,project,onBack:()=>setOpenId(null),onSelect:setOpenId});
  const years=[...new Set([thisYear,...mine.map(e=>e.date.slice(0,4))])].sort().reverse();
  const rows=mine.filter(e=>e.date.slice(0,4)===ap.y&&(ap.c==='all'||e.category===ap.c)).sort((a,b)=>b.date.localeCompare(a.date));
  const tb=round2(sum(rows,r=>r.budget)), ts=round2(sum(rows,r=>r.spent));
  const del=e=>{ if(window.confirm('Delete this journal entry and its balance sheet rows?')){C.setJEntries(a=>a.filter(x=>x.id!==e.id));C.toast('Journal entry deleted.');} };
  return div(null,
    div({className:'card'},
      div({className:'card-head'},
        div(null,div({className:'card-title'},'Journal Entries'),div({className:'card-sub'},'Expense entries — click “Open” to go straight to an entry’s balance sheet')),
        btn({className:'btn primary',onClick:()=>setModal({mode:'add'})},'+ Add Entry')),
      div({className:'toolbar noprint',style:{margin:'14px 0 4px'}},
        F('Filter by year',select({value:fy,onChange:e=>setFy(e.target.value),'aria-label':'Filter by year'},years.map(y=>option({key:y,value:y},y)))),
        F('Filter by category',select({value:fc,onChange:e=>setFc(e.target.value),'aria-label':'Filter by category'},option({value:'all'},'All Categories'),catList.map(c=>option({key:c,value:c},c)))),
        btn({className:'btn orange',onClick:()=>setAp({y:fy,c:fc})},'Apply')),
      div({className:'table-wrap'},table({className:'jt',style:{minWidth:860}},
        thead(null,tr(null,th(null,'Date'),th(null,'Category'),th({className:'num'},'Daily Budget'),th({className:'num'},'Amount Spent'),th({className:'num'},'% Spent'),th(null,'Remarks'),th(null,'Balance Sheet'),th({className:'noprint'},'Update'),th({className:'noprint'},'Delete'))),
        tbody(null,rows.length?rows.map(e=>{const pc=jPct(e.spent,e.budget);return tr({key:e.id},
          td({className:'b'},nice(e.date)),td(null,e.category),td({className:'num'},peso(e.budget)),td({className:'num'},peso(e.spent)),
          td({className:'num'},span({className:'pct'+(pc>100?' over':'')},pc.toFixed(1)+'%')),td(null,e.remarks||'—'),
          td(null,btn({className:'btn primary sm',onClick:()=>setOpenId(e.id),'aria-label':'Open balance sheet for '+nice(e.date)},'☰ Open'+(e.rows.length?' ('+e.rows.length+')':''))),
          td({className:'noprint'},btn({className:'btn ghost sm',onClick:()=>setModal({mode:'edit',entry:e})},'Update')),
          td({className:'noprint'},btn({className:'btn danger sm',onClick:()=>del(e)},'Delete')));}):
          tr(null,td({colSpan:9,className:'empty'},mine.length?'No journal entries for this filter.':'No journal entries yet. Click “+ Add Entry” to create the first one.'))))),
      div({className:'listfoot'},span(null,'Showing '+rows.length+(rows.length===1?' entry':' entries')),
        span(null,h('b',null,'Total Budget: '),peso(tb),'  |  ',h('b',null,'Total Spent: '),peso(ts),'  |  ',h('b',null,'Overall: '),jPct(ts,tb).toFixed(1)+'%'))),
    modal&&h(Modal,{title:modal.mode==='add'?'Add Journal Entry':'Update Journal Entry',onClose:()=>setModal(null)},
      h(JournalEntryForm,{scope,initial:modal.entry,onCancel:()=>setModal(null),onSave:v=>{
        if(modal.mode==='add'){const id=uid();C.setJEntries(a=>[{id,...v,rows:[],...(project?{project:project.code}:{})},...a]);C.toast('Journal entry added.');setModal(null);setAp({y:v.date.slice(0,4),c:'all'});setFy(v.date.slice(0,4));setFc('all');}
        else{C.setJEntries(a=>a.map(x=>x.id===modal.entry.id?{...x,...v}:x));C.toast('Journal entry updated.');setModal(null);}
      }})));
}

function JournalSheet({id,project,onBack,onSelect}){
  const C=useContext(Ctx);
  const entry=C.jentries.find(e=>e.id===id);
  const blank={account:'',type:'Dr',lf:'',debit:'',credit:'',desc:''};
  const [draft,setDraft]=useState([]), [f,setF]=useState(blank), [err,setErr]=useState(''), [editRow,setEditRow]=useState(null);
  if(!entry) return div({className:'card'},'This entry no longer exists. ',btn({className:'btn ghost sm',onClick:onBack},'◀ Back to Journal Entries'));
  const upd=fn=>C.setJEntries(a=>a.map(e=>e.id===id?fn(e):e));
  const setK=k=>e=>setF(x=>({...x,[k]:e.target.value}));
  const setType=t=>setF(x=>({...x,type:t,debit:t==='Dr'?x.debit:'',credit:t==='Cr'?x.credit:''}));
  const addDraft=e=>{
    e.preventDefault();
    const amt=round2(parseFloat(f.type==='Dr'?f.debit:f.credit));
    if(!f.account.trim()){setErr('Enter a title account.');return;}
    if(!(amt>0)){setErr('Enter an amount greater than zero in the '+(f.type==='Dr'?'Debit':'Credit')+' field.');return;}
    setErr('');
    setDraft(d=>[...d,{id:uid(),account:f.account.trim(),type:f.type,lf:f.lf.trim(),debit:f.type==='Dr'?amt:0,credit:f.type==='Cr'?amt:0,desc:f.desc.trim()}]);
    setF({...blank,type:f.type==='Dr'?'Cr':'Dr'});
  };
  const dd=jDebit(draft), dc=jCredit(draft);
  const commit=()=>{
    if(!draft.length) return;
    if(dd!==dc){setErr('The draft is not balanced — total debit must equal total credit (difference '+peso(Math.abs(dd-dc))+').');return;}
    upd(e=>({...e,rows:[...e.rows,...draft]})); setDraft([]); setErr(''); C.toast('Draft committed to the journal.');
  };
  const td_=jDebit(entry.rows), tc_=jCredit(entry.rows), balanced=td_===tc_;
  const sorted=C.jentries.filter(e=>(e.project||'')===(entry.project||'')).sort((a,b)=>b.date.localeCompare(a.date));
  const pickEntry=e=>{ if(draft.length&&!window.confirm('You have an uncommitted draft. Switch entries and discard it?')) return; onSelect(e.target.value); };
  const delRow=r=>{ if(window.confirm('Remove this row from the journal?')){upd(e=>({...e,rows:e.rows.filter(x=>x.id!==r.id)}));C.toast('Row removed.');} };
  return div(null,
    div({className:'crumbs noprint'},project?project.name:'General Financial',span(null,'›'),h('button',{type:'button',onClick:onBack},'Journal Entries'),span(null,'›'),span({style:{color:'var(--text-mid)'}},'Balance Sheet')),
    div({className:'page-head'},div(null,div({className:'page-title'},'Balance Sheet'),div({className:'page-sub'},'Accounting journal — title accounts / debit & credit')),
      div({className:'toolbar noprint'},btn({className:'btn ghost',onClick:onBack},'◀ Journal Entries'),btn({className:'btn ghost',onClick:()=>window.print()},'🖨 Print'))),

    div({className:'card mt noprint'},
      F('Journal entry',select({value:id,onChange:pickEntry,'aria-label':'Journal entry'},sorted.map(e=>option({key:e.id,value:e.id},e.date+'  |  Budget: '+peso(e.budget)+'  |  '+(e.remarks||'No remarks')+' ('+e.rows.length+' rows)')))),
      div({className:'mini-kpis'},
        div({className:'mini-kpi'},div({className:'lbl'},'Date'),div({className:'val'},nice(entry.date))),
        div({className:'mini-kpi'},div({className:'lbl'},'Category'),div({className:'val',style:{fontSize:'.9rem'}},entry.category)),
        div({className:'mini-kpi'},div({className:'lbl'},'Daily budget'),div({className:'val'},peso(entry.budget))),
        div({className:'mini-kpi'},div({className:'lbl'},'Amount spent'),div({className:'val'},peso(entry.spent))),
        div({className:'mini-kpi'},div({className:'lbl'},'Remarks'),div({className:'val',style:{fontSize:'.9rem'}},entry.remarks||'—')),
        div({className:'mini-kpi'},div({className:'lbl'},'Saved rows'),div({className:'val'},String(entry.rows.length))))),

    div({className:'card mt noprint'},
      div({className:'card-head'},div(null,div({className:'card-title'},'Staging Area — Draft Rows'),div({className:'card-sub'},'Add title accounts here first, then commit them to the journal')),span({className:'step'},'Step 1 of 2 · Draft')),
      h('form',{className:'stage',onSubmit:addDraft,noValidate:true},
        div({className:'fgrid'},
          F('Title account (particulars)',input({value:f.account,onChange:setK('account'),placeholder:'e.g. Cash A/c, Capital A/c…','aria-label':'Title account'})),
          F('Type',div({className:'drcr',role:'group','aria-label':'Debit or credit'},
            h('button',{type:'button',className:f.type==='Dr'?'on':'',onClick:()=>setType('Dr')},'DR.'),
            h('button',{type:'button',className:f.type==='Cr'?'on cr':'',onClick:()=>setType('Cr')},'CR.'))),
          F('L.F.',input({value:f.lf,onChange:setK('lf'),placeholder:'e.g. 1','aria-label':'Ledger folio'})),
          F('Debit (₱)',input({type:'number',step:'0.01',min:'0',placeholder:'0.00',value:f.debit,onChange:setK('debit'),disabled:f.type!=='Dr','aria-label':'Debit'})),
          F('Credit (₱)',input({type:'number',step:'0.01',min:'0',placeholder:'0.00',value:f.credit,onChange:setK('credit'),disabled:f.type!=='Cr','aria-label':'Credit'})),
          F('Description (being…)',input({value:f.desc,onChange:setK('desc'),placeholder:'e.g. Being business started with cash','aria-label':'Description'}))),
        div({className:'form-actions'},btn({type:'submit',className:'btn primary'},'+ Add to Draft'))),
      div({className:'table-wrap'},table({className:'jt'},
        thead(null,tr(null,th(null,'Title Account'),th(null,'Dr./Cr.'),th(null,'L.F.'),th({className:'num'},'Debit (₱)'),th({className:'num'},'Credit (₱)'),th(null,'Description'),th(null,'Remove'))),
        tbody(null,draft.length?draft.map(r=>tr({key:r.id},td({className:'b'},r.account),td(null,r.type==='Dr'?'DR.':'CR.'),td(null,r.lf||'—'),
            td({className:'num'},r.debit?peso(r.debit):''),td({className:'num'},r.credit?peso(r.credit):''),td(null,r.desc||'—'),
            td(null,btn({className:'btn danger sm','aria-label':'Remove draft row',onClick:()=>setDraft(d=>d.filter(x=>x.id!==r.id))},'✕')))):
          tr(null,td({colSpan:7,className:'empty'},'No draft rows yet. Fill in the form above and click “+ Add to Draft”.'))))),
      err&&div({className:'err'},err),
      div({className:'stage-foot'},
        span(null,h('b',null,'Draft: '),draft.length+(draft.length===1?' row':' rows')+'  |  Debit: '+peso(dd)+'  |  Credit: '+peso(dc)),
        div({className:'toolbar'},
          btn({className:'btn danger',disabled:!draft.length,onClick:()=>{setDraft([]);setErr('');}},'✕ Clear Draft'),
          btn({className:'btn primary',disabled:!draft.length,onClick:commit},'✓ Commit to Journal →')))),

    div({className:'card mt'},
      div({className:'card-head noprint'},div({className:'card-title'},'Journal'),span({className:'step g'},'Step 2 of 2 · Journal')),
      div({className:'doc-head',style:{marginTop:10}},div({className:'dt',style:{textTransform:'uppercase',letterSpacing:'1px'}},'In the journal of'),div({className:'co'},'Delden Construction Corp.'),div({className:'dt'},'Date: '+nice(entry.date)+' · FY '+entry.date.slice(0,4))),
      div({className:'table-wrap'},table({className:'jt'},
        thead(null,tr(null,th(null,'Particulars'),th(null,'L.F.'),th({className:'num'},'Debit (₱)'),th({className:'num'},'Credit (₱)'),th({className:'noprint'},'Actions'))),
        tbody(null,entry.rows.length?entry.rows.map(r=>tr({key:r.id,className:r.type==='Cr'?'cr':''},
            td({className:'part'},r.type==='Dr'?[h('span',{key:'a',className:'proj-name'},r.account),h('span',{key:'b',className:'dr-lbl'},'Dr.')]:h('span',{className:'proj-name'},'To '+r.account+' A/c'),
              r.desc&&div({className:'desc'},'(Being '+r.desc.replace(/^being\s+/i,'').replace(/^./,c=>c.toLowerCase())+')')),
            td(null,r.lf||'—'),td({className:'num'},r.debit?peso(r.debit):''),td({className:'num'},r.credit?peso(r.credit):''),
            td({className:'act noprint'},btn({className:'btn ghost sm','aria-label':'Edit row',onClick:()=>setEditRow(r)},'✎'),btn({className:'btn danger sm','aria-label':'Delete row',onClick:()=>delRow(r)},'✕')))):
          tr(null,td({colSpan:5,className:'empty'},'Nothing committed yet — add rows in the staging area above.'))),
        tfoot(null,tr(null,td({colSpan:2},'Totals'),td({className:'num'},peso(td_)),td({className:'num'},peso(tc_)),td({className:'noprint'},''))))),
      entry.rows.length>0&&div({className:'note '+(balanced?'ok':'bad')},balanced?'✓ Balanced — debit equals credit, the entry is balanced.':'Unbalanced — debit and credit differ by '+peso(Math.abs(td_-tc_))+'. Edit or add rows to fix it.'),
      div({className:'listfoot'},span(null,entry.rows.length+(entry.rows.length===1?' row':' rows')),span(null,'Total Debit: '+peso(td_)+'  |  Total Credit: '+peso(tc_)))),

    editRow&&h(JournalRowModal,{row:editRow,onClose:()=>setEditRow(null),onSave:r=>{upd(e=>({...e,rows:e.rows.map(x=>x.id===r.id?r:x)}));setEditRow(null);C.toast('Row updated.');}}));
}

function JournalRowModal({row,onClose,onSave}){
  const [v,setV]=useState({account:row.account,type:row.type,lf:row.lf||'',amount:String(row.type==='Dr'?row.debit:row.credit),desc:row.desc||''});
  const [err,setErr]=useState('');
  const set=k=>e=>setV(x=>({...x,[k]:e.target.value}));
  const go=e=>{
    e.preventDefault();
    const amt=round2(parseFloat(v.amount));
    if(!v.account.trim()){setErr('Enter a title account.');return;}
    if(!(amt>0)){setErr('Enter an amount greater than zero.');return;}
    onSave({...row,account:v.account.trim(),type:v.type,lf:v.lf.trim(),debit:v.type==='Dr'?amt:0,credit:v.type==='Cr'?amt:0,desc:v.desc.trim()});
  };
  return h(Modal,{title:'Edit Journal Row',onClose},
    h('form',{onSubmit:go,noValidate:true},
      div({className:'fgrid'},
        F('Title account',input({value:v.account,onChange:set('account'),'aria-label':'Title account'})),
        F('Type',select({value:v.type,onChange:set('type'),'aria-label':'Type'},option({value:'Dr'},'Debit (Dr.)'),option({value:'Cr'},'Credit (Cr.)'))),
        F('L.F.',input({value:v.lf,onChange:set('lf'),'aria-label':'Ledger folio'})),
        F('Amount (₱)',input({type:'number',step:'0.01',min:'0',value:v.amount,onChange:set('amount'),'aria-label':'Amount'})),
        F('Description (being…)',input({value:v.desc,onChange:set('desc'),'aria-label':'Description'}))),
      err&&div({className:'err'},err),
      div({className:'form-actions'},btn({type:'submit',className:'btn primary'},'Save changes'),btn({type:'button',className:'btn ghost',onClick:onClose},'Cancel'))));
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
        tfoot(null,tr(null,td({colSpan:4},'Totals'),td({className:'num'},peso(sum(data,d=>d.gross))),td({className:'num'},peso(sum(data,d=>d.dt))),td({className:'num'},peso(sum(data,d=>d.net))),td({className:'noprint'},''))))),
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
        thead(null,tr(null,th(null,'Project'),th(null,'Status'),th(null,'Progress'),th({className:'num'},'Total Budget'),th(null,'Remaining Budget'),th(null,'Journal Entries'),th(null,''))),
        tbody(null,st.map(({pr,spent,remaining,remPct})=>{
          const jn=C.jentries.filter(e=>e.project===pr.code).length;
          return tr({key:pr.code},
            td(null,div({className:'proj-name'},pr.name),div({className:'proj-loc'},pr.code+' · '+pr.loc)),
            td(null,Badge(pr.status)),
            td({className:'barcell'},div({className:'bar'},div(null,null),h('i',{style:{width:pr.prog+'%',background:'#2A6B2F'}})),div({className:'bl'},span(null,'Progress'),b2(pr.prog+'%'))),
            td({className:'num'},peso0(pr.budget),div({className:'proj-loc'},'Spent '+peso0(spent))),
            td({className:'barcell'},div({className:'bar'},h('i',{style:{width:remPct+'%',background:remColor(remPct)}})),div({className:'bl'},b2(remPct+'% left'),span(null,peso0(remaining)))),
            td(null,jn+(jn===1?' entry':' entries')),
            td({className:'act'},btn({className:'btn primary sm',onClick:()=>C.openProject(pr.code,'records')},'Open Financial Records →')));
        }))))));
}
const b2 = t => h('b',{style:{color:'var(--text)'}},t);

function ProjectRecords({project}){
  const C=useContext(Ctx);
  const [tab,setTab]=useState('expenses'), [edit,setEdit]=useState(null), [week,setWeek]=useState(null);
  const code=project.code;
  const st=projStats(project,C.expenses);
  const rows=C.expenses.filter(e=>e.project===code).sort((x,y)=>y.date.localeCompare(x.date));
  const jcount=C.jentries.filter(e=>e.project===code).length;
  const addExp=v=>{
    const id=uid(), jid=uid();
    C.setExpenses(x=>[{id,jid,project:code,...v},...x]);
    C.setJournal(j=>[{id:jid,project:code,date:v.date,desc:v.category+(v.remarks?' – '+v.remarks:''),debit:expAcct(v.category),credit:'Cash',amount:v.cost,auto:true,expId:id},...j]);
    C.toast('Expense added.');
  };
  const updExp=(r,v)=>{
    C.setExpenses(x=>x.map(e=>e.id===r.id?{...e,...v}:e));
    C.setJournal(j=>j.map(y=>y.id===r.jid?{...y,date:v.date,desc:v.category+(v.remarks?' – '+v.remarks:''),debit:expAcct(v.category),amount:v.cost}:y));
    setEdit(null); C.toast('Expense updated.');
  };
  const delExp=r=>{ if(!window.confirm('Delete this expense?'))return; C.setExpenses(x=>x.filter(e=>e.id!==r.id)); C.setJournal(j=>j.filter(y=>y.id!==r.jid)); C.toast('Expense deleted.'); };
  return div(null,
    div({className:'page-head'},
      div(null,btn({className:'btn ghost sm noprint',onClick:C.closeProject},'← Back to projects'),
        div({className:'page-title',style:{marginTop:8}},project.name),div({className:'page-sub'},project.code+' · '+project.loc+' · ',Badge(project.status)))),
    div({className:'mini-kpis'+(tab==='expenses'?'':' noprint')},
      div({className:'mini-kpi'},div({className:'lbl'},'Total Budget'),div({className:'val'},peso0(project.budget))),
      div({className:'mini-kpi'},div({className:'lbl'},'Spent'),div({className:'val'},peso0(st.spent))),
      div({className:'mini-kpi'},div({className:'lbl'},'Remaining'),div({className:'val',style:{color:remColor(st.remPct)}},peso0(st.remaining)+' ('+st.remPct+'%)')),
      div({className:'mini-kpi'},div({className:'lbl'},'Project Progress'),div({className:'val'},project.prog+'%')),
      div({className:'mini-kpi'},div({className:'lbl'},'Journal Entries'),div({className:'val'},String(jcount)))),
    div({className:'tabs'},
      btn({className:'tab'+(tab==='expenses'?' active':''),onClick:()=>setTab('expenses')},'Summary of Expenses'),
      btn({className:'tab'+(tab==='journal'?' active':''),onClick:()=>setTab('journal')},'Journal Entries'),
      btn({className:'tab'+(tab==='submission'?' active':''),onClick:()=>{setTab('submission');setWeek(null);}},'Submission of Expenses'),
      btn({className:'tab'+(tab==='categories'?' active':''),onClick:()=>setTab('categories')},'Categories')),
    tab==='expenses'?div(null,
      div({className:'card'},div({className:'card-title'},'Add Project Expense'),div({style:{marginTop:10}},h(ExpenseForm,{cats:CAT_PROJECT,catScope:'project',submitLabel:'+ Add Expense',onSubmit:addExp}))),
      div({className:'card mt'},div({className:'card-title'},'Project Expenses'),h(ExpenseTable,{rows,empty:'No expenses recorded for this project.',onEdit:r=>setEdit(r),onDelete:delExp}))):
    tab==='journal'?h(JournalEntriesTab,{project}):
    tab==='submission'?(week?h(WeekSheetView,{key:week,id:week,crumbs:[[project.name,null],['Submission of Expenses',()=>setWeek(null)]],onBack:()=>setWeek(null)}):h(SubmissionList,{project,onView:setWeek})):
    h(CategoriesManager,{scope:'project'}),
    edit&&h(Modal,{title:'Edit Project Expense',onClose:()=>setEdit(null)},
      h(ExpenseForm,{cats:CAT_PROJECT,catScope:'project',initial:edit,submitLabel:'Save changes',onCancel:()=>setEdit(null),onSubmit:v=>updExp(edit,v)})));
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
            lines.filter(l=>l.section===sec).length===0&&tr(null,td({colSpan:4,className:'empty',style:{padding:10}},'No lines'))))),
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
  const [page,setPage]=useState('dashboard'), [pv,setPv]=useState(null), [navOpen,setNavOpen]=useState(()=>window.innerWidth>760), [bell,setBell]=useState(false), [msg,setMsg]=useState('');
  const [tasks,setTasks]=useStored('ddc_acct_tasks',SEED_TASKS);
  const [requests,setRequests]=useStored('ddc_acct_requests',SEED_REQUESTS);
  const [forms]=useState(SEED_FORMS);
  const [expenses,setExpenses]=useStored('ddc_acct_expenses',()=>{
    const gen=[ ['Auto: Gas & Oil',4850,'Service vehicle fuel'],['Office Consumables',2380,'Printer paper and ink'],['Utilities Expense',18420,'Electricity – main office'],['Marketing Expenses',3600,'Site visit meals'],['Auto: Repair & Maintenance',7250,'Generator servicing'],['Miscellaneous',15000,'Retainer – legal'],['Travel Allowance',2200,'Engineer site travel'],['Representation',5400,'Client dinner'],['Donations',3000,'Barangay fiesta'],['Monthly Premiums',6800,'Insurance premium'],['Remittances',12500,'SSS / PhilHealth remittance'],['Materials',9600,'Office renovation materials'] ];
    const out=gen.map((g,k)=>({id:uid(),date:addDays(TODAY,-k),category:g[0],cost:g[1],description:g[2],remarks:''}));
    gen.slice(0,4).forEach((g,k)=>out.push({id:uid(),date:addDays(weekStart(TODAY),-(k+2)),category:g[0],cost:round2(g[1]*0.8),description:g[2],remarks:''}));
    return [...out,...SEED().expenses];
  });
  const [sheets,setSheets]=useStored('ddc_acct_sheets',()=>buildSheets(expenses));
  const [cats,setCats]=useStored('ddc_acct_cats',()=>[...DEFAULT_CATS]);
  CAT_GENERAL.splice(0,CAT_GENERAL.length,...cats);   /* keep the shared list in step with the saved categories */
  const [pcats,setPcats]=useStored('ddc_acct_pcats',()=>[...DEFAULT_PROJECT_CATS]);
  CAT_PROJECT.splice(0,CAT_PROJECT.length,...pcats);   /* same for the per-project categories */
  const [jentries,setJEntries]=useStored('ddc_acct_jentries',SEED_JENTRIES);
  const [journal,setJournal]=useStored('ddc_acct_journal',()=>SEED().journal);
  const [staged,setStaged]=useStored('ddc_acct_staged',{});
  const [committed,setCommitted]=useStored('ddc_acct_committed',()=>SEED().committed);
  const [deductions,setDeductions]=useStored('ddc_acct_deductions',{});
  const [notifs,setNotifs]=useStored('ddc_notifications',[]);
  const [editReqs,setEditReqs]=useStored('ddc_edit_requests',[]);
  const [scans,setScans]=useState({});

  /* ---- customizable categories: one list for General Financial, one for Per Project Financial ---- */
  const cleanName=raw=>String(raw||'').replace(/\s+/g,' ').trim();
  const nameErr=(list,n,self)=>!n?'Enter a category name.':n.length>40?'Keep the name to 40 characters or fewer.':list.some(c=>c!==self&&c.toLowerCase()===n.toLowerCase())?'That category already exists.':'';
  const moveIn=(set,c,d)=>set(a=>{ const i=a.indexOf(c), k=i+d; if(i<0||k<0||k>=a.length) return a; const b=[...a]; [b[i],b[k]]=[b[k],b[i]]; return b; });
  const inUse=(c,n)=>({error:'“'+c+'” is used by '+n+' entries and cannot be deleted. Rename it instead, or move those entries to another category first.'});
  const genUsage=c=>expenses.filter(e=>!e.project&&e.category===c).length+sum(sheets.filter(s=>!s.project),s=>s.rows.filter(r=>r.category===c).length)+jentries.filter(j=>!j.project&&j.category===c).length;
  const prjUsage=c=>expenses.filter(e=>e.project&&e.category===c).length+sum(sheets.filter(s=>s.project),s=>s.rows.filter(r=>r.category===c).length)+jentries.filter(j=>j.project&&j.category===c).length;
  const catApi={
    general:{cats,usage:genUsage,move:(c,d)=>moveIn(setCats,c,d),
      add:raw=>{ const n=cleanName(raw), er=nameErr(cats,n); if(er) return {error:er}; CAT_GENERAL.push(n); setCats(c=>[...c,n]); return {name:n}; },
      rename:(old,raw)=>{ const n=cleanName(raw), er=nameErr(cats,n,old); if(er) return {error:er}; if(n===old) return {name:n};
        setCats(a=>a.map(c=>c===old?n:c));
        setExpenses(a=>a.map(e=>!e.project&&e.category===old?{...e,category:n}:e));
        setSheets(a=>a.map(s=>s.project?s:{...s,rows:s.rows.map(r=>r.category===old?{...r,category:n}:r)}));
        setJEntries(a=>a.map(j=>!j.project&&j.category===old?{...j,category:n}:j));
        return {name:n}; },
      del:c=>{ const n=genUsage(c); if(n>0) return inUse(c,n); setCats(a=>a.filter(x=>x!==c)); return {ok:true}; }},
    project:{cats:pcats,usage:prjUsage,move:(c,d)=>moveIn(setPcats,c,d),
      add:raw=>{ const n=cleanName(raw), er=nameErr(pcats,n); if(er) return {error:er}; CAT_PROJECT.push(n); setPcats(c=>[...c,n]); return {name:n}; },
      rename:(old,raw)=>{ const n=cleanName(raw), er=nameErr(pcats,n,old); if(er) return {error:er}; if(n===old) return {name:n};
        setPcats(a=>a.map(c=>c===old?n:c));
        setExpenses(a=>a.map(e=>e.project&&e.category===old?{...e,category:n}:e));
        setSheets(a=>a.map(s=>!s.project?s:{...s,rows:s.rows.map(r=>r.category===old?{...r,category:n}:r)}));
        setJEntries(a=>a.map(j=>j.project&&j.category===old?{...j,category:n}:j));
        setJournal(a=>a.map(j=>j.debit===expAcct(old)?{...j,debit:expAcct(n),desc:j.desc.indexOf(old)===0?n+j.desc.slice(old.length):j.desc}:j));
        return {name:n}; },
      del:c=>{ const n=prjUsage(c); if(n>0) return inUse(c,n); setPcats(a=>a.filter(x=>x!==c)); return {ok:true}; }}
  };

  const toast=m=>{setMsg(m);clearTimeout(window.__tt);window.__tt=setTimeout(()=>setMsg(''),3400);};
  const notify=(title,message,project)=>setNotifs(n=>[{id:uid(),to:['admin','executive'],from:USER.name,fromRole:'accountant',title,message,project,createdAt:new Date().toISOString(),read:false},...n]);

  /* move records saved under the old category list onto the new one (runs once, idempotent) */
  useEffect(()=>{
    if(expenses.some(e=>!e.project&&(!CAT_GENERAL.includes(e.category)||e.description===undefined))) setExpenses(x=>x.map(migrateGeneral));
  },[]);


  const goTo=k=>{setPage(k);setPv(null);if(window.innerWidth<=760)setNavOpen(false);setBell(false);setAcct(false);window.scrollTo(0,0);};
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

  const ctx={tasks,setTasks,requests,setRequests,forms,expenses,setExpenses,sheets,setSheets,catApi,jentries,setJEntries,journal,setJournal,staged,setStaged,committed,deductions,setDeductions,
    notifs,editReqs,scans,setScans,toast,openProject,closeProject,commitSheet,requestEdit,reopenForEdit};

  const openTasks=tasks.filter(t=>t.date===TODAY&&!t.done).length, pendReq=requests.filter(r=>r.status==='Pending').length;
  const pendEdit=editReqs.filter(r=>r.status==='Pending'||r.status==='Approved').length;
  const badge=openTasks+pendReq;

  const ACC_GROUPS=[{name:'Overview',ic:'🏠',keys:['dashboard']},{name:'Financial',ic:'💳',keys:['general','payroll']},{name:'Projects',ic:'📁',keys:['projects','completed']}];
  const [grpOpen,setGrpOpen]=useState({Overview:true,Financial:true,Projects:true}), [acct,setAcct]=useState(false), [settings,setSettings]=useState(false);
  useEffect(()=>{
    const close=()=>setAcct(false), esc=e=>{ if(e.key==='Escape') setAcct(false); };
    document.addEventListener('click',close); document.addEventListener('keydown',esc);
    return ()=>{ document.removeEventListener('click',close); document.removeEventListener('keydown',esc); };
  },[]);
  const grp=ACC_GROUPS.find(g=>g.keys.includes(page)), curNav=NAV.find(n=>n.k===page);

  let content;
  if(pv){ const pr=PROJECTS.find(x=>x.code===pv.code); content=pv.sub==='balance'?h(BalanceSheetPage,{project:pr,completedMode:page==='completed'}):h(ProjectRecords,{project:pr}); }
  else content={dashboard:h(DashboardPage),general:h(GeneralPage),payroll:h(PayrollPage),projects:h(ProjectsPage),completed:h(CompletedPage)}[page];

  return h(Ctx.Provider,{value:ctx},
    div({style:{display:'flex',flexDirection:'column',minHeight:'100vh',width:'100%'}},
      div({className:'accent-stripe'}),
      h('nav',null,
        div({className:'nav-left'},btn({className:'hamburger',onClick:()=>setNavOpen(o=>!o),'aria-label':'Menu'},'☰'),
          div({className:'nav-brand'},h('img',{src:'DDC-LOGO.png',alt:'DDC',className:'nav-logo'}),div(null,'DDC Portal',h('small',null,'Accountant')))),
        div({className:'nav-right'},
          div({className:'bellwrap'},btn({className:'hicon','aria-label':'Notifications',onClick:()=>setBell(b=>!b)},'🔔',badge>0&&span({className:'badge'},String(badge))),
            bell&&div({className:'dropdown'},
              div({className:'dh'},'Alerts'),
              div({className:'nrow'},b2(String(openTasks)),' open task(s) today'),
              div({className:'nrow'},b2(String(pendReq)),' pending budget request(s)'),
              pendEdit>0&&div({className:'nrow'},b2(String(pendEdit)),' balance sheet edit request(s)'),
              div({className:'dh',style:{marginTop:10}},'Sent to Admin & Executive'),
              notifs.length?notifs.slice(0,5).map(n=>div({key:n.id,className:'nrow'},b2(n.title),div({className:'tm'},niceTime(n.createdAt)))):div({className:'nrow'},'Nothing sent yet.'))),
          div({className:'acct'+(acct?' open':''),onClick:e=>e.stopPropagation()},
            btn({className:'user-chip','aria-haspopup':'true','aria-expanded':acct,onClick:()=>{setAcct(a=>!a);setBell(false);}},
              div({className:'avatar'},initials(USER.name)),div({className:'user-info'},span({className:'user-name'},'Account'),span({className:'user-role'},USER.role==='admin'?'Admin (Accountant view)':'Accountant')),span({className:'caret'},'▾')),
            div({className:'acct-menu',role:'menu'},
              btn({className:'acct-item',role:'menuitem',onClick:()=>{setAcct(false);setSettings(true);}},'⚙️ Settings'),
              h('a',{className:'acct-item danger',role:'menuitem',href:'api/logout.php'},'🚪 Logout'))))),
      div({className:'shell'},
        navOpen&&div({className:'backdrop',onClick:()=>setNavOpen(false)}),
        h('aside',{className:'sidebar'+(navOpen?'':' collapsed')},
          ACC_GROUPS.map(g=>div({key:g.name,className:'role-group'+(grpOpen[g.name]?' open':'')},
            div({className:'role-header'+(grp===g?' active':''),onClick:()=>setGrpOpen(o=>({...o,[g.name]:!o[g.name]}))},span(null,g.ic),span({className:'role-label'},g.name),span({className:'role-chevron'},'▶')),
            div({className:'role-sub'},g.keys.map(k=>{const n=NAV.find(x=>x.k===k); return h('a',{key:k,className:'sub-item'+(page===k?' active':''),onClick:()=>goTo(k)},n.n);})))),
          div({className:'sidebar-footer'},'Building Today for a Stronger Tomorrow')),
        div({className:'mainwrap'},
          h('main',null,
            div({className:'breadcrumb noprint'},(grp?grp.name:'Home')+' › ',span(null,curNav?curNav.n:''),pv&&span({style:{color:'var(--muted)'}},' › '+pv.code)),
            content),
          h('footer',null,span(null,'Delden Construction Corporation | Accountant Dashboard'),span(null,'Building. Managing. Growing.')))),
      settings&&h(Modal,{title:'Settings',onClose:()=>setSettings(false),footer:btn({className:'btn ghost',onClick:()=>setSettings(false)},'Close')},
        div({className:'kv'},div(null,span(null,'Name'),USER.name),div(null,span(null,'Username'),USER.username||'—'),div(null,span(null,'Role'),USER.role==='admin'?'Admin (Accountant view)':'Accountant')),
        div({className:'card-sub'},'No account settings are available yet.')),
      msg&&div({className:'toast',role:'status'},msg)));
}

ReactDOM.createRoot(document.getElementById('root')).render(h(App));
</script>
</body>
</html>