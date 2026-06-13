<?php
date_default_timezone_set('Africa/Lagos');

include __DIR__ . "/../../includes/autoloader.inc.php";
include __DIR__ . "/../../connection/db.php";

$conn = (new Connection())->getConnection();
$today = date('Y-m-d');

$stmt = $conn->prepare("
      SELECT s.*, 
             a.time_in, 
             a.time_out, 
             a.status AS attendance_status
      FROM students s
      LEFT JOIN attendance a 
            ON s.student_id = a.student_id 
            AND a.date = :today
      WHERE s.status = '1'
      ORDER BY s.id ASC
");
$stmt->execute([':today' => $today]);
$students = $stmt->fetchAll(PDO::FETCH_OBJ);
?>

<script src="https://unpkg.com/html5-qrcode"></script>


<!-- Mode Selector -->
<div
      class="flex flex-col md:flex-row md:items-center gap-4 bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-3xl p-6 shadow-lg">
      <button
            class="modeBtn active-mode px-6 py-3 rounded-2xl bg-blue-600 text-white font-medium cursor-pointer transition-all duration-300"
            data-mode="manual">
            Manual List
      </button>
      <button
            class="modeBtn px-6 py-3 rounded-2xl bg-slate-800 text-slate-400 font-medium cursor-pointer transition-all duration-300"
            data-mode="id_input">
            Student ID Input
      </button>
      <button
            class="modeBtn px-6 py-3 rounded-2xl bg-slate-800 text-slate-400 font-medium cursor-pointer transition-all duration-300"
            data-mode="qr_scan">
            QR Code Scan
      </button>
</div>

<!-- Mode Panels -->

<!-- Manual List -->
<div class="mt-8 bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-3xl p-6 overflow-hidden shadow-xl mode-panel overflow-x-auto"
      id="mode_manual">
      <table class="w-full min-w-225">
            <thead>
                  <tr class="border-b border-white/10 text-slate-400 text-sm">
                        <th class="text-left py-4">Profile Photo</th>
                        <th class="text-left py-4">Student ID</th>
                        <th class="text-left py-4">Full Name</th>
                        <th class="text-left py-4">Class</th>
                        <th class="text-left py-4">Time In</th>
                        <th class="text-left py-4">Time Out</th>
                        <th class="text-left py-4">Status</th>
                  </tr>
            </thead>
            <tbody>
                  <?php if (empty($students)): ?>

                  <tr>
                        <td colspan="7" class="py-20 text-center">
                              <h2 class="text-2xl font-bold text-white mb-2">
                                    No Student Found
                              </h2>

                              <p class="text-slate-400">
                                    Registered students will appear here.
                              </p>
                        </td>
                  </tr>

                  <?php else: ?>
                  <?php foreach ($students as $student): ?>
                  <tr data-id="<?= htmlspecialchars($student->student_id) ?>" class="border-b border-white/5">
                        <td class="py-4 text-white">
                              <img class="rounded-full size-10 border border-white/10"
                                    src="../uploads/profile_photos/<?= $student->profile_photo ?>">
                        </td>
                        <td class="py-4 text-white"><?= htmlspecialchars($student->student_id) ?></td>
                        <td class="py-4 text-white"><?= htmlspecialchars("$student->surname $student->first_name") ?>
                        </td>
                        <td class="py-4 text-slate-400"><?= htmlspecialchars($student->class) ?></td>
                        <td class="py-4">
                              <button class="attendanceBtn px-4 py-2 rounded-xl transition-all duration-300 cursor-pointer
            <?= ($student->time_in || ($student->attendance_status && $student->attendance_status !== 'Present')) 
                  ? 'bg-blue-500/20 text-blue-400 opacity-50 cursor-not-allowed' 
                  : 'bg-blue-500/20 text-blue-400 hover:bg-blue-500 hover:text-white' ?>"
                                    data-id="<?= htmlspecialchars($student->student_id) ?>" data-action="time_in"
                                    <?= ($student->time_in || ($student->attendance_status && $student->attendance_status !== 'Present')) ? 'disabled' : '' ?>>
                                    <?php
                  if ($student->time_in) {
                        echo date('h:i A', strtotime($student->time_in));
                  } elseif ($student->attendance_status && $student->attendance_status !== 'Present') {
                        echo $student->attendance_status; // ✅ shows Absent, Late, Excused
                  } else {
                        echo 'Time In';
                  }
            ?>
                              </button>
                        </td>

                        <td class="py-4">
                              <button class="attendanceBtn px-4 py-2 rounded-xl transition-all duration-300 cursor-pointer
            <?= (!$student->time_in || $student->time_out || ($student->attendance_status && $student->attendance_status !== 'Present')) 
                  ? 'bg-orange-500/20 text-orange-400 opacity-50 cursor-not-allowed' 
                  : 'bg-orange-500/20 text-orange-400 hover:bg-orange-500 hover:text-white' ?>"
                                    data-id="<?= htmlspecialchars($student->student_id) ?>" data-action="time_out"
                                    <?= (!$student->time_in || $student->time_out || ($student->attendance_status && $student->attendance_status !== 'Present')) ? 'disabled' : '' ?>>
                                    <?php
                  if ($student->time_out) {
                        echo date('h:i A', strtotime($student->time_out));
                  } elseif ($student->attendance_status && $student->attendance_status !== 'Present') {
                        echo $student->attendance_status; // ✅ shows Absent, Late, Excused
                  } else {
                        echo 'Time Out';
                  }
            ?>
                              </button>
                        </td>

                        <td class="py-4">
                              <select
                                    class="statusSelect bg-slate-800 border border-white/10 rounded-xl px-3 py-2 text-white text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                                    data-id="<?= htmlspecialchars($student->student_id) ?>">
                                    <option value="" disabled <?= !$student->attendance_status ? 'selected' : '' ?>>--
                                          Set Status --</option>
                                    <option value="Present"
                                          <?= $student->attendance_status === 'Present' ? 'selected' : '' ?>>✅ Present
                                    </option>
                                    <option value="Absent"
                                          <?= $student->attendance_status === 'Absent' ? 'selected' : '' ?>>❌ Absent
                                    </option>
                                    <option value="Late"
                                          <?= $student->attendance_status === 'Late' ? 'selected' : '' ?>>⏰ Late
                                    </option>
                                    <option value="Excused"
                                          <?= $student->attendance_status === 'Excused' ? 'selected' : '' ?>>📋 Excused
                                    </option>
                              </select>

                        </td>
                  </tr>
                  <?php endforeach ?>
                  <?php endif ?>
            </tbody>
      </table>
</div>

<!-- Student ID Input -->
<div class="mode-panel hidden" id="mode_id_input">
      <div class="max-w-md mx-auto text-center">
            <h2 class="text-white text-2xl font-bold mb-6">Enter Student ID</h2>
            <div class="flex gap-4">
                  <input type="text" id="manualStudentId"
                        class="flex-1 bg-slate-800 border border-white/10 rounded-2xl px-4 py-3 text-white placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter student ID...">
                  <button id="manualSubmitBtn"
                        class="bg-blue-600 hover:bg-blue-500 text-white px-6 py-3 rounded-2xl transition-all duration-300 cursor-pointer">
                        Submit
                  </button>
            </div>
            <!-- Result card -->
            <div id="idInputResult" class="hidden mt-6 bg-slate-800 border border-white/10 rounded-3xl p-6">
            </div>
      </div>
</div>

<!-- QR Scan -->
<div class="mode-panel hidden" id="mode_qr_scan">
      <div class="max-w-md mx-auto text-center">
            <h2 class="text-white text-2xl font-bold mb-6">Scan Student QR Code</h2>
            <div id="qr_reader" class="rounded-3xl overflow-hidden border border-white/10"></div>
            <div id="qrResult" class="hidden mt-6 bg-slate-800 border border-white/10 rounded-3xl p-6">
            </div>
      </div>
</div>


<script type="text/javascript" src="../assets/scripts/main.js"></script>