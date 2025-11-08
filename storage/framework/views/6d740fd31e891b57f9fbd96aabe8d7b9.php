<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8" />
  <title><?php echo $__env->yieldContent('title', 'Report'); ?></title>
  <style>
    :root {
      --text:#0f172a; /* slate-900 */
      --muted:#64748b; /* slate-500 */
      --border:#e5e7eb; /* gray-200 */
      --bg:#ffffff;
      --bg-th:#f8fafc; /* slate-50 */
      --accent:#1d4ed8; /* blue-700 */
    }
    html,body{height:100%}
    body{
      font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, Helvetica, Arial, "Apple Color Emoji", "Segoe UI Emoji";
      font-size: 13px;
      line-height: 1.5;
      color: var(--text);
      background: var(--bg);
    }
    .container{max-width:1024px; margin:0 auto; padding:16px 20px;}
    h1,h2,h3{margin:0}
    .header{ text-align:center; margin: 4px 0 14px; }
    .header h2{ font-size:20px; font-weight:600; letter-spacing:.2px; }
    .header small{ color:var(--muted); }
    .actions{ display:flex; gap:8px; justify-content:flex-end; margin: 12px 0; }
    .btn{ padding:6px 12px; border:1px solid var(--accent); background: var(--accent); color:#fff; border-radius:6px; cursor:pointer }
    .section{ margin-top:18px }
    table{ width:100%; border-collapse: collapse; table-layout: fixed; }
    thead{ display: table-header-group }
    th,td{ border:1px solid var(--border); padding:8px 10px; text-align:left; vertical-align: top; }
    th{ background: var(--bg-th); font-weight:600; color:#0f172a; }
    tbody tr:nth-child(even){ background:#fcfcfd }
    .panel{ border:1px solid var(--border); border-radius:6px; padding:10px; }
    .nowrap{ white-space:nowrap }
    @page { size: A4; margin: 12mm 12mm; }
    @media print{ .actions{display:none} .container{padding:0} }
  </style>
  <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>
  <div class="container">
    <div class="header">
      <h2><?php echo $__env->yieldContent('heading'); ?></h2>
      <small>Generated: <?php echo e(now()->format('Y-m-d H:i')); ?></small>
    </div>

    <?php if (! empty(trim($__env->yieldContent('filters')))): ?>
      <?php echo $__env->yieldContent('filters'); ?>
    <?php endif; ?>

    <div class="actions">
      <?php if (! empty(trim($__env->yieldContent('actions')))): ?>
        <?php echo $__env->yieldContent('actions'); ?>
      <?php else: ?>
        <button class="btn" onclick="window.print()">Print</button>
      <?php endif; ?>
    </div>

    <?php echo $__env->yieldContent('content'); ?>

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

  <script></script>
</body>
</html>
<?php /**PATH C:\xampp\htdocs\ngipa\resources\views/reports/layout.blade.php ENDPATH**/ ?>