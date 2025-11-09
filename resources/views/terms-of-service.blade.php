<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Blanco Floral</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <header class="header">
        @include('components.header')
    </header>
    <!-- ...existing code... -->
   <main class="main-hero">
        <div class="row">
            <div class="col-12 col-md-3">
                <h2>Term of Service</h2>
            </div>
            <div class="col-12 col-md-9">
                <p>At Blanco Floral, we are committed to protecting your privacy. This Privacy Policy explains how we collect, use, and safeguard your information when you visit our website or use our services.</p>
                <h3>Information We Collect</h3>
                <p>We may collect personal information such as your name, email address, phone number, and payment details when you place an order or contact us.</p>
                <h3>How We Use Your Information</h3>
                <p>Your information is used to process orders, provide customer service, and improve our services. We do not sell or share your personal data with third parties without your consent.</p>
                <h3>Data Security</h3>
                <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
                <h3>Contact Us</h3>
                <p>If you have any questions about this Privacy Policy, please contact us at hanglechihi@gmail.com.</p>
            </div>
        </div>
        
    </main>
    <section id="super-footer">
        @include('components.footer-detail')
    </section>
</body>

</html>
<script src="{{ asset('js/main.js') }}"></script>