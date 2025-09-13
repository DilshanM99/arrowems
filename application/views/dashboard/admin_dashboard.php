<div class="container mx-auto px-4 py-6">
    <header class="bg-white p-4 rounded-lg shadow-md mb-6">
        <h2 class="text-lg font-semibold">Dashboard Overview</h2>
    </header>

    <!-- <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-md font-semibold text-gray-600 mb-2">Total Employees</h3>
            <p class="text-3xl font-bold text-[#4CAF50]"><?php echo $this->Employee_model->get_total_employees(); ?></p>
        </div>
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-md font-semibold text-gray-600 mb-2">Total Departments</h3>
            <p class="text-3xl font-bold text-[#4CAF50]"><?php echo $this->Employee_model->get_total_departments(); ?></p>
        </div>
        <div class="bg-white shadow-lg rounded-lg p-6">
            <h3 class="text-md font-semibold text-gray-600 mb-2">Total Designations</h3>
            <p class="text-3xl font-bold text-[#4CAF50]"><?php echo $this->Employee_model->get_total_designations(); ?></p>
        </div>
    </div> -->

    

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-gradient-to-br from-green-50 to-white shadow-xl rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas fa-users text-green-500 text-3xl mr-3"></i>
                <h3 class="text-md font-semibold text-gray-700">Total Employees</h3>
            </div>
            <div class="bg-green-500 text-white rounded-md w-16 h-16 flex items-center justify-center">
                <p class="text-2xl font-extrabold text-white animate-pulse-slow"><?php echo $this->Employee_model->get_total_employees(); ?></p>
            </div>
        </div>
    </div>
    <div class="bg-gradient-to-br from-blue-50 to-white shadow-xl rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas fa-building text-blue-500 text-3xl mr-3"></i>
                <h3 class="text-md font-semibold text-gray-700">Total Departments</h3>
            </div>
            <div class="bg-blue-500 text-white rounded-md w-16 h-16 flex items-center justify-center">
                <p class="text-2xl font-extrabold text-white animate-pulse-slow"><?php echo $this->Employee_model->get_total_departments(); ?></p>
            </div>
        </div>
    </div>
    <div class="bg-gradient-to-br from-purple-50 to-white shadow-xl rounded-xl p-6">
        <div class="flex items-center justify-between">
            <div class="flex items-center">
                <i class="fas fa-briefcase text-purple-500 text-3xl mr-3"></i>
                <h3 class="text-md font-semibold text-gray-700">Total Designations</h3>
            </div>
            <div class="bg-purple-500 text-white rounded-md w-16 h-16 flex items-center justify-center">
                <p class="text-2xl font-extrabold bg-gradient-to-r from-purple-400 to-purple-600 bg-clip-text text-white animate-pulse-slow"><?php echo $this->Employee_model->get_total_designations(); ?></p>
            </div>
        </div>
    </div>
</div>
</div>