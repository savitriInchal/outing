<?php $page = 'smartcard'; include 'includes/header.php'; ?>
<main class="container py-4">
  <div id="alert" class="alert alert-danger d-none"></div>
  <div class="card-visual"><small>OutinGo smart card (demo)</small><div id="cardNo" class="no">…</div><div>Balance <strong id="cardBal" class="bal">…</strong></div></div>
  <h2 class="h5 mt-4">Top up (demo amounts)</h2>
  <div class="d-flex flex-wrap gap-2"><?php foreach ([100, 200, 500, 1000] as $a): ?><button class="btn og-btn recharge" data-amt="<?= $a ?>">+ ₹<?= $a ?></button><?php endforeach; ?></div>
  <h2 class="h5 mt-4">Transactions</h2>
  <div class="table-responsive"><table class="table"><thead><tr><th>Time</th><th>Type</th><th>Amount</th><th>Balance</th><th>Note</th></tr></thead><tbody id="txns"></tbody></table></div>
</main>
<?php include 'includes/footer.php'; ?>
