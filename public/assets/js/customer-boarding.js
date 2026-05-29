document.addEventListener('DOMContentLoaded', function () {
 var container = document.getElementById('passesContainer');
 var list = window.PASSES_DATA || [];
 if (!list.length) {
 container.innerHTML = '<div class="text-center py-16"><div class="w-16 h-16 rounded-full bg-slate-50 flex items-center justify-center mx-auto mb-4"><i class="ph ph-identification-card text-3xl text-slate-300"></i></div><h3 class="text-sm font-semibold text-slate-500 mb-1">No Boarding Passes Yet</h3><p class="text-xs text-slate-400">Boarding passes will appear here once issued by admin after your booking is confirmed.</p></div>';
 return;
 }
 var html = '';
 for (var i = 0; i < list.length; i++) {
 var p = list[i];
 var isUp = p.departure_at && new Date(p.departure_at) > new Date();
 html += '<div class="boarding-pass" id="bp-' + i + '">';
 html += '<div class="bp-header">';
 html += '<div class="airline"><i class="ph ph-airplane-tilt text-lg"></i> SkyNest Airlines</div>';
 html += '<div class="ref">' + (p.booking_reference || '') + '</div>';
 html += '</div>';
 html += '<div class="bp-body">';
 html += '<div class="bp-route">';
 html += '<div class="text-center"><p class="code">' + (p.origin_code || '?') + '</p><p class="name">' + (p.origin_city || '') + '</p></div>';
 html += '<div class="mid"><div class="line"></div><p style="font-size:9px;color:#94a3b8;">' + (p.flight_number || '') + '</p></div>';
 html += '<div class="text-center"><p class="code">' + (p.dest_code || '?') + '</p><p class="name">' + (p.dest_city || '') + '</p></div>';
 html += '</div>';
 html += '<div class="bp-details">';
 html += '<div class="d-item"><p class="lbl">Passenger</p><p class="val">' + (p.passenger_name || '—') + '</p></div>';
 html += '<div class="d-item"><p class="lbl">Date</p><p class="val">' + fmtDate(p.departure_at) + '</p></div>';
 html += '<div class="d-item"><p class="lbl">Departure</p><p class="val">' + fmtTime(p.departure_at) + '</p></div>';
 html += '<div class="d-item"><p class="lbl">Gate</p><p class="val">' + (p.gate || 'TBA') + '</p></div>';
 html += '<div class="d-item"><p class="lbl">Seat</p><p class="val">' + (p.seat_number || 'TBA') + '</p></div>';
 html += '<div class="d-item"><p class="lbl">Class</p><p class="val" style="text-transform:capitalize">' + (p.class || 'economy') + '</p></div>';
 html += '<div class="d-item"><p class="lbl">Boarding</p><p class="val">' + fmtTime(p.boarding_time) + '</p></div>';
 html += '<div class="d-item"><p class="lbl">Arrival</p><p class="val">' + fmtTime(p.arrival_at) + '</p></div>';
 html += '</div>';
 html += '</div>';
 html += '<div class="bp-footer">';
 html += '<div class="bp-barcode"><i class="ph ph-barcode text-sm"></i> ' + (p.barcode || '') + '</div>';
 html += '<span class="' + (isUp ? 'bp-active' : 'bp-used') + '">' + (isUp ? 'Active' : 'Used') + '</span>';
 html += '</div>';
 html += '<div class="bp-actions">';
 html += '<button class="bp-btn bp-btn-print" data-idx="' + i + '"><i class="ph ph-printer text-sm"></i> Print</button>';
 html += '<button class="bp-btn bp-btn-download" data-idx="' + i + '"><i class="ph ph-download-simple text-sm"></i> Download Boarding Pass</button>';
 html += '</div>';
 html += '</div>';
 }
 container.innerHTML = html;
 var btns = document.querySelectorAll('.bp-btn-print, .bp-btn-download');
 for (var b = 0; b < btns.length; b++) {
 btns[b].addEventListener('click', function () {
 var idx = this.getAttribute('data-idx');
 downloadBoardingPass(idx);
 });
 }
 function downloadBoardingPass(idx) {
 var el = document.getElementById('bp-' + idx);
 if (!el) return;
 var clone = el.cloneNode(true);
 var act = clone.querySelector('.bp-actions');
 if (act) act.remove();
 var w = window.open('', '_blank', 'width=700,height=500');
 w.document.write('<!DOCTYPE html><html><head><title>Boarding Pass - SkyNest</title>');
 w.document.write('<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">');
 w.document.write('<style>');
 w.document.write('*{margin:0;padding:0;box-sizing:border-box;font-family:"Inter",sans-serif;}');
 w.document.write('body{padding:30px;background:#fff;}');
 w.document.write('.boarding-pass{border-radius:16px;border:1px solid #e2e8f0;overflow:hidden;}');
 w.document.write('.bp-header{background:linear-gradient(135deg,#e11d48,#be123c);padding:16px 20px;display:flex;align-items:center;justify-content:space-between;-webkit-print-color-adjust:exact;print-color-adjust:exact;}');
 w.document.write('.bp-header .airline{font-size:14px;font-weight:700;color:#fff;display:flex;align-items:center;gap:6px;}');
 w.document.write('.bp-header .ref{font-size:11px;font-weight:600;color:rgba(255,255,255,0.8);font-family:monospace;letter-spacing:1px;}');
 w.document.write('.bp-body{padding:20px;}');
 w.document.write('.bp-route{display:flex;align-items:center;justify-content:center;gap:20px;margin-bottom:16px;}');
 w.document.write('.code{font-size:28px;font-weight:800;color:#1e293b;line-height:1;}');
 w.document.write('.name{font-size:10px;color:#94a3b8;margin-top:4px;}');
 w.document.write('.mid{flex:1;max-width:120px;text-align:center;}');
 w.document.write('.mid .line{width:100%;height:1px;background:#e2e8f0;position:relative;margin-bottom:6px;}');
 w.document.write('.mid .line::after{content:"";position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:8px;height:8px;border-radius:50%;background:#e11d48;-webkit-print-color-adjust:exact;print-color-adjust:exact;}');
 w.document.write('.bp-details{display:grid;grid-template-columns:repeat(4,1fr);gap:12px;padding:16px;background:#f8fafc;border-radius:10px;-webkit-print-color-adjust:exact;print-color-adjust:exact;}');
 w.document.write('.d-item{text-align:center;}');
 w.document.write('.lbl{font-size:9px;font-weight:600;color:#94a3b8;text-transform:uppercase;letter-spacing:0.5px;}');
 w.document.write('.val{font-size:13px;font-weight:700;color:#1e293b;margin-top:2px;}');
 w.document.write('.bp-footer{border-top:2px dashed #e2e8f0;padding:16px 20px;display:flex;align-items:center;justify-content:space-between;}');
 w.document.write('.bp-barcode{font-family:monospace;font-size:10px;color:#64748b;letter-spacing:1px;background:#f8fafc;padding:6px 12px;border-radius:6px;border:1px solid #e2e8f0;display:flex;align-items:center;gap:6px;-webkit-print-color-adjust:exact;print-color-adjust:exact;}');
 w.document.write('.bp-active{display:inline-flex;padding:4px 10px;border-radius:6px;font-size:10px;font-weight:600;background:#ecfdf5;color:#065f46;-webkit-print-color-adjust:exact;print-color-adjust:exact;}');
 w.document.write('.bp-used{display:inline-flex;padding:4px 10px;border-radius:6px;font-size:10px;font-weight:600;background:#f1f5f9;color:#64748b;-webkit-print-color-adjust:exact;print-color-adjust:exact;}');
 w.document.write('</style></head><body>');
 w.document.write(clone.outerHTML);
 w.document.write('<p style="text-align:center;margin-top:24px;font-size:11px;color:#94a3b8;">Use Ctrl+P → Save as PDF to download</p>');
 w.document.write('<script>setTimeout(function(){window.print();},700);<\/script>');
 w.document.write('</body></html>');
 w.document.close();
 }
 function fmtDate(dt) {
 if (!dt) return '—';
 var d = new Date(dt);
 var mo = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
 return mo[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear();
 }
 function fmtTime(dt) {
 if (!dt) return '—';
 var d = new Date(dt);
 var h = d.getHours(), m = d.getMinutes();
 var ap = h >= 12 ? 'PM' : 'AM';
 h = h % 12;
 if (h === 0) h = 12;
 return h + ':' + (m < 10 ? '0' : '') + m + ' ' + ap;
 }
});