
/*
|--------------------------------------------------------------------------
| FILE: resources/js/auth.js
| PURPOSE: Handles password visibility on the LOGIN page only.
|--------------------------------------------------------------------------
*/

document.addEventListener('DOMContentLoaded', () => {

    // Find the login form.
    // This prevents the login script from interfering with User Management.
    const loginForm = document.querySelector('form[action*="/login"]');

    // Stop if this is not the login page.
    if (!loginForm) {
        return;
    }

    // Login password elements
    const password = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');

    // Password visibility toggle
    if (password && togglePassword && eyeOpen && eyeClosed) {

        togglePassword.addEventListener('click', () => {

            const isHidden = password.type === 'password';

            password.type = isHidden ? 'text' : 'password';

            eyeOpen.style.display = isHidden ? 'none' : 'block';
            eyeClosed.style.display = isHidden ? 'block' : 'none';

            togglePassword.setAttribute(
                'aria-label',
                isHidden ? 'Hide password' : 'Show password'
            );
        });
    }
});
