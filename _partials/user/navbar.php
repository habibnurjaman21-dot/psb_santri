<?php
$is_logged_in = isset($_SESSION['user_login']) && $_SESSION['user_login'] === true;
?>

<nav class="navbar navbar-expand-lg navbar-dark fixed-top" style="background: linear-gradient(135deg, #212529 0%, #343a40 100%); 
            backdrop-filter: blur(10px); 
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="../index.php"
            style="font-weight: 600; font-size: 1.2rem;">
            <img src="https://res.cloudinary.com/dogk4myr7/image/upload/v1748345371/loogooo-removebg-preview_xua7ay.png"
                alt="Logo DAR EL RASYID" width="40" height="32" class="d-inline-block align-text-top me-3"
                style="border-radius: 8px; box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);">
            <span style="background: linear-gradient(135deg, #ffd700, #ffed4e); 
                         -webkit-background-clip: text; 
                         -webkit-text-fill-color: transparent; 
                         background-clip: text;">
                DAR EL RASYID
            </span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false"
            aria-label="Toggle navigation" style="box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-end" id="navbarNavDropdown">
            <ul class="navbar-nav gap-3">
                <!-- Home Button -->
                <li class="nav-item">
                    <a class="btn rounded-pill px-4 py-2 fw-semibold" href="../index.php" style="background: linear-gradient(135deg, #2d5a27, #ffd700); 
                              color: white; 
                              border: none; 
                              box-shadow: 0 4px 15px rgba(45, 90, 39, 0.3);
                              transition: all 0.3s ease;"
                        onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(45, 90, 39, 0.4)'"
                        onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(45, 90, 39, 0.3)'">
                        <i class="bi bi-house-door me-2"></i>
                        Halaman Utama
                    </a>
                </li>

                <?php if ($is_logged_in): ?>
                    <!-- Logout Button -->
                    <li class="nav-item">
                        <a class="btn rounded-pill px-4 py-2 fw-semibold" href="../user/logout.php"
                            onclick="return confirm('Apakah Anda yakin ingin logout?')" style="background: linear-gradient(135deg, #dc3545, #c82333); 
                                  color: white; 
                                  border: none; 
                                  box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3);
                                  transition: all 0.3s ease;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(220, 53, 69, 0.4)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(220, 53, 69, 0.3)'">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Logout
                        </a>
                    </li>
                <?php else: ?>
                    <!-- Login Button -->
                    <li class="nav-item">
                        <a class="btn rounded-pill px-4 py-2 fw-semibold" href="../user/login.php" style="background: linear-gradient(135deg, #28a745, #20c997); 
                                  color: white; 
                                  border: none; 
                                  box-shadow: 0 4px 15px rgba(40, 167, 69, 0.3);
                                  transition: all 0.3s ease;"
                            onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 6px 20px rgba(40, 167, 69, 0.4)'"
                            onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 15px rgba(40, 167, 69, 0.3)'">
                            <i class="bi bi-box-arrow-in-right me-2"></i>
                            Login
                        </a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<style>
    /* Enhanced styles for mobile responsiveness */
    @media (max-width: 991px) {
        .navbar-nav {
            margin-top: 1rem;
            text-align: center;
        }

        .navbar-nav .nav-item {
            margin-bottom: 0.5rem;
        }

        .navbar-nav .btn {
            width: 100%;
            justify-content: center;
        }
    }

    /* Smooth animations */
    .navbar-brand:hover span {
        animation: shimmer 2s infinite;
    }

    @keyframes shimmer {
        0% {
            background-position: -200% center;
        }

        100% {
            background-position: 200% center;
        }
    }

    /* Fix untuk gradient text di Firefox */
    .navbar-brand span {
        background-size: 200% auto;
        animation: shimmer 3s ease-in-out infinite alternate;
    }
</style>