<?php
$faqs = [
  ['q' => 'What areas do you serve?', 'a' => 'We’re local-first with regional availability on request.'],
  ['q' => 'Do you provide alcohol?', 'a' => 'Yes—packages range from basic to top-shelf.'],
  ['q' => 'Are you insured?', 'a' => 'Absolutely. Certificates available upon booking.'],
];
?>
<section id="faq" class="container py-16 md:py-24">
  <h2 class="text-3xl md:text-4xl font-bold">FAQ</h2>
  <dl class="mt-8 space-y-4">
    <?php foreach ($faqs as $f): ?>
      <div class="rounded-2xl border border-zinc-200 bg-white p-6">
        <dt class="font-semibold"><?php echo esc_html($f['q']); ?></dt>
        <dd class="mt-2 text-sm text-zinc-600"><?php echo esc_html($f['a']); ?></dd>
      </div>
    <?php endforeach; ?>
  </dl>
</section>
