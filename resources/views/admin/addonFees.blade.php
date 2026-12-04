@extends('layouts.app')

@section('content')
<div class="container-fluid" style="padding:24px;">
    <div style="max-width:860px;margin:0 auto;">

        {{-- Header --}}
        <div style="background:#F87A14;border-radius:8px 8px 0 0;padding:18px 24px;display:flex;align-items:center;gap:14px;">
            <i class="fas fa-tag fa-lg" style="color:#fff;"></i>
            <div>
                <h4 style="margin:0;color:#fff;font-weight:700;">Mock Exam Add-on Fees</h4>
                <p style="margin:0;color:rgba(255,255,255,.85);font-size:12px;">
                    Set the fee charged per subject when a candidate selects a mock exam. Changes apply immediately to new registrations.
                </p>
            </div>
        </div>

        {{-- Flash messages --}}
        @if(session('success'))
            <div style="background:#d4edda;border:1px solid #c3e6cb;color:#155724;padding:12px 18px;border-radius:0;font-size:13px;">
                <i class="fas fa-check-circle" style="margin-right:6px;"></i>{{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div style="background:#f8d7da;border:1px solid #f5c6cb;color:#721c24;padding:12px 18px;border-radius:0;font-size:13px;">
                <i class="fas fa-exclamation-circle" style="margin-right:6px;"></i>{{ session('error') }}
            </div>
        @endif

        {{-- Table --}}
        <div style="background:#fff;border:1px solid #e3e3e9;border-top:0;border-radius:0 0 8px 8px;padding:24px;">
            <table style="width:100%;border-collapse:collapse;font-size:13px;">
                <thead>
                    <tr style="background:#f7f7fb;">
                        <th style="padding:10px 14px;text-align:left;border-bottom:2px solid #e3e3e9;color:#444;">Qualification Group</th>
                        <th style="padding:10px 14px;text-align:left;border-bottom:2px solid #e3e3e9;color:#444;">Label</th>
                        <th style="padding:10px 14px;text-align:center;border-bottom:2px solid #e3e3e9;color:#444;">Fee (£)</th>
                        <th style="padding:10px 14px;text-align:center;border-bottom:2px solid #e3e3e9;color:#444;">Active</th>
                        <th style="padding:10px 14px;text-align:center;border-bottom:2px solid #e3e3e9;color:#444;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fees as $fee)
                    <tr style="border-bottom:1px solid #f0f0f4;" id="row-{{ $fee->id }}">
                        <td style="padding:12px 14px;font-weight:600;color:#303044;">
                            {{ $fee->qualification_group }}
                        </td>
                        <td style="padding:12px 14px;color:#555;">{{ $fee->label }}</td>
                        <td style="padding:12px 14px;text-align:center;">
                            <span class="fee-display-{{ $fee->id }}" style="font-weight:700;color:#F87A14;">
                                £{{ number_format($fee->fee, 2) }}
                            </span>
                            <input type="number"
                                   class="fee-input-{{ $fee->id }}"
                                   value="{{ $fee->fee }}"
                                   min="0" step="0.01"
                                   style="display:none;width:90px;padding:5px 8px;border:1px solid #d4d4df;border-radius:4px;font-size:13px;text-align:center;">
                        </td>
                        <td style="padding:12px 14px;text-align:center;">
                            <span class="active-badge-{{ $fee->id }}"
                                  style="padding:3px 10px;border-radius:12px;font-size:11px;font-weight:700;
                                         background:{{ $fee->is_active ? '#d4edda' : '#f8d7da' }};
                                         color:{{ $fee->is_active ? '#155724' : '#721c24' }};">
                                {{ $fee->is_active ? 'Active' : 'Inactive' }}
                            </span>
                            <input type="checkbox"
                                   class="active-input-{{ $fee->id }}"
                                   {{ $fee->is_active ? 'checked' : '' }}
                                   style="display:none;">
                        </td>
                        <td style="padding:12px 14px;text-align:center;">
                            {{-- Edit button --}}
                            <button onclick="startEdit({{ $fee->id }})"
                                    id="edit-btn-{{ $fee->id }}"
                                    style="padding:6px 14px;background:#1976D2;color:#fff;border:0;border-radius:4px;font-size:12px;cursor:pointer;">
                                <i class="fas fa-edit"></i> Edit
                            </button>
                            {{-- Save button (hidden until edit) --}}
                            <button onclick="saveRow({{ $fee->id }})"
                                    id="save-btn-{{ $fee->id }}"
                                    style="display:none;padding:6px 14px;background:#28a745;color:#fff;border:0;border-radius:4px;font-size:12px;cursor:pointer;">
                                <i class="fas fa-save"></i> Save
                            </button>
                            {{-- Cancel button (hidden until edit) --}}
                            <button onclick="cancelEdit({{ $fee->id }})"
                                    id="cancel-btn-{{ $fee->id }}"
                                    style="display:none;padding:6px 10px;background:#6c757d;color:#fff;border:0;border-radius:4px;font-size:12px;cursor:pointer;margin-left:4px;">
                                Cancel
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <p style="margin-top:18px;color:#888;font-size:11px;">
                <i class="fas fa-info-circle" style="color:#F87A14;margin-right:4px;"></i>
                These fees are applied per subject when a candidate ticks "Add Mock Exam" on the registration form.
                GCSE and IGCSE share the same fee tier. A-Level fee is £160 base + £150 extra = £310 (as per specification).
            </p>
        </div>

    </div>
</div>

<script>
// Store original values so Cancel can restore them
const origFee    = {};
const origActive = {};

function startEdit(id) {
    // Store originals
    origFee[id]    = document.querySelector('.fee-input-'    + id).value;
    origActive[id] = document.querySelector('.active-input-' + id).checked;

    // Show inputs, hide display
    document.querySelector('.fee-display-' + id).style.display  = 'none';
    document.querySelector('.fee-input-'   + id).style.display  = 'inline-block';
    document.querySelector('.active-badge-'+ id).style.display  = 'none';
    document.querySelector('.active-input-'+ id).style.display  = 'inline-block';

    document.getElementById('edit-btn-'   + id).style.display   = 'none';
    document.getElementById('save-btn-'   + id).style.display   = 'inline-block';
    document.getElementById('cancel-btn-' + id).style.display   = 'inline-block';
}

function cancelEdit(id) {
    // Restore display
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
            // Update display values
            const feeFloat = parseFloat(fee).toFixed(2);
            document.querySelector('.fee-display-' + id).textContent = '£' + feeFloat;

            const badge = document.querySelector('.active-badge-' + id);
            badge.textContent  = isActive ? 'Active' : 'Inactive';
            badge.style.background = isActive ? '#d4edda' : '#f8d7da';
            badge.style.color      = isActive ? '#155724' : '#721c24';

            cancelEdit(id);

            // Brief green flash on the row
            const row = document.getElementById('row-' + id);
            row.style.background = '#d4edda';
            setTimeout(() => { row.style.background = ''; }, 1200);
        } else {
            alert(data.message || 'Could not save. Please try again.');
        }
    })
    .catch(() => alert('Network error. Please try again.'));
}
</script>
@endsection
