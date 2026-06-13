<?php
require __DIR__ . "/../../includes/autoloader.inc.php";
require __DIR__ . "/../../connection/db.php";

$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

$conn = (new Connection())->getConnection();

$staffs = (new StaffController())->getAllStaff();

$hostel = (new StudentController())->getUser('hostel');
?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Staff Records</title>

      <style>
      ::-webkit-scrollbar {
            width: 0px;
      }
      </style>
</head>

<body>
      <div
            class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-3xl p-6 shadow-lg">
            <div>
                  <h1 class="text-3xl font-bold text-white">
                        Staff Records
                  </h1>

                  <p class="text-slate-400 mt-1">
                        Manage hostel staff and registrations.
                  </p>
            </div>
            <button
                  class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-2xl transition-all duration-300 shadow-lg hover:scale-105 font-medium cursor-pointer flex gap-2"
                  id="addStaffBtn"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-user-round-plus-icon lucide-user-round-plus">
                        <path d="M2 21a8 8 0 0 1 13.292-6" />
                        <circle cx="10" cy="8" r="5" />
                        <path d="M19 16v6" />
                        <path d="M22 19h-6" />
                  </svg>Add
                  Staff</button>
      </div>

      <!-- populated table from the database -->
      <div
            class="mt-8 bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-3xl p-6 overflow-hidden shadow-xl">

            <div class="overflow-x-auto">
                  <table class="w-full min-w-225">
                        <thead>
                              <tr class="border-b border-white/10 text-slate-400 text-sm">
                                    <th class="text-left py-4">ID</th>
                                    <th class="text-left py-4">Photo Id</th>
                                    <th class="text-left py-4">Full Name</th>
                                    <th class="text-left py-4">Phone Number</th>
                                    <th class="text-left py-4">Gender</th>
                                    <th class="text-left py-4">Hostel</th>
                              </tr>
                        </thead>

                        <tbody id="staffTableBody">

                              <?php if (empty($staffs)): ?>

                              <tr>
                                    <td colspan="8" class="py-20 text-center">
                                          <h2 class="text-2xl font-bold text-white mb-2">
                                                No Staff Found
                                          </h2>

                                          <p class="text-slate-400">
                                                Registered staff will appear here.
                                          </p>
                                    </td>
                              </tr>

                              <?php else: ?>

                              <?php foreach ($staffs as $staff): ?>

                              <tr class="border-b border-white/5 hover:bg-white/5 transition-all duration-300"
                                    data-id="<?= htmlspecialchars($staff->id) ?>">

                                    <td class="pr-5">
                                          <?= $staff->id ?>
                                    </td>

                                    <td class="py-3">
                                          <?php
                                                      if (!empty($staff->photo)): ?>

                                          <img src="../uploads/profile_photos/<?= $staff->photo ?>" alt="Profile_photo"
                                                class="size-10 rounded-full border border-white/10 object-cover">

                                          <?php else: ?>
                                          <?php
                                                            $initials = strtoupper(
                                                                  substr($staff->surname, 0, 1) . substr($staff->first_name, 0, 1)
                                                            );
                                                            ?>
                                          <div
                                                class="size-10 rounded-full bg-blue-600 flex items-center justify-center font-bold text-white text-sm">
                                                <?= $initials ?>
                                          </div>
                                          <?php endif ?>
                                    </td>

                                    <td>
                                          <?php if ($staff->gender === 'male'): ?>

                                          <?= 'Mr.' . ' ' . ucwords($staff->surname) . ' ' . ucwords($staff->first_name) . ' ' .
                                                                  ucfirst($staff->other_name) ?>
                                          <?php elseif ($staff->gender === 'female'): ?>
                                          <?= 'Ms.' . ' ' . ucwords($staff->surname) . ' ' . ucwords($staff->first_name) . ' ' .
                                                                  ucfirst($staff->other_name) ?>
                                          <?php endif ?>
                                    </td>

                                    <td>
                                          <?= $staff->phone ?>
                                    </td>

                                    <td>
                                          <?= ucfirst($staff->gender) ?>
                                    </td>

                                    <td>
                                          <?= ucwords($staff->hostel_type) ?>
                                    </td>

                              </tr>

                              <?php endforeach; ?>

                              <?php endif; ?>

                        </tbody>
                  </table>
            </div>
      </div>

      <!-- Staff Modal form -->
      <div class="fixed inset-0 bg-black/70 backdrop-blur-sm items-center justify-center p-4 z-50 hidden h-screen"
            id="staff_modal">
            <div
                  class="form-container bg-slate-900 border border-white/10 lg:w-137.5 w-full max-h-[95vh] rounded-3xl shadow-2xl overflow-y-auto">
                  <!-- Header -->
                  <div
                        class="flex items-center justify-between px-6 py-5 border-b border-white/10 sticky top-0 bg-slate-900 rounded-t-3xl z-10">
                        <div class="flex gap-2 items-center">
                              <div class="size-4 bg-blue-400 rounded-full"></div>
                              <h1 class="text-white text-lg md:text-2xl font-bold">Staff Registration Form</h1>
                        </div>

                        <button
                              class="w-10 h-10 rounded-full bg-red-500/20 hover:bg-red-500 hover:text-white text-red-400 transition-all duration-300 flex items-center justify-center text-xl cursor-pointer close_modal"
                              id="modalCloseBtn" data-target="#staff_modal">
                              ×
                        </button>
                  </div>

                  <!-- Body -->

                  <form class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6" enctype="multipart/form-data"
                        id="staffRegForm" method="POST">

                        <!-- image field -->
                        <div class="md:col-span-2">
                              <label class="text-sm font-medium text-slate-300 mb-3 block">
                                    Staff Passport
                              </label>

                              <div
                                    class="relative border-2 border-dashed border-white/10 hover:border-blue-500/50 bg-slate-800/60 rounded-3xl p-6 transition-all duration-300 group">

                                    <!-- Preview Image -->
                                    <div class="flex flex-col items-center justify-center text-center gap-4">
                                          <img src="https://placehold.co/120x120" id="previewStaffImage"
                                                class="w-32 h-32 rounded-full object-cover border-4 border-white/10 shadow-xl">
                                          <div>
                                                <h3 class="text-white font-medium text-lg">
                                                      Upload Staff Photo
                                                </h3>

                                                <p class="text-slate-400 text-sm mt-1">
                                                      PNG, JPG or JPEG
                                                </p>
                                          </div>

                                          <label for="staffImage"
                                                class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-2xl cursor-pointer transition-all duration-300 hover:scale-105 shadow-lg">
                                                Choose Image
                                          </label>

                                          <input type="file" id="staffImage" name="staffImage" accept="image/*"
                                                class="hidden">
                                    </div>
                              </div>
                        </div>
                        <!-- surname field -->
                        <div class="w-full flex flex-col gap-2">
                              <label for="surname" class="text-sm font-medium text-slate-300">Surname<span
                                          class='text-red-500 ml-1'>*</span></label>
                              <input type="text" name="surname" id="surname"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                                    placeholder="Enter staff's surname">
                        </div>
                        <!-- first name -->
                        <div class="w-full flex flex-col gap-2">
                              <label for="fname" class="text-sm font-medium text-slate-300">First Name <span
                                          class='text-red-500 ml-1'>*</span></label>
                              <input type="text" name="firstName" id="fname"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                                    placeholder="Enter staff's first name">
                        </div>
                        <!-- last name -->
                        <div class="w-full flex flex-col gap-2">
                              <label for="otherName" class="text-sm font-medium text-slate-300">Other Name</label>
                              <input type="text" name="otherName" id="otherName"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                                    placeholder="Enter staff's other name">
                        </div>

                        <!-- Gender -->
                        <div class="w-full flex flex-col gap-2">
                              <label for="gender" class="text-sm font-medium text-slate-300">Gender <span
                                          class='text-red-500 ml-1'>*</span></label>
                              <select name="gender" id="gender"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">

                                    <option value="" disabled selected>-- Select Gender --</option>

                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                              </select>
                        </div>
                        <!-- hostel -->
                        <div class="w-full flex flex-col gap-2">
                              <label for="hostel" class="text-sm font-medium text-slate-300">Hostel <span
                                          class='text-red-500 ml-1'>*</span></label>
                              <select name="hostel" id="hostel"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">

                                    <option value="" disabled selected>-- Select hostel --</option>
                                    <?php foreach ($hostel as $hos): ?>
                                    <option value="<?= htmlspecialchars($hos->hostel) ?>">
                                          <?= htmlspecialchars($hos->hostel) ?>
                                    </option>
                                    <?php endforeach ?>
                              </select>
                        </div>
                        <!--  Staff Phone -->
                        <div class="w-full flex flex-col gap-2">
                              <label for="staffPhone" class="text-sm font-medium text-slate-300">Staff Phone
                                    <span class='text-red-500 ml-1'>*</span></label>
                              <input type="text" name="staffPhone" id="staffPhone"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                                    placeholder="Enter Staff Phone Number">
                        </div>

                        <div class="md:col-span-2 flex justify-end">
                              <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-3 rounded-2xl transition-all duration-300 font-medium shadow-lg hover:scale-105 cursor-pointer w-full"
                                    id="regFormBtn" name="regFormBtn">
                                    Register Staff
                              </button>
                        </div>
                  </form>
            </div>
      </div>


      <script>
      $("#addStaffBtn").on("click", function() {
            $("#staff_modal").removeClass("hidden").addClass("flex");
      });

      // Edit photo preview
      $("#staffImage").on("change", function(e) {
            const file = e.target.files[0];
            if (file) {
                  const reader = new FileReader();
                  reader.onload = function(event) {
                        $("#previewStaffImage").attr("src", event.target.result);
                  };
                  reader.readAsDataURL(file);
            }
      });
      </script>