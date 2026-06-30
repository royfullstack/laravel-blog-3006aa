 @include('backend.components.sidebar')

  <!-- ========== MAIN CONTENT ========== -->
  <main class="ml-[72px] md:ml-[240px] min-h-screen bg-[#0b0a0f]">

    <!-- top nav -->
    <nav class="glass-nav sticky top-0 z-40 px-6 py-4 flex items-center justify-between border-b border-white/5">
      <div class="flex items-center gap-4">
        <h2 class="text-xl font-bold hidden md:flex items-center gap-2"><i class="fas fa-tags text-yellow-400"></i> <span class="glow-text">Categories</span> <span class="text-gray-400 text-sm font-normal ml-1">/ manage</span></h2>
        <div class="relative hidden md:block">
          <i class="fas fa-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm"></i>
          <input type="text" placeholder="Search categories..." class="bg-black/40 border border-white/10 rounded-full py-2 pl-10 pr-5 text-sm w-64 text-gray-200 placeholder-gray-500 focus:outline-none focus:border-yellow-400/40">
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

    <!-- ====== CATEGORIES PAGE ====== -->
    <div class="p-6 md:p-8 space-y-8">

      <!-- stats row -->
      <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-6">
        <div class="stat-card rounded-2xl p-6 glow-card">
          <div class="flex items-center justify-between">
            <div><p class="text-gray-400 text-sm font-medium">Total Categories</p><h3 class="text-3xl font-black text-white mt-1">24</h3></div>
            <div class="w-12 h-12 rounded-full bg-yellow-400/10 flex items-center justify-center text-yellow-400 text-xl"><i class="fas fa-tags"></i></div>
          </div>
          <div class="flex items-center gap-2 mt-3 text-xs text-green-400"><i class="fas fa-arrow-up"></i> +3 this month</div>
        </div>
        <div class="stat-card rounded-2xl p-6 glow-card">
          <div class="flex items-center justify-between">
            <div><p class="text-gray-400 text-sm font-medium">Active</p><h3 class="text-3xl font-black text-white mt-1">18</h3></div>
            <div class="w-12 h-12 rounded-full bg-green-400/10 flex items-center justify-center text-green-400 text-xl"><i class="fas fa-check-circle"></i></div>
          </div>
          <div class="flex items-center gap-2 mt-3 text-xs text-green-400"><i class="fas fa-arrow-up"></i> +2 this week</div>
        </div>
        <div class="stat-card rounded-2xl p-6 glow-card">
          <div class="flex items-center justify-between">
            <div><p class="text-gray-400 text-sm font-medium">Inactive</p><h3 class="text-3xl font-black text-white mt-1">6</h3></div>
            <div class="w-12 h-12 rounded-full bg-red-400/10 flex items-center justify-center text-red-400 text-xl"><i class="fas fa-times-circle"></i></div>
          </div>
          <div class="flex items-center gap-2 mt-3 text-xs text-yellow-400"><i class="fas fa-minus"></i> stable</div>
        </div>
        <div class="stat-card rounded-2xl p-6 glow-card">
          <div class="flex items-center justify-between">
            <div><p class="text-gray-400 text-sm font-medium">Posts</p><h3 class="text-3xl font-black text-white mt-1">142</h3></div>
            <div class="w-12 h-12 rounded-full bg-blue-400/10 flex items-center justify-center text-blue-400 text-xl"><i class="fas fa-newspaper"></i></div>
          </div>
          <div class="flex items-center gap-2 mt-3 text-xs text-blue-400"><i class="fas fa-arrow-up"></i> +12% this month</div>
        </div>
      </div>

      <!-- add category form + table -->
      <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
        <!-- left: add category form -->
        <div class="xl:col-span-1 glow-card rounded-2xl p-6 bg-[#100e18] border border-white/5 h-fit">
          <div class="flex items-center gap-3 mb-5">
            <div class="w-10 h-10 rounded-full bg-yellow-400/10 flex items-center justify-center text-yellow-400"><i class="fas fa-plus-circle text-xl"></i></div>
            <div>
              <h3 class="text-lg font-bold text-white">Add category</h3>
              <p class="text-gray-400 text-xs">Create a new category</p>
            </div>
          </div>
          <form class="space-y-4">
            <div>
              <label class="block text-xs font-medium text-gray-300 mb-1">Name <span class="text-yellow-400">*</span></label>
              <input type="text" placeholder="Category name" class="w-full rounded-xl px-4 py-2.5 text-sm text-gray-200 placeholder-gray-500 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition">
            </div>
            <div>
              <label class="block text-xs font-medium text-gray-300 mb-1">Slug</label>
              <input type="text" placeholder="category-slug" class="w-full rounded-xl px-4 py-2.5 text-sm text-gray-200 placeholder-gray-500 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition">
            </div>
            <div>
              <label class="block text-xs font-medium text-gray-300 mb-1">Parent</label>
              <select class="w-full rounded-xl px-4 py-2.5 text-sm text-gray-200 bg-[#0b0a0f] border border-white/10 focus:border-yellow-400/60 transition">
                <option value="">— None —</option>
                <option>Technology</option>
                <option>Design</option>
                <option>Creativity</option>
              </select>
            </div>
            <div>
              <label class="block text-xs font-medium text-gray-300 mb-1">Color</label>
              <div class="flex items-center gap-3">
                <input type="color" value="#facc15" class="w-10 h-10 rounded-full border border-white/10 p-1 cursor-pointer bg-transparent">
                <span class="text-gray-400 text-xs">#facc15</span>
              </div>
            </div>
            <div class="flex items-center gap-4 pt-1">
              <div class="flex items-center gap-2">
                <input type="radio" id="cat-active" name="cat-status" checked class="accent-yellow-400 w-3.5 h-3.5">
                <label for="cat-active" class="text-xs text-gray-300">Active</label>
              </div>
              <div class="flex items-center gap-2">
                <input type="radio" id="cat-inactive" name="cat-status" class="accent-yellow-400 w-3.5 h-3.5">
                <label for="cat-inactive" class="text-xs text-gray-300">Inactive</label>
              </div>
            </div>
            <button type="submit" class="w-full bg-yellow-400 text-black font-bold py-2.5 rounded-xl hover:bg-yellow-300 transition shadow-xl shadow-yellow-400/20 text-sm flex items-center justify-center gap-2">
              <i class="fas fa-save"></i> Save category
            </button>
          </form>
        </div>

        <!-- right: categories table -->
        <div class="xl:col-span-2 glow-card rounded-2xl p-6 bg-[#100e18] border border-white/5">
          <div class="flex items-center justify-between mb-5">
            <h4 class="text-lg font-bold text-white"><i class="fas fa-list text-yellow-400 mr-2"></i>All categories</h4>
            <span class="text-xs text-gray-500">24 total</span>
          </div>
          <div class="overflow-x-auto">
            <table class="w-full text-sm">
              <thead class="text-gray-500 border-b border-white/5">
                <tr class="text-left">
                  <th class="pb-3 font-medium"><input type="checkbox" class="accent-yellow-400"></th>
                  <th class="pb-3 font-medium">Name</th>
                  <th class="pb-3 font-medium hidden md:table-cell">Slug</th>
                  <th class="pb-3 font-medium hidden md:table-cell">Posts</th>
                  <th class="pb-3 font-medium hidden lg:table-cell">Status</th>
                  <th class="pb-3 font-medium text-right">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-white/5">
                <tr class="table-row">
                  <td class="py-3"><input type="checkbox" class="accent-yellow-400"></td>
                  <td class="py-3 font-medium text-white flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-yellow-400 inline-block"></span> Technology</td>
                  <td class="py-3 hidden md:table-cell text-gray-400">technology</td>
                  <td class="py-3 hidden md:table-cell text-gray-400">24</td>
                  <td class="py-3 hidden lg:table-cell"><span class="bg-green-400/20 text-green-300 px-2 py-0.5 rounded-full text-[10px] font-semibold">active</span></td>
                  <td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td>
                </tr>
                <tr class="table-row">
                  <td class="py-3"><input type="checkbox" class="accent-yellow-400"></td>
                  <td class="py-3 font-medium text-white flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-purple-400 inline-block"></span> Design</td>
                  <td class="py-3 hidden md:table-cell text-gray-400">design</td>
                  <td class="py-3 hidden md:table-cell text-gray-400">18</td>
                  <td class="py-3 hidden lg:table-cell"><span class="bg-green-400/20 text-green-300 px-2 py-0.5 rounded-full text-[10px] font-semibold">active</span></td>
                  <td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td>
                </tr>
                <tr class="table-row">
                  <td class="py-3"><input type="checkbox" class="accent-yellow-400"></td>
                  <td class="py-3 font-medium text-white flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-pink-400 inline-block"></span> Creativity</td>
                  <td class="py-3 hidden md:table-cell text-gray-400">creativity</td>
                  <td class="py-3 hidden md:table-cell text-gray-400">12</td>
                  <td class="py-3 hidden lg:table-cell"><span class="bg-green-400/20 text-green-300 px-2 py-0.5 rounded-full text-[10px] font-semibold">active</span></td>
                  <td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td>
                </tr>
                <tr class="table-row">
                  <td class="py-3"><input type="checkbox" class="accent-yellow-400"></td>
                  <td class="py-3 font-medium text-white flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-blue-400 inline-block"></span> AI & ML</td>
                  <td class="py-3 hidden md:table-cell text-gray-400">ai-ml</td>
                  <td class="py-3 hidden md:table-cell text-gray-400">9</td>
                  <td class="py-3 hidden lg:table-cell"><span class="bg-green-400/20 text-green-300 px-2 py-0.5 rounded-full text-[10px] font-semibold">active</span></td>
                  <td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td>
                </tr>
                <tr class="table-row">
                  <td class="py-3"><input type="checkbox" class="accent-yellow-400"></td>
                  <td class="py-3 font-medium text-white flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-orange-400 inline-block"></span> Tailwind</td>
                  <td class="py-3 hidden md:table-cell text-gray-400">tailwind</td>
                  <td class="py-3 hidden md:table-cell text-gray-400">7</td>
                  <td class="py-3 hidden lg:table-cell"><span class="bg-yellow-400/20 text-yellow-300 px-2 py-0.5 rounded-full text-[10px] font-semibold">inactive</span></td>
                  <td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td>
                </tr>
                <tr class="table-row">
                  <td class="py-3"><input type="checkbox" class="accent-yellow-400"></td>
                  <td class="py-3 font-medium text-white flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-cyan-400 inline-block"></span> Web Dev</td>
                  <td class="py-3 hidden md:table-cell text-gray-400">web-dev</td>
                  <td class="py-3 hidden md:table-cell text-gray-400">6</td>
                  <td class="py-3 hidden lg:table-cell"><span class="bg-green-400/20 text-green-300 px-2 py-0.5 rounded-full text-[10px] font-semibold">active</span></td>
                  <td class="py-3 text-right"><i class="fas fa-ellipsis text-gray-500 hover:text-yellow-400 cursor-pointer"></i></td>
                </tr>
              </tbody>
            </table>
          </div>
          <!-- pagination -->
          <div class="flex items-center justify-between mt-5 pt-4 border-t border-white/5 text-sm">
            <span class="text-gray-500">Showing 1–6 of 24 categories</span>
            <div class="flex gap-2">
              <button class="px-3 py-1 rounded-lg border border-white/10 text-gray-400 hover:bg-white/5 transition">Previous</button>
              <button class="px-3 py-1 rounded-lg bg-yellow-400/20 text-yellow-400 border border-yellow-400/20">1</button>
              <button class="px-3 py-1 rounded-lg border border-white/10 text-gray-400 hover:bg-white/5 transition">2</button>
              <button class="px-3 py-1 rounded-lg border border-white/10 text-gray-400 hover:bg-white/5 transition">3</button>
              <button class="px-3 py-1 rounded-lg border border-white/10 text-gray-400 hover:bg-white/5 transition">Next</button>
            </div>
          </div>
        </div>
      </div>

      <!-- footer -->
      <div class="border-t border-white/5 pt-6 flex flex-col md:flex-row justify-between text-xs text-gray-500">
        <span>© 2026 Blog·X — insane admin · categories</span>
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