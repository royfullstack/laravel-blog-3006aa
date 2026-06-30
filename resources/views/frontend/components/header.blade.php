 <!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Insane Blog · Stunning</title>
  <!-- Tailwind via CDN + base layer -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome icons (free) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <!-- extra subtle custom style for glow & transitions -->
  <style>
    /* insane glow + glassmorphism touches */
    .glow-card {
      transition: all 0.3s ease;
      background: rgba(255, 255, 255, 0.03);
      backdrop-filter: blur(4px);
      border: 1px solid rgba(255, 255, 255, 0.06);
    }
    .glow-card:hover {
      transform: translateY(-8px) scale(1.01);
      box-shadow: 0 20px 40px -12px rgba(0, 0, 0, 0.8), 0 0 0 1px rgba(255, 215, 0, 0.2);
      border-color: rgba(255, 215, 0, 0.3);
    }
    .glow-text {
      background: linear-gradient(135deg, #facc15, #f59e0b, #fcd34d);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }
    .glass-nav {
      background: rgba(0, 0, 0, 0.65);
      backdrop-filter: blur(12px);
      border-bottom: 1px solid rgba(255, 215, 0, 0.15);
    }
    .hero-gradient {
      background: radial-gradient(circle at 20% 30%, #1e1b2e, #0b0a0f 80%);
    }
    .card-img {
      transition: transform 0.6s cubic-bezier(0.23, 1, 0.32, 1);
    }
    .group:hover .card-img {
      transform: scale(1.05);
    }
    .insane-shimmer {
      background: linear-gradient(145deg, rgba(255,215,0,0.05), rgba(255,215,0,0.15));
    }
    ::selection {
      background: #facc15;
      color: #0b0a0f;
    }
  </style>
</head>
<body class="bg-[#0b0a0f] text-gray-200 font-sans antialiased overflow-x-hidden">

  <!-- Navigation – glassmorphism insane -->
  <nav class="glass-nav fixed w-full z-50 top-0 left-0 px-6 py-4 flex flex-wrap items-center justify-between">
    <div class="flex items-center space-x-2">
      <i class="fas fa-bolt text-yellow-400 text-2xl"></i>
      <span class="text-2xl font-extrabold tracking-tight text-white">Blog<span class="glow-text">·X</span></span>
    </div>
    <div class="hidden md:flex items-center space-x-8 text-sm font-medium">
      <a href="{{route('frontend.index')}}" class="hover:text-yellow-400 transition-colors">Home</a>
      <a href="{{route('frontend.stories')}}" class="hover:text-yellow-400 transition-colors">Stories</a>
      <a href="{{route('frontend.categories')}}" class="hover:text-yellow-400 transition-colors">Categories</a>
      <a href="{{route('frontend.about')}}" class="hover:text-yellow-400 transition-colors">About</a>
      <a href="#" class="bg-yellow-400 text-black px-5 py-2 rounded-full text-sm font-bold hover:bg-yellow-300 transition shadow-lg shadow-yellow-400/20">Subscribe</a>
    </div>
    <div class="md:hidden flex items-center">
      <button class="text-2xl text-yellow-400 focus:outline-none">
        <i class="fas fa-bars"></i>
      </button>
    </div>
  </nav>