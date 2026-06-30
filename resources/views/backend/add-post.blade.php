 @include('backend.components.sidebar')

  <!-- ========== MAIN CONTENT ========== -->
  <main class="ml-[72px] md:ml-[240px] min-h-screen bg-[#0b0a0f]">

    <!-- top nav -->
    <nav class="glass-nav sticky top-0 z-40 px-6 py-4 flex items-center justify-between border-b border-white/5">
      <div class="flex items-center gap-4">
        <h2 class="text-xl font-bold hidden md:flex items-center gap-2"><i class="fas fa-pen-fancy text-yellow-400"></i> <span class="glow-text">Add Post</span> <span class="text-gray-400 text-sm font-normal ml-1">/ new</span></h2>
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

    <!-- ====== ADD POST FORM ====== -->
    <div class="p-6 md:p-8 max-w-5xl mx-auto">
      <!-- breadcrumb -->
      <div class="flex items-center gap-2 text-sm text-gray-400 mb-6">
        <a href="#" class="hover:text-yellow-400"><i class="fas fa-home"></i></a>
        <i class="fas fa-chevron-right text-[10px]"></i>
        <a href="#" class="hover:text-yellow-400">Posts</a>
        <i class="fas fa-chevron-right text-[10px]"></i>
        <span class="text-yellow-400 font-medium">Add new</span>
      </div>

      <div class="glow-card rounded-3xl p-6 md:p-8 bg-[#100e18] border border-white/5">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-full bg-yellow-400/10 flex items-center justify-center text-yellow-400"><i class="fas fa-pen-fancy text-xl"></i></div>
          <div>
            <h3 class="text-2xl font-bold text-white">Create new post</h3>
            <p class="text-gray-400 text-sm">Write an insane story for the world.</p>
          </div>
        </div>

        <form class="space-y-6">
          <!-- title -->
          <div>
            <label class="block text-sm font-medium text-gray-300 mb-1.5">Post title <span class="text-yellow-400">*</span></label>
            <input type="text" placeholder="e.g. The future of AI is insane" class="w-full rounded-xl px-5 py-3.5 text-gray-200 placeholder-gray-500 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition">
          </div>

          <!-- slug + category (2 cols) -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
              <label class="block text-sm font-medium text-gray-300 mb-1.5">Slug <span class="text-gray-500 text-xs">(URL)</span></label>
              <div class="flex items-center gap-2">
                <span class="text-gray-500 text-sm bg-white/5 px-3 py-2 rounded-l-xl border border-white/10 border-r-0">blog-x.com/</span>
                <input type="text" placeholder="ai-future" class="w-full rounded-r-xl px-5 py-3.5 text-gray-200 placeholder-gray-500 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition">
              </div>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-300 mb-1.5">Category</label>
              <select class="w-full rounded-xl px-5 py-3.5 text-gray-200 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition appearance-none">
                <option value="">Select category</option>
                <option>Technology</option>
                <option>Design</option>
                <option>Creativity</option>
                <option>AI & ML</option>
                <option>Tailwind</option>
              </select>
            </div>
          </div>

          <!-- featured image upload -->
          <div>
            <label class="block text-sm font-medium text-gray-300 mb-1.5">Featured image</label>
            <div class="file-upload-area rounded-xl p-8 text-center cursor-pointer">
              <i class="fas fa-cloud-upload-alt text-4xl text-yellow-400/60 mb-3 block"></i>
              <p class="text-gray-400 text-sm">Drop an image here or <span class="text-yellow-400 font-medium">browse</span></p>
              <p class="text-gray-500 text-xs mt-1">PNG, JPG, WEBP up to 5MB</p>
              <input type="file" class="hidden" accept="image/*">
            </div>
          </div>

          <!-- content -->
          <div>
            <label class="block text-sm font-medium text-gray-300 mb-1.5">Content <span class="text-yellow-400">*</span></label>
            <textarea rows="8" placeholder="Write your insane content here..." class="w-full rounded-xl px-5 py-3.5 text-gray-200 placeholder-gray-500 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition resize-none"></textarea>
          </div>

          <!-- excerpt -->
          <div>
            <label class="block text-sm font-medium text-gray-300 mb-1.5">Excerpt <span class="text-gray-500 text-xs">(short summary)</span></label>
            <textarea rows="2" placeholder="A brief summary of your post..." class="w-full rounded-xl px-5 py-3.5 text-gray-200 placeholder-gray-500 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition resize-none"></textarea>
          </div>

          <!-- status, tags, date (3 cols) -->
          <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div>
              <label class="block text-sm font-medium text-gray-300 mb-1.5">Status</label>
              <select class="w-full rounded-xl px-5 py-3.5 text-gray-200 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition appearance-none">
                <option>Draft</option>
                <option>Publish</option>
                <option>Schedule</option>
              </select>
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-300 mb-1.5">Tags</label>
              <input type="text" placeholder="AI, future, tech" class="w-full rounded-xl px-5 py-3.5 text-gray-200 placeholder-gray-500 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition">
            </div>
            <div>
              <label class="block text-sm font-medium text-gray-300 mb-1.5">Publish date</label>
              <input type="datetime-local" value="2026-12-20T14:30" class="w-full rounded-xl px-5 py-3.5 text-gray-200 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition">
            </div>
          </div>

          <!-- author + allow comments -->
          <div class="flex flex-wrap items-center gap-6 pt-2">
            <div class="flex items-center gap-2">
              <span class="text-sm text-gray-300">Author:</span>
              <span class="text-sm font-medium text-white">Admin X</span>
              <img src="https://ui-avatars.com/api/?name=AD&background=facc15&color=000&size=24" class="w-6 h-6 rounded-full border border-yellow-400/30 ml-1" alt="admin">
            </div>
            <div class="flex items-center gap-2">
              <input type="checkbox" id="comments" checked class="accent-yellow-400 w-4 h-4">
              <label for="comments" class="text-sm text-gray-300">Allow comments</label>
            </div>
            <div class="flex items-center gap-2">
              <input type="checkbox" id="featured" class="accent-yellow-400 w-4 h-4">
              <label for="featured" class="text-sm text-gray-300">Feature this post</label>
            </div>
          </div>

          <!-- submit buttons -->
          <div class="flex flex-wrap items-center gap-4 pt-4 border-t border-white/5">
            <button type="submit" class="bg-yellow-400 text-black px-8 py-3.5 rounded-xl font-bold hover:bg-yellow-300 transition shadow-xl shadow-yellow-400/20 flex items-center gap-2">
              <i class="fas fa-paper-plane"></i> Publish post
            </button>
            <button type="submit" class="border border-white/10 px-8 py-3.5 rounded-xl font-medium text-gray-300 hover:bg-white/5 transition flex items-center gap-2">
              <i class="fas fa-save"></i> Save draft
            </button>
            <button type="reset" class="border border-white/10 px-8 py-3.5 rounded-xl font-medium text-gray-400 hover:bg-white/5 transition flex items-center gap-2">
              <i class="fas fa-undo-alt"></i> Reset
            </button>
            <a href="#" class="text-gray-400 hover:text-yellow-400 text-sm ml-auto"><i class="fas fa-arrow-left mr-1"></i> back to posts</a>
          </div>
        </form>
      </div>

      <!-- quick tips -->
      <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="glow-card rounded-2xl p-4 bg-[#100e18] border border-white/5 flex items-start gap-3">
          <div class="text-yellow-400 text-lg"><i class="fas fa-lightbulb"></i></div>
          <div><p class="text-sm font-medium text-white">Keep it insane</p><p class="text-xs text-gray-400">Bold ideas stand out.</p></div>
        </div>
        <div class="glow-card rounded-2xl p-4 bg-[#100e18] border border-white/5 flex items-start gap-3">
          <div class="text-yellow-400 text-lg"><i class="fas fa-image"></i></div>
          <div><p class="text-sm font-medium text-white">Add visuals</p><p class="text-xs text-gray-400">Images increase engagement.</p></div>
        </div>
        <div class="glow-card rounded-2xl p-4 bg-[#100e18] border border-white/5 flex items-start gap-3">
          <div class="text-yellow-400 text-lg"><i class="fas fa-tags"></i></div>
          <div><p class="text-sm font-medium text-white">Use tags</p><p class="text-xs text-gray-400">Help readers find your content.</p></div>
        </div>
      </div>

      <!-- footer -->
      <div class="border-t border-white/5 pt-6 pb-8 mt-8 flex flex-col md:flex-row justify-between text-xs text-gray-500">
        <span>© 2026 Blog·X — insane admin · add post</span>
        <span class="flex gap-4 mt-2 md:mt-0"><i class="fas fa-circle text-[6px] text-yellow-400/50 self-center"></i> ready to publish</span>
      </div>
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