

<?php $__env->startSection('page-title', $plant->name); ?>

<?php $__env->startSection('main-content'); ?>
<div class="space-y-6">
    <!-- Back Button -->
    <a href="<?php echo e(route('plants.index')); ?>" class="inline-flex items-center text-green-600 hover:text-green-700">
        <i class="fas fa-arrow-left mr-2"></i>Back to Plants
    </a>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Plant Image and Info -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-lg overflow-hidden">
                <!-- Image -->
                <div class="h-64 bg-gradient-to-br from-green-100 to-green-50 flex items-center justify-center overflow-hidden">
                    <?php if($plant->photo_url): ?>
                    <img src="<?php echo e(asset('storage/' . $plant->photo_url)); ?>" alt="<?php echo e($plant->name); ?>" class="w-full h-full object-cover">
                    <?php else: ?>
                    <i class="fas fa-leaf text-8xl text-green-300"></i>
                    <?php endif; ?>
                </div>

                <!-- Info -->
                <div class="p-6">
                    <h2 class="text-2xl font-bold text-gray-800 mb-2"><?php echo e($plant->name); ?></h2>
                    <p class="text-gray-600 mb-4"><?php echo e($plant->species); ?></p>

                    <!-- Care Consistency -->
                    <div class="mb-6">
                        <div class="flex justify-between mb-2">
                            <span class="font-semibold text-gray-700">Care Consistency</span>
                            <span class="text-xl font-bold text-green-600"><?php echo e($plant->care_consistency); ?>%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3">
                            <div class="bg-green-500 h-3 rounded-full transition-all" style="width: <?php echo e($plant->care_consistency); ?>%"></div>
                        </div>
                    </div>

                    <!-- Status -->
                    <?php if($plant->is_neglected): ?>
                    <div class="p-3 bg-red-100 border-l-4 border-red-500 text-red-700 rounded">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Needs Attention!</strong> This plant has been neglected.
                    </div>
                    <?php else: ?>
                    <div class="p-3 bg-green-100 border-l-4 border-green-500 text-green-700 rounded">
                        <i class="fas fa-check-circle mr-2"></i>
                        <strong>Healthy!</strong> Keep up the good care!
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Care Schedule and Advice -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Care Schedule -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-calendar-check text-green-600 mr-2"></i>Care Schedule
                </h3>

                <div class="space-y-4">
                    <?php $__empty_1 = true; $__currentLoopData = $plant->careTasks; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $task): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-2">
                            <div class="flex items-center">
                                <span class="text-2xl mr-3">
                                    <?php switch($task->type):
                                    case ('Water'): ?>
                                    💧
                                    <?php break; ?>
                                    <?php case ('Sunlight'): ?>
                                    ☀️
                                    <?php break; ?>
                                    <?php case ('Fertilize'): ?>
                                    🌱
                                    <?php break; ?>
                                    <?php endswitch; ?>
                                </span>
                                <div>
                                    <p class="font-semibold text-gray-800"><?php echo e($task->type); ?></p>
                                    <p class="text-sm text-gray-600">Every <?php echo e($task->frequency_days); ?> days</p>
                                </div>
                            </div>
                            <form action="<?php echo e(route('plants.log-care', [$plant->id, $task->type])); ?>" method="POST" class="inline">
                                <?php echo csrf_field(); ?>
                                <?php if($task->isReadyForCompletion()): ?>
                                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg text-sm">
                                    <i class="fas fa-check mr-1"></i>Done
                                </button>
                                <?php else: ?>
                                <button type="button" disabled class="bg-gray-400 text-white px-4 py-2 rounded-lg text-sm cursor-not-allowed" title="Come back in <?php echo e($task->daysUntilReady()); ?> day(s)">
                                    <i class="fas fa-clock mr-1"></i><?php echo e($task->daysUntilReady()); ?>d
                                </button>
                                <?php endif; ?>
                            </form>
                        </div>
                        <p class="text-xs text-gray-500">Last completed: <?php echo e($task->last_completed->diffForHumans()); ?></p>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="text-gray-500">No care tasks scheduled</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Plant Care Advice -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <h3 class="text-xl font-bold text-gray-800 mb-4">
                    <i class="fas fa-lightbulb text-yellow-500 mr-2"></i>Plant Care Advice
                </h3>

                <div x-data="{ question: '', loading: false, advice: null, error: null }">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Ask a question about <?php echo e($plant->name); ?></label>
                            <textarea x-model="question" placeholder="e.g., Why are the leaves turning yellow?" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-600 focus:border-transparent" rows="3"></textarea>
                        </div>

                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Location</label>
                                <input type="text" placeholder="e.g., New York" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-600 focus:border-transparent text-sm">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Conditions</label>
                                <input type="text" placeholder="e.g., Low light, humid" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-green-600 focus:border-transparent text-sm">
                            </div>
                        </div>

                        <button @click="getAdvice()" :disabled="loading || !question" class="w-full bg-green-600 hover:bg-green-700 disabled:bg-gray-400 text-white px-4 py-2 rounded-lg">
                            <span x-show="!loading">
                                <i class="fas fa-magic mr-2"></i>Get AI Advice
                            </span>
                            <span x-show="loading">
                                <i class="fas fa-spinner fa-spin mr-2"></i>Getting advice...
                            </span>
                        </button>

                        <div x-show="error" class="p-3 bg-red-100 border border-red-300 text-red-700 rounded" x-text="error"></div>
                        <div x-show="advice" class="p-4 bg-blue-50 border border-blue-300 rounded-lg">
                            <p class="text-gray-700" x-text="advice"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        // Alpine components are ready
    });

    function getAdvice() {
        // This will be populated by Alpine.js
    }
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\PlantVerse\resources\views/pages/plants/show.blade.php ENDPATH**/ ?>