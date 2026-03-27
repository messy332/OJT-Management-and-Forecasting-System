(() => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '';
    const apiBase   = window.SCANNER_API_BASE || '/scanner';

    let currentStudentId = null;
    let currentSession   = null;
    let currentDtr       = null;
    let lastScanTime     = 0;

    const statusEl = document.getElementById('status-message');
    const nameEl   = document.getElementById('student-name');
    const courseEl = document.getElementById('student-course');
    const amInEl   = document.getElementById('am-time-in');
    const amOutEl  = document.getElementById('am-time-out');
    const pmInEl   = document.getElementById('pm-time-in');
    const pmOutEl  = document.getElementById('pm-time-out');
    const btnIn    = document.getElementById('btn-time-in');
    const btnOut   = document.getElementById('btn-time-out');

    function parseQrCode(raw) {
        var trimmed = raw.trim();
        if (/^[A-Za-z0-9_-]+$/.test(trimmed)) return { ok: true, studentId: trimmed };
        try {
            var obj = JSON.parse(trimmed);
            var id  = obj.student_id !== undefined ? obj.student_id : (obj.id !== undefined ? obj.id : (obj.studentId !== undefined ? obj.studentId : null));
            if (id) return { ok: true, studentId: String(id).trim() };
            return { ok: false, error: 'Invalid QR: no recognized ID field' };
        } catch (e) {
            return { ok: false, error: 'Invalid QR code' };
        }
    }

    function showStatus(msg, type) {
        var t = type || 'info';
        var map = { info: 'bg-slate-100 text-slate-600', success: 'bg-emerald-50 text-emerald-700', error: 'bg-red-50 text-red-700', warn: 'bg-amber-50 text-amber-700' };
        statusEl.className = 'mt-2 rounded-lg px-4 py-3 text-sm font-medium min-h-[44px] flex items-center ' + (map[t] || map.info);
        statusEl.textContent = msg;
    }

    function renderStudent(student, dtr) {
        nameEl.textContent   = student.name || '—';
        var parts = [];
        if (student.course)     parts.push(student.course);
        if (student.year_level) parts.push(student.year_level);
        courseEl.textContent = parts.join(' · ') || '—';
        amInEl.textContent  = dtr.am_time_in;
        amOutEl.textContent = dtr.am_time_out;
        pmInEl.textContent  = dtr.pm_time_in;
        pmOutEl.textContent = dtr.pm_time_out;
    }

    function clearStudent() {
        nameEl.textContent = '—'; courseEl.textContent = '—';
        amInEl.textContent = '—'; amOutEl.textContent = '—';
        pmInEl.textContent = '—'; pmOutEl.textContent = '—';
    }

    function updateButtons(dtr, session) {
        btnIn.disabled  = true;
        btnOut.disabled = true;
        if (!session) return;
        if (session === 'AM') {
            btnIn.disabled  = dtr.am_time_in  !== '—';
            btnOut.disabled = dtr.am_time_in  === '—' || dtr.am_time_out !== '—';
        } else {
            btnIn.disabled  = dtr.pm_time_in  !== '—';
            btnOut.disabled = dtr.pm_time_in  === '—' || dtr.pm_time_out !== '—';
        }
    }

    // Returns true when student has time-in but no time-out yet for the session
    function isAlreadyCheckedIn(studentId, dtr, session) {
        if (!dtr || studentId !== currentStudentId) return false;
        if (session === 'AM') return dtr.am_time_in !== '—' && dtr.am_time_out === '—';
        if (session === 'PM') return dtr.pm_time_in !== '—' && dtr.pm_time_out === '—';
        return false;
    }

    function postJson(url, body) {
        return fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify(body)
        }).then(function(res) {
            return res.json().then(function(json) {
                return { ok: res.ok, status: res.status, data: json };
            });
        });
    }

    function validateStudent(studentId) {
        showStatus('Validating...');
        postJson(apiBase + '/validate', { student_id: studentId }).then(function(r) {
            if (!r.ok) {
                showStatus(r.data.error || 'Validation failed', 'error');
                clearStudent();
                updateButtons({ am_time_in: '—', am_time_out: '—', pm_time_in: '—', pm_time_out: '—' }, null);
                currentStudentId = null; currentDtr = null;
                return;
            }
            currentStudentId = studentId;
            currentSession   = r.data.session;
            currentDtr       = r.data.dtr;
            renderStudent(r.data.student, r.data.dtr);
            updateButtons(r.data.dtr, r.data.session);
            showStatus(r.data.session ? 'Ready — ' + r.data.session + ' session active' : 'Outside working hours (7AM–1PM, 1PM–7PM)', r.data.session ? 'success' : 'info');
        }).catch(function() {
            showStatus('Network error', 'error');
        });
    }

    function handleTimeIn() {
        if (!currentStudentId) return;
        btnIn.disabled = true;
        postJson(apiBase + '/time-in', { student_id: currentStudentId }).then(function(r) {
            if (!r.ok) { showStatus(r.data.error || 'Time In failed', 'error'); btnIn.disabled = false; return; }
            currentDtr = r.data.dtr;
            renderStudent({ name: nameEl.textContent, course: '', year_level: '' }, r.data.dtr);
            updateButtons(r.data.dtr, currentSession);
            showStatus(r.data.message, 'success');
        }).catch(function() { showStatus('Network error', 'error'); btnIn.disabled = false; });
    }

    function handleTimeOut() {
        if (!currentStudentId) return;
        btnOut.disabled = true;
        postJson(apiBase + '/time-out', { student_id: currentStudentId }).then(function(r) {
            if (!r.ok) { showStatus(r.data.error || 'Time Out failed', 'error'); btnOut.disabled = false; return; }
            currentDtr = r.data.dtr;
            renderStudent({ name: nameEl.textContent, course: '', year_level: '' }, r.data.dtr);
            updateButtons(r.data.dtr, currentSession);
            showStatus(r.data.message, 'success');
        }).catch(function() { showStatus('Network error', 'error'); btnOut.disabled = false; });
    }

    btnIn.addEventListener('click',  handleTimeIn);
    btnOut.addEventListener('click', handleTimeOut);

    // Webcam-only init using Html5Qrcode (no file upload UI)
    document.addEventListener('DOMContentLoaded', function() {
        var qrcode = new Html5Qrcode('qr-reader');

        Html5Qrcode.getCameras().then(function(cameras) {
            if (!cameras || cameras.length === 0) {
                showStatus('No camera found on this device', 'error');
                return;
            }
            // Prefer rear/environment camera on mobile
            var cam = null;
            for (var i = 0; i < cameras.length; i++) {
                if (/back|rear|environment/i.test(cameras[i].label)) { cam = cameras[i]; break; }
            }
            if (!cam) cam = cameras[0];

            qrcode.start(
                cam.id,
                { fps: 10, qrbox: { width: 250, height: 250 } },
                function(decodedText) {
                    var now = Date.now();
                    if (now - lastScanTime < 2000) return;
                    lastScanTime = now;

                    var parsed = parseQrCode(decodedText);
                    if (!parsed.ok) { showStatus(parsed.error, 'error'); return; }

                    // Same student already checked in, time-out not yet done — ignore re-scan
                    if (isAlreadyCheckedIn(parsed.studentId, currentDtr, currentSession)) {
                        showStatus(parsed.studentId + ' is already checked in. Waiting for time-out.', 'warn');
                        return;
                    }

                    validateStudent(parsed.studentId);
                },
                function() {} // suppress per-frame errors
            ).then(function() {
                showStatus('Scan a student QR code');
            }).catch(function(err) {
                showStatus('Camera error: ' + err, 'error');
            });

        }).catch(function() {
            showStatus('Camera permission denied — please allow camera access', 'error');
        });
    });
})();
