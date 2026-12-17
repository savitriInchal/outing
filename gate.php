<?php $page = 'gate'; include 'includes/header.php'; ?>
<main class="container py-4" style="max-width:560px"><h1 class="h4">Gate check (demo)</h1>
  <p>Scan or paste an activity or metro ticket code. The server checks it, then marks it used. Scanning an activity ticket confirms the activity booking.</p>
  <div class="input-group mb-2"><input id="code" class="form-control" placeholder="OG-XXXXXXXXXX" autocomplete="off"><button id="btnCheck" class="btn og-btn">Check ticket</button></div>
  <button id="btnScan" class="btn btn-outline-primary mb-3">Scan with camera</button>
  <div id="reader" style="max-width:320px"></div>
  <div id="gateResult" class="alert d-none" role="status"></div>
</main>
<?php include 'includes/footer.php'; ?>
