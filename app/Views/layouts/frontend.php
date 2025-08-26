<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($pageTitle ?? 'Skincare') ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <meta name="description" content="Skincare merah elegan untuk kulit sehat berkilau.">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
  <style>
    html { scroll-behavior:smooth }
    body { font-family: 'Poppins', system-ui, -apple-system, Segoe UI, Roboto, 'Helvetica Neue', Arial, 'Noto Sans', 'Apple Color Emoji', 'Segoe UI Emoji'; }
    .red-gradient { background: linear-gradient(135deg, #fa425a 0%, #e11d48 50%, #7f1d1d 100%); }
  </style>
</head>
<body class="bg-white text-gray-800">
  <!-- Navbar -->
  <header class="sticky top-0 z-50 bg-white/80 backdrop-blur border-b border-red-100">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between h-16">
      <a href="#" class="text-xl font-bold text-red-600">Biox<span class="text-gray-900">sine</span></a>
      <div class="hidden md:flex gap-6 text-sm font-medium">
        <a href="#hero" class="hover:text-red-600">Home</a>
        <a href="#products" class="hover:text-red-600">Products</a>
        <a href="#principles" class="hover:text-red-600">Principles</a>
        <a href="#testimonials" class="hover:text-red-600">Testimonials</a>
        <a href="#clients" class="hover:text-red-600">Clients</a>
        <a href="#teams" class="hover:text-red-600">Teams</a>
        <a href="#about" class="hover:text-red-600">About</a>
        <a href="#appointments" class="hover:text-red-600">Appointments</a>
      </div>
    </nav>
  </header>

  <!-- Content -->
  <?= $this->renderSection('content') ?>
</body>
</html>