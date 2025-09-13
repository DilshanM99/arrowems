<!-- <div class="container mx-auto px-4 py-6">
    <header class="bg-white p-4 rounded-lg shadow-md mb-6">
        <h2 class="text-lg font-semibold">View Employees</h2>
    </header>

    <div class="bg-white p-4 rounded-lg shadow-md">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Employee ID</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name with</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Department</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Designation</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date of Joining</th>
                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php if (empty($employees)): ?>
                    <tr>
                        <td colspan="7" class="px-4 py-4 text-center text-gray-500">No employees found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($employees as $emp): ?>
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2 text-sm text-gray-900">#EMP<?php echo str_pad($emp['id'], 6, '0', STR_PAD_LEFT); ?></td>
                            <td class="px-4 py-2 text-sm text-gray-600"><?php echo htmlspecialchars($emp['first_name'] . ' ' . ($emp['middle_name'] ? $emp['middle_name'] . ' ' : '') . $emp['last_name']); ?></td>
                            <td class="px-4 py-2 text-sm text-gray-600"><?php echo htmlspecialchars($emp['username']); ?></td>
                            <td class="px-4 py-2 text-sm text-gray-600"><?php echo htmlspecialchars($emp['department_name'] ?: 'N/A'); ?></td>
                            <td class="px-4 py-2 text-sm text-gray-600"><?php echo htmlspecialchars($emp['designation_name'] ?: 'N/A'); ?></td>
                            <td class="px-4 py-2 text-sm text-gray-600"><?php echo htmlspecialchars($emp['join_date'] ?: 'N/A'); ?></td>
                            <td class="px-4 py-2 text-sm flex space-x-2">
                                <a href="<?php echo site_url('employee/edit/' . $emp['id']); ?>" class="text-green-500 hover:text-green-700" title="View"><i class="fas fa-eye"></i></a>
                                <a href="<?php echo site_url('employee/edit/' . $emp['id']); ?>" class="text-yellow-500 hover:text-yellow-700" title="Edit"><i class="fas fa-edit"></i></a>
                                <a href="<?php echo site_url('employee/delete/' . $emp['id']); ?>" class="text-red-500 hover:text-red-700" title="Delete" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div> -->

<div class="container mx-auto px-4 py-6">
    <header class="bg-white p-4 rounded-lg shadow-md mb-6">
        <h2 class="text-lg font-semibold">View Employees</h2>
    </header>
    <div class="bg-white p-4 rounded-lg shadow-md">
        <?php if ($this->session->flashdata('success')): ?>
            <p class="text-green-500 mt-2"><?php echo $this->session->flashdata('success'); ?></p>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
            <p class="text-red-500 mt-2"><?php echo $this->session->flashdata('error'); ?></p>
        <?php endif; ?>

        <!-- Filter Section -->
        <div class="mb-4 p-4 bg-gray-50 rounded-lg">
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4 items-center"> <!-- Changed to items-center -->
                <div>
                    <label for="filter_name" class="block text-gray-700">Filter by Name</label>
                    <input type="text" id="filter_name" class="w-full px-3 py-2 border rounded h-10"
                        placeholder="Enter name...">
                </div>
                <div>
                    <label for="filter_department" class="block text-gray-700">Filter by Department</label>
                    <select id="filter_department" class="w-full px-3 py-2 border rounded h-10">
                        <option value="">All Departments</option>
                        <?php foreach ($departments as $dept): ?>
                            <option value="<?php echo strtolower(htmlspecialchars(trim($dept['name']))); ?>">
                                <?php echo htmlspecialchars($dept['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="filter_designation" class="block text-gray-700">Filter by Designation</label>
                    <select id="filter_designation" class="w-full px-3 py-2 border rounded h-10">
                        <option value="">All Designations</option>
                        <?php foreach ($designations as $des): ?>
                            <option value="<?php echo strtolower(htmlspecialchars(trim($des['name']))); ?>">
                                <?php echo htmlspecialchars($des['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div>
                    <label for="filter_join_date" class="block text-gray-700">Filter by Join Date</label>
                    <input type="date" id="filter_join_date" class="w-full px-3 py-2 border rounded h-10">
                </div>
                <div class="h-full flex items-end ">
                    <button id="clearFilters"
                        class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 w-full h-10">Clear
                        Filters</button>
                </div>
            </div>
        </div>

        <!-- Employee Table -->
        <table id="employeeTable" class="min-w-full bg-white border-collapse pt-3">
    <thead>
        <tr class="bg-gray-200 text-gray-700">
            <th class="py-2 px-4 border-b">ID</th>
            <th class="py-2 px-4 border-b">First Name</th>
            <th class="py-2 px-4 border-b">Last Name</th>
            <th class="py-2 px-4 border-b">NIC</th>
            <th class="py-2 px-4 border-b">Department</th>
            <th class="py-2 px-4 border-b">Designation</th>
            <th class="py-2 px-4 border-b">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($employees as $employee): ?>
            <tr class="hover:bg-gray-100">
                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($employee['id']); ?></td>
                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($employee['first_name']); ?></td>
                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($employee['last_name']); ?></td>
                <td class="py-2 px-4 border-b"><?php echo htmlspecialchars($employee['nic']); ?></td>
                <td class="py-2 px-4 border-b capitalize"><?php echo strtolower(htmlspecialchars(trim($employee['department_name'] ?? 'N/A'))); ?></td>
                <td class="py-2 px-4 border-b capitalize"><?php echo strtolower(htmlspecialchars(trim($employee['designation_name'] ?? 'N/A'))); ?></td>
                <td class="py-2 px-4 border-b">
                    <a href="<?php echo site_url('employee/view/' . $employee['id']); ?>" class="text-green-500 hover:text-green-700 mr-2" title="View Employee"><i class="fas fa-eye"></i></a>
                    <a href="<?php echo site_url('employee/edit/' . $employee['id']); ?>" class="text-blue-500 hover:text-blue-700 mr-2" title="Edit Employee"><i class="fas fa-edit"></i></a>
                    <a href="<?php echo site_url('employee/delete/' . $employee['id']); ?>" class="text-red-500 hover:text-red-700" onclick="return confirm('Are you sure you want to delete this employee?')" title="Delete Employee"><i class="fas fa-trash"></i></a>
                </td>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
    </div>
</div>

<!-- DataTables JS and CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
    $(document).ready(function () {
        // var table = $('#employeeTable').DataTable({
            "pageLength": 10,
            "order": [[0, "asc"]], // Default sort by ID
            "columnDefs": [
                { "targets": [7, 8], "type": "string" } // Treat Department and Designation as strings
            ],
            "initComplete": function () {
                var api = this.api();
                api.columns().every(function () {
                    var column = this;
                    var select = $('#filter_' + column.index());
                    if (select.length) {
                        if (column.index() === 7) { // Department column
                            $('#filter_department').on('change', function () {
                                var val = $(this).val();
                                console.log('Department filter value:', val, 'Column data sample:', column.data().toArray().slice(0, 5)); // Debug
                                column.search(val ? val : '', true, false).draw();
                            });
                        } else if (column.index() === 8) { // Designation column
                            $('#filter_designation').on('change', function () {
                                var val = $(this).val();
                                console.log('Designation filter value:', val, 'Column data sample:', column.data().toArray().slice(0, 5)); // Debug
                                column.search(val ? val : '', true, false).draw();
                            });
                        }
                    }
                });
            }
        });

        var table = $('#employeeTable').DataTable({
        "pageLength": 10,
        "order": [[0, "asc"]],
        "columnDefs": [
            { "targets": [4, 5], "type": "string" } // Updated indices for Department and Designation
        ],
        "initComplete": function() {
            var api = this.api();
            api.columns().every(function() {
                var column = this;
                var select = $('#filter_' + column.index());
                if (select.length) {
                    if (column.index() === 4) { // Department (was 7)
                        $('#filter_department').on('change', function() {
                            var val = $(this).val();
                            console.log('Department filter value:', val, 'Column data sample:', column.data().toArray().slice(0, 5));
                            column.search(val ? val : '', true, false).draw();
                        });
                    } else if (column.index() === 5) { // Designation (was 8)
                        $('#filter_designation').on('change', function() {
                            var val = $(this).val();
                            console.log('Designation filter value:', val, 'Column data sample:', column.data().toArray().slice(0, 5));
                            column.search(val ? val : '', true, false).draw();
                        });
                    }
                }
            });
        }
    });
    
        // Custom filters
        $('#filter_name').on('keyup', function () {
            table.column(1).search(this.value).draw(); // First Name column
        });
        $('#filter_join_date').on('change', function () {
            table.column(6).search(this.value).draw(); // Join Date column
        });

        // Clear Filters
        $('#clearFilters').on('click', function () {
            $('#filter_name').val('');
            $('#filter_department').val('');
            $('#filter_designation').val('');
            $('#filter_join_date').val('');
            table.search('').columns().search('').draw();
            console.log('Filters cleared');
        });
    });
</script>