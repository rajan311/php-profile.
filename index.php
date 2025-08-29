<?php
// index.php
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Portfolio - Rajan Vishwakarma</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Font Awesome -->
  <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body class="bg-gradient-to-tr from-gray-950 via-gray-900 to-sky-900 text-white font-mono">

  <!-- Header -->
  <header class="sticky top-0 z-30 backdrop-blur bg-gray-900/80 shadow-lg">
    <nav class="container mx-auto flex justify-between items-center py-6 px-10">
      <span class="font-extrabold text-transparent text-3xl bg-clip-text bg-gradient-to-r from-yellow-400 via-pink-600 to-purple-600 tracking-widest cursor-pointer">
        Rajan Vishwakarma
      </span>
      <ul class="flex gap-10 font-semibold text-lg">
        <li class="hover:text-pink-400 duration-200 cursor-pointer">Profile</li>
        <li class="hover:text-pink-400 duration-200 cursor-pointer">Skills</li>
        <li class="hover:text-pink-400 duration-200 cursor-pointer">Projects</li>
        <li class="hover:text-pink-400 duration-200 cursor-pointer">Certifications</li>
      </ul>
    </nav>
  </header>

  <!-- Main -->
  <main class="bg-gradient-to-tr from-gray-950 via-gray-900 to-sky-900 min-h-screen">

    <!-- Profile -->
    <section class="container mx-auto flex flex-col md:flex-row justify-between items-center gap-8 py-14 px-8">
      <div class="max-w-xl">
        <h1 class="text-5xl font-black bg-clip-text text-transparent bg-gradient-to-tr from-yellow-400 to-pink-600 mb-2">
          Full Stack Developer
        </h1>
        <p class="text-xl mb-4 text-gray-200">
          Passionate Full Stack Developer skilled in 
          <span class="font-semibold">JavaScript (React.js, Node.js), REST APIs, SQL/NoSQL, and Cloud Deployment</span>. 
          Proven ability to deliver efficient, scalable solutions from concept to launch.
        </p>
        <div class="flex gap-4 text-2xl mt-3">
          <a href="https://github.com/rajan311" target="_blank" class="hover:text-pink-300"><i class="fab fa-github"></i></a>
          <a href="https://www.linkedin.com/in/rajan-vishwakarma-695174280/" target="_blank" class="hover:text-sky-400"><i class="fab fa-linkedin"></i></a>
          <a href="mailto:se.rajancishwakarma@email.com" class="hover:text-yellow-400"><i class="fas fa-envelope"></i></a>
        </div>
      </div>
      <div class="shrink-0">
        <img src="photo.jpg" alt="Rajan Vishwakarma" 
             class="w-48 h-48 rounded-3xl shadow-lg ring-2 ring-pink-400 ring-opacity-60 object-cover hover:scale-105 transition-transform duration-300" />
      </div>
    </section>

    <!-- Skills -->
    <section class="container mx-auto bg-gradient-to-r from-sky-900 to-fuchsia-900/80 rounded-xl p-6 mb-10 shadow-xl">
      <h3 class="text-2xl font-bold text-yellow-300 mb-3">Technical Skills</h3>
      <ul class="flex flex-wrap gap-5 text-lg">
        <li class="bg-gray-800 px-4 py-2 rounded-full shadow text-sky-200">React.js</li>
        <li class="bg-gray-800 px-4 py-2 rounded-full shadow text-sky-200">Node.js</li>
        <li class="bg-gray-800 px-4 py-2 rounded-full shadow text-sky-200">Express.js</li>
        <li class="bg-gray-800 px-4 py-2 rounded-full shadow text-sky-200">MongoDB</li>
        <li class="bg-gray-800 px-4 py-2 rounded-full shadow text-sky-200">SQL</li>
        <li class="bg-gray-800 px-4 py-2 rounded-full shadow text-sky-200">Socket.io</li>
        <li class="bg-gray-800 px-4 py-2 rounded-full shadow text-sky-200">REST APIs</li>
        <li class="bg-gray-800 px-4 py-2 rounded-full shadow text-sky-200">Git/GitHub</li>
        <li class="bg-gray-800 px-4 py-2 rounded-full shadow text-sky-200">Firebase/AWS</li>
      </ul>
    </section>

    <!-- Education -->
    <section class="container mx-auto bg-gray-800/80 rounded-3xl shadow-xl mb-16 px-10 py-10">
      <h2 class="text-2xl font-bold mb-6 text-sky-400">Education</h2>
      <ul class="space-y-4 text-gray-200 list-inside list-disc">
        <li>
          <span class="font-semibold">Higher Secondary Certificate – [2021]</span><br>
          Thakur College of Arts, Commerce & Science <span class="opacity-80">(89%)</span>
        </li>
        <li>
          <span class="font-semibold">Bachelor of Computer Science – [2025]</span><br>
          Abhinav College (7.99 CGPA)<br>
          Solid software development foundation, time & project management, teamwork.
        </li>
      </ul>
    </section>

    <!-- Projects -->
    <section class="container mx-auto flex flex-col gap-16 mb-16">

      <!-- Virtual Space Project -->
      <div class="bg-gradient-to-br from-gray-800/70 to-gray-700/60 rounded-2xl p-8 shadow-xl flex flex-col md:flex-row gap-7 items-center">
        <div class="flex-1">
          <h3 class="text-2xl font-bold mb-2 text-pink-300">VIRTUAL SPACE (Academic Project)</h3>
          <p class="mb-2 opacity-90">Connects individuals in shared virtual rooms for videos, docs, images, chat, and video calls.</p>
          <ul class="text-gray-200 list-disc list-inside">
            <li>Designed REST API for real-time messaging, handling 500+ concurrent users</li>
            <li>Optimized frontend performance, reducing load times by 35%</li>
            <li>Deployed on AWS using CI/CD pipelines</li>
          </ul>
        </div>
        <video src="virtual.mp4" autoplay muted loop playsinline poster="photo.jpg"
          class="rounded-xl shadow-lg ring-2 ring-sky-400 ring-opacity-40 w-full max-w-md" style="object-fit: cover;"></video>
      </div>

      <!-- RR Interior Project -->
      <div class="bg-gradient-to-br from-gray-800 to-gray-700/80 rounded-2xl p-8 shadow-xl flex flex-col md:flex-row gap-7 items-center">
        <div class="flex-1">
          <h3 class="text-2xl font-bold mb-2 text-sky-300">RR INTERIOR DESIGN</h3>
          <p class="mb-2 opacity-90">A platform to securely upload and show images to clients with a smooth, easy interface.</p>
          <ul class="text-gray-200 list-disc list-inside">
            <li>Focus on image management & presentation. <span class="text-gray-400">(HTML, CSS, Oct ’24)</span></li>
            <li>Engineered secure user authentication and efficient image retrieval</li>
            <li>Achieved 99.9% uptime with robust deployment</li>
          </ul>
        </div>
        <video src="RRinteriro.mp4" autoplay muted loop playsinline poster="photo.jpg"
          class="rounded-xl shadow-lg ring-2 ring-pink-400 ring-opacity-30 w-full max-w-md" style="object-fit: cover;"></video>
      </div>

    </section>

    <!-- Certifications -->
    <section class="container mx-auto px-10 pb-20">
      <h2 class="text-2xl font-bold mb-6 text-pink-300">Certifications</h2>
      <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-gray-800/80 rounded-xl shadow-md p-6 flex flex-col gap-2">
          <h4 class="font-semibold text-lg text-sky-200">Flutter Development [2024]</h4>
          <p class="opacity-85">Completed this certification from Great Learning. <span class="font-medium">Dart, XML, and more</span></p>
          <img src="flutter.png" alt="Flutter Certification" class="rounded-lg mt-2 ring-2 ring-sky-500 ring-opacity-30">
        </div>
        <div class="bg-gray-800/80 rounded-xl shadow-md p-6 flex flex-col gap-2">
          <h4 class="font-semibold text-lg text-sky-200">Java Development [2024]</h4>
          <p class="opacity-85">Completed this certification from Great Learning.</p>
          <img src="java.png" alt="Java Certification" class="rounded-lg mt-2 ring-2 ring-sky-500 ring-opacity-30">
        </div>
      </div>
    </section>

    <!-- Why Hire Me -->
    <section class="container mx-auto bg-gray-800/80 rounded-xl p-8 shadow-md mt-10 mb-14">
      <h3 class="text-2xl font-bold text-pink-300 mb-2">Why Hire Me?</h3>
      <ul class="text-lg text-gray-200 list-disc pl-5 space-y-2">
        <li>Full-stack expertise: Build and deploy complete products, not just features.</li>
        <li>Proactive communicator and fast learner, thrive in team settings.</li>
        <li>Prior internship experience delivering results on real client projects.</li>
        <li>Strong problem-solving skills and passion for technology.</li>
      </ul>
    </section>

  </main>

  <!-- Footer -->
  <footer class="text-center py-10 text-gray-400 bg-gray-900/90">
    <span class="tracking-wide">© 2024 Rajan Vishwakarma. All rights reserved.</span>
  </footer>

</body>
</html>
