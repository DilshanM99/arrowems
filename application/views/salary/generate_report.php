<div class="container mx-auto px-4 py-4">
    <h2 class="text-xl font-bold mb-4"><?php echo $title; ?></h2>
    <?php if ($this->session->flashdata('success')): ?>
        <p class="text-green-500 mb-2"><?php echo $this->session->flashdata('success'); ?></p>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <p class="text-red-500 mb-2"><?php echo $this->session->flashdata('error'); ?></p>
    <?php endif; ?>

    <form method="POST" action="<?php echo site_url('salary/generate_report'); ?>" class="mb-4 bg-white p-4 rounded-lg shadow-md">
        <div class="mb-4">
            <label for="employee_id" class="block text-gray-700 font-medium">Select Employee</label>
            <select name="employee_id" id="employee_id" class="w-full p-2 border rounded" <?php echo $employee_id ? 'disabled' : ''; ?>>
                <option value="">Select an Employee</option>
                <?php foreach ($employees as $employee): ?>
                    <option value="<?php echo $employee['id']; ?>" <?php echo $employee_id == $employee['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($employee['first_name'] . ' ' . $employee['last_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="mb-4">
            <label for="month" class="block text-gray-700 font-medium">Select Month</label>
            <input type="month" name="month" id="month" class="w-full p-2 border rounded" value="<?php echo date('Y-m'); ?>" required>
        </div>
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Generate Report</button>
    </form>
    

    <?php if ($employee_id && isset($reports) && !empty($reports)): ?>
        <div class="bg-white p-4 rounded-lg shadow-md">
            <h3 class="text-lg font-semibold mb-2">Salary Reports for <?php echo htmlspecialchars($reports[0]['first_name'] . ' ' . $reports[0]['last_name']); ?></h3>
            <table class="min-w-full border-collapse">
                <thead>
                    <tr class="bg-gray-200 text-gray-700">
                        <th class="py-2 px-4 border-b">Month</th>
                        <th class="py-2 px-4 border-b">Basic Salary</th>
                        <th class="py-2 px-4 border-b">Gross Salary</th>
                        <th class="py-2 px-4 border-b">Net Salary</th>
                        <th class="py-2 px-4 border-b">Generated At</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reports as $report): ?>
                        <tr class="hover:bg-gray-100">
                            <td class="py-2 px-4 border-b"><?php echo date('Y-m', strtotime($report['month'])); ?></td>
                            <td class="py-2 px-4 border-b"><?php echo number_format($report['basic_salary'], 2); ?></td>
                            <td class="py-2 px-4 border-b"><?php echo number_format($report['gross_salary'], 2); ?></td>
                            <td class="py-2 px-4 border-b"><?php echo number_format($report['net_salary'], 2); ?></td>
                            <td class="py-2 px-4 border-b"><?php echo date('Y-m-d H:i:s', strtotime($report['generated_at'])); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php elseif ($employee_id): ?>
        <p class="text-gray-500">No salary reports available for this employee.</p>
    <?php endif; ?>
</div>