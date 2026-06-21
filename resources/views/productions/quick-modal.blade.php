{{-- resources/views/productions/quick-modal.blade.php --}}

{{-- Warp → assigned loom man map (id, loom_man_id, loom_man_name) --}}
@php
    $warpLoomMap = [];
    foreach ($warps as $w) {
        $warpLoomMap[$w->id] = [
            'loom_man_id'   => $w->assigned_loom_man_id,
            'loom_man_name' => $w->assignedLoomMan->name ?? null,
        ];
    }
@endphp

<form id="bulkProductionForm" action="{{ route('productions.bulk-store-ajax') }}" method="POST">
    @csrf
    <div class="p-3">
        <div class="alert alert-info py-2">
            <i class="fas fa-info-circle"></i>
            Select the Warp — the assigned Loom Person will fill in automatically.
            Add rows for multiple entries.
        </div>

        <div class="table-responsive">
            <table class="table table-bordered" id="productionTable">
                <thead class="table-light">
                    <tr>
                        <th width="22%">Warp No</th>
                        <th width="18%">Loom Person</th>
                        <th width="10%">Loom No</th>
                        <th width="12%">Qty (m)</th>
                        <th width="12%">Weight (kg)</th>
                        <th width="10%">Date</th>
                        <th width="10%">Time</th>
                        <th width="6%"></th>
                    </tr>
                </thead>
                <tbody id="productionTableBody">
                    {{-- First row rendered by Blade so warp options are embedded once --}}
                    <tr class="entry-row">
                        <td>
                            <select name="entries[0][warp_id]" class="form-control warp-select" required>
                                <option value="">— Select Warp —</option>
                                @foreach($warps as $warp)
                                    <option value="{{ $warp->id }}"
                                        data-loom-id="{{ $warp->assigned_loom_man_id }}"
                                        data-loom-name="{{ $warp->assignedLoomMan->name ?? '' }}">
                                        {{ $warp->warp_no }}
                                        @if($warp->design) – {{ $warp->design->name }} @endif
                                    </option>
                                @endforeach
                            </select>
                        </td>
                        <td>
                            {{-- Display: shows assigned loom person name --}}
                            <div class="loom-display text-muted fst-italic small py-1">Select warp first</div>
                            {{-- Hidden field carries the actual loom_man_id --}}
                            <input type="hidden" name="entries[0][loom_man_id]" class="loom-man-id" required>
                        </td>
                        <td>
                            <input type="text" name="entries[0][loom_number]" class="form-control" placeholder="LOOM-01" required>
                        </td>
                        <td>
                            <input type="number" step="0.01" name="entries[0][quantity]" class="form-control" placeholder="Meters" required>
                        </td>
                        <td>
                            <input type="number" step="0.01" name="entries[0][weight]" class="form-control" placeholder="KGs" required>
                        </td>
                        <td>
                            <input type="date" name="entries[0][date]" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </td>
                        <td>
                            <input type="time" name="entries[0][time]" class="form-control" value="{{ date('H:i') }}" required>
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm remove-row" style="display:none;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-2">
            <button type="button" class="btn btn-secondary btn-sm" id="addRowBtn">
                <i class="fas fa-plus"></i> Add Another Row
            </button>
        </div>

        <div class="modal-footer px-0 pb-0 pt-3">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-1"></i> Save All Productions
            </button>
        </div>
    </div>
</form>

<script>
// Warp → assigned loom man map
const warpLoomMap = @json($warpLoomMap);

// Warp options HTML (for dynamically added rows)
const warpOptionsHtml = `<option value="">— Select Warp —</option>` +
    Object.entries(warpLoomMap).map(([id, info]) => {
        // We'll get the label from the first select's options
        return '';
    }).join('');

// Build warp option list from the rendered first row
function buildWarpOptions() {
    let html = '<option value="">— Select Warp —</option>';
    $('#productionTableBody tr:first .warp-select option').each(function() {
        if ($(this).val()) {
            html += `<option value="${$(this).val()}"
                data-loom-id="${$(this).data('loom-id')}"
                data-loom-name="${$(this).data('loom-name')}">
                ${$(this).text()}
            </option>`;
        }
    });
    return html;
}

// Auto-fill loom man when warp is selected
function applyWarpSelection(selectEl) {
    const row       = $(selectEl).closest('tr');
    const warpId    = $(selectEl).val();
    const opt       = $(selectEl).find(':selected');
    const loomId    = opt.data('loom-id');
    const loomName  = opt.data('loom-name');

    if (warpId && loomId) {
        row.find('.loom-display').html(
            `<span class="badge bg-info text-dark"><i class="fas fa-user me-1"></i>${loomName}</span>`
        );
        row.find('.loom-man-id').val(loomId);
    } else if (warpId && !loomId) {
        row.find('.loom-display').html(
            '<span class="text-warning"><i class="fas fa-exclamation-triangle me-1"></i>No loom assigned to this warp</span>'
        );
        row.find('.loom-man-id').val('');
    } else {
        row.find('.loom-display').html('<span class="text-muted fst-italic small">Select warp first</span>');
        row.find('.loom-man-id').val('');
    }
}

// Delegate warp-select change
$(document).on('change', '.warp-select', function() {
    applyWarpSelection(this);
});

let rowCount = 1;

function updateRemoveButtons() {
    const count = $('#productionTableBody tr').length;
    $('.remove-row').toggle(count > 1);
}

$('#addRowBtn').on('click', function() {
    const newRow = `
        <tr class="entry-row">
            <td>${buildWarpOptions().replace('<option value="">— Select Warp —</option>',
                '<select name="entries[' + rowCount + '][warp_id]" class="form-control warp-select" required>' +
                buildWarpOptions() + '</select>').replace(buildWarpOptions(), '')
            }</td>
        </tr>`;

    // Build the row properly
    const $row = $(`
        <tr class="entry-row">
            <td>
                <select name="entries[${rowCount}][warp_id]" class="form-control warp-select" required>
                    ${buildWarpOptions()}
                </select>
            </td>
            <td>
                <div class="loom-display text-muted fst-italic small py-1">Select warp first</div>
                <input type="hidden" name="entries[${rowCount}][loom_man_id]" class="loom-man-id" required>
            </td>
            <td><input type="text" name="entries[${rowCount}][loom_number]" class="form-control" placeholder="LOOM-01" required></td>
            <td><input type="number" step="0.01" name="entries[${rowCount}][quantity]" class="form-control" placeholder="Meters" required></td>
            <td><input type="number" step="0.01" name="entries[${rowCount}][weight]" class="form-control" placeholder="KGs" required></td>
            <td><input type="date" name="entries[${rowCount}][date]" class="form-control" value="{{ date('Y-m-d') }}" required></td>
            <td><input type="time" name="entries[${rowCount}][time]" class="form-control" value="{{ date('H:i') }}" required></td>
            <td class="text-center">
                <button type="button" class="btn btn-danger btn-sm remove-row">
                    <i class="fas fa-trash"></i>
                </button>
            </td>
        </tr>
    `);

    $('#productionTableBody').append($row);
    rowCount++;
    updateRemoveButtons();
});

$(document).on('click', '.remove-row', function() {
    $(this).closest('tr').remove();
    updateRemoveButtons();
});

updateRemoveButtons();

$('#bulkProductionForm').on('submit', function(e) {
    e.preventDefault();

    // Validate: every row must have a loom man assigned
    let valid = true;
    $('.warp-select').each(function() {
        const row = $(this).closest('tr');
        if ($(this).val() && !row.find('.loom-man-id').val()) {
            Swal.fire('Missing Loom Person',
                'The warp "' + $(this).find(':selected').text().trim() + '" has no loom person assigned. Please assign one from Warp Entry first.',
                'warning');
            valid = false;
            return false;
        }
    });
    if (!valid) return;

    $('#loading').addClass('active');
    $.ajax({
        url: $(this).attr('action'),
        method: 'POST',
        data: $(this).serialize(),
        success: function(res) {
            $('#loading').removeClass('active');
            if (res.success) {
                $('#quickModal').modal('hide');
                Swal.fire('Success!', res.message, 'success').then(() => location.reload());
            } else {
                Swal.fire('Error!', res.message, 'error');
            }
        },
        error: function(xhr) {
            $('#loading').removeClass('active');
            let errs = xhr.responseJSON?.errors;
            let msg  = errs ? Object.values(errs).map(e => e[0]).join('\n') : (xhr.responseJSON?.message || 'Something went wrong');
            Swal.fire('Error!', msg, 'error');
        }
    });
});
</script>
