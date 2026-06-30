 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Insane Admin · Dashboard</title>
  <!-- Tailwind via CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome 6 (free) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    /* glow + glass + custom scroll */
    body { background: #0b0a0f; font-family: 'Inter', system-ui, sans-serif; }
    .glow-card {
      transition: all 0.25s ease;
      background: rgba(255, 255, 255, 0.02);
      backdrop-filter: blur(4px);
      border: 1px solid rgba(255, 255, 255, 0.05);
    }
    .glow-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.9), 0 0 0 1px rgba(255, 215, 0, 0.25);
      border-color: rgba(255, 215, 0, 0.3);
    }
    .glow-text {
      background: linear-gradient(135deg, #facc15, #f59e0b, #fcd34d);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .glass-nav {
      background: rgba(0, 0, 0, 0.7);
      backdrop-filter: blur(14px);
      border-bottom: 1px solid rgba(255, 215, 0, 0.12);
    }
    .sidebar-glass {
      background: rgba(10, 9, 14, 0.85);
      backdrop-filter: blur(12px);
      border-right: 1px solid rgba(255, 215, 0, 0.08);
    }
    .stat-card {
      background: rgba(20, 17, 30, 0.7);
      backdrop-filter: blur(4px);
      border: 1px solid rgba(255, 255, 255, 0.04);
    }
    .stat-card:hover {
      border-color: rgba(255, 215, 0, 0.25);
      box-shadow: 0 8px 24px -8px rgba(0,0,0,0.7);
    }
    .table-row:hover { background: rgba(255, 215, 0, 0.04); }
    ::-webkit-scrollbar { width: 6px; background: #0b0a0f; }
    ::-webkit-scrollbar-thumb { background: #facc15; border-radius: 12px; }
    .logout-btn {
      transition: all 0.2s;
    }
    .logout-btn:hover {
      background: rgba(239, 68, 68, 0.15);
      color: #f87171;
      border-color: rgba(239, 68, 68, 0.3);
    }
  </style>
</head>
<body class="antialiased text-gray-200 overflow-x-hidden">

  <!-- ========== SIDEBAR (fixed) ========== -->
  <aside class="sidebar-glass fixed top-0 left-0 z-50 h-full w-[72px] md:w-[240px] flex flex-col items-center md:items-start px-3 py-6 space-y-8 border-r border-white/5 overflow-y-auto">
    <!-- brand -->
    <div class="flex items-center justify-center md:justify-start gap-2 w-full">
      <i class="fas fa-bolt text-yellow-400 text-2xl"></i>
      <span class="hidden md:inline-block text-2xl font-extrabold tracking-tight text-white">Blog<span class="glow-text">·X</span></span>
      <span class="hidden md:inline-block text-[10px] font-bold uppercase tracking-widest text-yellow-400/60 bg-yellow-400/10 px-2 py-0.5 rounded-full ml-1">admin</span>
    </div>

    <!-- nav links -->
    <nav class="flex flex-col items-center md:items-start gap-2 w-full mt-2">
      <a href="#" class="w-full flex items-center justify-center md:justify-start gap-3 px-4 py-3 rounded-xl bg-yellow-400/10 text-yellow-400 border border-yellow-400/20 transition">
        <i class="fas fa-gauge-high text-lg w-6 text-center"></i>
        <span class="hidden md:inline font-medium">Dashboard</span>
      </a>
      <a href="{{route('backend.posts')}}" class="w-full flex items-center justify-center md:justify-start gap-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-yellow-300 transition">
        <i class="fas fa-pen-fancy text-lg w-6 text-center"></i>
        <span class="hidden md:inline">Posts</span>
      </a>
      <a href="#" class="w-full flex items-center justify-center md:justify-start gap-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-yellow-300 transition">
        <i class="fas fa-users text-lg w-6 text-center"></i>
        <span class="hidden md:inline">Users</span>
      </a>
      <a href="{{route('backend.category')}}" class="w-full flex items-center justify-center md:justify-start gap-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-yellow-300 transition">
        <i class="fas fa-tags text-lg w-6 text-center"></i>
        <span class="hidden md:inline">Categories</span>
      </a>
      <a href="#" class="w-full flex items-center justify-center md:justify-start gap-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-yellow-300 transition">
        <i class="fas fa-comment text-lg w-6 text-center"></i>
        <span class="hidden md:inline">Comments</span>
      </a>
      <a href="#" class="w-full flex items-center justify-center md:justify-start gap-3 px-4 py-3 rounded-xl text-gray-400 hover:bg-white/5 hover:text-yellow-300 transition mt-4 border-t border-white/5 pt-4">
        <i class="fas fa-gear text-lg w-6 text-center"></i>
        <span class="hidden md:inline">Settings</span>
      </a>
      <!-- LOG OUT – new item -->
      <!-- <a href="#" class="w-full flex items-center justify-center md:justify-start gap-3 px-4 py-3 rounded-xl text-red-400/70 hover:text-red-400 border border-transparent hover:border-red-400/30 logout-btn transition mt-2">
        <i class="fas fa-sign-out-alt text-lg w-6 text-center"></i>
        <span class="hidden md:inline font-medium">Log Out</span>
      </a> -->


      <form method="POST" action="{{ route('logout') }}" class="w-full mt-2">
    @csrf

    <button
        type="submit"
        class="w-full flex items-center justify-center md:justify-start gap-3 px-4 py-3 rounded-xl text-red-400/70 hover:text-red-400 border border-transparent hover:border-red-400/30 logout-btn">
        <i class="fas fa-sign-out-alt text-lg w-6 text-center"></i>
        <span class="hidden md:inline font-medium">Log Out</span>
    </button>
</form>
    </nav>

    <!-- bottom user (desktop) -->
    <div class="hidden md:flex items-center gap-3 mt-auto w-full border-t border-white/5 pt-6">
      <img src="https://ui-avatars.com/api/?name=AD&background=facc15&color=000&size=40" class="w-10 h-10 rounded-full border border-yellow-400/30" alt="admin">
      <div class="flex flex-col">
        <span class="text-sm font-medium text-white">Admin X</span>
        <span class="text-[11px] text-gray-400">super@insane.dev</span>
      </div>
    </div>
    <div class="md:hidden mt-auto text-red-400/70 text-xl">
      <i class="fas fa-sign-out-alt"></i>
    </div>
  </aside>