<?php

session_start();

if (!isset($_SESSION['access_granted']) || $_SESSION['access_granted'] !== true) {
      header("Location: ./index.php");
      exit;
}

unset($_SESSION['access_granted']);

require "./includes/header.php";

?>

<div class="flex items-center justify-center min-h-screen bg-slate-900 px-5">
      <form autocomplete="off"
            class="form p-10 bg-white/10 w-100 flex flex-col gap-5 border-t-5 border-t-slate-700 rounded-lg"
            id="loginForm">
            <div class="text-slate-200 font-medium text-2xl">Admin Login Page
                  <h3 class="text-gray-400 md:text-[16px] text-[12px] font-light">Login to access the admin dashboard
                  </h3>
            </div>

            <div class="flex flex-col gap-2">
                  <label for="username">Username</label>
                  <input type="text" name="username" placeholder="Enter your username"
                        class="w-full border border-slate-200/5 p-2 text-lg text-slate-400 rounded-lg placeholder:text-slate-400 placeholder:text-sm focus:border-0 focus:outline-0 focus:ring-2 focus:ring-slate-400"
                        id="username">
            </div>

            <div class="flex flex-col gap-2">
                  <label for="password">Password</label>
                  <input type="password" name="password" placeholder="Enter your password"
                        class="w-full border border-slate-200/5 p-2 text-lg text-slate-400 rounded-lg placeholder:text-slate-400 placeholder:text-sm focus:border-0 focus:outline-0 focus:ring-2 focus:ring-slate-400"
                        id="password" maxlength="6" pattern="\d+">
            </div>

            <button type="submit" name="loginBtn"
                  class="w-full bg-slate-700 p-2 rounded-lg text-lg text-white cursor-pointer hover:bg-slate-600 font-bold transition-all duration-300"
                  id="loginBtn">Login</button>
      </form>
</div>

<script type="module">
import HostelDashboard from './new.js';
</script>

<?php require "./includes/footer.php"; ?>