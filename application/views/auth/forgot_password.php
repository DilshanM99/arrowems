<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArrowEMS - Login</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
</head>
<body class="bg-gray-100">
<div class="flex items-center justify-center h-screen bg-gray-100">
    <div class="bg-white p-8 rounded shadow-md w-full max-w-md">
        <h2 class="text-2xl font-bold mb-6 text-center">Forgot Password</h2>
        <?php if ($this->session->flashdata('error')): ?>
            <p class="text-red-500 mb-4"><?php echo $this->session->flashdata('error'); ?></p>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')): ?>
            <p class="text-green-500 mb-4"><?php echo $this->session->flashdata('success'); ?></p>
        <?php endif; ?>
        <?php echo validation_errors('<p class="text-red-500 mb-2">', '</p>'); ?>
        <?php echo form_open('auth/forgot_password'); ?>
            <div class="mb-4">
                <label for="username" class="block text-gray-700">Email</label>
                <input type="text" name="username" id="username" class="w-full px-3 py-2 border rounded" value="<?php echo set_value('username'); ?>" required>
            </div>
            <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded hover:bg-blue-600">Reset Password</button>
        <?php echo form_close(); ?>
        <div class="mt-4 text-center">
            <a href="<?php echo site_url('auth'); ?>" class="text-blue-500">Back to Login</a>
        </div>
    </div>
</div>
</body>
</html>