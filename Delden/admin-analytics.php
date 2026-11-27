<?php
/**
 * DDC Portal – Unified Analytics API  (api/analytics.php)
 *
 * Endpoints:
 *   GET ?scope=admin          → full admin analytics (projects, payroll, attendance, finance)
 *   GET ?scope=accountant     → accountant analytics (payroll, journal, balance sheet)
 *   GET ?scope=project&id=N  → deep per-project analytics
 *   GET ?scope=predictive     → ML-lite predictive analytics across all data
 */

ini_set('display_errors', '0');
ini_set('log_errors', '1');

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }

register_shutdown_function(function () {
    $err = error_get_last();
    if ($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        if (ob_get_level()) ob_end_clean();
        http_response_code(500);
        echo json_encode(['error' => 'Server error: ' . $err['message']]);
    }
});
ob_start();

require_once __DIR__ . '/../config.php';

/* ══════════════════════════════════════════════════════════════
   HELPERS
══════════════════════════════════════════════════════════════ */
function safe_div(float $a, float $b, float $default = 0): float {
    return $b != 0 ? $a / $b : $default;
}

function jout(mixed $d, int $c = 200): never {
    if (ob_get_level()) ob_end_clean();
    http_response_code($c);
    echo json_encode($d, JSON_UNESCAPED_UNICODE | JSON_NUMERIC_CHECK);
    exit;
}

/* Linear regression: returns [slope, intercept] */
function linear_regression(array $y): array {
    $n = count($y);
    if ($n < 2) return [0, $n === 1 ? $y[0] : 0];
    $xMean = ($n - 1) / 2;
    $yMean = array_sum($y) / $n;
    $num = 0; $den = 0;
    for ($i = 0; $i < $n; $i++) {
        $num += ($i - $xMean) * ($y[$i] - $yMean);
        $den += ($i - $xMean) ** 2;
    }
    $slope     = $den != 0 ? $num / $den : 0;
    $intercept = $yMean - $slope * $xMean;
    return [$slope, $intercept];
}

/* Weighted burn rate (more recent months weighted higher) */
function weighted_burn_rate(array $vals): float {
    $n = count($vals);
    if ($n === 0) return 0;
    $wSum = 0; $total = 0;
    for ($i = 0; $i < $n; $i++) {
        $w     = $i + 1;
        $total += $vals[$i] * $w;
        $wSum  += $w;
    }
    return $wSum > 0 ? $total / $wSum : 0;
}

/* Forecast N future months using regression */
function forecast(array $vals, int $n, int $ahead = 3): array {
    [$slope, $intercept] = linear_regression($vals);
    $out = [];
    for ($i = 1; $i <= $ahead; $i++) {
        $out[] = max(0, round($intercept + $slope * ($n - 1 + $i)));
    }
    return $out;
}

/* Future month labels */
function future_month_labels(int $ahead = 3): array {
    $labels = [];
    $dt = new DateTime('first day of next month');
    for ($i = 0; $i < $ahead; $i++) {
        $labels[] = $dt->format('M Y');
        $dt->modify('+1 month');
    }
    return $labels;
}

/* ══════════════════════════════════════════════════════════════
   DATA LOADERS
══════════════════════════════════════════════════════════════ */

/* ── Projects ── */
function load_projects(): array {
    return db_fetch_all(
        "SELECT id, code, name, manager, budget, used,
                start_date AS startDate, end_date AS endDate,
                status, location, progress, description
         FROM projects ORDER BY id DESC"
    );
}

/* ── Per-project expenses (project_journal_items via project_journal_entries) ── */
function load_project_expenses(int $projectId = 0): array {
    if ($projectId) {
        return db_fetch_all(
            "SELECT pji.id, pje.project_id, pje.entry_date AS date,
                    pji.account AS category, pji.amount, pji.note,
                    pje.budget, pje.remarks
             FROM project_journal_items pji
             JOIN project_journal_entries pje ON pje.id = pji.journal_entry_id
             WHERE pje.project_id = ?
             ORDER BY pje.entry_date",
            'i', [$projectId]
        );
    }
    return db_fetch_all(
        "SELECT pji.id, pje.project_id, pje.entry_date AS date,
                pji.account AS category, pji.amount, pji.note,
                pje.budget, pje.remarks
         FROM project_journal_items pji
         JOIN project_journal_entries pje ON pje.id = pji.journal_entry_id
         ORDER BY pje.entry_date"
    );
}

/* ── General journal entries (non-project) ── */
function load_journal_entries(): array {
    return db_fetch_all(
        "SELECT je.id, je.entry_date AS date, je.budget, je.spent, je.remarks,
                COALESCE(SUM(ei.amount),0) AS total_items
         FROM journal_entries je
         LEFT JOIN expense_items ei ON ei.journal_entry_id = je.id
         GROUP BY je.id
         ORDER BY je.entry_date DESC"
    );
}

function load_expense_items(): array {
    return db_fetch_all(
        "SELECT ei.id, ei.journal_entry_id, je.entry_date AS date,
                ei.account AS category, ei.amount, ei.note
         FROM expense_items ei
         JOIN journal_entries je ON je.id = ei.journal_entry_id
         ORDER BY je.entry_date"
    );
}

/* ── Balance sheet (general) ── */
function load_balance_sheet(): array {
    return db_fetch_all(
        "SELECT bsr.id, bsr.journal_entry_id, je.entry_date AS date,
                bsr.account, bsr.entry_type AS type,
                bsr.debit, bsr.credit, bsr.note
         FROM balance_sheet_rows bsr
         JOIN journal_entries je ON je.id = bsr.journal_entry_id
         ORDER BY je.entry_date"
    );
}

/* ── Balance sheet (project) ── */
function load_project_balance_sheet(int $projectId = 0): array {
    if ($projectId) {
        return db_fetch_all(
            "SELECT pbsr.*, pje.entry_date AS date, pje.project_id
             FROM project_balance_sheet_rows pbsr
             JOIN project_journal_entries pje ON pje.id = pbsr.journal_entry_id
             WHERE pje.project_id = ?
             ORDER BY pje.entry_date",
            'i', [$projectId]
        );
    }
    return db_fetch_all(
        "SELECT pbsr.*, pje.entry_date AS date, pje.project_id
         FROM project_balance_sheet_rows pbsr
         JOIN project_journal_entries pje ON pje.id = pbsr.journal_entry_id
         ORDER BY pje.entry_date"
    );
}

/* ── Employees ── */
function load_employees(): array {
    return db_fetch_all(
        "SELECT id, full_name AS name, department AS dept, position,
                employment_type AS employmentType, status, date_hired AS dateHired,
                hourly_wage AS hourlyWage, hours_worked AS hoursWorked,
                ot_hours AS otHours, sss, phil_health AS philHealth,
                pagibig, other_deductions AS otherDeductions
         FROM employees ORDER BY full_name"
    );
}

/* ── Attendance ── */
function load_attendance(string $from = '', string $to = ''): array {
    if ($from && $to) {
        return db_fetch_all(
            "SELECT a.*, e.full_name AS name, e.department AS dept,
                    p.name AS project_name, p.code AS project_code
             FROM attendance a
             JOIN employees e ON e.id = a.employee_id
             JOIN projects  p ON p.id = a.project_id
             WHERE a.entry_date BETWEEN ? AND ?
             ORDER BY a.entry_date DESC",
            'ss', [$from, $to]
        );
    }
    return db_fetch_all(
        "SELECT a.*, e.full_name AS name, e.department AS dept,
                p.name AS project_name, p.code AS project_code
         FROM attendance a
         JOIN employees e ON e.id = a.employee_id
         JOIN projects  p ON p.id = a.project_id
         ORDER BY a.entry_date DESC
         LIMIT 1000"
    );
}

/* ══════════════════════════════════════════════════════════════
   SCOPE: ADMIN
══════════════════════════════════════════════════════════════ */
function scope_admin(): array {
    $projects   = load_projects();
    $projExp    = load_project_expenses();
    $employees  = load_employees();
    $attendance = load_attendance(
        date('Y-m-d', strtotime('-90 days')),
        date('Y-m-d')
    );

    /* ── Project KPIs ── */
    $totalBudget   = array_sum(array_column($projects, 'budget'));
    $totalUsed     = 0;
    $projectsData  = [];

    foreach ($projects as $p) {
        $pId  = (int)$p['id'];
        $pExp = array_filter($projExp, fn($e) => (int)$e['project_id'] === $pId);
        $spent = array_sum(array_column(array_values($pExp), 'amount'));
        $totalUsed += $spent;
        $util  = safe_div($spent, (float)$p['budget']) * 100;

        /* Monthly spend for this project */
        $monthly = [];
        foreach ($pExp as $e) {
            $mon = substr($e['date'], 0, 7);
            $monthly[$mon] = ($monthly[$mon] ?? 0) + $e['amount'];
        }
        ksort($monthly);
        $monVals  = array_values($monthly);
        $burnRate = weighted_burn_rate($monVals);

        $projectsData[] = [
            'id'          => $pId,
            'code'        => $p['code'],
            'name'        => $p['name'],
            'manager'     => $p['manager'],
            'status'      => $p['status'],
            'budget'      => (float)$p['budget'],
            'spent'       => round($spent, 2),
            'remaining'   => round(max(0, (float)$p['budget'] - $spent), 2),
            'overrun'     => round(max(0, $spent - (float)$p['budget']), 2),
            'utilization' => round($util, 1),
            'progress'    => (int)$p['progress'],
            'burnRate'    => round($burnRate, 2),
            'monthlySpend'=> $monthly,
            'location'    => $p['location'],
            'startDate'   => $p['startDate'],
            'endDate'     => $p['endDate'],
        ];
    }

    /* ── Payroll KPIs ── */
    $activeEmps  = array_filter($employees, fn($e) => $e['status'] === 'Active');
    $totalGross  = 0; $totalNet = 0; $totalDeductions = 0;
    foreach ($activeEmps as $e) {
        $basic = $e['hourlyWage'] * $e['hoursWorked'];
        $ot    = $e['hourlyWage'] * 1.25 * $e['otHours'];
        $gross = $basic + $ot;
        $ded   = $e['sss'] + $e['philHealth'] + $e['pagibig'] + $e['otherDeductions'];
        $totalGross      += $gross;
        $totalDeductions += $ded;
        $totalNet        += ($gross - $ded);
    }

    /* Dept breakdown */
    $depts = [];
    foreach ($employees as $e) {
        $d = $e['dept'];
        if (!isset($depts[$d])) $depts[$d] = ['count' => 0, 'active' => 0, 'grossPay' => 0];
        $depts[$d]['count']++;
        if ($e['status'] === 'Active') {
            $depts[$d]['active']++;
            $gross = $e['hourlyWage'] * $e['hoursWorked'] + $e['hourlyWage'] * 1.25 * $e['otHours'];
            $depts[$d]['grossPay'] = round(($depts[$d]['grossPay'] ?? 0) + $gross, 2);
        }
    }

    /* ── Attendance KPIs ── */
    $presCount  = count(array_filter($attendance, fn($a) => $a['status'] === 'Present'));
    $absCount   = count(array_filter($attendance, fn($a) => $a['status'] === 'Absent'));
    $leaveCount = count(array_filter($attendance, fn($a) => $a['status'] === 'On Leave'));
    $totalHours = array_sum(array_column($attendance, 'hours_worked'));
    $totalOT    = array_sum(array_column($attendance, 'ot_hours'));
    $attendanceRate = safe_div($presCount, $presCount + $absCount + $leaveCount) * 100;

    /* Daily attendance trend (last 30 days) */
    $dailyAtt = [];
    foreach ($attendance as $a) {
        $d = substr($a['entry_date'], 0, 10);
        if (!isset($dailyAtt[$d])) $dailyAtt[$d] = ['present' => 0, 'absent' => 0, 'hours' => 0];
        if ($a['status'] === 'Present') $dailyAtt[$d]['present']++;
        if ($a['status'] === 'Absent')  $dailyAtt[$d]['absent']++;
        $dailyAtt[$d]['hours'] += (float)$a['hours_worked'];
    }
    ksort($dailyAtt);
    $dailyAtt = array_slice($dailyAtt, -30, 30, true);

    /* ── PREDICTIVE: Budget Forecast ── */
    $allMonthly = [];
    foreach ($projExp as $e) {
        $mon = substr($e['date'], 0, 7);
        $allMonthly[$mon] = ($allMonthly[$mon] ?? 0) + $e['amount'];
    }
    ksort($allMonthly);
    $allMonVals      = array_values($allMonthly);
    $globalBurnRate  = weighted_burn_rate($allMonVals);
    $forecastValues  = forecast($allMonVals, count($allMonVals), 6);
    $forecastLabels  = future_month_labels(6);
    $forecastTotal   = array_sum($forecastValues);
    $estCompleteCost = $totalUsed + $forecastTotal;
    $budgetRisk      = $estCompleteCost > $totalBudget ? 'over' : ($estCompleteCost > $totalBudget * 0.9 ? 'warning' : 'on_track');

    /* ── PREDICTIVE: Attendance Forecast ── */
    $dailyPresent = array_column(array_values($dailyAtt), 'present');
    $attForecast  = forecast($dailyPresent, count($dailyPresent), 4);

    /* ── PREDICTIVE: Payroll Trend ── */
    // Group net pay by month using attendance hours
    $payrollMonthly = [];
    foreach ($attendance as $a) {
        $mon = substr($a['entry_date'], 0, 7);
        $payrollMonthly[$mon] = ($payrollMonthly[$mon] ?? 0) + (float)$a['hours_worked'];
    }
    ksort($payrollMonthly);

    return [
        'generatedAt'  => date('c'),
        'scope'        => 'admin',

        'projects' => [
            'list'         => $projectsData,
            'totalBudget'  => round($totalBudget, 2),
            'totalSpent'   => round($totalUsed, 2),
            'totalRemaining'=> round(max(0, $totalBudget - $totalUsed), 2),
            'utilization'  => round(safe_div($totalUsed, $totalBudget) * 100, 1),
            'counts'       => [
                'active'   => count(array_filter($projects, fn($p) => $p['status'] === 'active')),
                'onhold'   => count(array_filter($projects, fn($p) => $p['status'] === 'onhold')),
                'delayed'  => count(array_filter($projects, fn($p) => $p['status'] === 'delayed')),
                'planning' => count(array_filter($projects, fn($p) => $p['status'] === 'planning')),
                'closed'   => count(array_filter($projects, fn($p) => $p['status'] === 'closed')),
                'total'    => count($projects),
            ],
            'monthlyTrend' => [
                'labels' => array_keys($allMonthly),
                'values' => array_values($allMonthly),
            ],
        ],

        'payroll' => [
            'totalEmployees'  => count($employees),
            'activeEmployees' => count($activeEmps),
            'totalGross'      => round($totalGross, 2),
            'totalNet'        => round($totalNet, 2),
            'totalDeductions' => round($totalDeductions, 2),
            'avgNetPay'       => count($activeEmps) > 0 ? round($totalNet / count($activeEmps), 2) : 0,
            'byDept'          => $depts,
            'byType' => [
                'Regular'      => count(array_filter($employees, fn($e) => $e['employmentType'] === 'Regular')),
                'Contractual'  => count(array_filter($employees, fn($e) => $e['employmentType'] === 'Contractual')),
                'Probationary' => count(array_filter($employees, fn($e) => $e['employmentType'] === 'Probationary')),
                'Part-time'    => count(array_filter($employees, fn($e) => $e['employmentType'] === 'Part-time')),
            ],
        ],

        'attendance' => [
            'present'        => $presCount,
            'absent'         => $absCount,
            'onLeave'        => $leaveCount,
            'attendanceRate' => round($attendanceRate, 1),
            'totalHours'     => round($totalHours, 1),
            'totalOT'        => round($totalOT, 1),
            'dailyTrend'     => [
                'labels'  => array_keys($dailyAtt),
                'present' => array_column(array_values($dailyAtt), 'present'),
                'absent'  => array_column(array_values($dailyAtt), 'absent'),
                'hours'   => array_column(array_values($dailyAtt), 'hours'),
            ],
        ],

        'predictive' => [
            'budgetForecast' => [
                'labels'          => $forecastLabels,
                'values'          => $forecastValues,
                'globalBurnRate'  => round($globalBurnRate, 2),
                'estCompleteCost' => round($estCompleteCost, 2),
                'budgetRisk'      => $budgetRisk,
                'historicalLabels'=> array_keys($allMonthly),
                'historicalValues'=> array_values($allMonthly),
            ],
            'attendanceForecast' => [
                'labels' => future_month_labels(4),
                'values' => $attForecast,
            ],
            'overrunRisk' => array_map(fn($p) => [
                'code'         => $p['code'],
                'name'         => $p['name'],
                'utilization'  => $p['utilization'],
                'burnRate'     => $p['burnRate'],
                'risk'         => $p['utilization'] >= 100 ? 'critical' : ($p['utilization'] >= 85 ? 'high' : ($p['utilization'] >= 70 ? 'medium' : 'low')),
            ], $projectsData),
        ],
    ];
}

/* ══════════════════════════════════════════════════════════════
   SCOPE: ACCOUNTANT
══════════════════════════════════════════════════════════════ */
function scope_accountant(): array {
    $employees    = load_employees();
    $journals     = load_journal_entries();
    $expItems     = load_expense_items();
    $bsRows       = load_balance_sheet();
    $projBS       = load_project_balance_sheet();

    /* ── Payroll computations ── */
    $payrollRows = [];
    $totGross = 0; $totNet = 0; $totDed = 0; $totSSS = 0; $totPH = 0; $totPag = 0;
    foreach ($employees as $e) {
        $basic = $e['hourlyWage'] * $e['hoursWorked'];
        $ot    = $e['hourlyWage'] * 1.25 * $e['otHours'];
        $gross = $basic + $ot;
        $ded   = $e['sss'] + $e['philHealth'] + $e['pagibig'] + $e['otherDeductions'];
        $net   = $gross - $ded;
        $totGross += $gross; $totNet += $net; $totDed += $ded;
        $totSSS   += $e['sss']; $totPH += $e['philHealth']; $totPag += $e['pagibig'];
        $payrollRows[] = [
            'id'       => $e['id'],
            'name'     => $e['name'],
            'dept'     => $e['dept'],
            'status'   => $e['status'],
            'gross'    => round($gross, 2),
            'net'      => round($net, 2),
            'ded'      => round($ded, 2),
            'sss'      => $e['sss'],
            'philHealth'=> $e['philHealth'],
            'pagibig'  => $e['pagibig'],
            'otherDed' => $e['otherDeductions'],
        ];
    }

    /* ── Journal monthly trend ── */
    $journalMonthly = [];
    foreach ($journals as $j) {
        $mon = substr($j['date'], 0, 7);
        if (!isset($journalMonthly[$mon])) $journalMonthly[$mon] = ['budget' => 0, 'spent' => 0];
        $journalMonthly[$mon]['budget'] += (float)$j['budget'];
        $journalMonthly[$mon]['spent']  += (float)$j['spent'];
    }
    ksort($journalMonthly);

    /* ── Expense category breakdown ── */
    $catBreakdown = [];
    foreach ($expItems as $e) {
        $cat = $e['category'];
        $catBreakdown[$cat] = ($catBreakdown[$cat] ?? 0) + (float)$e['amount'];
    }
    arsort($catBreakdown);

    /* ── Balance sheet summary ── */
    $totalDebit    = array_sum(array_column($bsRows, 'debit'));
    $totalCredit   = array_sum(array_column($bsRows, 'credit'));
    $projTotalDr   = array_sum(array_column($projBS, 'debit'));
    $projTotalCr   = array_sum(array_column($projBS, 'credit'));

    /* ── Predictive: spending trend ── */
    $spentVals   = array_column(array_values($journalMonthly), 'spent');
    $budgetVals  = array_column(array_values($journalMonthly), 'budget');
    $spentFcast  = forecast($spentVals, count($spentVals), 3);
    $budgetFcast = forecast($budgetVals, count($budgetVals), 3);
    $fcastLabels = future_month_labels(3);

    /* ── Predictive: payroll growth ── */
    // Simulate month-over-month by computing rolling net pay
    $payrollGrowth = []; // placeholder for historical payroll
    $avgGross = count($payrollRows) > 0 ? $totGross / count($payrollRows) : 0;

    /* ── Deduction ratio ── */
    $dedRatio = safe_div($totDed, $totGross) * 100;

    return [
        'generatedAt' => date('c'),
        'scope'       => 'accountant',

        'payroll' => [
            'totalGross'      => round($totGross, 2),
            'totalNet'        => round($totNet, 2),
            'totalDeductions' => round($totDed, 2),
            'totalSSS'        => round($totSSS, 2),
            'totalPhilHealth' => round($totPH, 2),
            'totalPagibig'    => round($totPag, 2),
            'deductionRatio'  => round($dedRatio, 1),
            'employeeCount'   => count($employees),
            'activeCount'     => count(array_filter($employees, fn($e) => $e['status'] === 'Active')),
            'avgGrossPay'     => round($avgGross, 2),
            'rows'            => $payrollRows,
        ],

        'journal' => [
            'entryCount'     => count($journals),
            'totalBudgeted'  => array_sum(array_column($journals, 'budget')),
            'totalSpent'     => array_sum(array_column($journals, 'spent')),
            'monthlyTrend'   => [
                'labels' => array_keys($journalMonthly),
                'budget' => array_column(array_values($journalMonthly), 'budget'),
                'spent'  => array_column(array_values($journalMonthly), 'spent'),
            ],
            'categoryBreakdown' => $catBreakdown,
        ],

        'balanceSheet' => [
            'general' => [
                'totalDebit'  => round($totalDebit, 2),
                'totalCredit' => round($totalCredit, 2),
                'netBalance'  => round($totalDebit - $totalCredit, 2),
                'rowCount'    => count($bsRows),
            ],
            'project' => [
                'totalDebit'  => round($projTotalDr, 2),
                'totalCredit' => round($projTotalCr, 2),
                'netBalance'  => round($projTotalDr - $projTotalCr, 2),
                'rowCount'    => count($projBS),
            ],
            'combined' => [
                'totalDebit'  => round($totalDebit + $projTotalDr, 2),
                'totalCredit' => round($totalCredit + $projTotalCr, 2),
                'netBalance'  => round(($totalDebit + $projTotalDr) - ($totalCredit + $projTotalCr), 2),
            ],
        ],

        'predictive' => [
            'spendingForecast' => [
                'labels'       => $fcastLabels,
                'spentForecast'  => $spentFcast,
                'budgetForecast' => $budgetFcast,
            ],
            'payrollInsights' => [
                'avgGrossPay'      => round($avgGross, 2),
                'deductionRatio'   => round($dedRatio, 1),
                'estimatedNextPayroll' => round($totGross * 1.02, 2), // 2% growth assumption
                'estimatedNetGrowth'   => round($totNet   * 1.015, 2),
            ],
            'budgetVariance' => array_map(function($mon, $data) {
                return [
                    'month'    => $mon,
                    'budget'   => $data['budget'],
                    'spent'    => $data['spent'],
                    'variance' => round($data['budget'] - $data['spent'], 2),
                    'pct'      => round(safe_div($data['spent'], $data['budget']) * 100, 1),
                ];
            }, array_keys($journalMonthly), array_values($journalMonthly)),
        ],
    ];
}

/* ══════════════════════════════════════════════════════════════
   SCOPE: PREDICTIVE (standalone deep-dive)
══════════════════════════════════════════════════════════════ */
function scope_predictive(): array {
    $projects  = load_projects();
    $projExp   = load_project_expenses();
    $employees = load_employees();
    $attendance= load_attendance(date('Y-m-d', strtotime('-180 days')), date('Y-m-d'));
    $journals  = load_journal_entries();

    /* ── Global monthly spend ── */
    $globalMonthly = [];
    foreach ($projExp as $e) {
        $mon = substr($e['date'], 0, 7);
        $globalMonthly[$mon] = ($globalMonthly[$mon] ?? 0) + (float)$e['amount'];
    }
    ksort($globalMonthly);
    $gVals = array_values($globalMonthly);
    [$gSlope, $gIntercept] = linear_regression($gVals);
    $gBurnRate = weighted_burn_rate($gVals);

    /* ── Per-project overrun risk ── */
    $riskMatrix = [];
    foreach ($projects as $p) {
        $pId   = (int)$p['id'];
        $pExp  = array_filter($projExp, fn($e) => (int)$e['project_id'] === $pId);
        $spent = array_sum(array_column(array_values($pExp), 'amount'));
        $budget= (float)$p['budget'];
        $util  = safe_div($spent, $budget) * 100;

        // Monthly for this project
        $pMonthly = [];
        foreach ($pExp as $e) {
            $mon = substr($e['date'], 0, 7);
            $pMonthly[$mon] = ($pMonthly[$mon] ?? 0) + (float)$e['amount'];
        }
        ksort($pMonthly);
        $pVals    = array_values($pMonthly);
        $burnRate = weighted_burn_rate($pVals);

        // Months remaining
        $monthsLeft = 0;
        if (!empty($p['endDate'])) {
            $end   = new DateTime($p['endDate']);
            $now   = new DateTime();
            $diff  = $now->diff($end);
            $monthsLeft = max(0, $diff->y * 12 + $diff->m + ($diff->d > 0 ? 1 : 0));
        }

        $projectedAdditional = $burnRate * $monthsLeft;
        $estFinalCost        = $spent + $projectedAdditional;
        $overrunAmount       = max(0, $estFinalCost - $budget);
        $overrunPct          = safe_div($overrunAmount, $budget) * 100;

        $riskLevel = 'low';
        if ($util >= 100 || $estFinalCost > $budget)           $riskLevel = 'critical';
        elseif ($util >= 85 || $estFinalCost > $budget * 0.95) $riskLevel = 'high';
        elseif ($util >= 70 || $estFinalCost > $budget * 0.85) $riskLevel = 'medium';

        $riskMatrix[] = [
            'code'               => $p['code'],
            'name'               => $p['name'],
            'status'             => $p['status'],
            'budget'             => $budget,
            'spent'              => round($spent, 2),
            'utilization'        => round($util, 1),
            'burnRate'           => round($burnRate, 2),
            'monthsLeft'         => $monthsLeft,
            'estFinalCost'       => round($estFinalCost, 2),
            'overrunAmount'      => round($overrunAmount, 2),
            'overrunPct'         => round($overrunPct, 1),
            'riskLevel'          => $riskLevel,
            'forecastValues'     => forecast($pVals, count($pVals), min($monthsLeft ?: 3, 6)),
            'forecastLabels'     => future_month_labels(min($monthsLeft ?: 3, 6)),
            'monthlyLabels'      => array_keys($pMonthly),
            'monthlyValues'      => $pVals,
        ];
    }

    /* Sort by risk level descending */
    $riskOrder = ['critical' => 0, 'high' => 1, 'medium' => 2, 'low' => 3];
    usort($riskMatrix, fn($a, $b) => ($riskOrder[$a['riskLevel']] ?? 4) <=> ($riskOrder[$b['riskLevel']] ?? 4));

    /* ── Payroll trajectory ── */
    $activeEmps = array_filter($employees, fn($e) => $e['status'] === 'Active');
    $totGross = 0;
    foreach ($activeEmps as $e) {
        $totGross += $e['hourlyWage'] * $e['hoursWorked'] + $e['hourlyWage'] * 1.25 * $e['otHours'];
    }
    $payrollForecast = [];
    for ($i = 1; $i <= 6; $i++) {
        $payrollForecast[] = round($totGross * (1 + 0.015 * $i), 2); // 1.5% monthly growth
    }

    /* ── Attendance risk (absenteeism trend) ── */
    $attDaily = [];
    foreach ($attendance as $a) {
        $d = substr($a['entry_date'], 0, 10);
        if (!isset($attDaily[$d])) $attDaily[$d] = ['present' => 0, 'absent' => 0, 'total' => 0];
        $attDaily[$d]['total']++;
        if ($a['status'] === 'Present') $attDaily[$d]['present']++;
        if ($a['status'] === 'Absent')  $attDaily[$d]['absent']++;
    }
    ksort($attDaily);
    $absentRates = array_map(
        fn($d) => safe_div($d['absent'], $d['total']) * 100,
        array_values($attDaily)
    );
    $avgAbsentRate  = count($absentRates) > 0 ? array_sum($absentRates) / count($absentRates) : 0;
    $absForecast    = forecast($absentRates, count($absentRates), 4);

    return [
        'generatedAt' => date('c'),
        'scope'       => 'predictive',

        'global' => [
            'totalBudget'      => array_sum(array_column($projects, 'budget')),
            'totalSpent'       => array_sum(array_column(array_values($projExp), 'amount')),
            'globalBurnRate'   => round($gBurnRate, 2),
            'spendTrend'       => $gSlope > 0 ? 'increasing' : ($gSlope < 0 ? 'decreasing' : 'stable'),
            'slopePerMonth'    => round($gSlope, 2),
            'historicalLabels' => array_keys($globalMonthly),
            'historicalValues' => $gVals,
            'forecastLabels'   => future_month_labels(6),
            'forecastValues'   => forecast($gVals, count($gVals), 6),
        ],

        'riskMatrix'      => $riskMatrix,
        'payrollForecast' => [
            'currentMonthlyGross' => round($totGross, 2),
            'labels'  => future_month_labels(6),
            'values'  => $payrollForecast,
        ],
        'attendanceRisk'  => [
            'avgAbsentRate'   => round($avgAbsentRate, 1),
            'absentRisk'      => $avgAbsentRate > 20 ? 'high' : ($avgAbsentRate > 10 ? 'medium' : 'low'),
            'forecastLabels'  => future_month_labels(4),
            'forecastAbsence' => $absForecast,
        ],
    ];
}

/* ══════════════════════════════════════════════════════════════
   ROUTE
══════════════════════════════════════════════════════════════ */
$scope = trim($_GET['scope'] ?? 'admin');

try {
    switch ($scope) {
        case 'admin':
            jout(scope_admin());
        case 'accountant':
            jout(scope_accountant());
        case 'predictive':
            jout(scope_predictive());
        case 'project':
            $pid = (int)($_GET['id'] ?? 0);
            if (!$pid) jout(['error' => 'Missing project id'], 422);
            $projects = load_projects();
            $p = array_values(array_filter($projects, fn($pr) => (int)$pr['id'] === $pid));
            if (empty($p)) jout(['error' => 'Project not found'], 404);
            $pExp = load_project_expenses($pid);
            $pBS  = load_project_balance_sheet($pid);
            // Monthly
            $monthly = [];
            foreach ($pExp as $e) {
                $mon = substr($e['date'], 0, 7);
                $monthly[$mon] = ($monthly[$mon] ?? 0) + (float)$e['amount'];
            }
            ksort($monthly);
            $mVals = array_values($monthly);
            $totSpent = array_sum($mVals);
            $budget   = (float)$p[0]['budget'];
            // Category
            $cats = [];
            foreach ($pExp as $e) {
                $c = $e['category'];
                $cats[$c] = ($cats[$c] ?? 0) + (float)$e['amount'];
            }
            jout([
                'project'      => $p[0],
                'totalSpent'   => round($totSpent, 2),
                'utilization'  => round(safe_div($totSpent, $budget) * 100, 1),
                'remaining'    => round(max(0, $budget - $totSpent), 2),
                'burnRate'     => round(weighted_burn_rate($mVals), 2),
                'categories'   => $cats,
                'monthlyTrend' => ['labels' => array_keys($monthly), 'values' => $mVals],
                'forecastValues'=> forecast($mVals, count($mVals), 4),
                'forecastLabels'=> future_month_labels(4),
                'balanceSheet' => [
                    'totalDebit'  => round(array_sum(array_column($pBS, 'debit')), 2),
                    'totalCredit' => round(array_sum(array_column($pBS, 'credit')), 2),
                    'rowCount'    => count($pBS),
                ],
                'expenses' => $pExp,
            ]);
        default:
            jout(['error' => 'Unknown scope'], 400);
    }
} catch (Throwable $e) {
    jout(['error' => $e->getMessage()], 500);
}