<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class AnalyticsController extends BaseController
{
    public function profitLoss()
    {
        $db = $this->db;
        $fy = trim((string) ($this->request->getGet('fy') ?: get_setting('financial_year', '2026-27')));

        // Actual MySQL aggregates
        $totalBilled     = (float) ($db->table('invoices')->whereNotIn('status', ['Cancelled', 'Refunded'])->selectSum('total_amount')->get()->getRow()->total_amount ?? 0);
        $totalCollected  = (float) ($db->table('payments')->where('is_refund', 0)->selectSum('amount')->get()->getRow()->amount ?? 0);
        $pendingPayments = (float) ($db->table('invoices')->whereNotIn('status', ['Cancelled', 'Refunded'])->selectSum('balance_amount')->get()->getRow()->balance_amount ?? 0);
        $dealRevenue     = (float) ($db->table('invoices')->whereIn('category', ['Property Sale Invoice', 'Service Invoice'])->whereNotIn('status', ['Cancelled', 'Refunded'])->selectSum('total_amount')->get()->getRow()->total_amount ?? 0);
        $rentalIncome    = (float) ($db->table('invoices')->where('category', 'Rental Invoice')->whereNotIn('status', ['Cancelled', 'Refunded'])->selectSum('total_amount')->get()->getRow()->total_amount ?? 0);
        $totalExpenses   = (float) ($db->table('expenses')->where('approval_status !=', 'Rejected')->selectSum('amount')->get()->getRow()->amount ?? 0);
        $partnerComms    = (float) ($db->table('commissions')->where('approval_status !=', 'Rejected')->selectSum('net_payable')->get()->getRow()->net_payable ?? 0);
        $paidComms       = (float) ($db->table('commissions')->where('payout_status', 'Paid')->selectSum('net_payable')->get()->getRow()->net_payable ?? 0);

        $netProfitCash   = $totalCollected - $totalExpenses - $paidComms;
        $netProfitAccrual = $totalBilled - $totalExpenses - $partnerComms;

        // Monthly P&L (last 6 months)
        $monthly = [];
        for ($i = 5; $i >= 0; $i--) {
            $ym  = date('Y-m', strtotime("-{$i} months"));
            $lbl = date('M Y', strtotime("-{$i} months"));
            $col = (float) ($db->table('payments')->where('is_refund', 0)->like('payment_date', $ym, 'after')->selectSum('amount')->get()->getRow()->amount ?? 0);
            $inv = (float) ($db->table('invoices')->whereNotIn('status', ['Cancelled', 'Refunded'])->like('issue_date', $ym, 'after')->selectSum('total_amount')->get()->getRow()->total_amount ?? 0);
            $exp = (float) ($db->table('expenses')->where('approval_status !=', 'Rejected')->like('expense_date', $ym, 'after')->selectSum('amount')->get()->getRow()->amount ?? 0);
            $com = (float) ($db->table('commissions')->where('payout_status', 'Paid')->like('paid_at', $ym, 'after')->selectSum('net_payable')->get()->getRow()->net_payable ?? 0);
            $monthly[] = [
                'month'       => $lbl,
                'billed'      => $inv,
                'collected'   => $col,
                'expenses'    => $exp,
                'commissions' => $com,
                'net_cash'    => $col - $exp - $com,
            ];
        }

        // Financial year comparison
        $fyRows = $db->table('invoices')
            ->select('financial_year, COUNT(id) as inv_count, COALESCE(SUM(total_amount),0) as billed, COALESCE(SUM(paid_amount),0) as collected, COALESCE(SUM(balance_amount),0) as pending')
            ->whereNotIn('status', ['Cancelled', 'Refunded'])
            ->groupBy('financial_year')
            ->orderBy('financial_year', 'DESC')
            ->get()->getResultArray();

        return $this->renderView('admin/profit_loss', [
            'pageTitle'    => 'Profit & Loss Financial Analytics',
            'pageSubtitle' => 'Real MySQL breakdown of deal revenue, rental income, collections, expenses & partner commissions',
            'fy'           => $fy,
            'summary'      => compact(
                'totalBilled', 'totalCollected', 'pendingPayments', 'dealRevenue',
                'rentalIncome', 'totalExpenses', 'partnerComms', 'paidComms',
                'netProfitCash', 'netProfitAccrual'
            ),
            'monthly'      => $monthly,
            'fyRows'       => $fyRows,
        ]);
    }

    public function scorecard()
    {
        $db = $this->db;
        $staff = $db->table('users u')
            ->select('u.id, u.full_name, u.email, r.name as role_name, sp.staff_code, sp.department')
            ->join('roles r', 'r.id = u.role_id')
            ->join('staff_profiles sp', 'sp.user_id = u.id', 'left')
            ->whereIn('r.slug', ['staff', 'telecaller', 'operations'])
            ->where('u.deleted_at', null)
            ->orderBy('u.id', 'ASC')->get()->getResultArray();

        $cards = [];
        foreach ($staff as $s) {
            $uid = (int) $s['id'];
            $tasksAssigned  = $db->table('tasks')->where('assigned_to', $uid)->countAllResults();
            $tasksCompleted = $db->table('tasks')->where(['assigned_to' => $uid, 'status' => 'Completed'])->countAllResults();
            $tasksOverdue   = $db->table('tasks')->where('assigned_to', $uid)->whereIn('status', ['Overdue', 'Escalated'])->countAllResults();
            $completionRate = $tasksAssigned > 0 ? round(($tasksCompleted / $tasksAssigned) * 100, 1) : 100.0;

            $leadsHandled = $db->table('leads')->groupStart()->where('assigned_staff_id', $uid)->orWhere('assigned_telecaller_id', $uid)->groupEnd()->countAllResults();
            $followupsDone = $db->table('followups')->where(['user_id' => $uid, 'status' => 'Completed'])->countAllResults();
            $callsMade = $db->table('call_logs')->where('telecaller_id', $uid)->countAllResults();
            $conversions = $db->table('leads')->where('status', 'Converted')->groupStart()->where('assigned_staff_id', $uid)->orWhere('assigned_telecaller_id', $uid)->groupEnd()->countAllResults();
            $dealsHandled = $db->table('deals')->where('assigned_staff_id', $uid)->countAllResults();
            $dealVolume   = (float) ($db->table('deals')->where('assigned_staff_id', $uid)->selectSum('deal_amount')->get()->getRow()->deal_amount ?? 0);

            $cards[] = array_merge($s, compact(
                'tasksAssigned', 'tasksCompleted', 'tasksOverdue', 'completionRate',
                'leadsHandled', 'followupsDone', 'callsMade', 'conversions',
                'dealsHandled', 'dealVolume'
            ));
        }

        // Monthly activity trend (last 6 months: deals closed + calls made + tasks completed)
        $trendLabels = [];
        $trendDeals  = [];
        $trendCalls  = [];
        for ($i = 5; $i >= 0; $i--) {
            $ym = date('Y-m', strtotime("-{$i} months"));
            $trendLabels[] = date('M Y', strtotime("-{$i} months"));
            $trendDeals[]  = $db->table('deals')->like('deal_date', $ym, 'after')->countAllResults();
            $trendCalls[]  = $db->table('call_logs')->like('called_at', $ym, 'after')->countAllResults();
        }

        return $this->renderView('admin/scorecard', [
            'pageTitle'    => 'Staff Performance Scorecard',
            'pageSubtitle' => 'Live MySQL productivity metrics across tasks, leads, calls & deals',
            'cards'        => $cards,
            'trend'        => ['labels' => $trendLabels, 'deals' => $trendDeals, 'calls' => $trendCalls],
        ]);
    }
}
