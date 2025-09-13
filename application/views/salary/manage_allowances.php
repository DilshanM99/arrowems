<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">Manage Allowances</h1>
        <p class="text-gray-600">Create, update, and manage employee allowances</p>
    </div>

    <!-- Success/Error Messages -->
    <?php if ($this->session->flashdata('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6" role="alert">
            <div class="flex">
                <div class="py-1"><i class="fas fa-check-circle mr-2"></i></div>
                <div><?php echo $this->session->flashdata('success'); ?></div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6" role="alert">
            <div class="flex">
                <div class="py-1"><i class="fas fa-exclamation-circle mr-2"></i></div>
                <div><?php echo $this->session->flashdata('error'); ?></div>
            </div>
        </div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Create/Update Form -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h2 class="text-xl font-semibold text-gray-800 mb-6" id="form-title">
                    <i class="fas fa-plus-circle mr-2 text-blue-500"></i>Create New Allowance
                </h2>

                <form id="allowance-form" action="<?php echo base_url('salary/create_allowance'); ?>" method="POST">
                    <input type="hidden" id="allowance-id" name="id" value="">

                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Allowance Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Enter allowance name" required>
                    </div>

                    <div class="mb-4">
                        <label for="amount" class="block text-sm font-medium text-gray-700 mb-2">
                            Amount <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="amount" name="amount" step="0.01"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="Enter amount" required>
                    </div>

                    <div class="mb-6">
                        <label for="type" class="block text-sm font-medium text-gray-700 mb-2">
                            Type <span class="text-red-500">*</span>
                        </label>
                        <select id="type" name="type"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            required>
                            <option value="">Select type</option>
                            <option value="fixed">Fixed Amount</option>
                            <option value="percentage">Percentage</option>
                        </select>
                    </div>

                    <div class="flex gap-3">
                        <button type="submit" id="submit-btn"
                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition duration-200">
                            <i class="fas fa-save mr-2"></i>Create Allowance
                        </button>

                        <button type="button" id="cancel-btn"
                            class="px-4 py-2 border border-gray-300 text-gray-700 rounded-md hover:bg-gray-50 transition duration-200 hidden">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Allowances List -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-lg shadow-md">
                <div class="p-6 border-b border-gray-200">
                    <h2 class="text-xl font-semibold text-gray-800">
                        <i class="fas fa-list mr-2 text-green-500"></i>Existing Allowances
                    </h2>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Name</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Amount</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Type</th>
                                <th
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <?php if (!empty($allowances)): ?>
                                <?php foreach ($allowances as $allowance): ?>
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">
                                                <?php echo htmlspecialchars($allowance['name']); ?></div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm text-gray-900">
                                                <?php if ($allowance['type'] == 'percentage'): ?>
                                                    <?php echo number_format($allowance['amount'], 2); ?>%
                                                <?php else: ?>
                                                    $<?php echo number_format($allowance['amount'], 2); ?>
                                                <?php endif; ?>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                                    <?php echo $allowance['type'] == 'fixed' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800'; ?>">
                                                <i
                                                    class="fas <?php echo $allowance['type'] == 'fixed' ? 'fa-dollar-sign' : 'fa-percentage'; ?> mr-1"></i>
                                                <?php echo ucfirst($allowance['type']); ?>
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                            <div class="flex gap-2">
                                                <button
                                                    onclick="editAllowance(<?php echo htmlspecialchars(json_encode($allowance)); ?>)"
                                                    class="inline-flex items-center px-3 py-1 bg-yellow-100 text-yellow-800 text-xs font-medium rounded-md hover:bg-yellow-200 transition duration-200">
                                                    <i class="fas fa-edit mr-1"></i>Edit
                                                </button>
                                                <button
                                                    onclick="deleteAllowance(<?php echo $allowance['id']; ?>, '<?php echo htmlspecialchars($allowance['name']); ?>')"
                                                    class="inline-flex items-center px-3 py-1 bg-red-100 text-red-800 text-xs font-medium rounded-md hover:bg-red-200 transition duration-200">
                                                    <i class="fas fa-trash mr-1"></i>Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center">
                                        <div class="text-gray-500">
                                            <i class="fas fa-inbox text-4xl mb-4"></i>
                                            <p class="text-lg">No allowances found</p>
                                            <p class="text-sm">Create your first allowance using the form on the left</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="delete-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3 text-center">
            <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
            </div>
            <h3 class="text-lg font-medium text-gray-900 mt-4">Delete Allowance</h3>
            <div class="mt-2 px-7 py-3">
                <p class="text-sm text-gray-500">
                    Are you sure you want to delete "<span id="delete-allowance-name" class="font-medium"></span>"?
                    This action cannot be undone.
                </p>
            </div>
            <div class="items-center px-4 py-3">
                <button id="confirm-delete"
                    class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md shadow-sm hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-300 mr-2">
                    Delete
                </button>
                <button id="cancel-delete"
                    class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md shadow-sm hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    // Form elements
    const form = document.getElementById('allowance-form');
    const formTitle = document.getElementById('form-title');
    const submitBtn = document.getElementById('submit-btn');
    const cancelBtn = document.getElementById('cancel-btn');
    const allowanceIdInput = document.getElementById('allowance-id');
    const nameInput = document.getElementById('name');
    const amountInput = document.getElementById('amount');
    const typeInput = document.getElementById('type');

    // Modal elements
    const deleteModal = document.getElementById('delete-modal');
    const deleteAllowanceName = document.getElementById('delete-allowance-name');
    const confirmDeleteBtn = document.getElementById('confirm-delete');
    const cancelDeleteBtn = document.getElementById('cancel-delete');

    let deleteAllowanceId = null;

    // Edit allowance function
    function editAllowance(allowance) {
        allowanceIdInput.value = allowance.id;
        nameInput.value = allowance.name;
        amountInput.value = allowance.amount;
        typeInput.value = allowance.type;

        formTitle.innerHTML = '<i class="fas fa-edit mr-2 text-yellow-500"></i>Update Allowance';
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Update Allowance';
        cancelBtn.classList.remove('hidden');
        form.action = '<?php echo base_url('salary/update_allowance'); ?>';
    }

    // Cancel edit function
    cancelBtn.addEventListener('click', function () {
        resetForm();
    });

    // Reset form function
    function resetForm() {
        form.reset();
        allowanceIdInput.value = '';
        formTitle.innerHTML = '<i class="fas fa-plus-circle mr-2 text-blue-500"></i>Create New Allowance';
        submitBtn.innerHTML = '<i class="fas fa-save mr-2"></i>Create Allowance';
        cancelBtn.classList.add('hidden');
        form.action = '<?php echo base_url('salary/create_allowance'); ?>';
    }

    // Delete allowance function
    function deleteAllowance(id, name) {
        deleteAllowanceId = id;
        deleteAllowanceName.textContent = name;
        deleteModal.classList.remove('hidden');
    }

    // Confirm delete
    confirmDeleteBtn.addEventListener('click', function () {
        if (deleteAllowanceId) {
            window.location.href = '<?php echo base_url('salary/delete_allowance/'); ?>' + deleteAllowanceId;
        }
    });

    // Cancel delete
    cancelDeleteBtn.addEventListener('click', function () {
        deleteModal.classList.add('hidden');
        deleteAllowanceId = null;
    });

    // Close modal when clicking outside
    deleteModal.addEventListener('click', function (e) {
        if (e.target === deleteModal) {
            deleteModal.classList.add('hidden');
            deleteAllowanceId = null;
        }
    });

    // Form validation
    form.addEventListener('submit', function (e) {
        const name = nameInput.value.trim();
        const amount = parseFloat(amountInput.value);
        const type = typeInput.value;

        if (!name || !amount || !type) {
            e.preventDefault();
            alert('Please fill in all required fields.');
            return;
        }

        if (amount <= 0) {
            e.preventDefault();
            alert('Amount must be greater than 0.');
            return;
        }

        if (type === 'percentage' && amount > 100) {
            e.preventDefault();
            alert('Percentage cannot be greater than 100%.');
            return;
        }
    });
</script>