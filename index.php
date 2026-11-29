<?php $pageTitle = 'Twin Cities Hoops | Find a court'; $courtPrototype = true; require __DIR__ . '/includes/header.php'; ?>
<section class="hero"><p class="eyebrow">TWIN CITIES BASKETBALL</p><h1>Find your next court.</h1><p>Explore basketball courts across Minneapolis and Saint Paul.</p><div class="hero-actions"><a class="btn pri" href="#explore">Explore courts</a><button class="btn" id="loc">📍 My location</button></div></section>
<section id="explore" class="explore"><h2>Explore courts</h2><p class="sub">Find free basketball courts. No account required. Favorites are saved on this browser.</p></section>
<div class="bar">
  <input type="search" id="q" placeholder="Search by court, city, neighborhood or ZIP" aria-label="Search courts">
  <div class="chips" role="group" aria-label="Filters" id="chips"></div>
</div>
<div class="meta"><span id="count"></span>
  <label>Sort: <select id="sort" class="btn"><option value="mi">Nearest</option><option value="crowd">Least crowded</option><option value="rating">Highest rated</option><option value="name">Court name (A–Z)</option></select></label>
</div>
<div class="tabs" role="tablist"><button class="btn" role="tab" id="tl" aria-selected="true">List</button><button class="btn" role="tab" id="tm" aria-selected="false">Map</button></div>
<main>
  <section id="list" aria-label="Court results"></section>
  <section id="mapwrap" class="hide" aria-label="Map of courts">
    <div id="map" role="application" aria-label="Map of basketball courts"></div>
    <div id="tip">Select a pin to preview a court.</div>
  </section>
</main>
<?php require __DIR__ . "/includes/footer.php"; ?>
<dialog id="dlg"></dialog>
<div id="toast" class="hide" role="status"></div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.min.js"></script>
<script src="assets/js/courts.js?v=guest1"></script>
<script src="assets/js/main.js"></script>
</body>
</html>

