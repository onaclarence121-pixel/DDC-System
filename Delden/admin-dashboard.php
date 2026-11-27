<?php
require __DIR__ . '/api/config.php';
ddc_require_role(['admin']);

/* ── Auth guard ─────────────────────────────────────────────────────────── */
$_SESSION['user'] = ['name' => $_SESSION['full_name'] ?? 'Admin', 'role' => $_SESSION['role']];
$user     = $_SESSION['user'];
$userName = htmlspecialchars($user['name']);
$userRole = htmlspecialchars(ucfirst($user['role']));
$self     = htmlspecialchars($_SERVER['PHP_SELF']);

/* ── Seed default data if first visit ───────────────────────────────────── */
if (!isset($_SESSION['ddc_projects'])) {
    $_SESSION['ddc_projects'] = [
        ['id'=>1,'code'=>'DDC-2025-001','name'=>'Delden Tower Phase 1','manager'=>'Juan dela Cruz','budget'=>12500000,'used'=>11000000,'startDate'=>'2025-01-10','endDate'=>'2025-06-30','status'=>'active','location'=>'Makati City','progress'=>88,'description'=>'Construction of Delden Tower first phase.'],
        ['id'=>2,'code'=>'DDC-2025-002','name'=>'Makati Office Renovation','manager'=>'Maria Santos','budget'=>4200000,'used'=>2604000,'startDate'=>'2025-02-01','endDate'=>'2025-08-31','status'=>'active','location'=>'Makati City','progress'=>62,'description'=>'Full renovation of the Makati office space.'],
        ['id'=>3,'code'=>'DDC-2024-009','name'=>'Warehouse B Extension','manager'=>'Ramon Reyes','budget'=>8750000,'used'=>8750000,'startDate'=>'2024-06-01','endDate'=>'2024-12-31','status'=>'closed','location'=>'Laguna','progress'=>100,'description'=>'Extension of Warehouse B by 2000 sqm.'],
        ['id'=>4,'code'=>'DDC-2025-003','name'=>'Southern Bridge Repair','manager'=>'Juan dela Cruz','budget'=>6000000,'used'=>2460000,'startDate'=>'2025-03-01','endDate'=>'2025-10-31','status'=>'pending','location'=>'Batangas','progress'=>41,'description'=>'Structural repair of the southern bridge.'],
    ];
    $_SESSION['ddc_next_proj_id'] = 5;
}
/* Expense data still feeds Admin Analytics (Expense Overview, Cashflow Forecast) */
if (!isset($_SESSION['ddc_expenses'])) {
    $_SESSION['ddc_expenses'] = [
        ['id'=>1,'projectCode'=>'DDC-2025-001','project'=>'DDC-2025-001 · Delden Tower Phase 1','date'=>'2025-03-01','description'=>'Portland Cement × 200','amount'=>42000,'category'=>'Materials','status'=>'Approved','notes'=>'Delivered on time','file'=>''],
        ['id'=>2,'projectCode'=>'DDC-2025-002','project'=>'DDC-2025-002 · Makati Office Renovation','date'=>'2025-02-28','description'=>'Electrician Labor (1 wk)','amount'=>18500,'category'=>'Labor','status'=>'Pending Review','notes'=>'','file'=>''],
        ['id'=>3,'projectCode'=>'DDC-2025-001','project'=>'DDC-2025-001 · Delden Tower Phase 1','date'=>'2025-02-27','description'=>'Crane Rental – 3 Days','amount'=>75000,'category'=>'Equipment','status'=>'Approved','notes'=>'Extended 1 day','file'=>''],
        ['id'=>4,'projectCode'=>'DDC-2025-003','project'=>'DDC-2025-003 · Southern Bridge Repair','date'=>'2025-02-25','description'=>'Site Office Supplies','amount'=>5200,'category'=>'Overhead','status'=>'Pending Review','notes'=>'','file'=>''],
    ];
    $_SESSION['ddc_next_exp_id'] = 5;
}
if (!isset($_SESSION['ddc_budget_requests'])) {
    $_SESSION['ddc_budget_requests'] = [
        ['no'=>'BR-2026-001','projectCode'=>'DDC-2025-001','project'=>'Delden Tower Phase 1','by'=>'Juan dela Cruz','category'=>'Materials','amount'=>2400000,'date'=>'2026-09-14','status'=>'Approved'],
        ['no'=>'BR-2026-002','projectCode'=>'DDC-2025-002','project'=>'Makati Office Renovation','by'=>'Maria Santos','category'=>'Labor','amount'=>850000,'date'=>'2026-09-18','status'=>'Under Review'],
        ['no'=>'BR-2026-003','projectCode'=>'DDC-2025-003','project'=>'Southern Bridge Repair','by'=>'Juan dela Cruz','category'=>'Equipment','amount'=>1750000,'date'=>'2026-09-22','status'=>'Pending'],
        ['no'=>'BR-2026-004','projectCode'=>'DDC-2025-001','project'=>'Delden Tower Phase 1','by'=>'Ramon Reyes','category'=>'Overhead','amount'=>320000,'date'=>'2026-09-25','status'=>'Approved'],
        ['no'=>'BR-2026-005','projectCode'=>'DDC-2025-002','project'=>'Makati Office Renovation','by'=>'Maria Santos','category'=>'Materials','amount'=>1200000,'date'=>'2026-10-01','status'=>'Pending'],
        ['no'=>'BR-2026-006','projectCode'=>'DDC-2025-003','project'=>'Southern Bridge Repair','by'=>'Carlo Mendoza','category'=>'Labor','amount'=>640000,'date'=>'2026-10-02','status'=>'Rejected'],
        ['no'=>'BR-2026-007','projectCode'=>'DDC-2025-001','project'=>'Delden Tower Phase 1','by'=>'Ana Reyes','category'=>'Equipment','amount'=>980000,'date'=>'2026-10-05','status'=>'Under Review'],
        ['no'=>'BR-2026-008','projectCode'=>'DDC-2025-002','project'=>'Makati Office Renovation','by'=>'Ramon Reyes','category'=>'Overhead','amount'=>150000,'date'=>'2026-10-07','status'=>'Pending'],
    ];
}

/* ── Handle POST actions (projects only) ─────────────────────────────────── */
$flash = '';
$flashType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    /* ── Save Project ── */
    if ($action === 'save_project') {
        $name    = trim($_POST['proj_name'] ?? '');
        $code    = trim($_POST['proj_code'] ?? '');
        $manager = trim($_POST['proj_manager'] ?? '');
        $budget  = floatval($_POST['proj_budget'] ?? 0);
        $start   = trim($_POST['proj_start'] ?? '');
        $end     = trim($_POST['proj_end'] ?? '');
        $status  = trim($_POST['proj_status'] ?? 'active');
        $loc     = trim($_POST['proj_location'] ?? '');
        $desc    = trim($_POST['proj_description'] ?? '');

        if (!$name || !$code) {
            $flash = '❌ Project Name and Code are required.';
            $flashType = 'error';
        } else {
            $dup = false;
            foreach ($_SESSION['ddc_projects'] as $p) {
                if ($p['code'] === $code) { $dup = true; break; }
            }
            if ($dup) {
                $flash = '❌ Project code already exists. Please use a unique code.';
                $flashType = 'error';
            } else {
                $newId = $_SESSION['ddc_next_proj_id']++;
                $_SESSION['ddc_projects'][] = [
                    'id'=>$newId,'code'=>$code,'name'=>$name,'manager'=>$manager,
                    'budget'=>$budget,'used'=>0,'startDate'=>$start,'endDate'=>$end,
                    'status'=>$status,'location'=>$loc,'progress'=>0,'description'=>$desc,
                ];

                /* ── Also persist to the project-list database via its API ── */
                $apiPayload = json_encode([
                    'code'        => $code,
                    'name'        => $name,
                    'manager'     => $manager,
                    'budget'      => $budget,
                    'used'        => 0,
                    'startDate'   => $start ?: null,
                    'endDate'     => $end   ?: null,
                    'status'      => $status,
                    'location'    => $loc,
                    'progress'    => 0,
                    'description' => $desc,
                ]);
                $apiUrl = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']==='on' ? 'https' : 'http')
                        . '://' . $_SERVER['HTTP_HOST']
                        . rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\') . '/project-list.php?api=projects';
                $ctx = stream_context_create([
                    'http' => [
                        'method'  => 'POST',
                        'header'  => "Content-Type: application/json\r\n",
                        'content' => $apiPayload,
                        'timeout' => 5,
                        'ignore_errors' => true,
                    ]
                ]);
                @file_get_contents($apiUrl, false, $ctx);

                $flash = "✅ Project \"$name\" created successfully!";
            }
        }
        header('Location: '.$_SERVER['PHP_SELF'].'?panel=project-setup&flash='.urlencode($flash).'&ft='.$flashType);
        exit;
    }

    /* ── Update Project ── */
    if ($action === 'update_project') {
        $id       = intval($_POST['edit_id'] ?? 0);
        $name     = trim($_POST['edit_name'] ?? '');
        $code     = trim($_POST['edit_code'] ?? '');
        $manager  = trim($_POST['edit_manager'] ?? '');
        $budget   = floatval($_POST['edit_budget'] ?? 0);
        $start    = trim($_POST['edit_start'] ?? '');
        $end      = trim($_POST['edit_end'] ?? '');
        $status   = trim($_POST['edit_status'] ?? 'active');
        $loc      = trim($_POST['edit_location'] ?? '');
        $desc     = trim($_POST['edit_description'] ?? '');
        $progress = intval($_POST['edit_progress'] ?? 0);

        foreach ($_SESSION['ddc_projects'] as &$p) {
            if ($p['id'] === $id) {
                $p['name']=$name; $p['code']=$code; $p['manager']=$manager;
                $p['budget']=$budget; $p['startDate']=$start; $p['endDate']=$end;
                $p['status']=$status; $p['location']=$loc; $p['description']=$desc;
                $p['progress']=min(100,max(0,$progress));
                break;
            }
        }
        unset($p);
        $flash = "✅ Project updated successfully.";
        header('Location: '.$_SERVER['PHP_SELF'].'?panel=project-setup&flash='.urlencode($flash).'&ft=success');
        exit;
    }

    /* ── Delete Project ── */
    if ($action === 'delete_project') {
        $id = intval($_POST['delete_id'] ?? 0);
        $code = '';
        foreach ($_SESSION['ddc_projects'] as $p) { if ($p['id']===$id) { $code=$p['code']; break; } }
        $_SESSION['ddc_projects'] = array_values(array_filter($_SESSION['ddc_projects'], fn($p)=>$p['id']!==$id));
        $_SESSION['ddc_expenses'] = array_values(array_filter($_SESSION['ddc_expenses'], fn($e)=>$e['projectCode']!==$code));
        $flash = "🗑️ Project deleted.";
        header('Location: '.$_SERVER['PHP_SELF'].'?panel=project-setup&flash='.urlencode($flash).'&ft=info');
        exit;
    }
}

/* ── Read flash from redirect ──────────────────────────────────────────── */
if (empty($flash) && !empty($_GET['flash'])) {
    $flash     = htmlspecialchars(urldecode($_GET['flash']));
    $flashType = in_array($_GET['ft'] ?? '', ['success','error','info'], true) ? $_GET['ft'] : 'success';
}

$validPanels = ['project-setup','budget-requests','payroll','punchcard','admin-analytics'];
$activePanel = in_array($_GET['panel'] ?? '', $validPanels, true) ? $_GET['panel'] : 'project-setup';

/* ── Helpers for templates ───────────────────────────────────────────────── */
$projects = $_SESSION['ddc_projects'];
$expenses = $_SESSION['ddc_expenses'];
$budgetReqs = $_SESSION['ddc_budget_requests'];

function fmtPeso($v) { return '₱ ' . number_format($v, 0); }
function fmtDate($d) {
    if (!$d || $d==='TBD') return '—';
    $dt = DateTime::createFromFormat('Y-m-d', $d);
    return $dt ? $dt->format('M j, Y') : $d;
}
function statusBadge($s) {
    $map = ['active'=>['status-active','Active'],'pending'=>['status-pending','Pending'],
            'closed'=>['status-closed','Closed'],'onhold'=>['status-onhold','On Hold'],
            'delayed'=>['status-delayed','Delayed'],'planning'=>['status-planning','Planning']];
    [$cls,$lbl] = $map[$s] ?? ['status-closed', ucfirst($s)];
    return "<span class='status-badge $cls'>$lbl</span>";
}
function brBadge($s) {
    $map = ['Approved'=>'ex-b-ok','Pending'=>'ex-b-wait','Under Review'=>'ex-b-review','Rejected'=>'ex-b-bad'];
    return "<span class='ex-badge ".($map[$s] ?? 'ex-b-wait')."'>".htmlspecialchars($s)."</span>";
}

/* Analytics computations */
$totalBudget  = array_sum(array_column($projects,'budget'));
$totalUsed    = array_sum(array_column($expenses,'amount'));

/* Budget request computations */
$brStatuses = ['Approved','Pending','Under Review','Rejected'];
$brCount = array_fill_keys($brStatuses, 0);
$brAmt   = array_fill_keys($brStatuses, 0);
foreach ($budgetReqs as $r) {
    if (isset($brCount[$r['status']])) { $brCount[$r['status']]++; $brAmt[$r['status']] += $r['amount']; }
}
$brTotalAmt   = array_sum(array_column($budgetReqs,'amount'));
$brTotalCount = count($budgetReqs);
$brApprovalRate = $brTotalCount ? round(($brCount['Approved'] / $brTotalCount) * 100) : 0;
$brAwaitCount = $brCount['Pending'] + $brCount['Under Review'];
$brAwaitAmt   = $brAmt['Pending'] + $brAmt['Under Review'];
$pendingCount = $brAwaitCount;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard – DDC Portal</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Source+Sans+3:wght@400;500;600&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<style>
:root{--yellow:#F5C200;--yellow-light:#FFF3B0;--orange:#E07B00;--green-dark:#1B4D1E;--green-mid:#2A6B2F;--green-light:#3D8C44;--green-pale:#E8F5E9;--card:#FFFFFF;--border:#C8DBC9;--border-dark:#9EBF9F;--text:#1A2E1C;--text-mid:#3D5E40;--muted:#6B8E6E;--input-bg:#F9FBF9;--shadow:rgba(0,0,0,0.18);--sidebar-w:260px;--red:#C62828;}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body{font-family:'Source Sans 3',sans-serif;min-height:100vh;display:flex;flex-direction:column;background:#f4f7f4;color:var(--text);overflow-x:hidden;}
nav{position:fixed;top:0;left:0;right:0;z-index:100;height:62px;display:flex;align-items:center;justify-content:space-between;padding:0 32px 0 24px;background:rgba(15,35,16,0.97);border-bottom:3px solid var(--yellow);box-shadow:0 2px 20px rgba(0,0,0,0.4);}
.nav-left{display:flex;align-items:center;gap:14px;}
.hamburger{background:none;border:none;color:rgba(255,255,255,0.7);font-size:1.4rem;cursor:pointer;padding:4px 8px;border-radius:4px;transition:color 0.2s;line-height:1;}
.hamburger:hover{color:var(--yellow);}
.nav-brand{display:flex;align-items:center;gap:10px;font-family:'Poppins',sans-serif;font-size:1.15rem;font-weight:700;color:var(--yellow);letter-spacing:2px;text-transform:uppercase;white-space:nowrap;}
.nav-brand small{display:block;font-size:.6rem;letter-spacing:2px;color:rgba(255,255,255,.6);font-weight:400;}
.nav-logo{width:36px;height:36px;border-radius:3px;object-fit:cover;border:2px solid var(--yellow);background:var(--green-dark);display:flex;align-items:center;justify-content:center;font-size:1.2rem;}
.nav-right{display:flex;align-items:center;gap:18px;}
.notif-btn{position:relative;background:none;border:none;color:rgba(255,255,255,0.75);font-size:1.3rem;cursor:pointer;padding:4px;transition:color 0.2s;}
.notif-btn:hover{color:var(--yellow);}
.notif-badge{position:absolute;top:0;right:0;width:16px;height:16px;background:var(--orange);color:#fff;border-radius:50%;font-size:0.6rem;font-weight:700;display:flex;align-items:center;justify-content:center;border:2px solid rgba(15,35,16,0.9);}
.user-chip{display:flex;align-items:center;gap:8px;cursor:pointer;padding:4px 10px 4px 4px;border-radius:24px;border:1.5px solid rgba(245,194,0,0.3);transition:background 0.2s;}
.user-chip:hover{background:rgba(245,194,0,0.1);}
.profile-avatar{width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,var(--green-mid),var(--green-light));border:2px solid var(--yellow);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.85rem;}
.user-info{display:flex;flex-direction:column;line-height:1.2;}
.user-name{font-size:0.8rem;font-weight:700;color:#fff;font-family:'Poppins',sans-serif;letter-spacing:0.5px;}
.user-role{font-size:0.6rem;color:rgba(245,194,0,0.75);letter-spacing:1px;text-transform:uppercase;}
.logout-btn{background:none;border:1.5px solid rgba(255,255,255,0.2);color:rgba(255,255,255,0.65);font-size:0.72rem;font-family:'Poppins',sans-serif;letter-spacing:1.5px;text-transform:uppercase;padding:5px 10px;border-radius:3px;cursor:pointer;text-decoration:none;transition:all 0.2s;display:flex;align-items:center;gap:5px;}
.logout-btn:hover{border-color:var(--yellow);color:var(--yellow);}
.accent-stripe{position:fixed;left:0;top:0;width:6px;height:100%;background:linear-gradient(to bottom,#F5C200,#2A6B2F,#F5C200);z-index:200;}
.shell{display:flex;margin-top:62px;min-height:calc(100vh - 62px - 48px);}
.sidebar{width:var(--sidebar-w);flex-shrink:0;background:linear-gradient(180deg,rgba(15,35,16,.97) 0%,rgba(27,77,30,.92) 42%,rgba(15,35,16,.55) 100%),url('sidemenu_bg.png') center bottom/cover no-repeat,#0f2310;border-right:1px solid rgba(245,194,0,0.15);display:flex;flex-direction:column;padding-top:8px;position:sticky;top:62px;height:calc(100vh - 62px);overflow-y:auto;transition:width 0.3s;}
.sidebar.collapsed{width:0;overflow:hidden;}
.role-group{margin-bottom:4px;}
.role-header{display:flex;align-items:center;gap:10px;padding:14px 20px 10px;cursor:pointer;user-select:none;transition:background 0.15s;border-left:3px solid transparent;}
.role-header:hover{background:rgba(255,255,255,0.05);}
.role-header.active{border-left-color:var(--yellow);background:rgba(245,194,0,0.08);}
.role-icon{font-size:1.1rem;flex-shrink:0;}
.role-label{font-family:'Poppins',sans-serif;font-size:0.85rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.9);flex:1;}
.role-chevron{font-size:0.65rem;color:rgba(255,255,255,0.4);transition:transform 0.25s;}
.role-group.open .role-chevron{transform:rotate(90deg);}
.role-sub{max-height:0;overflow:hidden;transition:max-height 0.4s ease;}
.role-group.open .role-sub{max-height:700px;}
.sub-item{display:flex;align-items:center;gap:10px;padding:9px 20px 9px 38px;font-size:0.82rem;font-weight:500;color:rgba(255,255,255,0.65);cursor:pointer;text-decoration:none;border-left:3px solid transparent;transition:background 0.15s,color 0.15s,border-color 0.15s;position:relative;}
.sub-item::before{content:'';position:absolute;left:22px;width:6px;height:6px;border-radius:50%;background:rgba(255,255,255,0.2);}
.sub-item:hover,.sub-item.active{background:rgba(255,255,255,0.07);color:#fff;border-left-color:var(--yellow);}
.sub-item.active::before,.sub-item:hover::before{background:var(--yellow);}
.sidebar-footer{margin-top:auto;padding:16px 20px;border-top:1px solid rgba(255,255,255,0.08);font-size:0.68rem;color:rgba(255,255,255,0.3);letter-spacing:1px;text-transform:uppercase;}
.main{flex:1;padding:32px 36px 48px;min-width:0;}
.breadcrumb{font-size:0.72rem;color:var(--muted);letter-spacing:1px;text-transform:uppercase;margin-bottom:18px;display:flex;align-items:center;gap:6px;}
.breadcrumb span{color:var(--yellow);}
.panel{display:none;animation:fadeIn 0.3s ease both;}
.panel.active{display:block;}
@keyframes fadeIn{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}
.welcome-banner{position:relative;border-radius:16px;overflow:hidden;padding:26px 28px;color:#fff;
  background:linear-gradient(90deg,rgba(10,38,14,.97) 0%,rgba(15,46,18,.93) 36%,rgba(15,46,18,.50) 68%,rgba(15,46,18,.12) 100%),url('pannel_bg.png') right 40%/72% auto no-repeat,#0F2E12}
.welcome-banner::after{content:'';position:absolute;right:-30px;bottom:-40px;width:230px;height:230px;
  background:radial-gradient(circle,rgba(245,194,0,.18),transparent 70%)}
.welcome-banner-row{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;position:relative;z-index:1}
.welcome-text{font-family:'Poppins',sans-serif;font-size:1.45rem;font-weight:700}
.welcome-sub{font-size:.82rem;color:#d8ead9;margin-top:4px}
.welcome-banner{border-radius:6px;border-top:5px solid var(--yellow);box-shadow:0 4px 20px var(--shadow)}
.welcome-time{background:rgba(255,255,255,.12);border-radius:10px;padding:8px 5px;font-size:.76rem;text-align:right;flex-shrink:0}
.panel-header{display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:28px;gap:16px;flex-wrap:wrap;}
.panel-title{font-family:'Poppins',sans-serif;font-size:1.4rem;font-weight:700;color:var(--green-dark);letter-spacing:2px;text-transform:uppercase;}
.panel-sub{font-size:0.75rem;color:var(--muted);letter-spacing:1px;text-transform:uppercase;margin-top:4px;}
.btn-primary{display:inline-flex;align-items:center;gap:8px;padding:10px 22px;background:linear-gradient(135deg,var(--green-dark),var(--green-mid));color:var(--yellow);border:1.5px solid rgba(245,194,0,0.35);border-radius:3px;font-family:'Poppins',sans-serif;font-size:0.82rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;cursor:pointer;text-decoration:none;transition:transform 0.15s,box-shadow 0.2s;box-shadow:0 4px 14px rgba(0,0,0,0.15);}
.btn-primary:hover{transform:translateY(-2px);box-shadow:0 8px 20px rgba(0,0,0,0.2);}
.btn-secondary{display:inline-flex;align-items:center;gap:6px;padding:9px 18px;background:none;color:var(--text-mid);border:1.5px solid var(--border-dark);border-radius:3px;font-family:'Poppins',sans-serif;font-size:0.78rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;cursor:pointer;transition:all 0.15s;}
.btn-secondary:hover{background:var(--green-pale);border-color:var(--green-mid);}
.btn-danger{background:linear-gradient(135deg,#7B0000,#E53935);border-color:rgba(229,57,53,0.4);color:#fff;}
.content-card{background:var(--card);border-radius:6px;border-top:5px solid var(--yellow);box-shadow:0 4px 20px var(--shadow);overflow:hidden;margin-bottom:24px;}
.content-card.card-orange{border-top-color:var(--orange);}
.content-card.card-blue{border-top-color:#1565C0;}
.content-card.card-green{border-top-color:var(--green-light);}
.content-card-header{background:linear-gradient(135deg,var(--green-dark),var(--green-mid));padding:18px 24px;display:flex;align-items:center;gap:12px;}
.card-orange .content-card-header{background:linear-gradient(135deg,#4E2000,var(--orange));}
.card-blue .content-card-header{background:linear-gradient(135deg,#0D3B6E,#1565C0);}
.card-green .content-card-header{background:linear-gradient(135deg,#163d19,var(--green-light));}
.content-card-icon{font-size:1.5rem;opacity:0.9;}
.content-card-title{font-family:'Poppins',sans-serif;font-size:1.05rem;font-weight:700;color:#fff;letter-spacing:1.5px;text-transform:uppercase;}
.content-card-sub{font-size:0.72rem;color:rgba(255,255,255,0.6);margin-top:2px;}
.content-card-body{padding:20px 24px;}
.form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;}
.form-row.full{grid-template-columns:1fr;}
.form-row.three{grid-template-columns:1fr 1fr 1fr;}
.field{display:flex;flex-direction:column;gap:5px;}
.field label{font-size:0.7rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--muted);}
.field input,.field select,.field textarea{padding:10px 12px;border:1.5px solid var(--border);border-radius:4px;font-family:'Source Sans 3',sans-serif;font-size:0.88rem;color:var(--text);background:var(--input-bg);transition:border-color 0.2s,box-shadow 0.2s;outline:none;width:100%;}
.field input:focus,.field select:focus,.field textarea:focus{border-color:var(--green-mid);box-shadow:0 0 0 3px rgba(42,107,47,0.12);}
.field textarea{resize:vertical;min-height:80px;}
.form-actions{display:flex;align-items:center;gap:12px;padding-top:8px;}
.table-wrap{overflow-x:auto;margin-top:8px;}
table{width:100%;border-collapse:collapse;font-size:0.85rem;}
thead tr{background:var(--green-pale);}
thead th{padding:10px 14px;text-align:left;font-size:0.68rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--text-mid);border-bottom:2px solid var(--border);}
tbody tr{border-bottom:1px solid var(--border);transition:background 0.12s;}
tbody tr:hover{background:#f6fbf6;}
tbody td{padding:10px 14px;color:var(--text);}
tfoot td{padding:12px 14px;font-weight:700;background:var(--green-pale);border-top:2px solid var(--border);}
.status-badge{display:inline-block;padding:3px 10px;border-radius:12px;font-size:0.68rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;}
.status-active{background:#E8F5E9;color:var(--green-mid);}
.status-pending{background:#FFF8E1;color:#F57F17;}
.status-closed{background:#FAFAFA;color:#757575;}
.status-onhold{background:#FFF3E0;color:#E65100;}
.status-delayed{background:#FFEBEE;color:#C62828;}
.status-planning{background:#E3F2FD;color:#1565C0;}
.chart-card{background:var(--card);border-radius:6px;box-shadow:0 4px 16px var(--shadow);padding:24px;margin-bottom:20px;}
.chart-title{font-family:'Poppins',sans-serif;font-size:0.9rem;font-weight:700;color:var(--text);letter-spacing:1.5px;text-transform:uppercase;margin-bottom:18px;display:flex;align-items:center;gap:10px;}
.chart-title::after{content:'';flex:1;height:1px;background:var(--border);}
.btn-export{margin-left:auto;display:inline-flex;align-items:center;gap:6px;padding:7px 16px;background:#fff;color:var(--text-mid);border:1.5px solid var(--border-dark);border-radius:4px;font-size:0.75rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;cursor:pointer;transition:all 0.15s;}
.btn-export:hover{background:var(--green-pale);border-color:var(--green-mid);}
/* Analytics sub-menu */
.aa-sidebar-group-label{font-size:0.5rem;font-weight:700;letter-spacing:2px;text-transform:uppercase;color:rgba(255,255,255,0.2);padding:8px 20px 2px 38px;}
.sub-badge{display:inline-flex;align-items:center;justify-content:center;background:rgba(245,194,0,0.2);color:var(--yellow);font-size:0.58rem;font-weight:700;font-family:'Poppins',sans-serif;padding:1px 6px;border-radius:10px;margin-left:4px;}
.aa-main{padding:28px 36px 40px;background:#fafcfa;}
.aa-section{display:none;}
.aa-section.active{display:block;animation:slideUpAa 0.25s cubic-bezier(0.22,1,0.36,1) both;}
@keyframes slideUpAa{from{opacity:0;transform:translateY(10px);}to{opacity:1;transform:translateY(0);}}
.aa-section-heading{display:flex;align-items:center;gap:12px;margin-bottom:20px;padding-bottom:14px;border-bottom:2px solid var(--border);}
.aa-section-heading-icon{font-size:1.4rem;}
.aa-section-title{font-family:'Poppins',sans-serif;font-size:1.05rem;font-weight:700;color:var(--green-dark);letter-spacing:2px;text-transform:uppercase;}
.aa-section-sub{font-size:0.71rem;color:var(--muted);margin-top:2px;}
.aa-panel-divider{height:2px;background:linear-gradient(to right,var(--yellow),transparent);margin-bottom:20px;border-radius:1px;opacity:0.35;}
/* Row action buttons */
.row-actions{display:flex;gap:6px;flex-wrap:wrap;}
.btn-row{padding:4px 10px;border-radius:3px;font-size:0.7rem;font-weight:700;letter-spacing:1px;text-transform:uppercase;cursor:pointer;border:1.5px solid;background:transparent;transition:all 0.15s;}
.btn-edit{border-color:var(--green-mid);color:var(--green-mid);}
.btn-edit:hover{background:var(--green-mid);color:#fff;}
.btn-del{border-color:#E53935;color:#E53935;}
.btn-del:hover{background:#E53935;color:#fff;}
/* Modal */
.modal-overlay{display:none;position:fixed;inset:0;background:rgba(0,0,0,0.6);z-index:500;align-items:center;justify-content:center;padding:20px;}
.modal-overlay.open{display:flex;}
.modal{background:#fff;border-radius:8px;border-top:5px solid var(--yellow);box-shadow:0 20px 60px rgba(0,0,0,0.3);width:100%;max-width:580px;max-height:90vh;overflow-y:auto;animation:fadeIn 0.2s ease;}
.modal-header{background:linear-gradient(135deg,var(--green-dark),var(--green-mid));padding:16px 22px;display:flex;align-items:center;justify-content:space-between;}
.modal-title{font-family:'Poppins',sans-serif;font-size:1rem;font-weight:700;color:#fff;letter-spacing:1.5px;text-transform:uppercase;}
.modal-close{background:none;border:none;color:rgba(255,255,255,0.6);font-size:1.5rem;cursor:pointer;line-height:1;padding:0 4px;}
.modal-close:hover{color:#fff;}
.modal-body{padding:22px;}
.modal-actions{display:flex;gap:12px;justify-content:flex-end;padding:0 22px 18px;}
.modal.danger-modal{border-top-color:#E53935;}
.modal.danger-modal .modal-header{background:linear-gradient(135deg,#7B0000,#E53935);}
/* Flash */
.flash{padding:12px 20px;border-radius:5px;font-size:0.85rem;font-weight:600;margin-bottom:20px;display:flex;align-items:center;gap:10px;animation:fadeIn 0.3s ease;}
.flash.success{background:#E8F5E9;color:#1B5E20;border-left:4px solid #43A047;}
.flash.error{background:#FFEBEE;color:#B71C1C;border-left:4px solid #EF5350;}
.flash.info{background:#FFF8E1;color:#E65100;border-left:4px solid var(--orange);}
/* Progress bar */
.prog-wrap{min-width:100px;}
.prog-track{height:7px;background:#e0e0e0;border-radius:10px;overflow:hidden;margin-bottom:3px;}
.prog-fill{height:100%;border-radius:10px;background:linear-gradient(90deg,var(--green-mid),var(--green-light));}
.prog-fill.orange{background:linear-gradient(90deg,var(--orange),#FFB74D);}
.prog-fill.red{background:linear-gradient(90deg,#C62828,#EF5350);}
.prog-pct{font-size:0.7rem;color:var(--muted);font-weight:600;}
/* Notification panel */
.notif-panel{display:none;position:absolute;top:54px;right:20px;width:300px;background:#fff;border-radius:6px;box-shadow:0 8px 32px rgba(0,0,0,0.2);border-top:3px solid var(--orange);z-index:200;}
.notif-panel.open{display:block;}
.notif-header{padding:12px 16px;font-family:'Poppins',sans-serif;font-size:0.8rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--text-mid);border-bottom:1px solid var(--border);}
.notif-item{padding:10px 16px;font-size:0.8rem;border-bottom:1px solid var(--border);color:var(--text);}
.notif-item:last-child{border-bottom:none;}
.notif-time{font-size:0.68rem;color:var(--muted);margin-top:2px;}
footer{display:flex;align-items:center;justify-content:center;gap:10px;padding:14px;font-size:0.7rem;color:rgba(255,255,255,0.6);letter-spacing:1px;text-transform:uppercase;background:rgba(10,25,11,0.95);border-top:1px solid rgba(245,194,0,0.3);}
footer strong{color:var(--yellow);}


/* ── Account dropdown ── */
.acct{position:relative;}
.acct .user-chip{user-select:none;}
.acct-caret{font-size:.7rem;color:rgba(245,194,0,0.8);transition:transform .2s;margin-left:2px;}
.acct.open .acct-caret{transform:rotate(180deg);}
.acct.open .user-chip{background:rgba(245,194,0,0.12);}
.acct-menu{display:none;position:absolute;top:calc(100% + 10px);right:0;min-width:190px;background:#fff;border-radius:6px;box-shadow:0 8px 32px rgba(0,0,0,0.25);border-top:3px solid var(--yellow);z-index:300;overflow:hidden;}
.acct.open .acct-menu{display:block;}
.acct-item{display:flex;align-items:center;gap:10px;padding:12px 16px;font-family:'Poppins',sans-serif;font-size:.8rem;letter-spacing:1.2px;text-transform:uppercase;color:var(--text);text-decoration:none;cursor:pointer;border-bottom:1px solid var(--border);background:none;border-left:none;border-right:none;border-top:none;width:100%;text-align:left;}
.acct-item:last-child{border-bottom:none;}
.acct-item:hover{background:var(--green-pale);}
.acct-item.danger:hover{background:#FFEBEE;color:#B71C1C;}

/* ── Punchcard scanner ── */
.pc-grid-2{display:grid;grid-template-columns:minmax(280px,1fr) minmax(280px,1fr);gap:20px;}
.pc-cam{position:relative;background:#0c140d;border-radius:8px;overflow:hidden;aspect-ratio:3/4;max-height:480px;display:flex;align-items:center;justify-content:center;}
.pc-cam video,.pc-cam canvas{width:100%;height:100%;object-fit:contain;display:block;}
.pc-guide{position:absolute;inset:8% 24%;border:2px dashed rgba(245,194,0,.85);border-radius:6px;pointer-events:none;}
.pc-guide span{position:absolute;top:-22px;left:0;right:0;text-align:center;font-size:.68rem;color:var(--yellow);letter-spacing:1px;text-transform:uppercase;}
.pc-placeholder{position:absolute;color:rgba(255,255,255,.55);font-size:.82rem;text-align:center;padding:20px;}
.pc-btns{display:flex;gap:10px;flex-wrap:wrap;margin-top:12px;}
.pc-status{margin-top:10px;font-size:.78rem;color:var(--text-mid);min-height:1.2em;}
.pc-bar{height:6px;background:var(--border);border-radius:4px;overflow:hidden;margin-top:6px;display:none;}
.pc-bar i{display:block;height:100%;width:0;background:var(--green-light);transition:width .2s;}
.pc-fields{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:14px;}
.pc-fields label{display:block;font-size:.66rem;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:var(--muted);margin-bottom:4px;}
.pc-fields input,.pc-fields select{width:100%;padding:8px 10px;border:1.5px solid var(--border-dark);border-radius:4px;background:var(--input-bg);font-size:.85rem;font-family:inherit;}
.pc-table input{width:68px;padding:4px 6px;border:1px solid var(--border-dark);border-radius:3px;text-align:center;font-size:.8rem;font-family:inherit;background:#fff;}
.pc-table input.bad{border-color:#E53935;background:#FFEBEE;}
.pc-table td,.pc-table th{padding:4px 6px;text-align:center;}
.pc-table td.day{font-weight:700;color:var(--green-dark);}
.pc-table td.calc{font-size:.76rem;color:var(--text-mid);white-space:nowrap;}
@media(max-width:900px){.pc-grid-2{grid-template-columns:1fr;}}

/* ── Payroll ── */
.seg{display:inline-flex;border:1.5px solid var(--border-dark);border-radius:8px;overflow:hidden;background:#fff;}
.seg button{padding:9px 18px;border:none;background:none;font-family:'Poppins',sans-serif;font-size:0.8rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:var(--text-mid);cursor:pointer;transition:all .15s;}
.seg button+button{border-left:1.5px solid var(--border-dark);}
.seg button.active{background:var(--green-dark);color:var(--yellow);}
.mini-kpis{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:12px;margin-bottom:20px;}
.mini-kpi{background:#fff;border:1px solid var(--border);border-radius:10px;padding:12px 14px;}
.mini-kpi .lbl{font-size:.64rem;text-transform:uppercase;letter-spacing:.4px;color:var(--muted);font-weight:700;}
.mini-kpi .val{font-family:'Poppins',sans-serif;font-size:1.15rem;font-weight:700;color:var(--green-dark);margin-top:4px;}
.drop-zone{border:2px dashed var(--border-dark);border-radius:8px;padding:28px 20px;text-align:center;background:var(--input-bg);cursor:pointer;transition:border-color .2s,background .2s;}
.drop-zone:hover,.drop-zone.drag{border-color:var(--green-mid);background:var(--green-pale);}
.drop-zone .dz-ic{font-size:2.1rem;margin-bottom:6px;}
.drop-zone .dz-t{font-size:.86rem;color:var(--text-mid);}
.drop-zone .dz-t strong{color:var(--green-mid);}
.drop-zone .dz-s{font-size:.72rem;color:var(--muted);margin-top:4px;}
.import-bar{display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;margin-bottom:14px;}
.import-hint{font-size:.76rem;color:var(--muted);}
.import-msg{margin-top:14px;padding:12px 16px;border-radius:6px;font-size:.82rem;line-height:1.5;}
.import-msg.ok{background:#E8F5E9;color:#1B5E20;border-left:4px solid #43A047;}
.import-msg.err{background:#FFEBEE;color:#B71C1C;border-left:4px solid #EF5350;}
.import-msg ul{margin:6px 0 0 18px;font-size:.76rem;}
.import-actions{display:flex;gap:10px;margin-top:12px;}
.formula-note{font-size:.72rem;color:var(--muted);margin-top:12px;line-height:1.5;}
.num{text-align:right;font-variant-numeric:tabular-nums;}
th.num{text-align:right;}

/* ── Budget Request Overview (executives.html style) ── */
.ex-banner{position:relative;border-radius:16px;overflow:hidden;padding:26px 28px;color:#fff;
  background:linear-gradient(90deg,rgba(10,38,14,.97) 0%,rgba(15,46,18,.93) 36%,rgba(15,46,18,.50) 68%,rgba(15,46,18,.12) 100%),url('pannel_bg.png') right 40%/72% auto no-repeat,#0F2E12}
.ex-banner::after{content:'';position:absolute;right:-30px;bottom:-40px;width:230px;height:230px;
  background:radial-gradient(circle,rgba(245,194,0,.18),transparent 70%)}
.ex-banner-row{display:flex;align-items:flex-end;justify-content:space-between;gap:16px;flex-wrap:wrap;position:relative;z-index:1}
.ex-banner h1{font-family:'Poppins',sans-serif;font-size:1.45rem;font-weight:700}
.ex-banner p{font-size:.82rem;color:#d8ead9;margin-top:4px}
.ex-banner{border-radius:6px;border-top:5px solid var(--yellow);box-shadow:0 4px 20px var(--shadow)}
.ex-banner-date{background:rgba(255,255,255,.12);border-radius:10px;padding:8px 14px;font-size:.76rem;text-align:right;flex-shrink:0}
.ex-kpi-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-top:18px;}
.ex-kpi{background:#fff;border:1px solid var(--border);border-radius:14px;padding:16px;display:flex;gap:12px;align-items:flex-start;}
.ex-ic{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem;flex-shrink:0;}
.ex-label{font-size:.68rem;color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:.4px;}
.ex-value{font-family:'Poppins',sans-serif;font-size:1.2rem;font-weight:700;color:var(--text);margin-top:3px;}
.ex-delta{font-size:.7rem;color:var(--green-mid);font-weight:600;margin-top:3px;}
.ex-grid{display:grid;grid-template-columns:1.7fr 1fr;gap:14px;margin-top:16px;}
.ex-card{background:#fff;border:1px solid var(--border);border-radius:14px;padding:16px 18px;min-width:0;}
.ex-head{display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;}
.ex-title{font-family:'Poppins',sans-serif;font-size:.85rem;font-weight:700;color:var(--green-dark);text-transform:uppercase;letter-spacing:.4px;}
.ex-search{display:flex;align-items:center;gap:8px;background:var(--input-bg);border:1px solid var(--border);border-radius:10px;padding:6px 12px;font-size:.8rem;color:var(--muted);}
.ex-search input{border:none;outline:none;background:none;font-size:.8rem;width:150px;color:var(--text);}
.ex-chips{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;}
.ex-chips button{padding:5px 13px;border-radius:20px;border:1px solid var(--border);background:#fff;font-size:.7rem;font-weight:700;color:var(--muted);cursor:pointer;font-family:'Source Sans 3',sans-serif;}
.ex-chips button.active{background:var(--green-dark);color:var(--yellow);border-color:var(--green-dark);}
.ex-table-wrap{overflow-x:auto;}
.ex-table{width:100%;min-width:640px;border-collapse:collapse;margin-top:10px;font-size:.78rem;}
.ex-table th{text-align:left;color:var(--muted);font-size:.64rem;text-transform:uppercase;letter-spacing:.4px;padding:6px 8px;border-bottom:1.5px solid var(--border);background:none;}
.ex-table td{padding:9px 8px;border-bottom:1px solid #EEF3EE;color:var(--text-mid);vertical-align:middle;}
.ex-table tbody tr:hover{background:#F9FBF9;}
.ex-strong{font-weight:700;color:var(--text);}
.ex-sub{font-size:.68rem;color:var(--muted);}
.ex-badge{font-size:.63rem;font-weight:700;padding:3px 9px;border-radius:6px;white-space:nowrap;display:inline-block;}
.ex-b-ok{background:#E7F3E8;color:#2A6B2F;}
.ex-b-wait{background:#FFF6E0;color:#8a5a00;}
.ex-b-review{background:#E3F2FD;color:#1565C0;}
.ex-b-bad{background:#FFEBEE;color:#C62828;}
.ex-donut{position:relative;display:flex;justify-content:center;margin-top:10px;height:170px;}
.ex-donut canvas{max-height:170px;}
.ex-donut-center{position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);text-align:center;pointer-events:none;}
.ex-donut-center .pct{font-family:'Poppins',sans-serif;font-size:1.15rem;font-weight:700;color:var(--green-dark);}
.ex-donut-center .lbl{font-size:.6rem;color:var(--muted);}
.ex-dist{margin-top:12px;display:flex;flex-direction:column;gap:6px;}
.ex-dist-row{display:flex;align-items:center;justify-content:space-between;font-size:.75rem;color:var(--text-mid);}
.ex-dist-row .l{display:flex;align-items:center;gap:7px;}
.ex-dist-row i{width:8px;height:8px;border-radius:50%;display:inline-block;}
.ex-empty{text-align:center;padding:24px;color:var(--muted);font-size:.8rem;}

@media(max-width:1150px){.ex-grid{grid-template-columns:1fr;}.ex-kpi-grid{grid-template-columns:repeat(2,1fr);}}
@media(max-width:700px){.nav-brand small{display:none;}.sidebar{display:none;}.main{padding:20px 16px 40px;}.form-row,.form-row.three{grid-template-columns:1fr;}}
@media(max-width:520px){.ex-kpi-grid{grid-template-columns:1fr;}}
</style>
</head>
<body>
<div class="accent-stripe"></div>

<!-- NAVBAR -->
<nav>
  <div class="nav-left">
    <button class="hamburger" onclick="toggleSidebar()">☰</button>
    <div class="nav-brand">
      <img src="DDC-LOGO.png" alt="DDC" class="nav-logo">
      <div>DDC Portal<small>Admin</small></div>
    </div>
  </div>
  <div class="nav-right">
    <div style="position:relative;">
      <button class="notif-btn" onclick="toggleNotif(event)">
        🔔<span class="notif-badge"><?= $pendingCount ?></span>
      </button>
      <div class="notif-panel" id="notifPanel">
        <div class="notif-header">Budget Requests (<?= $pendingCount ?> awaiting)</div>
        <?php if ($pendingCount === 0): ?>
          <div class="notif-item" style="color:var(--muted);font-style:italic;">No pending notifications.</div>
        <?php else: ?>
          <?php foreach (array_filter($budgetReqs, fn($r)=>in_array($r['status'],['Pending','Under Review'],true)) as $pr): ?>
          <div class="notif-item">
            📝 <strong><?= htmlspecialchars($pr['no']) ?></strong> · <?= htmlspecialchars($pr['category']) ?><br>
            <?= htmlspecialchars($pr['projectCode']) ?> · <?= fmtPeso($pr['amount']) ?>
            <div class="notif-time"><?= htmlspecialchars($pr['status']) ?></div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
    <div class="acct" id="acct">
      <div class="user-chip" onclick="toggleAcct(event)" role="button" tabindex="0" aria-haspopup="true" aria-expanded="false" id="acctBtn" onkeydown="if(event.key==='Enter'||event.key===' '){toggleAcct(event);}">
        <div class="profile-avatar"><?= strtoupper(substr($userName,0,2)) ?></div>
        <div class="user-info">
          <span class="user-name">Account</span>
          <span class="user-role"><?= $userRole ?></span>
        </div>
        <span class="acct-caret">▾</span>
      </div>
      <div class="acct-menu" id="acctMenu" role="menu">
        <button type="button" class="acct-item" role="menuitem" onclick="openSettings()">⚙️ Settings</button>
        <a href="api/logout.php" class="acct-item danger" role="menuitem">🚪 Logout</a>
      </div>
    </div>
  </div>
</nav>

<!-- SHELL -->
<div class="shell">
  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="role-group open" id="group-admin">
      <div class="role-header <?= in_array($activePanel,['project-setup','budget-requests']) ? 'active' : '' ?>" onclick="toggleGroup('group-admin')">
        <span class="role-icon">🛡️</span>
        <span class="role-label">Admin</span>
        <span class="role-chevron">▶</span>
      </div>
      <div class="role-sub">
        <a class="sub-item <?= $activePanel==='project-setup'?'active':'' ?>" id="sb-project-setup" onclick="showPanel('project-setup',this)">📂 Project Set-Up</a>
        <a class="sub-item <?= $activePanel==='budget-requests'?'active':'' ?>" id="sb-budget-requests" onclick="showPanel('budget-requests',this)">📝 Budget Request Overview <?php if($brAwaitCount):?><span class="sub-badge"><?=$brAwaitCount?></span><?php endif;?></a>
      </div>
    </div>
    <div class="role-group <?= $activePanel==='admin-analytics' ? 'open' : '' ?>" id="group-analytics">
      <div class="role-header <?= $activePanel==='admin-analytics' ? 'active' : '' ?>" onclick="toggleGroup('group-analytics')">
        <span class="role-icon">📊</span>
        <span class="role-label" style="color:#90CAF9;">Admin Analytics</span>
        <span class="role-chevron">▶</span>
      </div>
      <div class="role-sub">
        <div class="aa-sidebar-group-label">Breakdown</div>
        <a class="sub-item aa-sub" onclick="showPanel('admin-analytics',this);showAaSection('category')" id="sb-aanav-category">🧱 Expense Overview</a>
        <a class="sub-item aa-sub" onclick="showPanel('admin-analytics',this);showAaSection('projects')" id="sb-aanav-projects">📋 Project Summary <?php $pc=count($projects);if($pc):?><span class="sub-badge"><?=$pc?></span><?php endif;?></a>
        <div class="aa-sidebar-group-label">Financial</div>
        <a class="sub-item aa-sub" onclick="showPanel('admin-analytics',this);showAaSection('pl')" id="sb-aanav-pl">📈 Cashflow Forecast</a>
      </div>
    </div>
    <div class="role-group <?= in_array($activePanel,['payroll','punchcard']) ? 'open' : '' ?>" id="group-payroll">
      <div class="role-header <?= in_array($activePanel,['payroll','punchcard']) ? 'active' : '' ?>" onclick="toggleGroup('group-payroll')">
        <span class="role-icon">💼</span>
        <span class="role-label">Payroll</span>
        <span class="role-chevron">▶</span>
      </div>
      <div class="role-sub">
        <a class="sub-item" id="sb-payroll-regular" onclick="showPanel('payroll',this);setPayrollType('regular')">👷 Regular Employee</a>
        <a class="sub-item" id="sb-payroll-contractual" onclick="showPanel('payroll',this);setPayrollType('contractual')">🧰 Contractual</a>
        <a class="sub-item <?= $activePanel==='punchcard'?'active':'' ?>" id="sb-payroll-punchcard" onclick="showPanel('punchcard',this)">📷 Punchcard Scanner</a>
      </div>
    </div>
    <div class="sidebar-footer">
      Logged in as <strong style="color:rgba(245,194,0,0.8)"><?= $userName ?></strong><br>
      Construction FMS · FY 2026 · <?= count($projects) ?> Projects
    </div>
  </aside>

  <!-- MAIN -->
  <main class="main">
    <div class="breadcrumb" id="breadcrumb">
      <?php if ($activePanel==='admin-analytics'): ?>
        Admin Analytics &rsaquo; <span>Analytics</span>
      <?php elseif ($activePanel==='punchcard'): ?>
        Payroll &rsaquo; <span>Punchcard Scanner</span>
      <?php elseif ($activePanel==='payroll'): ?>
        <span>Payroll</span>
      <?php elseif ($activePanel==='budget-requests'): ?>
        Admin &rsaquo; <span>Budget Request Overview</span>
      <?php else: ?>
        Admin &rsaquo; <span>Project Set-Up</span>
      <?php endif; ?>
    </div>

    <?php if ($flash): ?>
    <div class="flash <?= htmlspecialchars($flashType) ?>" id="flashMsg">
      <?= $flash ?>
      <button onclick="this.parentElement.remove()" style="margin-left:auto;background:none;border:none;cursor:pointer;font-size:1rem;color:inherit;">✕</button>
    </div>
    <?php endif; ?>

    <!-- ══ PANEL: PROJECT SET-UP ══ -->
    <div class="panel <?= $activePanel==='project-setup'?'active':'' ?>" id="panel-project-setup">
      <div class="panel-header">
        <div>
          <div class="panel-title">Project Set-Up</div>
          <div class="panel-sub">Create and configure construction projects</div>
        </div>
        <button class="btn-primary" onclick="document.getElementById('proj_name').focus()">＋ New Project</button>
      </div>

      <div class="welcome-banner">
        <div>
          <div class="welcome-text">Welcome back, <?= $userName ?>!</div>
          <div class="welcome-sub">You are signed in as <?= $userRole ?>. Have a productive day.</div>
        </div>
        <div class="welcome-time" id="liveTime"></div>
      </div>

      <!-- Create Project Form -->
      <div class="content-card">
        <div class="content-card-header">
          <span class="content-card-icon">📂</span>
          <div>
            <div class="content-card-title">Create New Project</div>
            <div class="content-card-sub">Fill in all required fields</div>
          </div>
        </div>
        <div class="content-card-body">
          <form method="POST" action="<?= $self ?>?panel=project-setup">
            <input type="hidden" name="action" value="save_project">
            <div class="form-row">
              <div class="field">
                <label>Project Name *</label>
                <input type="text" id="proj_name" name="proj_name" placeholder="e.g. Delden Tower Phase 2" required>
              </div>
              <div class="field">
                <label>Project Code *</label>
                <input type="text" name="proj_code" placeholder="e.g. DDC-2025-007" required>
              </div>
            </div>
            <div class="form-row">
              <div class="field">
                <label>Project Manager</label>
                <select name="proj_manager">
                  <option value="">— Assign Manager —</option>
                  <option>Juan dela Cruz</option>
                  <option>Maria Santos</option>
                  <option>Ramon Reyes</option>
                  <option>Ana Reyes</option>
                  <option>Carlo Mendoza</option>
                </select>
              </div>
              <div class="field">
                <label>Budget Allocation (PHP) *</label>
                <input type="number" name="proj_budget" placeholder="0.00" min="0" step="0.01" required>
              </div>
            </div>
            <div class="form-row three">
              <div class="field">
                <label>Start Date</label>
                <input type="date" name="proj_start">
              </div>
              <div class="field">
                <label>Target End Date</label>
                <input type="date" name="proj_end">
              </div>
              <div class="field">
                <label>Status</label>
                <select name="proj_status">
                  <option value="active">Active</option>
                  <option value="pending">On Hold</option>
                  <option value="closed">Completed</option>
                  <option value="planning">Planning</option>
                  <option value="delayed">Delayed</option>
                </select>
              </div>
            </div>
            <div class="form-row">
              <div class="field">
                <label>Location</label>
                <input type="text" name="proj_location" placeholder="e.g. Makati City">
              </div>
            </div>
            <div class="form-row full">
              <div class="field">
                <label>Project Description</label>
                <textarea name="proj_description" placeholder="Brief description of scope and objectives..."></textarea>
              </div>
            </div>
            <div class="form-actions">
              <button type="submit" class="btn-primary">💾 Save Project</button>
              <button type="reset" class="btn-secondary">✕ Clear</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Projects Table -->
      <div class="content-card card-green">
        <div class="content-card-header">
          <span class="content-card-icon">📋</span>
          <div>
            <div class="content-card-title">All Projects (<?= count($projects) ?>)</div>
            <div class="content-card-sub">Manage existing projects</div>
          </div>
        </div>
        <div class="content-card-body">
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Code</th><th>Project Name</th><th>Manager</th><th>Budget (PHP)</th>
                  <th>Progress</th><th>End Date</th><th>Status</th><th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php if (empty($projects)): ?>
                <tr><td colspan="8" style="text-align:center;padding:32px;color:var(--muted);">No projects yet. Create one above.</td></tr>
                <?php else: ?>
                <?php foreach ($projects as $p): ?>
                <?php
                  $progClass = $p['status']==='delayed'?'red':($p['status']==='onhold'||$p['status']==='pending'?'orange':'');
                ?>
                <tr>
                  <td style="font-weight:600;font-size:0.78rem;color:var(--muted)"><?= htmlspecialchars($p['code']) ?></td>
                  <td>
                    <div style="font-weight:600"><?= htmlspecialchars($p['name']) ?></div>
                    <?php if ($p['location']): ?><div style="font-size:0.72rem;color:var(--muted)"><?= htmlspecialchars($p['location']) ?></div><?php endif; ?>
                  </td>
                  <td><?= htmlspecialchars($p['manager'] ?: '—') ?></td>
                  <td style="font-family:'Poppins',sans-serif;font-weight:600"><?= fmtPeso($p['budget']) ?></td>
                  <td>
                    <div class="prog-wrap">
                      <div class="prog-track"><div class="prog-fill <?= $progClass ?>" style="width:<?= (int)$p['progress'] ?>%"></div></div>
                      <div class="prog-pct"><?= (int)$p['progress'] ?>%</div>
                    </div>
                  </td>
                  <td><?= fmtDate($p['endDate']) ?></td>
                  <td><?= statusBadge($p['status']) ?></td>
                  <td>
                    <div class="row-actions">
                      <button class="btn-row btn-edit" data-proj="<?= htmlspecialchars(json_encode($p), ENT_QUOTES) ?>" onclick="openEditProject(JSON.parse(this.dataset.proj))">✏️ Edit</button>
                      <button class="btn-row btn-del" onclick="confirmDeleteProject(<?= (int)$p['id'] ?>, <?= htmlspecialchars(json_encode($p['name'])) ?>)">🗑</button>
                    </div>
                  </td>
                </tr>
                <?php endforeach; ?>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- ══ PANEL: BUDGET REQUEST OVERVIEW ══ -->
    <div class="panel <?= $activePanel==='budget-requests'?'active':'' ?>" id="panel-budget-requests">
      <div class="ex-banner">
        <div class="ex-banner-row">
          <div>
            <h1>Budget Request Overview</h1>
            <p>Track budget requests filed by project teams and their approval status.</p>
          </div>
          <div class="ex-banner-date">
            <div><?= date('M j, Y') ?></div>
            <div><?= $brTotalCount ?> requests on file</div>
          </div>
        </div>
      </div>

      <div class="ex-kpi-grid">
        <div class="ex-kpi"><div class="ex-ic" style="background:#2A6B2F">₱</div>
          <div><div class="ex-label">Total Requested</div><div class="ex-value"><?= fmtPeso($brTotalAmt) ?></div><div class="ex-delta"><?= $brTotalCount ?> requests</div></div></div>
        <div class="ex-kpi"><div class="ex-ic" style="background:#1B4D1E">✔</div>
          <div><div class="ex-label">Approved</div><div class="ex-value"><?= fmtPeso($brAmt['Approved']) ?></div><div class="ex-delta"><?= $brCount['Approved'] ?> approved · <?= $brApprovalRate ?>% rate</div></div></div>
        <div class="ex-kpi"><div class="ex-ic" style="background:#E07B00">⏳</div>
          <div><div class="ex-label">Awaiting Decision</div><div class="ex-value"><?= fmtPeso($brAwaitAmt) ?></div><div class="ex-delta" style="color:#8a5a00"><?= $brCount['Pending'] ?> pending · <?= $brCount['Under Review'] ?> under review</div></div></div>
        <div class="ex-kpi"><div class="ex-ic" style="background:#C62828">✖</div>
          <div><div class="ex-label">Rejected</div><div class="ex-value"><?= fmtPeso($brAmt['Rejected']) ?></div><div class="ex-delta" style="color:#C62828"><?= $brCount['Rejected'] ?> rejected</div></div></div>
      </div>

      <div class="ex-grid">
        <div class="ex-card">
          <div class="ex-head">
            <div class="ex-title">Budget Requests</div>
            <div class="ex-search">🔍 <input type="text" id="brSearch" placeholder="Search requests…" oninput="filterBr()"></div>
          </div>
          <div class="ex-chips" id="brChips">
            <button class="active" data-f="all" onclick="setBrFilter(this)">All</button>
            <?php foreach ($brStatuses as $s): ?>
            <button data-f="<?= htmlspecialchars($s) ?>" onclick="setBrFilter(this)"><?= htmlspecialchars($s) ?> (<?= $brCount[$s] ?>)</button>
            <?php endforeach; ?>
          </div>
          <div class="ex-table-wrap">
            <table class="ex-table">
              <thead><tr><th>Request No.</th><th>Project</th><th>Requested By</th><th>Category</th><th>Amount</th><th>Date Filed</th><th>Status</th></tr></thead>
              <tbody id="brBody">
                <?php foreach (array_reverse($budgetReqs) as $r): ?>
                <tr data-status="<?= htmlspecialchars($r['status']) ?>">
                  <td class="ex-strong"><?= htmlspecialchars($r['no']) ?></td>
                  <td><div class="ex-strong"><?= htmlspecialchars($r['project']) ?></div><div class="ex-sub"><?= htmlspecialchars($r['projectCode']) ?></div></td>
                  <td><?= htmlspecialchars($r['by']) ?></td>
                  <td><?= htmlspecialchars($r['category']) ?></td>
                  <td class="ex-strong"><?= fmtPeso($r['amount']) ?></td>
                  <td><?= fmtDate($r['date']) ?></td>
                  <td><?= brBadge($r['status']) ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
            <div class="ex-empty" id="brEmpty" style="display:none;">No requests match your filter.</div>
          </div>
        </div>

        <div class="ex-card">
          <div class="ex-title">Request Status</div>
          <div class="ex-sub" style="margin-top:2px;">Share of requests by status</div>
          <div class="ex-donut">
            <canvas id="brDonut"></canvas>
            <div class="ex-donut-center"><div class="pct"><?= $brApprovalRate ?>%</div><div class="lbl">Approval Rate</div></div>
          </div>
          <div class="ex-dist">
            <?php $brColors=['Approved'=>'#2A6B2F','Pending'=>'#F5C200','Under Review'=>'#E07B00','Rejected'=>'#C62828']; foreach ($brStatuses as $s): ?>
            <div class="ex-dist-row"><span class="l"><i style="background:<?= $brColors[$s] ?>"></i><?= htmlspecialchars($s) ?></span><span><?= $brCount[$s] ?> · <?= fmtPeso($brAmt[$s]) ?></span></div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>

    <!-- ══ PANEL: PAYROLL ══ -->
    <div class="panel <?= $activePanel==='payroll'?'active':'' ?>" id="panel-payroll">
      <div class="panel-header">
        <div>
          <div class="panel-title">Payroll</div>
          <div class="panel-sub">Hourly rate, days worked, overtime and net pay</div>
        </div>
        <div class="seg" id="prSeg">
          <button id="pr-seg-regular" onclick="setPayrollType('regular')">👷 Regular Employee</button>
          <button id="pr-seg-contractual" onclick="setPayrollType('contractual')">🧰 Contractual</button>
        </div>
      </div>

      <div class="mini-kpis">
        <div class="mini-kpi"><div class="lbl">Workers</div><div class="val" id="pr-k-count">—</div></div>
        <div class="mini-kpi"><div class="lbl">Total Days Worked</div><div class="val" id="pr-k-days">—</div></div>
        <div class="mini-kpi"><div class="lbl">Total OT Hours</div><div class="val" id="pr-k-ot">—</div></div>
        <div class="mini-kpi"><div class="lbl">Total Net Pay</div><div class="val" id="pr-k-net">—</div></div>
      </div>

      <!-- Excel import -->
      <div class="content-card card-blue">
        <div class="content-card-header">
          <span class="content-card-icon">📥</span>
          <div>
            <div class="content-card-title">Import Payroll from Excel</div>
            <div class="content-card-sub">Drag &amp; drop a file — the format is scanned and validated before anything is applied</div>
          </div>
        </div>
        <div class="content-card-body">
          <div class="import-bar">
            <div class="import-hint">Use the <strong>DDC DTR Summary</strong> template (Name, Rate, daily RT/OT hours, Status, Sun/Spl Holiday…). Days, OT and hourly rate (daily rate ÷ 8) are computed from it, and Net Pay is always recalculated. A simple sheet with <strong>Name · Per Hour · Days Worked · OT Total Hours</strong> is also accepted.</div>
            <a class="btn-secondary" href="DTR-Summary_template.xlsx" download style="text-decoration:none">⬇ Download DTR Template</a>
          </div>
          <div class="drop-zone" id="prDrop">
            <input type="file" id="prFile" accept=".xlsx,.xls,.csv" style="display:none">
            <div class="dz-ic">📊</div>
            <div class="dz-t"><strong>Drag &amp; drop</strong> your Excel file here, or click to browse</div>
            <div class="dz-s">DTR Summary .xlsx · .xls · .csv</div>
          </div>
          <div id="prImportMsg"></div>
        </div>
      </div>

      <!-- Payroll table -->
      <div class="content-card card-green">
        <div class="content-card-header">
          <span class="content-card-icon">💼</span>
          <div>
            <div class="content-card-title" id="pr-title">Regular Employees</div>
            <div class="content-card-sub">Payroll summary</div>
          </div>
        </div>
        <div class="content-card-body">
          <div class="table-wrap">
            <table>
              <thead>
                <tr><th>Name</th><th class="num">Per Hour</th><th class="num">Days Worked</th><th class="num">OT Total Hours</th><th class="num">Net Pay</th></tr>
              </thead>
              <tbody id="pr-body"></tbody>
              <tfoot id="pr-foot"></tfoot>
            </table>
          </div>
          <div class="formula-note" id="pr-note"></div>
        </div>
      </div>
    </div>

    <!-- ══ PANEL: PUNCHCARD SCANNER ══ -->
    <div class="panel <?= $activePanel==='punchcard'?'active':'' ?>" id="panel-punchcard">
      <div class="panel-header">
        <div>
          <div class="panel-title">Punchcard Scanner</div>
          <div class="panel-sub">Scan a Yokatta C5000 time card with your camera, check the times, then add to Payroll</div>
        </div>
      </div>

      <div class="pc-grid-2">
        <div class="content-card card-blue">
          <div class="content-card-header">
            <span class="content-card-icon">📷</span>
            <div><div class="content-card-title">Camera</div><div class="content-card-sub">Fit one side of the card inside the guide</div></div>
          </div>
          <div class="content-card-body">
            <div class="pc-cam" id="pcCam">
              <video id="pcVideo" playsinline muted style="display:none"></video>
              <canvas id="pcSnap" style="display:none"></canvas>
              <div class="pc-guide" id="pcGuide" style="display:none"><span>Align card here</span></div>
              <div class="pc-placeholder" id="pcPlaceholder">📷<br>Start the camera or upload a photo of the card</div>
            </div>
            <div class="pc-btns">
              <button class="btn-primary" id="pcStartBtn" onclick="pcStartCamera()">▶ Start Camera</button>
              <button class="btn-primary" id="pcCaptureBtn" onclick="pcCapture()" style="display:none">📸 Capture &amp; Read</button>
              <button class="btn-secondary" id="pcStopBtn" onclick="pcStopCamera()" style="display:none">■ Stop</button>
              <button class="btn-secondary" onclick="document.getElementById('pcUpload').click()">🖼 Upload Photo</button>
              <input type="file" id="pcUpload" accept="image/*" capture="environment" style="display:none">
            </div>
            <div class="pc-bar" id="pcBar"><i id="pcBarFill"></i></div>
            <div class="pc-status" id="pcStatus"></div>
          </div>
        </div>

        <div class="content-card card-green">
          <div class="content-card-header">
            <span class="content-card-icon">🪪</span>
            <div><div class="content-card-title">Employee &amp; Scan Options</div><div class="content-card-sub">Who this card belongs to</div></div>
          </div>
          <div class="content-card-body">
            <div class="pc-fields">
              <div style="grid-column:1/-1"><label>Employee Name</label><input type="text" id="pcName" placeholder="e.g. Juan dela Cruz" oninput="pcAutofillRate()"></div>
              <div><label>Per Hour Rate (₱)</label><input type="number" id="pcRate" min="0" step="0.01" placeholder="e.g. 125"></div>
              <div><label>Type</label><select id="pcType"><option value="regular">Regular</option><option value="contractual">Contractual</option></select></div>
              <div><label>Card Side Scanned</label><select id="pcSide"><option value="1">Front (days 1–15)</option><option value="16">Back (days 16–31)</option></select></div>
              <div><label>Stamp Ink</label><select id="pcInk"><option value="dark">Black / blue (ignore red print)</option><option value="all">All ink (incl. red stamps)</option></select></div>
            </div>
            <div class="formula-note">Reading is done in your browser (OCR). Printed lines on the card are red, so they're filtered out by default. <strong>Always check the grid below</strong> — fix any time that was misread before applying.</div>
          </div>
        </div>
      </div>

      <div class="content-card card-green" style="margin-top:20px">
        <div class="content-card-header">
          <span class="content-card-icon">🗓️</span>
          <div><div class="content-card-title">Time Entries</div><div class="content-card-sub">Edit any cell in 24-hour HH:MM · Regular = up to 8 hrs/day (after lunch), OT = beyond 8 hrs</div></div>
        </div>
        <div class="content-card-body">
          <div class="pc-btns" style="margin:0 0 12px">
            <button class="btn-secondary" onclick="pcShift(-1)">↑ Shift rows up</button>
            <button class="btn-secondary" onclick="pcShift(1)">↓ Shift rows down</button>
            <button class="btn-secondary" onclick="pcClear()">✕ Clear all</button>
          </div>
          <div class="table-wrap">
            <table class="pc-table">
              <thead>
                <tr><th rowspan="2">Day</th><th colspan="2">Morning</th><th colspan="2">Afternoon</th><th rowspan="2">Regular hrs</th><th rowspan="2">OT hrs</th></tr>
                <tr><th>In</th><th>Out</th><th>In</th><th>Out</th></tr>
              </thead>
              <tbody id="pcBody"></tbody>
              <tfoot id="pcFoot"></tfoot>
            </table>
          </div>
          <div class="import-bar" style="margin-top:16px;margin-bottom:0">
            <div class="import-hint" id="pcSummary">No entries yet.</div>
            <button class="btn-primary" onclick="pcApply()">✔ Add to Payroll</button>
          </div>
          <div id="pcApplyMsg"></div>
        </div>
      </div>
    </div>

    <!-- ══ PANEL: ADMIN ANALYTICS ══ -->
    <div class="panel <?= $activePanel==='admin-analytics'?'active':'' ?>" id="panel-admin-analytics">
      <div class="panel-header">
        <div>
          <div class="panel-title">Admin Analytics</div>
          <div class="panel-sub">Live data — expenses · projects · cashflow</div>
        </div>
        <button class="btn-export" onclick="loadAdminAnalytics()">⟳ Refresh</button>
      </div>

      <div class="aa-main">

          <!-- ── SECTION 1: EXPENSE OVERVIEW ── -->
          <div class="aa-section active" id="aasec-category">
            <div class="aa-section-heading">
              <span class="aa-section-heading-icon">🧱</span>
              <div>
                <div class="aa-section-title">Expense Overview</div>
                <div class="aa-section-sub">Distribution of all logged expenses across cost categories</div>
              </div>
            </div>
            <div class="aa-panel-divider"></div>
            <div class="chart-card">
              <div class="chart-title">Expense Overview</div>
              <div id="aa-attendance-stats" style="display:flex;flex-direction:column;gap:10px;font-size:0.88rem;"></div>
            </div>
          </div>

          <!-- ── SECTION 2: PROJECT SUMMARY ── -->
          <div class="aa-section" id="aasec-projects">
            <div class="aa-section-heading">
              <span class="aa-section-heading-icon">📋</span>
              <div>
                <div class="aa-section-title">Project Analytics Summary</div>
                <div class="aa-section-sub">Budget vs. spend per project — utilization &amp; status</div>
              </div>
            </div>
            <div class="aa-panel-divider"></div>
            <div class="content-card card-green" id="aa-proj-card" style="display:none;">
              <div class="content-card-header">
                <span class="content-card-icon">📋</span>
                <div>
                  <div class="content-card-title">All Projects</div>
                  <div class="content-card-sub">Budget vs. Spend per project</div>
                </div>
              </div>
              <div class="content-card-body">
                <div class="table-wrap">
                  <table>
                    <thead>
                      <tr>
                        <th>Code</th><th>Project</th><th>Budget</th><th>Spent</th>
                        <th>Remaining</th><th>Utilization</th><th>Status</th>
                      </tr>
                    </thead>
                    <tbody id="aa-proj-tbody">
                      <tr><td colspan="7" style="text-align:center;padding:24px;color:var(--muted)">Loading…</td></tr>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>

          <!-- ── SECTION 3: CASHFLOW FORECAST ── -->
          <div class="aa-section" id="aasec-pl">
            <div class="aa-section-heading">
              <span class="aa-section-heading-icon">📈</span>
              <div>
                <div class="aa-section-title">Cashflow Forecast</div>
                <div class="aa-section-sub">Cash shortfall · available cash · forecasted cash based on budget vs. actual spend</div>
              </div>
            </div>
            <div class="aa-panel-divider"></div>
            <div class="chart-card" style="margin-bottom:20px;">
              <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:18px;">
                <div class="chart-title" style="margin-bottom:0;">📈 Cashflow Forecast Chart</div>
                <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
                  <label style="font-size:0.75rem;color:var(--muted);font-weight:600;">Growth Factor:</label>
                  <input type="number" id="plGrowthFactor" value="1.28" min="1" max="5" step="0.01"
                    style="width:72px;padding:4px 8px;border:1.5px solid var(--border-dark);border-radius:4px;font-family:'Poppins',sans-serif;font-size:0.9rem;color:var(--text);background:var(--input-bg);"
                    oninput="renderPLChart()" title="Forecasted Cash = Available Cash × Growth Factor">
                  <button onclick="renderPLChart()" style="padding:4px 12px;background:var(--green-mid);color:#fff;border:none;border-radius:4px;font-size:0.78rem;font-weight:700;cursor:pointer;font-family:'Poppins',sans-serif;letter-spacing:1px;">↻ UPDATE</button>
                </div>
              </div>
              <div style="position:relative;padding:0 24px;">
                <div id="pl-grid" style="position:absolute;top:0;left:24px;right:24px;height:200px;display:flex;flex-direction:column;justify-content:space-between;pointer-events:none;"></div>
                <div style="display:flex;align-items:flex-end;justify-content:center;gap:40px;height:200px;position:relative;z-index:1;">
                  <div style="display:flex;flex-direction:column;align-items:center;flex:1;max-width:140px;height:100%;justify-content:flex-end;">
                    <div id="pl-loss-label" style="font-family:'Poppins',sans-serif;font-weight:700;font-size:0.9rem;color:#C62828;margin-bottom:5px;">—</div>
                    <div id="pl-loss-bar" style="width:100%;background:linear-gradient(to top,#C62828,#E53935);border-radius:6px 6px 0 0;height:0;transition:height 0.9s cubic-bezier(.4,0,.2,1);"></div>
                  </div>
                  <div style="display:flex;flex-direction:column;align-items:center;flex:1;max-width:140px;height:100%;justify-content:flex-end;">
                    <div id="pl-profit-label" style="font-family:'Poppins',sans-serif;font-weight:700;font-size:0.9rem;color:#1B5E20;margin-bottom:5px;">—</div>
                    <div id="pl-profit-bar" style="width:100%;background:linear-gradient(to top,#2A6B2F,#4CAF50);border-radius:6px 6px 0 0;height:0;transition:height 0.9s cubic-bezier(.4,0,.2,1);"></div>
                  </div>
                  <div style="display:flex;flex-direction:column;align-items:center;flex:1;max-width:140px;height:100%;justify-content:flex-end;">
                    <div id="pl-pred-label" style="font-family:'Poppins',sans-serif;font-weight:700;font-size:0.9rem;color:#1565C0;margin-bottom:5px;">—</div>
                    <div id="pl-pred-bar" style="width:100%;background:linear-gradient(to top,#1565C0,#5C8FE8);border-radius:6px 6px 0 0;height:0;transition:height 0.9s cubic-bezier(.4,0,.2,1);"></div>
                  </div>
                </div>
                <div style="border-top:2px solid var(--border-dark);"></div>
                <div style="display:flex;justify-content:center;gap:40px;margin-top:10px;">
                  <div style="flex:1;max-width:140px;text-align:center;font-size:0.82rem;font-weight:700;color:var(--text-mid);">Cash Shortfall</div>
                  <div style="flex:1;max-width:140px;text-align:center;font-size:0.82rem;font-weight:700;color:var(--text-mid);">Available Cash</div>
                  <div style="flex:1;max-width:140px;text-align:center;font-size:0.82rem;font-weight:700;color:var(--text-mid);">Forecasted Cash</div>
                </div>
              </div>
              <div id="pl-summary" style="display:flex;gap:12px;flex-wrap:wrap;margin-top:18px;padding-top:14px;border-top:1px solid var(--border);">
                <div style="flex:1;min-width:140px;background:#FFEBEE;border-radius:5px;padding:10px 14px;border-left:3px solid #E53935;">
                  <div style="font-size:0.65rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#C62828;margin-bottom:3px;">Cash Shortfall</div>
                  <div id="pl-s-loss" style="font-family:'Poppins',sans-serif;font-size:1.3rem;font-weight:700;color:#C62828;">—</div>
                  <div style="font-size:0.7rem;color:#C62828;margin-top:2px;">Total over-budget spend</div>
                </div>
                <div style="flex:1;min-width:140px;background:var(--green-pale);border-radius:5px;padding:10px 14px;border-left:3px solid #4CAF50;">
                  <div style="font-size:0.65rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#1B5E20;margin-bottom:3px;">Available Cash</div>
                  <div id="pl-s-profit" style="font-family:'Poppins',sans-serif;font-size:1.3rem;font-weight:700;color:#1B5E20;">—</div>
                  <div style="font-size:0.7rem;color:#1B5E20;margin-top:2px;">Remaining budget balance</div>
                </div>
                <div style="flex:1;min-width:140px;background:#E3F2FD;border-radius:5px;padding:10px 14px;border-left:3px solid #5C8FE8;">
                  <div style="font-size:0.65rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#1565C0;margin-bottom:3px;">Forecasted Cash</div>
                  <div id="pl-s-pred" style="font-family:'Poppins',sans-serif;font-size:1.3rem;font-weight:700;color:#1565C0;">—</div>
                  <div style="font-size:0.7rem;color:#1565C0;margin-top:2px;">Available cash × growth factor</div>
                </div>
                <div style="flex:1;min-width:140px;background:#FFF8E1;border-radius:5px;padding:10px 14px;border-left:3px solid #E07B00;">
                  <div style="font-size:0.65rem;font-weight:700;letter-spacing:1.5px;text-transform:uppercase;color:#E07B00;margin-bottom:3px;">Net Cash Position</div>
                  <div id="pl-s-net" style="font-family:'Poppins',sans-serif;font-size:1.3rem;font-weight:700;color:#E07B00;">—</div>
                  <div style="font-size:0.7rem;color:#E07B00;margin-top:2px;">Available cash minus shortfall</div>
                </div>
              </div>
            </div>
          </div>

      </div><!-- end aa-main -->
    </div>

  </main>
</div>

<footer>
  <strong>Delden Construction Corp.</strong> — Management Information Division (MID) &nbsp;|&nbsp; Admin Control Panel &nbsp;|&nbsp; FY 2026
</footer>

<!-- ══ MODAL: Edit Project ══ -->
<div class="modal-overlay" id="editProjModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">✏️ Edit Project</span>
      <button class="modal-close" onclick="closeModal('editProjModal')">✕</button>
    </div>
    <form method="POST" action="<?= $self ?>?panel=project-setup">
      <input type="hidden" name="action" value="update_project">
      <input type="hidden" name="edit_id" id="edit_id">
      <div class="modal-body">
        <div class="form-row">
          <div class="field"><label>Project Name *</label><input type="text" name="edit_name" id="edit_name" required></div>
          <div class="field"><label>Project Code *</label><input type="text" name="edit_code" id="edit_code" required></div>
        </div>
        <div class="form-row">
          <div class="field">
            <label>Manager</label>
            <select name="edit_manager" id="edit_manager">
              <option value="">— Assign —</option>
              <option>Juan dela Cruz</option><option>Maria Santos</option>
              <option>Ramon Reyes</option><option>Ana Reyes</option><option>Carlo Mendoza</option>
            </select>
          </div>
          <div class="field"><label>Budget (PHP)</label><input type="number" name="edit_budget" id="edit_budget" min="0" step="0.01"></div>
        </div>
        <div class="form-row three">
          <div class="field"><label>Start Date</label><input type="date" name="edit_start" id="edit_start"></div>
          <div class="field"><label>End Date</label><input type="date" name="edit_end" id="edit_end"></div>
          <div class="field">
            <label>Status</label>
            <select name="edit_status" id="edit_status">
              <option value="active">Active</option>
              <option value="pending">On Hold</option>
              <option value="closed">Completed</option>
              <option value="planning">Planning</option>
              <option value="delayed">Delayed</option>
            </select>
          </div>
        </div>
        <div class="form-row">
          <div class="field"><label>Progress (%)</label><input type="number" name="edit_progress" id="edit_progress" min="0" max="100"></div>
          <div class="field"><label>Location</label><input type="text" name="edit_location" id="edit_location"></div>
        </div>
        <div class="field">
          <label>Description</label>
          <textarea name="edit_description" id="edit_description"></textarea>
        </div>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-secondary" onclick="closeModal('editProjModal')">Cancel</button>
        <button type="submit" class="btn-primary">💾 Save Changes</button>
      </div>
    </form>
  </div>
</div>

<!-- ══ MODAL: Delete Project ══ -->
<div class="modal-overlay" id="deleteProjModal">
  <div class="modal danger-modal">
    <div class="modal-header">
      <span class="modal-title">⚠️ Confirm Delete</span>
      <button class="modal-close" onclick="closeModal('deleteProjModal')">✕</button>
    </div>
    <form method="POST" action="<?= $self ?>?panel=project-setup">
      <input type="hidden" name="action" value="delete_project">
      <input type="hidden" name="delete_id" id="delete_proj_id">
      <div class="modal-body">
        <p style="font-size:0.9rem;color:var(--text-mid);line-height:1.6">
          Are you sure you want to delete project <strong id="delete_proj_name" style="color:#C62828"></strong>?
          <br><br>
          ⚠️ <strong style="color:#C62828">This will also delete all associated expenses. This action cannot be undone.</strong>
        </p>
      </div>
      <div class="modal-actions">
        <button type="button" class="btn-secondary" onclick="closeModal('deleteProjModal')">Cancel</button>
        <button type="submit" class="btn-primary btn-danger">🗑️ Delete Project</button>
      </div>
    </form>
  </div>
</div>

<!-- SETTINGS MODAL -->
<div class="modal-overlay" id="settingsModal">
  <div class="modal" style="max-width:420px">
    <div class="modal-header">
      <div class="modal-title">⚙️ Settings</div>
      <button class="modal-close" onclick="closeModal('settingsModal')">×</button>
    </div>
    <div class="modal-body">
      <div style="font-size:.7rem;text-transform:uppercase;letter-spacing:.6px;color:var(--muted);font-weight:700">Signed in as</div>
      <div style="font-size:1rem;font-weight:600;margin:4px 0 2px"><?= $userName ?></div>
      <div style="font-size:.8rem;color:var(--text-mid)"><?= $userRole ?></div>
      <div class="formula-note" style="margin-top:16px">Account settings are not set up yet. Add your own options here.</div>
    </div>
    <div class="modal-actions"><button type="button" class="btn-secondary" onclick="closeModal('settingsModal')">Close</button></div>
  </div>
</div>

<script>
const INIT_PANEL = <?= json_encode($activePanel) ?>;

/* ── Live clock ── */
function updateClock(){
  const el=document.getElementById('liveTime');
  if(el) el.textContent=new Date().toLocaleString('en-PH',{weekday:'short',month:'short',day:'numeric',hour:'2-digit',minute:'2-digit',second:'2-digit'});
}
updateClock(); setInterval(updateClock,1000);

/* ── Panel switcher ── */
const crumbMap={'project-setup':['Admin','Project Set-Up'],'budget-requests':['Admin','Budget Request Overview'],'payroll':['Payroll'],'punchcard':['Payroll','Punchcard Scanner'],'admin-analytics':['Admin Analytics','Analytics']};
const groupMap={'project-setup':'group-admin','budget-requests':'group-admin','payroll':'group-payroll','punchcard':'group-payroll','admin-analytics':'group-analytics'};
function showPanel(id,trigger){
  document.querySelectorAll('.panel').forEach(p=>p.classList.remove('active'));
  document.getElementById('panel-'+id).classList.add('active');
  document.querySelectorAll('.sub-item').forEach(el=>el.classList.remove('active'));
  document.querySelectorAll('.role-header').forEach(el=>el.classList.remove('active'));
  if(trigger) trigger.classList.add('active');
  const g=document.getElementById(groupMap[id]);
  if(g){ g.classList.add('open'); const hd=g.querySelector('.role-header'); if(hd) hd.classList.add('active'); }
  const parts=crumbMap[id]||[id];
  document.getElementById('breadcrumb').innerHTML=parts.slice(0,-1).join(' › ')+(parts.length>1?' › ':'')+'<span>'+parts[parts.length-1]+'</span>';
  if(id==='admin-analytics'){ loadAdminAnalytics(); renderPLChart(); }
  if(id==='budget-requests') renderBrChart();
  if(id==='payroll') setPayrollType(prType);
  if(id!=='punchcard' && typeof pcStopCamera==='function') pcStopCamera();
  history.replaceState(null,'','?panel='+id);
}
function toggleGroup(groupId){document.getElementById(groupId).classList.toggle('open');}
function toggleSidebar(){document.getElementById('sidebar').classList.toggle('collapsed');}

/* ── Modal helpers ── */
function openModal(id){document.getElementById(id).classList.add('open');}
function closeModal(id){document.getElementById(id).classList.remove('open');}
document.querySelectorAll('.modal-overlay').forEach(o=>o.addEventListener('click',function(e){if(e.target===this)this.classList.remove('open');}));

function openEditProject(p){
  document.getElementById('edit_id').value=p.id;
  document.getElementById('edit_name').value=p.name;
  document.getElementById('edit_code').value=p.code;
  document.getElementById('edit_manager').value=p.manager||'';
  document.getElementById('edit_budget').value=p.budget;
  document.getElementById('edit_start').value=p.startDate||'';
  document.getElementById('edit_end').value=p.endDate||'';
  document.getElementById('edit_status').value=p.status;
  document.getElementById('edit_progress').value=p.progress||0;
  document.getElementById('edit_location').value=p.location||'';
  document.getElementById('edit_description').value=p.description||'';
  openModal('editProjModal');
}
function confirmDeleteProject(id,name){
  document.getElementById('delete_proj_id').value=id;
  document.getElementById('delete_proj_name').textContent='"'+name+'"';
  openModal('deleteProjModal');
}

/* ── Notification panel ── */
function toggleNotif(e){e.stopPropagation();document.getElementById('notifPanel').classList.toggle('open');}
document.addEventListener('click',()=>document.getElementById('notifPanel').classList.remove('open'));

/* ── Account dropdown ── */
function setAcct(open){
  document.getElementById('acct').classList.toggle('open',open);
  document.getElementById('acctBtn').setAttribute('aria-expanded',open?'true':'false');
}
function toggleAcct(e){
  e.stopPropagation();
  document.getElementById('notifPanel').classList.remove('open');
  setAcct(!document.getElementById('acct').classList.contains('open'));
}
function openSettings(){ setAcct(false); openModal('settingsModal'); }
document.addEventListener('click',e=>{ if(!document.getElementById('acct').contains(e.target)) setAcct(false); });
document.addEventListener('keydown',e=>{ if(e.key==='Escape') setAcct(false); });

/* ── Auto-dismiss flash after 5s ── */
const fl=document.getElementById('flashMsg');
if(fl) setTimeout(()=>{fl.style.opacity='0';fl.style.transition='opacity 0.5s';setTimeout(()=>fl.remove(),500);},5000);

/* ═════════════ BUDGET REQUEST OVERVIEW ═════════════ */
let brChart=null, brFilter='all';
function renderBrChart(){
  const cv=document.getElementById('brDonut');
  if(!cv||typeof Chart==='undefined') return;
  if(brChart) brChart.destroy();
  try{
    brChart=new Chart(cv,{type:'doughnut',
      data:{labels:['Approved','Pending','Under Review','Rejected'],
        datasets:[{data:<?= json_encode(array_values($brCount)) ?>,backgroundColor:['#2A6B2F','#F5C200','#E07B00','#C62828'],borderWidth:2,borderColor:'#fff'}]},
      options:{responsive:true,maintainAspectRatio:false,cutout:'72%',plugins:{legend:{display:false}}}});
  }catch(e){console.error(e);}
}
function setBrFilter(btn){
  document.querySelectorAll('#brChips button').forEach(b=>b.classList.remove('active'));
  btn.classList.add('active'); brFilter=btn.dataset.f; filterBr();
}
function filterBr(){
  const q=document.getElementById('brSearch').value.trim().toLowerCase();
  let shown=0;
  document.querySelectorAll('#brBody tr').forEach(tr=>{
    const ok=(brFilter==='all'||tr.dataset.status===brFilter)&&(!q||tr.textContent.toLowerCase().includes(q));
    tr.style.display=ok?'':'none'; if(ok) shown++;
  });
  document.getElementById('brEmpty').style.display=shown?'none':'block';
}

/* ═════════════ PAYROLL ═════════════ */
/* Net Pay = (Rate × 8 hrs × Days Worked) + (Rate × 1.25 × OT hours), less deductions.
   Deduction rates are set here: Regular 8.9% (same rate the old Payroll Overview used), Contractual 0%. */
const PR_RULES={
  regular:{label:'Regular Employees',ded:0.089,note:'Regular: 8.9% deductions applied'},
  contractual:{label:'Contractual Workers',ded:0,note:'Contractual: no deductions applied'}
};
const PR_DEFAULT={
  regular:[
    {name:'Juan dela Cruz',rate:125,days:22,ot:10},
    {name:'Maria Santos',rate:110,days:21,ot:6},
    {name:'Ramon Reyes',rate:135,days:22,ot:14},
    {name:'Ana Reyes',rate:100,days:20,ot:4},
  ],
  contractual:[
    {name:'Carlo Mendoza',rate:90,days:18,ot:8},
    {name:'Liza Fernandez',rate:85,days:16,ot:3},
    {name:'Noel Garcia',rate:95,days:20,ot:12},
    {name:'Dan Villareal',rate:80,days:15,ot:0},
  ]
};
function loadPr(){
  try{const s=JSON.parse(localStorage.getItem('ddc_payroll')||'null'); if(s&&Array.isArray(s.regular)&&Array.isArray(s.contractual)) return s;}catch(e){}
  return JSON.parse(JSON.stringify(PR_DEFAULT));
}
function savePr(){try{localStorage.setItem('ddc_payroll',JSON.stringify(prData));}catch(e){}}
let prData=loadPr(), prType='regular', prPending=null;
try{ const t=localStorage.getItem('ddc_payroll_type'); if(t==='regular'||t==='contractual') prType=t; }catch(e){}

const esc=s=>String(s).replace(/[&<>"']/g,c=>({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
const pMoney=n=>'₱ '+Number(n).toLocaleString('en-PH',{minimumFractionDigits:2,maximumFractionDigits:2});
const prNet=(r,t)=>(r.rate*8*r.days+r.rate*1.25*r.ot)*(1-PR_RULES[t].ded);

function setPayrollType(t){
  prType=t;
  try{localStorage.setItem('ddc_payroll_type',t);}catch(e){}
  ['regular','contractual'].forEach(k=>{
    document.getElementById('pr-seg-'+k).classList.toggle('active',k===t);
  });
  if(document.getElementById('panel-payroll').classList.contains('active')){
    ['regular','contractual'].forEach(k=>document.getElementById('sb-payroll-'+k).classList.toggle('active',k===t));
  }
  renderPayroll();
}
function renderPayroll(){
  const rows=prData[prType]||[];
  document.getElementById('pr-title').textContent=PR_RULES[prType].label;
  document.getElementById('pr-note').textContent='Net Pay = (Per Hour × 8 hrs × Days Worked) + (Per Hour × 1.25 × OT Total Hours), less deductions. '+PR_RULES[prType].note+'.';
  const body=document.getElementById('pr-body');
  if(!rows.length){
    body.innerHTML='<tr><td colspan="5" style="text-align:center;padding:28px;color:var(--muted)">No payroll records yet. Import an Excel file above.</td></tr>';
    document.getElementById('pr-foot').innerHTML='';
  }else{
    let days=0,ot=0,net=0;
    body.innerHTML=rows.map(r=>{
      const n=prNet(r,prType); days+=r.days; ot+=r.ot; net+=n;
      return `<tr><td style="font-weight:600">${esc(r.name)}</td><td class="num">${pMoney(r.rate)}</td><td class="num">${r.days}</td><td class="num">${r.ot}</td><td class="num" style="font-family:'Poppins',sans-serif;font-weight:600;color:var(--green-dark)">${pMoney(n)}</td></tr>`;
    }).join('');
    document.getElementById('pr-foot').innerHTML=`<tr><td>Total (${rows.length})</td><td></td><td class="num">${days}</td><td class="num">${ot}</td><td class="num" style="font-family:'Poppins',sans-serif">${pMoney(net)}</td></tr>`;
  }
  const sumDays=rows.reduce((a,r)=>a+r.days,0), sumOt=rows.reduce((a,r)=>a+r.ot,0), sumNet=rows.reduce((a,r)=>a+prNet(r,prType),0);
  document.getElementById('pr-k-count').textContent=rows.length;
  document.getElementById('pr-k-days').textContent=sumDays;
  document.getElementById('pr-k-ot').textContent=sumOt;
  document.getElementById('pr-k-net').textContent=pMoney(sumNet);
}

/* ── Excel import: scan + validate the format ── */
const PR_ALIASES={
  name:['name','employee','employeename','fullname','worker','workername'],
  rate:['perhour','paperhour','rateperhour','hourlyrate','rate','ratehour','hourrate','hourly','perhr','hrrate'],
  days:['daysworked','days','noofdays','workdays','dayswork','totaldays'],
  ot:['ottotalhours','othours','ottotal','overtimehours','overtime','ot','overtimetotalhours','othrs'],
  type:['type','employeetype','classification','category','status']
};
const normH=s=>String(s).toLowerCase().replace(/[^a-z0-9]/g,'');
const toNum=v=>{const s=String(v).replace(/[₱,\s]/g,''); if(s==='') return NaN; const n=Number(s); return isFinite(n)?n:NaN;};

function parsePayrollSheet(rows){
  let hi=-1,map={};
  for(let i=0;i<Math.min(rows.length,15);i++){
    const m={};
    rows[i].forEach((c,j)=>{const k=normH(c); for(const f in PR_ALIASES){ if(m[f]===undefined&&PR_ALIASES[f].includes(k)) m[f]=j; }});
    if(m.name!==undefined&&m.rate!==undefined&&m.days!==undefined&&m.ot!==undefined){hi=i;map=m;break;}
  }
  if(hi<0){
    return {error:'Wrong format: could not find the header row. The first rows must contain the columns <strong>Name</strong>, <strong>Per Hour</strong>, <strong>Days Worked</strong> and <strong>OT Total Hours</strong>. Use “Download Template” for the correct layout.'};
  }
  const out={regular:[],contractual:[]}, errs=[];
  for(let i=hi+1;i<rows.length;i++){
    const r=rows[i];
    if(r.every(c=>String(c).trim()==='')) continue;
    const name=String(r[map.name]??'').trim();
    if(/^total/i.test(name)) continue;
    const rate=toNum(r[map.rate]??''), days=toNum(r[map.days]??'');
    const otRaw=String(r[map.ot]??'').trim(); const ot=otRaw===''?0:toNum(otRaw);
    const problems=[];
    if(!name) problems.push('missing name');
    if(!(rate>=0)) problems.push('invalid Per Hour');
    if(!(days>=0&&days<=31)) problems.push('Days Worked must be 0–31');
    if(!(ot>=0)) problems.push('invalid OT hours');
    if(problems.length){ errs.push('Row '+(i+1)+': '+problems.join(', ')); continue; }
    let t=prType;
    if(map.type!==undefined){ const tv=normH(r[map.type]??''); if(tv.includes('contract')) t='contractual'; else if(tv.includes('reg')) t='regular'; }
    out[t].push({name,rate,days,ot});
  }
  return {data:out,errs};
}

function showImportMsg(html,cls){ document.getElementById('prImportMsg').innerHTML='<div class="import-msg '+cls+'">'+html+'</div>'; }

/* ── DTR Summary template parser ──
   Layout (sheet "template"): No. · Name · Date Hired · Status · Position · Rate (daily) · day columns (RT/OT pairs,
   row above flags "RD") · Total Days · Reg. OT · Sun/Spl Holiday · ND · … · Reg. Holiday (Unworked).
   Same maths as the sheet's own formulas:  Days = RT hours on RD columns ÷ 8 + unworked reg. holiday
                                            OT   = OT hours on RD columns + Sun/Spl Holiday hours
   Hourly rate = daily Rate ÷ 8. */
function parseDTRSheet(rows){
  let hi=-1,col={};
  for(let i=0;i<Math.min(rows.length,20);i++){
    const m={};
    (rows[i]||[]).forEach((c,j)=>{
      const k=normH(c);
      if(k==='name'&&m.name===undefined) m.name=j;
      else if(k==='rate'&&m.rate===undefined) m.rate=j;
      else if(k==='position') m.pos=j;
      else if(k==='status') m.status=j;
      else if(k==='datehired') m.hired=j;
      else if(k==='totaldays'&&m.td===undefined) m.td=j;
      else if(k==='sunsplholiday') m.sun=j;
      else if(k==='regholidayunworked') m.unw=j;
    });
    if(m.name!==undefined&&m.rate!==undefined&&m.td!==undefined&&(m.hired!==undefined||m.pos!==undefined)){hi=i;col=m;break;}
  }
  if(hi<0) return null;
  const sub=rows[hi+1]||[];
  /* flag row = the row above the header with the most short flags (RD, S, …) */
  let flagRow=[],best=-1;
  for(let i=Math.max(0,hi-3);i<hi;i++){
    const n=(rows[i]||[]).filter(c=>/^(RD|S|SUN|SPL|HOL|RH|SH)$/i.test(String(c).trim())).length;
    if(n>best){best=n;flagRow=rows[i]||[];}
  }
  const dayCols=[]; let lastFlag='';
  for(let j=col.rate+1;j<col.td;j++){
    const f=String(flagRow[j]??'').trim().toUpperCase(); if(f) lastFlag=f;
    const lab=String(sub[j]??'').trim().toUpperCase();
    if(lab==='RT'||lab==='OT'||lab==='S') dayCols.push({j,ot:lab==='OT',rd:lastFlag==='RD'});
  }
  if(!dayCols.length) return {error:'DTR template found, but the RT / OT day columns (row under the dates) could not be read.'};
  const num=v=>{const n=toNum(v??''); return isFinite(n)?n:0;};
  const out={regular:[],contractual:[]}, errs=[];
  for(let i=hi+2;i<rows.length;i++){
    const r=rows[i]||[];
    const name=String(r[col.name]??'').trim();
    if(/^(direct|indirect|prepared|total)/i.test(name)) break;
    if(!name) continue;
    const daily=toNum(r[col.rate]??'');
    let rt=0,ot=0;
    dayCols.forEach(d=>{ if(!d.rd) return; const v=num(r[d.j]); if(d.ot) ot+=v; else rt+=v; });
    const unw=col.unw!==undefined?num(r[col.unw]):0;
    const sun=col.sun!==undefined?num(r[col.sun]):0;
    const days=rt/8+unw, otTot=ot+sun;
    const problems=[];
    if(!(daily>0)) problems.push('missing / invalid Rate');
    if(days>31) problems.push('Total Days over 31');
    if(days===0&&otTot===0) problems.push('no hours recorded');
    if(problems.length){ errs.push('Row '+(i+1)+' ('+name+'): '+problems.join(', ')); continue; }
    let t=prType;
    const st=String(r[col.status]??'');
    if(/contract/i.test(st)) t='contractual'; else if(/reg/i.test(st)) t='regular';
    out[t].push({name,rate:Math.round(daily/8*100)/100,days:Math.round(days*100)/100,ot:Math.round(otTot*100)/100});
  }
  return {data:out,errs,format:'DTR Summary template'};
}

function handlePayrollFile(file){
  if(!file) return;
  if(!/\.(xlsx|xls|csv)$/i.test(file.name)){ showImportMsg('Unsupported file “'+esc(file.name)+'”. Please upload an .xlsx, .xls or .csv file.','err'); return; }
  if(typeof XLSX==='undefined'){ showImportMsg('The Excel reader library could not be loaded. Check your internet connection and refresh the page.','err'); return; }
  const fr=new FileReader();
  fr.onerror=()=>showImportMsg('Could not read that file.','err');
  fr.onload=e=>{
    let wb,res=null,dtrEmpty=null;
    try{
      wb=XLSX.read(new Uint8Array(e.target.result),{type:'array'});
      /* 1) try the DTR Summary layout on every sheet */
      for(const sn of wb.SheetNames){
        const raw=XLSX.utils.sheet_to_json(wb.Sheets[sn],{header:1,defval:'',raw:true});
        const r=parseDTRSheet(raw);
        if(!r) continue;
        if(r.error){ dtrEmpty=dtrEmpty||r; continue; }
        r.sheet=sn;
        if(r.data.regular.length+r.data.contractual.length>0){ res=r; break; }
        dtrEmpty=dtrEmpty||r;
      }
      /* 2) fall back to the simple Name / Per Hour / Days / OT layout */
      if(!res&&!dtrEmpty){
        const rows=XLSX.utils.sheet_to_json(wb.Sheets[wb.SheetNames[0]],{header:1,defval:'',raw:false});
        res=parsePayrollSheet(rows);
        if(res.data) res.format='simple payroll sheet';
      }
    }catch(err){ showImportMsg('This file could not be opened as a spreadsheet.','err'); return; }
    if(!res) res=dtrEmpty;
    if(res.error){ prPending=null; showImportMsg(res.error,'err'); return; }
    const nR=res.data.regular.length, nC=res.data.contractual.length;
    if(nR+nC===0){ prPending=null; showImportMsg('Format recognised ('+esc(res.format)+'), but no employee rows with hours were found. Fill in the template (Name, Rate and the daily RT / OT hours) and try again.'+(res.errs.length?'<ul>'+res.errs.slice(0,8).map(x=>'<li>'+esc(x)+'</li>').join('')+'</ul>':''),'err'); return; }
    prPending=res.data;
    let html='✅ <strong>'+esc(file.name)+'</strong> scanned as <em>'+esc(res.format)+'</em>'+(res.sheet?' (sheet “'+esc(res.sheet)+'”)':'')+': '+(nR+nC)+' valid row(s) — '+nR+' Regular, '+nC+' Contractual.';
    if(res.errs.length) html+='<br>⚠️ '+res.errs.length+' row(s) skipped:<ul>'+res.errs.slice(0,8).map(x=>'<li>'+esc(x)+'</li>').join('')+(res.errs.length>8?'<li>…and '+(res.errs.length-8)+' more</li>':'')+'</ul>';
    html+='<div class="import-actions"><button class="btn-primary" onclick="applyPayrollImport()">✔ Apply to Payroll</button><button class="btn-secondary" onclick="cancelPayrollImport()">Cancel</button></div>';
    html+='<div style="font-size:.72rem;margin-top:8px;">Applying replaces the existing list for each type found in the file. For the DTR template, Status “Contractual” goes to Contractual; anything else goes to the type currently selected.</div>';
    showImportMsg(html,'ok');
  };
  fr.readAsArrayBuffer(file);
}
function applyPayrollImport(){
  if(!prPending) return;
  ['regular','contractual'].forEach(t=>{ if(prPending[t].length) prData[t]=prPending[t]; });
  savePr();
  const nR=prPending.regular.length, nC=prPending.contractual.length;
  const target=prPending[prType].length?prType:(nR?'regular':'contractual');
  prPending=null;
  showImportMsg('✅ Payroll updated from the imported file.','ok');
  setPayrollType(target);
}
function cancelPayrollImport(){ prPending=null; document.getElementById('prImportMsg').innerHTML=''; }
(function initDrop(){
  const dz=document.getElementById('prDrop'), fi=document.getElementById('prFile');
  dz.addEventListener('click',()=>fi.click());
  fi.addEventListener('change',()=>{handlePayrollFile(fi.files[0]); fi.value='';});
  ['dragenter','dragover'].forEach(ev=>dz.addEventListener(ev,e=>{e.preventDefault();dz.classList.add('drag');}));
  ['dragleave','drop'].forEach(ev=>dz.addEventListener(ev,e=>{e.preventDefault();dz.classList.remove('drag');}));
  dz.addEventListener('drop',e=>handlePayrollFile(e.dataTransfer.files[0]));
  /* stop the browser from opening a file dropped outside the zone */
  window.addEventListener('dragover',e=>e.preventDefault());
  window.addEventListener('drop',e=>{ if(!dz.contains(e.target)) e.preventDefault(); });
})();


/* ═════════════ PUNCHCARD SCANNER ═════════════ */
let pcStream=null, pcWorker=null, pcData=Array.from({length:32},()=>['','','','']); /* index 1..31 */
const PC_LUNCH_MIN=60;
const pcMin=t=>{const m=/^(\d{1,2}):(\d{2})$/.exec(t||''); return m?(+m[1])*60+(+m[2]):null;};
function pcNormTime(v){
  const m=/^\s*(\d{1,2})\s*[:.]?\s*(\d{2})\s*$/.exec(String(v||'')); if(!m) return '';
  const h=+m[1], mi=+m[2]; if(h>23||mi>59) return '';
  return String(h).padStart(2,'0')+':'+String(mi).padStart(2,'0');
}
function pcDayCalc(d){
  const [ai,ao,pi,po]=d.map(pcMin);
  let w=0;
  if(ai!==null&&ao!==null&&ao>ai) w+=ao-ai;
  if(pi!==null&&po!==null&&po>pi) w+=po-pi;
  if(!w && ai!==null && po!==null && po>ai) w=Math.max(0,po-ai-(po-ai>300?PC_LUNCH_MIN:0)); /* no lunch stamps */
  return {reg:Math.min(w,480)/60, ot:Math.max(0,w-480)/60};
}
function pcRender(){
  const body=document.getElementById('pcBody'); let h='';
  for(let d=1;d<=31;d++){
    const c=pcDayCalc(pcData[d]);
    h+='<tr><td class="day">'+d+'</td>'+pcData[d].map((v,k)=>'<td><input type="text" inputmode="numeric" placeholder="--:--" value="'+esc(v)+'" data-d="'+d+'" data-k="'+k+'" onchange="pcEdit(this)"></td>').join('')
      +'<td class="calc" id="pcR'+d+'">'+(c.reg?c.reg.toFixed(2):'—')+'</td><td class="calc" id="pcO'+d+'">'+(c.ot?c.ot.toFixed(2):'—')+'</td></tr>';
  }
  body.innerHTML=h; pcTotals();
}
function pcEdit(inp){
  const d=+inp.dataset.d,k=+inp.dataset.k, raw=inp.value.trim();
  const t=raw===''?'':pcNormTime(raw);
  inp.classList.toggle('bad',raw!==''&&t==='');
  if(raw===''||t){ pcData[d][k]=t; inp.value=t; }
  const c=pcDayCalc(pcData[d]);
  document.getElementById('pcR'+d).textContent=c.reg?c.reg.toFixed(2):'—';
  document.getElementById('pcO'+d).textContent=c.ot?c.ot.toFixed(2):'—';
  pcTotals();
}
function pcTotals(){
  let reg=0,ot=0,n=0;
  for(let d=1;d<=31;d++){const c=pcDayCalc(pcData[d]); reg+=c.reg; ot+=c.ot; if(c.reg||c.ot) n++;}
  const days=Math.round(reg/8*100)/100, otH=Math.round(ot*100)/100;
  document.getElementById('pcFoot').innerHTML='<tr><td>Total</td><td colspan="4">'+n+' day(s) with time</td><td>'+reg.toFixed(2)+'</td><td>'+ot.toFixed(2)+'</td></tr>';
  document.getElementById('pcSummary').innerHTML='<strong>'+days+'</strong> day(s) worked · <strong>'+otH+'</strong> OT hour(s)';
  return {days,ot:otH};
}
function pcClear(){ pcData=Array.from({length:32},()=>['','','','']); pcRender(); document.getElementById('pcApplyMsg').innerHTML=''; }
function pcShift(dir){
  const nd=Array.from({length:32},()=>['','','','']);
  for(let d=1;d<=31;d++){ const t=d+dir; if(t>=1&&t<=31) nd[t]=pcData[d]; }
  pcData=nd; pcRender();
}
function pcAutofillRate(){
  const n=document.getElementById('pcName').value.trim().toLowerCase(); if(!n) return;
  for(const t of ['regular','contractual']){
    const f=(prData[t]||[]).find(r=>r.name.toLowerCase()===n);
    if(f){ document.getElementById('pcRate').value=f.rate; document.getElementById('pcType').value=t; return; }
  }
}
function pcStatus(msg,err){ const el=document.getElementById('pcStatus'); el.textContent=msg||''; el.style.color=err?'#B71C1C':''; }
function pcProgress(p){ const b=document.getElementById('pcBar'); b.style.display=p===null?'none':'block'; if(p!==null) document.getElementById('pcBarFill').style.width=Math.round(p*100)+'%'; }

/* camera */
async function pcStartCamera(){
  if(!navigator.mediaDevices||!navigator.mediaDevices.getUserMedia){ pcStatus('Camera is not available here. Camera access needs HTTPS (or localhost) — you can still use “Upload Photo”.',true); return; }
  try{
    pcStream=await navigator.mediaDevices.getUserMedia({video:{facingMode:{ideal:'environment'},width:{ideal:1920},height:{ideal:1080}},audio:false});
  }catch(err){ pcStatus('Could not open the camera ('+(err.name||'error')+'). Allow camera permission, or use “Upload Photo”.',true); return; }
  const v=document.getElementById('pcVideo'); v.srcObject=pcStream; await v.play().catch(()=>{});
  v.style.display='block'; document.getElementById('pcSnap').style.display='none';
  document.getElementById('pcGuide').style.display='block'; document.getElementById('pcPlaceholder').style.display='none';
  document.getElementById('pcStartBtn').style.display='none'; document.getElementById('pcCaptureBtn').style.display='';
  document.getElementById('pcStopBtn').style.display='';
  pcStatus('Hold the card flat, in good light, then press Capture & Read.');
}
function pcStopCamera(){
  if(pcStream){ pcStream.getTracks().forEach(t=>t.stop()); pcStream=null; }
  const v=document.getElementById('pcVideo'); if(!v) return;
  v.srcObject=null; v.style.display='none'; document.getElementById('pcGuide').style.display='none';
  document.getElementById('pcStartBtn').style.display=''; document.getElementById('pcCaptureBtn').style.display='none'; document.getElementById('pcStopBtn').style.display='none';
  if(document.getElementById('pcSnap').style.display==='none') document.getElementById('pcPlaceholder').style.display='';
}
function pcCapture(){
  const v=document.getElementById('pcVideo'); if(!v.videoWidth){ pcStatus('Camera is still starting — try again.',true); return; }
  const c=document.getElementById('pcSnap'); c.width=v.videoWidth; c.height=v.videoHeight; c.getContext('2d').drawImage(v,0,0);
  c.style.display='block'; v.style.display='none'; document.getElementById('pcGuide').style.display='none';
  pcStopCamera(); c.style.display='block';
  pcRead(c);
}
document.addEventListener('DOMContentLoaded',()=>{
  pcRender();
  document.getElementById('pcUpload').addEventListener('change',ev=>{
    const f=ev.target.files[0]; ev.target.value=''; if(!f) return;
    const img=new Image();
    img.onload=()=>{
      pcStopCamera();
      const c=document.getElementById('pcSnap'); c.width=img.naturalWidth; c.height=img.naturalHeight; c.getContext('2d').drawImage(img,0,0);
      c.style.display='block'; document.getElementById('pcPlaceholder').style.display='none'; URL.revokeObjectURL(img.src);
      pcRead(c);
    };
    img.onerror=()=>pcStatus('That file could not be read as an image.',true);
    img.src=URL.createObjectURL(f);
  });
});

/* OCR */
function pcLoadTesseract(){
  return new Promise((res,rej)=>{
    if(window.Tesseract) return res();
    const sc=document.createElement('script'); sc.src='https://cdn.jsdelivr.net/npm/tesseract.js@5.1.1/dist/tesseract.min.js';
    sc.onload=()=>res(); sc.onerror=()=>rej(new Error('load')); document.head.appendChild(sc);
  });
}
function pcPrep(src){
  const W=1800, sc=W/src.width, c=document.createElement('canvas'); c.width=W; c.height=Math.round(src.height*sc);
  const x=c.getContext('2d'); x.drawImage(src,0,0,c.width,c.height);
  const im=x.getImageData(0,0,c.width,c.height), d=im.data, useR=document.getElementById('pcInk').value==='dark';
  const hist=new Uint32Array(256);
  for(let i=0;i<d.length;i+=4){ const v=useR?d[i]:Math.round(0.299*d[i]+0.587*d[i+1]+0.114*d[i+2]); d[i]=v; hist[v]++; }
  const tot=c.width*c.height; let acc=0,lo=0,hi=255;
  for(let v=0;v<256;v++){acc+=hist[v]; if(acc>tot*0.01){lo=v;break;}}
  acc=0; for(let v=255;v>=0;v--){acc+=hist[v]; if(acc>tot*0.3){hi=v;break;}}
  const rng=Math.max(1,hi-lo);
  for(let i=0;i<d.length;i+=4){ let v=(d[i]-lo)*255/rng; v=v<0?0:v>255?255:v; d[i]=d[i+1]=d[i+2]=v; d[i+3]=255; }
  x.putImageData(im,0,0); return c;
}
function pcSlot(min){ if(min<630) return 0; if(min<750) return 1; if(min<840) return 2; return 3; }  /* AM in / AM out / PM in / PM out */
async function pcRead(canvas){
  pcStatus('Loading reader…'); pcProgress(0.02);
  try{
    await pcLoadTesseract();
    if(!pcWorker){
      pcWorker=await Tesseract.createWorker('eng',1,{logger:m=>{ if(m.status==='recognizing text') pcProgress(0.1+m.progress*0.85); }});
      await pcWorker.setParameters({tessedit_char_whitelist:'0123456789:.',tessedit_pageseg_mode:'11'});
    }
    pcStatus('Reading the card…'); pcProgress(0.1);
    const {data}=await pcWorker.recognize(pcPrep(canvas));
    const found=[];
    (data.words||[]).forEach(w=>{
      const txt=String(w.text||'').trim(); if(!txt) return;
      const cy=(w.bbox.y0+w.bbox.y1)/2, cx=(w.bbox.x0+w.bbox.x1)/2, hh=w.bbox.y1-w.bbox.y0;
      const re=/(\d{1,2})[:.](\d{2})/g; let m, any=false;
      while((m=re.exec(txt))){ const t=pcNormTime(m[1]+':'+m[2]); if(t){found.push({t,cx,cy,hh}); any=true;} }
      if(!any&&/^\d{4}$/.test(txt)){ const t=pcNormTime(txt); if(t) found.push({t,cx,cy,hh}); }
    });
    pcProgress(null);
    if(!found.length){ pcStatus('No times were detected. Try better light, hold the card flat and fill the guide, or enter the times by hand below.',true); return; }
    /* group into rows by y */
    found.sort((a,b)=>a.cy-b.cy);
    const medH=found.map(f=>f.hh).sort((a,b)=>a-b)[Math.floor(found.length/2)]||20;
    const rows=[]; found.forEach(f=>{ const r=rows[rows.length-1]; if(r&&Math.abs(f.cy-r.y)<medH*0.7){ r.items.push(f); r.y=(r.y*(r.items.length-1)+f.cy)/r.items.length; } else rows.push({y:f.cy,items:[f]}); });
    /* row pitch */
    let pitch=0;
    if(rows.length>1){
      const ds=[]; for(let i=1;i<rows.length;i++) ds.push(rows[i].y-rows[i-1].y);
      const mn=Math.min(...ds.filter(x=>x>medH*0.8)); if(isFinite(mn)){ const near=ds.filter(x=>x>=mn&&x<mn*1.5).sort((a,b)=>a-b); pitch=near[Math.floor(near.length/2)]; }
    }
    const start=+document.getElementById('pcSide').value;
    let placed=0;
    rows.forEach((r,i)=>{
      const idx=pitch?Math.round((r.y-rows[0].y)/pitch):i;
      const day=start+idx; if(day<1||day>31) return;
      r.items.sort((a,b)=>a.cx-b.cx);
      const slots=['','','',''];
      r.items.forEach(it=>{ const k=pcSlot(pcMin(it.t)); if(k===3||!slots[k]) slots[k]=it.t; });
      pcData[day]=slots; placed++;
    });
    pcRender();
    pcStatus('Read '+found.length+' time stamp(s) across '+placed+' row(s). Check the grid — if the days are off, use Shift rows, and fix any misread time.');
  }catch(err){
    pcProgress(null);
    pcStatus('The reader could not run ('+(err.message||'error')+'). Check your internet connection (it loads the OCR engine) or enter times by hand.',true);
  }
}

/* send to payroll */
function pcApply(){
  const msg=document.getElementById('pcApplyMsg');
  const name=document.getElementById('pcName').value.trim(), rate=parseFloat(document.getElementById('pcRate').value), type=document.getElementById('pcType').value;
  const bad=[]; if(!name) bad.push('Employee Name'); if(!(rate>=0)||isNaN(rate)) bad.push('Per Hour Rate');
  const t=pcTotals();
  if(bad.length){ msg.innerHTML='<div class="import-msg err">Please fill in: '+bad.join(', ')+'.</div>'; return; }
  if(!t.days&&!t.ot){ msg.innerHTML='<div class="import-msg err">There are no valid time entries to add yet.</div>'; return; }
  const list=prData[type]; const i=list.findIndex(r=>r.name.toLowerCase()===name.toLowerCase());
  const rec={name,rate,days:t.days,ot:t.ot};
  if(i>=0) list[i]=rec; else list.push(rec);
  savePr();
  msg.innerHTML='<div class="import-msg ok">✅ '+esc(name)+' saved to '+PR_RULES[type].label+': '+t.days+' day(s), '+t.ot+' OT hr(s).</div>';
  showPanel('payroll',document.getElementById('sb-payroll-'+type)); setPayrollType(type);
}

/* ═════════════ CASHFLOW FORECAST ═════════════ */
<?php
  $generalLoss = 0;
  foreach ($projects as $p) {
      $pSpent = array_sum(array_column(array_values(array_filter($expenses, fn($e)=>$e['projectCode']===$p['code'])), 'amount'));
      if ($pSpent > $p['budget']) $generalLoss += ($pSpent - $p['budget']);
  }
  $generalProfit = max(0, $totalBudget - $totalUsed);
?>
const plData = {
  generalLoss   : <?= json_encode(round($generalLoss, 2)) ?>,
  generalProfit : <?= json_encode(round($generalProfit, 2)) ?>,
};
function renderPLChart() {
  const loss    = plData.generalLoss;
  const profit  = plData.generalProfit;
  const factor  = Math.max(1, parseFloat(document.getElementById('plGrowthFactor').value) || 1.28);
  const pred    = profit * factor;
  const maxVal  = Math.max(loss, profit, pred, 1);
  const maxPx   = 180;
  const fmt     = v => '₱ ' + Number(v).toLocaleString('en-PH', {minimumFractionDigits:2, maximumFractionDigits:2});
  const setBar = (id, val) => {
    const el = document.getElementById(id);
    el.style.height = '0px';
    requestAnimationFrame(() => setTimeout(() => { el.style.height = Math.max(4, (val / maxVal) * maxPx).toFixed(1) + 'px'; }, 60));
  };
  setBar('pl-loss-bar', loss); setBar('pl-profit-bar', profit); setBar('pl-pred-bar', pred);
  document.getElementById('pl-loss-label').textContent   = fmt(loss);
  document.getElementById('pl-profit-label').textContent = fmt(profit);
  document.getElementById('pl-pred-label').textContent   = fmt(pred);
  document.getElementById('pl-s-loss').textContent   = fmt(loss);
  document.getElementById('pl-s-profit').textContent = fmt(profit);
  document.getElementById('pl-s-pred').textContent   = fmt(pred);
  const net = profit - loss;
  const netEl = document.getElementById('pl-s-net');
  netEl.textContent = fmt(Math.abs(net));
  netEl.style.color = net >= 0 ? '#1B5E20' : '#C62828';
  netEl.previousElementSibling.style.color = net >= 0 ? '#1B5E20' : '#C62828';
  netEl.nextElementSibling.textContent = net >= 0 ? 'Cash surplus after shortfall' : 'Shortfall exceeds available cash';
  netEl.nextElementSibling.style.color = net >= 0 ? '#1B5E20' : '#C62828';
  const grid = document.getElementById('pl-grid');
  grid.innerHTML = '';
  for (let i = 4; i >= 0; i--) {
    const val = (maxVal / 4) * i;
    const div = document.createElement('div');
    div.style.cssText = 'width:100%;border-top:1px dashed #C8DBC9;position:relative;';
    const lbl = document.createElement('span');
    lbl.style.cssText = 'position:absolute;left:-4px;top:-10px;font-size:0.62rem;color:var(--muted);transform:translateX(-100%);white-space:nowrap;font-family:"Poppins",sans-serif;';
    lbl.textContent = val >= 1e6 ? '₱'+(val/1e6).toFixed(1)+'M' : val >= 1e3 ? '₱'+(val/1e3).toFixed(0)+'K' : '₱'+val.toFixed(0);
    div.appendChild(lbl);
    grid.appendChild(div);
  }
}

/* ═════════════ ADMIN ANALYTICS (session data) ═════════════ */
<?php
  $projSpendMap = [];
  foreach ($projects as $p) {
      $projSpendMap[$p['code']] = array_sum(array_column(
          array_values(array_filter($expenses, fn($e) => $e['projectCode'] === $p['code'])), 'amount'));
  }
  $aa_catTotals = [];
  foreach (['Labor','Materials','Equipment','Overhead'] as $cat) {
      $aa_catTotals[$cat] = array_sum(array_column(
          array_values(array_filter($expenses, fn($e) => $e['category'] === $cat)), 'amount'));
  }
  $aa_projList = [];
  foreach ($projects as $p) {
      $spent = $projSpendMap[$p['code']] ?? 0;
      $util  = $p['budget'] > 0 ? round(($spent / $p['budget']) * 100, 1) : 0;
      $aa_projList[] = ['code'=>$p['code'],'name'=>$p['name'],'budget'=>$p['budget'],'spent'=>$spent,
                        'remaining'=>max(0, $p['budget'] - $spent),'util'=>$util,'status'=>$p['status']];
  }
?>
const aaData = <?= json_encode(['catTotals'=>$aa_catTotals,'projList'=>$aa_projList]) ?>;

function loadAdminAnalytics() {
  const fmt = n => n >= 1e6 ? '₱'+(n/1e6).toFixed(2)+'M' : n >= 1e3 ? '₱'+(n/1e3).toFixed(1)+'K' : '₱'+Number(n).toLocaleString('en-PH');
  const d = aaData;

  /* Expense Overview */
  const catColors = {Labor:'#2A6B2F', Materials:'#E07B00', Equipment:'#1565C0', Overhead:'#E53935'};
  const catMax = Math.max(...Object.values(d.catTotals), 1);
  const catSum = Object.values(d.catTotals).reduce((a,b)=>a+b,0);
  document.getElementById('aa-attendance-stats').innerHTML =
    Object.entries(d.catTotals).map(([cat, val]) => {
      const barW = Math.round((val / catMax) * 100);
      const share = catSum>0 ? ((val/catSum)*100).toFixed(1) : '0.0';
      return `<div style="padding:6px 0;border-bottom:1px solid var(--border)">
        <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
          <span style="color:var(--muted);font-size:0.83rem;">${cat}</span>
          <strong style="font-size:0.83rem;">${fmt(val)} · ${share}%</strong>
        </div>
        <div style="height:6px;background:#eee;border-radius:3px;overflow:hidden;">
          <div style="width:${barW}%;height:100%;background:${catColors[cat]||'#999'};border-radius:3px;transition:width 0.8s;"></div>
        </div>
      </div>`;
    }).join('') + `<div style="display:flex;justify-content:space-between;padding-top:10px;font-size:0.88rem;"><span style="color:var(--muted);font-weight:700;text-transform:uppercase;letter-spacing:1px;font-size:0.7rem;">Total Expenses</span><strong>${fmt(catSum)}</strong></div>`;

  /* Project Summary */
  const tbody = document.getElementById('aa-proj-tbody');
  tbody.innerHTML = d.projList.map(p => {
    const barColor = p.util >= 100 ? '#E53935' : p.util >= 85 ? '#E07B00' : '#2A6B2F';
    return `<tr>
      <td style="font-weight:600;font-size:0.78rem;color:var(--muted)">${esc(p.code)}</td>
      <td style="font-weight:600">${esc(p.name)}</td>
      <td style="font-family:'Poppins',sans-serif">${fmt(p.budget)}</td>
      <td>${fmt(p.spent)}</td>
      <td style="color:#2A6B2F">${fmt(p.remaining)}</td>
      <td><div style="display:flex;align-items:center;gap:8px;">
          <div style="flex:1;height:8px;background:#eee;border-radius:4px;overflow:hidden"><div style="width:${Math.min(100,p.util)}%;height:100%;background:${barColor};border-radius:4px;transition:width 0.8s"></div></div>
          <span style="font-size:0.75rem;font-weight:700;color:${barColor}">${p.util}%</span></div></td>
      <td><span class="status-badge status-${esc(p.status)}">${esc(p.status.charAt(0).toUpperCase()+p.status.slice(1))}</span></td>
    </tr>`;
  }).join('');
  document.getElementById('aa-proj-card').style.display = 'block';
  renderPLChart();
}

/* Analytics sub-section switcher */
const AA_SECTIONS=['category','projects','pl'];
function showAaSection(sectionId) {
  if(!AA_SECTIONS.includes(sectionId)) sectionId='category';
  document.querySelectorAll('.aa-section').forEach(s => s.classList.remove('active'));
  document.querySelectorAll('.aa-sub').forEach(n => n.classList.remove('active'));
  const sec = document.getElementById('aasec-' + sectionId);
  if (sec) sec.classList.add('active');
  const sbNav = document.getElementById('sb-aanav-' + sectionId);
  if (sbNav) sbNav.classList.add('active');
  if (sectionId === 'pl') setTimeout(renderPLChart, 60);
  try{sessionStorage.setItem('ddc_aa_section', sectionId);}catch(e){}
}

/* ── Init ── */
document.addEventListener('DOMContentLoaded', () => {
  setPayrollType(prType);              /* renders payroll table; sidebar highlight only if panel is active */
  if(INIT_PANEL==='payroll') document.getElementById('sb-payroll-'+prType).classList.add('active');
  if(INIT_PANEL==='budget-requests') renderBrChart();
  if(INIT_PANEL==='admin-analytics'){
    loadAdminAnalytics();
    let saved='category'; try{saved=sessionStorage.getItem('ddc_aa_section')||'category';}catch(e){}
    showAaSection(saved);
  }
});
</script>
</body>
</html>