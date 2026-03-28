(() => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]') ? document.querySelector('meta[name="csrf-token"]').content : '';
    const apiBase   = window.SCANNER_API_BASE || '/scanner';
    const emptyValue = '-';

    let currentStudentId = null;
    let currentSession   = null;
    let currentDtr       = null;
    let currentStudent   = null;
    let currentAvailability = null;
    let lastScanTime     = 0;

    const statusEl = document.getElementById('status-message');
    const nameEl   = document.getElementById('student-name');
    const studentIdEl = document.getElementById('student-id');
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

    function getDtrValue(value) {
        return value || emptyValue;
    }

    function renderStudent(student, dtr) {
        nameEl.textContent = student && student.name ? student.name : emptyValue;
        if (studentIdEl) {
            studentIdEl.textContent = student && student.student_id ? 'ID: ' + student.student_id : emptyValue;
        }

        var parts = [];
        if (student && student.course) parts.push(student.course);
        if (student && student.year_level) parts.push(student.year_level);
        courseEl.textContent = parts.join(' | ') || emptyValue;

        amInEl.textContent  = getDtrValue(dtr && dtr.am_time_in);
        amOutEl.textContent = getDtrValue(dtr && dtr.am_time_out);
        pmInEl.textContent  = getDtrValue(dtr && dtr.pm_time_in);
        pmOutEl.textContent = getDtrValue(dtr && dtr.pm_time_out);
    }

    function clearStudent() {
        renderStudent(null, null);
    }

    function updateButtons(availability) {
        btnIn.disabled = false;
        btnOut.disabled = false;
    }

    function isAlreadyCheckedIn(studentId, dtr, session) {
        if (!dtr || studentId !== currentStudentId) return false;
        if (session === 'AM') return getDtrValue(dtr.am_time_in) !== emptyValue && getDtrValue(dtr.am_time_out) === emptyValue;
        if (session === 'PM') return getDtrValue(dtr.pm_time_in) !== emptyValue && getDtrValue(dtr.pm_time_out) === emptyValue;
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
        showStatus('Validating...', 'info');
        postJson(apiBase + '/validate', { student_id: studentId }).then(function(r) {
            if (!r.ok) {
                showStatus(r.data.error || 'Validation failed', 'error');
                clearStudent();
                currentStudentId = null;
                currentSession = null;
                currentDtr = null;
                currentStudent = null;
                currentAvailability = null;
                updateButtons(null);
                return;
            }

            currentStudentId = studentId;
            currentSession   = r.data.session;
            currentDtr       = r.data.dtr;
            currentStudent   = r.data.student;
            currentAvailability = r.data.availability || null;

            renderStudent(currentStudent, currentDtr);
            updateButtons(currentAvailability);

            if (currentSession) {
                showStatus('Student detected: ' + currentStudent.name + ' | ' + currentSession + ' session active', 'success');
            } else {
                showStatus((currentAvailability && currentAvailability.message) ? currentAvailability.message : ('Student detected: ' + currentStudent.name), 'info');
            }
        }).catch(function() {
            showStatus('Network error', 'error');
        });
    }

    function handleTimeIn() {
        if (!currentStudentId) return;
        postJson(apiBase + '/time-in', { student_id: currentStudentId }).then(function(r) {
            if (!r.ok) {
                showStatus(r.data.error || 'Time In failed', 'error');
                return;
            }

            currentDtr = r.data.dtr;
            currentAvailability = r.data.availability || currentAvailability;
            renderStudent(currentStudent, currentDtr);
            updateButtons(currentAvailability);
            showStatus(r.data.message, 'success');
        }).catch(function() {
            showStatus('Network error', 'error');
        });
    }

    function handleTimeOut() {
        if (!currentStudentId) return;
        postJson(apiBase + '/time-out', { student_id: currentStudentId }).then(function(r) {
            if (!r.ok) {
                showStatus(r.data.error || 'Time Out failed', 'error');
                return;
            }

            currentDtr = r.data.dtr;
            currentAvailability = r.data.availability || currentAvailability;
            renderStudent(currentStudent, currentDtr);
            updateButtons(currentAvailability);
            showStatus(r.data.message, 'success');
        }).catch(function() {
            showStatus('Network error', 'error');
        });
    }

    btnIn.addEventListener('click', handleTimeIn);
    btnOut.addEventListener('click', handleTimeOut);

    document.addEventListener('DOMContentLoaded', function() {
        clearStudent();

        var qrcode = new Html5Qrcode('qr-reader');

        Html5Qrcode.getCameras().then(function(cameras) {
            if (!cameras || cameras.length === 0) {
                showStatus('No camera found on this device', 'error');
                return;
            }

            var cam = null;
            for (var i = 0; i < cameras.length; i++) {
                if (/back|rear|environment/i.test(cameras[i].label)) {
                    cam = cameras[i];
                    break;
                }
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
                    if (!parsed.ok) {
                        showStatus(parsed.error, 'error');
                        return;
                    }

                    if (isAlreadyCheckedIn(parsed.studentId, currentDtr, currentSession)) {
                        var scannedName = currentStudent && currentStudent.name ? currentStudent.name : parsed.studentId;
                        showStatus(scannedName + ' is already checked in. Waiting for time-out.', 'warn');
                        return;
                    }

                    validateStudent(parsed.studentId);
                },
                function() {}
            ).then(function() {
                showStatus('Scan a student QR code', 'info');
            }).catch(function(err) {
                showStatus('Camera error: ' + err, 'error');
            });
        }).catch(function() {
            showStatus('Camera permission denied. Please allow camera access.', 'error');
        });
    });
})();
