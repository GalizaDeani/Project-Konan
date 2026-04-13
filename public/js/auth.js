function togglePasswordImage() {
    const passwordInput = document.getElementById('passwordInput');
    const eyeIcon = document.getElementById('eyeIcon');
    const iconEyeOpen = eyeIcon.getAttribute('data-eye-open');
    const iconEyeClosed = eyeIcon.getAttribute('data-eye-closed');

    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        eyeIcon.src = iconEyeOpen;
    } else {
        passwordInput.type = 'password';
        eyeIcon.src = iconEyeClosed;
    }
}