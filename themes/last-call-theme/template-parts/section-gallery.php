<?php
$imgs = [
  'https://images.unsplash.com/photo-1560518883-ce09059eeffa?q=80&w=1200&auto=format&fit=crop',
  'https://images.unsplash.com/photo-1514362545857-3bc16c4c76dc?q=80&w=1200&auto=format&fit=crop',
  'https://images.unsplash.com/photo-1514369118554-4b1d3f52f57a?q=80&w=1200&auto=format&fit=crop',
  'https://images.unsplash.com/photo-1460306855393-0410f61241c7?q=80&w=1200&auto=format&fit=crop',
  'https://images.unsplash.com/photo-1486427944299-d1955d23e34d?q=80&w=1200&auto=format&fit=crop',
  'https://images.unsplash.com/photo-1541976076758-347942db1973?q=80&w=1200&auto=format&fit=crop',
];
?>
<section id="gallery" class="bg-white border-y border-zinc-200">
  <div class="container py-16 md:py-24">
    <h2 class="text-3xl md:text-4xl font-bold">Gallery</h2>
    <div class="mt-8 grid grid-cols-2 md:grid-cols-3 gap-3">
      <?php foreach ($imgs as $src): ?>
        <figure class="aspect-[4/3] overflow-hidden rounded-xl border border-zinc-200">
          <img class="h-full w-full object-cover" loading="lazy" src="<?php echo esc_url($src); ?>" alt="Event photo">
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>
