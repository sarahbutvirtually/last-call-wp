<?php ?>
<header class="sticky top-0 z-50 bg-white/80 backdrop-blur border-b border-zinc-200">
  <div class="container flex items-center justify-between py-3">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="flex items-center gap-2 font-bold text-lg">
      <span class="inline-block h-8 w-8 rounded-full bg-zinc-900 text-white grid place-content-center">LC</span>
      <span>Last Call</span>
    </a>
    <nav class="hidden md:flex items-center gap-6 text-sm">
      <a href="#features" class="hover:text-zinc-600">Features</a>
      <a href="#how" class="hover:text-zinc-600">How it works</a>
      <a href="#pricing" class="hover:text-zinc-600">Pricing</a>
      <a href="#gallery" class="hover:text-zinc-600">Gallery</a>
      <a href="#faq" class="hover:text-zinc-600">FAQ</a>
      <a href="#contact" class="rounded-lg bg-zinc-900 text-white px-3 py-2">Book the Bar</a>
    </nav>
    <button class="md:hidden rounded-lg border px-3 py-2 text-sm" aria-label="Open menu">Menu</button>
  </div>
</header>
