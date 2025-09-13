<div class="container mx-auto px-4 py-6">
    <header class="bg-white p-4 rounded-lg shadow-md mb-6">
        <h2 class="text-lg font-semibold">View Departments</h2>
    </header>
    <div class="bg-white shadow-lg rounded-lg p-4">
        <?php echo form_open('employee/create_department'); ?>
        <div class="flex items-center space-x-2">
            <h2 class="text-xl font-bold whitespace-nowrap mr-6">Add New Department</h2> <!-- Added mr-4 -->
            <input type="text" name="name" id="department_name" class="flex-1 px-2 py-1 border rounded h-8"
                placeholder="Department Name" required>
            <button type="submit" class="bg-green-500 text-white px-4 py-1 rounded hover:bg-green-600 h-8"
                title="Add Department">Add</button>
        </div>
        <?php echo form_close(); ?>
        <?php if ($this->session->flashdata('department_success')): ?>
            <p class="text-green-500 mt-1"><?php echo $this->session->flashdata('department_success'); ?></p>
        <?php endif; ?>
        <?php if ($this->session->flashdata('department_error')): ?>
            <p class="text-red-500 mt-1"><?php echo $this->session->flashdata('department_error'); ?></p>
        <?php endif; ?>
    </div>

    <div class="bg-white p-4 rounded-lg shadow-md mt-4">
        <ul class="list-disc pl-5 mt-2">
            <?php if (empty($departments)): ?>
                <li class="text-gray-500">No departments found.</li>
            <?php else: ?>
                <?php foreach ($departments as $department): ?>
                    <li class="flex justify-between items-center py-2 border-b border-gray-200">
                        <span class="text-gray-700"><?php echo htmlspecialchars($department['name']); ?></span>
                        <a href="<?php echo site_url('employee/delete_department/' . $department['id']); ?>"
                            class="text-red-500 hover:text-red-700"
                            onclick="return confirm('Are you sure you want to delete this department?')"
                            title="Delete Department"><i class="fa-regular fa-trash-can"></i></a>
                    </li>
                <?php endforeach; ?>
            <?php endif; ?>
        </ul>
    </div>


</div>