<?php $page = 'index'; require 'config/database.php'; include 'includes/header.php';
$areas = $pdo->query('SELECT id,name FROM areas ORDER BY name')->fetchAll(); ?>
<header class="og-hero"><div class="container"><h1>Plan, book and travel to your next outing</h1><p>Tell us where you are, how many of you, and your budget. Swipe on activities, book a slot, then pick how to get there.</p></div></header>
<main class="container pb-5">
  <div id="alert" class="alert alert-danger d-none" role="alert"></div>

  <section id="v-form" class="og-panel">
    <form id="searchForm" class="row g-3" novalidate>
      <div class="col-md-6"><label class="form-label" for="area">Your area</label>
        <select id="area" name="area" class="form-select"><option value="">Choose your area</option>
          <?php foreach ($areas as $a): ?><option value="<?= $a['id'] ?>"><?= htmlspecialchars($a['name']) ?></option><?php endforeach; ?></select></div>
      <div class="col-md-6"><label class="form-label" for="category">Activity</label>
        <select id="category" name="category" class="form-select"><option value="">Any activity</option>
          <?php foreach (['Bowling','Movies','Gaming arcade','Cafes','Parks','Trampoline parks'] as $c): ?><option><?= $c ?></option><?php endforeach; ?></select></div>
      <div class="col-6 col-md-3"><label class="form-label" for="people">People</label><input id="people" name="people" type="number" min="1" max="50" value="4" class="form-control"></div>
      <div class="col-6 col-md-3"><label class="form-label" for="budget">Group budget (₹)</label><input id="budget" name="budget" type="number" min="1" value="3000" class="form-control"></div>
      <div class="col-md-3"><label class="form-label" for="trip">Journey</label><select id="trip" name="trip" class="form-select"><option value="return">Return</option><option value="oneway">One way</option></select></div>
      <div class="col-md-3 d-flex align-items-end"><button class="btn og-btn w-100">Find plans</button></div>
    </form>
  </section>

  <section id="v-deck" class="d-none">
    <p class="text-center mt-4 mb-0" id="deckCount"></p>
    <div id="deck" class="deck"></div>
    <div class="d-flex justify-content-center gap-4">
      <button id="btnNope" class="round nope" aria-label="Reject">✕</button>
      <button id="btnLike" class="round like" aria-label="Accept">♥</button>
    </div>
    <p class="og-note text-center">Drag the card or use the buttons or arrow keys. Right accepts, left rejects.</p>
  </section>

  <section id="v-matches" class="d-none"><h2 class="h4 mt-4">Your matches</h2><div id="matches" class="row g-3"></div>
    <button class="btn btn-outline-primary mt-3" id="btnRestart">Change search</button></section>

  <section id="v-act" class="d-none"></section>
  <section id="v-plan" class="d-none"></section>
  <section id="v-book" class="d-none"></section>
</main>
<script>const SLOTS = <?= json_encode($pdo->query('SELECT id,label FROM time_slots ORDER BY start_time')->fetchAll()) ?>;</script>
<?php include 'includes/footer.php'; ?>
