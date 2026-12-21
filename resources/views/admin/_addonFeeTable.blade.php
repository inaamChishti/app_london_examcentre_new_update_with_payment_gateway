{{-- Reusable fee table partial --}}
{{-- Usage: @include('admin._addonFeeTable', ['fees' => $collection]) --}}
<table class="fee-table">
    <thead>
        <tr>
            <th>Qualification Group</th>
            <th>Label</th>
            <th style="text-align:center;">Fee (£)</th>
            <th style="text-align:center;">Active</th>
            <th style="text-align:center;">Action</th>
        </tr>
    </thead>
    <tbody id="{{ $tbodyId ?? 'fee-tbody-' . $fees->first()?->addon_type }}">
        @foreach($fees as $fee)
        <tr id="row-{{ $fee->id }}">
            <td><span class="fee-group">{{ $fee->qualification_group }}</span></td>
            <td class="fee-label">{{ $fee->label }}</td>
            <td style="text-align:center;">
                <span class="fee-display-{{ $fee->id }} fee-value">
                    £{{ number_format($fee->fee, 2) }}
                </span>
                <input type="number"
                       class="fee-input-{{ $fee->id }} fee-input"
                       value="{{ $fee->fee }}"
                       min="0" step="0.01"
                       style="display:none;">
            </td>
            <td style="text-align:center;">
                <span class="active-badge-{{ $fee->id }} status-pill"
                      style="background:{{ $fee->is_active ? '#d4edda' : '#f8d7da' }};
                             color:{{ $fee->is_active ? '#155724' : '#721c24' }};">
                    {{ $fee->is_active ? 'Active' : 'Inactive' }}
                </span>
                <input type="checkbox"
                       class="active-input-{{ $fee->id }} af-toggle"
                       {{ $fee->is_active ? 'checked' : '' }}
                       style="display:none;">
            </td>
            <td style="text-align:center;white-space:nowrap;">
                <button onclick="startEdit({{ $fee->id }})"
                        id="edit-btn-{{ $fee->id }}"
                        class="af-btn edit">
                    <i class="fas fa-edit"></i> Edit
                </button>
                <button onclick="saveRow({{ $fee->id }})"
                        id="save-btn-{{ $fee->id }}"
                        class="af-btn save"
                        style="display:none;">
                    <i class="fas fa-save"></i> Save
                </button>
                <button onclick="cancelEdit({{ $fee->id }})"
                        id="cancel-btn-{{ $fee->id }}"
                        class="af-btn cancel"
                        style="display:none;margin-left:4px;">
                    Cancel
                </button>
                <button onclick="deleteRow({{ $fee->id }}, '{{ addslashes($fee->qualification_group) }}')"
                        id="delete-btn-{{ $fee->id }}"
                        class="af-btn"
                        style="background:linear-gradient(135deg,#e53935,#c62828);box-shadow:0 3px 8px rgba(229,57,53,.26);margin-left:4px;">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
