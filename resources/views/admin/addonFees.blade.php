@extends('layouts.app')

@section('content')

<style>
    .af-page { max-width: 980px; margin: 0 auto; }

    /* Hero */
    .af-hero {
        position: relative;
        overflow: hidden;
        background: linear-gradient(135deg, #F87A14 0%, #d95f04 100%);
        border-radius: 14px;
        padding: 16px 20px;
        color: #fff;
        box-shadow: 0 10px 24px rgba(248, 122, 20, .22);
        margin-bottom: 16px;
    }
    .af-hero::after {
        content: "";
        position: absolute;
        right: -50px; top: -60px;
        width: 180px; height: 180px;
        background: radial-gradient(circle, rgba(255,255,255,.18), transparent 70%);
        border-radius: 50%;
    }
    .af-hero-icon {
        width: 42px; height: 42px; border-radius: 11px;
        background: rgba(255,255,255,.18);
        display: flex; align-items: center; justify-content: center;
        font-size: 17px; flex-shrink: 0;
    }
    .af-hero h1 { margin: 0; font-size: 16px; font-weight: 800; letter-spacing: .2px; }
    .af-hero p { margin: 3px 0 0; font-size: 11px; color: rgba(255,255,255,.88); }

    /* Flash */
    .af-flash {
        display: flex; align-items: center; gap: 8px;
        border-radius: 10px; padding: 10px 14px; margin-bottom: 10px;
        font-size: 12px; font-weight: 600; border: 1px solid transparent;
    }
    .af-flash.ok  { background: #eafaf0; border-color: #c6efd5; color: #1a7f43; }
    .af-flash.err { background: #fdecec; border-color: #f6c9c9; color: #b02a2a; }

    /* Section card */
    .af-section { margin-bottom: 16px; }
    .af-card {
        background: #fff;
        border: 1px solid #eceef3;
        border-radius: 13px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(18, 38, 63, .06);
    }
    .af-card-head {
        padding: 12px 16px;
        display: flex; align-items: center; justify-content: space-between;
        gap: 10px; flex-wrap: wrap;
        border-left: 4px solid currentColor;
    }
    .af-card-head.orange { color: #F87A14; background: linear-gradient(90deg, #fff6ee, #fff); }
    .af-card-head.blue   { color: #1976D2; background: linear-gradient(90deg, #eef5fe, #fff); }
    .af-card-head .ic {
        width: 34px; height: 34px; border-radius: 9px;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; color: #fff; flex-shrink: 0;
    }
    .af-card-head.orange .ic { background: linear-gradient(135deg, #F87A14, #d95f04); }
    .af-card-head.blue   .ic { background: linear-gradient(135deg, #1976D2, #1565c0); }
    .af-card-head h4 { margin: 0; font-size: 13.5px; font-weight: 800; color: #1f2437; }
    .af-card-head p  { margin: 2px 0 0; font-size: 10.5px; color: #8a90a2; }
    .af-chip {
        font-size: 10px; font-weight: 700; padding: 4px 10px; border-radius: 999px;
        background: rgba(0,0,0,.05); color: #6b7180; white-space: nowrap;
    }
    .af-card-body { padding: 14px 16px 16px; }

    /* Table */
    .fee-table { width: 100%; border-collapse: separate; border-spacing: 0; font-size: 12px; }
    .fee-table thead th {
        background: #f7f9fc; color: #6b7180;
        font-size: 10px; text-transform: uppercase; letter-spacing: .5px; font-weight: 700;
        text-align: left; padding: 8px 12px; border-bottom: 1px solid #eceef3; white-space: nowrap;
    }
    .fee-table tbody td { padding: 9px 12px; border-bottom: 1px solid #f2f3f7; vertical-align: middle; }
    .fee-table tbody tr { transition: background .18s ease; }
    .fee-table tbody tr:hover { background: #f9fbff; }
    .fee-table tbody tr:last-child td { border-bottom: 0; }

    .fee-group {
        display: inline-block; font-weight: 700; color: #2a3040;
        background: #eef1f7; border-radius: 6px; padding: 3px 8px; font-size: 11px;
    }
    .fee-label { color: #5a6172; }
    .fee-value { font-weight: 800; color: #F87A14; font-size: 12.5px; }
    .fee-input {
        width: 88px; padding: 5px 8px; border: 1px solid #d4d4df; border-radius: 7px;
        font-size: 12px; text-align: center; font-weight: 700; color: #2a3040;
        outline: none; transition: border-color .15s ease, box-shadow .15s ease;
    }
    .fee-input:focus { border-color: #1976D2; box-shadow: 0 0 0 3px rgba(25,118,210,.15); }

    .status-pill {
        display: inline-block; padding: 3px 10px; border-radius: 999px;
        font-size: 10px; font-weight: 700;
    }

    /* Toggle switch */
    .af-toggle {
        appearance: none; -webkit-appearance: none;
        width: 40px; height: 22px; border-radius: 999px;
        background: #cbd2dd; position: relative; cursor: pointer;
        transition: background .2s ease; vertical-align: middle; outline: none; border: 0;
    }
    .af-toggle:checked { background: #28a745; }
    .af-toggle::after {
        content: ""; position: absolute; top: 2px; left: 2px;
        width: 18px; height: 18px; border-radius: 50%; background: #fff;
        transition: left .2s ease; box-shadow: 0 1px 3px rgba(0,0,0,.3);
    }
    .af-toggle:checked::after { left: 20px; }

    /* Buttons */
    .af-btn {
        display: inline-flex; align-items: center; gap: 5px;
        border: 0; border-radius: 7px; font-size: 11px; font-weight: 600;
        padding: 5px 11px; cursor: pointer; color: #fff;
        transition: transform .15s ease, box-shadow .15s ease;
    }
    .af-btn:hover { transform: translateY(-1px); }
    .af-btn.edit   { background: linear-gradient(135deg, #1976D2, #1565c0); box-shadow: 0 3px 8px rgba(25,118,210,.26); }
    .af-btn.save   { background: linear-gradient(135deg, #2eb85c, #28a745); box-shadow: 0 3px 8px rgba(40,167,69,.26); }
    .af-btn.cancel { background: #eef1f7; color: #5a6172; }

    .af-note { margin: 12px 0 0; color: #8a90a2; font-size: 10.5px; }

    /* Add New form */
    .af-add-form {
        margin-top: 14px;
        padding: 14px 16px;
        background: #f7f9fc;
        border: 1px dashed #d0d4e0;
        border-radius: 10px;
        display: none;
    }
    .af-add-form.open { display: block; }
    .af-add-form .af-add-row {
        display: flex; gap: 8px; flex-wrap: wrap; align-items: flex-end;
    }
    .af-add-form label { font-size: 10px; font-weight: 700; color: #6b7180; text-transform: uppercase; letter-spacing: .4px; display: block; margin-bottom: 3px; }
    .af-add-form input, .af-add-form select {
        padding: 6px 10px; border: 1px solid #d4d4df; border-radius: 7px;
        font-size: 12px; color: #2a3040; outline: none;
        transition: border-color .15s ease;
    }
    .af-add-form input:focus, .af-add-form select:focus { border-color: #1976D2; box-shadow: 0 0 0 3px rgba(25,118,210,.12); }
    .af-add-form .af-add-group  { min-width: 160px; }
    .af-add-form .af-add-label  { min-width: 200px; flex: 1; }
    .af-add-form .af-add-fee    { width: 90px; }
    .af-add-form .af-add-active { width: 80px; }
    .af-add-err { font-size: 11px; color: #b02a2a; margin-top: 6px; display: none; }
</style>

<div class="container-fluid af-page">

    {{-- Hero --}}
    <div class="af-hero d-flex align-items-center gap-3">
        <div class="af-hero-icon"><i class="fas fa-coins"></i></div>
        <div>
            <h1>Add-on Fees</h1>
            <p>Configure mock exam and predicted grades charges applied at booking</p>
        </div>
    </div>

    {{-- Flash --}}
    @if(session('success'))
        <div class="af-flash ok"><i class="fas fa-circle-check"></i>{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="af-flash err"><i class="fas fa-circle-exclamation"></i>{{ session('error') }}</div>
    @endif

    {{-- ── SECTION 1: Mock Exam Fees ───────────────────────────────── --}}
    <div class="af-section">
        <div class="af-card">
            <div class="af-card-head orange">
                <div class="d-flex align-items-center gap-3">
                    <div class="ic"><i class="fas fa-pencil-alt"></i></div>
                    <div>
                        <h4>Mock Exam Fees</h4>
                        <p>Fee charged per subject when a candidate selects a Mock Exam. Applied to all qualifications.</p>
                    </div>
                </div>
                <span class="af-chip">{{ $mockExamFees->count() }} groups</span>
            </div>
            <div class="af-card-body">
                @include('admin._addonFeeTable', ['fees' => $mockExamFees, 'tbodyId' => 'mock-fee-tbody'])
                <p class="af-note">
                    <i class="fas fa-info-circle" style="color:#F87A14;margin-right:4px;"></i>
                    GCSE and IGCSE share the same tier. A-Level fee is £160 base + £150 extra = £310 (as per specification).
                </p>
                <div style="margin-top:12px;">
                    <button onclick="toggleAddForm('mock-add-form')" class="af-btn" style="background:linear-gradient(135deg,#F87A14,#d95f04);box-shadow:0 3px 8px rgba(248,122,20,.26);font-size:11px;">
                        <i class="fas fa-plus"></i> Add New
                    </button>
                </div>
                <div id="mock-add-form" class="af-add-form">
                    <div class="af-add-row">
                        <div class="af-add-group">
                            <label>Qualification Group *</label>
                            <input type="text" id="mock-add-group" placeholder="e.g. IGCSE (9-1)" class="af-add-group">
                        </div>
                        <div class="af-add-label">
                            <label>Label *</label>
                            <input type="text" id="mock-add-label" placeholder="e.g. Mock Exam — IGCSE (9-1)" class="af-add-label">
                        </div>
                        <div>
                            <label>Fee (£) *</label>
                            <input type="number" id="mock-add-fee" placeholder="0.00" min="0" step="0.01" class="af-add-fee">
                        </div>
                        <div>
                            <label>Active</label>
                            <select id="mock-add-active" class="af-add-active">
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div style="display:flex;gap:6px;align-items:flex-end;">
                            <button onclick="submitAdd('mock_exam','mock-add-form','mock-add-group','mock-add-label','mock-add-fee','mock-add-active','mock-add-err','mock-fee-tbody')" class="af-btn save">
                                <i class="fas fa-save"></i> Save
                            </button>
                            <button onclick="toggleAddForm('mock-add-form')" class="af-btn cancel">Cancel</button>
                        </div>
                    </div>
                    <div id="mock-add-err" class="af-add-err"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── SECTION 2: Predicted Grades & UCAS Reference Fees ──────── --}}
    <div class="af-section">
        <div class="af-card">
            <div class="af-card-head blue">
                <div class="d-flex align-items-center gap-3">
                    <div class="ic"><i class="fas fa-chart-line"></i></div>
                    <div>
                        <h4>Predicted Grades &amp; UCAS Reference Fees</h4>
                        <p>Fee charged per subject when a candidate opts in for Predicted Grades &amp; UCAS Reference support.</p>
                    </div>
                </div>
                <span class="af-chip">{{ $predictedGradesFees->count() }} groups</span>
            </div>
            <div class="af-card-body">
                @include('admin._addonFeeTable', ['fees' => $predictedGradesFees, 'tbodyId' => 'pred-fee-tbody'])
                <p class="af-note">
                    <i class="fas fa-info-circle" style="color:#1976D2;margin-right:4px;"></i>
                    Fee is charged once per subject selected. Toggle Active off to hide the option from candidates.
                </p>
                <div style="margin-top:12px;">
                    <button onclick="toggleAddForm('pred-add-form')" class="af-btn" style="background:linear-gradient(135deg,#1976D2,#1565c0);box-shadow:0 3px 8px rgba(25,118,210,.26);font-size:11px;">
                        <i class="fas fa-plus"></i> Add New
                    </button>
                </div>
                <div id="pred-add-form" class="af-add-form">
                    <div class="af-add-row">
                        <div class="af-add-group">
                            <label>Qualification Group *</label>
                            <input type="text" id="pred-add-group" placeholder="e.g. IGCSE (9-1)" class="af-add-group">
                        </div>
                        <div class="af-add-label">
                            <label>Label *</label>
                            <input type="text" id="pred-add-label" placeholder="e.g. Predicted Grades — IGCSE (9-1)" class="af-add-label">
                        </div>
                        <div>
                            <label>Fee (£) *</label>
                            <input type="number" id="pred-add-fee" placeholder="0.00" min="0" step="0.01" class="af-add-fee">
                        </div>
                        <div>
                            <label>Active</label>
                            <select id="pred-add-active" class="af-add-active">
                                <option value="1">Yes</option>
                                <option value="0">No</option>
                            </select>
                        </div>
                        <div style="display:flex;gap:6px;align-items:flex-end;">
                            <button onclick="submitAdd('predicted_grades','pred-add-form','pred-add-group','pred-add-label','pred-add-fee','pred-add-active','pred-add-err','pred-fee-tbody')" class="af-btn save">
                                <i class="fas fa-save"></i> Save
                            </button>
                            <button onclick="toggleAddForm('pred-add-form')" class="af-btn cancel">Cancel</button>
                        </div>
                    </div>
                    <div id="pred-add-err" class="af-add-err"></div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
const origFee    = {};
const origActive = {};

function startEdit(id) {
    origFee[id]    = document.querySelector('.fee-input-'    + id).value;
    origActive[id] = document.querySelector('.active-input-' + id).checked;

    document.querySelector('.fee-display-' + id).style.display  = 'none';
    document.querySelector('.fee-input-'   + id).style.display  = 'inline-block';
    document.querySelector('.active-badge-'+ id).style.display  = 'none';
    document.querySelector('.active-input-'+ id).style.display  = 'inline-block';

    document.getElementById('edit-btn-'   + id).style.display   = 'none';
    document.getElementById('save-btn-'   + id).style.display   = 'inline-block';
    document.getElementById('cancel-btn-' + id).style.display   = 'inline-block';
}

function cancelEdit(id) {
    document.querySelector('.fee-display-' + id).style.display  = 'inline';
    document.querySelector('.fee-input-'   + id).style.display  = 'none';
    document.querySelector('.active-badge-'+ id).style.display  = 'inline';
    document.querySelector('.active-input-'+ id).style.display  = 'none';

    document.getElementById('edit-btn-'   + id).style.display   = 'inline-block';
    document.getElementById('save-btn-'   + id).style.display   = 'none';
    document.getElementById('cancel-btn-' + id).style.display   = 'none';
}

function saveRow(id) {
    const fee      = document.querySelector('.fee-input-'   + id).value;
    const isActive = document.querySelector('.active-input-'+ id).checked ? 1 : 0;

    fetch('/admin/addon-fees/' + id, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ fee: fee, is_active: isActive }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const feeFloat = parseFloat(fee).toFixed(2);
            document.querySelector('.fee-display-' + id).textContent = '£' + feeFloat;

            const badge = document.querySelector('.active-badge-' + id);
            badge.textContent      = isActive ? 'Active' : 'Inactive';
            badge.style.background = isActive ? '#d4edda' : '#f8d7da';
            badge.style.color      = isActive ? '#155724' : '#721c24';

            cancelEdit(id);

            const row = document.getElementById('row-' + id);
            row.style.background = '#d4edda';
            setTimeout(() => { row.style.background = ''; }, 1200);
        } else {
            alert(data.message || 'Could not save. Please try again.');
        }
    })
    .catch(() => alert('Network error. Please try again.'));
}

function toggleAddForm(formId) {
    const form = document.getElementById(formId);
    form.classList.toggle('open');
}

function submitAdd(addonType, formId, groupId, labelId, feeId, activeId, errId, tbodyId) {
    const group    = document.getElementById(groupId).value.trim();
    const label    = document.getElementById(labelId).value.trim();
    const fee      = document.getElementById(feeId).value.trim();
    const isActive = document.getElementById(activeId).value;
    const errEl    = document.getElementById(errId);

    errEl.style.display = 'none';

    if (!group || !label || fee === '') {
        errEl.textContent = 'Please fill in all required fields.';
        errEl.style.display = 'block';
        return;
    }

    fetch('/admin/addon-fees', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
        body: JSON.stringify({ addon_type: addonType, qualification_group: group, label: label, fee: fee, is_active: isActive }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const r = data.row;
            const tbody = document.getElementById(tbodyId);
            const tr = document.createElement('tr');
            tr.id = 'row-' + r.id;
            tr.style.background = '#d4edda';
            tr.innerHTML = `
                <td><span class="fee-group">${r.qualification_group}</span></td>
                <td class="fee-label">${r.label}</td>
                <td style="text-align:center;">
                    <span class="fee-display-${r.id} fee-value">£${parseFloat(r.fee).toFixed(2)}</span>
                    <input type="number" class="fee-input-${r.id} fee-input" value="${r.fee}" min="0" step="0.01" style="display:none;">
                </td>
                <td style="text-align:center;">
                    <span class="active-badge-${r.id} status-pill" style="background:${r.is_active?'#d4edda':'#f8d7da'};color:${r.is_active?'#155724':'#721c24'};">${r.is_active?'Active':'Inactive'}</span>
                    <input type="checkbox" class="active-input-${r.id} af-toggle" ${r.is_active?'checked':''} style="display:none;">
                </td>
                <td style="text-align:center;white-space:nowrap;">
                    <button onclick="startEdit(${r.id})" id="edit-btn-${r.id}" class="af-btn edit"><i class="fas fa-edit"></i> Edit</button>
                    <button onclick="saveRow(${r.id})" id="save-btn-${r.id}" class="af-btn save" style="display:none;"><i class="fas fa-save"></i> Save</button>
                    <button onclick="cancelEdit(${r.id})" id="cancel-btn-${r.id}" class="af-btn cancel" style="display:none;margin-left:4px;">Cancel</button>
                    <button onclick="deleteRow(${r.id},'${r.qualification_group.replace(/'/g,"\\\'")}')" id="delete-btn-${r.id}" class="af-btn" style="background:linear-gradient(135deg,#e53935,#c62828);box-shadow:0 3px 8px rgba(229,57,53,.26);margin-left:4px;"><i class="fas fa-trash"></i></button>
                </td>`;
            tbody.appendChild(tr);
            setTimeout(() => { tr.style.background = ''; }, 1500);

            // Reset form
            document.getElementById(groupId).value = '';
            document.getElementById(labelId).value = '';
            document.getElementById(feeId).value   = '';
            document.getElementById(formId).classList.remove('open');
        } else {
            errEl.textContent = data.message || 'Could not save. Please try again.';
            errEl.style.display = 'block';
        }
    })
    .catch(() => {
        errEl.textContent = 'Network error. Please try again.';
        errEl.style.display = 'block';
    });
}

function deleteRow(id, group) {
    if (!confirm('Delete fee for "' + group + '"? This cannot be undone.')) return;
    fetch('/admin/addon-fees/' + id, {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Accept': 'application/json',
        },
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            const row = document.getElementById('row-' + id);
            row.style.background = '#f8d7da';
            setTimeout(() => { row.remove(); }, 400);
        } else {
            alert('Could not delete. Please try again.');
        }
    })
    .catch(() => alert('Network error. Please try again.'));
}
</script>
@endsection
