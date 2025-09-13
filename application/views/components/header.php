<!-- <header class="bg-blue-600 text-white p-4">
    <div class="container mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold">ArrowEMS</h1>
        <nav>
            <?php if ($this->session->userdata('user')): ?>
                <span class="mr-4">Welcome, <?php echo $this->session->userdata('user')['username']; ?></span>
                <a href="<?php echo site_url('auth/logout'); ?>" class="bg-red-500 px-4 py-2 rounded hover:bg-red-600">Logout</a>
            <?php endif; ?>
        </nav>
    </div>
</header> -->
<header class="text-white p-4 shadow-md" style="background:#001646;">
    <div class="container mx-auto flex justify-between items-center">
        <h1 class="text-xl font-bold">ArrowEMS</h1>
        <nav class="flex items-center space-x-4">
            <?php if ($this->session->userdata('user')): ?>
                <span class="text-sm">Welcome, <?php echo htmlspecialchars($this->session->userdata('user')['username']); ?></span>
                <a href="<?php echo site_url('auth/logout'); ?>" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition duration-200">Logout</a>
            <?php endif; ?>
        </nav>
    </div>
</header>