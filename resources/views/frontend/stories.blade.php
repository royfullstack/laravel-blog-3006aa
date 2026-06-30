 @include('frontend.components.header')
  <!-- Stories Hero – insane & stunning -->
  <section class="hero-stories pt-32 pb-16 px-6 relative overflow-hidden">
    <div class="absolute -top-20 -right-20 w-80 h-80 bg-yellow-400/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-64 h-64 bg-purple-500/10 rounded-full blur-3xl"></div>
    <div class="max-w-6xl mx-auto relative z-10">
      <div class="flex flex-col lg:flex-row items-center gap-10">
        <div class="lg:w-1/2 space-y-5">
          <div class="inline-flex items-center gap-2 story-badge text-yellow-300 px-4 py-1.5 rounded-full text-sm font-semibold tracking-wide backdrop-blur-sm">
            <i class="fas fa-book-open"></i> 100+ stories
          </div>
          <h1 class="text-5xl md:text-7xl font-black leading-[1.1] tracking-tight">
            <span class="text-white">every </span>
            <span class="glow-text">story</span><br>
            <span class="text-white">is a </span>
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-200 to-orange-400">journey</span>
          </h1>
          <p class="text-lg text-gray-300 max-w-lg leading-relaxed">
            Dive into insane narratives, futuristic ideas, and stunning visuals. 
            Each story is crafted with madness and precision.
          </p>
          <div class="flex flex-wrap gap-4 pt-2">
            <a href="#" class="bg-yellow-400 text-black px-8 py-4 rounded-full font-bold text-lg shadow-2xl shadow-yellow-400/30 hover:scale-105 transition flex items-center gap-2">
              <i class="fas fa-compass"></i> explore stories
            </a>
            <a href="#" class="border border-white/20 px-8 py-4 rounded-full font-medium hover:bg-white/5 transition backdrop-blur-sm flex items-center gap-2">
              <i class="fas fa-headphones"></i> listen
            </a>
          </div>
        </div>
        <div class="lg:w-1/2 flex justify-center">
          <div class="relative w-64 h-64 md:w-80 md:h-80 rounded-3xl bg-gradient-to-br from-yellow-400/20 to-purple-500/20 p-1 rotate-3 hover:rotate-0 transition duration-700">
            <div class="w-full h-full rounded-3xl bg-[#0b0a0f] flex items-center justify-center text-6xl md:text-7xl border border-yellow-400/20 shadow-2xl">
              <i class="fas fa-feather-alt text-yellow-400"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stories grid – insane cards with stunning details -->
  <section class="max-w-7xl mx-auto px-6 py-16">
    <div class="flex items-center justify-between mb-12">
      <h2 class="text-4xl md:text-5xl font-black tracking-tight">
        <span class="text-white">📖</span> 
        <span class="glow-text">latest</span>
        <span class="text-white"> stories</span>
      </h2>
      <a href="#" class="text-yellow-400 hover:text-yellow-300 font-medium flex items-center gap-1 border-b border-yellow-400/30 pb-1">
        view all <i class="fas fa-arrow-right text-sm"></i>
      </a>
    </div>

    <!-- responsive grid: 1 / 2 / 3 columns -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

      <!-- story 1 – insane -->
      <div class="group glow-card rounded-2xl overflow-hidden shimmer-gold p-1">
        <div class="relative overflow-hidden rounded-2xl bg-[#15121e]">
          <div class="h-56 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?w=600&h=400&fit=crop&crop=center&auto=format" alt="tech story" class="card-img w-full h-full object-cover">
          </div>
          <div class="p-6 space-y-3">
            <div class="flex items-center gap-2 text-xs text-yellow-400/80">
              <i class="fas fa-tag"></i> <span>technology</span>
              <span class="w-1 h-1 bg-yellow-400/30 rounded-full"></span>
              <i class="far fa-clock"></i> 6 min read
            </div>
            <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">AI wrote this story</h3>
            <p class="text-gray-400 text-sm leading-relaxed">How generative models are crafting narratives that blur the line between human and machine.</p>
            <div class="flex items-center justify-between pt-2">
              <div class="flex items-center gap-2 text-sm text-gray-400">
                <img src="https://ui-avatars.com/api/?name=MK&background=facc15&color=000&size=32" class="w-7 h-7 rounded-full border border-yellow-400/30" alt="avatar">
                <span class="font-medium text-gray-300">M. Kael</span>
              </div>
              <a href="#" class="text-yellow-400 hover:text-yellow-200 transition text-sm font-medium">read <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
          </div>
        </div>
      </div>

      <!-- story 2 – stunning design -->
      <div class="group glow-card rounded-2xl overflow-hidden shimmer-gold p-1">
        <div class="relative overflow-hidden rounded-2xl bg-[#15121e]">
          <div class="h-56 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=600&h=400&fit=crop&crop=center&auto=format" alt="design story" class="card-img w-full h-full object-cover">
          </div>
          <div class="p-6 space-y-3">
            <div class="flex items-center gap-2 text-xs text-yellow-400/80">
              <i class="fas fa-tag"></i> <span>design</span>
              <span class="w-1 h-1 bg-yellow-400/30 rounded-full"></span>
              <i class="far fa-clock"></i> 4 min read
            </div>
            <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Typography that screams</h3>
            <p class="text-gray-400 text-sm leading-relaxed">Bold fonts, variable weights, and expressive lettering – the new wave of visual storytelling.</p>
            <div class="flex items-center justify-between pt-2">
              <div class="flex items-center gap-2 text-sm text-gray-400">
                <img src="https://ui-avatars.com/api/?name=LR&background=facc15&color=000&size=32" class="w-7 h-7 rounded-full border border-yellow-400/30" alt="avatar">
                <span class="font-medium text-gray-300">L. Rivas</span>
              </div>
              <a href="#" class="text-yellow-400 hover:text-yellow-200 transition text-sm font-medium">read <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
          </div>
        </div>
      </div>

      <!-- story 3 – creativity -->
      <div class="group glow-card rounded-2xl overflow-hidden shimmer-gold p-1">
        <div class="relative overflow-hidden rounded-2xl bg-[#15121e]">
          <div class="h-56 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1533740566848-5f7d3e04e3d7?w=600&h=400&fit=crop&crop=center&auto=format" alt="creative story" class="card-img w-full h-full object-cover">
          </div>
          <div class="p-6 space-y-3">
            <div class="flex items-center gap-2 text-xs text-yellow-400/80">
              <i class="fas fa-tag"></i> <span>creativity</span>
              <span class="w-1 h-1 bg-yellow-400/30 rounded-full"></span>
              <i class="far fa-clock"></i> 8 min read
            </div>
            <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Insane creative block busters</h3>
            <p class="text-gray-400 text-sm leading-relaxed">Unconventional techniques to ignite your imagination and produce stunning work.</p>
            <div class="flex items-center justify-between pt-2">
              <div class="flex items-center gap-2 text-sm text-gray-400">
                <img src="https://ui-avatars.com/api/?name=AW&background=facc15&color=000&size=32" class="w-7 h-7 rounded-full border border-yellow-400/30" alt="avatar">
                <span class="font-medium text-gray-300">A. Wu</span>
              </div>
              <a href="#" class="text-yellow-400 hover:text-yellow-200 transition text-sm font-medium">read <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
          </div>
        </div>
      </div>

      <!-- story 4 – extra insane (bonus) -->
      <div class="group glow-card rounded-2xl overflow-hidden shimmer-gold p-1">
        <div class="relative overflow-hidden rounded-2xl bg-[#15121e]">
          <div class="h-56 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?w=600&h=400&fit=crop&crop=center&auto=format" alt="future story" class="card-img w-full h-full object-cover">
          </div>
          <div class="p-6 space-y-3">
            <div class="flex items-center gap-2 text-xs text-yellow-400/80">
              <i class="fas fa-tag"></i> <span>future</span>
              <span class="w-1 h-1 bg-yellow-400/30 rounded-full"></span>
              <i class="far fa-clock"></i> 5 min read
            </div>
            <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Life in 2030: a story</h3>
            <p class="text-gray-400 text-sm leading-relaxed">Speculative fiction meets real trends – a glimpse into our insane, hyper-connected tomorrow.</p>
            <div class="flex items-center justify-between pt-2">
              <div class="flex items-center gap-2 text-sm text-gray-400">
                <img src="https://ui-avatars.com/api/?name=JC&background=facc15&color=000&size=32" class="w-7 h-7 rounded-full border border-yellow-400/30" alt="avatar">
                <span class="font-medium text-gray-300">J. Cruz</span>
              </div>
              <a href="#" class="text-yellow-400 hover:text-yellow-200 transition text-sm font-medium">read <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
          </div>
        </div>
      </div>

      <!-- story 5 – stunning visual -->
      <div class="group glow-card rounded-2xl overflow-hidden shimmer-gold p-1">
        <div class="relative overflow-hidden rounded-2xl bg-[#15121e]">
          <div class="h-56 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?w=600&h=400&fit=crop&crop=center&auto=format" alt="code story" class="card-img w-full h-full object-cover">
          </div>
          <div class="p-6 space-y-3">
            <div class="flex items-center gap-2 text-xs text-yellow-400/80">
              <i class="fas fa-tag"></i> <span>code</span>
              <span class="w-1 h-1 bg-yellow-400/30 rounded-full"></span>
              <i class="far fa-clock"></i> 3 min read
            </div>
            <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">CSS art: insane illusions</h3>
            <p class="text-gray-400 text-sm leading-relaxed">How to create mind-bending visuals with pure CSS – no JavaScript, just magic.</p>
            <div class="flex items-center justify-between pt-2">
              <div class="flex items-center gap-2 text-sm text-gray-400">
                <img src="https://ui-avatars.com/api/?name=PN&background=facc15&color=000&size=32" class="w-7 h-7 rounded-full border border-yellow-400/30" alt="avatar">
                <span class="font-medium text-gray-300">P. Ngyuen</span>
              </div>
              <a href="#" class="text-yellow-400 hover:text-yellow-200 transition text-sm font-medium">read <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
          </div>
        </div>
      </div>

      <!-- story 6 – wild card -->
      <div class="group glow-card rounded-2xl overflow-hidden shimmer-gold p-1">
        <div class="relative overflow-hidden rounded-2xl bg-[#15121e]">
          <div class="h-56 overflow-hidden">
            <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?w=600&h=400&fit=crop&crop=center&auto=format" alt="culture story" class="card-img w-full h-full object-cover">
          </div>
          <div class="p-6 space-y-3">
            <div class="flex items-center gap-2 text-xs text-yellow-400/80">
              <i class="fas fa-tag"></i> <span>culture</span>
              <span class="w-1 h-1 bg-yellow-400/30 rounded-full"></span>
              <i class="far fa-clock"></i> 7 min read
            </div>
            <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Digital nomad stories</h3>
            <p class="text-gray-400 text-sm leading-relaxed">Insane tales from remote workers, creative wanderers, and location-independent rebels.</p>
            <div class="flex items-center justify-between pt-2">
              <div class="flex items-center gap-2 text-sm text-gray-400">
                <img src="https://ui-avatars.com/api/?name=TM&background=facc15&color=000&size=32" class="w-7 h-7 rounded-full border border-yellow-400/30" alt="avatar">
                <span class="font-medium text-gray-300">T. Mendez</span>
              </div>
              <a href="#" class="text-yellow-400 hover:text-yellow-200 transition text-sm font-medium">read <i class="fas fa-arrow-right ml-1"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- load more button – insane -->
    <div class="flex justify-center mt-14">
      <a href="#" class="group relative inline-flex items-center gap-2 bg-white/5 border border-white/10 hover:border-yellow-400/40 text-white px-10 py-4 rounded-full font-bold text-lg transition-all hover:bg-yellow-400/10 backdrop-blur-sm">
        <span>load more stories</span>
        <i class="fas fa-arrow-right group-hover:translate-x-2 transition-transform"></i>
        <span class="absolute -inset-0.5 rounded-full bg-yellow-400/10 blur-md -z-10"></span>
      </a>
    </div>
  </section>

  <!-- Stunning CTA section -->
  <section class="max-w-7xl mx-auto px-6 pb-20">
    <div class="bg-gradient-to-br from-yellow-400/10 to-purple-600/10 rounded-3xl p-8 md:p-12 border border-yellow-400/10 backdrop-blur-sm">
      <div class="flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
          <h3 class="text-3xl md:text-4xl font-black text-white"><span class="glow-text">share</span> your story</h3>
          <p class="text-gray-300 max-w-lg mt-2">Become part of our insane community. Submit your stunning story.</p>
        </div>
        <div class="flex w-full md:w-auto gap-3">
          <a href="#" class="bg-yellow-400 text-black px-8 py-3 rounded-full font-bold hover:bg-yellow-300 transition shadow-xl shadow-yellow-400/20 flex items-center gap-2">
            <i class="fas fa-pen-fancy"></i> write now
          </a>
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

  <!-- back-to-top -->
  <div class="fixed bottom-6 right-6 z-40">
    <a href="#" class="bg-yellow-400 text-black w-12 h-12 rounded-full flex items-center justify-center shadow-2xl shadow-yellow-400/20 hover:scale-110 transition">
      <i class="fas fa-arrow-up"></i>
    </a>
  </div>

</body>
</html>