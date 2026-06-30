 @include('frontend.components.header')

  <!-- Categories Hero – insane & stunning -->
  <section class="hero-categories pt-32 pb-16 px-6 relative overflow-hidden">
    <div class="absolute -top-20 -left-20 w-80 h-80 bg-purple-500/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-0 w-72 h-72 bg-yellow-400/10 rounded-full blur-3xl"></div>
    <div class="max-w-6xl mx-auto relative z-10">
      <div class="flex flex-col lg:flex-row items-center gap-10">
        <div class="lg:w-1/2 space-y-5">
          <div class="inline-flex items-center gap-2 bg-yellow-400/10 text-yellow-300 px-4 py-1.5 rounded-full text-sm font-semibold tracking-wide border border-yellow-400/20 backdrop-blur-sm">
            <i class="fas fa-th-large"></i> explore topics
          </div>
          <h1 class="text-5xl md:text-7xl font-black leading-[1.1] tracking-tight">
            <span class="text-white">all </span>
            <span class="glow-text">categories</span><br>
            <span class="text-white">in one </span>
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-200 to-orange-400">place</span>
          </h1>
          <p class="text-lg text-gray-300 max-w-lg leading-relaxed">
            From code to culture, design to future — find your tribe and dive into insane stories.
          </p>
          <div class="flex flex-wrap gap-4 pt-2">
            <a href="#" class="bg-yellow-400 text-black px-8 py-4 rounded-full font-bold text-lg shadow-2xl shadow-yellow-400/30 hover:scale-105 transition flex items-center gap-2">
              <i class="fas fa-compass"></i> browse all
            </a>
            <a href="#" class="border border-white/20 px-8 py-4 rounded-full font-medium hover:bg-white/5 transition backdrop-blur-sm flex items-center gap-2">
              <i class="fas fa-fire"></i> trending
            </a>
          </div>
        </div>
        <div class="lg:w-1/2 flex justify-center">
          <div class="relative w-64 h-64 md:w-80 md:h-80 rounded-3xl bg-gradient-to-br from-yellow-400/20 to-purple-500/20 p-1 -rotate-3 hover:rotate-0 transition duration-700">
            <div class="w-full h-full rounded-3xl bg-[#0b0a0f] flex items-center justify-center text-6xl md:text-7xl border border-yellow-400/20 shadow-2xl">
              <i class="fas fa-tags text-yellow-400"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Categories Grid – insane cards -->
  <section class="max-w-7xl mx-auto px-6 py-16">
    <div class="flex items-center justify-between mb-12">
      <h2 class="text-4xl md:text-5xl font-black tracking-tight">
        <span class="text-white">📂</span> 
        <span class="glow-text">top</span>
        <span class="text-white"> categories</span>
      </h2>
      <a href="#" class="text-yellow-400 hover:text-yellow-300 font-medium flex items-center gap-1 border-b border-yellow-400/30 pb-1">
        see all <i class="fas fa-arrow-right text-sm"></i>
      </a>
    </div>

    <!-- responsive grid: 1 / 2 / 3 / 4 columns -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">

      <!-- category 1 -->
      <div class="category-card rounded-2xl p-6 text-center group hover:scale-[1.02] transition">
        <div class="category-icon w-20 h-20 rounded-2xl flex items-center justify-center text-3xl text-yellow-400 mx-auto mb-4 border border-yellow-400/10">
          <i class="fas fa-code"></i>
        </div>
        <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Technology</h3>
        <p class="text-gray-400 text-sm mt-1">128 stories</p>
        <div class="mt-4 flex justify-center gap-1 text-xs text-gray-500">
          <span class="bg-white/5 px-3 py-1 rounded-full">AI</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Dev</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Future</span>
        </div>
        <a href="#" class="inline-block mt-5 text-yellow-400 text-sm font-medium hover:text-yellow-200 transition">
          explore <i class="fas fa-arrow-right ml-1"></i>
        </a>
      </div>

      <!-- category 2 -->
      <div class="category-card rounded-2xl p-6 text-center group hover:scale-[1.02] transition">
        <div class="category-icon w-20 h-20 rounded-2xl flex items-center justify-center text-3xl text-yellow-400 mx-auto mb-4 border border-yellow-400/10">
          <i class="fas fa-paint-brush"></i>
        </div>
        <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Design</h3>
        <p class="text-gray-400 text-sm mt-1">96 stories</p>
        <div class="mt-4 flex justify-center gap-1 text-xs text-gray-500">
          <span class="bg-white/5 px-3 py-1 rounded-full">UI</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Typography</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Brand</span>
        </div>
        <a href="#" class="inline-block mt-5 text-yellow-400 text-sm font-medium hover:text-yellow-200 transition">
          explore <i class="fas fa-arrow-right ml-1"></i>
        </a>
      </div>

      <!-- category 3 -->
      <div class="category-card rounded-2xl p-6 text-center group hover:scale-[1.02] transition">
        <div class="category-icon w-20 h-20 rounded-2xl flex items-center justify-center text-3xl text-yellow-400 mx-auto mb-4 border border-yellow-400/10">
          <i class="fas fa-lightbulb"></i>
        </div>
        <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Creativity</h3>
        <p class="text-gray-400 text-sm mt-1">74 stories</p>
        <div class="mt-4 flex justify-center gap-1 text-xs text-gray-500">
          <span class="bg-white/5 px-3 py-1 rounded-full">Ideas</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Art</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Mindset</span>
        </div>
        <a href="#" class="inline-block mt-5 text-yellow-400 text-sm font-medium hover:text-yellow-200 transition">
          explore <i class="fas fa-arrow-right ml-1"></i>
        </a>
      </div>

      <!-- category 4 -->
      <div class="category-card rounded-2xl p-6 text-center group hover:scale-[1.02] transition">
        <div class="category-icon w-20 h-20 rounded-2xl flex items-center justify-center text-3xl text-yellow-400 mx-auto mb-4 border border-yellow-400/10">
          <i class="fas fa-globe"></i>
        </div>
        <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Culture</h3>
        <p class="text-gray-400 text-sm mt-1">63 stories</p>
        <div class="mt-4 flex justify-center gap-1 text-xs text-gray-500">
          <span class="bg-white/5 px-3 py-1 rounded-full">Society</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Trends</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Identity</span>
        </div>
        <a href="#" class="inline-block mt-5 text-yellow-400 text-sm font-medium hover:text-yellow-200 transition">
          explore <i class="fas fa-arrow-right ml-1"></i>
        </a>
      </div>

      <!-- category 5 -->
      <div class="category-card rounded-2xl p-6 text-center group hover:scale-[1.02] transition">
        <div class="category-icon w-20 h-20 rounded-2xl flex items-center justify-center text-3xl text-yellow-400 mx-auto mb-4 border border-yellow-400/10">
          <i class="fas fa-brain"></i>
        </div>
        <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Science</h3>
        <p class="text-gray-400 text-sm mt-1">51 stories</p>
        <div class="mt-4 flex justify-center gap-1 text-xs text-gray-500">
          <span class="bg-white/5 px-3 py-1 rounded-full">Physics</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Bio</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Space</span>
        </div>
        <a href="#" class="inline-block mt-5 text-yellow-400 text-sm font-medium hover:text-yellow-200 transition">
          explore <i class="fas fa-arrow-right ml-1"></i>
        </a>
      </div>

      <!-- category 6 -->
      <div class="category-card rounded-2xl p-6 text-center group hover:scale-[1.02] transition">
        <div class="category-icon w-20 h-20 rounded-2xl flex items-center justify-center text-3xl text-yellow-400 mx-auto mb-4 border border-yellow-400/10">
          <i class="fas fa-heart"></i>
        </div>
        <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Wellness</h3>
        <p class="text-gray-400 text-sm mt-1">42 stories</p>
        <div class="mt-4 flex justify-center gap-1 text-xs text-gray-500">
          <span class="bg-white/5 px-3 py-1 rounded-full">Mind</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Body</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Balance</span>
        </div>
        <a href="#" class="inline-block mt-5 text-yellow-400 text-sm font-medium hover:text-yellow-200 transition">
          explore <i class="fas fa-arrow-right ml-1"></i>
        </a>
      </div>

      <!-- category 7 -->
      <div class="category-card rounded-2xl p-6 text-center group hover:scale-[1.02] transition">
        <div class="category-icon w-20 h-20 rounded-2xl flex items-center justify-center text-3xl text-yellow-400 mx-auto mb-4 border border-yellow-400/10">
          <i class="fas fa-rocket"></i>
        </div>
        <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Future</h3>
        <p class="text-gray-400 text-sm mt-1">38 stories</p>
        <div class="mt-4 flex justify-center gap-1 text-xs text-gray-500">
          <span class="bg-white/5 px-3 py-1 rounded-full">AI</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Metaverse</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Innovation</span>
        </div>
        <a href="#" class="inline-block mt-5 text-yellow-400 text-sm font-medium hover:text-yellow-200 transition">
          explore <i class="fas fa-arrow-right ml-1"></i>
        </a>
      </div>

      <!-- category 8 -->
      <div class="category-card rounded-2xl p-6 text-center group hover:scale-[1.02] transition">
        <div class="category-icon w-20 h-20 rounded-2xl flex items-center justify-center text-3xl text-yellow-400 mx-auto mb-4 border border-yellow-400/10">
          <i class="fas fa-film"></i>
        </div>
        <h3 class="text-xl font-bold text-white group-hover:text-yellow-300 transition">Entertainment</h3>
        <p class="text-gray-400 text-sm mt-1">29 stories</p>
        <div class="mt-4 flex justify-center gap-1 text-xs text-gray-500">
          <span class="bg-white/5 px-3 py-1 rounded-full">Movies</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Games</span>
          <span class="bg-white/5 px-3 py-1 rounded-full">Music</span>
        </div>
        <a href="#" class="inline-block mt-5 text-yellow-400 text-sm font-medium hover:text-yellow-200 transition">
          explore <i class="fas fa-arrow-right ml-1"></i>
        </a>
      </div>
    </div>

    <!-- extra: featured category highlight -->
    <div class="mt-16 p-8 rounded-3xl bg-gradient-to-br from-yellow-400/5 to-purple-600/5 border border-yellow-400/10 backdrop-blur-sm">
      <div class="flex flex-col md:flex-row items-center justify-between gap-6">
        <div class="flex items-center gap-4">
          <div class="text-5xl text-yellow-400"><i class="fas fa-crown"></i></div>
          <div>
            <h3 class="text-2xl font-bold text-white">🔥 <span class="glow-text">featured</span> category</h3>
            <p class="text-gray-300">Technology · 128 insane stories waiting for you</p>
          </div>
        </div>
        <a href="#" class="bg-yellow-400 text-black px-8 py-3 rounded-full font-bold hover:bg-yellow-300 transition shadow-xl shadow-yellow-400/20 flex items-center gap-2">
          <i class="fas fa-bolt"></i> dive in
        </a>
      </div>
    </div>
  </section>

  <!-- Stunning CTA section -->
  <section class="max-w-7xl mx-auto px-6 pb-20">
    <div class="bg-gradient-to-br from-yellow-400/10 to-purple-600/10 rounded-3xl p-8 md:p-12 border border-yellow-400/10 backdrop-blur-sm">
      <div class="flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
          <h3 class="text-3xl md:text-4xl font-black text-white"><span class="glow-text">suggest</span> a category</h3>
          <p class="text-gray-300 max-w-lg mt-2">Have an insane topic in mind? We'd love to hear about it.</p>
        </div>
        <div class="flex w-full md:w-auto gap-3">
          <a href="#" class="bg-yellow-400 text-black px-8 py-3 rounded-full font-bold hover:bg-yellow-300 transition shadow-xl shadow-yellow-400/20 flex items-center gap-2">
            <i class="fas fa-plus-circle"></i> propose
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