<div class="container mx-auto">
    <h1 class="text-3xl font-bold mb-6">My Profile</h1>
    <div class="bg-white p-6 rounded shadow-md">
        <p><strong>Full Name:</strong> <?php echo $employee['first_name'] . ' ' . ($employee['middle_name'] ? $employee['middle_name'] . ' ' : '') . $employee['last_name']; ?></p>
        <p><strong>Username:</strong> <?php echo $employee['username']; ?></p>
        <p><strong>NIC:</strong> <?php echo $employee['nic']; ?></p>
        <p><strong>Phone:</strong> <?php echo $employee['phone']; ?></p>
        <p><strong>Join Date:</strong> <?php echo $employee['join_date']; ?></p>
        <p><strong>Designation:</strong> <?php echo $employee['designation_name']; ?></p>
        <p><strong>Department:</strong> <?php echo $employee['department_name']; ?></p>
    </div>
</div>