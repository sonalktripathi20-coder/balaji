<?php

namespace App\Controllers\Telecaller;

use App\Controllers\BaseController;

class DashboardController extends BaseController
{
    public function index()
    {
        $uid = $this->currentUserId();
        $db  = $this->db;

        $assignedLeads = $db->table('leads')->where('assigned_telecaller_id', $uid)->countAllResults();
        $callsToday    = $db->table('call_logs')->where('telecaller_id', $uid)->like('called_at', date('Y-m-d'), 'after')->countAllResults();
        $pendingCalls  = $db->table('followups')->where(['user_id' => $uid, 'status' => 'Pending'])->countAllResults();
        $converted     = $db->table('call_logs')->where(['telecaller_id' => $uid, 'outcome' => 'Converted'])->countAllResults();

        $leads = $db->table('leads l')
            ->select('l.*, s.name as stage_name, ls.name as source_name')
            ->join('inquiry_stages s', 's.id = l.stage_id', 'left')
            ->join('lead_sources ls', 'ls.id = l.lead_source_id', 'left')
            ->where('l.assigned_telecaller_id', $uid)
            ->orderBy('l.next_followup_at', 'ASC')->limit(10)->get()->getResultArray();

        $recentCalls = $db->table('call_logs cl')
            ->select('cl.*, l.customer_name, l.lead_code')
            ->join('leads l', 'l.id = cl.lead_id', 'left')
            ->where('cl.telecaller_id', $uid)
            ->orderBy('cl.called_at', 'DESC')->limit(8)->get()->getResultArray();

        return $this->renderView('telecaller/dashboard', [
            'pageTitle'    => 'Telecaller Dashboard',
            'pageSubtitle' => 'Lead calling queue, call outcomes & follow-up reminders',
            'counts'       => compact('assignedLeads', 'callsToday', 'pendingCalls', 'converted'),
            'leads'        => $leads,
            'recentCalls'  => $recentCalls,
        ]);
    }
}
