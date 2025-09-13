<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>ArrowEMS Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/yourkit.js" crossorigin="anonymous"></script> <!-- For eye icon -->
</head>
<!-- <body class="bg-gray-100 flex items-center justify-center h-screen">
    <div class="bg-white p-8 rounded shadow-md w-96">
        <h2 class="text-2xl font-bold mb-6 text-center">Login</h2>
        <?php if ($this->session->flashdata('error')): ?>
            <p class="text-red-500 mb-4"><?php echo $this->session->flashdata('error'); ?></p>
        <?php endif; ?>
        <?php echo validation_errors('<p class="text-red-500 mb-2">', '</p>'); ?>
        <?php echo form_open('auth/login'); ?>
            <div class="mb-4">
                <label for="username" class="block text-gray-700">Username/Email</label>
                <input type="text" name="username" id="username" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-4 relative">
                <label for="password" class="block text-gray-700">Password</label>
                <input type="password" name="password" id="password" class="w-full px-3 py-2 border rounded" required>
                <i class="fas fa-eye absolute right-3 top-9 cursor-pointer" onclick="togglePassword()"></i>
            </div>
            <div class="mb-4 flex items-center">
                <input type="checkbox" name="remember" id="remember">
                <label for="remember" class="ml-2 text-gray-700">Remember Me</label>
            </div>
            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">Login</button>
        <?php echo form_close(); ?>
        <div class="mt-4 text-center">
            <a href="<?php echo site_url('auth/signup'); ?>" class="text-blue-500">Signup</a> |
            <a href="<?php echo site_url('auth/forgot_password'); ?>" class="text-blue-500">Forgot Password?</a>
        </div>
    </div>
    <script>
        function togglePassword() {
            const pw = document.getElementById('password');
            const icon = document.querySelector('.fa-eye');
            if (pw.type === 'password') {
                pw.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                pw.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
</body> -->
</html>