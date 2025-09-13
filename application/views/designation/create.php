<div class="container mx-auto">
    <header class="bg-white p-4 rounded-lg shadow-md mb-6">
        <h2 class="text-lg font-semibold">Add Designation</h2>
    </header>
    <?php echo validation_errors('<p class="text-red-500 mb-2">', '</p>'); ?>
    <?php echo form_open('employee/create_designation'); ?>
    <div class="bg-white p-4 rounded-lg shadow-md">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="mb-4">
                <label for="designation_name" class="block text-gray-700">Designation Name</label>
                <input type="text" name="name" id="designation_name" class="w-full px-3 py-2 border rounded" value="<?php echo set_value('name'); ?>" required>
            </div>
        </div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 flex ml-auto mt-4 mb-4" title="Save Designation">Save Designation</button>
    </div>
    <?php echo form_close(); ?>
</div>