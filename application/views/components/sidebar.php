<!-- <aside class="w-64 bg-gray-800 text-white h-screen p-4">
    <ul>
        <?php if ($this->session->userdata('user')['role'] == 'admin'): ?>
            <li><a href="<?php echo site_url('dashboard'); ?>" class="block py-2 px-4 hover:bg-gray-700">Dashboard</a></li>
            <li><a href="<?php echo site_url('employee/create'); ?>" class="block py-2 px-4 hover:bg-gray-700">Add Employee</a></li>
        <?php else: ?>
            <li><a href="<?php echo site_url('dashboard'); ?>" class="block py-2 px-4 hover:bg-gray-700">My Profile</a></li>
        <?php endif; ?>
    </ul>
</aside> -->

<!-- <aside class="w-64 bg-gray-900 text-white h-screen p-4 shadow-lg">
    <ul class="space-y-2">
        <?php if ($this->session->userdata('user')['role'] == 'admin'): ?>
            <li><a href="<?php echo site_url('dashboard'); ?>" class="block py-2 px-4 rounded-lg hover:bg-gray-700 transition duration-150">Dashboard</a></li>
            <li><a href="<?php echo site_url('employee/create'); ?>" class="block py-2 px-4 rounded-lg hover:bg-gray-700 transition duration-150">Add Employee</a></li>
        <?php else: ?>
            <li><a href="<?php echo site_url('dashboard'); ?>" class="block py-2 px-4 rounded-lg hover:bg-gray-700 transition duration-150">My Profile</a></li>
        <?php endif; ?>
    </ul>
</aside> -->

<!-- <aside class="w-64 bg-white text-gray-800 h-screen p-4 shadow-lg">
    <ul class="space-y-2">
        <?php if ($this->session->userdata('user')['role'] == 'admin'): ?>
            <li><a href="<?php echo site_url('dashboard'); ?>" class="block py-2 px-4 rounded-lg hover:bg-gray-100 transition duration-150">Dashboard</a></li>
            <li><a href="<?php echo site_url('employee/create'); ?>" class="block py-2 px-4 rounded-lg hover:bg-gray-100 transition duration-150">Add Employee</a></li>
        <?php else: ?>
            <li><a href="<?php echo site_url('dashboard'); ?>" class="block py-2 px-4 rounded-lg hover:bg-gray-100 transition duration-150">My Profile</a></li>
        <?php endif; ?>
    </ul>
</aside> -->

<aside class="w-64 bg-white text-gray-800 min-h-screen p-4 shadow-lg">
    <!-- <div class="mb-6">
        <h2 class="text-xl font-semibold">ArrowEMS</h2>
    </div> -->
    <ul class="space-y-2">
        <?php if ($this->session->userdata('user')['role'] == 'admin'): ?>
            <li>
                <a href="<?php echo site_url('dashboard'); ?>"
                    class="flex items-center py-2 px-4 rounded-lg hover:bg-gray-100 transition duration-150 <?php echo (current_url() == site_url('dashboard') ? 'bg-gray-100' : ''); ?>">
                    <i class="fa-regular fa-house mr-4"></i> Dashboard
                </a>
            </li>
            <!-- <li>
                <div class="flex items-center py-2 px-4 rounded-lg hover:bg-gray-100 cursor-pointer" onclick="toggleSubmenu('employee-submenu')">
                    <i class="fa-regular fa-user mr-4"></i> Employee
                    <i class="fas fa-chevron-down ml-auto"></i>
                </div>
                <ul id="employee-submenu" class="pl-4 space-y-1 hidden">
                    <li><a href="<?php echo site_url('dashboard'); ?>" class="flex items-center justify-between py-1 px-4 rounded-lg hover:bg-gray-100 transition duration-150">View Employees <i class="fa-regular fa-eye"></i></a></li>
                    <li><a href="<?php echo site_url('employee/create'); ?>" class="flex items-center justify-between py-1 px-4 rounded-lg hover:bg-gray-100 transition duration-150">Add Employee <i class="fa-solid fa-plus"></i></a></li>
                </ul>
            </li> -->
            <li>
                <div class="flex items-center py-2 px-4 rounded-lg hover:bg-gray-100 cursor-pointer transition duration-150 <?php echo (stripos(current_url(), 'employee') !== false ? 'bg-gray-100' : ''); ?>"
                    onclick="toggleSubmenu('employee-submenu')">
                    <i class="fa-regular fa-user mr-4"></i> Employee
                    <i class="fas fa-chevron-down ml-auto"></i>
                </div>
                <ul id="employee-submenu"
                    class="pl-4 space-y-1 mt-1 <?php echo (stripos(current_url(), 'employee') !== false ? '' : 'hidden'); ?>">
                    <li><a href="<?php echo site_url('employee'); ?>"
                            class="flex items-center justify-between py-1 px-4 rounded-lg hover:bg-gray-100 transition duration-150 <?php echo (current_url() == site_url('employee') ? 'bg-gray-100' : ''); ?>">View
                            Employees <i class="fa-regular fa-eye"></i></a></a></li>
                    <li><a href="<?php echo site_url('employee/create'); ?>"
                            class="flex items-center justify-between py-1 px-4 rounded-lg hover:bg-gray-100 transition duration-150 <?php echo (current_url() == site_url('employee/create') ? 'bg-gray-100' : ''); ?>">Add
                            Employee <i class="fa-solid fa-plus"></i></a></li>
                    <li><a href="<?php echo site_url('employee/department'); ?>"
                            class="flex items-center justify-between py-1 px-4 rounded-lg hover:bg-gray-100 transition duration-150 <?php echo (current_url() == site_url('employee/department') ? 'bg-gray-100' : ''); ?>">View
                            Departments <i class="fa-regular fa-eye"></i></a></li>
                    <!-- <li><a href="<?php echo site_url('department/create'); ?>" class="block py-1 px-4 rounded-lg transition duration-150 <?php echo (current_url() == site_url('department/create') ? 'bg-gray-100' : ''); ?>">Add Department</a></li> -->
                    <li><a href="<?php echo site_url('employee/designation'); ?>"
                            class="flex items-center justify-between py-1 px-4 rounded-lg hover:bg-gray-100 transition duration-150 <?php echo (current_url() == site_url('employee/designation') ? 'bg-gray-100' : ''); ?>">View
                            Designations <i class="fa-regular fa-eye"></i></a></li>
                    <!-- <li><a href="<?php echo site_url('designation/create'); ?>" class="block py-1 px-4 rounded-lg transition duration-150 <?php echo (current_url() == site_url('designation/create') ? 'bg-gray-100' : ''); ?>">Add Designation</a></li>         -->
                </ul>
            </li>
        <?php else: ?>
            <li>
                <a href="<?php echo site_url('dashboard'); ?>"
                    class="flex items-center py-2 px-4 rounded-lg hover:bg-gray-100 transition duration-150">
                    <i class="fas fa-user mr-2"></i> My Profile
                </a>
            </li>
        <?php endif; ?>
    </ul>
    <script>
        function toggleSubmenu(id) {
            const submenu = document.getElementById(id);
            if (submenu.classList.contains('hidden')) {
                submenu.classList.remove('hidden');
            } else {
                submenu.classList.add('hidden');
            }
        }
    </script>
</aside>