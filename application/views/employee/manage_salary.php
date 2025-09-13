<div class="container mx-auto px-4 py-4">
    <h2 class="text-xl font-bold mb-4"><?php echo $title; ?></h2>
    <?php if ($this->session->flashdata('success')): ?>
        <p class="text-green-500 mb-2"><?php echo $this->session->flashdata('success'); ?></p>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <p class="text-red-500 mb-2"><?php echo $this->session->flashdata('error'); ?></p>
    <?php endif; ?>

    <form method="POST" action="<?php echo site_url('employee/manage_salary'); ?>" class="bg-white p-4 rounded-lg shadow-md">
        <div class="mb-4">
            <label for="employee_id" class="block text-gray-700 font-medium">Select Employee</label>
            <select name="employee_id" id="employee_id" class="w-full p-2 border rounded" required>
                <option value="">Select an Employee</option>
                <?php foreach ($employees as $employee): ?>
                    <option value="<?php echo $employee['id']; ?>">
                        <?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-4">
            <label for="basic_salary" class="block text-gray-700 font-medium">Basic Salary</label>
            <input type="number" name="basic_salary" id="basic_salary" class="w-full p-2 border rounded" step="0.01" required>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-medium">Allowances</label>
            <?php for ($i = 0; $i < 2; $i++): ?> <!-- Allow up to 2 allowances for now -->
                <div class="flex space-x-2 mb-2">
                    <select name="allowance_id[]" class="w-1/2 p-2 border rounded">
                        <option value="">Select Allowance</option>
                        <?php foreach ($allowances as $allowance): ?>
                            <option value="<?php echo $allowance['id']; ?>">
                                <?php echo htmlspecialchars($allowance['name'] . ' (' . $allowance['type'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" name="amount[]" class="w-1/2 p-2 border rounded" step="0.01" placeholder="Amount">
                </div>
            <?php endfor; ?>
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 font-medium">Deductions</label>
            <?php for ($i = 0; $i < 2; $i++): ?> <!-- Allow up to 2 deductions for now -->
                <div class="flex space-x-2 mb-2">
                    <select name="deduction_id[]" class="w-1/2 p-2 border rounded">
                        <option value="">Select Deduction</option>
                        <?php foreach ($deductions as $deduction): ?>
                            <option value="<?php echo $deduction['id']; ?>">
                                <?php echo htmlspecialchars($deduction['name'] . ' (' . $deduction['type'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" name="amount[]" class="w-1/2 p-2 border rounded" step="0.01" placeholder="Amount">
                </div>
            <?php endfor; ?>
        </div>
        <button type="submit" class="bg-theme-primary text-white px-4 py-2 rounded hover:bg-theme-secondary">Save Salary Template</button>
    </form>
</div>