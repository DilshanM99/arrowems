<div class="container mx-auto">
    <header class="bg-white p-4 rounded-lg shadow-md mb-6">
        <h2 class="text-lg font-semibold">Add Employee</h2>
    </header>
    <!-- <h1 class="text-3xl font-bold mb-6">Add Employee</h1> -->
    <?php echo validation_errors('<p class="text-red-500 mb-2">', '</p>'); ?>
    <?php echo form_open('employee/create'); ?>
    <div class="bg-white p-4 rounded-lg shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="mb-4">
                <label for="first_name" class="block text-gray-700">First Name</label>
                <input type="text" name="first_name" id="first_name" class="w-full px-3 py-2 border rounded"
                    value="<?php echo set_value('first_name'); ?>" required>
            </div>
            <div class="mb-4">
                <label for="middle_name" class="block text-gray-700">Middle Name</label>
                <input type="text" name="middle_name" id="middle_name" class="w-full px-3 py-2 border rounded"
                    value="<?php echo set_value('middle_name'); ?>">
            </div>
            <div class="mb-4">
                <label for="last_name" class="block text-gray-700">Last Name</label>
                <input type="text" name="last_name" id="last_name" class="w-full px-3 py-2 border rounded"
                    value="<?php echo set_value('last_name'); ?>" required>
            </div>
            <div class="mb-4">
                <label for="nic" class="block text-gray-700">NIC</label>
                <input type="text" name="nic" id="nic" class="w-full px-3 py-2 border rounded"
                    value="<?php echo set_value('nic'); ?>" required>
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-gray-700">Phone</label>
                <input type="text" name="phone" id="phone" class="w-full px-3 py-2 border rounded"
                    value="<?php echo set_value('phone'); ?>" required>
            </div>
            <div class="mb-4">
                <label for="join_date" class="block text-gray-700">Join Date</label>
                <input type="date" name="join_date" id="join_date" class="w-full px-3 py-2 border rounded"
                    value="<?php echo set_value('join_date'); ?>" required>
            </div>
            <div class="mb-4">
                <label for="designation_id" class="block text-gray-700">Designation</label>
                <select name="designation_id" id="designation_id" class="w-full px-3 py-2 border rounded" required>
                    <option value="">Select Designation</option>
                    <?php foreach ($designations as $des): ?>
                        <option value="<?php echo $des['id']; ?>" <?php echo set_select('designation_id', $des['id']); ?>>
                            <?php echo $des['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-4">
                <label for="department_id" class="block text-gray-700">Department</label>
                <select name="department_id" id="department_id" class="w-full px-3 py-2 border rounded" required>
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dep): ?>
                        <option value="<?php echo $dep['id']; ?>" <?php echo set_select('department_id', $dep['id']); ?>>
                            <?php echo $dep['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
    
    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 flex ml-auto mt-4 mb-4" title="Save Employee">Save Employee</button>
     </div>
    <?php echo form_close(); ?>

    <!-- <h2 class="text-xl font-bold mt-8 mb-4">Add New Designation</h2>
    <?php echo form_open('employee/create_designation'); ?>
        <div class="mb-4">
            <label for="name" class="block text-gray-700">Designation Name</label>
            <input type="text" name="name" id="name" class="w-full px-3 py-2 border rounded" required>
        </div>
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Add Designation</button>
    <?php echo form_close(); ?>

    <h2 class="text-xl font-bold mt-8 mb-4">Add New Department</h2>
    <?php echo form_open('employee/create_department'); ?>
        <div class="mb-4">
            <label for="name" class="block text-gray-700">Department Name</label>
            <input type="text" name="name" id="name" class="w-full px-3 py-2 border rounded" required>
        </div>
        <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">Add Department</button>
    <?php echo form_close(); ?> -->

    <div class="grid grid-cols-2 gap-6 mt-12">
        <!-- <div class="bg-white shadow-lg rounded-lg p-6">
            <h2 class="text-xl font-bold mt-1 mb-4">Add New Designation</h2>
            <?php echo form_open('employee/create_designation'); ?>
            <div>
                <div class="mb-4">
                    <label for="designation_name" class="block text-gray-700">Designation Name</label>
                    <div class="flex items-center space-x-4 block">
                        <input type="text" name="name" id="designation_name" class="w-full px-3 py-2 border rounded"
                            required>
                        <button type="submit"
                            class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 w-auto" title="Add Designation">Add</button>
                    </div>
                </div>
            </div>
            <?php echo form_close(); ?>


            <?php if ($this->session->flashdata('designation_success')): ?>
                <p class="text-green-500 mt-2"><?php echo $this->session->flashdata('designation_success'); ?></p>
            <?php endif; ?>
            <?php if ($this->session->flashdata('designation_error')): ?>
                <p class="text-red-500 mt-2"><?php echo $this->session->flashdata('designation_error'); ?></p>
            <?php endif; ?>
            <h3 class="text-lg font-semibold mt-6">Existing Designations</h3>
            <ul class="list-disc pl-5 mt-2">
                <?php $designations = $this->Employee_model->get_designations();
                foreach ($designations as $designation): ?>
                    <li class="flex justify-between items-center">
                        <?php echo htmlspecialchars($designation['name']); ?>
                        <a href="<?php echo site_url('employee/delete_designation/' . $designation['id']); ?>"
                            class="text-red-500 hover:text-red-700"
                            onclick="return confirm('Are you sure you want to delete this designation?')"
                            title="Delete Designation"><i class="fa-regular fa-trash-can"></i></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div> -->
        <!-- <div class="bg-white shadow-lg rounded-lg p-6">
            <h2 class="text-xl font-bold mt-1 mb-4">Add New Department</h2>
            <?php echo form_open('employee/create_department'); ?>
            <div>
                <div class="mb-4">
                    <label for="department_name" class="block text-gray-700">Department Name</label>
                    <div class="flex items-center space-x-4 block">
                        <input type="text" name="name" id="department_name" class="w-full px-3 py-2 border rounded"
                            required>
                        <button type="submit"
                            class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 w-auto" title="Add Department">Add</button>
                    </div>
                </div>
            </div>
            <?php echo form_close(); ?>
            <?php if ($this->session->flashdata('department_success')): ?>
                <p class="text-green-500 mt-2"><?php echo $this->session->flashdata('department_success'); ?></p>
            <?php endif; ?>
            <?php if ($this->session->flashdata('department_error')): ?>
                <p class="text-red-500 mt-2"><?php echo $this->session->flashdata('department_error'); ?></p>
            <?php endif; ?>
            <h3 class="text-lg font-semibold mt-6">Existing Departments</h3>
            <ul class="list-disc pl-5 mt-2">
                <?php $departments = $this->Employee_model->get_departments();
                foreach ($departments as $department): ?>
                    <li class="flex justify-between items-center">
                        <?php echo htmlspecialchars($department['name']); ?>
                        <a href="<?php echo site_url('employee/delete_department/' . $department['id']); ?>"
                            class="text-red-500 hover:text-red-700"
                            onclick="return confirm('Are you sure you want to delete this department?')"
                            title="Delete Department"><i class="fa-regular fa-trash-can"></i></a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div> -->
    </div>
</div>