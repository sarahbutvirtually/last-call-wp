<?php ?>
<section id="contact" class="bg-gradient-to-b from-zinc-50 to-white">
  <div class="container py-16 md:py-24 grid gap-8 md:grid-cols-2 items-center">
    <div>
      <h2 class="text-3xl md:text-4xl font-bold">Book the Bar</h2>
      <p class="mt-2 text-zinc-600">Tell us your date, guest count, and vision—we’ll craft the perfect menu.</p>
      <ul class="mt-4 text-sm text-zinc-600 space-y-1">
        <li>• Weddings, corporate, private events</li>
        <li>• Licensed & insured</li>
        <li>• Customizable packages</li>
      </ul>
    </div>
    <form class="rounded-2xl border border-zinc-200 bg-white p-6 grid gap-3">
      <label class="text-sm">
        <span class="block mb-1">Name</span>
        <input class="w-full rounded-lg border px-3 py-2" type="text" placeholder="Your name">
      </label>
      <label class="text-sm">
        <span class="block mb-1">Email</span>
        <input class="w-full rounded-lg border px-3 py-2" type="email" placeholder="you@example.com">
      </label>
      <label class="text-sm">
        <span class="block mb-1">Event details</span>
        <textarea class="w-full rounded-lg border px-3 py-2" rows="4" placeholder="Date, guests, vibe"></textarea>
      </label>
      <button type="submit" class="mt-2 rounded-xl bg-zinc-900 text-white px-4 py-2">Send</button>
      <p class="text-xs text-zinc-500">Demo form — wire to plugin later.</p>
    </form>
  </div>
</section>
