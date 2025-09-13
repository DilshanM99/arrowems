<div class="container mx-auto">
    <h1 class="text-3xl font-bold mb-6">Edit Employee</h1>
    <?php echo validation_errors('<p class="text-red-500 mb-2">', '</p>'); ?>
    <?php echo form_open('employee/edit/' . $employee['id']); ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="mb-4">
                <label for="first_name" class="block text-gray-700">First Name</label>
                <input type="text" name="first_name" id="first_name" class="w-full px-3 py-2 border rounded" value="<?php echo set_value('first_name', $employee['first_name']); ?>" required>
            </div>
            <div class="mb-4">
                <label for="middle_name" class="block text-gray-700">Middle Name</label>
                <input type="text" name="middle_name" id="middle_name" class="w-full px-3 py-2 border rounded" value="<?php echo set_value('middle_name', $employee['middle_name']); ?>">
            </div>
            <div class="mb-4">
                <label for="last_name" class="block text-gray-700">Last Name</label>
                <input type="text" name="last_name" id="last_name" class="w-full px-3 py-2 border rounded" value="<?php echo set_value('last_name', $employee['last_name']); ?>" required>
            </div>
            <div class="mb-4">
                <label for="nic" class="block text-gray-700">NIC</label>
                <input type="text" name="nic" id="nic" class="w-full px-3 py-2 border rounded" value="<?php echo set_value('nic', $employee['nic']); ?>" required>
            </div>
            <div class="mb-4">
                <label for="phone" class="block text-gray-700">Phone</label>
                <input type="text" name="phone" id="phone" class="w-full px-3 py-2 border rounded" value="<?php echo set_value('phone', $employee['phone']); ?>" required>
            </div>
            <div class="mb-4">
                <label for="join_date" class="block text-gray-700">Join Date</label>
                <input type="date" name="join_date" id="join_date" class="w-full px-3 py-2 border rounded" value="<?php echo set_value('join_date', $employee['join_date']); ?>" required>
            </div>
            <div class="mb-4">
                <label for="designation_id" class="block text-gray-700">Designation</label>
                <select name="designation_id" id="designation_id" class="w-full px-3 py-2 border rounded" required>
                    <option value="">Select Designation</option>
                    <?php foreach ($designations as $des): ?>
                        <option value="<?php echo $des['id']; ?>" <?php echo set_select('designation_id', $des['id'], $employee['designation_id'] == $des['id']); ?>><?php echo $des['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="mb-4">
                <label for="department_id" class="block text-gray-700">Department</label>
                <select name="department_id" id="department_id" class="w-full px-3 py-2 border rounded" required>
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $dep): ?>
                        <option value="<?php echo $dep['id']; ?>" <?php echo set_select('department_id', $dep['id'], $employee['department_id'] == $dep['id']); ?>><?php echo $dep['name']; ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Update Employee</button>
    <?php echo form_close(); ?>
</div>