<?php
// Get current page name
$current_page = basename($_SERVER['PHP_SELF']);
?>

<!-- Enhanced Dynamic Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: linear-gradient(135deg, #2d5a27 0%, #1a5f3f 100%); 
            box-shadow: 0 4px 20px rgba(0,0,0,0.15); 
            backdrop-filter: blur(10px);">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center" href="beranda.php"
            style="font-weight: 700; color: #ffd700; transition: all 0.3s ease;"
            onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'">
            <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png"
                alt="DAR EL RASYID" width="35" height="30" class="d-inline-block align-text-top me-2 rounded-circle"
                style="border: 2px solid #ffd700; box-shadow: 0 2px 10px rgba(255,215,0,0.3);">
            <span class="fs-5">DAR EL RASYID</span>
        </a>

        <!-- Toggle button -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
            aria-label="Toggle navigation" style="background: rgba(255, 255, 255, 0.1); border-radius: 8px;">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navigation Menu -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
            <ul class="navbar-nav align-items-center">
                <!-- Beranda -->
                <li class="nav-item mx-1">
                    <a class="nav-link text-white px-3 py-2 rounded-pill fw-semibold <?= ($current_page == 'beranda.php') ? 'active' : '' ?>"
                        href="beranda.php" style="<?= ($current_page == 'beranda.php') ?
                            'background: rgba(255, 215, 0, 0.2); border: 1px solid rgba(255, 215, 0, 0.3);' :
                            '' ?> 
                              transition: all 0.3s ease;" onmouseover="if (!this.classList.contains('active')) {
                                     this.style.background='rgba(255, 255, 255, 0.15)'; 
                                     this.style.color='#ffd700';
                                     this.style.transform='translateY(-2px)';
                                   } else {
                                     this.style.background='rgba(255, 215, 0, 0.3)'; 
                                     this.style.transform='translateY(-2px)';
                                     this.style.boxShadow='0 5px 15px rgba(255,215,0,0.2)';
                                   }" onmouseout="if (!this.classList.contains('active')) {
                                    this.style.background='transparent'; 
                                    this.style.color='white';
                                    this.style.transform='translateY(0)';
                                  } else {
                                    this.style.background='rgba(255, 215, 0, 0.2)'; 
                                    this.style.transform='translateY(0)';
                                    this.style.boxShadow='none';
                                  }">
                        <i class="bi bi-house-door-fill me-1"></i> Beranda
                    </a>
                </li>

                <!-- Data Peserta -->
                <li class="nav-item mx-1">
                    <a class="nav-link text-white px-3 py-2 rounded-pill fw-semibold <?= ($current_page == 'data-peserta.php') ? 'active' : '' ?>"
                        href="data-peserta.php" style="<?= ($current_page == 'data-peserta.php') ?
                            'background: rgba(255, 215, 0, 0.2); border: 1px solid rgba(255, 215, 0, 0.3);' :
                            '' ?> 
                              transition: all 0.3s ease;" onmouseover="if (!this.classList.contains('active')) {
                                     this.style.background='rgba(255, 255, 255, 0.15)'; 
                                     this.style.color='#ffd700';
                                     this.style.transform='translateY(-2px)';
                                   } else {
                                     this.style.background='rgba(255, 215, 0, 0.3)'; 
                                     this.style.transform='translateY(-2px)';
                                     this.style.boxShadow='0 5px 15px rgba(255,215,0,0.2)';
                                   }" onmouseout="if (!this.classList.contains('active')) {
                                    this.style.background='transparent'; 
                                    this.style.color='white';
                                    this.style.transform='translateY(0)';
                                  } else {
                                    this.style.background='rgba(255, 215, 0, 0.2)'; 
                                    this.style.transform='translateY(0)';
                                    this.style.boxShadow='none';
                                  }">
                        <i class="bi bi-people-fill me-1"></i> Data Peserta
                    </a>
                </li>

                <!-- Data Pembayaran -->
                <li class="nav-item mx-1">
                    <a class="nav-link text-white px-3 py-2 rounded-pill fw-semibold <?= ($current_page == 'data-pembayaran.php') ? 'active' : '' ?>"
                        href="data-pembayaran.php" style="<?= ($current_page == 'data-pembayaran.php') ?
                            'background: rgba(255, 215, 0, 0.2); border: 1px solid rgba(255, 215, 0, 0.3);' :
                            '' ?> 
                              transition: all 0.3s ease;" onmouseover="if (!this.classList.contains('active')) {
                                     this.style.background='rgba(255, 255, 255, 0.15)'; 
                                     this.style.color='#ffd700';
                                     this.style.transform='translateY(-2px)';
                                   } else {
                                     this.style.background='rgba(255, 215, 0, 0.3)'; 
                                     this.style.transform='translateY(-2px)';
                                     this.style.boxShadow='0 5px 15px rgba(255,215,0,0.2)';
                                   }" onmouseout="if (!this.classList.contains('active')) {
                                    this.style.background='transparent'; 
                                    this.style.color='white';
                                    this.style.transform='translateY(0)';
                                  } else {
                                    this.style.background='rgba(255, 215, 0, 0.2)'; 
                                    this.style.transform='translateY(0)';
                                    this.style.boxShadow='none';
                                  }">
                        <i class="bi bi-credit-card-fill me-1"></i> Data Pembayaran
                    </a>
                </li>

                <!-- Divider -->
                <li class="nav-item mx-2">
                    <div style="width: 1px; height: 30px; background: rgba(255, 255, 255, 0.3);"></div>
                </li>

                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white px-3 py-2 rounded-pill fw-semibold d-flex align-items-center"
                        href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown"
                        aria-expanded="false" style="background: rgba(255, 255, 255, 0.1); 
                              border: 1px solid rgba(255, 255, 255, 0.2);
                              transition: all 0.3s ease;" onmouseover="this.style.background='rgba(255, 255, 255, 0.2)'; 
                                   this.style.color='#ffd700';
                                   this.style.transform='translateY(-2px)'" onmouseout="this.style.background='rgba(255, 255, 255, 0.1)'; 
                                  this.style.color='white';
                                  this.style.transform='translateY(0)'">
                        <div class="rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; 
                                    background: linear-gradient(135deg, #ffd700, #ffed4e);
                                    color: #2d5a27; font-weight: bold;">
                            <i class="bi bi-person-fill"></i>
                        </div>
                        <?php echo $_SESSION['nama']; ?>
                    </a>

                    <!-- Dropdown Menu -->
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg"
                        aria-labelledby="navbarDropdownMenuLink" style="background: rgba(255, 255, 255, 0.95); 
                               backdrop-filter: blur(10px);
                               border-radius: 12px; 
                               min-width: 200px;
                               box-shadow: 0 10px 30px rgba(0,0,0,0.1);">

                        <!-- User Info -->
                        <li class="px-3 py-2 border-bottom" style="border-color: rgba(45, 90, 39, 0.1) !important;">
                            <div class="d-flex align-items-center">
                                <div class="rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 40px; height: 40px; 
                                            background: linear-gradient(135deg, #2d5a27, #1a5f3f);
                                            color: white;">
                                    <i class="bi bi-person-fill"></i>
                                </div>
                                <div>
                                    <div class="fw-bold text-dark"><?php echo $_SESSION['nama']; ?></div>
                                    <small class="text-muted">Administrator</small>
                                </div>
                            </div>
                        </li>

                        <!-- Divider -->
                        <li>
                            <hr class="dropdown-divider" style="border-color: rgba(45, 90, 39, 0.1);">
                        </li>

                        <!-- Logout -->
                        <li>
                            <a class="dropdown-item px-3 py-2 d-flex align-items-center text-danger fw-semibold"
                                href="../user/keluar.php"
                                style="transition: all 0.3s ease; border-radius: 8px; margin: 5px;"
                                onmouseover="this.style.background='rgba(220, 53, 69, 0.1)'"
                                onmouseout="this.style.background='transparent'">
                                <i class="bi bi-box-arrow-right me-2"></i> Keluar
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Add some spacing for fixed navbar -->
<div style="height: 80px;"></div>

<script>
    // Additional JavaScript for better active state management
    document.addEventListener('DOMContentLoaded', function () {
        // Get all nav links
        const navLinks = document.querySelectorAll('.nav-link');

        // Add click event to manage active states
        navLinks.forEach(link => {
            link.addEventListener('click', function (e) {
                // Don't prevent default, let the navigation happen

                // Remove active class from all links
                navLinks.forEach(otherLink => {
                    otherLink.classList.remove('active');
                    otherLink.style.background = 'transparent';
                    otherLink.style.border = 'none';
                });

                // Add active class to clicked link
                this.classList.add('active');
                this.style.background = 'rgba(255, 215, 0, 0.2)';
                this.style.border = '1px solid rgba(255, 215, 0, 0.3)';
            });
        });
    });
</script>