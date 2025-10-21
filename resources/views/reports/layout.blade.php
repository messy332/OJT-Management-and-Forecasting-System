<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title>@yield('title', 'Report')</title>
  <style>
    :root { --text:#111; --muted:#666; --border:#222; --bg:#fff; --bg-th:#f3f3f3; }
    html,body{height:100%}
    body{font-family:Arial, sans-serif; font-size:12px; color:var(--text); background:var(--bg);} 
    .container{max-width:1080px; margin:0 auto; padding:12px 18px;}
    h1,h2,h3{margin:0}
    .header{text-align:center; margin:6px 0 10px;}
    .header small{color:var(--muted)}
    .actions{display:flex; gap:8px; flex-wrap:wrap; justify-content:flex-end; margin:10px 0}
    .btn{padding:6px 10px; border:1px solid var(--border); background:#f7f7f7; border-radius:4px; text-decoration:none; color:#111; cursor:pointer}
    .section{margin-top:14px}
    table{width:100%; border-collapse:collapse}
    thead{display:table-header-group}
    th,td{border:1px solid var(--border); padding:6px 8px; text-align:left}
    th{background:var(--bg-th)}
    tbody tr:nth-child(even){background:#fafafa}
    tbody tr:hover{background:#f0f7ff}
    .panel{border:1px solid var(--border); border-radius:4px; padding:8px}
    .chip{display:inline-block; padding:2px 6px; border-radius:9999px; background:#eee; margin-right:6px; font-size:11px}
    .nowrap{white-space:nowrap}
    @page { size: A4; margin: 12mm 10mm; }
    @media print{ .actions{display:none} .container{padding:0} }
  </style>
</head>
<body>
  <div class="container">
    <div class="header">
      <h2>@yield('heading')</h2>
      <small>Generated: {{ now()->format('Y-m-d H:i') }}</small>
    </div>

    <div class="actions">
      <a class="btn" href="{{ request()->fullUrl() }}" target="_blank">Generate Report</a>
      <button class="btn" onclick="window.print()">Print</button>
      <button class="btn" onclick="exportPDF()">Export PDF</button>
      <button class="btn" onclick="exportCSV()">Export Excel/CSV</button>
      <a class="btn" href="mailto:?subject=Student Report&body={{ urlencode(request()->fullUrl()) }}">Email</a>
    </div>

    @yield('content')

    <div class="section">
      <table style="width:100%; border:0">
        <tr>
          <td style="width:50%; vertical-align:top;">Prepared by: ____________________<br/>Date: ___________</td>
          <td style="width:50%; vertical-align:top;">Supervisor: ____________________<br/>Date: ___________</td>
        </tr>
        <tr>
          <td style="width:50%; vertical-align:top; padding-top:10px;">Coordinator: ____________________<br/>Date: ___________</td>
          <td style="width:50%; vertical-align:top; padding-top:10px;">Student: ____________________<br/>Date: ___________</td>
        </tr>
      </table>
    </div>
  </div>

  <script>
    function exportPDF(){
      // Simple fallback: open print dialog so the user can Save as PDF
      window.print();
    }
    function exportCSV(){
      // Export first table on the page as CSV
      const table = document.querySelector('table');
      if(!table){ alert('No table to export'); return; }
      let csv = [];
      for (const row of table.rows){
        let cells = [];
        for (const cell of row.cells){
          let text = (cell.innerText||'').replaceAll('"','""');
          cells.push('"'+text+'"');
        }
        csv.push(cells.join(','));
      }
      const blob = new Blob([csv.join('\n')], {type:'text/csv;charset=utf-8;'});
      const url = URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url; a.download = 'report.csv'; a.click();
      URL.revokeObjectURL(url);
    }
  </script>
</body>
</html>
