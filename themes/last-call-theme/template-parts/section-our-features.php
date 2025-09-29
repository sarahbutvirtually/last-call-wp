<?php ?>
<section id="features" class="container py-16 md:py-24">
  <div class="mt-10 grid gap-6 md:grid-cols-3">
    <?php
      $features = [
        ['title' => 'Custom Cocktails', 'desc' => 'Choose from seasonal menus or ask for a signature drink that fits your theme. We offer zero-proof options and can tailor flavors and garnish to your guest list, dietary needs, and vibe.', 'icon' => '<?php echo get_template_directory_uri(); ?>/assets/images/hero.jpg']
      ];
      foreach ($features as $f):
    ?>
      <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm hover:shadow transition">
        <div class="text-3xl"><?php echo esc_html($f['icon']); ?></div>
        <h3 class="mt-3 font-semibold text-lg"><?php echo esc_html($f['title']); ?></h3>
        <p class="mt-2 text-sm text-zinc-600"><?php echo esc_html($f['desc']); ?></p>
      </div>
    <?php endforeach; ?>
  </div>
</section>
