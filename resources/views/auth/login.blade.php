<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Login - e-PlanDISDIK</title>
  @vite('resources/css/app.css')
</head>
<body class="min-h-screen flex flex-col md:flex-row font-sans">

  <!-- BAGIAN KIRI -->
  <div class="md:w-1/2 w-full h-64 md:h-auto bg-gradient-to-b from-blue-900 to-blue-600 relative flex items-center justify-center">
    <img src="{{ asset('assets/garut-emblem.png') }}" alt="Garut Logo" class="absolute w-4/5 md:w-3/5 opacity-10">
    <div class="z-10 text-white px-8 text-center md:text-left">
      <h1 class="text-3xl md:text-4xl font-bold mb-3">e-PlanDISDIK</h1>
      <p class="text-base md:text-lg mb-6">Electronic Planning Dinas Pendidikan Kabupaten - Garut</p>
      <button class="bg-blue-400 px-6 py-2 rounded-full text-white font-medium hover:bg-blue-300 transition">
        Selengkapnya
      </button>
    </div>
  </div>

  <!-- BAGIAN KANAN -->
  <div class="md:w-1/2 w-full flex flex-col justify-center px-6 sm:px-12 md:px-24 py-12 md:py-0">
    <div class="w-full max-w-md mx-auto">
      <img src="{{ asset('assets/logo-disdik.png') }}" alt="Logo Disdik" class="w-32 md:w-40 mb-8 mx-auto md:mx-0">

      <h2 class="text-lg font-semibold text-center md:text-left">Selamat Datang di</h2>
      <h1 class="text-2xl md:text-3xl font-bold mb-2 text-center md:text-left">e-PlanDISDIK</h1>
      <p class="text-sm text-gray-500 mb-8 text-center md:text-left">Silahkan Login untuk mengelola data</p>

      <form action="#" method="POST" class="space-y-5">
        @csrf
        <div class="relative">
          <input type="username" name="username" placeholder="Username"
            class="w-full px-10 py-3 border rounded-full outline-none focus:ring-2 focus:ring-blue-500" required>
          <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></span>
        </div>

        <div class="relative">
          <input type="password" name="password" placeholder="Password"
            class="w-full px-10 py-3 border rounded-full outline-none focus:ring-2 focus:ring-blue-500" required>
          <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400"></span>
        </div>

        <button type="submit"
          class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-full transition">
          Masuk
        </button>
      </form>
    </div>
  </div>
</body>
</html>
