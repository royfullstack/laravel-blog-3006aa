@include('backend.components.sidebar')

  <!-- ========== MAIN CONTENT ========== -->
  <main class="ml-[72px] md:ml-[240px] min-h-screen bg-[#0b0a0f]">

    <!-- top nav -->
    <nav class="glass-nav sticky top-0 z-40 px-6 py-4 flex items-center justify-between border-b border-white/5">
      <div class="flex items-center gap-4">
        <h2 class="text-xl font-bold hidden md:block"><span class="glow-text">●</span> Dashboard</h2>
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
        <!-- mobile logout icon -->
        <a href="#" class="md:hidden text-red-400/70 hover:text-red-400 text-xl"><i class="fas fa-sign-out-alt"></i></a>
      </div>
    </nav>

    <!-- ====== DASHBOARD PANEL ====== -->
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
            <div><p class="text-gray-400 text-sm font-medium">Subscribers</p><h3 class="text-3xl font-black text-white mt-1">3.2k</h3></div>
            <div class="w-12 h-12 rounded-full bg-yellow-400/10 flex items-center justify-center text-yellow-400 text-xl"><i class="fas fa-users"></i></div>
          </div>
          <div class="flex items-center gap-2 mt-3 text-xs text-green-400"><i class="fas fa-arrow-up"></i> +8% this week</div>
        </div>
        <div class="stat-card rounded-2xl p-6 glow-card">
          <div class="flex items-center justify-between">
            <div><p class="text-gray-400 text-sm font-medium">Comments</p><h3 class="text-3xl font-black text-white mt-1">847</h3></div>
            <div class="w-12 h-12 rounded-full bg-yellow-400/10 flex items-center justify-center text-yellow-400 text-xl"><i class="fas fa-comment-dots"></i></div>
          </div>
          <div class="flex items-center gap-2 mt-3 text-xs text-yellow-400"><i class="fas fa-minus"></i> stable</div>
        </div>
        <div class="stat-card rounded-2xl p-6 glow-card">
          <div class="flex items-center justify-between">
            <div><p class="text-gray-400 text-sm font-medium">Page Views</p><h3 class="text-3xl font-black text-white mt-1">18.4k</h3></div>
            <div class="w-12 h-12 rounded-full bg-yellow-400/10 flex items-center justify-center text-yellow-400 text-xl"><i class="fas fa-eye"></i></div>
          </div>
          <div class="flex items-center gap-2 mt-3 text-xs text-green-400"><i class="fas fa-arrow-up"></i> +23% </div>
        </div>
      </div>

      <!-- recent posts + activity -->
      <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- left: recent posts table -->
        <div class="xl:col-span-2 glow-card rounded-2xl p-6 bg-[#100e18] border border-white/5">
          <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-white"><i class="fas fa-list-ul text-yellow-400 mr-2"></i>Recent posts</h4>
            <a href="#" class="text-yellow-400 text-sm font-medium hover:underline">View all <i class="fas fa-arrow-right ml-1"></i></a>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-sm">
              <thead class="text-gray-500 border-b border-white/5">
                <tr class="text-left"><th class="pb-3 font-medium">Title</th><th class="pb-3 font-medium hidden md:table-cell">Status</th><th class="pb-3 font-medium hidden lg:table-cell">Date</th><th class="pb-3 font-medium text-right">Actions</th></tr>
              </thead>
              <tbody class="divide-y divide-white/5">
                <tr class="table-row"><td class="py-3 font-medium text-white">The future of AI is insane</td><td class="py-3 hidden md:table-cell"><span class="bg-green-400/20 text-green-300 px-3 py-1 rounded-full text-[11px] font-semibold">published</span></td><td class="py-3 hidden lg:table-cell text-gray-400">2 hours ago</td><td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td></tr>
                <tr class="table-row"><td class="py-3 font-medium text-white">Stunning UI with Tailwind</td><td class="py-3 hidden md:table-cell"><span class="bg-yellow-400/20 text-yellow-300 px-3 py-1 rounded-full text-[11px] font-semibold">draft</span></td><td class="py-3 hidden lg:table-cell text-gray-400">Yesterday</td><td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td></tr>
                <tr class="table-row"><td class="py-3 font-medium text-white">Break the grid: insane layouts</td><td class="py-3 hidden md:table-cell"><span class="bg-blue-400/20 text-blue-300 px-3 py-1 rounded-full text-[11px] font-semibold">scheduled</span></td><td class="py-3 hidden lg:table-cell text-gray-400">Dec 12, 2026</td><td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td></tr>
                <tr class="table-row"><td class="py-3 font-medium text-white">Tailwind pro tips</td><td class="py-3 hidden md:table-cell"><span class="bg-green-400/20 text-green-300 px-3 py-1 rounded-full text-[11px] font-semibold">published</span></td><td class="py-3 hidden lg:table-cell text-gray-400">Dec 10, 2026</td><td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td></tr>
              </tbody>
            </table>
          </div>
        </div>

        <!-- right: quick activity + new post -->
        <div class="space-y-6">
          <div class="glow-card rounded-2xl p-6 bg-[#100e18] border border-white/5">
            <h4 class="text-lg font-bold text-white mb-4"><i class="fas fa-bolt text-yellow-400 mr-2"></i>Insane activity</h4>
            <div class="space-y-4">
              <div class="flex items-start gap-3 text-sm"><div class="w-8 h-8 rounded-full bg-yellow-400/10 flex items-center justify-center text-yellow-400"><i class="fas fa-plus"></i></div><div><span class="text-gray-200">New post</span> <span class="text-gray-400">“AI future”</span> <span class="text-gray-500 text-xs block">2 min ago</span></div></div>
              <div class="flex items-start gap-3 text-sm"><div class="w-8 h-8 rounded-full bg-purple-400/10 flex items-center justify-center text-purple-400"><i class="fas fa-user-plus"></i></div><div><span class="text-gray-200">New subscriber</span> <span class="text-gray-400">@johndoe</span> <span class="text-gray-500 text-xs block">1 hour ago</span></div></div>
              <div class="flex items-start gap-3 text-sm"><div class="w-8 h-8 rounded-full bg-green-400/10 flex items-center justify-center text-green-400"><i class="fas fa-comment"></i></div><div><span class="text-gray-200">Comment on</span> <span class="text-gray-400">“Tailwind pro”</span> <span class="text-gray-500 text-xs block">3 hours ago</span></div></div>
            </div>
          </div>
          <div class="glow-card rounded-2xl p-6 bg-gradient-to-br from-yellow-400/5 to-purple-500/5 border border-yellow-400/10">
            <h4 class="text-md font-bold text-white"><i class="fas fa-pen-fancy text-yellow-400 mr-2"></i>Create new post</h4>
            <p class="text-gray-400 text-sm mt-1">Share an insane story with the world.</p>
            <button class="mt-4 w-full bg-yellow-400 text-black font-bold py-3 rounded-xl hover:bg-yellow-300 transition shadow-xl shadow-yellow-400/10 flex items-center justify-center gap-2"><i class="fas fa-plus-circle"></i> New post</button>
          </div>
        </div>
      </div>

      <!-- bottom: categories + AI widget -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="glow-card rounded-2xl p-6 bg-[#100e18] border border-white/5">
          <h4 class="text-lg font-bold text-white mb-4"><i class="fas fa-tags text-yellow-400 mr-2"></i>Top categories</h4>
          <div class="flex flex-wrap gap-3">
            <span class="bg-yellow-400/10 text-yellow-300 px-4 py-2 rounded-full text-sm font-medium border border-yellow-400/20">Technology (24)</span>
            <span class="bg-white/5 text-gray-300 px-4 py-2 rounded-full text-sm font-medium border border-white/10">Design (18)</span>
            <span class="bg-white/5 text-gray-300 px-4 py-2 rounded-full text-sm font-medium border border-white/10">Creativity (12)</span>
            <span class="bg-white/5 text-gray-300 px-4 py-2 rounded-full text-sm font-medium border border-white/10">AI (9)</span>
            <span class="bg-white/5 text-gray-300 px-4 py-2 rounded-full text-sm font-medium border border-white/10">Tailwind (7)</span>
          </div>
        </div>
        <div class="glow-card rounded-2xl p-6 bg-[#100e18] border border-white/5 flex items-center justify-between flex-wrap">
          <div><h4 class="text-lg font-bold text-white"><i class="fas fa-robot text-yellow-400 mr-2"></i>Insane AI</h4><p class="text-gray-400 text-sm">Generate stunning content with AI.</p></div>
          <button class="bg-yellow-400/10 text-yellow-300 border border-yellow-400/20 px-5 py-2 rounded-full text-sm font-medium hover:bg-yellow-400/20 transition">Try now <i class="fas fa-arrow-right ml-1"></i></button>
        </div>
      </div>

      <!-- comment moderation preview -->
      <div class="glow-card rounded-2xl p-6 bg-[#100e18] border border-white/5">
        <div class="flex items-center justify-between mb-4">
          <h4 class="text-lg font-bold text-white"><i class="fas fa-comment-dots text-yellow-400 mr-2"></i>Pending comments</h4>
          <a href="#" class="text-yellow-400 text-sm font-medium">moderate all</a>
        </div>
        <div class="flex flex-col gap-3">
          <div class="flex items-center justify-between border-b border-white/5 pb-3">
            <div><span class="font-medium text-white">@maria_dev</span> <span class="text-gray-400 text-sm">on “AI future”</span></div>
            <div class="flex gap-3"><i class="fas fa-check-circle text-green-400 cursor-pointer hover:text-green-300"></i><i class="fas fa-times-circle text-red-400 cursor-pointer hover:text-red-300"></i></div>
          </div>
          <div class="flex items-center justify-between">
            <div><span class="font-medium text-white">@code_insane</span> <span class="text-gray-400 text-sm">on “Tailwind pro”</span></div>
            <div class="flex gap-3"><i class="fas fa-check-circle text-green-400 cursor-pointer hover:text-green-300"></i><i class="fas fa-times-circle text-red-400 cursor-pointer hover:text-red-300"></i></div>
          </div>
        </div>
      </div>

      <!-- footer -->
      <div class="border-t border-white/5 pt-6 flex flex-col md:flex-row justify-between text-xs text-gray-500">
        <span>© 2026 Blog·X — insane admin panel</span>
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
```