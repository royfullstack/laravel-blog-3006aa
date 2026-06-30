 @include('backend.components.sidebar')
  <!-- ========== MAIN CONTENT ========== -->
  <main class="ml-[72px] md:ml-[240px] min-h-screen bg-[#0b0a0f]">

    <!-- top nav -->
    <nav class="glass-nav sticky top-0 z-40 px-6 py-4 flex items-center justify-between border-b border-white/5">
      <div class="flex items-center gap-4">
        <h2 class="text-xl font-bold hidden md:flex items-center gap-2"><i class="fas fa-pen-fancy text-yellow-400"></i> <span class="glow-text">Posts</span> <span class="text-gray-400 text-sm font-normal ml-1">/ manage</span></h2>
        <div class="relative hidden md:block">
          <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm"></i>
          <input type="text" placeholder="Search posts..." class="bg-black/40 border border-white/10 rounded-full py-2 pl-10 pr-5 text-sm w-64 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-yellow-400/40">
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

    <!-- ====== POSTS PAGE ====== -->
    <div class="p-6 md:p-8 space-y-8">

      <!-- stats row -->
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="stat-card rounded-2xl p-6 glow-card">
          <div class="flex items-center justify-between">
            <div><p class="text-gray-400 text-sm font-medium">Total Posts</p><h3 class="text-3xl font-black text-white mt-1">142</h3></div>
            <div class="w-12 h-12 rounded-full bg-yellow-400/10 flex items-center justify-center text-yellow-400 text-xl"><i class="fas fa-newspaper"></i></div>
          </div>
          <div class="flex items-center gap-2 mt-3 text-xs text-green-400"><i class="fas fa-arrow-up"></i> +12% this month</div>
        </div>
        <div class="stat-card rounded-2xl p-6 glow-card">
          <div class="flex items-center justify-between">
            <div><p class="text-gray-400 text-sm font-medium">Published</p><h3 class="text-3xl font-black text-white mt-1">98</h3></div>
            <div class="w-12 h-12 rounded-full bg-green-400/10 flex items-center justify-center text-green-400 text-xl"><i class="fas fa-check-circle"></i></div>
          </div>
          <div class="flex items-center gap-2 mt-3 text-xs text-green-400"><i class="fas fa-arrow-up"></i> +5 this week</div>
        </div>
        <div class="stat-card rounded-2xl p-6 glow-card">
          <div class="flex items-center justify-between">
            <div><p class="text-gray-400 text-sm font-medium">Drafts</p><h3 class="text-3xl font-black text-white mt-1">23</h3></div>
            <div class="w-12 h-12 rounded-full bg-yellow-400/10 flex items-center justify-center text-yellow-400 text-xl"><i class="fas fa-pencil"></i></div>
          </div>
          <div class="flex items-center gap-2 mt-3 text-xs text-yellow-400"><i class="fas fa-minus"></i> 3 in review</div>
        </div>
        <div class="stat-card rounded-2xl p-6 glow-card">
          <div class="flex items-center justify-between">
            <div><p class="text-gray-400 text-sm font-medium">Scheduled</p><h3 class="text-3xl font-black text-white mt-1">21</h3></div>
            <div class="w-12 h-12 rounded-full bg-blue-400/10 flex items-center justify-center text-blue-400 text-xl"><i class="fas fa-clock"></i></div>
          </div>
          <div class="flex items-center gap-2 mt-3 text-xs text-blue-400"><i class="fas fa-arrow-up"></i> next: Dec 15</div>
        </div>
      </div>

      <!-- action bar + new post button -->
      <div class="flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-3">
          <select class="bg-[#0b0a0f] border border-white/10 rounded-xl px-4 py-2.5 text-sm text-gray-300 focus:border-yellow-400/60">
            <option>All status</option>
            <option>Published</option>
            <option>Draft</option>
            <option>Scheduled</option>
          </select>
          <select class="bg-[#0b0a0f] border border-white/10 rounded-xl px-4 py-2.5 text-sm text-gray-300 focus:border-yellow-400/60">
            <option>All categories</option>
            <option>Technology</option>
            <option>Design</option>
            <option>Creativity</option>
          </select>
          <button class="border border-white/10 rounded-xl px-5 py-2.5 text-sm text-gray-300 hover:bg-white/5 transition flex items-center gap-2"><i class="fas fa-filter"></i> Filter</button>
        </div>
        <a href="#" class="bg-yellow-400 text-black px-6 py-2.5 rounded-xl font-bold hover:bg-yellow-300 transition shadow-xl shadow-yellow-400/20 flex items-center gap-2 text-sm">
          <i class="fas fa-plus-circle"></i> New post
        </a>
      </div>

      <!-- posts table -->
      <div class="glow-card rounded-2xl p-6 bg-[#100e18] border border-white/5">
        <div class="flex items-center justify-between mb-5">
          <h4 class="text-lg font-bold text-white"><i class="fas fa-list-ul text-yellow-400 mr-2"></i>All posts</h4>
          <span class="text-xs text-gray-500">142 total</span>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full text-sm">
            <thead class="text-gray-500 border-b border-white/5">
              <tr class="text-left">
                <th class="pb-3 font-medium"><input type="checkbox" class="accent-yellow-400"></th>
                <th class="pb-3 font-medium">Title</th>
                <th class="pb-3 font-medium hidden md:table-cell">Category</th>
                <th class="pb-3 font-medium hidden md:table-cell">Status</th>
                <th class="pb-3 font-medium hidden lg:table-cell">Date</th>
                <th class="pb-3 font-medium text-right">Actions</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-white/5">
              <tr class="table-row">
                <td class="py-3"><input type="checkbox" class="accent-yellow-400"></td>
                <td class="py-3 font-medium text-white">The future of AI is insane</td>
                <td class="py-3 hidden md:table-cell text-gray-400">Technology</td>
                <td class="py-3 hidden md:table-cell"><span class="bg-green-400/20 text-green-300 px-3 py-1 rounded-full text-[11px] font-semibold">published</span></td>
                <td class="py-3 hidden lg:table-cell text-gray-400">2 hours ago</td>
                <td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td>
              </tr>
              <tr class="table-row">
                <td class="py-3"><input type="checkbox" class="accent-yellow-400"></td>
                <td class="py-3 font-medium text-white">Stunning UI with Tailwind</td>
                <td class="py-3 hidden md:table-cell text-gray-400">Design</td>
                <td class="py-3 hidden md:table-cell"><span class="bg-yellow-400/20 text-yellow-300 px-3 py-1 rounded-full text-[11px] font-semibold">draft</span></td>
                <td class="py-3 hidden lg:table-cell text-gray-400">Yesterday</td>
                <td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td>
              </tr>
              <tr class="table-row">
                <td class="py-3"><input type="checkbox" class="accent-yellow-400"></td>
                <td class="py-3 font-medium text-white">Break the grid: insane layouts</td>
                <td class="py-3 hidden md:table-cell text-gray-400">Creativity</td>
                <td class="py-3 hidden md:table-cell"><span class="bg-blue-400/20 text-blue-300 px-3 py-1 rounded-full text-[11px] font-semibold">scheduled</span></td>
                <td class="py-3 hidden lg:table-cell text-gray-400">Dec 12, 2026</td>
                <td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td>
              </tr>
              <tr class="table-row">
                <td class="py-3"><input type="checkbox" class="accent-yellow-400"></td>
                <td class="py-3 font-medium text-white">Tailwind pro tips</td>
                <td class="py-3 hidden md:table-cell text-gray-400">Technology</td>
                <td class="py-3 hidden md:table-cell"><span class="bg-green-400/20 text-green-300 px-3 py-1 rounded-full text-[11px] font-semibold">published</span></td>
                <td class="py-3 hidden lg:table-cell text-gray-400">Dec 10, 2026</td>
                <td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td>
              </tr>
              <tr class="table-row">
                <td class="py-3"><input type="checkbox" class="accent-yellow-400"></td>
                <td class="py-3 font-medium text-white">Design system for the future</td>
                <td class="py-3 hidden md:table-cell text-gray-400">Design</td>
                <td class="py-3 hidden md:table-cell"><span class="bg-yellow-400/20 text-yellow-300 px-3 py-1 rounded-full text-[11px] font-semibold">draft</span></td>
                <td class="py-3 hidden lg:table-cell text-gray-400">Dec 8, 2026</td>
                <td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td>
              </tr>
            </tbody>
          </table>
        </div>
        <!-- pagination -->
        <div class="flex items-center justify-between mt-5 pt-4 border-t border-white/5 text-sm">
          <span class="text-gray-500">Showing 1–5 of 142 posts</span>
          <div class="flex gap-2">
            <button class="px-3 py-1 rounded-lg border border-white/10 text-gray-400 hover:bg-white/5 transition">Previous</button>
            <button class="px-3 py-1 rounded-lg bg-yellow-400/20 text-yellow-400 border border-yellow-400/20">1</button>
            <button class="px-3 py-1 rounded-lg border border-white/10 text-gray-400 hover:bg-white/5 transition">2</button>
            <button class="px-3 py-1 rounded-lg border border-white/10 text-gray-400 hover:bg-white/5 transition">3</button>
            <button class="px-3 py-1 rounded-lg border border-white/10 text-gray-400 hover:bg-white/5 transition">Next</button>
          </div>
        </div>
      </div>

      <!-- quick create post form (inline) -->
      <div class="glow-card rounded-3xl p-6 md:p-8 bg-[#100e18] border border-white/5">
        <div class="flex items-center gap-3 mb-6">
          <div class="w-10 h-10 rounded-full bg-yellow-400/10 flex items-center justify-center text-yellow-400"><i class="fas fa-pen-fancy text-xl"></i></div>
          <div>
            <h3 class="text-2xl font-bold text-white">Quick post</h3>
            <p class="text-gray-400 text-sm">Write a new post instantly.</p>
          </div>
        </div>
        <form class="space-y-5">
          <div>
            <input type="text" placeholder="Post title" class="w-full rounded-xl px-5 py-3.5 text-gray-200 placeholder-gray-500 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition">
          </div>
          <div>
            <textarea rows="3" placeholder="Write something insane..." class="w-full rounded-xl px-5 py-3.5 text-gray-200 placeholder-gray-500 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition resize-none"></textarea>
          </div>
          <div class="flex flex-wrap items-center gap-4">
            <select class="bg-[#0b0a0f] border border-white/10 rounded-xl px-4 py-3 text-sm text-gray-300 focus:border-yellow-400/60">
              <option>Select category</option>
              <option>Technology</option>
              <option>Design</option>
              <option>Creativity</option>
            </select>
            <select class="bg-[#0b0a0f] border border-white/10 rounded-xl px-4 py-3 text-sm text-gray-300 focus:border-yellow-400/60">
              <option>Status: Draft</option>
              <option>Publish</option>
              <option>Schedule</option>
            </select>
            <button type="submit" class="bg-yellow-400 text-black px-8 py-3 rounded-xl font-bold hover:bg-yellow-300 transition shadow-xl shadow-yellow-400/20 flex items-center gap-2">
              <i class="fas fa-paper-plane"></i> Publish
            </button>
          </div>
        </form>
      </div>

      <!-- footer -->
      <div class="border-t border-white/5 pt-6 flex flex-col md:flex-row justify-between text-xs text-gray-500">
        <span>© 2026 Blog·X — insane admin · posts</span>
        <span class="flex gap-4 mt-2 md:mt-0"><i class="fas fa-circle text-[6px] text-yellow-400/50 self-center"></i> all systems nominal</span>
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