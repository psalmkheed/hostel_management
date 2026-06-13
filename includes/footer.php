<!-- Custom Alert -->
<div id="customAlert" class="fixed inset-0 bg-black/60 backdrop-blur-sm hidden items-center justify-center z-999 p-4">

      <div
            class="w-full max-w-md bg-slate-900 border border-white/10 rounded-3xl shadow-2xl overflow-hidden animate-alert">

            <!-- Header -->
            <div class="p-6 text-center">

                  <!-- Icon -->
                  <div id="alertIcon"
                        class="w-20 h-20 mx-auto rounded-full flex items-center justify-center text-4xl mb-5 bg-blue-500/20 text-blue-400">
                        ✓
                  </div>

                  <!-- Title -->
                  <h2 id="alertTitle" class="text-2xl font-bold text-white mb-2">
                        Success
                  </h2>

                  <!-- Message -->
                  <p id="alertMessage" class="text-slate-400 leading-relaxed">
                        Student registered successfully.
                  </p>

            </div>

            <!-- Footer -->
            <div class="p-4 border-t border-white/10">
                  <button id="alertBtn"
                        class="w-full bg-blue-600 hover:bg-blue-500 text-white py-3 rounded-2xl transition-all duration-300 font-medium cursor-pointer">
                        Okay
                  </button>
            </div>
      </div>
</div>
</body>
<script src="assets/scripts/main.js"></script>

</html>