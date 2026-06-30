

@include('frontend.components.header')

  <!-- Hero – insane gradient + stunning typography -->
  <section class="hero-gradient pt-32 pb-20 px-6 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-96 h-96 bg-yellow-400/5 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 bg-purple-500/10 rounded-full blur-3xl"></div>
    <div class="max-w-6xl mx-auto relative z-10">
      <div class="flex flex-col lg:flex-row items-center gap-12">
        <div class="lg:w-1/2 space-y-6">
          <div class="inline-block bg-yellow-400/10 text-yellow-300 px-5 py-1.5 rounded-full text-sm font-semibold tracking-wide border border-yellow-400/20 backdrop-blur-sm">
            <i class="fas fa-fire mr-2"></i> trending now
          </div>
          <h1 class="text-5xl md:text-7xl font-black leading-[1.1] tracking-tight">
            <span class="text-white">insane </span>
            <span class="glow-text">stories</span><br>
            <span class="text-white">for the </span>
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-200 to-orange-400">future</span>
          </h1>
          <p class="text-lg text-gray-300 max-w-lg leading-relaxed">
            Dive into a stunning universe of bold ideas, creative code, and insane design. 
            Tailwind + HTML = pure magic.
          </p>
          <div class="flex flex-wrap gap-4 pt-2">
            <a href="#" class="bg-yellow-400 text-black px-8 py-4 rounded-full font-bold text-lg shadow-2xl shadow-yellow-400/30 hover:scale-105 transition flex items-center gap-2">
              <i class="fas fa-rocket"></i> Explore
            </a>
            <a href="#" class="border border-white/20 px-8 py-4 rounded-full font-medium hover:bg-white/5 transition backdrop-blur-sm flex items-center gap-2">
              <i class="fas fa-play-circle"></i> Watch
            </a>
          </div>
        </div>
        <div class="lg:w-1/2 flex justify-center">
          <div class="relative w-72 h-72 md:w-96 md:h-96 rounded-full bg-gradient-to-tr from-yellow-400/30 to-purple-500/30 p-1 animate-pulse">
            <div class="w-full h-full rounded-full bg-[#0b0a0f] flex items-center justify-center text-7xl md:text-8xl border border-yellow-400/20">
              <i class="fas fa-bolt text-yellow-400"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Featured posts – grid insane -->
  <section class="max-w-7xl mx-auto px-6 py-20">
    <div class="flex items-center justify-between mb-12">
      <h2 class="text-4xl md:text-5xl font-black tracking-tight">
        <span class="text-white">🔥</span> 
        <span class="glow-text">featured</span>
        <span class="text-white"> picks</span>
      </h2>
      <a href="#" class="text-yellow-400 hover:text-yellow-300 font-medium flex items-center gap-1 border-b border-yellow-400/30 pb-1">
        see all <i class="fas fa-arrow-right text-sm"></i>
      </a>
    </div>

    <!-- grid: responsive 1/2/3 columns -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

      <!-- card 1 -->
      <div class="group glow-card rounded-2xl overflow-hidden insane-shimmer p-1">
        <div class="relative overflow-hidden rounded-2xl bg-[#15121e]">
          <div class="h-56 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=600&h=400&fit=crop&crop=center&auto=format" alt="tech" class="card-img w-full h-full object-cover">
          </div>
          <div class="p-6 space-y-3">
            <div class="flex items-center gap-2 text-xs text-yellow-400/80">
              <i class="fas fa-tag"></i> <span>technology</span>
              <span class="w-1 h-1 bg-yellow-400/30 rounded-full"></span>
              <i class="far fa-clock"></i> 5 min read
            </div>
            <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">The future of AI is insane</h3>
            <p class="text-gray-400 text-sm leading-relaxed">Explore how neural networks are reshaping creativity, code, and content generation at warp speed.</p>
            <div class="flex items-center justify-between pt-2">
              <div class="flex items-center gap-2 text-sm text-gray-400">
                <img src="https://ui-avatars.com/api/?name=JD&background=facc15&color=000&size=32" class="w-7 h-7 rounded-full border border-yellow-400/30" alt="avatar">
                <span class="font-medium text-gray-300">J. Doe</span>
              </div>
              <a href="#" class="text-yellow-400 hover:text-yellow-200 transition text-sm font-medium">Read <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
          </div>
        </div>
      </div>

      <!-- card 2 -->
      <div class="group glow-card rounded-2xl overflow-hidden insane-shimmer p-1">
        <div class="relative overflow-hidden rounded-2xl bg-[#15121e]">
          <div class="h-56 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop&crop=center&auto=format" alt="design" class="card-img w-full h-full object-cover">
          </div>
          <div class="p-6 space-y-3">
            <div class="flex items-center gap-2 text-xs text-yellow-400/80">
              <i class="fas fa-tag"></i> <span>design</span>
              <span class="w-1 h-1 bg-yellow-400/30 rounded-full"></span>
              <i class="far fa-clock"></i> 3 min read
            </div>
            <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Stunning UI with Tailwind</h3>
            <p class="text-gray-400 text-sm leading-relaxed">Learn how to craft insane interfaces with utility classes, gradients, and glass effects in minutes.</p>
            <div class="flex items-center justify-between pt-2">
              <div class="flex items-center gap-2 text-sm text-gray-400">
                <img src="https://ui-avatars.com/api/?name=SM&background=facc15&color=000&size=32" class="w-7 h-7 rounded-full border border-yellow-400/30" alt="avatar">
                <span class="font-medium text-gray-300">S. Martin</span>
              </div>
              <a href="#" class="text-yellow-400 hover:text-yellow-200 transition text-sm font-medium">Read <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
          </div>
        </div>
      </div>

      <!-- card 3 -->
      <div class="group glow-card rounded-2xl overflow-hidden insane-shimmer p-1">
        <div class="relative overflow-hidden rounded-2xl bg-[#15121e]">
          <div class="h-56 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1533740566848-5f7d3e04e3d7?w=600&h=400&fit=crop&crop=center&auto=format" alt="creative" class="card-img w-full h-full object-cover">
          </div>
          <div class="p-6 space-y-3">
            <div class="flex items-center gap-2 text-xs text-yellow-400/80">
              <i class="fas fa-tag"></i> <span>creativity</span>
              <span class="w-1 h-1 bg-yellow-400/30 rounded-full"></span>
              <i class="far fa-clock"></i> 7 min read
            </div>
            <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Break the grid: insane layouts</h3>
            <p class="text-gray-400 text-sm leading-relaxed">Unconventional grids, overlapping elements, and bold typography – a new era of web design.</p>
            <div class="flex items-center justify-between pt-2">
              <div class="flex items-center gap-2 text-sm text-gray-400">
                <img src="https://ui-avatars.com/api/?name=AL&background=facc15&color=000&size=32" class="w-7 h-7 rounded-full border border-yellow-400/30" alt="avatar">
                <span class="font-medium text-gray-300">A. Lee</span>
              </div>
              <a href="#" class="text-yellow-400 hover:text-yellow-200 transition text-sm font-medium">Read <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- insane CTA + second grid (smaller cards) -->
  <section class="max-w-7xl mx-auto px-6 pb-20">
    <div class="bg-gradient-to-br from-yellow-400/10 to-purple-600/10 rounded-3xl p-8 md:p-12 border border-yellow-400/10 backdrop-blur-sm">
      <div class="flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
          <h3 class="text-3xl md:text-4xl font-black text-white"><span class="glow-text">insane</span> newsletter</h3>
          <p class="text-gray-300 max-w-lg mt-2">Get stunning stories, code drops, and design madness every week.</p>
        </div>
        <div class="flex w-full md:w-auto gap-3">
          <input type="email" placeholder="your@email.com" class="bg-[#0b0a0f] border border-white/10 rounded-full px-6 py-3 w-full md:w-64 text-white placeholder-gray-400 focus:outline-none focus:border-yellow-400/50">
          <button class="bg-yellow-400 text-black px-8 py-3 rounded-full font-bold hover:bg-yellow-300 transition shadow-xl shadow-yellow-400/20 whitespace-nowrap">
            <i class="fas fa-paper-plane mr-2"></i> subscribe
          </button>
        </div>
      </div>
    </div>

    <!-- secondary grid – 2 columns -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-16">
      <div class="group glow-card rounded-2xl p-6 bg-[#14111e] border border-white/5 flex items-start gap-5 hover:border-yellow-400/30 transition">
        <div class="text-4xl text-yellow-400"><i class="fas fa-code"></i></div>
        <div>
          <h4 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Tailwind pro tips</h4>
          <p class="text-gray-400 text-sm mt-1">Master responsive design with insane utility classes and custom plugins.</p>
          <a href="#" class="inline-block mt-3 text-yellow-400 text-sm font-medium">learn more →</a>
        </div>
      </div>
      <div class="group glow-card rounded-2xl p-6 bg-[#14111e] border border-white/5 flex items-start gap-5 hover:border-yellow-400/30 transition">
        <div class="text-4xl text-yellow-400"><i class="fas fa-paint-brush"></i></div>
        <div>
          <h4 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Design system</h4>
          <p class="text-gray-400 text-sm mt-1">Create stunning, consistent UI with a futuristic design language.</p>
          <a href="#" class="inline-block mt-3 text-yellow-400 text-sm font-medium">explore →</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer – dark & clean -->
  <footer class="border-t border-white/5 py-12 px-6 bg-[#08070b]">
    <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between gap-6">
      <div class="flex items-center gap-2">
        <i class="fas fa-bolt text-yellow-400 text-2xl"></i>
        <span class="text-xl font-bold text-white">Blog<span class="glow-text">·X</span></span>
        <span class="text-gray-500 text-sm ml-2 hidden sm:inline">© 2026 — insane studio</span>
      </div>
      <div class="flex gap-6 text-gray-400 text-sm">
        <a href="#" class="hover:text-yellow-400 transition"><i class="fab fa-twitter"></i></a>
        <a href="#" class="hover:text-yellow-400 transition"><i class="fab fa-github"></i></a>
        <a href="#" class="hover:text-yellow-400 transition"><i class="fab fa-dribbble"></i></a>
        <a href="#" class="hover:text-yellow-400 transition"><i class="fab fa-youtube"></i></a>
      </div>
      <div class="text-gray-500 text-xs flex gap-4">
        <a href="#" class="hover:text-yellow-400 transition">Privacy</a>
        <a href="#" class="hover:text-yellow-400 transition">Terms</a>
        <a href="#" class="hover:text-yellow-400 transition">Cookies</a>
      </div>
    </div>
    <div class="text-center text-gray-600 text-xs mt-6 md:hidden">© 2026 — insane studio</div>
  </footer>

  <!-- tiny back-to-top (optional) -->
  <div class="fixed bottom-6 right-6 z-40">
    <a href="#" class="bg-yellow-400 text-black w-12 h-12 rounded-full flex items-center justify-center shadow-2xl shadow-yellow-400/20 hover:scale-110 transition">
      <i class="fas fa-arrow-up"></i>
    </a>
  </div>

</body>
</html>