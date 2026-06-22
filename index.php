<?php require_once 'includes/header.php'; ?>

<div class="container hero">
    <div class="hero-text">
        <h1>Secure. Fast.<br>Financial Freedom.</h1>
        <p>Experience the next generation of banking with FinTrust. We provide military-grade security for your transactions, ensuring your wealth is always protected. Take control of your financial future today.</p>
        <div style="display: flex; gap: 20px;">
            <a href="login.php?action=register" class="btn btn-primary">Get Started <i class="fa-solid fa-arrow-right"></i></a>
            <a href="#security" class="btn btn-outline">Security Features</a>
        </div>
    </div>
    <div class="hero-image">
        <!-- Badges for visual effect -->
        <div class="badge badge-1"><i class="fa-solid fa-lock"></i> AES-256 Encryption</div>
        <div class="badge badge-2"><i class="fa-solid fa-shield"></i> Fraud Protection</div>
        <img src="https://images.unsplash.com/photo-1563986768609-322da13575f3?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Financial Dashboard Mockup" style="border-radius: 20px; box-shadow: 0 20px 50px rgba(0,0,0,0.2);">
    </div>
</div>

<section id="security" class="features glass" style="margin: 40px auto; max-width: 1200px; border-radius: 30px;">
    <div class="container">
        <h2 class="section-title">Bank Grade Safety Measures</h2>
        <div class="grid-3">
            <div class="feature-card glass">
                <div class="feature-icon">
                    <i class="fa-solid fa-user-shield"></i>
                </div>
                <h3>Advanced Authentication</h3>
                <p class="mt-4" style="opacity: 0.8; line-height: 1.6;">Your account is protected by multi-layer security including secure password hashing algorithms preventing unauthorized access.</p>
            </div>
            <div class="feature-card glass">
                <div class="feature-icon">
                    <i class="fa-solid fa-lock"></i>
                </div>
                <h3>Encrypted Data</h3>
                <p class="mt-4" style="opacity: 0.8; line-height: 1.6;">All communications and transactions are encrypted with industry-standard protocols, keeping your financial data completely private.</p>
            </div>
            <div class="feature-card glass">
                <div class="feature-icon">
                    <i class="fa-solid fa-bell"></i>
                </div>
                <h3>Real-time Alerts</h3>
                <p class="mt-4" style="opacity: 0.8; line-height: 1.6;">Instant notifications for every transaction ensures you are always in control of your account activity, spotting anomalies instantly.</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
