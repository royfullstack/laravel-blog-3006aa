 @include('frontend.components.header')
  <!-- About Hero – insane & stunning -->
  <section class="hero-about pt-32 pb-16 px-6 relative overflow-hidden">
    <div class="absolute -top-20 -right-20 w-80 h-80 bg-yellow-400/10 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 bg-purple-500/10 rounded-full blur-3xl"></div>
    <div class="max-w-6xl mx-auto relative z-10">
      <div class="flex flex-col lg:flex-row items-center gap-10">
        <div class="lg:w-1/2 space-y-5">
          <div class="inline-flex items-center gap-2 bg-yellow-400/10 text-yellow-300 px-4 py-1.5 rounded-full text-sm font-semibold tracking-wide border border-yellow-400/20 backdrop-blur-sm">
            <i class="fas fa-users"></i> who we are
          </div>
          <h1 class="text-5xl md:text-7xl font-black leading-[1.1] tracking-tight">
            <span class="text-white">insane </span>
            <span class="glow-text">stories</span><br>
            <span class="text-white">start </span>
            <span class="bg-clip-text text-transparent bg-gradient-to-r from-yellow-200 to-orange-400">here</span>
          </h1>
          <p class="text-lg text-gray-300 max-w-lg leading-relaxed">
            We're a collective of writers, designers, and dreamers who believe every story 
            deserves to be told with madness and beauty.
          </p>
          <div class="flex flex-wrap gap-4 pt-2">
            <a href="#" class="bg-yellow-400 text-black px-8 py-4 rounded-full font-bold text-lg shadow-2xl shadow-yellow-400/30 hover:scale-105 transition flex items-center gap-2">
              <i class="fas fa-hand-peace"></i> meet the team
            </a>
            <a href="#" class="border border-white/20 px-8 py-4 rounded-full font-medium hover:bg-white/5 transition backdrop-blur-sm flex items-center gap-2">
              <i class="fas fa-envelope"></i> contact
            </a>
          </div>
        </div>
        <div class="lg:w-1/2 flex justify-center">
          <div class="relative w-64 h-64 md:w-80 md:h-80 rounded-full bg-gradient-to-br from-yellow-400/20 to-purple-500/20 p-1 rotate-6 hover:rotate-0 transition duration-700">
            <div class="w-full h-full rounded-full bg-[#0b0a0f] flex items-center justify-center text-6xl md:text-7xl border border-yellow-400/20 shadow-2xl">
              <i class="fas fa-quote-right text-yellow-400"></i>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats – insane numbers -->
  <section class="max-w-7xl mx-auto px-6 py-8">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      <div class="stats-card rounded-2xl p-6 text-center">
        <div class="text-4xl font-black glow-text">128+</div>
        <div class="text-gray-400 text-sm mt-1">stories published</div>
      </div>
      <div class="stats-card rounded-2xl p-6 text-center">
        <div class="text-4xl font-black glow-text">47</div>
        <div class="text-gray-400 text-sm mt-1">writers</div>
      </div>
      <div class="stats-card rounded-2xl p-6 text-center">
        <div class="text-4xl font-black glow-text">12k</div>
        <div class="text-gray-400 text-sm mt-1">readers</div>
      </div>
      <div class="stats-card rounded-2xl p-6 text-center">
        <div class="text-4xl font-black glow-text">∞</div>
        <div class="text-gray-400 text-sm mt-1">insane ideas</div>
      </div>
    </div>
  </section>

  <!-- About content – story + mission -->
  <section class="max-w-7xl mx-auto px-6 py-16">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
      <div class="space-y-6">
        <span class="text-yellow-400 text-sm font-semibold tracking-wider"><i class="fas fa-book-open mr-2"></i> our story</span>
        <h2 class="text-4xl md:text-5xl font-black leading-tight">
          <span class="text-white">born from</span><br>
          <span class="glow-text">creative chaos</span>
        </h2>
        <p class="text-gray-300 leading-relaxed">
          Blog·X started as a tiny newsletter between friends. Today, it's a 
          sanctuary for the bold, the curious, and the insane. We publish 
          stories that challenge, inspire, and transform.
        </p>
        <p class="text-gray-400 leading-relaxed">
          Our mission is simple: to make the web more beautiful, one insane 
          story at a time. We believe in the power of words, the magic of 
          design, and the beauty of a well-crafted sentence.
        </p>
        <div class="flex items-center gap-4 pt-2">
          <div class="flex -space-x-2">
            <img src="https://ui-avatars.com/api/?name=JD&background=facc15&color=000&size=36" class="w-10 h-10 rounded-full border-2 border-[#0b0a0f]" alt="">
            <img src="https://ui-avatars.com/api/?name=SM&background=facc15&color=000&size=36" class="w-10 h-10 rounded-full border-2 border-[#0b0a0f]" alt="">
            <img src="https://ui-avatars.com/api/?name=AL&background=facc15&color=000&size=36" class="w-10 h-10 rounded-full border-2 border-[#0b0a0f]" alt="">
            <span class="w-10 h-10 rounded-full bg-yellow-400/10 border-2 border-[#0b0a0f] flex items-center justify-center text-xs font-bold text-yellow-400">+44</span>
          </div>
          <span class="text-gray-400 text-sm">join our team</span>
        </div>
      </div>
      <div class="grid grid-cols-2 gap-4">
        <div class="about-card rounded-2xl p-6 text-center">
          <div class="text-3xl text-yellow-400 mb-3"><i class="fas fa-pen-fancy"></i></div>
          <h4 class="font-bold text-white">Editorial</h4>
          <p class="text-gray-400 text-xs mt-1">Expertly crafted stories</p>
        </div>
        <div class="about-card rounded-2xl p-6 text-center">
          <div class="text-3xl text-yellow-400 mb-3"><i class="fas fa-palette"></i></div>
          <h4 class="font-bold text-white">Design</h4>
          <p class="text-gray-400 text-xs mt-1">Stunning visuals</p>
        </div>
        <div class="about-card rounded-2xl p-6 text-center">
          <div class="text-3xl text-yellow-400 mb-3"><i class="fas fa-code"></i></div>
          <h4 class="font-bold text-white">Code</h4>
          <p class="text-gray-400 text-xs mt-1">Future-ready tech</p>
        </div>
        <div class="about-card rounded-2xl p-6 text-center">
          <div class="text-3xl text-yellow-400 mb-3"><i class="fas fa-heart"></i></div>
          <h4 class="font-bold text-white">Community</h4>
          <p class="text-gray-400 text-xs mt-1">Readers & writers</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Values – insane principles -->
  <section class="max-w-7xl mx-auto px-6 pb-16">
    <div class="text-center mb-12">
      <span class="text-yellow-400 text-sm font-semibold tracking-wider"><i class="fas fa-star mr-2"></i> our values</span>
      <h2 class="text-4xl md:text-5xl font-black mt-2">
        <span class="text-white">what drives </span>
        <span class="glow-text">us</span>
      </h2>
    </div>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
      <div class="glow-card rounded-2xl p-8 text-center">
        <div class="text-4xl text-yellow-400 mb-4"><i class="fas fa-brain"></i></div>
        <h3 class="text-xl font-bold text-white">Curiosity</h3>
        <p class="text-gray-400 text-sm mt-2">We ask questions, challenge norms, and explore the unknown.</p>
      </div>
      <div class="glow-card rounded-2xl p-8 text-center">
        <div class="text-4xl text-yellow-400 mb-4"><i class="fas fa-gem"></i></div>
        <h3 class="text-xl font-bold text-white">Excellence</h3>
        <p class="text-gray-400 text-sm mt-2">We craft every story, pixel, and line of code with obsession.</p>
      </div>
      <div class="glow-card rounded-2xl p-8 text-center">
        <div class="text-4xl text-yellow-400 mb-4"><i class="fas fa-hand-holding-heart"></i></div>
        <h3 class="text-xl font-bold text-white">Community</h3>
        <p class="text-gray-400 text-sm mt-2">We believe in the power of shared stories and collective growth.</p>
      </div>
    </div>
  </section>

  <!-- Team / contributors – insane faces -->
  <section class="max-w-7xl mx-auto px-6 pb-16">
    <div class="flex items-center justify-between mb-10">
      <h2 class="text-3xl md:text-4xl font-black tracking-tight">
        <span class="text-white">🧠 </span>
        <span class="glow-text">core</span>
        <span class="text-white"> team</span>
      </h2>
      <a href="#" class="text-yellow-400 hover:text-yellow-300 text-sm font-medium">view all <i class="fas fa-arrow-right ml-1"></i></a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
      <div class="about-card rounded-2xl p-6 text-center">
        <img src="https://ui-avatars.com/api/?name=AR&background=facc15&color=000&size=80&bold=true" class="w-20 h-20 rounded-full mx-auto mb-3 border-2 border-yellow-400/30" alt="">
        <h4 class="font-bold text-white">A. Rivera</h4>
        <p class="text-gray-400 text-xs">Editor-in-Chief</p>
      </div>
      <div class="about-card rounded-2xl p-6 text-center">
        <img src="https://ui-avatars.com/api/?name=MK&background=facc15&color=000&size=80&bold=true" class="w-20 h-20 rounded-full mx-auto mb-3 border-2 border-yellow-400/30" alt="">
        <h4 class="font-bold text-white">M. Kael</h4>
        <p class="text-gray-400 text-xs">Design Lead</p>
      </div>
      <div class="about-card rounded-2xl p-6 text-center">
        <img src="https://ui-avatars.com/api/?name=JW&background=facc15&color=000&size=80&bold=true" class="w-20 h-20 rounded-full mx-auto mb-3 border-2 border-yellow-400/30" alt="">
        <h4 class="font-bold text-white">J. Wu</h4>
        <p class="text-gray-400 text-xs">Tech Director</p>
      </div>
      <div class="about-card rounded-2xl p-6 text-center">
        <img src="https://ui-avatars.com/api/?name=CL&background=facc15&color=000&size=80&bold=true" class="w-20 h-20 rounded-full mx-auto mb-3 border-2 border-yellow-400/30" alt="">
        <h4 class="font-bold text-white">C. Lee</h4>
        <p class="text-gray-400 text-xs">Community Lead</p>
      </div>
    </div>
  </section>

  <!-- Call to action – join us -->
  <section class="max-w-7xl mx-auto px-6 pb-20">
    <div class="bg-gradient-to-br from-yellow-400/10 to-purple-600/10 rounded-3xl p-8 md:p-12 border border-yellow-400/10 backdrop-blur-sm">
      <div class="flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
          <h3 class="text-3xl md:text-4xl font-black text-white">become part of <span class="glow-text">the story</span></h3>
          <p class="text-gray-300 max-w-lg mt-2">Write with us, design with us, create with us. Join our insane community.</p>
        </div>
        <div class="flex w-full md:w-auto gap-3">
          <a href="#" class="bg-yellow-400 text-black px-8 py-3 rounded-full font-bold hover:bg-yellow-300 transition shadow-xl shadow-yellow-400/20 flex items-center gap-2">
            <i class="fas fa-pen-fancy"></i> contribute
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