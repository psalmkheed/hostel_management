<?php
require __DIR__ . "/../../includes/autoloader.inc.php";
require __DIR__ . "/../../connection/db.php";

$isAjax = isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest';

$conn = (new Connection())->getConnection();

$student = new StudentController();

// students table query
$students = $student->getUser('students');

// class table query
$classes = $student->getUser('class');

// hostel table query
$hostel = $student->getUser('hostel');

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: null;
$action = filter_input(INPUT_GET, 'action', FILTER_SANITIZE_SPECIAL_CHARS) ?: null;
$student_by_id = null;
if ($id) {
      $student_by_id = $student->getStudentById($id);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <title>Student's Records</title>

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
                        Student Records
                  </h1>

                  <p class="text-slate-400 mt-1">
                        Manage hostel students and registrations.
                  </p>
            </div>
            <button
                  class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-2xl transition-all duration-300 shadow-lg hover:scale-105 font-medium cursor-pointer flex gap-2"
                  id="addStudentBtn"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                        stroke-linejoin="round" class="lucide lucide-user-round-plus-icon lucide-user-round-plus">
                        <path d="M2 21a8 8 0 0 1 13.292-6" />
                        <circle cx="10" cy="8" r="5" />
                        <path d="M19 16v6" />
                        <path d="M22 19h-6" />
                  </svg>Enroll
                  Student</button>
      </div>

      <!-- populated table from the database -->
      <div
            class="mt-8 bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-3xl p-6 overflow-hidden shadow-xl">

            <div class="overflow-x-auto">
                  <table class="w-full min-w-225">
                        <thead>
                              <tr class="border-b border-white/10 text-slate-400 text-sm">
                                    <th class="text-left py-4">Photo</th>
                                    <th class="text-left py-4">Student ID</th>
                                    <th class="text-left py-4">Full Name</th>
                                    <th class="text-left py-4">Class</th>
                                    <th class="text-left py-4">Gender</th>
                                    <th class="text-left py-4">Hostel</th>
                                    <th class="text-left py-4">Status</th>
                                    <th class="text-left py-4">Actions</th>
                              </tr>
                        </thead>

                        <tbody id="studentTableBody">

                              <?php if (empty($students)): ?>

                              <tr>
                                    <td colspan="8" class="py-20 text-center">
                                          <h2 class="text-2xl font-bold text-white mb-2">
                                                No Students Found
                                          </h2>

                                          <p class="text-slate-400">
                                                Registered students will appear here.
                                          </p>
                                    </td>
                              </tr>

                              <?php else: ?>

                              <?php foreach ($students as $student): ?>

                              <tr class="border-b border-white/5 hover:bg-white/5 transition-all duration-300"
                                    data-id="<?= htmlspecialchars($student->student_id) ?>">


                                    <td class="py-3">
                                          <?php
                                                      if (!empty($student->profile_photo)): ?>

                                          <img src="../uploads/profile_photos/<?= $student->profile_photo ?>"
                                                alt="Profile_photo"
                                                class="size-10 rounded-full border border-white/10 object-cover">

                                          <?php else: ?>
                                          <?php
                                                            $initials = strtoupper(
                                                                  substr($student->surname, 0, 1) . substr($student->first_name, 0, 1)
                                                            );
                                                            ?>
                                          <div
                                                class="size-10 rounded-full bg-blue-600 flex items-center justify-center font-bold text-white text-sm">
                                                <?= $initials ?>
                                          </div>
                                          <?php endif ?>
                                    </td>

                                    <td class="">
                                          <?= $student->student_id ?>
                                    </td>

                                    <td>
                                          <?= ucfirst($student->surname) . ' ' .
                                                            ucfirst($student->first_name) ?>


                                    </td>

                                    <td>
                                          <?= $student->class ?>
                                    </td>

                                    <td>
                                          <?= $student->gender ?>
                                    </td>

                                    <td>
                                          <?= $student->hostel ?>
                                    </td>

                                    <td>

                                          <button
                                                class=" <?php if ($student->status === '0') : ?>bg-red-500/20 text-red-400 <?php else : ?> bg-green-500/20 text-green-400 <?php endif ?> px-2 py-1 rounded-xl statusBtn cursor-pointer hover:scale-[1.05] text-sm"
                                                title="Change student's status"
                                                data-id="<?= htmlspecialchars($student->student_id) ?>"
                                                data-status="<?= htmlspecialchars($student->status) ?>">
                                                <?= $student->status === '1'
                                                                  ? '<span class="flex items-center gap-2">
                                                      <span class="w-2 h-2 rounded-full bg-green-400  animate-pulse"></span>
                                                      Active
                                                </span>'
                                                                  : '<span class="flex items-center gap-2">
                                                      <span class="w-2 h-2 rounded-full bg-red-400 animate-pulse"></span>
                                                      Inactive
                                                </span>'
                                                            ?>
                                          </button>


                                    </td>
                                    </td>
                                    <td class="flex gap-2 items-center py-7">
                                          <button
                                                class="bg-blue-500/20 text-blue-400 px-2 py-1.5 rounded-xl hover:scale-[1.05] transition-all duration-300 cursor-pointer hover:bg-blue-700 hover:text-white editStudent"
                                                title="Edit Student's profile"
                                                data-id="<?= htmlspecialchars($student->id) ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                      class="lucide lucide-square-pen-icon lucide-square-pen">
                                                      <path
                                                            d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                                                      <path
                                                            d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z" />
                                                </svg>
                                          </button>
                                          <button
                                                class="bg-orange-500/20 text-orange-400 px-2 py-1.5 rounded-xl hover:scale-[1.05] transition-all duration-300 cursor-pointer hover:bg-orange-700 hover:text-white viewStudent"
                                                title="View Student's profile"
                                                data-id="<?= htmlspecialchars($student->id) ?>">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                      class="lucide lucide-eye-icon lucide-eye">
                                                      <path
                                                            d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0" />
                                                      <circle cx="12" cy="12" r="3" />
                                                </svg>
                                          </button>
                                          <?php
                                                      $qr_path = __DIR__ . '/../../uploads/qr_codes/' . $student->student_id . '.png';
                                                      if (file_exists($qr_path)): ?>
                                          <a href="../uploads/qr_codes/<?= htmlspecialchars($student->student_id) ?>.png"
                                                download="<?= htmlspecialchars($student->student_id) ?>_qr.png"
                                                class="bg-green-500/20 text-green-400 px-2 py-1.5 rounded-xl hover:scale-[1.05] transition-all duration-300 cursor-pointer hover:bg-green-600 hover:text-white flex items-center"
                                                title="Download QR Code">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                      <rect width="5" height="5" x="3" y="3" rx="1" />
                                                      <rect width="5" height="5" x="16" y="3" rx="1" />
                                                      <rect width="5" height="5" x="3" y="16" rx="1" />
                                                      <path d="M21 16h-3a2 2 0 0 0-2 2v3" />
                                                      <path d="M21 21v.01" />
                                                      <path d="M12 7v3a2 2 0 0 1-2 2H7" />
                                                      <path d="M3 12h.01" />
                                                      <path d="M12 3h.01" />
                                                      <path d="M12 16v.01" />
                                                      <path d="M16 12h1" />
                                                      <path d="M21 12v.01" />
                                                      <path d="M12 21v-1" />
                                                </svg>
                                          </a>
                                          <?php endif; ?>
                                          <!-- <button
                                                            class="bg-red-500/20 text-red-400 px-2 py-1.5 rounded-xl hover:scale-[1.05] transition-all duration-300 cursor-pointer hover:bg-red-700 hover:text-white deleteBtn" title="Delete student's profile"
                                                            data-id="<?= htmlspecialchars($student->student_id) ?>">
                                                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18"
                                                                  viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                                  stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                                  class="lucide lucide-trash2-icon lucide-trash-2">
                                                                  <path d="M10 11v6" />
                                                                  <path d="M14 11v6" />
                                                                  <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6" />
                                                                  <path d="M3 6h18" />
                                                                  <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                            </svg>
                                                      </button> -->
                                    </td>

                              </tr>

                              <?php endforeach; ?>

                              <?php endif; ?>

                        </tbody>
                  </table>
            </div>
      </div>


      <!-- Regististration Modal form -->
      <div class="fixed inset-0 bg-black/70 backdrop-blur-sm items-center justify-center p-4 z-50 hidden h-screen"
            id="form_modal">
            <div
                  class="form-container bg-slate-900 border border-white/10 lg:w-137.5 w-full max-h-[95vh] rounded-3xl shadow-2xl overflow-y-auto">
                  <!-- Header -->
                  <div
                        class="flex items-center justify-between px-6 py-5 border-b border-white/10 sticky top-0 bg-slate-900 rounded-t-3xl z-10">
                        <div class="flex gap-2 items-center">
                              <div class="size-4 bg-blue-400 rounded-full"></div>
                              <h1 class="text-white text-lg md:text-2xl font-bold">Student's Registration Form</h1>
                        </div>

                        <button
                              class="w-10 h-10 rounded-full bg-red-500/20 hover:bg-red-500 hover:text-white text-red-400 transition-all duration-300 flex items-center justify-center text-xl cursor-pointer close_modal"
                              id="modalCloseBtn" data-target="#form_modal">
                              ×
                        </button>
                  </div>

                  <!-- Body -->

                  <form class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6" enctype="multipart/form-data" id="regForm"
                        method="POST">

                        <!-- image field -->
                        <div class="md:col-span-2">
                              <label class="text-sm font-medium text-slate-300 mb-3 block">
                                    Student Passport
                              </label>

                              <div
                                    class="relative border-2 border-dashed border-white/10 hover:border-blue-500/50 bg-slate-800/60 rounded-3xl p-6 transition-all duration-300 group">

                                    <!-- Preview Image -->
                                    <div class="flex flex-col items-center justify-center text-center gap-4">
                                          <img src="https://placehold.co/120x120" id="previewImage"
                                                class="w-32 h-32 rounded-full object-cover border-4 border-white/10 shadow-xl">
                                          <div>
                                                <h3 class="text-white font-medium text-lg">
                                                      Upload Student Photo
                                                </h3>

                                                <p class="text-slate-400 text-sm mt-1">
                                                      PNG, JPG or JPEG
                                                </p>
                                          </div>

                                          <label for="studentImage"
                                                class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-2xl cursor-pointer transition-all duration-300 hover:scale-105 shadow-lg">
                                                Choose Image
                                          </label>

                                          <input type="file" id="studentImage" name="studentImage" accept="image/*"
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
                                    placeholder="Enter student's surname">
                        </div>
                        <!-- first name -->
                        <div class="w-full flex flex-col gap-2">
                              <label for="fname" class="text-sm font-medium text-slate-300">First Name <span
                                          class='text-red-500 ml-1'>*</span></label>
                              <input type="text" name="firstName" id="fname"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                                    placeholder="Enter student's first name">
                        </div>
                        <!-- last name -->
                        <div class="w-full flex flex-col gap-2">
                              <label for="otherName" class="text-sm font-medium text-slate-300">Other Name</label>
                              <input type="text" name="otherName" id="otherName"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                                    placeholder="Enter student's last name">
                        </div>
                        <!-- student's ID -->
                        <div class="w-full flex flex-col gap-2">
                              <label for="sid" class="text-sm font-medium text-slate-300">Student's Unique ID <span
                                          class='text-red-500 ml-1'>*</span></label>
                              <input type="text" name="studentId" id="sid"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                                    placeholder="Enter student's uniq ID" pattern="\d+" title="Numbers only">
                        </div>
                        <!-- student's class -->
                        <div class="w-full flex flex-col gap-2">
                              <label for="class" class="text-sm font-medium text-slate-300">Student's Class <span
                                          class='text-red-500 ml-1'>*</span></label>
                              <select name="class" id="class"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">

                                    <option value="" disabled selected>-- Select Class --</option>
                                    <?php
                                    foreach ($classes as $class): ?>
                                    <option value="<?= htmlspecialchars($class->class) ?>">
                                          <?= htmlspecialchars($class->class) ?>
                                    </option>

                                    <?php endforeach ?>
                              </select>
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
                        <!-- Parent/Guardian Phone -->
                        <div class="w-full flex flex-col gap-2">
                              <label for="parent_guardian_phone"
                                    class="text-sm font-medium text-slate-300">Parent/Guardian Phone <span
                                          class='text-red-500 ml-1'>*</span></label>
                              <input type="text" name="parentPhone" id="parent_guardian_phone"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                                    placeholder="Enter Parent/Guardian Phone">
                        </div>

                        <div class="md:col-span-2 flex justify-end">
                              <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-3 rounded-2xl transition-all duration-300 font-medium shadow-lg hover:scale-105 cursor-pointer w-full"
                                    id="regFormBtn" name="regFormBtn">
                                    Register Student
                              </button>
                        </div>
                  </form>
            </div>
      </div>


      <!-- Edit form -->
      <div class="fixed inset-0 bg-black/70 backdrop-blur-sm items-center justify-center p-4 z-50 <?= ($student_by_id && $action === 'edit') ? 'flex' : 'hidden' ?> h-screen animate-alert"
            id="edit_form_modal">
            <div
                  class="form-container bg-slate-900 border border-white/10 lg:w-137.5 w-full max-h-[95vh] rounded-3xl shadow-2xl overflow-y-auto">
                  <!-- Header -->
                  <div
                        class="flex items-center justify-between px-6 py-5 border-b border-white/10 sticky top-0 bg-slate-900 rounded-t-3xl z-10">
                        <div class="flex gap-2 items-center">
                              <div class="size-4 bg-red-400 rounded-full"></div>
                              <h1 class="text-white text-lg md:text-2xl font-bold">Edit Student</h1>
                        </div>
                        <!-- editCloseBtn -->
                        <button
                              class="w-10 h-10 rounded-full bg-red-500/20 hover:bg-red-500 hover:text-white text-red-400 transition-all duration-300 flex items-center justify-center text-xl cursor-pointer close_modal"
                              id="editCloseBtn" data-target="#edit_form_modal">
                              ×
                        </button>
                  </div>

                  <!-- Body -->

                  <form class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6" enctype="multipart/form-data" id="editForm">

                        <!-- ID -->
                        <input type="hidden" name="id"
                              value="<?= htmlspecialchars((string)($student_by_id->id ?? '')) ?>">

                        <!-- IMAGE -->
                        <div class="md:col-span-2">
                              <label class="text-sm font-medium text-slate-300 mb-3 block">
                                    Student Passport
                              </label>

                              <div
                                    class="relative border-2 border-dashed border-white/10 bg-slate-800/60 rounded-3xl p-6">

                                    <div class="flex flex-col items-center justify-center text-center gap-4">

                                          <img src="<?= ($student_by_id && $student_by_id->profile_photo) ? '../uploads/profile_photos/' . $student_by_id->profile_photo : 'https://placehold.co/120x120' ?>"
                                                id="editPreviewImage"
                                                class="w-32 h-32 rounded-full object-cover border-4 border-white/10 shadow-xl">

                                          <div>
                                                <h3 class="text-white font-medium text-lg">Upload Student Photo</h3>
                                                <p class="text-slate-400 text-sm mt-1">PNG, JPG or JPEG</p>
                                          </div>

                                          <label for="editStudentImage"
                                                class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-2xl cursor-pointer">
                                                Choose Image
                                          </label>

                                          <input type="file" id="editStudentImage" name="studentImage" accept="image/*"
                                                class="hidden">
                                    </div>
                              </div>
                        </div>

                        <!-- SURNAME -->
                        <div class="w-full flex flex-col gap-2">
                              <label class="text-sm font-medium text-slate-300">Surname *</label>
                              <input type="text" name="surname"
                                    value="<?= htmlspecialchars((string)($student_by_id->surname ?? '')) ?>"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white">
                        </div>

                        <!-- FIRST NAME -->
                        <div class="w-full flex flex-col gap-2">
                              <label class="text-sm font-medium text-slate-300">First Name *</label>
                              <input type="text" name="first_name"
                                    value="<?= htmlspecialchars((string)($student_by_id->first_name ?? '')) ?>"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white">
                        </div>

                        <!-- OTHER NAME -->
                        <div class="w-full flex flex-col gap-2">
                              <label class="text-sm font-medium text-slate-300">Other Name</label>
                              <input type="text" name="other_name"
                                    value="<?= htmlspecialchars((string)($student_by_id->other_name ?? '')) ?>"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white">
                        </div>

                        <!-- CLASS -->
                        <div class="w-full flex flex-col gap-2">
                              <label class="text-sm font-medium text-slate-300">Student Class *</label>

                              <select name="student_class"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white">

                                    <option disabled <?= !$student_by_id ? 'selected' : '' ?>>-- Select Class --
                                    </option>

                                    <?php foreach ($classes as $class): ?>
                                    <option value="<?= htmlspecialchars($class->class) ?>"
                                          <?= ($student_by_id && $student_by_id->class == $class->class) ? 'selected' : '' ?>>
                                          <?= htmlspecialchars($class->class) ?>
                                    </option>
                                    <?php endforeach; ?>

                              </select>
                        </div>

                        <!-- GENDER -->
                        <div class="w-full flex flex-col gap-2">
                              <label class="text-sm font-medium text-slate-300">Gender *</label>

                              <select name="gender"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white">
                                    <option disabled <?= !$student_by_id ? 'selected' : '' ?>>-- Select Gender --
                                    </option>
                                    <option value="Male"
                                          <?= ($student_by_id && $student_by_id->gender == 'Male') ? 'selected' : '' ?>>
                                          Male</option>
                                    <option value="Female"
                                          <?= ($student_by_id && $student_by_id->gender == 'Female') ? 'selected' : '' ?>>
                                          Female</option>

                              </select>
                        </div>

                        <!-- HOSTEL -->
                        <div class="w-full flex flex-col gap-2">
                              <label class="text-sm font-medium text-slate-300">Hostel *</label>

                              <select name="hostel"
                                    class="w-full bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white">

                                    <option disabled <?= !$student_by_id ? 'selected' : '' ?>>-- Select hostel --
                                    </option>

                                    <?php foreach ($hostel as $hos): ?>
                                    <option value="<?= htmlspecialchars($hos->hostel) ?>"
                                          <?= ($student_by_id && $student_by_id->hostel == $hos->hostel) ? 'selected' : '' ?>>
                                          <?= htmlspecialchars($hos->hostel) ?>
                                    </option>
                                    <?php endforeach; ?>

                              </select>
                        </div>

                        <!-- BUTTON -->
                        <div class="md:col-span-2 flex justify-end">
                              <button type="submit"
                                    class="bg-blue-600 hover:bg-blue-500 text-white px-8 py-3 rounded-2xl w-full">
                                    Update Student
                              </button>
                        </div>

                  </form>
            </div>
      </div>

      <!-- Students Information Modal -->
      <div class="fixed inset-0 bg-black/70 backdrop-blur-sm items-center justify-center p-4 z-50 <?= ($student_by_id && $action === 'view') ? 'flex' : 'hidden' ?> h-screen animate-alert"
            id="profile_modal">
            <div
                  class="bg-slate-900 border border-white/10 lg:w-[550px] w-full max-h-[95vh] rounded-3xl shadow-2xl overflow-y-auto">
                  <!-- Header -->
                  <div
                        class="flex items-center justify-between px-6 py-5 border-b border-white/10 sticky top-0 bg-slate-900 rounded-t-3xl z-10 w-full">
                        <div class="flex gap-2 items-center">
                              <div class="size-4 bg-green-400 rounded-full"></div>
                              <h1 class="text-white text-lg md:text-2xl font-bold">Student's Information</h1>
                        </div>

                        <button
                              class="w-10 h-10 rounded-full bg-red-500/20 hover:bg-red-500 hover:text-white text-red-400 transition-all duration-300 flex items-center justify-center text-xl cursor-pointer close_modal"
                              id="profileCloseBtn" data-target="#profile_modal">
                              ×
                        </button>
                  </div>
                  <div class="p-6 flex flex-col gap-6">

                        <!-- Profile Header -->
                        <div class="flex flex-col items-center gap-3 pb-6 border-b border-white/10">
                              <?php if (!empty($student_by_id->profile_photo)): ?>
                              <img src="../uploads/profile_photos/<?= $student_by_id->profile_photo ?>"
                                    alt="Profile Photo"
                                    class="w-24 h-24 rounded-full object-cover border-4 border-white/10 shadow-xl">
                              <?php else: ?>
                              <div
                                    class="w-24 h-24 rounded-full bg-linear-to-br from-blue-500 to-blue-700 flex items-center justify-center text-white text-2xl font-bold shadow-xl border-4 border-white/10">
                                    <?= strtoupper(substr($student_by_id->surname, 0, 1) . substr($student_by_id->first_name, 0, 1)) ?>
                              </div>
                              <?php endif; ?>

                              <div class="text-center">
                                    <h2 class="text-white text-xl font-bold">
                                          <?= htmlspecialchars(ucfirst($student_by_id->surname) . ' ' . ucfirst($student_by_id->first_name)) ?>
                                    </h2>
                                    <span
                                          class="text-slate-400 text-sm"><?= htmlspecialchars($student_by_id->student_id) ?></span>
                              </div>

                              <!-- Status Badge -->
                              <span
                                    class="px-4 py-1 rounded-full text-xs font-semibold <?= $student_by_id->status === '1' ? 'bg-green-500/20 text-green-400' : 'bg-red-500/20 text-red-400' ?>">
                                    <?= $student_by_id->status === '1' ? '● Active' : '● Inactive' ?>
                              </span>
                        </div>

                        <!-- Info Grid -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                              <?php
                              $fields = [
                                    ['label' => 'Surname',     'icon' => 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2',                          'value' => $student_by_id->surname],
                                    ['label' => 'First Name',  'icon' => 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2',                          'value' => $student_by_id->first_name],
                                    ['label' => 'Other Name',  'icon' => 'M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2',                          'value' => $student_by_id->other_name ?: '—'],
                                    ['label' => 'Student ID',  'icon' => 'M4 7h16M4 12h16M4 17h7',                                              'value' => $student_by_id->student_id],
                                    ['label' => 'Class',       'icon' => 'M12 20h9M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z',   'value' => $student_by_id->class],
                                    ['label' => 'Gender',      'icon' => 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z',                        'value' => $student_by_id->gender],
                                    ['label' => 'Hostel Block', 'icon' => 'M10 20v-6h4v6h5v-8h3L12 3 2 12h3v8z',                    'value' => html_entity_decode($student_by_id->hostel)],
                                    ['label' => 'Hostel Parent', 'icon' => 'M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z',                    'value' => html_entity_decode($student_by_id->hostel_parent)],
                                    ['label' => 'Parent Phone', 'icon' => 'M22 16.92V19a2 2 0 0 1-2.18 2A19.86 19.86 0 0 1 3 4.18 2 2 0 0 1 5 2h2.09a2 2 0 0 1 2 1.72c.12.86.32 1.7.58 2.5a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.58-1.13a2 2 0 0 1 2.11-.45c.8.26 1.64.46 2.5.58A2 2 0 0 1 22 16.92z',                    'value' => html_entity_decode($student_by_id->parent_phone)],
                              ];
                              ?>

                              <?php foreach ($fields as $field): ?>
                              <div
                                    class="bg-slate-800/50 border border-white/5 rounded-2xl p-4 flex items-start gap-3 hover:border-blue-500/30 hover:bg-slate-800 transition-all duration-200">
                                    <div class="mt-0.5 p-2 bg-blue-500/10 rounded-lg text-blue-400 shrink-0">
                                          <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path d="<?= $field['icon'] ?>" />
                                                <circle cx="12" cy="7" r="4" />
                                          </svg>
                                    </div>
                                    <div class="flex flex-col gap-0.5 min-w-0">
                                          <span
                                                class="text-xs text-slate-500 uppercase tracking-widest"><?= $field['label'] ?></span>
                                          <span
                                                class="text-white font-medium text-sm truncate"><?= htmlspecialchars(html_entity_decode((string)$field['value'])) ?></span>
                                    </div>
                              </div>
                              <?php endforeach; ?>

                        </div>
                  </div>
            </div>


      </div>

      <?php if (!$isAjax): ?>
      <?php require "../includes/footer.php"; ?>
      <?php endif; ?>

      <!-- scripts -->
      <script>
      $("#addStudentBtn").off('click').on('click', () => {
            $("#form_modal").removeClass("hidden").addClass("flex animate-alert");
      });

      // Edit photo preview
      $("#studentImage").on("change", function(e) {
            const file = e.target.files[0];
            if (file) {
                  const reader = new FileReader();
                  reader.onload = function(event) {
                        $("#previewImage").attr("src", event.target.result);
                  };
                  reader.readAsDataURL(file);
            }
      });
      $("#editStudentImage").on("change", function(e) {
            const file = e.target.files[0];
            if (file) {
                  const reader = new FileReader();
                  reader.onload = function(event) {
                        $("#editPreviewImage").attr("src", event.target.result);
                  };
                  reader.readAsDataURL(file);
            }
      });
      </script>