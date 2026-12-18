<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class SmartController extends BaseController
{
    public function matcher()
    {
        return $this->renderView('smart/matcher', [
            'pageTitle'     => 'Smart Property Matching',
            'pageSubtitle'  => 'Automated requirement-to-inventory scoring across budget, location, type & area',
            'locations'     => $this->db->table('locations')->where('is_active', 1)->get()->getResultArray(),
            'propertyTypes' => $this->db->table('property_types')->where('is_active', 1)->get()->getResultArray(),
        ]);
    }

    public function matchAjax()
    {
        $service = (string) ($this->request->getGet('service') ?: 'Buy');
        $budget  = (float) $this->request->getGet('budget');
        $locId   = (int) $this->request->getGet('location_id');
        $typeId  = (int) $this->request->getGet('property_type_id');
        $minArea = (float) $this->request->getGet('min_area');

        $props = $this->db->table('properties p')
            ->select('p.*, l.name as location_name, pt.name as type_name')
            ->join('locations l', 'l.id = p.location_id', 'left')
            ->join('property_types pt', 'pt.id = p.property_type_id', 'left')
            ->where('p.deleted_at', null)
            ->whereIn('p.status', ['Available', 'Reserved'])
            ->get()->getResultArray();

        $results = [];
        foreach ($props as $p) {
            $score = 0;
            $reasons = [];
            if ($p['service_category'] === 'Both' || $p['service_category'] === $service) {
                $score += 25;
                $reasons[] = 'Service match';
            }
            $price = $service === 'Rent' ? (float) $p['expected_rent'] : (float) $p['expected_sale_price'];
            if ($budget > 0 && $price > 0 && $price <= ($budget * 1.15)) {
                $score += 30;
                $reasons[] = 'Within budget';
            } elseif ($budget == 0) {
                $score += 15;
            }
            if ($locId > 0 && (int) $p['location_id'] === $locId) {
                $score += 25;
                $reasons[] = 'Exact location';
            }
            if ($typeId > 0 && (int) $p['property_type_id'] === $typeId) {
                $score += 10;
                $reasons[] = 'Property type';
            }
            if ($minArea > 0 && (float) $p['carpet_area'] >= $minArea) {
                $score += 10;
                $reasons[] = 'Area fits';
            }
            if ($score >= 25) {
                $p['match_score']   = min(100, $score);
                $p['match_reasons'] = implode(' • ', $reasons);
                $results[] = $p;
            }
        }
        usort($results, fn($a, $b) => $b['match_score'] <=> $a['match_score']);
        return $this->jsonSuccess($results);
    }

    public function runAutomationAjax()
    {
        if (! get_setting('enable_auto_reminders', true)) {
            return $this->jsonSuccess(['lead_reminders' => 0, 'agreement_alerts' => 0, 'overdue_tasks' => 0], 'Reminder automation is currently disabled in Platform Settings.');
        }

        $db   = $this->db;
        $now  = date('Y-m-d H:i:s');
        $hrs  = (int) get_setting('lead_inactivity_hours', 48);
        $cutoff = date('Y-m-d H:i:s', strtotime("-{$hrs} hours"));

        // 1. Detect leads without recent follow-ups & overdue callbacks
        $staleLeads = $db->table('leads')
            ->where('status', 'Active')
            ->groupStart()
                ->where('updated_at <', $cutoff)
                ->orWhere('next_followup_at <', $now)
            ->groupEnd()
            ->get()->getResultArray();

        $leadReminders = 0;
        foreach ($staleLeads as $l) {
            $targetUser = (int) ($l['assigned_staff_id'] ?: ($l['assigned_telecaller_id'] ?: 1));
            push_notification($targetUser, "Follow-up Reminder: {$l['lead_code']}", "Lead {$l['customer_name']} ({$l['mobile']}) needs follow-up.", 'Warning', 'lead', (int) $l['id'], '/leads');
            $leadReminders++;
        }

        // 2. Agreement expiry alerts using configurable intervals from system_settings
        $rawIntervals = get_setting('expiry_alert_days', [60, 45, 30, 15, 7]);
        $intervals    = is_array($rawIntervals) ? array_map('intval', $rawIntervals) : array_map('intval', explode(',', (string) $rawIntervals));
        if (empty($intervals)) {
            $intervals = [60, 45, 30, 15, 7];
        }
        rsort($intervals);
        $maxWindow = max($intervals);

        $agRows = $db->table('agreements a')
            ->select('a.*, p.property_code, o.user_id as owner_user_id, t.user_id as tenant_user_id')
            ->join('properties p', 'p.id = a.property_id')
            ->join('owners o', 'o.id = a.owner_id', 'left')
            ->join('tenants t', 't.id = a.tenant_id', 'left')
            ->where('a.end_date !=', null)
            ->whereIn('a.status', ['Active', 'Expiring Soon'])
            ->get()->getResultArray();
        $agCount = 0;
        foreach ($agRows as $ag) {
            $daysLeft = (int) floor((strtotime($ag['end_date']) - strtotime(date('Y-m-d'))) / 86400);
            if ($daysLeft < 0 || $daysLeft > $maxWindow) {
                continue;
            }
            $db->table('agreements')->where('id', $ag['id'])->update(['status' => 'Expiring Soon']);
            foreach ($intervals as $d) {
                $col = "alert_{$d}_sent";
                if ($daysLeft <= $d && (! array_key_exists($col, $ag) || empty($ag[$col]))) {
                    $msg = "Agreement {$ag['agreement_code']} ({$ag['property_code']}) expires in {$daysLeft} days on {$ag['end_date']}.";
                    if (! empty($ag['owner_user_id'])) {
                        push_notification((int) $ag['owner_user_id'], "{$d}-Day Expiry Alert", $msg, 'Expiry', 'agreement', (int) $ag['id'], '/portal', 'WhatsApp', 'Demo Queued');
                    }
                    if (! empty($ag['tenant_user_id'])) {
                        push_notification((int) $ag['tenant_user_id'], "{$d}-Day Expiry Alert", $msg, 'Expiry', 'agreement', (int) $ag['id'], '/portal', 'WhatsApp', 'Demo Queued');
                    }
                    push_notification(1, "Agreement Expiry ({$d}d): {$ag['agreement_code']}", $msg, 'Expiry', 'agreement', (int) $ag['id'], '/agreements');
                    if (array_key_exists($col, $ag)) {
                        $db->table('agreements')->where('id', $ag['id'])->update([$col => 1]);
                    }
                    $agCount++;
                    break;
                }
            }
        }

        // 3. Flag overdue tasks cleanly in MySQL
        $overdueCount = 0;
        $pastTasks = $db->table('tasks')->whereIn('status', ['Pending', 'In Progress'])->where('deadline <', $now)->get()->getResultArray();
        foreach ($pastTasks as $pt) {
            $db->table('tasks')->where('id', $pt['id'])->update(['status' => 'Overdue', 'updated_at' => $now]);
            push_notification((int) $pt['assigned_to'], "Task Overdue: {$pt['task_code']}", "Task '{$pt['title']}' has passed its deadline.", 'Alert', 'task', (int) $pt['id'], '/tasks');
            $overdueCount++;
        }

        log_audit('AUTOMATION_RUN', 'smart', 'automation', null, "Dispatched {$leadReminders} follow-up reminders, {$agCount} agreement expiry alerts, {$overdueCount} overdue task flags");
        return $this->jsonSuccess([
            'lead_reminders'   => $leadReminders,
            'agreement_alerts' => $agCount,
            'overdue_tasks'    => $overdueCount,
        ], "Automation complete: {$leadReminders} lead reminder(s), {$agCount} expiry alert(s) and {$overdueCount} overdue task(s) flagged.");
    }

    public function chatPage()
    {
        return view('smart/chat', [
            'companyName'  => get_setting('company_name', 'Balaji Realty'),
            'companyPhone' => get_setting('company_phone', '+91 22 4890 7700'),
            'companyEmail' => get_setting('company_email', 'desk@balajirealty.com'),
            'aiConfigured' => trim((string) get_setting('ai_api_key', '')) !== '',
        ]);
    }

    public function chatbotAjax()
    {
        try {
            $payload = [];
            $rawBody = trim((string) $this->request->getBody());
            if ($rawBody !== '') {
                $decoded = json_decode($rawBody, true);
                if (is_array($decoded)) {
                    $payload = $decoded;
                }
            }
            $rawQ = trim((string) ($payload['query'] ?? $this->request->getPost('query') ?? ''));
            $q    = strtolower($rawQ);
            if ($q === '') {
                return $this->jsonError('Please enter a question.', 422);
            }

            $db           = $this->db;
            $companyName  = get_setting('company_name', 'Balaji Realty');
            $companyPhone = get_setting('company_phone', '+91 22 4890 7700');
            $companyEmail = get_setting('company_email', 'desk@balajirealty.com');
            $companyAddr  = get_setting('company_address', 'Mumbai');
            $aiKey        = trim((string) get_setting('ai_api_key', ''));
            $role         = $this->currentRole();
            $uid          = $this->currentUserId();

            // Live MySQL inventory summary (public/authorized property facts only)
            $allAvail = $db->table('properties p')
                ->select('p.property_code, p.title, p.bhk, p.carpet_area, p.service_category, p.expected_sale_price, p.expected_rent, p.status, l.name as location_name, z.name as zone_name, pt.name as property_type_name')
                ->join('locations l', 'l.id = p.location_id', 'left')
                ->join('zones z', 'z.id = p.zone_id', 'left')
                ->join('property_types pt', 'pt.id = p.property_type_id', 'left')
                ->where(['p.deleted_at' => null, 'p.status' => 'Available'])
                ->get()->getResultArray();

            $matchedProps = [];
            foreach ($allAvail as $p) {
                $loc  = strtolower((string) ($p['location_name'] ?? ''));
                $zone = strtolower((string) ($p['zone_name'] ?? ''));
                if (($loc !== '' && str_contains($q, $loc)) || ($zone !== '' && str_contains($q, $zone))) {
                    $matchedProps[] = $p;
                }
            }

            $modeLabel = $aiKey !== '' ? 'AI Connected' : 'Demo Mode (Live DB Grounded)';
            $reply     = '';

            // If an External AI API Key is configured, try calling OpenAI-compatible API grounded with DB facts
            if ($aiKey !== '' && function_exists('curl_init')) {
                $aiUrl   = trim((string) get_setting('ai_api_url', 'https://api.openai.com/v1/chat/completions'));
                $aiModel = trim((string) get_setting('ai_model', 'gpt-4o-mini'));
                $invSummary = array_map(fn($p) => "{$p['property_code']}: {$p['title']} in {$p['location_name']} ({$p['service_category']}) Sale " . format_inr_short($p['expected_sale_price']) . " / Rent " . format_inr($p['expected_rent']) . "/mo", array_slice($allAvail, 0, 12));
                $sysPrompt = "You are {$companyName} Assistant. Answer concisely using ONLY these verified database facts. Never invent properties or prices. Available inventory: " . implode('; ', $invSummary) . ". Support desk: {$companyPhone}, {$companyEmail}.";
                $ch = curl_init($aiUrl);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST           => true,
                    CURLOPT_TIMEOUT        => 8,
                    CURLOPT_HTTPHEADER     => [
                        'Content-Type: application/json',
                        'Authorization: Bearer ' . $aiKey,
                    ],
                    CURLOPT_POSTFIELDS => json_encode([
                        'model'    => $aiModel,
                        'messages' => [
                            ['role' => 'system', 'content' => $sysPrompt],
                            ['role' => 'user', 'content' => $rawQ],
                        ],
                        'max_tokens'  => 280,
                        'temperature' => 0.2,
                    ]),
                ]);
                $rawResp  = curl_exec($ch);
                $httpCode = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curlErr  = curl_error($ch);
                curl_close($ch);
                if ($rawResp !== false && $httpCode >= 200 && $httpCode < 300) {
                    $aiData = json_decode($rawResp, true);
                    $aiText = trim((string) ($aiData['choices'][0]['message']['content'] ?? ''));
                    if ($aiText !== '') {
                        return $this->jsonSuccess(['reply' => "[{$modeLabel}]\n{$aiText}", 'mode' => $modeLabel]);
                    }
                } else {
                    log_message('error', 'Chatbot external AI request failed: HTTP {code} - {err}', ['code' => $httpCode, 'err' => $curlErr]);
                }
            }

            // Rule-based Live DB Grounded Engine (always truthful & authorization-aware)
            if (str_contains($q, 'due') || str_contains($q, 'dues') || str_contains($q, 'outstanding') || str_contains($q, 'invoice') || str_contains($q, 'balance') || str_contains($q, 'pending payment')) {
                if (in_array($role, ['super_admin', 'operations'], true)) {
                    $invRow = $db->table('invoices')
                        ->select('COUNT(id) as cnt, COALESCE(SUM(balance_amount), 0) as total_bal')
                        ->whereIn('status', ['Pending', 'Partially Paid', 'Overdue'])
                        ->get()->getRowArray();
                    $overdueCnt = $db->table('invoices')->where('status', 'Overdue')->countAllResults();
                    $reply = "[{$modeLabel}] Active Payment & Rental Dues Summary:\n• Pending/Unpaid Invoices: " . (int) ($invRow['cnt'] ?? 0) . " (Overdue: {$overdueCnt})\n• Total Outstanding Balance: " . format_inr((float) ($invRow['total_bal'] ?? 0)) . "\nOpen 'Invoices & Payments' to review itemized dues or record payments.";
                } elseif ($role === 'tenant' && ($tid = $this->getLinkedTenantId())) {
                    $cid = (int) ($db->table('tenants')->select('customer_id')->where('id', $tid)->get()->getRow()->customer_id ?? 0);
                    $myInv = $db->table('invoices')->where('customer_id', $cid)->whereIn('status', ['Pending', 'Partially Paid', 'Overdue'])->get()->getResultArray();
                    if (empty($myInv)) {
                        $reply = "[{$modeLabel}] Great news! You currently have zero pending or overdue rental dues in our system.";
                    } else {
                        $lines = array_map(fn($i) => "• {$i['invoice_number']}: Balance " . format_inr($i['balance_amount']) . " (Due: {$i['due_date']}, Status: {$i['status']})", $myInv);
                        $reply = "[{$modeLabel}] Your Rental / Invoice Dues:\n" . implode("\n", $lines) . "\nView and download receipts anytime from your Customer Portal (/portal).";
                    }
                } elseif ($role === 'owner' && ($oid = $this->getLinkedOwnerId())) {
                    $cid = (int) ($db->table('owners')->select('customer_id')->where('id', $oid)->get()->getRow()->customer_id ?? 0);
                    $myInv = $db->table('invoices')->where('customer_id', $cid)->whereIn('status', ['Pending', 'Partially Paid', 'Overdue'])->get()->getResultArray();
                    $reply = "[{$modeLabel}] You have " . count($myInv) . " pending invoice(s) linked to your owner account. Open your Owner Portal (/portal) to view rental income, dues, and receipts.";
                } else {
                    $lateFee = get_setting('late_fee_percent', '2');
                    $reply = "[{$modeLabel}] Rental & Payment Dues Policy:\n• Invoices are due by the invoice due date (standard late fee rule: {$lateFee}% as configured).\n• Existing tenants & owners can log into the Customer Self-Service Portal (/portal) to check exact pending dues and download payment receipts.\n• Need help? Call {$companyPhone} or email {$companyEmail}.";
                }
            } elseif (str_contains($q, 'expir') || str_contains($q, 'agreement') || str_contains($q, 'renew')) {
                $cutoff = date('Y-m-d', strtotime('+60 days'));
                if (in_array($role, ['super_admin', 'operations', 'staff'], true)) {
                    $exp = $db->table('agreements a')
                        ->select('a.agreement_code, a.end_date, a.status, p.property_code')
                        ->join('properties p', 'p.id = a.property_id')
                        ->where('a.end_date !=', null)->where('a.end_date <=', $cutoff)
                        ->whereIn('a.status', ['Active', 'Expiring Soon'])
                        ->orderBy('a.end_date', 'ASC')->limit(5)->get()->getResultArray();
                    if (empty($exp)) {
                        $reply = "[{$modeLabel}] No rental agreements are expiring within the next 60 days.";
                    } else {
                        $lines = array_map(fn($a) => "• {$a['agreement_code']} ({$a['property_code']}) — Expires: {$a['end_date']} [{$a['status']}]", $exp);
                        $reply = "[{$modeLabel}] Agreements Expiring Within 60 Days (" . count($exp) . " shown):\n" . implode("\n", $lines);
                    }
                } else {
                    $reply = "[{$modeLabel}] Rental Agreement & Renewal Policy:\n• {$companyName} sends automated expiry alerts at 60, 45, 30, 15, and 7 days before expiry.\n• Logged-in Tenants/Owners can check exact agreement dates and submit renewal requests in the Self-Service Portal (/portal).";
                }
            } elseif (str_contains($q, 'lead') || str_contains($q, 'inquir')) {
                if (in_array($role, ['super_admin', 'operations', 'staff', 'telecaller'], true)) {
                    $lBuilder = $db->table('leads')->where('status', 'Active');
                    if (in_array($role, ['staff', 'telecaller'], true)) {
                        $lBuilder->groupStart()->where('assigned_staff_id', $uid)->orWhere('assigned_telecaller_id', $uid)->groupEnd();
                    }
                    $cnt = $lBuilder->countAllResults();
                    $reply = "[{$modeLabel}] There are currently {$cnt} active inquiry/lead record(s) in your authorized scope. Open Leads & Inquiries for full pipeline stages.";
                } else {
                    $reply = "[{$modeLabel}] To submit a property inquiry or schedule a callback from our advisory team, contact {$companyPhone} or {$companyEmail}.";
                }
            } elseif (! empty($matchedProps)) {
                $lines = array_map(fn($p) => "• {$p['property_code']}: {$p['title']} ({$p['location_name']}) — Sale " . format_inr_short($p['expected_sale_price']) . ' / Rent ' . format_inr($p['expected_rent']) . '/mo', $matchedProps);
                $reply = "[{$modeLabel}] Available properties matching that location in MySQL:\n" . implode("\n", $lines);
            } elseif (str_contains($q, 'location') || str_contains($q, 'where') || str_contains($q, 'area') || str_contains($q, 'zone')) {
                $locs = $db->table('locations l')
                    ->select('l.name, z.name as zone_name, COUNT(p.id) as prop_cnt')
                    ->join('zones z', 'z.id = l.zone_id', 'left')
                    ->join('properties p', "p.location_id = l.id AND p.deleted_at IS NULL AND p.status = 'Available'", 'left')
                    ->where('l.is_active', 1)->groupBy('l.id')->get()->getResultArray();
                $lines = array_map(fn($l) => "• {$l['name']} ({$l['zone_name']}): {$l['prop_cnt']} available", array_slice($locs, 0, 8));
                $reply = "[{$modeLabel}] Active {$companyName} Property Locations:\n" . implode("\n", $lines);
            } elseif (str_contains($q, 'rental') || str_contains($q, 'rent')) {
                $rentals = array_values(array_filter($allAvail, fn($p) => in_array($p['service_category'], ['Rent', 'Both'], true) && (float) $p['expected_rent'] > 0));
                if (empty($rentals)) {
                    $reply = "[{$modeLabel}] No rental units are marked Available right now. Reach us at {$companyPhone} for upcoming lease inventory.";
                } else {
                    $lines = array_map(fn($p) => "• {$p['property_code']}: {$p['title']} ({$p['location_name']}) — Rent: " . format_inr($p['expected_rent']) . '/mo', array_slice($rentals, 0, 6));
                    $reply = "[{$modeLabel}] Available Rental Properties (" . count($rentals) . "):\n" . implode("\n", $lines);
                }
            } elseif (str_contains($q, 'sale') || str_contains($q, 'buy')) {
                $sales = array_values(array_filter($allAvail, fn($p) => in_array($p['service_category'], ['Buy', 'Both'], true) && (float) $p['expected_sale_price'] > 0));
                if (empty($sales)) {
                    $reply = "[{$modeLabel}] No sale units are marked Available right now. Contact {$companyPhone} for private listings.";
                } else {
                    $lines = array_map(fn($p) => "• {$p['property_code']}: {$p['title']} ({$p['location_name']}) — Sale: " . format_inr_short($p['expected_sale_price']), array_slice($sales, 0, 6));
                    $reply = "[{$modeLabel}] Available Sale Properties (" . count($sales) . "):\n" . implode("\n", $lines);
                }
            } elseif (str_contains($q, 'available') || str_contains($q, 'property') || str_contains($q, 'properties') || str_contains($q, 'price')) {
                if (empty($allAvail)) {
                    $reply = "[{$modeLabel}] There are currently no properties marked Available. Contact our desk at {$companyPhone} for upcoming inventory.";
                } else {
                    $lines = array_map(fn($p) => "• {$p['property_code']}: {$p['title']} ({$p['location_name']}) — Rent: " . format_inr($p['expected_rent']) . '/mo | Sale: ' . format_inr_short($p['expected_sale_price']), array_slice($allAvail, 0, 5));
                    $reply = "[{$modeLabel}] Currently Available Properties (" . count($allAvail) . "):\n" . implode("\n", $lines);
                }
            } elseif (str_contains($q, 'document') || str_contains($q, 'kyc')) {
                $docTypes = array_column($db->table('document_types')->where('is_active', 1)->get()->getResultArray(), 'name');
                $docList  = ! empty($docTypes) ? implode(', ', $docTypes) : 'PAN Card, Masked Aadhaar Card, Address Proof, Leave & License / Sale Agreement, Society NOC';
                $reply    = "[{$modeLabel}] Required KYC & Property Documents:\n• Standard KYC & Transaction Documents: {$docList}.";
            } elseif (str_contains($q, 'service') || str_contains($q, 'company') || str_contains($q, 'about')) {
                $svcs = array_column($db->table('service_types')->where('is_active', 1)->get()->getResultArray(), 'name');
                $svcText = ! empty($svcs) ? implode(', ', $svcs) : 'Buy, Sell, Rent & Lease Management';
                $reply = "[{$modeLabel}] {$companyName} Services: {$svcText}, Corporate Leasing, Property Inspections & Maintenance, Verified Agreements & Tax Invoicing, and Channel Partner Referrals.";
            } elseif (str_contains($q, 'visit') || str_contains($q, 'schedule')) {
                $reply = "[{$modeLabel}] To schedule a site visit, share your preferred property code and date with our team at {$companyPhone} or {$companyEmail}, or submit an inquiry via our advisory desk.";
            } elseif (str_contains($q, 'payment') || str_contains($q, 'procedure') || str_contains($q, 'pay')) {
                $reply = "[{$modeLabel}] Payment Procedures: We accept NEFT/RTGS/IMPS, UPI, and Cheque against official GST Tax Invoices issued by {$companyName}. Every payment generates an official PDF Receipt.";
            } elseif (str_contains($q, 'contact') || str_contains($q, 'address') || str_contains($q, 'phone') || str_contains($q, 'human') || str_contains($q, 'support')) {
                $reply = "[{$modeLabel}] {$companyName} Support Desk:\n• Phone: {$companyPhone}\n• Email: {$companyEmail}\n• Office: {$companyAddr}";
            } else {
                $reply = "[{$modeLabel}] I can help with real-time property availability, rental or sale pricing, locations, rental/payment dues, agreement expiry, required KYC documents, site visit scheduling, or company services. For personal assistance, reach human support at {$companyPhone} or {$companyEmail}.";
            }

            return $this->jsonSuccess(['reply' => $reply, 'mode' => $modeLabel]);
        } catch (\Throwable $e) {
            log_message('error', 'Chatbot endpoint error: {msg}', ['msg' => $e->getMessage()]);
            return $this->jsonError('Unable to process your request right now. Please try again or contact support.', 500);
        }
    }

    public function markNotificationsRead()
    {
        $this->db->table('notifications')
            ->where('user_id', $this->currentUserId())
            ->where('is_read', 0)
            ->update(['is_read' => 1, 'read_at' => date('Y-m-d H:i:s')]);
        return $this->jsonSuccess([], 'All notifications marked read.');
    }

    public function markSingleNotificationRead(int $id)
    {
        $row = $this->db->table('notifications')->where('id', $id)->get()->getRowArray();
        if (! $row || (int) $row['user_id'] !== $this->currentUserId()) {
            return $this->jsonError('Notification not found or access denied.', 403);
        }
        $this->db->table('notifications')->where(['id' => $id, 'user_id' => $this->currentUserId()])->update([
            'is_read' => 1,
            'read_at' => date('Y-m-d H:i:s'),
        ]);
        return $this->jsonSuccess([], 'Notification marked as read.');
    }
}
