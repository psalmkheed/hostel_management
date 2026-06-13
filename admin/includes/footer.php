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

<!-- logout alert -->

<!-- Logout Confirmation Modal -->
<div id="logoutModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm hidden items-center justify-center z-999 p-4">

      <div
            class="w-full max-w-md bg-slate-900 border border-white/10 rounded-3xl shadow-2xl overflow-hidden animate-alert">

            <!-- Content -->
            <div class="p-8 text-center">

                  <!-- Icon -->
                  <div
                        class="w-20 h-20 mx-auto rounded-full flex items-center justify-center text-4xl mb-5 bg-red-500/20 text-red-400">
                        ⎋
                  </div>

                  <!-- Title -->
                  <h2 class="text-3xl font-bold text-white mb-3">
                        Logout?
                  </h2>

                  <!-- Message -->
                  <p class="text-slate-400 leading-relaxed">
                        Are you sure you want to logout from the hostel admin dashboard?
                  </p>

            </div>

            <!-- Footer -->
            <div class="grid grid-cols-2 gap-4 p-5 border-t border-white/10">

                  <!-- Confirm -->
                  <button id="confirmLogout"
                        class="bg-red-500 hover:bg-red-400 text-white py-3 rounded-2xl transition-all duration-300 font-medium shadow-lg cursor-pointer">
                        Logout
                  </button>

                  <!-- Cancel -->
                  <button id="cancelLogout"
                        class="bg-slate-800 hover:bg-slate-700 text-white py-3 rounded-2xl transition-all duration-300 font-medium cursor-pointer">
                        Cancel
                  </button>

            </div>
      </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black/70 backdrop-blur-sm hidden items-center justify-center z-999 p-4">

      <div
            class="w-full max-w-md bg-slate-900 border border-white/10 rounded-3xl shadow-2xl overflow-hidden animate-alert">

            <!-- Content -->
            <div class="p-8 text-center">

                  <!-- Icon -->
                  <div
                        class="w-20 h-20 mx-auto rounded-full flex items-center justify-center text-4xl mb-5 bg-red-500/20 text-red-400">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                              class="lucide lucide-trash2-icon lucide-trash-2">
                              <path d="M10 11v6" />
                              <path d="M14 11v6" />
                              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                              <path d="M3 6h18" />
                              <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                        </svg>
                  </div>

                  <!-- Title -->
                  <h2 class="text-3xl font-bold text-white mb-3">
                        Delete?
                  </h2>

                  <!-- Message -->
                  <p class="text-slate-400 leading-relaxed">
                        Are you sure you want to delete this student from the hostel management portal?
                  </p>

            </div>

            <!-- Footer -->
            <div class="grid grid-cols-2 gap-4 p-5 border-t border-white/10">

                  <!-- Confirm -->
                  <button id="confirmDelete"
                        class="bg-red-500 hover:bg-red-400 text-white py-3 rounded-2xl transition-all duration-300 font-medium shadow-lg cursor-pointer">
                        Delete
                  </button>

                  <!-- Cancel -->
                  <button id="cancelDelete"
                        class="bg-slate-800 hover:bg-slate-700 text-white py-3 rounded-2xl transition-all duration-300 font-medium cursor-pointer">
                        Cancel
                  </button>

            </div>
      </div>
</div>
</body>
<script src="../../hostel_attendance/assets/scripts/main.js"></script>

</html>