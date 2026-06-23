<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<header class="main-header">
    <div class="header-top">
        <div class="container-fluid-header">
            <div class="header-top-content">
                <span class="promo-text"><i class="bi bi-lightning-fill"></i> Sınırlı Süre! Seçili Ürünlerde %20 İndirim</span>
                <div class="top-links">
                    <a href="about.php">Hakkımızda</a>
                    <a href="track_order.php">Sipariş Takibi</a>
                    <a href="app.php" class="btn-app"><i class="bi bi-phone-vibrate"></i> Uygulamayı İndir</a>
                </div>
            </div>
        </div>
    </div>
    <div class="header-main">
        <div class="container-fluid-header main-nav-container">
            <a href="index.php" class="logo-new">
                <span class="logo-icon"><i class="bi bi-rocket-takeoff-fill"></i></span>
                Özevmarkt
            </a>

            <div class="search-bar-container">
                <form action="index.php" method="GET" class="search-form-header">
                    <input type="text" name="search" placeholder="Ürün, marka veya model ara..." value="<?php echo htmlspecialchars($_GET['search'] ?? ''); ?>">
                    <button type="submit"><i class="bi bi-search"></i></button>
                </form>
            </div>

            <nav class="user-nav">
                <div class="nav-item">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="nav-link user-link">
                            <i class="bi bi-person-circle"></i>
                            <div class="nav-label">
                                <span>Merhaba,</span>
                                <strong>Hesabım</strong>
                            </div>
                        </a>
                    <?php else: ?>
                        <a href="login.php" class="nav-link user-link">
                            <i class="bi bi-person"></i>
                            <div class="nav-label">
                                <span>Giriş Yap</span>
                                <strong>Hesabım</strong>
                            </div>
                        </a>
                    <?php endif; ?>
                </div>

                <div class="nav-item">
                    <a href="wishlist.php" class="nav-link icon-link">
                        <i class="bi bi-heart"></i>
                        <span class="badge"><?php echo count($_SESSION['wishlist'] ?? []); ?></span>
                        <span class="icon-text">Favorilerim</span>
                    </a>
                </div>

                <div class="nav-item">
                    <a href="cart.php" class="nav-link icon-link cart-link">
                        <i class="bi bi-cart3"></i>
                        <span class="badge badge-primary-color"><?php echo count($_SESSION['cart'] ?? []); ?></span>
                        <span class="icon-text">Sepetim</span>
                    </a>
                </div>
            </nav>
        </div>
    </div>
    <div class="header-bottom">
        <div class="container-fluid-header">
            <nav class="category-nav-header">
                <a href="index.php"><i class="bi bi-list"></i> Tüm Kategoriler</a>
                <a href="index.php?category=1">Akıllı Telefonlar</a>
                <a href="index.php?category=2">Bilgisayarlar</a>
                <a href="index.php?category=3">Giyilebilir</a>
                <a href="index.php?category=4">Ses</a>
                <a href="index.php?category=5">Tabletler</a>
            </nav>
        </div>
    </div>
</header>
