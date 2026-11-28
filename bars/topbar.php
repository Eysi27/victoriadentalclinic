<?php
include_once("properties.php");
error_reporting(0);
session_start();

echo '
<link href="css/custom.css" rel="stylesheet">
 <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-dark bg-white topbar mb-4 static-top shadow">


                     
                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>
                    
                    <strong>

';

echo $systemname;
echo '</strong>

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        <!-- Nav Item - Search Dropdown (Visible Only XS) -->
                       
                       
                        <div class="topbar-divider d-none d-sm-block"></div>

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">' . $_SESSION["username"] . '</span>
                                <img class="img-profile rounded-circle" src="img/undraw_profile.svg">
                            </a>
                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                               
                              
                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Logout
                                </a>
                            </div>
                            
                        </li>
                        <input type="hidden" id="usertypeTopbar" value="' . $_SESSION["account_type"] . '" readonly>
                    </ul>

                </nav>
                <!-- End of Topbar -->
                
     
';

include_once("bars/toast.php");

if (!empty($_SESSION["username"])) {
    echo '
<!-- Critical Security Warning Toast (upper left) -->
<div id="securityWarningToast" role="alert" aria-live="assertive" style="
    position: fixed; top: 15px; right: 15px; z-index: 100000;
    max-width: 380px; background: #b71c1c; color: #fff;
    border-left: 6px solid #ffcdd2; border-radius: 6px;
    box-shadow: 0 4px 16px rgba(0,0,0,.4); padding: 12px 36px 12px 14px;
    font-size: 0.85rem; line-height: 1.35;
    opacity: 0; transform: translateX(40px);
    transition: opacity .45s ease, transform .45s cubic-bezier(.22,1,.36,1);">
    <button type="button" aria-label="Close"
        onclick="window.hideSecurityToast()"
        style="position:absolute; top:4px; right:8px; background:none; border:0; color:#fff; font-size:1.3rem; line-height:1; cursor:pointer;">&times;</button>
    <strong><i class="fas fa-exclamation-triangle"></i> Critical Security Warning</strong><br>
    This system may be vulnerable to recently disclosed PHP security vulnerabilities. Immediate security assessment and application of the latest recommended patches are strongly advised to protect the system and its data.
</div>
<script>
(function () {
    var t = document.getElementById("securityWarningToast"), timer, endTimer;
    if (!t) return;
    function show() {
        clearTimeout(endTimer);
        t.style.display = "block";
        void t.offsetWidth; // force reflow so the slide/fade-in transition runs
        t.style.opacity = "1";
        t.style.transform = "translateX(0)";
    }
    function hide() {
        clearTimeout(timer);
        t.style.opacity = "0";
        t.style.transform = "translateX(40px)";
        endTimer = setTimeout(function () { t.style.display = "none"; }, 450);
    }
    window.hideSecurityToast = hide;
    function start() { clearTimeout(timer); timer = setTimeout(hide, 5000); }
    function hold()  { clearTimeout(timer); show(); }
    t.addEventListener("mouseenter", hold);
    t.addEventListener("mouseleave", start);
    t.addEventListener("click", hold);
    document.addEventListener("click", function (e) { if (!t.contains(e.target)) start(); });
    // show at most once every minute (shared across pages/tabs via localStorage)
    var KEY = "secToastLastShown", INTERVAL = 60 * 1000;
    function lastShown() { try { return parseInt(localStorage.getItem(KEY), 10) || 0; } catch (e) { return 0; } }
    function maybeShow() {
        if (Date.now() - lastShown() < INTERVAL) return;
        try { localStorage.setItem(KEY, String(Date.now())); } catch (e) {}
        show(); start();
    }
    // hidden until due; fade in after first paint
    t.style.display = "none";
    requestAnimationFrame(function () { requestAnimationFrame(maybeShow); });
    // also re-show every minute if the user stays on one page
    setInterval(maybeShow, 15000);
})();
</script>
';
}
?>