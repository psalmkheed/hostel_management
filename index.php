<?php
require "./includes/header.php";

?>
<div class="flex items-center justify-center min-h-screen bg-slate-900 px-5">

      <form autocomplete="off"
            class="form p-10 bg-white/10 w-112.5 flex flex-col items-center gap-5 border-t-5 border-t-slate-700 rounded-lg"
            id="accessForm">
            <div class="text-slate-200 font-medium md:text-lg">Please Input Your Access Code</div>

            <input type="password" placeholder="Enter your access code"
                  class="w-full border border-slate-200/5 p-3 text-lg rounded-lg text-slate-400 placeholder:text-slate-400 focus:border focus:outline-0"
                  id="accessInput" pattern="\d+" title="Numbers only" name="accessInput" maxlength="6" />

            <button type=""
                  class="w-full bg-slate-700 p-2 rounded-lg text-lg text-slate-200 cursor-pointer hover:bg-slate-600 font-medium transition-all duration-300"
                  id="accessBtn" name="accessBtn">Access</button>
      </form>
</div>


<?php
require "./includes/footer.php";
?>