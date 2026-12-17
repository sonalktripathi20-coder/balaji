<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>
<div class="erp-card p-3 mb-3">
    <form id="matcherForm" class="row g-2 align-items-end">
        <div class="col-md-2"><label class="form-label small fw-semibold">Preference</label><select id="m_service" class="form-select form-select-sm"><option>Buy</option><option>Rent</option></select></div>
        <div class="col-md-3"><label class="form-label small fw-semibold">Location</label><select id="m_loc" class="form-select form-select-sm"><option value="">Any Location</option><?php foreach ($locations as $l): ?><option value="<?= (int)$l['id'] ?>"><?= esc($l['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Property Type</label><select id="m_type" class="form-select form-select-sm"><option value="">Any Type</option><?php foreach ($propertyTypes as $pt): ?><option value="<?= (int)$pt['id'] ?>"><?= esc($pt['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Max Budget (INR)</label><input type="number" id="m_budget" class="form-control form-control-sm" placeholder="e.g. 70000000"></div>
        <div class="col-md-2"><label class="form-label small fw-semibold">Min Area (SqFt)</label><input type="number" id="m_area" class="form-control form-control-sm" placeholder="e.g. 800"></div>
        <div class="col-md-1"><button type="submit" class="btn btn-sm btn-navy w-100">Match</button></div>
    </form>
</div>

<div class="erp-card p-3">
    <h6 class="fw-bold mb-2">Recommended Property Matches</h6>
    <div class="table-responsive">
        <table class="table table-sm table-hover mb-0">
            <thead><tr><th>Match %</th><th>Property</th><th>Location</th><th>Area</th><th>Pricing</th><th>Reasons</th></tr></thead>
            <tbody id="matchTbody"><tr><td colspan="6" class="text-center text-muted py-4">Run a requirement search above.</td></tr></tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
async function runMatch(e) {
    if (e) e.preventDefault();
    const p = new URLSearchParams({
        service: document.getElementById('m_service').value,
        location_id: document.getElementById('m_loc').value,
        property_type_id: document.getElementById('m_type').value,
        budget: document.getElementById('m_budget').value,
        min_area: document.getElementById('m_area').value
    });
    const res = await BalajiERP.request('api/smart/match?' + p.toString());
    const rows = res.data || [];
    document.getElementById('matchTbody').innerHTML = rows.length ? rows.map(r => `
        <tr>
            <td><span class="badge bg-success">${r.match_score}%</span></td>
            <td><a href="${BalajiERP.url('properties/view/' + r.id)}" class="fw-semibold text-decoration-none">${BalajiERP.escapeHtml(r.property_code)}</a><div class="small">${BalajiERP.escapeHtml(r.title)}</div></td>
            <td class="small">${BalajiERP.escapeHtml(r.location_name || '-')}</td>
            <td class="small">${Number(r.carpet_area)} SqFt</td>
            <td class="small">Sale: ₹${Number(r.expected_sale_price).toLocaleString('en-IN')}<div class="text-muted">Rent: ₹${Number(r.expected_rent).toLocaleString('en-IN')}/mo</div></td>
            <td class="small text-muted">${BalajiERP.escapeHtml(r.match_reasons)}</td>
        </tr>`).join('') : '<tr><td colspan="6" class="text-center text-muted py-4">No matching properties found.</td></tr>';
}
document.addEventListener('DOMContentLoaded', () => {
    document.getElementById('matcherForm').addEventListener('submit', runMatch);
    runMatch();
});
</script>
<?= $this->endSection() ?>
