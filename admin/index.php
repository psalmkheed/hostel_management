<?php

declare(strict_types=1);
session_start();

if (!isset($_SESSION['username'])) {
      header("Location: ../login.php");
      exit;
}

unset($_SESSION['login']);

require __DIR__ . "/../connection/db.php";
require __DIR__ . "/../includes/autoloader.inc.php";

const BASE_URL = "/hostel_attendance/";

$school = [
      'name'         => 'Do-Estdot International School',
      'tagline'      => 'Service & Humanity',
      'address'      => '14/16, Ifelodun Street, Idimu, Lagos',
      'phone_number' => '+2348078097874',
      'logo'         => 'assets/images/dd-logo.png'
];

$hostels = [
      'boys_regular'  => "Boy's Hostel (Regular)",
      'girls_regular' => "Girl's Hostel (Regular)",
      'boys_special'  => "Boy's Hostel (Special)",
      'girls_special' => "Girl's Hostel (Special)",
];

$sc   = new StudentController();
$conn = (new Connection())->getConnection();

// ── Chart data: last 7 days ───────────────────────────────────
$week_data = [];
for ($i = 6; $i >= 0; $i--) {
      $date  = date('Y-m-d', strtotime("-$i days"));
      $label = date('D d',   strtotime("-$i days"));
      $stmt  = $conn->prepare("SELECT COUNT(*) FROM attendance WHERE status = ? AND date = ?");

      $stmt->execute(['Present', $date]);
      $present = (int) $stmt->fetchColumn();

      $stmt->execute(['Absent', $date]);
      $absent = (int) $stmt->fetchColumn();

      $week_data[] = [
            'label' => $label,
            'present' => $present,
            'absent' => $absent
      ];
}

// ── Today breakdown ───────────────────────────────────────────
$today          = date('Y-m-d');
$today_present  = $sc->getStudentCount('attendance', ['status' => 'Present', 'date' => $today]);

$today_absent   = $sc->getStudentCount('attendance', ['status' => 'Absent',  'date' => $today]);

// ── Stat cards ────────────────────────────────────────────────
$stats = [
      ['label' => 'Total Students',  'color' => 'blue',  'value' => $sc->getStudentCount('students', ['status' => '1'])],
      ['label' => 'Male Students',   'color' => 'sky',   'value' => $sc->getStudentCount('students', ['gender' => 'Male',   'status' => '1'])],
      ['label' => 'Female Students', 'color' => 'pink',  'value' => $sc->getStudentCount('students', ['gender' => 'Female', 'status' => '1'])],
      ['label' => 'Present Today',   'color' => 'green', 'value' => $today_present],
      ['label' => 'Absent Today',    'color' => 'red',   'value' => $today_absent],
];

// ── Hostel counts ─────────────────────────────────────────────
$hostel_counts = [
      "Boy's Regular"  => $sc->getStudentCount('students', ['gender' => 'Male',   'hostel' => $hostels['boys_regular'],  'status' => '1']),
      "Girl's Regular" => $sc->getStudentCount('students', ['gender' => 'Female', 'hostel' => $hostels['girls_regular'], 'status' => '1']),
      "Boy's Special"  => $sc->getStudentCount('students', ['gender' => 'Male',   'hostel' => $hostels['boys_special'],  'status' => '1']),
      "Girl's Special" => $sc->getStudentCount('students', ['gender' => 'Female', 'hostel' => $hostels['girls_special'], 'status' => '1']),
];

$hostel_meta = [
      "Boy's Regular"  => ['color' => 'blue',   'icon' => 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z'],
      "Girl's Regular" => ['color' => 'pink',   'icon' => 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z'],
      "Boy's Special"  => ['color' => 'violet', 'icon' => 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z'],
      "Girl's Special" => ['color' => 'rose',   'icon' => 'M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z'],
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
      <meta charset="UTF-8">
      <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <link href="../assets/css/output.css" rel="stylesheet">
      <link href="../assets/css/style.css" rel="stylesheet">
      <link rel="shortcut icon" href="../<?= $school['logo'] ?>" type="image/x-icon">
      <script>
      window.APP_URL = "<?= BASE_URL ?>";
      </script>
      <script src="../assets/scripts/jquery.js"></script>
      <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
      <title><?= strtoupper(html_entity_decode($school['name'])) ?> - <?= ucfirst($_SESSION['username']) ?> Dashboard
      </title>
</head>

<body class="overflow-x-hidden">
      <div class="min-h-screen bg-slate-950 text-white flex">

            <!-- ── Sidebar ───────────────────────────────────────────── -->
            <aside
                  class="md:w-60 min-h-screen bg-slate-900/70 backdrop-blur-xl border-r border-white/10 p-5 hidden md:flex flex-col justify-start">
                  <div class="sticky top-5">
                        <div class="flex items-center gap-3 mb-10">
                              <img src="../<?= $school['logo'] ?>" class="size-10" alt="logo">
                              <div>
                                    <h2 class="text-2xl font-bold tracking-wide text-white">
                                          <?= strtoupper(explode(' ', $school['name'])[0]) ?>
                                    </h2>
                                    <p class="text-xs text-slate-400"><?= $school['tagline'] ?></p>
                              </div>
                        </div>

                        <ul class="flex gap-2 flex-col">
                              <?php
                              $nav = [
                                    ['id' => 'list_home',       'label' => 'Home',             'icon' => '<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-6a2 2 0 0 1 2.582 0l7 6A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>'],
                                    ['id' => 'list_record',     'label' => "Student's Record", 'icon' => '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5V19A9 3 0 0 0 21 19V5"/><path d="M3 12A9 3 0 0 0 21 12"/>'],
                                    ['id' => 'staff_record', 'label' => 'Staff Record',  'icon' => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>'],
                                    ['id' => 'list_attendance', 'label' => 'Mark Attendance',  'icon' => '<path d="M13 5h8"/><path d="M13 12h8"/><path d="M13 19h8"/><path d="m3 17 2 2 4-4"/><path d="m3 7 2 2 4-4"/>'],
                              ];
                              foreach ($nav as $item): ?>
                              <li class="group flex items-center gap-3 px-4 py-3 rounded-2xl bg-white/5 hover:bg-blue-600 transition-all duration-300 cursor-pointer border border-transparent hover:border-blue-400/30"
                                    id="<?= $item['id'] ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                          fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round">
                                          <?= $item['icon'] ?>
                                    </svg>
                                    <?= $item['label'] ?>
                              </li>
                              <?php endforeach; ?>
                        </ul>
                  </div>
            </aside>

            <!-- ── Right panel ───────────────────────────────────────── -->
            <div class="flex-1 min-w-0">

                  <!-- Navbar -->
                  <nav
                        class="w-full bg-slate-900/70 backdrop-blur-xl border-b border-white/10 flex justify-between items-center px-6 py-4 sticky top-0 z-50 flex-wrap gap-3">
                        <div class="flex gap-5 items-center">
                              <div class="size-8 bg-white cursor-pointer hover:bg-white/20 transition-all duration-300 flex items-center justify-center"
                                    id="menuBtn">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                          fill="none" stroke="#00142e" stroke-width="2" stroke-linecap="round"
                                          stroke-linejoin="round">
                                          <path d="M4 5h16" />
                                          <path d="M4 12h16" />
                                          <path d="M4 19h16" />
                                    </svg>
                              </div>
                              <div>
                                    <h3 class="text-lg font-medium text-slate-200">
                                          Welcome, <span
                                                class="font-bold"><?= strtoupper(htmlspecialchars($_SESSION['username'] ?? '')) ?></span>
                                    </h3>
                                    <p class="text-sm text-slate-400"><?= date('l, F j, Y h:i A') ?></p>
                              </div>
                        </div>

                        <div class="flex gap-3 md:w-87.5 relative" id="searchWrapper">
                              <input type="search"
                                    class="border border-white/10 bg-slate-800 rounded-2xl px-4 w-full text-white placeholder:text-sm placeholder:text-slate-500 focus:outline-none focus:ring-2 focus:ring-blue-500 py-2"
                                    id="searchInput" placeholder="Search student..." autocomplete="off">
                              <button class="bg-green-500/20 text-green-400 border border-green-500/30 px-5 py-2 rounded-2xl
                   hover:bg-green-500 hover:text-white transition-all duration-300 cursor-pointer"
                                    id="searchBtn">Search</button>
                        </div>

                        <button
                              class="bg-red-500/20 text-red-400 border border-red-500/30 px-5 py-2 rounded-2xl hover:bg-red-500 hover:text-white transition-all duration-300 cursor-pointer flex-1 md:flex-none"
                              id="logOutBtn">Logout</button>
                  </nav>

                  <!-- Main -->
                  <main class="p-6 md:p-8 space-y-10 w-full overflow-y-auto" id="main-container">

                        <div>
                              <h1 class="text-3xl font-bold text-white">Dashboard Overview</h1>
                              <p class="text-slate-400 mt-1">Monitor hostel attendance and student activities.</p>
                        </div>

                        <!-- ── Stat Cards ── -->
                        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4">
                              <?php foreach ($stats as $stat): ?>
                              <div
                                    class="bg-slate-900/60 backdrop-blur-xl border border-white/10 rounded-3xl p-5 hover:-translate-y-1 transition-all duration-300 shadow-lg">
                                    <div class="h-1 w-full bg-<?= $stat['color'] ?>-500 rounded-full mb-4"></div>
                                    <p class="text-sm text-slate-400 font-medium"><?= $stat['label'] ?></p>
                                    <h2 class="text-4xl font-bold text-<?= $stat['color'] ?>-400 mt-1">
                                          <?= $stat['value'] ?></h2>
                              </div>
                              <?php endforeach; ?>
                        </div>

                        <!-- ── Hostel Cards ── -->
                        <div>
                              <h2 class="text-xl font-semibold text-slate-400 mb-4">Students by Hostel</h2>
                              <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                                    <?php foreach ($hostel_counts as $name => $count):
                                          $meta = $hostel_meta[$name]; ?>
                                    <div
                                          class="bg-slate-900/60 border border-white/10 rounded-3xl p-5 hover:-translate-y-1 transition-all duration-300 flex items-center gap-4">
                                          <div
                                                class="p-3 bg-<?= $meta['color'] ?>-500/10 rounded-2xl text-<?= $meta['color'] ?>-400 shrink-0">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                                                      viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                      stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                      <path d="<?= $meta['icon'] ?>" />
                                                </svg>
                                          </div>
                                          <div>
                                                <p class="text-xs text-slate-500 uppercase tracking-widest"><?= $name ?>
                                                </p>
                                                <h3 class="text-3xl font-bold text-<?= $meta['color'] ?>-400">
                                                      <?= $count ?></h3>
                                          </div>
                                    </div>
                                    <?php endforeach; ?>
                              </div>
                        </div>

                        <!-- ── Charts ── -->
                        <div>
                              <h2 class="text-xl font-semibold text-slate-400 mb-4">Analytics</h2>
                              <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                                    <div class="lg:col-span-2 bg-slate-900/60 border border-white/10 rounded-3xl p-6">
                                          <h3 class="text-white font-semibold mb-1">Daily Attendance — Last 7 Days</h3>
                                          <p class="text-slate-500 text-sm mb-5">Present vs Absent per day</p>
                                          <canvas id="weeklyChart" height="110"></canvas>
                                    </div>

                                    <div class="bg-slate-900/60 border border-white/10 rounded-3xl p-6 flex flex-col">
                                          <h3 class="text-white font-semibold mb-1">Today's Breakdown</h3>
                                          <p class="text-slate-500 text-sm mb-5">Present vs Absent</p>
                                          <div class="flex-1 flex items-center justify-center">
                                                <canvas id="todayChart" style="max-height:220px"></canvas>
                                          </div>
                                          <div class="flex justify-center gap-6 mt-4 text-sm">
                                                <span class="flex items-center gap-2 text-green-400">
                                                      <span
                                                            class="w-3 h-3 rounded-full bg-green-400 inline-block"></span>
                                                      Present (<?= $today_present ?>)
                                                </span>
                                                <span class="flex items-center gap-2 text-red-400">
                                                      <span class="w-3 h-3 rounded-full bg-red-400 inline-block"></span>
                                                      Absent (<?= $today_absent ?>)
                                                </span>
                                          </div>
                                    </div>

                                    <div class="lg:col-span-3 bg-slate-900/60 border border-white/10 rounded-3xl p-6">
                                          <h3 class="text-white font-semibold mb-1">Students per Hostel</h3>
                                          <p class="text-slate-500 text-sm mb-5">Active student distribution across
                                                hostels</p>
                                          <canvas id="hostelChart" height="80"></canvas>
                                    </div>

                              </div>
                        </div>

                  </main>
            </div>
      </div>

      <!-- Sidebar Overlay -->
      <div id="sidebarOverlay" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm z-60"></div>

      <!-- Search Modal -->
      <div class="fixed inset-0 bg-black/70 backdrop-blur-sm items-start justify-center p-4 pt-24 z-50 hidden"
            id="searchModal">
            <div
                  class="bg-slate-900 border border-white/10 rounded-3xl shadow-2xl w-full max-w-2xl max-h-[70vh] flex flex-col overflow-hidden">

                  <!-- Header -->
                  <div class="flex items-center justify-between px-6 py-4 border-b border-white/10 shrink-0">
                        <div class="flex items-center gap-2">
                              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                                    fill="none" stroke="#94a3b8" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.3-4.3" />
                              </svg>
                              <span class="text-slate-400 text-sm" id="searchResultCount">Type to search...</span>
                        </div>
                        <button class="w-8 h-8 rounded-full bg-red-500/20 hover:bg-red-500 text-red-400 hover:text-white
                           transition-all duration-300 flex items-center justify-center text-lg cursor-pointer"
                              id="searchModalClose">×</button>
                  </div>

                  <!-- Results -->
                  <div class="overflow-y-auto flex-1 p-4" id="searchResults">
                        <div class="flex flex-col items-center justify-center py-16 text-slate-500 gap-3">
                              <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <circle cx="11" cy="11" r="8" />
                                    <path d="m21 21-4.3-4.3" />
                              </svg>
                              <p class="text-sm">Search by student name or ID</p>
                        </div>
                  </div>

            </div>
      </div>

      <?php require "includes/footer.php"; ?>

      <script>
      Chart.defaults.color = '#94a3b8';
      Chart.defaults.borderColor = 'rgba(255,255,255,0.05)';
      Chart.defaults.font.family = 'inherit';
      const gridColor = 'rgba(255,255,255,0.05)';

      // Weekly line chart
      const weekLabels = <?= json_encode(array_column($week_data, 'label')) ?>;
      const weekPresent = <?= json_encode(array_column($week_data, 'present')) ?>;
      const weekAbsent = <?= json_encode(array_column($week_data, 'absent')) ?>;
      new Chart($('#weeklyChart'), {

            type: 'line',
            data: {
                  labels: weekLabels,
                  datasets: [{
                              label: 'Present',
                              data: weekPresent,
                              borderColor: '#22c55e',
                              backgroundColor: 'rgba(34,197,94,0.08)',
                              tension: 0.4,
                              fill: true,
                              pointBackgroundColor: '#22c55e',
                              pointRadius: 4,
                        },
                        {
                              label: 'Absent',
                              data: weekAbsent,
                              borderColor: '#ef4444',
                              backgroundColor: 'rgba(239,68,68,0.08)',
                              tension: 0.4,
                              fill: true,
                              pointBackgroundColor: '#ef4444',
                              pointRadius: 4,
                        }
                  ]
            },
            options: {
                  responsive: true,
                  plugins: {
                        legend: {
                              position: 'top'
                        }
                  },
                  scales: {
                        x: {
                              grid: {
                                    color: gridColor
                              }
                        },
                        y: {
                              grid: {
                                    color: gridColor
                              },
                              beginAtZero: true,
                              ticks: {
                                    stepSize: 1
                              }
                        }
                  }
            }
      });

      // Today doughnut
      new Chart(document.getElementById('todayChart'), {
            type: 'doughnut',
            data: {
                  labels: ['Present', 'Absent'],
                  datasets: [{
                        data: [<?= $today_present ?>, <?= $today_absent ?>],
                        backgroundColor: ['rgba(34,197,94,0.7)', 'rgba(239,68,68,0.7)'],
                        borderColor: ['#22c55e', '#ef4444'],
                        borderWidth: 2,
                        hoverOffset: 6,
                  }]
            },
            options: {
                  responsive: true,
                  cutout: '70%',
                  plugins: {
                        legend: {
                              display: false
                        }
                  }
            }
      });

      // Hostel line chart
      new Chart(document.getElementById('hostelChart'), {
            type: 'line',
            data: {
                  labels: <?= json_encode(array_keys($hostel_counts)) ?>,
                  datasets: [{
                        label: 'Students',
                        data: <?= json_encode(array_values($hostel_counts)) ?>,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59,130,246,0.1)',
                        tension: 0.4,
                        fill: true,
                        pointBackgroundColor: '#3b82f6',
                        pointRadius: 6,
                        pointHoverRadius: 8,
                  }]
            },
            options: {
                  responsive: true,
                  plugins: {
                        legend: {
                              display: false
                        }
                  },
                  scales: {
                        x: {
                              grid: {
                                    color: gridColor
                              }
                        },
                        y: {
                              grid: {
                                    color: gridColor
                              },
                              beginAtZero: true,
                              ticks: {
                                    stepSize: 1
                              }
                        }
                  }
            }
      });

      // ── Search ───────────────────────────────────────────────────
      let searchTimeout = null;

      function openSearchModal() {
            $('#searchModal').removeClass('hidden').addClass('flex');
      }

      function closeSearchModal() {
            $('#searchModal').removeClass('flex').addClass('hidden');
            $('#searchInput').val('');
            resetSearchResults();
      }

      function resetSearchResults() {
            $('#searchResultCount').text('Type to search...');
            $('#searchResults').html(`
        <div class="flex flex-col items-center justify-center py-16 text-slate-500 gap-3">
            <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                 fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>
            </svg>
            <p class="text-sm">Search by student name or ID</p>
        </div>
    `);
      }

      function renderResults(students) {
            if (!students.length) {
                  $('#searchResults').html(`
            <div class="flex flex-col items-center justify-center py-16 text-slate-500 gap-3">
                <svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"
                     fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                    <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                <p class="text-sm">No students found</p>
            </div>
        `);
                  return;
            }

            const rows = students.map(s => {
                  const name =
                        `${s.surname} ${s.first_name}${s.other_name ? ' ' + s.other_name : ''}`;
                  const initials = (s.surname[0] + s.first_name[0]).toUpperCase();
                  const avatar = s.profile_photo ?
                        `<img src="../uploads/profile_photos/${s.profile_photo}"
                    class="w-10 h-10 rounded-full object-cover border border-white/10 shrink-0">` :
                        `<div class="w-10 h-10 rounded-full bg-blue-600 flex items-center justify-center
                           font-bold text-white text-sm shrink-0">${initials}</div>`;

                  const status = s.status === '1' ?
                        `<span class="px-2 py-0.5 rounded-full text-xs bg-green-500/20 text-green-400">Active</span>` :
                        `<span class="px-2 py-0.5 rounded-full text-xs bg-red-500/20 text-red-400">Inactive</span>`;

                  return `
            <div class="flex items-center gap-4 px-4 py-3 rounded-2xl hover:bg-white/5
                        transition-all duration-200 cursor-pointer group search-result-row"
                 data-id="${s.id}">
                ${avatar}
                <div class="flex-1 min-w-0">
                    <p class="text-white font-medium text-sm truncate">${name}</p>
                    <p class="text-slate-500 text-xs">${s.student_id} · ${s.class} · ${s.hostel}</p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    ${status}
                    <div class="flex gap-1 opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                        <button class="p-1.5 rounded-lg bg-blue-500/20 text-blue-400 hover:bg-blue-500 hover:text-white
                                       transition-all duration-200 editStudent" 
                                data-id="${s.id}" title="Edit">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.375 2.625a1 1 0 0 1 3 3l-9.013 9.014a2 2 0 0 1-.853.505l-2.873.84a.5.5 0 0 1-.62-.62l.84-2.873a2 2 0 0 1 .506-.852z"/>
                            </svg>
                        </button>
                        <button class="p-1.5 rounded-lg bg-orange-500/20 text-orange-400 hover:bg-orange-500 hover:text-white
                                       transition-all duration-200 viewStudent"
                                data-id="${s.id}" title="View">
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        `;
            }).join('');

            $('#searchResults').html(`<div class="flex flex-col gap-1">${rows}</div>`);
      }

      function doSearch(q) {
            if (q.length < 2) {
                  resetSearchResults();
                  return;
            }

            $('#searchResultCount').text('Searching...');
            $('#searchResults').html(`
        <div class="flex items-center justify-center py-16 text-slate-500 gap-3">
            <span class="w-5 h-5 border-2 border-slate-600 border-t-blue-400 rounded-full animate-spin"></span>
            <span class="text-sm">Searching...</span>
        </div>
    `);

            $.ajax({
                  url: window.APP_URL + 'api/search.php',
                  method: 'GET',
                  dataType: 'json',
                  data: {
                        q
                  },
                  success: function(res) {
                        if (res.status === 'success') {
                              const count = res.count;
                              $('#searchResultCount').text(
                                    count === 0 ? 'No results' :
                                    `${count} student${count > 1 ? 's' : ''} found`
                              );
                              renderResults(res.data);
                        } else {
                              resetSearchResults();
                        }
                  },
                  error: function() {
                        $('#searchResultCount').text('Search failed');
                  }
            });
      }

      // Trigger on typing (debounced)
      $(document).on('input', '#searchInput', function() {
            const q = $(this).val().trim();
            clearTimeout(searchTimeout);
            if (q.length >= 2) {
                  openSearchModal();
                  searchTimeout = setTimeout(() => doSearch(q), 350);
            } else {
                  resetSearchResults();
            }
      });

      // Trigger on button click
      $(document).off('click', '#searchBtn').on('click', '#searchBtn', function() {
            const q = $('#searchInput').val().trim();
            if (q.length < 2) return;
            openSearchModal();
            doSearch(q);
      });

      // Close modal
      $(document).off('click', '#searchModalClose').on('click', '#searchModalClose', closeSearchModal);

      // Close on backdrop click
      $(document).off('click', '#searchModal').on('click', '#searchModal', function(e) {
            if ($(e.target).is('#searchModal')) closeSearchModal();
      });

      // Close on Escape
      $(document).on('keydown', function(e) {
            if (e.key === 'Escape') closeSearchModal();
      });

      // Auth
      $(document).off('click', '#logOutBtn').on('click', '#logOutBtn', function() {
            $("#logoutModal").removeClass("hidden").addClass("flex");
      });
      $(document).off('click', '#cancelLogout').on('click', '#cancelLogout', function() {
            $("#logoutModal").removeClass("flex").addClass("hidden");
      });
      $(document).off('click', '#confirmLogout').on('click', '#confirmLogout', function() {
            window.location.href = "../connection/logout.php";
      });
      </script>
</body>

</html>