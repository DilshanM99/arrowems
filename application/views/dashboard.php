<!-- Header with logout -->
<div class="container mx-auto p-4">
    <h1 class="text-3xl font-bold">Dashboard</h1>
    <a href="<?php echo site_url('employee/create'); ?>" class="bg-green-500 text-white px-4 py-2 rounded">Add Employee</a>
    <table class="min-w-full bg-white mt-4">
        <thead>
            <tr>
                <th class="py-2">Name</th>
                <th>NIC</th>
                <th>Phone</th>
                <th>Join Date</th>
                <th>Designation</th>
                <th>Department</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($employees as $emp): ?>
                <tr>
                    <td><?php echo $emp['first_name'] . ' ' . $emp['middle_name'] . ' ' . $emp['last_name']; ?></td>
                    <td><?php echo $emp['nic']; ?></td>
                    <td><?php echo $emp['phone']; ?></td>
                    <td><?php echo $emp['join_date']; ?></td>
                    <!-- Fetch designation/dept names via join in model for production -->
                    <td>Actions: Edit/Delete links</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <!-- Section for adding designations/departments with forms -->
</div>