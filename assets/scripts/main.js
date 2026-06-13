$(function () {

      const BASE_URL = window.APP_URL || '/';

      const $mc = $("#main-container");

      // Sidebar Navs
      // home button
      $(document).off('click', '#list_home').on('click', '#list_home', (e) => {
            e.preventDefault();
            ($mc).load('index.php #main-container > *');
      });

      // record button
      $(document).off('click', '#list_record').on('click', '#list_record', (e) => {
            e.preventDefault();
            ($mc).load(BASE_URL + "admin/pages/record.php");
      });

      // staff record button
      $(document).off('click', '#staff_record').on('click', '#staff_record', (e) => {
            e.preventDefault();
            ($mc).load(BASE_URL + "admin/pages/staff_record.php");
      });

      // attendance button
      $(document).off('click', '#list_attendance').on('click', '#list_attendance', (e) => {
            e.preventDefault();
            ($mc).load(BASE_URL + "admin/pages/log_student.php");
      });

      // Toast Alert
      function showToast(message, type = "error") {
            const existing = document.getElementById("toast");
            if (existing) existing.remove();

            const colors = {
                  error: {
                        bg: "#ef4444",
                        icon: "❌"
                  },
                  success: { bg: "#22c55e", icon: "✔️" },
                  warning: { bg: "#f97316", icon: "⚠️" },
                  info: {
                        bg: "#3b82f6",
                        icon: "❔"
                  }
            };

            const { bg, icon } = colors[type] || colors.error;

            const toast = document.createElement("div");
            toast.id = "toast";
            toast.innerHTML = `<span>${icon}</span> ${message}`;

            Object.assign(toast.style, {
                  position: "fixed",
                  top: "20px",
                  right: "20px",
                  background: bg,
                  color: "#fff",
                  padding: "12px 20px",
                  borderRadius: "8px",
                  fontSize: "14px",
                  fontFamily: "sans-serif",
                  display: "flex",
                  alignItems: "center",
                  gap: "8px",
                  boxShadow: "0 4px 12px rgba(0,0,0,0.15)",
                  zIndex: "9999",
                  opacity: "0",
                  transition: "opacity 0.3s ease"
            });

            document.body.appendChild(toast);

            // Fade in
            requestAnimationFrame(() => toast.style.opacity = "1");

            // Fade out and remove after 3 seconds
            setTimeout(() => {
                  toast.style.opacity = "0";
                  setTimeout(() => toast.remove(), 300);
            }, 3000);
      }

      // sweet Alert
      const showAlert = ({
            type = "success",
            title = "Success",
            message = "Operation completed successfully."
      }) => {

            $("#customAlert").removeClass("hidden").addClass("flex");

            $("#alertTitle").text(title);
            $("#alertMessage").text(message);

            // Reset icon styles
            $("#alertIcon")
                  .removeClass()
                  .addClass("w-20 h-20 mx-auto rounded-full flex items-center justify-center text-4xl mb-5");

            if (type === "success") {

                  $("#alertIcon")
                        .addClass("bg-green-500/20 text-green-400");

                  $("#alertIcon").html(`
<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check-icon lucide-check"><path d="M20 6 9 17l-5-5"/></svg>
`);

            } else if (type === "error") {

                  $("#alertIcon")
                        .addClass("bg-red-500/20 text-red-400");

                  $("#alertIcon").html(
                        "<svg xmlns='http://www.w3.org/2000/svg' width='24' height='24' viewBox='0 0 24 24' fill='none' stroke='currentColor' stroke-width='2' stroke-linecap='round' stroke-linejoin='round' class='w-8 h-8 text-red-500'>" +
                        "<path d='M18.364 6.636L6.636 18.364' />" +
                        "<path d='M18.364 18.364L6.636 6.636' />" +
                        "</svg>"
                  );

            } else if (type === "warning") {

                  $("#alertIcon")
                        .addClass("bg-yellow-500/20 text-yellow-400");

                  $("#alertIcon").html("!");

            } else {

                  $("#alertIcon")
                        .addClass("bg-blue-500/20 text-blue-400");

                  $("#alertIcon").html("i");
            }
      }

      // Close Alert
      $("#alertBtn").on("click", () => {

            $("#customAlert")
                  .removeClass("flex")
                  .addClass("hidden");
      });


      // Access code script
      const accessInput = document.getElementById('accessInput');

      if (accessInput) {
            accessInput.focus();

            accessInput.addEventListener('input', function () {
                  if (this.value.length === 6) {
                        $('#accessBtn').trigger('click');
                  }
            });

            // Access code form
            $("#accessForm").on("submit", (e) => {
                  e.preventDefault();

                  const value = $("#accessInput").val().trim();

                  $.ajax({
                        url: "./api/access.php",
                        data: { accessBtn: true, accessInput: value },
                        method: "post",
                        dataType: "json",
                        success: function (res) {
                              if (res.status === "success") {
                                    showAlert({
                                          type: "success",
                                          title: "Access Granted",
                                          message: res.message
                                    });

                                    window.location.href = res.redirect;
                              } else {
                                    showAlert({
                                          type: "error",
                                          title: "Access Failed",
                                          message: res.message
                                    });
                              }
                        },
                        error: function (xhr, status, error) {
                              showAlert({
                                    type: "error",
                                    title: "Access Failed",
                                    message: res.message
                              });
                              console.error(error);
                        }
                  });

            });
      }

      // login page script
      const usernameInput = document.getElementById('username');

      if (usernameInput) {
            username.focus();
            // Login form
            $("#loginForm").on("submit", (e) => {
                  e.preventDefault();

                  const username = $("#username").val().trim();
                  const password = $("#password").val().trim();

                  $.ajax({
                        url: "./api/login.php",
                        data: { loginBtn: true, username: username, password: password },
                        method: "post",
                        dataType: "json",
                        success: function (result) {
                              if (result.status === "success") {
                                    showAlert({
                                          type: "success",
                                          title: "Access Granted",
                                          message: result.message
                                    });
                                    window.location.href = result.redirect;
                              } else {
                                    showAlert({
                                          type: "error",
                                          title: "Login Failed",
                                          message: result.message
                                    });
                                    // showToast(result.message);
                              }
                        },
                        error: function (xhr, status, error) {
                              showAlert({
                                    type: "error",
                                    title: "Login Failed",
                                    message: result.message
                              });
                              console.error(error);
                        }
                  });

            });
      }

      // Student Registration Form Script
      $(document).off('submit', '#regForm').on('submit', '#regForm', function (e) {
            e.preventDefault();

            const data = new FormData($(this)[0]);

            $.ajax({
                  data: data,
                  url: '../api/register.php',
                  method: 'POST',
                  dataType: 'json',
                  processData: false,
                  contentType: false,

                  success: function (response) {
                        if (response.status === 'success') {
                              showAlert({
                                    type: "success",
                                    title: "Registered",
                                    message: response.message
                              });
                              $('#regForm')[0].reset();
                              $('#previewImage').attr('src', 'https://placehold.co/120x120');
                        } else {
                              showToast(response.message, 'error');
                        }
                  },
                  error: function (xhr, status, error) {
                        const errMsg = xhr.responseJSON?.message || 'An error occurred';
                        showToast(errMsg, 'error');
                        console.error(error);
                  }

            })

      });
      // Staff Registration Form Script
      $(document).off('submit', '#staffRegForm').on('submit', '#staffRegForm', function (e) {
            e.preventDefault();

            const data = new FormData($(this)[0]);

            $.ajax({
                  data: data,
                  url: '../api/register_staff.php',
                  method: 'POST',
                  dataType: 'json',
                  processData: false,
                  contentType: false,

                  success: function (response) {
                        if (response.status === 'success') {
                              showAlert({
                                    type: "success",
                                    title: "Registered",
                                    message: response.message
                              });
                              $('#staffRegForm')[0].reset();
                              $('#previewStaffImage').attr('src', 'https://placehold.co/120x120');
                        } else {
                              showToast(response.message, 'error');
                        }
                  },
                  error: function (xhr, status, error) {
                        const errMsg = xhr.responseJSON?.message || 'An error occurred';
                        showToast(errMsg, 'error');
                        console.error(error);
                  }
            })
      });

      // menu Icon script
      $(document).off('click', '#menuBtn').on('click', '#menuBtn', function () {
            const $sidebar = $('aside');
            const $overlay = $('#sidebarOverlay');

            if ($sidebar.hasClass('hidden')) {
                  $sidebar
                        .removeClass('hidden')
                        .addClass('flex fixed z-70 animate-slide-in');
                  $overlay.removeClass('hidden');
            } else {
                  $sidebar
                        .removeClass('flex fixed z-70 animate-slide-in')
                        .addClass('hidden');
                  $overlay.addClass('hidden');
            }
      });

      // Close sidebar when clicking overlay
      $(document).off('click', '#sidebarOverlay').on('click', '#sidebarOverlay', function () {
            $('aside')
                  .removeClass('flex fixed z-50 animate-slide-in')
                  .addClass('hidden');
            $(this).addClass('hidden');
      });

      //   edit student script
      $(document).off('click', '.editStudent').on('click', '.editStudent', function (e) {
            e.preventDefault();
            let id = $(this).data('id');
            $mc.load(BASE_URL + "admin/pages/record.php?id=" + id + "&action=edit");
      });

      // view student script
      $(document).off('click', '.viewStudent').on('click', '.viewStudent', function (e) {
            e.preventDefault();
            let id = $(this).data('id');
            $mc.load(BASE_URL + "admin/pages/record.php?id=" + id + "&action=view");
      });

      //   edit student form submission
      $(document).off('submit', '#editForm').on('submit', '#editForm', function (e) {
            e.preventDefault();
            let formData = new FormData(this);

            $.ajax({
                  url: BASE_URL + 'api/update_record.php',
                  type: 'POST',
                  data: formData,
                  contentType: false,
                  processData: false,
                  dataType: 'json',
                  success: function (res) {
                        if (res.status === 'success') {
                              showAlert({
                                    type: 'success',
                                    title: 'Updated',
                                    message: res.message
                              });
                              $("#edit_form_modal").removeClass('flex').addClass('hidden');
                              ($mc).load(BASE_URL + "admin/pages/record.php");
                        } else {
                              showToast(res.message, 'error');
                        }
                  },
                  error: function (xhr) {
                        const errMsg = xhr.responseJSON?.message || 'Something went wrong';
                        showToast(errMsg, 'error');
                  }
            });
      });

      // close modal button
      $(document).on("click", ".close_modal", function () {
            const target = $(this).data("target");

            $(target)
                  .removeClass("flex")
                  .addClass("hidden");
      });

      let studentToDelete = null;
      // Open confirm modal on delete click
      $(document).off('click', '.deleteBtn').on('click', '.deleteBtn', function () {
            studentToDelete = $(this).data('id');
            $("#deleteModal")
                  .removeClass("hidden")
                  .addClass("flex");
      });


      // Cancel
      $(document).off('click', '#cancelDelete').on('click', '#cancelDelete', function () {
            studentToDelete = null;

            $("#deleteModal")
                  .removeClass("flex")
                  .addClass("hidden");
      });


      // Confirm delete
      $(document).off('click', "#confirmDelete")
            .on("click", "#confirmDelete", function () {
                  if (!studentToDelete) return;

                  $.ajax({
                        url: '../api/delete_student.php',
                        method: 'POST',
                        dataType: 'json',
                        data: { student_id: studentToDelete },

                        success: function (response) {
                              if (response.status === 'success') {
                                    showToast(response.message, 'success');
                                    $(`tr[data-id="${studentToDelete}"]`).remove();
                              } else {
                                    showToast(response.message, 'error');
                              }
                        },
                        error: function (xhr) {
                              const errMsg = xhr.responseJSON?.message || 'An error occurred';
                              showToast(errMsg, 'error');
                        },
                        complete: function () {
                              studentToDelete = null;
                              $("#deleteModal")
                                    .removeClass("flex")
                                    .addClass("hidden");
                        }
                  });
            });


      // changing student's status
      $(document)
            .off('click', '.statusBtn')
            .on('click', '.statusBtn', function () {

                  const $btn = $(this);

                  const current_status = $btn.data('status');
                  const student_id = $btn.data('id');

                  // Prevent multiple clicks
                  if ($btn.prop('disabled')) return;

                  // Store original text
                  const originalText = $btn.text();

                  // Loading state
                  $btn
                        .prop('disabled', true)
                        .html(`
                        <span class="flex items-center gap-2">
                              <span class="w-4 h-4 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                              Updating...
                        </span>
                  `);

                  $.ajax({
                        url: '../api/change_status.php',
                        method: 'POST',
                        dataType: 'json',
                        data: {
                              student_id,
                              current_status
                        },

                        success: function (response) {

                              if (response.status === 'success') {

                                    showToast(response.message, 'success');

                                    const isActive = response.new_status === '1';

                                    // Update data attribute
                                    $btn.data('status', response.new_status);

                                    // Reset classes
                                    $btn.removeClass(`
                                    bg-red-500/20
                                    text-red-400
                                    hover:bg-red-500
                                    bg-green-500/20
                                    text-green-400
                                    hover:bg-green-500
                              `);

                                    // Apply new status style
                                    if (isActive) {
                                          $btn
                                                .html(`
                  <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                        Active
                  </span>
            `)
                                                .removeClass('bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white')
                                                .addClass('bg-green-500/20 text-green-400 hover:bg-green-500 hover:text-white ');

                                    } else {
                                          $btn
                                                .html(`
                  <span class="flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-red-400 animate-pulse"></span>
                        Inactive
                  </span>
            `)
                                                .removeClass('bg-green-500/20 text-green-400 hover:bg-green-500 hover:text-white')
                                                .addClass('bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white');
                                    }

                              } else {

                                    showToast(response.message, 'error');

                                    $btn.text(originalText);
                              }
                        },

                        error: function (xhr) {

                              const errMsg =
                                    xhr.responseJSON?.message ||
                                    'An error occurred';

                              showToast(errMsg, 'error');

                              $btn.text(originalText);
                        },

                        complete: function () {

                              // Re-enable button
                              $btn.prop('disabled', false);
                        }
                  });
            });

      // Change mode tab script
      $('.modeBtn').on('click', function () {
            const mode = $(this).data('mode');

            // Update button styles
            $('.modeBtn')
                  .removeClass('bg-blue-600 text-white')
                  .addClass('bg-slate-800 text-slate-400');

            $(this)
                  .removeClass('bg-slate-800 text-slate-400')
                  .addClass('bg-blue-600 text-white');

            // Show the right panel
            $('.mode-panel').addClass('hidden');
            $(`#mode_${mode}`).removeClass('hidden');

            // Start/stop QR scanner
            if (mode === 'qr_scan') {
                  startQrScanner();
            } else {
                  stopQrScanner();
            }
      });




      // ── Attendance AJAX ──────────────────────────────────────
      function logAttendance(student_id, $btn, action = null) {
            if ($btn) action = $btn.data('action');

            $.ajax({
                  url: '../api/take_attendance.php',
                  method: 'POST',
                  dataType: 'json',
                  data: { student_id, action },

                  success: function (response) {
                        if (response.status === 'success') {
                              showAlert({
                                    type: 'success',
                                    title: "Attendance",
                                    message: response.message
                              });

                              // showToast(response.message, 'success');

                              if (response.student) {
                                    // Update manual list row if it exists
                                    const $row = $(`tr[data-id="${student_id}"]`);
                                    if ($row.length) {
                                          const $timeInBtn = $row.find('[data-action="time_in"]');
                                          const $timeOutBtn = $row.find('[data-action="time_out"]');

                                          if (response.student.time_in) {
                                                $timeInBtn.text(response.student.time_in)
                                                      .addClass('opacity-50 cursor-not-allowed')
                                                      .prop('disabled', true)
                                                      .removeClass('hover:bg-blue-500 hover:text-white');
                                          }

                                          if (response.student.time_out) {
                                                $timeOutBtn.text(response.student.time_out)
                                                      .addClass('opacity-50 cursor-not-allowed')
                                                      .prop('disabled', true)
                                                      .removeClass('hover:bg-orange-500 hover:text-white');
                                          } else if (response.student.time_in) {
                                                $timeOutBtn.text('Time Out')
                                                      .prop('disabled', false)
                                                      .removeClass('opacity-50 cursor-not-allowed')
                                                      .addClass('hover:bg-orange-500 hover:text-white');
                                          }

                                          // Set select status to Present
                                          $row.find('.statusSelect').val('Present');
                                    }

                                    // Show student card for ID Input and QR Scan
                                    showStudentCard(response.student, '#idInputResult');
                                    showStudentCard(response.student, '#qrResult');
                              }

                        } else {
                              showAlert({
                                    type: 'error',
                                    title: "Attendance",
                                    message: response.message
                              });
                              if ($btn) {
                                    $btn.prop('disabled', false);
                                    if (action === 'time_in') $btn.text('Time In');
                                    if (action === 'time_out') $btn.text('Time Out');
                              }
                        }
                  },
                  error: function (xhr) {
                        const errMsg = xhr.responseJSON?.message || 'An error occurred';
                        showAlert({
                              type: 'error',
                              title: "Attendance",
                              message: errMsg.message
                        });
                  }
            });
      }


      // ── Manual List
      $(document).off('click', '.attendanceBtn').on('click', '.attendanceBtn', function () {
            const $btn = $(this);
            $btn.prop('disabled', true).text('Recording...');
            logAttendance($btn.data('id'), $btn);
      });


      // ── Student ID Input 
      $('#manualSubmitBtn').on('click', function () {
            const student_id = $('#manualStudentId').val().trim();
            if (!student_id) return showAlert({
                  type: 'error',
                  title: "Attendance",
                  message: "Enter a student ID"
            });;

            logAttendance(student_id, null, 'auto');
            $('#manualStudentId').val('');
      });


      $('#manualStudentId').on('keypress', function (e) {
            if (e.key === 'Enter') $('#manualSubmitBtn').trigger('click');
      });


      // ── QR Scanner
      let qrScanner = null;

      function startQrScanner() {
            qrScanner = new Html5Qrcode("qr_reader");
            qrScanner.start(
                  { facingMode: "environment" },
                  { fps: 10, qrbox: 250 },
                  (decodedText) => {
                        stopQrScanner();
                        showToast('QR Scanned: ' + decodedText, 'success');
                        logAttendance(decodedText, null);
                  }
            );
      }

      function stopQrScanner() {
            if (qrScanner) {
                  qrScanner.stop().then(() => { qrScanner = null; });
            }
      }


      // ── Student Card (ID input / QR result) 
      function showStudentCard(student, selector) {
            $(selector)
                  .removeClass('hidden')
                  .html(`
                  <div class="flex items-center gap-4">
                        ${student.profile_photo
                              ? `<img src="../uploads/profile_photos/${student.profile_photo}" class="w-16 h-16 rounded-full object-cover">`
                              : `<div class="w-16 h-16 rounded-full bg-blue-600 flex items-center justify-center font-bold text-white text-xl">
                                    ${student.initials}
                              </div>`
                        }
                        <div class="text-left">
                              <h3 class="text-white font-bold text-lg">${student.name}</h3>
                              <p class="text-slate-400">${student.student_id} • ${student.class}</p>
                              <p class="text-green-400 mt-1">${student.time_in ? 'Time In: ' + student.time_in : ''} ${student.time_out ? '• Time Out: ' + student.time_out : ''}</p>
                        </div>
                  </div>
            `);
      }

      $(document).off('change', '.statusSelect').on('change', '.statusSelect', function () {
            const $select = $(this);
            const student_id = $select.data('id');
            const status = $select.val();

            // Target buttons in the same row
            const $row = $select.closest('tr');
            const $timeInBtn = $row.find('[data-action="time_in"]');
            const $timeOutBtn = $row.find('[data-action="time_out"]');

            $.ajax({
                  url: '../api/update_attendance_status.php',
                  method: 'POST',
                  dataType: 'json',
                  data: { student_id, status },

                  success: function (response) {
                        if (response.status === 'success') {
                              showToast(response.message, 'success');

                              if (status === 'Present') {
                                    if (response.time_in) {
                                          $timeInBtn.text(response.time_in).prop('disabled', true)
                                                .addClass('opacity-50 cursor-not-allowed').removeClass('hover:bg-blue-500 hover:text-white');
                                    } else {
                                          $timeInBtn.text('Time In').prop('disabled', false)
                                                .removeClass('opacity-50 cursor-not-allowed').addClass('hover:bg-blue-500 hover:text-white');
                                    }

                                    if (response.time_out) {
                                          $timeOutBtn.text(response.time_out).prop('disabled', true)
                                                .addClass('opacity-50 cursor-not-allowed').removeClass('hover:bg-orange-500 hover:text-white');
                                    } else if (response.time_in) {
                                          $timeOutBtn.text('Time Out').prop('disabled', false)
                                                .removeClass('opacity-50 cursor-not-allowed').addClass('hover:bg-orange-500 hover:text-white');
                                    } else {
                                          $timeOutBtn.text('Time Out').prop('disabled', true)
                                                .addClass('opacity-50 cursor-not-allowed').removeClass('hover:bg-orange-500 hover:text-white');
                                    }

                              } else {
                                    // Disable time buttons and show status on them
                                    $timeInBtn
                                          .text(status)
                                          .prop('disabled', true)
                                          .addClass('opacity-50 cursor-not-allowed')
                                          .removeClass('hover:bg-blue-500 hover:text-white');
                                    $timeOutBtn
                                          .text(status)
                                          .prop('disabled', true)
                                          .addClass('opacity-50 cursor-not-allowed')
                                          .removeClass('hover:bg-orange-500 hover:text-white');
                              }

                        } else {
                              showToast(response.message, 'error');
                              $select.val('');
                        }
                  },
                  error: function (xhr) {
                        const errMsg = xhr.responseJSON?.message || 'An error occurred';
                        showToast(errMsg, 'error');
                  }
            });
      });

});