// Toggle Password Visibility
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.toggle-password').forEach(function (btn) {
        btn.addEventListener('click', function () {
            // FIXED: Search for closest '.pass-wrap' instead of '.input-container'
            var inp = this.closest('.pass-wrap').querySelector('input');
            var type = inp.getAttribute('type') === 'password' ? 'text' : 'password';
            inp.setAttribute('type', type);
            
            // Toggle eye icon correctly
            this.classList.toggle('fa-eye-slash');
            this.classList.toggle('fa-eye');
        });
    });
});

// CSRF Token
var csrfMeta = document.querySelector('meta[name="csrf-token"]');
var CSRF_TOKEN = csrfMeta ? csrfMeta.getAttribute('content') : '';

// Login Form AJAX
document.addEventListener('DOMContentLoaded', function () {
    var f = document.getElementById('loginForm');
    if (!f) return;
    
    f.addEventListener('submit', function (e) {
        e.preventDefault();
        clearErrors();
        
        var email = document.getElementById('loginEmail').value.trim();
        var pass = document.getElementById('loginPassword').value.trim();
        var valid = true;
        
        if (!email) {
            showFieldError('loginEmail', 'Email is required');
            valid = false;
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            showFieldError('loginEmail', 'Invalid email');
            valid = false;
        }
        
        if (!pass) {
            showFieldError('loginPassword', 'Password is required');
            valid = false;
        }
        
        if (!valid) return;
        
        var btn = f.querySelector('.btn-submit');
        btn.disabled = true;
        btn.innerHTML = '<div class="spinner"></div> Signing in...';
        
        var xhr = new XMLHttpRequest();
        xhr.open('POST', '/login', true);
        xhr.setRequestHeader('Content-Type', 'application/json');
        xhr.setRequestHeader('X-CSRF-TOKEN', CSRF_TOKEN);
        xhr.setRequestHeader('Accept', 'application/json');
        
        xhr.onload = function () {
            btn.disabled = false;
            // Fixed button icon to match HTML on reset
            btn.innerHTML = 'Sign In <i class="fa-solid fa-arrow-right-to-bracket"></i>';
            
            if (xhr.status === 200) {
                var r = JSON.parse(xhr.responseText);
                showSuccess(r.message || 'Login successful');
                setTimeout(function () {
                    window.location.href = r.redirect || '/customer/dashboard';
                }, 1000);
            } else if (xhr.status === 401 || xhr.status === 404) {
                showError(JSON.parse(xhr.responseText).message || 'Invalid credentials');
            } else if (xhr.status === 422) {
                var er = JSON.parse(xhr.responseText);
                if (er.errors) {
                    Object.keys(er.errors).forEach(function (k) {
                        showFieldError('login' + k.charAt(0).toUpperCase() + k.slice(1), er.errors[k][0]);
                    });
                }
                if (er.message && !er.errors) {
                    showError(er.message);
                }
            } else {
                showError('Something went wrong.');
            }
        };
        
        xhr.onerror = function () {
            btn.disabled = false;
            btn.innerHTML = 'Sign In <i class="fa-solid fa-arrow-right-to-bracket"></i>';
            showError('Network error.');
        };
        
        // Grab checkbox safely now that it has an ID
        var rememberBox = document.getElementById('rememberMe');
        
        xhr.send(JSON.stringify({
            email: email,
            password: pass,
            remember: rememberBox ? rememberBox.checked : false
        }));
    });
});

// Show Error Message
function showError(m) {
    var el = document.getElementById('errorMessage');
    if (el) {
        el.querySelector('span').textContent = m;
        el.classList.add('show');
    }
}

// Show Success Message
function showSuccess(m) {
    var el = document.getElementById('successMessage');
    if (el) {
        el.querySelector('span').textContent = m;
        el.classList.add('show');
    }
    var err = document.getElementById('errorMessage');
    if (err) {
        err.classList.remove('show');
    }
}

// Show Field Error
function showFieldError(id, m) {
    var inp = document.getElementById(id);
    if (inp) {
        inp.classList.add('input-error');
    }
    var er = document.getElementById(id + 'Error');
    if (er) {
        er.textContent = m;
        er.classList.add('show');
    }
}

// Clear All Errors
function clearErrors() {
    document.querySelectorAll('.input-error').forEach(function (e) {
        e.classList.remove('input-error');
    });
    document.querySelectorAll('.field-error').forEach(function (e) {
        e.classList.remove('show');
    });
    var err = document.getElementById('errorMessage');
    if (err) {
        err.classList.remove('show');
    }
    var suc = document.getElementById('successMessage');
    if (suc) {
        suc.classList.remove('show');
    }
}