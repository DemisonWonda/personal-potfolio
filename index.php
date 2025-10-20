<?php
// index.php
// Simple personal portfolio with Tailwind CSS, minimal JS, and PHP contact handler.
// Save this file to your web server (e.g., htdocs for XAMPP) and open in browser.

// --- PHP: handle contact form submission ---
$success = false;
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (strlen($name) < 2) $errors[] = 'Nama minimal 2 karakter.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Email tidak valid.';
    if (strlen($message) < 10) $errors[] = 'Pesan minimal 10 karakter.';

    if (empty($errors)) {
        // Option 1: save to local JSON file (works on most shared hosting)
        $data = [
            'name' => $name,
            'email' => $email,
            'message' => $message,
            'time' => date('Y-m-d H:i:s')
        ];
        $file = __DIR__ . '/submissions.json';
        $all = [];
        if (file_exists($file)) {
            $json = file_get_contents($file);
            $all = json_decode($json, true) ?: [];
        }
        $all[] = $data;
        file_put_contents($file, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        // Option 2: send email (uncomment and configure to use)
        // $to = 'you@example.com';
        // $subject = "Pesan dari portofolio: $name";
        // $body = "Nama: $name\nEmail: $email\n\n$message";
        // $headers = "From: $email\r\nReply-To: $email";
        // mail($to, $subject, $body, $headers);

        $success = true;
    }
}
?>

<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Portofolio — Nama Anda</title>
  <meta name="description" content="Portofolio personal Nama Anda — Web developer / Designer / Profil singkat">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    /* Minor tweaks beyond Tailwind */
    .glass { background: rgba(255,255,255,0.06); backdrop-filter: blur(6px); }
  </style>
</head>
<body class="bg-gray-900 text-gray-200 antialiased">
  <header class="sticky top-0 z-50 bg-gradient-to-r from-slate-900 via-transparent to-slate-900/40 border-b border-slate-800">
    <div class="max-w-5xl mx-auto px-6 py-4 flex items-center justify-between">
      <a href="#home" class="flex items-center gap-3">
        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-pink-500 flex items-center justify-center font-bold">ND</div>
        <div class="hidden sm:block">
          <h1 class="text-lg font-semibold">DW</h1>
          <p class="text-sm text-slate-400">Web Developer • Designer</p>
        </div>
      </a>

      <nav class="hidden md:flex items-center gap-6 text-sm text-slate-300">
        <a href="#about" class="hover:text-white">About</a>
        <a href="#skills" class="hover:text-white">Skills</a>
        <a href="#projects" class="hover:text-white">Projects</a>
        <a href="#contact" class="hover:text-white">Contact</a>
      </nav>

      <button id="menuBtn" class="md:hidden p-2 rounded-md ring-1 ring-slate-700">Menu</button>
    </div>
    <div id="mobileMenu" class="md:hidden hidden bg-slate-900/80 border-t border-slate-800">
      <div class="px-6 py-4 flex flex-col gap-3">
        <a href="#about" class="block">About</a>
        <a href="#skills" class="block">Skills</a>
        <a href="#projects" class="block">Projects</a>
        <a href="#contact" class="block">Contact</a>
      </div>
    </div>
  </header>

  <main id="home" class="max-w-5xl mx-auto px-6 py-12">
    <!-- Hero -->
    <section class="grid md:grid-cols-2 gap-8 items-center">
      <div>
        <p class="text-sm text-emerald-400">Halo, saya</p>
        <h1 class="text-lg font-semibold overflow-hidden whitespace-nowrap">
  <span class="inline-block animate-marquee">My Demison Wakey • Web Developer • Designer • </span>
</h1>

        <p class="mt-4 text-slate-300">Saya Seorang Belajar Develoment membuat aplikasi web modern menggunakan PHP, Laravel, React/Next, dan desain antarmuka yang bersih. Saya suka membangun produk yang berguna dan menyenangkan untuk digunakan.</p>

        <div class="mt-6 flex gap-4">
          <a href="#projects" class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-indigo-600 hover:bg-indigo-500 font-medium">Lihat Project</a>
          <a href="#contact" class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl ring-1 ring-slate-700">Hubungi Saya</a>
        </div>

        <div class="mt-6 text-sm text-slate-400">
          <strong>Lokasi:</strong> Jayapura, Indonesia • <strong>Email:</strong> you@example.com
        </div>
      </div>

      <div class="order-first md:order-last flex items-center justify-center">
        <div class="w-64 h-64 rounded-2xl glass border border-slate-800 flex items-center justify-center p-6">
          <!-- Replace with your photo -->
          <img src="assets/images/demison.png" alt="Foto Anda" class="rounded-lg shadow-lg">
        </div>
      </div>
    </section>

    <!-- About -->
    <section id="about" class="mt-14 bg-slate-800/40 p-6 rounded-2xl border border-slate-700">
      <h3 class="text-2xl font-semibold">Tentang Saya</h3>
      <p class="mt-3 text-slate-300">Saya seorang pengembang web dengan pengalaman dalam membuat aplikasi backend menggunakan PHP & Laravel, serta antarmuka pengguna dengan HTML, CSS (Tailwind) dan JavaScript. Saya menikmati proses memecahkan masalah teknis dan menerjemahkannya menjadi solusi yang mudah digunakan.</p>

      <ul class="mt-4 grid sm:grid-cols-2 gap-4 text-sm">
        <li class="p-3 bg-slate-900 rounded-lg ring-1 ring-slate-700">• Perhatian pada detail UI/UX</li>
        <li class="p-3 bg-slate-900 rounded-lg ring-1 ring-slate-700">• Pengembangan backend (PHP, MySQL)</li>
        <li class="p-3 bg-slate-900 rounded-lg ring-1 ring-slate-700">• Single-page interactivity dengan JS</li>
        <li class="p-3 bg-slate-900 rounded-lg ring-1 ring-slate-700">• Deployment & optimasi performa</li>
      </ul>
    </section>

    <!-- Skills -->
    <section id="skills" class="mt-10">
      <h3 class="text-xl font-semibold">Skill</h3>
      <div class="mt-4 grid sm:grid-cols-2 gap-4">
        <div class="p-4 bg-slate-800/30 rounded-lg border border-slate-700">
          <h4 class="font-medium">Frontend</h4>
          <p class="text-sm text-slate-300 mt-2">HTML, Tailwind CSS, Alpine.js / Vanilla JS, React (opsional)</p>
        </div>
        <div class="p-4 bg-slate-800/30 rounded-lg border border-slate-700">
          <h4 class="font-medium">Backend</h4>
          <p class="text-sm text-slate-300 mt-2">PHP, Laravel, MySQL, REST API</p>
        </div>
      </div>

      <div class="mt-6">
        <h4 class="font-medium">Skill Bars</h4>
        <div class="mt-3 space-y-3">
          <div>
            <div class="flex justify-between text-sm">
              <span>PHP & Laravel</span><span>85%</span>
            </div>
            <div class="w-full bg-slate-700 rounded-full h-2 mt-1">
              <div class="h-2 rounded-full" style="width:85%; background:linear-gradient(90deg,#7c3aed,#06b6d4);"></div>
            </div>
          </div>
          <div>
            <div class="flex justify-between text-sm">
              <span>Tailwind CSS</span><span>90%</span>
            </div>
            <div class="w-full bg-slate-700 rounded-full h-2 mt-1">
              <div class="h-2 rounded-full" style="width:90%; background:linear-gradient(90deg,#f97316,#ef4444);"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Projects -->
    <section id="projects" class="mt-10">
      <h3 class="text-xl font-semibold">Project Pilihan</h3>
      <div class="mt-4 grid sm:grid-cols-2 gap-4">
        <!-- Project card 1 -->
        <article class="p-4 bg-slate-800/30 rounded-lg border border-slate-700">
          <h4 class="font-semibold">SI GIDI — Sistem Informasi Gereja</h4>
          <p class="text-sm text-slate-300 mt-2">Sistem manajemen jemaat, keuangan, dan laporan dibangun dengan Laravel dan MySQL. Fitur: autentikasi, role, laporan PDF.</p>
          <div class="mt-3 flex gap-2 text-xs">
            <span class="px-2 py-1 ring-1 ring-slate-700 rounded">PHP</span>
            <span class="px-2 py-1 ring-1 ring-slate-700 rounded">Laravel</span>
            <span class="px-2 py-1 ring-1 ring-slate-700 rounded">MySQL</span>
          </div>
        </article>

        <!-- Project card 2 -->
        <article class="p-4 bg-slate-800/30 rounded-lg border border-slate-700">
          <h4 class="font-semibold">Chatpapua.AI (Prototype)</h4>
          <p class="text-sm text-slate-300 mt-2">Chatbot lokal untuk bahasa suku Lani, prototipe offline menggunakan model ringan, UI interaktif.</p>
          <div class="mt-3 flex gap-2 text-xs">
            <span class="px-2 py-1 ring-1 ring-slate-700 rounded">JavaScript</span>
            <span class="px-2 py-1 ring-1 ring-slate-700 rounded">UI</span>
          </div>
        </article>
      </div>
    </section>

    <!-- Contact -->
    <section id="contact" class="mt-10 mb-20 grid md:grid-cols-2 gap-6">
      <div class="p-6 bg-slate-800/30 rounded-2xl border border-slate-700">
        <h3 class="text-xl font-semibold">Hubungi Saya</h3>
        <p class="mt-2 text-slate-300 text-sm">Kirim pesan untuk diskusi kerja sama atau tanya-tanya.</p>

        <?php if ($success): ?>
          <div class="mt-4 p-3 bg-emerald-800/60 rounded text-emerald-100">Terima kasih! Pesan Anda telah diterima.</div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
          <div class="mt-4 p-3 bg-red-900/60 rounded text-red-100">
            <ul class="list-disc list-inside text-sm">
            <?php foreach ($errors as $e): ?>
              <li><?=htmlspecialchars($e)?></li>
            <?php endforeach; ?>
            </ul>
          </div>
        <?php endif; ?>

        <form method="post" class="mt-4 space-y-3" onsubmit="return validateForm()">
          <input type="hidden" name="contact_submit" value="1">
          <label class="block text-sm">Nama
            <input name="name" id="name" value="<?=htmlspecialchars($_POST['name'] ?? '')?>" class="mt-1 w-full rounded-md p-2 bg-slate-900 border border-slate-700" required>
          </label>
          <label class="block text-sm">Email
            <input name="email" id="email" type="email" value="<?=htmlspecialchars($_POST['email'] ?? '')?>" class="mt-1 w-full rounded-md p-2 bg-slate-900 border border-slate-700" required>
          </label>
          <label class="block text-sm">Pesan
            <textarea name="message" id="message" rows="5" class="mt-1 w-full rounded-md p-2 bg-slate-900 border border-slate-700" required><?=htmlspecialchars($_POST['message'] ?? '')?></textarea>
          </label>
          <div class="flex items-center gap-3">
            <button type="submit" class="px-4 py-2 rounded-2xl bg-indigo-600 hover:bg-indigo-500">Kirim</button>
            <button type="reset" class="px-4 py-2 rounded-2xl ring-1 ring-slate-700">Reset</button>
          </div>
        </form>
      </div>

      <div class="p-6 bg-slate-800/30 rounded-2xl border border-slate-700">
        <h4 class="font-semibold">Informasi Kontak</h4>
        <p class="text-sm mt-2 text-slate-300">Email: <strong>you@example.com</strong></p>
        <p class="text-sm mt-1 text-slate-300">Telepon: <strong>+62 812 3456 7890</strong></p>
        <p class="text-sm mt-4 text-slate-300">Download CV, LinkedIn, GitHub atau tambahkan link sosial Anda di sini.</p>

        <div class="mt-4 flex gap-3">
          <a href="#" class="px-3 py-2 ring-1 ring-slate-700 rounded">GitHub</a>
          <a href="#" class="px-3 py-2 ring-1 ring-slate-700 rounded">LinkedIn</a>
          <a href="#" class="px-3 py-2 ring-1 ring-slate-700 rounded">PDF CV</a>
        </div>

        <div class="mt-6 text-sm text-slate-400">
          <strong>Catatan:</strong> Submissions disimpan di <code>/submissions.json</code> pada folder yang sama.
        </div>
      </div>
    </section>
  </main>

  <footer class="border-t border-slate-800 py-6">
    <div class="max-w-5xl mx-auto px-6 text-sm text-slate-500">© <?=date('Y')?> Demison Wonda — Built with PHP & Tailwind</div>
  </footer>

  <script>
    // Mobile menu toggle
    const menuBtn = document.getElementById('menuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    menuBtn?.addEventListener('click', ()=> mobileMenu.classList.toggle('hidden'));

    // Simple client-side validation (extra to PHP validation)
    function validateForm(){
      const name = document.getElementById('name').value.trim();
      const email = document.getElementById('email').value.trim();
      const message = document.getElementById('message').value.trim();
      if(name.length < 2){ alert('Nama minimal 2 karakter'); return false; }
      if(!/^\S+@\S+\.\S+$/.test(email)){ alert('Email tidak valid'); return false; }
      if(message.length < 10){ alert('Pesan minimal 10 karakter'); return false; }
      return true;
    }
  </script>
  <style>
@keyframes marquee {
  0% { transform: translateX(0%); }
  100% { transform: translateX(-100%); }
}
.animate-marquee {
  animation: marquee 8s linear infinite;
}
</style>

</body>
</html>
