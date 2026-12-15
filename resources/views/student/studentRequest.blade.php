@extends('layouts.app')

@section('content')
    <div class="container-fluid" style="padding: 20px;">

        {{-- Flash messages (approve / delete redirects) --}}
        @if (session('success'))
        <script>document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({ icon: 'success', title: 'Done', text: '{{ addslashes(session('success')) }}', confirmButtonColor: '#F87A14' });
        });</script>
        @endif
        @if (session('error'))
        <script>document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({ icon: 'error', title: 'Error', text: '{{ addslashes(session('error')) }}', confirmButtonColor: '#F87A14' });
        });</script>
        @endif

        {{-- ── Page heading (prototype: "Candidate approval & exam management") ── --}}
        <div style="max-width:1500px;margin:0 auto;font-family:'Nunito',sans-serif;color:#263244;">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap;margin-bottom:22px;">
                <div>
                    <h1 style="margin:0;font-size:26px;font-weight:800;color:#263244;">Candidate approval &amp; exam management</h1>
                    <p style="margin:6px 0 0;font-size:13px;color:#687586;">
                        {{ $currentSession ?? 'Current session' }} ·
                        <span id="lecCountLabel">{{ $stats['awaiting'] + $stats['approved'] }} applications</span>
                    </p>
                </div>
                <button id="exportBtn" class="btn"
                    style="background-color:#22c55e;border:none;padding:9px 18px;border-radius:7px;color:#fff;font-weight:700;font-size:13px;">
                    <i class="fas fa-file-export" style="margin-right:6px;"></i> Export to Excel
                </button>
            </div>

            {{-- ── Stat cards (prototype: Paid / Awaiting approval / Approved) ── --}}
            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin:0 0 22px;">
                <div class="card" style="border:1px solid #dfe3e8;border-radius:10px;padding:20px;box-shadow:none;margin-bottom:0;">
                    <span style="font-size:13px;color:#687586;font-weight:600;">Paid applications</span>
                    <b style="display:block;font-size:30px;margin-top:8px;color:#176437;" id="statPaid">{{ $stats['paid'] }}</b>
                </div>
                <div class="card" style="border:1px solid #dfe3e8;border-radius:10px;padding:20px;box-shadow:none;margin-bottom:0;">
                    <span style="font-size:13px;color:#687586;font-weight:600;">Awaiting approval</span>
                    <b style="display:block;font-size:30px;margin-top:8px;color:#92520a;" id="statAwaiting">{{ $stats['awaiting'] }}</b>
                </div>
                <div class="card" style="border:1px solid #dfe3e8;border-radius:10px;padding:20px;box-shadow:none;margin-bottom:0;">
                    <span style="font-size:13px;color:#687586;font-weight:600;">Approved</span>
                    <b style="display:block;font-size:30px;margin-top:8px;color:#176437;" id="statApproved">{{ $stats['approved'] }}</b>
                </div>
            </div>

            {{-- ── Application queue ── --}}
            <div class="card" style="border:1px solid #dfe3e8;border-radius:10px;padding:20px;box-shadow:none;margin-bottom:0;">
                <h2 style="font-size:18px;font-weight:800;margin:0 0 16px;">Application queue</h2>

                <div style="display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px;">
                    <input id="lecQueueSearch" type="text" placeholder="Search candidate or reference"
                        style="flex:1;min-width:220px;padding:10px 12px;border:1px solid #d5d9df;border-radius:6px;font:inherit;font-size:13px;">
                    <select id="lecQueueStatus" style="padding:10px 12px;border:1px solid #d5d9df;border-radius:6px;font:inherit;font-size:13px;">
                        <option value="">All statuses</option>
                        <option value="awaiting">Awaiting approval</option>
                        <option value="approved">Approved</option>
                    </select>
                </div>

                <div style="overflow-x:auto;overflow-y:visible;width:100%;">
                    <table id="studentRequestTable" style="width:100%;min-width:700px;font-size:13px;border-collapse:collapse;text-align:left;table-layout:auto;">
                        <thead>
                            <tr style="color:#687586;font-size:12px;background:#f8f9fa;">
                                <th style="padding:14px 10px;border-bottom:1px solid #e8ebef;white-space:nowrap;">Reference</th>
                                <th style="padding:14px 10px;border-bottom:1px solid #e8ebef;white-space:nowrap;">Candidate</th>
                                <th style="padding:14px 10px;border-bottom:1px solid #e8ebef;white-space:nowrap;">Payment</th>
                                <th style="padding:14px 10px;border-bottom:1px solid #e8ebef;white-space:nowrap;">Status</th>
                                <th style="padding:14px 10px;border-bottom:1px solid #e8ebef;white-space:nowrap;min-width:220px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach ($students as $request)
                            @php
                                $isApproved = (int) $request->is_approved === 1;
                                $booking = $request->latestBooking;
                                $isPaid = $booking && str_starts_with((string) $booking->payment_status, 'paid');
                                $isOffline = (bool) $request->offline_payment;
                                $offlineInvoice  = $invoices[$request->id] ?? null;
                                $isOfflineUnpaid = $isOffline && $offlineInvoice && $offlineInvoice->invoice_status === 'unpaid';
                                $isOfflinePaid   = $isOffline && ($isPaid || ($offlineInvoice && $offlineInvoice->invoice_status === 'paid'));
                                $amount = $booking ? ($booking->amount_pence / 100) : ($invoices[$request->id]->total_fee ?? null);
                                $hasInvoice = in_array($request->id, $invoicedRequestIds);
                                // Board — subject list for the registration email modal prefill
                                $boards = (array) ($request->exam_board ?? []);
                                $subjects = (array) ($request->subject_name ?? []);
                                $formattedSubjects = [];
                                foreach ($subjects as $i => $sn) {
                                    $formattedSubjects[] = trim(($boards[$i] ?? 'Exam Board') . ' - ' . $sn);
                                }
                            @endphp
                            <tr id="request-row-{{ $request->id }}"
                                data-search="{{ strtolower($request->first_name . ' ' . $request->surname . ' ' . ($request->registration_reference ?? $request->id)) }}"
                                data-status="{{ $isApproved ? 'approved' : 'awaiting' }}"
                                style="transition:background-color .3s ease;{{ $hasInvoice ? 'background-color:#e5f5e9 !important;' : '' }}border-bottom:1px solid #e8ebef;">
                                <td style="padding:12px 10px;vertical-align:middle;font-weight:700;white-space:nowrap;">
                                    {{ $request->registration_reference ?: ('#REQ-' . $request->id) }}
                                    @if ($request->result_sheet_pending)
                                        <span style="display:block;font-size:10px;color:#b95400;font-weight:600;">Result sheet awaited</span>
                                    @endif
                                </td>
                                <td style="padding:12px 10px;vertical-align:middle;">
                                    <div style="font-weight:700;">{{ $request->first_name }} {{ $request->surname }}</div>
                                    <div style="font-size:11px;color:#8090a0;">{{ $request->email }}</div>
                                    <div style="font-size:11px;color:#8090a0;">{{ \Carbon\Carbon::parse($request->created_at)->format('d/m/Y') }}</div>
                                </td>
                                <td style="padding:12px 10px;vertical-align:middle;white-space:nowrap;">
                                    @if ($isOfflinePaid)
                                        <span style="display:inline-block;border-radius:20px;padding:5px 10px;background:#d1fae5;color:#065f46;font-weight:700;">
                                            <i class="fas fa-university" style="margin-right:4px;font-size:10px;"></i>Offline · Paid £{{ number_format($amount ?? 0, 2) }}
                                        </span>
                                    @elseif ($isOfflineUnpaid)
                                        <span style="display:inline-block;border-radius:20px;padding:5px 10px;background:#fdecea;color:#b02a37;font-weight:700;">
                                            <i class="fas fa-university" style="margin-right:4px;font-size:10px;"></i>Offline · UNPAID £{{ number_format($amount ?? 0, 2) }}
                                        </span>
                                    @elseif ($isPaid)
                                        <span style="display:inline-block;border-radius:20px;padding:5px 10px;background:#e5f5e9;color:#176437;font-weight:700;">
                                            Paid £{{ number_format($amount ?? 0, 2) }}
                                        </span>
                                    @elseif ($booking && $booking->payment_status === 'pending')
                                        <span style="display:inline-block;border-radius:20px;padding:5px 10px;background:#fff0d9;color:#92520a;font-weight:700;">
                                            Pending £{{ number_format($amount ?? 0, 2) }}
                                        </span>
                                    @elseif ($booking)
                                        <span style="display:inline-block;border-radius:20px;padding:5px 10px;background:#fdecea;color:#b02a37;font-weight:700;">
                                            {{ ucfirst(str_replace('_', ' ', $booking->payment_status)) }}
                                        </span>
                                    @elseif ($hasInvoice)
                                        <span style="display:inline-block;border-radius:20px;padding:5px 10px;background:#fff0d9;color:#92520a;font-weight:700;">
                                            Invoice sent £{{ number_format($amount ?? 0, 2) }}
                                        </span>
                                    @else
                                        <span style="display:inline-block;border-radius:20px;padding:5px 10px;background:#fff0d9;color:#92520a;font-weight:700;">Unpaid</span>
                                    @endif
                                </td>
                                <td style="padding:12px 10px;vertical-align:middle;white-space:nowrap;">
                                    @if ($isApproved)
                                        <span style="display:inline-block;border-radius:20px;padding:5px 10px;background:#e5f5e9;color:#176437;font-weight:700;">Approved</span>
                                    @else
                                        <span style="display:inline-block;border-radius:20px;padding:5px 10px;background:#fff0d9;color:#92520a;font-weight:700;">Awaiting approval</span>
                                    @endif
                                </td>
                                <td style="padding:12px 10px;vertical-align:middle;min-width:220px;">
                                    <div style="display:flex;gap:5px;align-items:center;flex-wrap:wrap;">
                                        <a href="{{ url('view-request-studentReq/' . $request->id) }}" title="View"
                                            style="background-color:#24b572;border:none;padding:0.3rem 0.6rem;border-radius:0.25rem;color:white;">
                                            <i class="fas fa-eye" style="font-size:0.8rem;"></i>
                                        </a>
                                        @if ($isApproved)
                                            <a href="{{ url('modify-approved-student/' . $request->id) }}" title="Modify approved student"
                                                style="background-color:#F87A14;border:none;padding:0.3rem 0.6rem;border-radius:0.25rem;color:white;">
                                                <i class="fas fa-user-check" style="font-size:0.8rem;"></i>
                                            </a>
                                        @else
                                            <a href="{{ url('edit-request/' . $request->id) }}" title="Edit"
                                                style="background-color:#F87A14;border:none;padding:0.3rem 0.6rem;border-radius:0.25rem;color:white;">
                                                <i class="fas fa-edit" style="font-size:0.8rem;"></i>
                                            </a>
                                            <button onclick="confirmDelete('{{ $request->id }}')" title="Delete"
                                                style="background-color:#dc3545;border:none;padding:0.3rem 0.6rem;border-radius:0.25rem;color:white;">
                                                <i class="fas fa-trash" style="font-size:0.8rem;"></i>
                                            </button>
                                            <button onclick='openEmailModal({{ $request->id }}, @json($request->email))' title="Send Custom Email"
                                                style="background-color:#007bff;border:none;padding:0.3rem 0.6rem;border-radius:0.25rem;color:white;">
                                                <i class="fas fa-envelope" style="font-size:0.8rem;"></i>
                                            </button>
                                            <button onclick='openRegistrationEmailModal({{ $request->id }}, @json($request->email), @json($request->first_name . " " . $request->surname), @json($formattedSubjects))' title="Send Registration Email"
                                                style="background-color:#17a2b8;border:none;padding:0.3rem 0.6rem;border-radius:0.25rem;color:white;">
                                                <i class="fas fa-paper-plane" style="font-size:0.8rem;"></i>
                                            </button>
                                            @if ($isOfflineUnpaid)
                                                <button onclick="markAsPaid('{{ $request->id }}', '{{ $request->first_name }} {{ $request->surname }}')"
                                                    title="Mark offline payment as received"
                                                    style="background-color:#16a34a;border:none;padding:0.35rem 0.9rem;border-radius:0.3rem;color:white;font-weight:700;font-size:0.75rem;">
                                                    <i class="fas fa-sterling-sign" style="margin-right:4px;"></i> Mark Paid
                                                </button>
                                            @else
                                                <form method="POST" action="{{ url('approve-proceed/' . $request->id) }}" style="display:inline;">
                                                    @csrf
                                                    <button type="submit" title="Approve this application"
                                                        style="background-color:#F87A14;border:none;padding:0.35rem 0.9rem;border-radius:0.3rem;color:white;font-weight:700;font-size:0.75rem;">
                                                        <i class="fas fa-check" style="margin-right:4px;"></i> Approve
                                                    </button>
                                                </form>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        @if ($students->isEmpty())
                            <tr><td colspan="5" style="padding:22px;text-align:center;color:#8090a0;">No applications for this session.</td></tr>
                        @endif
                        </tbody>
                    </table>
                </div>

                <div style="font-size:12px;color:#687586;margin-top:14px;" id="lecQueueCount"></div>
            </div>
        </div>

        {{-- ── Client-side search + status filter (prototype behaviour) ── --}}
        <script>
            (function () {
                var search = document.getElementById('lecQueueSearch');
                var statusSel = document.getElementById('lecQueueStatus');
                function applyFilters() {
                    var q = (search.value || '').toLowerCase().trim();
                    var st = statusSel.value;
                    var rows = document.querySelectorAll('#studentRequestTable tbody tr[id^="request-row-"]');
                    var visible = 0, total = rows.length;
                    rows.forEach(function (row) {
                        var matchQ = !q || (row.getAttribute('data-search') || '').indexOf(q) !== -1;
                        var matchS = !st || row.getAttribute('data-status') === st;
                        var show = matchQ && matchS;
                        row.style.display = show ? '' : 'none';
                        if (show) visible++;
                    });
                    document.getElementById('lecQueueCount').textContent = 'Showing ' + visible + ' of ' + total + ' applications';
                    document.getElementById('lecCountLabel').textContent = total + ' applications';
                }
                search.addEventListener('input', applyFilters);
                statusSel.addEventListener('change', applyFilters);
                applyFilters();
            })();
        </script>

        <!-- Custom Email Modal -->
        <div class="modal fade" id="emailModal" tabindex="-1" aria-labelledby="emailModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="emailModalLabel">Send Custom Email</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="emailForm" enctype="multipart/form-data">
                            <input type="hidden" id="requestId" name="request_id">
                            <div class="mb-3">
                                <label for="email" class="form-label">Recipient Email</label>
                                <input type="email" class="form-control" id="email" name="email" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="subject" class="form-label">Subject</label>
                                <input type="text" class="form-control" id="subject" name="subject" required>
                            </div>
                            <div class="mb-3">
                                <label for="message" class="form-label">Message</label>
                                <textarea class="form-control" id="message" name="message" rows="5" required></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="attachment" class="form-label">Attach PDF (Optional)</label>
                                <input type="file" class="form-control" id="attachment" name="attachments[]"
                                    accept=".pdf" multiple>
                                <small class="form-text text-muted">Optional: You can select multiple PDF files. Select files multiple times to add more.</small>
                                <div id="fileList" class="mt-2" style="display: none;">
                                    <small class="text-muted">Selected files:</small>
                                    <ul id="fileListItems" class="list-unstyled mt-1"></ul>
                                </div>
                            </div>
                        </form>
                        <div id="emailLoader" style="display: none; text-align: center; margin-top: 15px;">
                            <div class="spinner-border text-primary" style="color: #4fc3f7 !important;" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <span style="margin-left: 10px; color: #01579b; font-weight: 500;">Please wait, email is
                                sending...</span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="sendEmailBtn">Send</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Registration Email Modal -->
        <div class="modal fade" id="registrationEmailModal" tabindex="-1" aria-labelledby="registrationEmailModalLabel"
            aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="registrationEmailModalLabel">Send Registration Email</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="registrationEmailForm" enctype="multipart/form-data">
                            <input type="hidden" id="regRequestId" name="request_id">
                            <div class="mb-3">
                                <label for="regEmail" class="form-label">Recipient Email</label>
                                <input type="email" class="form-control" id="regEmail" name="email" readonly>
                            </div>
                            <div class="mb-3">
                                <label for="regCc" class="form-label">CC Email <span class="text-muted">(Optional)</span></label>
                                <input type="email" class="form-control" id="regCc" name="cc_email" placeholder="Enter CC email address">
                                <small class="form-text text-muted">Email will also be sent to this address.</small>
                            </div>
                            <div class="mb-3">
                                <label for="candidateName" class="form-label">Candidate Name</label>
                                <input type="text" class="form-control" id="candidateName" name="candidate_name"
                                    readonly>
                            </div>
                            <div class="mb-3">
                                <label for="subjects" class="form-label">Subjects (one per line)</label>
                                <textarea class="form-control" id="subjects" name="subjects[]" rows="4" required
                                    placeholder="Enter each subject in the format: EXAM BOARD - Subject name"></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="totalFee" class="form-label">Total Fee (£)</label>
                                <input type="number" class="form-control" id="totalFee" name="total_fee"
                                    step="0.01" required>
                            </div>
                            <div class="mb-3">
                                <label for="paymentDeadline" class="form-label">Payment Deadline</label>
                                <input type="date" class="form-control" id="paymentDeadline" name="payment_deadline"
                                    required>
                            </div>
                            <div class="mb-3">
                                <label for="regAttachment" class="form-label">Attach Files (Optional)</label>
                                <input type="file" class="form-control" id="regAttachment" name="attachments[]"
                                    multiple>
                                <small class="form-text text-muted">Optional: You can select multiple files. Select files multiple times to add more.</small>
                                <div id="regFileList" class="mt-2" style="display: none;">
                                    <small class="text-muted">Selected files:</small>
                                    <ul id="regFileListItems" class="list-unstyled mt-1"></ul>
                                </div>
                            </div>
                        </form>
                        <div id="regEmailLoader" style="display: none; text-align: center; margin-top: 15px;">
                            <div class="spinner-border text-primary" style="color: #4fc3f7 !important;" role="status">
                                <span class="visually-hidden">Loading...</span>
                            </div>
                            <span style="margin-left: 10px; color: #01579b; font-weight: 500;">Please wait, email is
                                sending...</span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary" id="sendRegistrationEmailBtn">Send</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

    <script>
        // Define Toast with sky-themed styling
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            background: '#e3f2fd',
            iconColor: '#0288d1',
            customClass: {
                popup: 'sky-toast',
                title: 'sky-toast-title'
            },
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer);
                toast.addEventListener('mouseleave', Swal.resumeTimer);
            }
        });

        // Export to Excel
        document.getElementById('exportBtn').addEventListener('click', function() {
            // Prepare data for export
            const studentsData = [
                @foreach ($students as $request)
                    {
                        "Reference": "{{ $request->registration_reference ?: ('#REQ-' . $request->id) }}",
                        "Full Name": "{{ $request->first_name }} {{ $request->surname }}",
                        "Email": "{{ $request->email }}",
                        "Status": "{{ (int) $request->is_approved === 1 ? 'Approved' : 'Awaiting approval' }}",
                        "Payment": "{{ $request->latestBooking && str_starts_with((string) $request->latestBooking->payment_status, 'paid') ? 'Paid' : 'Unpaid' }}",
                        "Contact Number": "{{ $request->contact_number }}",
                        "Emergency Contact": "{{ $request->emergency_contact }}",
                        "Exam Board": "{{ is_string($request->exam_board) ? (json_decode($request->exam_board, true) ? implode(', ', json_decode($request->exam_board, true)) : $request->exam_board) : (is_array($request->exam_board) ? implode(', ', $request->exam_board) : $request->exam_board) }}",
                        "Subject Name": "{{ is_string($request->subject_name) ? (json_decode($request->subject_name, true) ? implode(', ', json_decode($request->subject_name, true)) : $request->subject_name) : (is_array($request->subject_name) ? implode(', ', $request->subject_name) : $request->subject_name) }}",
                        "Form Filling Date": "{{ $request->form_filling_date ? \Carbon\Carbon::parse($request->form_filling_date)->format('d/m/Y') : '' }}",
                        "Access Arrangement": "{{ $request->access_arrangement ? 'Yes' : 'No' }}"
                    }@if (!$loop->last),@endif
                @endforeach
            ];

            // Define headers separately
            const headers = {
                "Reference": "Reference",
                "Full Name": "Full Name",
                "Email": "Email",
                "Status": "Status",
                "Payment": "Payment",
                "Contact Number": "Contact Number",
                "Emergency Contact": "Emergency Contact",
                "Exam Board": "Exam Board",
                "Subject Name": "Subject Name",
                "Form Filling Date": "Form Filling Date",
                "Access Arrangement": "Access Arrangement"
            };

            // Convert to worksheet with headers
            const ws = XLSX.utils.json_to_sheet(studentsData, {
                header: Object.keys(headers),
                skipHeader: false
            });
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Student Requests");

            // Generate Excel file and trigger download
            XLSX.writeFile(wb, "student_requests.xlsx");
        });

        function markAsPaid(requestId, candidateName) {
            Swal.fire({
                title: 'Mark payment as received?',
                html: '<div style="text-align:left;font-size:14px;">Candidate: <strong>' + candidateName + '</strong><br><br>This will:<br>• Mark the invoice as <strong style="color:#065f46;">PAID</strong><br>• Send a payment confirmation email to the candidate<br>• Update the booking status</div>',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-check"></i> Yes, mark as paid',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    const url = '/student-requests/' + requestId + '/mark-paid';
                    fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Accept': 'application/json',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({})
                    })
                    .then(r => r.json())
                    .then(data => {
                        if (data.success) {
                            Toast.fire({ icon: 'success', title: data.message || 'Marked as paid' });
                            // Update the badge in the row without full reload
                            const row = document.getElementById('request-row-' + requestId);
                            if (row) {
                                const paymentCell = row.querySelector('td:nth-child(3)');
                                if (paymentCell) {
                                    paymentCell.innerHTML = '<span style="display:inline-block;border-radius:20px;padding:5px 10px;background:#d1fae5;color:#065f46;font-weight:700;"><i class=\'fas fa-university\' style=\'margin-right:4px;font-size:10px;\'></i>Offline · Paid</span>';
                                }
                                // Hide the Mark Paid button
                                const markPaidBtn = row.querySelector('button[onclick^="markAsPaid"]');
                                if (markPaidBtn) markPaidBtn.remove();
                            }
                        } else {
                            Toast.fire({ icon: 'error', title: data.message || 'Failed to mark as paid' });
                        }
                    })
                    .catch(() => Toast.fire({ icon: 'error', title: 'Network error. Please try again.' }));
                }
            });
        }

        function confirmDelete(requestId) {            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    const deleteUrl = "{{ route('student-requests.delete', ':id') }}".replace(':id', requestId);

                    fetch(deleteUrl, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Accept': 'application/json',
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({
                                _method: 'DELETE'
                            })
                        })
                        .then(response => {
                            if (!response.ok) {
                                return response.json().then(err => {
                                    throw new Error(err.message || 'Network response was not ok');
                                });
                            }
                            return response.json();
                        })
                        .then(data => {
                            Toast.fire({
                                icon: 'success',
                                title: data.message
                            });
                            const row = document.getElementById('request-row-' + requestId);
                            if (row) {
                                row.remove();
                            }
                        })
                        .catch(error => {
                            Toast.fire({
                                icon: 'error',
                                title: error.message || 'Error deleting student request'
                            });
                        });
                }
            });
        }

        // Global array to store selected files for custom email
        let selectedFiles = [];

        function openEmailModal(requestId, email) {
            document.getElementById('requestId').value = requestId;
            document.getElementById('email').value = email;
            document.getElementById('subject').value = '';
            document.getElementById('message').value = '';
            document.getElementById('attachment').value = '';
            selectedFiles = [];
            document.getElementById('fileList').style.display = 'none';
            document.getElementById('fileListItems').innerHTML = '';
            document.getElementById('emailLoader').style.display = 'none';
            const emailModal = new bootstrap.Modal(document.getElementById('emailModal'));
            emailModal.show();
        }

        // Function to display selected files for custom email
        function displayFiles() {
            const fileList = document.getElementById('fileList');
            const fileListItems = document.getElementById('fileListItems');

            if (selectedFiles.length > 0) {
                fileList.style.display = 'block';
                fileListItems.innerHTML = '';
                selectedFiles.forEach((file, index) => {
                    const li = document.createElement('li');
                    li.className = 'mb-1 d-flex justify-content-between align-items-center';
                    li.innerHTML = `
                        <small><i class="fas fa-file-pdf text-danger"></i> ${file.name}</small>
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeFile(${index})" style="padding: 0.1rem 0.4rem; font-size: 0.7rem;">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    fileListItems.appendChild(li);
                });
            } else {
                fileList.style.display = 'none';
                fileListItems.innerHTML = '';
            }
        }

        // Function to remove a file from custom email
        function removeFile(index) {
            selectedFiles.splice(index, 1);
            displayFiles();
        }

        // Handle file selection for custom email
        document.getElementById('attachment').addEventListener('change', function() {
            const newFiles = Array.from(this.files);
            newFiles.forEach(file => {
                const exists = selectedFiles.some(existingFile =>
                    existingFile.name === file.name && existingFile.size === file.size
                );
                if (!exists) {
                    selectedFiles.push(file);
                }
            });
            this.value = '';
            displayFiles();
        });

        // Global array to store all selected files for registration email
        let regSelectedFiles = [];

        function openRegistrationEmailModal(requestId, email, candidateName, subjects) {
            document.getElementById('regRequestId').value = requestId;
            document.getElementById('regEmail').value = email;
            document.getElementById('candidateName').value = candidateName;
            // Display subjects in the format exam_board-course_type-subject_name, one per line
            document.getElementById('subjects').value = subjects.length ? subjects.join('\n') : 'No subjects available';
            document.getElementById('totalFee').value = '';
            document.getElementById('paymentDeadline').value = '';
            document.getElementById('regCc').value = ''; // Clear CC field
            document.getElementById('regAttachment').value = ''; // Clear file input
            regSelectedFiles = []; // Clear selected files array
            document.getElementById('regFileList').style.display = 'none'; // Hide file list
            document.getElementById('regFileListItems').innerHTML = ''; // Clear file list items
            document.getElementById('regEmailLoader').style.display = 'none';
            const registrationEmailModal = new bootstrap.Modal(document.getElementById('registrationEmailModal'));
            registrationEmailModal.show();
        }

        // Function to display all selected files for registration email
        function displayRegFiles() {
            const fileList = document.getElementById('regFileList');
            const fileListItems = document.getElementById('regFileListItems');

            if (regSelectedFiles.length > 0) {
                fileList.style.display = 'block';
                fileListItems.innerHTML = '';
                regSelectedFiles.forEach((file, index) => {
                    const li = document.createElement('li');
                    li.className = 'mb-1 d-flex justify-content-between align-items-center';
                    // Determine icon based on file type
                    let iconClass = 'fas fa-file';
                    if (file.type.includes('pdf')) {
                        iconClass = 'fas fa-file-pdf text-danger';
                    } else if (file.type.includes('image')) {
                        iconClass = 'fas fa-file-image text-primary';
                    } else if (file.type.includes('word') || file.name.endsWith('.doc') || file.name.endsWith('.docx')) {
                        iconClass = 'fas fa-file-word text-info';
                    } else if (file.type.includes('excel') || file.name.endsWith('.xls') || file.name.endsWith('.xlsx')) {
                        iconClass = 'fas fa-file-excel text-success';
                    }
                    li.innerHTML = `
                        <small><i class="${iconClass}"></i> ${file.name}</small>
                        <button type="button" class="btn btn-sm btn-danger" onclick="removeRegFile(${index})" style="padding: 0.1rem 0.4rem; font-size: 0.7rem;">
                            <i class="fas fa-times"></i>
                        </button>
                    `;
                    fileListItems.appendChild(li);
                });
            } else {
                fileList.style.display = 'none';
                fileListItems.innerHTML = '';
            }
        }

        // Function to remove a file from registration email
        function removeRegFile(index) {
            regSelectedFiles.splice(index, 1);
            displayRegFiles();
        }

        // Display selected files for registration email - add to existing array instead of replacing
        document.getElementById('regAttachment').addEventListener('change', function() {
            const newFiles = Array.from(this.files);
            
            // Add new files to the existing array
            newFiles.forEach(file => {
                // Check if file already exists (by name and size to avoid duplicates)
                const exists = regSelectedFiles.some(existingFile => 
                    existingFile.name === file.name && existingFile.size === file.size
                );
                if (!exists) {
                    regSelectedFiles.push(file);
                }
            });

            // Clear the input so user can select more files
            this.value = '';
            
            // Display all files
            displayRegFiles();
        });

        document.getElementById('sendEmailBtn').addEventListener('click', function() {
            const formData = new FormData();
            const sendButton = document.getElementById('sendEmailBtn');
            const loader = document.getElementById('emailLoader');

            // Add form fields manually
            formData.append('request_id', document.getElementById('requestId').value);
            formData.append('email', document.getElementById('email').value);
            formData.append('subject', document.getElementById('subject').value);
            formData.append('message', document.getElementById('message').value);

            // Validate and append files
            const maxSize = 5 * 1024 * 1024;
            for (let i = 0; i < selectedFiles.length; i++) {
                const file = selectedFiles[i];
                if (file.type !== 'application/pdf') {
                    Toast.fire({
                        icon: 'error',
                        title: 'Please upload only valid PDF files. Invalid file: ' + file.name
                    });
                    return;
                }
                if (file.size > maxSize) {
                    Toast.fire({
                        icon: 'error',
                        title: 'File size exceeds 5MB limit: ' + file.name
                    });
                    return;
                }
            }

            // Append files
            selectedFiles.forEach(file => {
                formData.append('attachments[]', file);
            });

            loader.style.display = 'flex';
            sendButton.disabled = true;
            sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

            fetch("{{ route('student-requests.send-email') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => {
                            throw new Error(err.message || 'Failed to send email');
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    loader.style.display = 'none';
                    sendButton.disabled = false;
                    sendButton.innerHTML = 'Send';
                    selectedFiles = [];
                    displayFiles();
                    Toast.fire({
                        icon: 'success',
                        title: data.message || 'Email sent successfully'
                    });
                    bootstrap.Modal.getInstance(document.getElementById('emailModal')).hide();
                })
                .catch(error => {
                    loader.style.display = 'none';
                    sendButton.disabled = false;
                    sendButton.innerHTML = 'Send';
                    Toast.fire({
                        icon: 'error',
                        title: error.message || 'Error sending email'
                    });
                });
        });

        document.getElementById('sendRegistrationEmailBtn').addEventListener('click', function() {
            const form = document.getElementById('registrationEmailForm');
            const formData = new FormData();
            const sendButton = document.getElementById('sendRegistrationEmailBtn');
            const loader = document.getElementById('regEmailLoader');

            // Add form fields manually
            formData.append('request_id', document.getElementById('regRequestId').value);
            formData.append('email', document.getElementById('regEmail').value);
            formData.append('candidate_name', document.getElementById('candidateName').value);
            formData.append('total_fee', document.getElementById('totalFee').value);
            formData.append('payment_deadline', document.getElementById('paymentDeadline').value);

            const ccEmail = document.getElementById('regCc').value.trim();
            if (ccEmail) {
                formData.append('cc_email', ccEmail);
            }

            const subjects = document.getElementById('subjects').value.split('\n').filter(subject => subject.trim() !== '');
            subjects.forEach(subject => formData.append('subjects[]', subject));

            if (subjects.length === 0) {
                Toast.fire({
                    icon: 'error',
                    title: 'Please enter at least one subject.'
                });
                return;
            }

            // Append all files to FormData if any selected
            if (regSelectedFiles.length > 0) {
                regSelectedFiles.forEach((file, index) => {
                    formData.append('attachments[]', file);
                });
            }

            loader.style.display = 'flex';
            sendButton.disabled = true;
            sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

            fetch("{{ route('student-requests.send-exam-registration-email') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => {
                    if (!response.ok) {
                        return response.json().then(err => {
                            throw new Error(err.message || 'Failed to send exam registration email');
                        });
                    }
                    return response.json();
                })
                .then(data => {
                    loader.style.display = 'none';
                    sendButton.disabled = false;
                    sendButton.innerHTML = 'Send';
                    regSelectedFiles = []; // Clear selected files after successful send
                    displayRegFiles(); // Update display
                    Toast.fire({
                        icon: 'success',
                        title: data.message || 'Exam registration email sent successfully'
                    });
                    bootstrap.Modal.getInstance(document.getElementById('registrationEmailModal')).hide();
                    setTimeout(() => {
            window.location.reload();
        }, 1500);
                })
                .catch(error => {
                    loader.style.display = 'none';
                    sendButton.disabled = false;
                    sendButton.innerHTML = 'Send';
                    Toast.fire({
                        icon: 'error',
                        title: error.message || 'Error sending exam registration email'
                    });
                });
        });

        document.getElementById('message').addEventListener('keydown', function(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                return;
            } else if (event.key === 'Enter' && event.shiftKey) {
                event.preventDefault();
                document.getElementById('sendEmailBtn').click();
            }
        });

        document.getElementById('subjects').addEventListener('keydown', function(event) {
            if (event.key === 'Enter' && !event.shiftKey) {
                return;
            } else if (event.key === 'Enter' && event.shiftKey) {
                event.preventDefault();
                document.getElementById('sendRegistrationEmailBtn').click();
            }
        });
    </script>

    <style>
        .sky-toast {
            border: 1px solid #4fc3f7;
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.2);
        }

        .sky-toast-title {
            color: #01579b;
            font-weight: 500;
        }

        #emailLoader,
        #regEmailLoader {
            display: none;
            align-items: center;
            justify-content: center;
        }

        #emailLoader .spinner-border,
        #regEmailLoader .spinner-border {
            width: 1.5rem;
            height: 1.5rem;
            border-width: 0.2em;
        }
    </style>
@endsection
