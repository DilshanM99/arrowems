<div class="container mx-auto px-4 py-6">
    <header class="bg-white p-4 rounded-lg shadow-md mb-6">
        <h2 class="text-lg font-semibold">View Employee</h2>
    </header>
    <div class="bg-white p-4 rounded-lg shadow-md">
        <?php if ($this->session->flashdata('error')): ?>
            <p class="text-red-500 mt-2"><?php echo $this->session->flashdata('error'); ?></p>
        <?php endif; ?>
        <!-- <?php if ($employee): ?>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p><strong>ID:</strong> <?php echo htmlspecialchars($employee['id']); ?></p>
                    <p><strong>First Name:</strong> <?php echo htmlspecialchars($employee['first_name']); ?></p>
                    <p><strong>Middle Name:</strong> <?php echo htmlspecialchars($employee['middle_name'] ?? 'N/A'); ?></p>
                    <p><strong>Last Name:</strong> <?php echo htmlspecialchars($employee['last_name']); ?></p>
                    <p><strong>NIC:</strong> <?php echo htmlspecialchars($employee['nic']); ?></p>
                </div>
                <div>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($employee['phone']); ?></p>
                    <p><strong>Join Date:</strong> <?php echo htmlspecialchars($employee['join_date']); ?></p>
                    <p><strong>Department:</strong> <?php echo htmlspecialchars($employee['department_name'] ?? 'N/A'); ?></p>
                    <p><strong>Designation:</strong> <?php echo htmlspecialchars($employee['designation_name'] ?? 'N/A'); ?></p>
                </div>
            </div>
            <a href="<?php echo site_url('employee'); ?>" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Back to List</a>
        <?php else: ?>
            <p class="text-red-500">Employee data not available.</p>
        <?php endif; ?> -->
        <?php if ($employee): ?>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 bg-white rounded-lg ">
        <div class="bg-gradient-to-br from-gray-50 to-white p-2 rounded-lg border border-gray-200 hover:shadow-lg transition-shadow duration-200">
            <h3 class="text-sm font-medium text-gray-700 mb-1">Personal Info</h3>
            <div class="space-y-1 text-sm">
                <p class="flex justify-between"><span class="font-semibold text-gray-800">ID:</span> <span class="text-gray-900"><?php echo htmlspecialchars($employee['id']); ?></span></p>
                <p class="flex justify-between"><span class="font-semibold text-gray-800">First Name:</span> <span class="text-gray-900"><?php echo htmlspecialchars($employee['first_name']); ?></span></p>
                <p class="flex justify-between"><span class="font-semibold text-gray-800">Middle Name:</span> <span class="text-gray-900"><?php echo htmlspecialchars($employee['middle_name'] ?? 'N/A'); ?></span></p>
                <p class="flex justify-between"><span class="font-semibold text-gray-800">Last Name:</span> <span class="text-gray-900"><?php echo htmlspecialchars($employee['last_name']); ?></span></p>
                <p class="flex justify-between"><span class="font-semibold text-gray-800">NIC:</span> <span class="text-gray-900"><?php echo htmlspecialchars($employee['nic']); ?></span></p>
            </div>
        </div>
        <div class="bg-gradient-to-br from-gray-50 to-white p-2 rounded-lg border border-gray-200 hover:shadow-lg transition-shadow duration-200">
            <h3 class="text-sm font-medium text-gray-700 mb-1">Employment Info</h3>
            <div class="space-y-1 text-sm">
                <p class="flex justify-between"><span class="font-semibold text-gray-800">Phone:</span> <span class="text-gray-900"><?php echo htmlspecialchars($employee['phone']); ?></span></p>
                <p class="flex justify-between"><span class="font-semibold text-gray-800">Join Date:</span> <span class="text-gray-900"><?php echo htmlspecialchars($employee['join_date']); ?></span></p>
                <p class="flex justify-between"><span class="font-semibold text-gray-800">Department:</span> <span class="text-gray-900"><?php echo htmlspecialchars($employee['department_name'] ?? 'N/A'); ?></span></p>
                <p class="flex justify-between"><span class="font-semibold text-gray-800">Designation:</span> <span class="text-gray-900"><?php echo htmlspecialchars($employee['designation_name'] ?? 'N/A'); ?></span></p>
            </div>
        </div>
    </div>
    <div class="text-center mt-3">
        <!-- <a href="<?php echo site_url('employee'); ?>" class="inline-block bg-theme-primary text-white px-3 py-1.5 rounded hover:bg-theme-secondary transition-colors duration-200 text-sm">Back to List</a> -->
                <a href="<?php echo site_url('employee'); ?>" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Back to List</a>

    </div>
<?php else: ?>
    <div class="bg-red-100 border border-red-400 text-red-700 px-3 py-2 rounded text-center">
        <p>Employee data not available.</p>
    </div>
<?php endif; ?>
    </div>
</div>