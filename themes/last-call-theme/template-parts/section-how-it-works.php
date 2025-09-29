<?php ?>
<section id="how" class="bg-white border-y border-zinc-200">
  <div class="container py-16 md:py-24">
    <h2 class="text-3xl md:text-4xl font-bold">How It Works</h2>
    <ol class="mt-8 grid gap-6 md:grid-cols-3 [counter-reset:step]">
      <?php
        $steps = [
          ['title' => 'Book', 'desc' => 'Tell us your date, guest count, and vibes.'],
          ['title' => 'Customize', 'desc' => 'Pick your menu and special cocktails.'],
          ['title' => 'Celebrate', 'desc' => 'We handle the bar. You enjoy the party.'],
        ];
        foreach ($steps as $s):
      ?>
      <li class="rounded-2xl border border-zinc-200 bg-zinc-50 p-6">
        <div class="text-xs uppercase tracking-wider text-zinc-500">Step</div>
        <h3 class="mt-1 font-semibold"><?php echo esc_html($s['title']); ?></h3>
        <p class="mt-2 text-sm text-zinc-600"><?php echo esc_html($s['desc']); ?></p>
      </li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>
