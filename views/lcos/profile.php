<?php
$lco = $lco ?? [];
$address = $address ?? [];
$business = $business ?? [];
$network = $network ?? [];
$contacts = $contacts ?? [];
$serviceAreas = $serviceAreas ?? [];
$services = $services ?? [];
$documents = $documents ?? [];
$interactions = $interactions ?? [];
$followups = $followups ?? [];
$statusHistory = $statusHistory ?? [];
$activity = $activity ?? [];
$canSensitive = !empty($canSensitive);
$id = (int) ($lco['id'] ?? 0);
$profileUrl = base_url('lcos/view/' . $id);
$qrData = rawurlencode($profileUrl);
$wa = preg_replace('/\D+/', '', (string) ($lco['whatsapp_number'] ?? $lco['primary_mobile'] ?? ''));
?>
<div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2 no-print">
    <div>
        <div class="text-muted small"><?= e($lco['lco_code'] ?? '') ?></div>
        <h1 class="h3 mb-1"><?= e($lco['company_name'] ?? '') ?></h1>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <?= status_badge((string) ($lco['status_name'] ?? '—'), $lco['status_color'] ?? null) ?>
            <?php if (($lco['profile_stage'] ?? 'detailed') === 'basic'): ?>
                <span class="badge text-bg-info">Basic info only</span>
            <?php else: ?>
                <span class="badge text-bg-success">Detailed profile</span>
            <?php endif; ?>
            <span class="badge text-bg-<?= e(($lco['verification_status'] ?? '') === 'verified' ? 'success' : (($lco['verification_status'] ?? '') === 'rejected' ? 'danger' : 'warning')) ?>">
                <?= e(ucfirst((string) ($lco['verification_status'] ?? 'pending'))) ?>
            </span>
            <?php if (!empty($lco['is_deleted'])): ?><span class="badge text-bg-secondary">Archived</span><?php endif; ?>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php if ($prevId): ?><a class="btn btn-outline-secondary btn-sm" href="<?= e(base_url('lcos/view/' . $prevId)) ?>"><i class="fa-solid fa-chevron-left"></i></a><?php endif; ?>
        <?php if ($nextId): ?><a class="btn btn-outline-secondary btn-sm" href="<?= e(base_url('lcos/view/' . $nextId)) ?>"><i class="fa-solid fa-chevron-right"></i></a><?php endif; ?>
        <a class="btn btn-outline-secondary btn-sm" href="<?= e(base_url('lcos/print/' . $id)) ?>" target="_blank"><i class="fa-solid fa-print me-1"></i>Print</a>
        <?php if (can('lco.edit')): ?>
        <a class="btn btn-primary btn-sm" href="<?= e(base_url('lcos/edit/' . $id)) ?>">
            <i class="fa-solid fa-pen me-1"></i><?= ($lco['profile_stage'] ?? '') === 'basic' ? 'Complete details' : 'Edit' ?>
        </a>
        <?php endif; ?>
        <a class="btn btn-outline-secondary btn-sm" href="<?= e(base_url('lcos')) ?>">Back</a>
    </div>
</div>

<?php if (($lco['profile_stage'] ?? 'detailed') === 'basic'): ?>
<div class="alert alert-warning no-print">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <strong>Part 1 complete — basic / first-call information only.</strong><br>
            Registration, GST/PAN, network, documents aur baaki business details abhi pending hain.
            Jab is LCO ke saath business/service confirm ho, tab Part 2 details fill karein.
        </div>
        <?php if (can('lco.edit')): ?>
        <a class="btn btn-warning" href="<?= e(base_url('lcos/edit/' . $id)) ?>"><i class="fa-solid fa-clipboard-list me-1"></i>Complete remaining details</a>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>

<ul class="nav nav-tabs mb-3" role="tablist">
    <?php
    $tabs = [
        'overview' => 'Overview',
        'contacts' => 'Contacts',
        'areas' => 'Service areas',
        'services' => 'Services',
        'registration' => 'Registration',
        'network' => 'Network',
        'documents' => 'Documents',
        'notes' => 'Notes',
        'followups' => 'Follow-ups',
        'statushist' => 'Status history',
        'activity' => 'Activity',
    ];
    $i = 0;
    foreach ($tabs as $tid => $label):
    ?>
    <li class="nav-item"><button class="nav-link <?= $i === 0 ? 'active' : '' ?>" data-bs-toggle="tab" data-bs-target="#<?= e($tid) ?>" type="button"><?= e($label) ?></button></li>
    <?php $i++; endforeach; ?>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="overview">
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="panel"><div class="panel-header">Basic details</div><div class="panel-body">
                    <div class="row g-3">
                        <div class="col-md-6"><div class="text-muted small">Owner</div><div class="fw-semibold"><?= e($lco['owner_name'] ?? '') ?></div></div>
                        <div class="col-md-6"><div class="text-muted small">Primary contact</div><div><?= e($lco['primary_contact_name'] ?? '') ?><?php if (!empty($lco['contact_designation'])): ?> <span class="text-muted">(<?= e($lco['contact_designation']) ?>)</span><?php endif; ?></div></div>
                        <div class="col-md-4">
                            <div class="text-muted small">Mobile</div>
                            <?php if (!empty($lco['primary_mobile'])): ?>
                            <a href="tel:<?= e($lco['primary_mobile']) ?>"><?= e($lco['primary_mobile']) ?></a>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">WhatsApp</div>
                            <?php if ($wa): ?>
                            <a href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener"><?= e($lco['whatsapp_number'] ?? $lco['primary_mobile']) ?></a>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-4">
                            <div class="text-muted small">Email</div>
                            <?php if (!empty($lco['email'])): ?><a href="mailto:<?= e($lco['email']) ?>"><?= e($lco['email']) ?></a><?php endif; ?>
                        </div>
                        <div class="col-md-4"><div class="text-muted small">Operator type</div><div><?= e(str_replace('_', ' ', (string) ($lco['operator_type'] ?? ''))) ?></div></div>
                        <div class="col-md-4"><div class="text-muted small">MSO</div><div><?= e($lco['mso_name'] ?? $lco['mso_name_other'] ?? '—') ?></div></div>
                        <div class="col-md-4"><div class="text-muted small">ISP</div><div><?= e($lco['isp_name'] ?? $lco['isp_name_other'] ?? '—') ?></div></div>
                        <div class="col-md-4"><div class="text-muted small">Risk / Priority</div><div><?= e(ucfirst((string) ($lco['risk_level'] ?? ''))) ?> / <?= e(ucfirst((string) ($lco['priority'] ?? ''))) ?></div></div>
                        <div class="col-md-4"><div class="text-muted small">Created</div><div><?= e(format_datetime($lco['created_at'] ?? null)) ?> by <?= e($lco['created_by_name'] ?? '') ?></div></div>
                        <div class="col-md-4"><div class="text-muted small">Updated</div><div><?= e(format_datetime($lco['updated_at'] ?? null)) ?></div></div>
                        <?php if (!empty($lco['remarks'])): ?>
                        <div class="col-12"><div class="text-muted small">Remarks</div><div><?= nl2br(e($lco['remarks'])) ?></div></div>
                        <?php endif; ?>
                    </div>
                </div></div>
                <div class="panel"><div class="panel-header">Address</div><div class="panel-body">
                    <?php if (!$address): ?><div class="text-muted">No address on file.</div>
                    <?php else: ?>
                    <div><?= e($address['address_line1'] ?? '') ?></div>
                    <?php if (!empty($address['address_line2'])): ?><div><?= e($address['address_line2']) ?></div><?php endif; ?>
                    <div class="text-muted">
                        <?= e(implode(', ', array_filter([
                            $address['locality'] ?? '',
                            $address['city_name'] ?? $address['city_other'] ?? '',
                            $address['district_name'] ?? $address['district_other'] ?? '',
                            $address['state_name'] ?? $address['state_other'] ?? '',
                            $address['pincode'] ?? '',
                        ]))) ?>
                    </div>
                    <?php if (!empty($address['maps_url'])): ?>
                    <a href="<?= e($address['maps_url']) ?>" target="_blank" rel="noopener">Open in maps</a>
                    <?php endif; ?>
                    <?php endif; ?>
                </div></div>
            </div>
            <div class="col-lg-4">
                <div class="panel"><div class="panel-header">Quick actions</div><div class="panel-body text-center">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=120x120&data=<?= e($qrData) ?>" alt="QR code" width="120" height="120" class="mb-2">
                    <div class="small text-muted mb-3">Scan for profile</div>
                    <?php if (!empty($lco['primary_mobile'])): ?>
                    <a class="btn btn-outline-primary btn-sm w-100 mb-2" href="tel:<?= e($lco['primary_mobile']) ?>"><i class="fa-solid fa-phone me-1"></i>Call</a>
                    <?php endif; ?>
                    <?php if ($wa): ?>
                    <a class="btn btn-outline-success btn-sm w-100 mb-2" href="https://wa.me/<?= e($wa) ?>" target="_blank" rel="noopener"><i class="fa-brands fa-whatsapp me-1"></i>WhatsApp</a>
                    <?php endif; ?>
                </div></div>
                <?php if (can('lco.status')): ?>
                <div class="panel"><div class="panel-header">Change status</div><div class="panel-body">
                    <form method="post" action="<?= e(base_url('lcos/status/' . $id)) ?>" class="js-once">
                        <?= csrf_field() ?>
                        <div class="mb-2">
                            <select name="status_id" class="form-select" required>
                                <?php foreach ($statuses as $st): ?>
                                <option value="<?= e((string) $st['id']) ?>" <?= (string) ($lco['status_id'] ?? '') === (string) $st['id'] ? 'selected' : '' ?>><?= e($st['name']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-2">
                            <input type="text" name="status_reason" class="form-control" placeholder="Reason" required>
                        </div>
                        <button class="btn btn-primary btn-sm w-100" type="submit">Update status</button>
                    </form>
                </div></div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="tab-pane fade" id="contacts">
        <div class="panel"><div class="panel-body table-responsive p-0">
            <?php if (!$contacts): ?><div class="empty-state">No additional contacts.</div>
            <?php else: ?>
            <table class="table table-hover mb-0">
                <thead><tr><th>Name</th><th>Type</th><th>Designation</th><th>Mobile</th><th>WhatsApp</th><th>Email</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($contacts as $c): ?>
                    <tr>
                        <td><?= e($c['name']) ?><?php if (!empty($c['is_primary'])): ?> <span class="badge text-bg-primary">Primary</span><?php endif; ?></td>
                        <td><?= e(str_replace('_', ' ', (string) ($c['contact_type'] ?? ''))) ?></td>
                        <td><?= e($c['designation'] ?? '') ?></td>
                        <td><?php if (!empty($c['primary_mobile'])): ?><a href="tel:<?= e($c['primary_mobile']) ?>"><?= e($c['primary_mobile']) ?></a><?php endif; ?></td>
                        <td>
                            <?php
                            $cwa = preg_replace('/\D+/', '', (string) ($c['whatsapp_number'] ?? ''));
                            if ($cwa): ?>
                            <a href="https://wa.me/<?= e($cwa) ?>" target="_blank" rel="noopener"><?= e($c['whatsapp_number']) ?></a>
                            <?php endif; ?>
                        </td>
                        <td><?= e($c['email'] ?? '') ?></td>
                        <td></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div></div>
    </div>

    <div class="tab-pane fade" id="areas">
        <div class="panel"><div class="panel-body table-responsive p-0">
            <?php if (!$serviceAreas): ?><div class="empty-state">No service areas linked.</div>
            <?php else: ?>
            <table class="table table-hover mb-0">
                <thead><tr><th>Area</th><th>Type</th><th>Location</th><th>PIN</th><th>Subscribers</th><th>Primary</th></tr></thead>
                <tbody>
                <?php foreach ($serviceAreas as $sa): ?>
                    <tr>
                        <td><?= e($sa['area_name'] ?? '') ?></td>
                        <td><?= e($sa['area_type_name'] ?? '') ?></td>
                        <td><?= e(implode(', ', array_filter([$sa['city_name'] ?? '', $sa['district_name'] ?? '', $sa['state_name'] ?? '']))) ?></td>
                        <td><?= e($sa['pincode'] ?? '') ?></td>
                        <td><?= e((string) ($sa['approx_subscribers'] ?? '0')) ?></td>
                        <td><?= !empty($sa['is_primary']) ? 'Yes' : 'No' ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div></div>
    </div>

    <div class="tab-pane fade" id="services">
        <div class="panel"><div class="panel-body">
            <?php if (!$services): ?><div class="text-muted">No services linked.</div>
            <?php else: ?>
            <div class="d-flex flex-wrap gap-2">
                <?php foreach ($services as $sv): ?>
                <span class="badge text-bg-secondary"><?= e($sv['name']) ?></span>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div></div>
    </div>

    <div class="tab-pane fade" id="registration">
        <div class="panel"><div class="panel-body">
            <?php if (!$business): ?><div class="text-muted">No business / registration details.</div>
            <?php else: ?>
            <div class="row g-3">
                <div class="col-md-4"><div class="text-muted small">Business type</div><div><?= e($business['business_type_name'] ?? '') ?></div></div>
                <div class="col-md-4"><div class="text-muted small">Year started</div><div><?= e((string) ($business['year_started'] ?? '')) ?></div></div>
                <div class="col-md-4"><div class="text-muted small">GSTIN</div><div><?= e($business['gstin'] ?? '') ?></div></div>
                <div class="col-md-4"><div class="text-muted small">PAN</div><div><?= e($canSensitive ? ($business['pan'] ?? '') : mask_sensitive($business['pan'] ?? '')) ?></div></div>
                <div class="col-md-4"><div class="text-muted small">LCO registration</div><div><?= e($business['lco_registration_number'] ?? '') ?></div></div>
                <div class="col-md-4"><div class="text-muted small">Reg. expiry</div><div><?= e(format_date($business['registration_expiry'] ?? null)) ?></div></div>
                <div class="col-md-4"><div class="text-muted small">Licence number</div><div><?= e($business['licence_number'] ?? '') ?></div></div>
                <div class="col-md-4"><div class="text-muted small">Licence expiry</div><div><?= e(format_date($business['licence_expiry_date'] ?? null)) ?></div></div>
                <div class="col-md-4"><div class="text-muted small">Authority</div><div><?= e($business['registration_authority'] ?? '') ?></div></div>
                <?php if ((int) setting('enable_bank_fields', 1)): ?>
                <div class="col-12"><div class="form-section-title">Bank details</div></div>
                <div class="col-md-4"><div class="text-muted small">Account name</div><div><?= e($business['bank_account_name'] ?? '') ?></div></div>
                <div class="col-md-4"><div class="text-muted small">Bank</div><div><?= e($business['bank_name'] ?? '') ?></div></div>
                <div class="col-md-4"><div class="text-muted small">Account number</div><div><?= e($canSensitive ? ($business['bank_account_number'] ?? '') : mask_sensitive($business['bank_account_number'] ?? '')) ?></div></div>
                <div class="col-md-4"><div class="text-muted small">IFSC</div><div><?= e($business['bank_ifsc'] ?? '') ?></div></div>
                <div class="col-md-4"><div class="text-muted small">Branch</div><div><?= e($business['bank_branch'] ?? '') ?></div></div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div></div>
    </div>

    <div class="tab-pane fade" id="network">
        <div class="panel"><div class="panel-body">
            <?php if (!$network): ?><div class="text-muted">No network details.</div>
            <?php else: ?>
            <div class="row g-3">
                <div class="col-md-4"><div class="text-muted small">Headend</div><div><?= e($network['headend_name'] ?? '') ?></div></div>
                <div class="col-md-4"><div class="text-muted small">Network type</div><div><?= e(str_replace('_', ' ', (string) ($network['network_type'] ?? ''))) ?></div></div>
                <div class="col-md-4"><div class="text-muted small">Total subscribers</div><div><?= e((string) ($network['est_total_subscribers'] ?? '0')) ?></div></div>
                <div class="col-md-3"><div class="text-muted small">Cable</div><div><?= e((string) ($network['est_cable_subscribers'] ?? '0')) ?></div></div>
                <div class="col-md-3"><div class="text-muted small">Broadband</div><div><?= e((string) ($network['est_broadband_subscribers'] ?? '0')) ?></div></div>
                <div class="col-md-3"><div class="text-muted small">Active</div><div><?= e((string) ($network['active_connections'] ?? '0')) ?></div></div>
                <div class="col-md-3"><div class="text-muted small">Inactive</div><div><?= e((string) ($network['inactive_connections'] ?? '0')) ?></div></div>
                <div class="col-md-4"><div class="text-muted small">Emergency</div><div><?php if (!empty($network['emergency_contact'])): ?><a href="tel:<?= e($network['emergency_contact']) ?>"><?= e($network['emergency_contact']) ?></a><?php endif; ?></div></div>
                <div class="col-md-4"><div class="text-muted small">Support</div><div><?php if (!empty($network['service_support_number'])): ?><a href="tel:<?= e($network['service_support_number']) ?>"><?= e($network['service_support_number']) ?></a><?php endif; ?></div></div>
                <div class="col-md-4"><div class="text-muted small">Billing cycle</div><div><?= e($network['billing_cycle'] ?? '') ?></div></div>
                <?php if (!empty($network['remarks'])): ?><div class="col-12"><div class="text-muted small">Remarks</div><div><?= nl2br(e($network['remarks'])) ?></div></div><?php endif; ?>
            </div>
            <?php endif; ?>
        </div></div>
    </div>

    <div class="tab-pane fade" id="documents">
        <?php if (can('document.upload')): ?>
        <div class="panel mb-3"><div class="panel-header">Upload document</div><div class="panel-body">
            <form method="post" action="<?= e(base_url('documents/upload')) ?>" enctype="multipart/form-data" class="js-once row g-2">
                <?= csrf_field() ?>
                <input type="hidden" name="lco_id" value="<?= e((string) $id) ?>">
                <div class="col-md-3">
                    <select name="category_id" class="form-select" required>
                        <option value="">Category</option>
                        <?php foreach ($docCategories as $dc): ?>
                        <option value="<?= e((string) $dc['id']) ?>"><?= e($dc['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-3"><input type="text" name="document_name" class="form-control" placeholder="Document name" required></div>
                <div class="col-md-2"><input type="text" name="document_number" class="form-control" placeholder="Number"></div>
                <div class="col-md-2"><input type="date" name="expiry_date" class="form-control" title="Expiry"></div>
                <div class="col-md-2"><input type="file" name="document_file" class="form-control" required></div>
                <div class="col-12"><button class="btn btn-primary btn-sm" type="submit">Upload</button></div>
            </form>
        </div></div>
        <?php endif; ?>
        <div class="panel"><div class="panel-body table-responsive p-0">
            <?php if (!$documents): ?><div class="empty-state">No documents uploaded.</div>
            <?php else: ?>
            <table class="table table-hover mb-0">
                <thead><tr><th>Name</th><th>Category</th><th>Number</th><th>Expiry</th><th>Verification</th><th>Uploaded</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($documents as $doc): ?>
                    <?php if (!empty($doc['is_sensitive']) && !$canSensitive) continue; ?>
                    <tr>
                        <td><?= e($doc['document_name']) ?></td>
                        <td><?= e($doc['category_name'] ?? '') ?></td>
                        <td><?= e($doc['document_number'] ?? '') ?></td>
                        <td><?= e(format_date($doc['expiry_date'] ?? null)) ?></td>
                        <td><?= e(ucfirst((string) ($doc['verification_status'] ?? 'pending'))) ?></td>
                        <td><small><?= e(format_datetime($doc['uploaded_at'] ?? null)) ?></small></td>
                        <td class="text-nowrap">
                            <a class="btn btn-sm btn-outline-primary" href="<?= e(base_url('documents/download/' . $doc['id'])) ?>"><i class="fa-solid fa-download"></i></a>
                            <?php if (can('document.verify')): ?>
                            <form method="post" action="<?= e(base_url('documents/verify/' . $doc['id'])) ?>" class="d-inline js-once">
                                <?= csrf_field() ?>
                                <input type="hidden" name="verification_status" value="verified">
                                <button class="btn btn-sm btn-outline-success" type="submit" title="Verify"><i class="fa-solid fa-check"></i></button>
                            </form>
                            <?php endif; ?>
                            <?php if (can('document.delete')): ?>
                            <form method="post" action="<?= e(base_url('documents/delete/' . $doc['id'])) ?>" class="d-inline js-once" onsubmit="return confirm('Delete this document?');">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-danger" type="submit"><i class="fa-solid fa-trash"></i></button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div></div>
    </div>

    <div class="tab-pane fade" id="notes">
        <?php if (can('note.manage')): ?>
        <div class="panel mb-3"><div class="panel-header">Add note / interaction</div><div class="panel-body">
            <form method="post" action="<?= e(base_url('interactions/store')) ?>" class="js-once row g-2">
                <?= csrf_field() ?>
                <input type="hidden" name="lco_id" value="<?= e((string) $id) ?>">
                <div class="col-md-3">
                    <select name="interaction_type" class="form-select">
                        <?php foreach (['note','call','whatsapp','email','meeting','site_visit','complaint','other'] as $it): ?>
                        <option value="<?= e($it) ?>"><?= e(ucfirst(str_replace('_', ' ', $it))) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5"><input type="text" name="subject" class="form-control" placeholder="Subject" required></div>
                <div class="col-md-2"><input type="datetime-local" name="interaction_at" class="form-control"></div>
                <div class="col-md-2">
                    <select name="priority" class="form-select">
                        <?php foreach (['low','normal','high','urgent'] as $pr): ?>
                        <option value="<?= e($pr) ?>" <?= $pr === 'normal' ? 'selected' : '' ?>><?= e(ucfirst($pr)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4"><input type="text" name="contact_person" class="form-control" placeholder="Contact person"></div>
                <div class="col-md-8"><input type="text" name="outcome" class="form-control" placeholder="Outcome"></div>
                <div class="col-12"><textarea name="discussion_details" class="form-control" rows="3" placeholder="Details"></textarea></div>
                <div class="col-12"><button class="btn btn-primary btn-sm" type="submit">Save note</button></div>
            </form>
        </div></div>
        <?php endif; ?>
        <div class="panel"><div class="panel-body">
            <?php if (!$interactions): ?><div class="empty-state">No notes yet.</div>
            <?php else: ?>
            <div class="timeline">
                <?php foreach ($interactions as $n): ?>
                <div class="timeline-item">
                    <div class="fw-semibold"><?= e($n['subject']) ?> <span class="badge text-bg-light"><?= e($n['interaction_type']) ?></span></div>
                    <div class="small text-muted"><?= e(format_datetime($n['interaction_at'] ?? null)) ?> · <?= e($n['created_by_name'] ?? '') ?></div>
                    <?php if (!empty($n['discussion_details'])): ?><div class="mt-1"><?= nl2br(e($n['discussion_details'])) ?></div><?php endif; ?>
                    <?php if (!empty($n['outcome'])): ?><div class="small"><strong>Outcome:</strong> <?= e($n['outcome']) ?></div><?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div></div>
    </div>

    <div class="tab-pane fade" id="followups">
        <?php if (can('followup.manage')): ?>
        <div class="panel mb-3"><div class="panel-header">Schedule follow-up</div><div class="panel-body">
            <form method="post" action="<?= e(base_url('followups/store')) ?>" class="js-once row g-2">
                <?= csrf_field() ?>
                <input type="hidden" name="lco_id" value="<?= e((string) $id) ?>">
                <div class="col-md-3">
                    <select name="followup_type_id" class="form-select">
                        <option value="">Type</option>
                        <?php foreach ($followupTypes as $ft): ?>
                        <option value="<?= e((string) $ft['id']) ?>"><?= e($ft['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-5"><input type="text" name="subject" class="form-control" placeholder="Subject" required></div>
                <div class="col-md-2"><input type="date" name="next_action_date" class="form-control" required></div>
                <div class="col-md-2">
                    <select name="priority" class="form-select">
                        <?php foreach (['low','normal','high','urgent'] as $pr): ?>
                        <option value="<?= e($pr) ?>" <?= $pr === 'normal' ? 'selected' : '' ?>><?= e(ucfirst($pr)) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-4">
                    <select name="assigned_to" class="form-select">
                        <option value="">Assign to</option>
                        <?php foreach ($users as $u): ?>
                        <option value="<?= e((string) $u['id']) ?>"><?= e($u['full_name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-8"><textarea name="details" class="form-control" rows="2" placeholder="Details"></textarea></div>
                <div class="col-12"><button class="btn btn-primary btn-sm" type="submit">Create follow-up</button></div>
            </form>
        </div></div>
        <?php endif; ?>
        <div class="panel"><div class="panel-body table-responsive p-0">
            <?php if (!$followups): ?><div class="empty-state">No follow-ups.</div>
            <?php else: ?>
            <table class="table table-hover mb-0">
                <thead><tr><th>Subject</th><th>Type</th><th>Due</th><th>Status</th><th>Priority</th><th>Assigned</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($followups as $f): ?>
                    <tr class="<?= ($f['status'] ?? '') === 'overdue' ? 'table-danger' : '' ?>">
                        <td><?= e($f['subject']) ?></td>
                        <td><?= e($f['type_name'] ?? '') ?></td>
                        <td><?= e(format_date($f['next_action_date'] ?? null)) ?></td>
                        <td><?= e(ucfirst((string) ($f['status'] ?? ''))) ?></td>
                        <td><?= e(ucfirst((string) ($f['priority'] ?? ''))) ?></td>
                        <td><?= e($f['assigned_name'] ?? '') ?></td>
                        <td>
                            <?php if (can('followup.manage') && !in_array($f['status'] ?? '', ['completed','cancelled'], true)): ?>
                            <form method="post" action="<?= e(base_url('followups/complete/' . $f['id'])) ?>" class="d-inline js-once">
                                <?= csrf_field() ?>
                                <button class="btn btn-sm btn-outline-success" type="submit">Complete</button>
                            </form>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div></div>
    </div>

    <div class="tab-pane fade" id="statushist">
        <div class="panel"><div class="panel-body">
            <?php if (!$statusHistory): ?><div class="empty-state">No status changes recorded.</div>
            <?php else: ?>
            <div class="timeline">
                <?php foreach ($statusHistory as $h): ?>
                <div class="timeline-item">
                    <div class="fw-semibold"><?= e($h['from_status'] ?? '—') ?> → <?= e($h['to_status'] ?? '—') ?></div>
                    <div class="small text-muted"><?= e(format_datetime($h['changed_at'] ?? null)) ?> · <?= e($h['changed_by_name'] ?? '') ?></div>
                    <?php if (!empty($h['reason'])): ?><div><?= e($h['reason']) ?></div><?php endif; ?>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div></div>
    </div>

    <div class="tab-pane fade" id="activity">
        <div class="panel"><div class="panel-body table-responsive p-0">
            <?php if (!$activity): ?><div class="empty-state">No activity logged.</div>
            <?php else: ?>
            <table class="table table-sm table-hover mb-0">
                <thead><tr><th>When</th><th>Action</th><th>Module</th><th>IP</th></tr></thead>
                <tbody>
                <?php foreach ($activity as $a): ?>
                    <tr>
                        <td><?= e(format_datetime($a['created_at'] ?? null)) ?></td>
                        <td><?= e($a['action'] ?? '') ?></td>
                        <td><?= e($a['module'] ?? '') ?></td>
                        <td><?= e($a['ip_address'] ?? '') ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <?php endif; ?>
        </div></div>
    </div>
</div>

<?php
$pageScripts = "document.querySelectorAll('.nav-tabs .nav-link').forEach(btn=>{btn.addEventListener('shown.bs.tab',()=>{const t=btn.getAttribute('data-bs-target');if(t) history.replaceState(null,'',t);});});if(location.hash){const el=document.querySelector('[data-bs-target=\"'+location.hash+'\"]');if(el) bootstrap.Tab.getOrCreateInstance(el).show();}";
?>
