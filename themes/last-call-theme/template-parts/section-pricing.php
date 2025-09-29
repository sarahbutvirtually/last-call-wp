<?php ?>
<section id="pricing" class="container py-16 md:py-24">
  <h2 class="text-3xl md:text-4xl font-bold">Pricing</h2>
  <p class="mt-2 text-zinc-600">Transparent rates. Custom quotes for special requests.</p>
  <div class="mt-10 grid gap-6 md:grid-cols-3">
    <?php
      $tiers = [
        ['name' => 'Standard', 'price' => '$85/hr', 'features' => ['1 Bartender', 'Basic spirits', 'Setup & teardown']],
        ['name' => 'Premium', 'price' => '$120/hr', 'features' => ['2 Bartenders', 'Top-shelf spirits', 'Custom menu']],
        ['name' => 'Signature', 'price' => 'Custom', 'features' => ['Full team', 'Signature cocktails', 'Event branding']],
      ];
      foreach ($tiers as $t):
    ?>
    <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm">
      <div class="text-sm uppercase tracking-wider text-zinc-500"><?php echo esc_html($t['name']); ?></div>
      <div class="mt-2 text-3xl font-extrabold"><?php echo esc_html($t['price']); ?></div>
      <ul class="mt-4 space-y-1 text-sm text-zinc-600">
        <?php foreach ($t['features'] as $feat): ?>
          <li>• <?php echo esc_html($feat); ?></li>
        <?php endforeach; ?>
      </ul>
      <a href="#contact" class="mt-6 inline-block rounded-xl bg-zinc-900 text-white px-4 py-2">Book now</a>
    </div>
    <?php endforeach; ?>
  </div>
</section>
