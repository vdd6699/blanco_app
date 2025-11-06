<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta charset="UTF-8">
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

        <div class="menu-section">
            <div class="menu-title-row itemListings-subheader col-xs-12 col-sm-12 col-md-12">
                <h1 class="col-xs-12 col-sm-12 col-md-12 text-center">
                    LOGIN
                </h1>
            </div>

        </div>
        <div class="container mt-5">
            <div class="row justify-content-center">
                <div class="col-md-4">
                    <form id="loginForm" class="p-4 border rounded bg-white text-center">
                        <div class="mb-3 text-start">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username">
                        </div>
                        <div class="mb-3 text-start">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password">
                        </div>
                        <div class="form-check mb-3 text-start">
                            <input class="form-check-input" type="checkbox" id="forgotPassword" name="forgotPassword">
                            <label class="form-check-label" for="forgotPassword">Forgot password</label>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Login</button>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <section id="super-footer">
        @include('components.footer-detail')
    </section>
</body>

</html>
<script src="{{ asset('js/main.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var loginForm = document.getElementById('loginForm');
    var usernameInput = document.getElementById('username');
    var passwordInput = document.getElementById('password');
    var usernameError = document.createElement('div');
    usernameError.className = 'input-error';
    usernameInput.parentNode.appendChild(usernameError);
    var passwordError = document.createElement('div');
    passwordError.className = 'input-error';
    passwordInput.parentNode.appendChild(passwordError);

    if (loginForm) {
        loginForm.addEventListener('submit', function(e) {

            e.preventDefault();
            var username = usernameInput.value.trim();
            var password = passwordInput.value.trim();
            var valid = true;
            usernameError.textContent = '';
            passwordError.textContent = '';
            // Validation
            if (!username) {
                usernameError.textContent = 'Username is required';
                valid = false;
            }
            if (!password) {
                passwordError.textContent = 'Password is required';
                valid = false;
            }
            if (!valid) return;
            axios.post('https://blancofloral.shop/api/login', {
                username: username,
                password: password
            })
            .then(function(response) {
                passwordError.textContent = '';
                usernameError.textContent = '';
                // TODO:Luu token
            })
            .catch(function(error) {
                passwordError.textContent = 'Login failed!';
            });
        });
    }
});
</script>