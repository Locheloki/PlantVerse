

<?php $__env->startSection('page-title', 'My Plants'); ?>

<?php $__env->startSection('main-content'); ?>
<div class="space-y-6">
    <!-- Add Button -->
    <div class="flex justify-end">
        <a href="<?php echo e(route('plants.create')); ?>" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg flex items-center">
            <i class="fas fa-plus mr-2"></i>Add Plant
        </a>
    </div>

    <!-- Plants Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $plants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
            <!-- Plant Image -->
            <div class="h-40 bg-gradient-to-br from-green-100 to-green-50 flex items-center justify-center overflow-hidden">
                <?php if($plant->photo_url): ?>
                <img src="<?php echo e(asset('storage/' . $plant->photo_url)); ?>" alt="<?php echo e($plant->name); ?>" class="w-full h-full object-cover">
                <?php else: ?>
                <i class="fas fa-leaf text-6xl text-green-300"></i>
                <?php endif; ?>
            </div>

            <!-- Plant Info -->
            <div class="p-6">
                <h3 class="text-xl font-bold text-gray-800"><?php echo e($plant->name); ?></h3>
                <p class="text-sm text-gray-600 mb-4"><?php echo e($plant->species); ?></p>

                <!-- Care Consistency -->
                <div class="mb-4">
                    <div class="flex justify-between mb-2">
                        <span class="text-sm font-medium text-gray-700">Care Consistency</span>
                        <span class="text-sm font-bold text-green-600"><?php echo e($plant->care_consistency); ?>%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: <?php echo e($plant->care_consistency); ?>%"></div>
                    </div>
                </div>

                <!-- Status Badge -->
                <?php if($plant->is_neglected): ?>
                <div class="mb-4 p-2 bg-red-100 border border-red-300 rounded text-red-700 text-sm">
                    <i class="fas fa-exclamation-triangle mr-2"></i>This plant needs attention!
                </div>
                <?php endif; ?>

                <!-- View Button -->
                <a href="<?php echo e(route('plants.show', $plant->id)); ?>" class="block w-full bg-green-600 hover:bg-green-700 text-white text-center px-4 py-2 rounded-lg">
                    View Details
                </a>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-full text-center py-12">
            <i class="fas fa-leaf text-6xl text-gray-300 mb-4 block"></i>
            <p class="text-gray-500 text-lg mb-4">No plants yet!</p>
            <a href="<?php echo e(route('plants.create')); ?>" class="inline-block bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-lg">
                Add Your First Plant
            </a>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\PlantVerse\resources\views/pages/plants/index.blade.php ENDPATH**/ ?>