<?= $this->extend('layouts/app') ?>
<?= $this->section('styles') ?>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (empty($mapApiKey)): ?>
<div class="alert alert-light border small py-2 mb-3">
    <i class="bi bi-map text-primary me-1"></i><strong>Map Mode:</strong> Demo Mode (OpenStreetMap tiles — configure a commercial Map API Key in Platform Settings for enterprise geocoding/satellite layers).
</div>
<?php endif; ?>

<div class="erp-card p-3 mb-3">
    <div class="row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Zone</label>
            <select id="mapZoneFilter" class="form-select form-select-sm"><option value="">All Zones</option><?php foreach ($zones as $z): ?><option value="<?= esc($z['name']) ?>"><?= esc($z['name']) ?></option><?php endforeach; ?></select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Location</label>
            <select id="mapLocFilter" class="form-select form-select-sm"><option value="">All Locations</option><?php foreach ($locations as $l): ?><option value="<?= esc($l['name']) ?>"><?= esc($l['name']) ?></option><?php endforeach; ?></select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Property Type</label>
            <select id="mapTypeFilter" class="form-select form-select-sm"><option value="">All Types</option><?php foreach ($propertyTypes as $pt): ?><option value="<?= esc($pt['name']) ?>"><?= esc($pt['name']) ?></option><?php endforeach; ?></select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Availability</label>
            <select id="mapStatusFilter" class="form-select form-select-sm"><option value="">All</option><option>Available</option><option>Reserved</option><option>Rented</option><option>Sold</option><option>Under Maintenance</option></select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold mb-1">Max Budget (INR)</label>
            <input type="number" id="mapBudgetFilter" class="form-control form-control-sm" placeholder="e.g. 50000000">
        </div>
        <div class="col-md-2 text-md-end">
            <a href="<?= base_url('properties') ?>" class="btn btn-sm btn-outline-secondary w-100"><i class="bi bi-table me-1"></i>List View</a>
        </div>
    </div>
</div>

<div class="erp-card p-2">
    <div id="propertyMap" style="height:520px;width:100%;border-radius:0.5rem;"></div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
const mapProps = <?= json_encode($properties) ?>;
const map = L.map('propertyMap').setView([19.0760, 72.8777], 10);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '&copy; OpenStreetMap' }).addTo(map);
const layerGroup = L.layerGroup().addTo(map);
const colorMap = { Available: '#10b981', Reserved: '#f59e0b', Rented: '#2563eb', Sold: '#1e293b', 'Under Maintenance': '#ef4444', Inactive: '#94a3b8' };

function renderMarkers() {
    layerGroup.clearLayers();
    const st = document.getElementById('mapStatusFilter').value;
    const zn = document.getElementById('mapZoneFilter').value;
    const lc = document.getElementById('mapLocFilter').value;
    const tp = document.getElementById('mapTypeFilter').value;
    const bg = Number(document.getElementById('mapBudgetFilter').value || 0);
    mapProps.forEach(p => {
        if (!p.latitude || !p.longitude) return;
        if (st && p.status !== st) return;
        if (zn && p.zone_name !== zn) return;
        if (lc && p.location_name !== lc) return;
        if (tp && p.property_type_name !== tp) return;
        if (bg > 0 && Number(p.expected_sale_price || 0) > bg && Number(p.expected_rent || 0) > bg) return;
        const c = colorMap[p.status] || '#0f223d';
        const marker = L.circleMarker([Number(p.latitude), Number(p.longitude)], {
            radius: 9, fillColor: c, color: '#ffffff', weight: 2, opacity: 1, fillOpacity: 0.9
        });
        marker.bindPopup(`
            <div style="min-width:220px;">
                <strong>${BalajiERP.escapeHtml(p.property_code)}</strong> &middot; <span style="color:${c};font-weight:600;">${BalajiERP.escapeHtml(p.status)}</span><br>
                <div class="small fw-semibold my-1">${BalajiERP.escapeHtml(p.title)}</div>
                <div class="small text-muted">${BalajiERP.escapeHtml(p.location_name || '')} &middot; ${BalajiERP.escapeHtml(p.property_type_name || '')}</div>
                <div class="small mt-1">Sale: ₹${Number(p.expected_sale_price||0).toLocaleString('en-IN')} | Rent: ₹${Number(p.expected_rent||0).toLocaleString('en-IN')}/mo</div>
                <a href="${BalajiERP.url('properties/view/' + p.id)}" class="btn btn-sm btn-primary text-white mt-2 py-0 px-2">Open Property Profile</a>
            </div>
        `);
        marker.addTo(layerGroup);
    });
}
['mapStatusFilter','mapZoneFilter','mapLocFilter','mapTypeFilter','mapBudgetFilter'].forEach(id => {
    document.getElementById(id).addEventListener('input', renderMarkers);
});
renderMarkers();
</script>
<?= $this->endSection() ?>
