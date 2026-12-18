<?php

if (! function_exists('current_user')) {
    function current_user(): ?array
    {
        $user = session('auth_user');
        return is_array($user) ? $user : null;
    }
}

if (! function_exists('user_role')) {
    function user_role(): string
    {
        return (string) (session('auth_user.role_slug') ?? '');
    }
}

if (! function_exists('is_super_admin')) {
    function is_super_admin(): bool
    {
        return user_role() === 'super_admin';
    }
}

if (! function_exists('is_module_enabled')) {
    function is_module_enabled(string $moduleSlug): bool
    {
        static $modCache = null;
        if ($modCache === null) {
            $modCache = [];
            try {
                $db = \Config\Database::connect();
                if ($db->tableExists('modules')) {
                    foreach ($db->table('modules')->get()->getResultArray() as $m) {
                        $modCache[$m['slug']] = ((int) $m['is_active'] === 1);
                    }
                }
            } catch (\Throwable $e) {
                log_message('error', 'is_module_enabled DB error: ' . $e->getMessage());
            }
        }
        if (array_key_exists($moduleSlug, $modCache)) {
            return $modCache[$moduleSlug];
        }
        return true;
    }
}

if (! function_exists('effective_permissions')) {
    function effective_permissions(): array
    {
        $user = current_user();
        if (! $user || empty($user['id'])) {
            return [];
        }
        $uid    = (int) $user['id'];
        $roleId = (int) ($user['role_id'] ?? 0);

        static $permCache = [];
        $key = $uid . ':' . $roleId;
        if (isset($permCache[$key]) && ENVIRONMENT !== 'testing') {
            return $permCache[$key];
        }

        try {
            $db = \Config\Database::connect();
            $rolePerms = $db->table('role_permissions rp')
                ->select('p.id, p.slug')
                ->join('permissions p', 'p.id = rp.permission_id')
                ->where('rp.role_id', $roleId)
                ->get()->getResultArray();
            $set = [];
            foreach ($rolePerms as $rp) {
                $set[(int) $rp['id']] = $rp['slug'];
            }
            $userOverrides = $db->table('user_permissions up')
                ->select('p.id, p.slug, up.allowed')
                ->join('permissions p', 'p.id = up.permission_id')
                ->where('up.user_id', $uid)
                ->get()->getResultArray();
            foreach ($userOverrides as $uo) {
                if ((int) $uo['allowed'] === 1) {
                    $set[(int) $uo['id']] = $uo['slug'];
                } else {
                    unset($set[(int) $uo['id']]);
                }
            }
            $permCache[$key] = array_values($set);
            return $permCache[$key];
        } catch (\Throwable $e) {
            log_message('error', 'effective_permissions DB error: ' . $e->getMessage());
            return session('auth_permissions') ?? [];
        }
    }
}

if (! function_exists('has_permission')) {
    function has_permission(string $slug): bool
    {
        if (is_super_admin()) {
            return true;
        }
        $parts = explode('.', $slug, 2);
        $mod   = $parts[0] ?? '';
        if ($mod !== '' && ! is_module_enabled($mod)) {
            return false;
        }
        return in_array($slug, effective_permissions(), true);
    }
}

if (! function_exists('get_setting')) {
    function get_setting(string $key, $default = null)
    {
        static $cache = null;
        if ($cache === null) {
            $cache = [];
            try {
                $db = \Config\Database::connect();
                $rows = $db->table('system_settings')->get()->getResultArray();
                foreach ($rows as $r) {
                    $val = $r['setting_value'];
                    if ($r['value_type'] === 'number') {
                        $val = is_numeric($val) ? (strpos((string) $val, '.') !== false ? (float) $val : (int) $val) : $val;
                    } elseif ($r['value_type'] === 'boolean') {
                        $val = ($val === '1' || $val === 'true' || $val === true);
                    } elseif ($r['value_type'] === 'json') {
                        $decoded = json_decode((string) $val, true);
                        $val = $decoded !== null ? $decoded : $val;
                    }
                    $cache[$r['setting_key']] = $val;
                }
            } catch (\Throwable $e) {
                // Fallback during CLI / migration
            }
        }
        return array_key_exists($key, $cache) ? $cache[$key] : $default;
    }
}

if (! function_exists('format_inr')) {
    function format_inr($amount, bool $withSymbol = true): string
    {
        $num = (float) ($amount ?? 0);
        $negative = $num < 0;
        $num = abs($num);
        $decimal = '';
        if (fmod($num, 1) > 0.001) {
            $decimal = '.' . substr(number_format($num, 2, '.', ''), -2);
        }
        $intPart = (string) floor($num);
        if (strlen($intPart) > 3) {
            $lastThree = substr($intPart, -3);
            $restUnits = substr($intPart, 0, -3);
            $restUnits = preg_replace('/\B(?=(\d{2})+(?!\d))/', ',', $restUnits);
            $formatted = $restUnits . ',' . $lastThree;
        } else {
            $formatted = $intPart;
        }
        $prefix = ($negative ? '-' : '') . ($withSymbol ? '₹' : '');
        return $prefix . $formatted . $decimal;
    }
}

if (! function_exists('format_inr_short')) {
    function format_inr_short($amount): string
    {
        $num = (float) ($amount ?? 0);
        if ($num >= 10000000) {
            return '₹' . number_format($num / 10000000, 2) . ' Cr';
        }
        if ($num >= 100000) {
            return '₹' . number_format($num / 100000, 2) . ' L';
        }
        return format_inr($num);
    }
}

if (! function_exists('status_badge')) {
    function status_badge(?string $status): string
    {
        $status = (string) ($status ?? 'Unknown');
        $map = [
            'Available'          => 'success',
            'Active'             => 'success',
            'Verified'           => 'success',
            'Approved'           => 'success',
            'Paid'               => 'success',
            'Completed'          => 'success',
            'Deal Successful'    => 'success',
            'Converted'          => 'success',
            'Confirmed'          => 'success',
            'Resolved'           => 'success',
            'Reconciled'         => 'success',
            'Rented'             => 'primary',
            'In Progress'        => 'primary',
            'Interested'         => 'primary',
            'Opportunity'        => 'primary',
            'Booking'            => 'info',
            'Negotiation'        => 'info',
            'Documentation'      => 'info',
            'Submitted'          => 'info',
            'Contacted'          => 'info',
            'Scheduled'          => 'info',
            'Reserved'           => 'warning',
            'Pending'            => 'warning',
            'Partially Paid'     => 'warning',
            'Expiring Soon'      => 'warning',
            'Under Maintenance'  => 'warning',
            'Site Visit Scheduled' => 'warning',
            'Hot'                => 'danger',
            'Urgent'             => 'danger',
            'Overdue'            => 'danger',
            'Escalated'          => 'danger',
            'Rejected'           => 'danger',
            'Declined'           => 'danger',
            'Cancelled'          => 'danger',
            'Deal Unsuccessful'  => 'danger',
            'Unsuccessful'       => 'danger',
            'Expired'            => 'danger',
            'Terminated'         => 'danger',
            'Sold'               => 'dark',
            'Inactive'           => 'secondary',
            'On Hold'            => 'secondary',
            'Deal On Hold'       => 'secondary',
            'Warm'               => 'warning',
            'Cold'               => 'secondary',
        ];
        $cls = $map[$status] ?? 'secondary';
        return '<span class="badge bg-' . esc($cls) . '-subtle text-' . esc($cls) . ' border border-' . esc($cls) . '-subtle fw-medium px-2 py-1">' . esc($status) . '</span>';
    }
}

if (! function_exists('log_audit')) {
    function log_audit(string $action, string $module, ?string $entityType = null, ?int $entityId = null, string $description = '', $oldVals = null, $newVals = null): void
    {
        try {
            $db = \Config\Database::connect();
            $user = current_user();
            $req = service('request');
            $db->table('audit_logs')->insert([
                'user_id'         => $user['id'] ?? null,
                'user_name'       => $user['full_name'] ?? 'System',
                'role_slug'       => $user['role_slug'] ?? 'system',
                'action'          => strtoupper($action),
                'module'          => $module,
                'entity_type'     => $entityType,
                'entity_id'       => $entityId,
                'description'     => $description,
                'old_values_json' => $oldVals !== null ? json_encode($oldVals) : null,
                'new_values_json' => $newVals !== null ? json_encode($newVals) : null,
                'ip_address'      => $req->getIPAddress(),
                'user_agent'      => substr((string) $req->getUserAgent(), 0, 250),
                'created_at'      => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Audit log failed: ' . $e->getMessage());
        }
    }
}

if (! function_exists('push_notification')) {
    function push_notification(int $userId, string $title, string $message, string $type = 'Info', ?string $refType = null, ?int $refId = null, ?string $actionUrl = null, string $channel = 'In-App', string $deliveryStatus = 'Sent'): void
    {
        try {
            $db = \Config\Database::connect();
            $db->table('notifications')->insert([
                'user_id'         => $userId,
                'title'           => $title,
                'message'         => $message,
                'type'            => $type,
                'channel'         => $channel,
                'reference_type'  => $refType,
                'reference_id'    => $refId,
                'action_url'      => $actionUrl,
                'is_read'         => 0,
                'delivery_status' => $deliveryStatus,
                'created_at'      => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Notification push failed: ' . $e->getMessage());
        }
    }
}

if (! function_exists('generate_code')) {
    function generate_code(string $prefix, string $table, string $column = 'code', int $pad = 4): string
    {
        $db = \Config\Database::connect();
        $row = $db->table($table)->select('MAX(id) as max_id')->get()->getRowArray();
        $next = ((int) ($row['max_id'] ?? 0)) + 1;
        return $prefix . '-' . str_pad((string) $next, $pad, '0', STR_PAD_LEFT);
    }
}

if (! function_exists('safe_upload')) {
    function safe_upload($file, string $subFolder, array $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'pdf']): ?array
    {
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }
        $maxMb = (int) get_setting('max_upload_mb', 10);
        if ($file->getSizeByUnit('mb') > $maxMb) {
            throw new \RuntimeException("File exceeds maximum allowed size of {$maxMb} MB.");
        }
        $ext = strtolower($file->getExtension() ?: $file->guessExtension() ?: '');
        if (! in_array($ext, $allowedExt, true)) {
            throw new \RuntimeException("Invalid file type (.{$ext}). Allowed: " . implode(', ', $allowedExt));
        }
        $targetDir = FCPATH . 'uploads/' . trim($subFolder, '/');
        if (! is_dir($targetDir)) {
            mkdir($targetDir, 0775, true);
        }
        $newName = $file->getRandomName();
        $file->move($targetDir, $newName);
        return [
            'file_name' => $file->getClientName(),
            'file_path' => 'uploads/' . trim($subFolder, '/') . '/' . $newName,
        ];
    }
}
