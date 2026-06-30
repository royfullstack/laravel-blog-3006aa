 @include('backend.components.sidebar')

  <!-- ========== MAIN CONTENT ========== -->
  <main class="ml-[72px] md:ml-[240px] min-h-screen bg-[#0b0a0f]">

    <!-- top nav -->
    <nav class="glass-nav sticky top-0 z-40 px-6 py-4 flex items-center justify-between border-b border-white/5">
      <div class="flex items-center gap-4">
        <h2 class="text-xl font-bold hidden md:flex items-center gap-2"><i class="fas fa-tags text-yellow-400"></i> <span class="glow-text">Categories</span> <span class="text-gray-400 text-sm font-normal ml-1">/ add new</span></h2>
        <div class="relative hidden md:block">
          <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm"></i>
          <input type="text" placeholder="Search..." class="bg-black/40 border border-white/10 rounded-full py-2 pl-10 pr-5 text-sm w-64 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-yellow-400/40">
        </div>
      </div>
      <div class="flex items-center gap-4">
        <i class="far fa-bell text-xl text-gray-400 hover:text-yellow-400 transition cursor-pointer"></i>
        <i class="far fa-moon text-xl text-gray-400 hover:text-yellow-400 transition cursor-pointer"></i>
        <div class="h-6 w-px bg-white/10"></div>
        <span class="hidden md:inline-block text-sm text-gray-300">Welcome back, <span class="text-yellow-400 font-medium">Admin</span></span>
        <img src="https://ui-avatars.com/api/?name=AD&background=facc15&color=000&size=36" class="w-8 h-8 rounded-full border border-yellow-400/30 ml-1" alt="admin">
        <a href="#" class="md:hidden text-red-400/70 hover:text-red-400 text-xl"><i class="fas fa-sign-out-alt"></i></a>
      </div>
    </nav>

    <!-- ====== ADD CATEGORY FORM ====== -->
    <div class="p-6 md:p-8 max-w-4xl mx-auto">
      <!-- breadcrumb -->
      <div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="#" class="hover:text-yellow-400"><i class="fas fa-home"></i></a>
        <i class="fas fa-chevron-right text-[10px]"></i>
        <a href="#" class="hover:text-yellow-400">Categories</a>
        <i class="fas fa-chevron-right text-[10px]"></i>
        <span class="text-yellow-400 font-medium">Add new</span>
      </div>

      <div class="glow-card rounded-3xl p-6 md:p-8 bg-[#100e18] border border-white/5">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-full bg-yellow-400/10 flex items-center justify-center text-yellow-400"><i class="fas fa-plus-circle text-xl"></i></div>
          <div>
            <h3 class="text-2xl font-bold text-white">Create category</h3>
            <p class="text-gray-400 text-sm">Add a new category to organize your insane content.</p>
          </div>
        </div>

        <form class="space-y-6">
          <!-- category name -->
          <div>
            <label class="block text-sm font-medium text-gray-300 mb-1.5">Category name <span class="text-yellow-400">*</span></label>
            <input type="text" placeholder="e.g. Artificial Intelligence, UI/UX, Mad Science" class="w-full rounded-xl px-5 py-3.5 text-gray-200 placeholder-gray-500 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition">
          </div>

          <!-- slug -->
          <div>
            <label class="block text-sm font-medium text-gray-300 mb-1.5">Slug <span class="text-gray-500 text-xs">(URL friendly)</span></label>
            <div class="flex items-center gap-2">
              <span class="text-gray-500 text-sm bg-white/5 px-3 py-2 rounded-l-xl border border-white/10 border-r-0">blog-x.com/c/</span>
              <input type="text" placeholder="artificial-intelligence" class="w-full rounded-r-xl px-5 py-3.5 text-gray-200 placeholder-gray-500 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition">
            </div>
          </div>

          <!-- description -->
          <div>
            <label class="block text-sm font-medium text-gray-300 mb-1.5">Description</label>
            <textarea rows="4" placeholder="Tell what this category is about (optional)" class="w-full rounded-xl px-5 py-3.5 text-gray-200 placeholder-gray-500 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition resize-none"></textarea>
          </div>

          <!-- parent category & color (two cols) -->
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
              <label class="block text-sm font-medium text-gray-300 mb-1.5">Parent category</label>
              <select class="w-full rounded-xl px-5 py-3.5 text-gray-200 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition appearance-none">
                <option value="">— None (top level) —</option>
                <option>Technology</option>
                <option>Design</option>
                <option>Creativity</option>
                <option>AI & ML</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-300 mb-1.5">Accent color</label>
              <div class="flex items-center gap-3">
                <input type="color" value="#facc15" class="w-12 h-12 rounded-full border border-white/10 p-1 cursor-pointer bg-transparent">
                <span class="text-gray-400 text-sm">#facc15 (gold)</span>
              </div>
            </div>
          </div>

          <!-- status toggle -->
          <div class="flex items-center gap-4 pt-2">
            <div class="flex items-center gap-2">
              <input type="radio" id="active" name="status" checked class="accent-yellow-400 w-4 h-4">
              <label for="active" class="text-sm text-gray-300">Active</label>
            </div>
            <div class="flex items-center gap-2">
              <input type="radio" id="inactive" name="status" class="accent-yellow-400 w-4 h-4">
              <label for="inactive" class="text-sm text-gray-300">Inactive</label>
            </div>
          </div>

          <!-- submit buttons -->
          <div class="flex flex-wrap items-center gap-4 pt-4 border-t border-white/5">
            <button type="submit" class="bg-yellow-400 text-black px-8 py-3.5 rounded-xl font-bold hover:bg-yellow-300 transition shadow-xl shadow-yellow-400/20 flex items-center gap-2">
              <i class="fas fa-save"></i> Save category
            </button>
            <button type="reset" class="border border-white/10 px-8 py-3.5 rounded-xl font-medium text-gray-300 hover:bg-white/5 transition flex items-center gap-2">
              <i class="fas fa-undo-alt"></i> Reset
            </button>
            <a href="#" class="text-gray-400 hover:text-yellow-400 text-sm ml-auto"><i class="fas fa-arrow-left mr-1"></i> back to categories</a>
          </div>
        </form>
      </div>

      <!-- existing categories preview (mini) -->
      <div class="mt-10 glow-card rounded-2xl p-5 bg-[#100e18] border border-white/5">
        <div class="flex items-center justify-between mb-4">
          <h4 class="text-sm font-bold text-white"><i class="fas fa-list text-yellow-400 mr-2"></i>Existing categories</h4>
          <span class="text-xs text-gray-500">6 total</span>
        </div>
        <div class="flex flex-wrap gap-3">
          <span class="bg-yellow-400/10 text-yellow-300 px-4 py-2 rounded-full text-sm font-medium border border-yellow-400/20 flex items-center gap-2"><i class="fas fa-circle text-[8px] text-yellow-400"></i>Technology <span class="text-gray-400 text-xs">(24)</span></span>
          <span class="bg-white/5 text-gray-300 px-4 py-2 rounded-full text-sm font-medium border border-white/10 flex items-center gap-2"><i class="fas fa-circle text-[8px] text-purple-400"></i>Design <span class="text-gray-400 text-xs">(18)</span></span>
          <span class="bg-white/5 text-gray-300 px-4 py-2 rounded-full text-sm font-medium border border-white/10 flex items-center gap-2"><i class="fas fa-circle text-[8px] text-pink-400"></i>Creativity <span class="text-gray-400 text-xs">(12)</span></span>
          <span class="bg-white/5 text-gray-300 px-4 py-2 rounded-full text-sm font-medium border border-white/10 flex items-center gap-2"><i class="fas fa-circle text-[8px] text-blue-400"></i>AI <span class="text-gray-400 text-xs">(9)</span></span>
        </div>
      </div>
    </div>

    <!-- footer -->
    <div class="border-t border-white/5 pt-6 pb-8 px-6 md:px-8 flex flex-col md:flex-row justify-between text-xs text-gray-500">
      <span>© 2026 Blog·X — insane admin</span>
      <span class="flex gap-4 mt-2 md:mt-0"><i class="fas fa-circle text-[6px] text-yellow-400/50 self-center"></i> ready to publish</span>
    </div>
  </main>

  <!-- back-to-top -->
  <div class="fixed bottom-6 right-6 z-50 md:ml-[240px]">
    <a href="#" class="bg-yellow-400 text-black w-12 h-12 rounded-full flex items-center justify-center shadow-2xl shadow-yellow-400/20 hover:scale-110 transition">
      <i class="fas fa-arrow-up"></i>
    </a>
  </div>

</body>
</html>
```