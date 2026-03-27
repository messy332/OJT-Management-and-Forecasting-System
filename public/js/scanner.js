(() => {
    'use strict';

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
    const apiBase   = window.SCANNER_API_BASE ?? '/scanner';

    let currentStudentId = null;
    let currentSession   = null;
    let currentDtr       = null; // last known DTR state
    let lastScanTime     = 0;

    // ── DOM refs ──────────────────────────────────────────────────────────────
    const statusEl = document.getElementById('status-message');
    const nameEl   = document.getElementById('student-name');
    const courseEl = document.getElementById('student-course');
    const amInEl   = document.getElementById('am-time-in');
    const amOutEl  = document.getElementById('am-time-out');
    const pmInEl   = document.getElementById('pm-time-in');
    const pmOutEl  = document.getElementById('pm-time-out');
    const btnIn    = document.getElementById('btn-time-in');
    const btnOut   = document.getElementById('btn-time-out');

    // ── QR parsing ────────────────────────────────────────────────
    function parseQrCode(raw) {
        const trimmed = raw.trim();
        if (/z0-9_-]+$/.test(trimmed)) return { ok: true, studentId: trimmed };
        try {
            const obj = JSON.parse(trimmed);
            const id  = obj.student_id ?? obj.id ?? obj.studentId ?? null;
            if (id) return { ok: true, studentId: String(id).trim() };
            retur ok: false, error: 'Invalid QR: no recognized ID field' };
        } catch {
         rn { ok: false, error: 'Invalid QR code' };
        }
    }

    // ── UI helpers ────────────────────────────
    function showStatus(fo') {
        const colors = {
            info:    'bg-slate-100 text-slate-600',
            success: 'bg-emerald-50 text-emerald-700',
            error:   'bg-red-50 text-red-700',
            warn:    'bg-amber-50 text-amber-700',
        };
     ?? colors.info}`;
        statusEl.textContent = msg;
    }

    function renderStudent(student, dtr) {
        nameEl.textContent   = student.name   || '—';
        courseEl.textContent = [student.course, student.year_level].filter(Boolean).join(' · ') || '—';
        amInEl.textContent  = dtr.am_time_in;
        amOutEl.textContent = dtr.am_time_out;
        pmInEl.textContent  = dtr.pm_time_in;
        pmOutEl.textContent = dtr.pm_time_out;
    }

    function clearStudent() {
        nameEl.textContent = courseEl.textContent = '—';
        amInEl.textContent = amOutEl.textContent = pmInEl.textContent = pmOutEl.textContent = '—';
    }

    function updateButtons(dtr, session) {
        btnIn.disabled  = true;
        btnOut.disabled = true;
        if (!session) return;
        if (session === 'AM') {
            btnIn.disabled  = dtr.am_time_in  !== '—';
            btnOut.disabled = dtr.am_time_in  === '—' || dtr.am_time_out !== '—';
        } else {
            btnI dtr.pm_time_in  !== '—';
            btnOut.disabled = dtr.pm_time_in  === '—' || dtr.pm_time_out !== '—';
        }
    }

    /**
     * Check if the student already has time-in recorded for the current session
     * and time-out is NOT yet recorded — meaning they're "checked in" and
     * re-scanning should be silently ignored.
     */
    function isAlreadyCheckedIn(studentId, dtr, session) {
        if (!dtr || studentId !== currentStudentId) return false;
        if e_in !== '—' && dtr.am_time_out === '—';
        if (session === 'PM') return dm_time_out === '—';
        return false;
    }

    // ── API calls ─────────────────────────────────────────────────────────────
    async function post(url, body) {
        const res = await fetch(url, {
            method:  'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body:    JSON.stringify(body),
        });
        const json = await res.json();
        return { ok: res.ok, status: res.status, data: json };
    }

    async function validateStudent(studentId) {
        showStatus('Validating…');
        const { ok, data } = await post(`${apidate`, { student_id: studentId });
        if (!ok) {
            showStatus(data.error ?? 'Validation failed', 'error');
            clearStudent();
            updateButtons({ am_time_in: '—', am_time_out: '—', pm_time_in: '—', pm_time_out: '—' }, null);
            currentStudentId = null;
            currentDtr       = null;
            return;
        }

        currentStudentId = studentId;
        currentSession   = data.session;
        currentDtr       = data.dtr;

        renderStudent(data.student, data.dtr);
        updateButtons(data.dtr, data.session);

        if (!data.session) {
            showStatus('Outside working hours (7AM–1PM, 1PM–7PM)', 'info');
        } else {
            showStatus(`Ready — ${data.session} session active`, 'success');
        }
    }

    // ── Button handlers ───────────────────────────────────────────────────────
    async function handleTimeIn() {
        if (!currentStudentId) return;
        btnIn.disabled = true;
        const { ok, data } = await post(`${apiBase}/time-in`, { student_id: currentStudentId });
        if (!ok) {
            showStatus(data.error ?? 'Time In failed', 'error');
            btnIn.disabled = false;
        return;
        }
        currentDtr = data.dtr;
se: '', year_level: '' }, data.dtr);
        updateButtons(data.dtr, currentSession);
        showStatus(data.message, 'success');
    }

    async function handleTimeOut() {
        if (!currentStudentId) return;
        btnOut.disabled = true;
        const { ok, data } = await post(`${apiBase}/time-out`, { student_id: currentStudentId });
        if (!ok) {
            showStatus(data.error ?? 'Time Out failed', 'error');
            btnOut.disabled = false;
            return;
        }
        currentDtr = data.dtr;
        renderStudent({ name: nameEl.textContent, course: '', year_level: '' }, data.dtr);
        updateButcurrentSession);
        showStatus(data.message, 'success');
    }

    btnIn.addEventListener('click',  handleTimeIn);
    btnOut.addEventListener('click', handleTimeOut);

    // ── QR Scanner init (webcam only, no file upload) ─────────────────────────
    document.addEventListener('DOMContentLoaded', () => {
        const html5Qrcode = new Html5Qrcode('qr-reader');
       return;
                    }

                    validateStudent(parsed.studentId);
                },
                () => {} // suppress per-frame decode errors
            ).then(() => {
                showStatus('Scan a student QR code');
            }).catch(err => {
                showStatus('Camera error: ' + err, 'error');
            });

        }).catch(() => {
            showStatus('Camera permission denied — please allow camera access', 'error');
        });
    });
})();
            return;
                    }

                    // If same student is already checked in and time-out not yet done,
                    // silently ignore the re-scan instead of showing a redundant error.
                    if (isAlreadyCheckedIn(parsed.studentId, currentDtr, currentSession)) {
                        showStatus(
                            `${parsed.studentId} already checked in — waiting for time-out`,
                            'warn'
                        );
                 Code(decodedText);
                    if (!parsed.ok) {
                        showStatus(parsed.error, 'error');
                // Prefer back/environment camera on mobile, otherwise use first
            const camera = cameras.find(c => /back|rear|environment/i.test(c.label)) ?? cameras[0];

            html5Qrcode.start(
                camera.id,
                { fps: 10, qrbox: { width: 250, height: 250 } },
                (decodedText) => {
                    const now = Date.now();
                    if (now - lastScanTime < 2000) return;
                    lastScanTime = now;

                    const parsed = parseQrund on this device', 'error');
                return;
            }

        
        Html5Qrcode.getCameras().then(cameras => {
            if (!cameras || cameras.length === 0) {
                showStatus('No camera fo