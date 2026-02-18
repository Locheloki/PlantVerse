

<?php $__env->startSection('page-title', 'Shop'); ?>

<?php $__env->startSection('main-content'); ?>
<div class="space-y-6">
    <!-- Eligibility Alert -->
    <?php if(!$isEligible): ?>
    <div class="p-4 bg-yellow-100 border border-yellow-400 text-yellow-800 rounded-lg">
        <i class="fas fa-exclamation-triangle mr-2"></i>
        <strong>Minimum Balance Required:</strong> You need at least 100 PVT to redeem rewards. Current balance: <?php echo e($user->pvt_balance); ?> PVT
    </div>
    <?php endif; ?>

    <!-- Rewards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <?php $__empty_1 = true; $__currentLoopData = $rewards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reward): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
            <!-- Icon/Image -->
            <div class="h-40 bg-gradient-to-br from-purple-100 to-pink-100 flex items-center justify-center">
                <span class="text-6xl"><?php echo e($reward->icon ?? '🎁'); ?></span>
            </div>

            <!-- Content -->
            <div class="p-6">
                <h3 class="text-lg font-bold text-gray-800 mb-2"><?php echo e($reward->title); ?></h3>
                <p class="text-sm text-gray-600 mb-4"><?php echo e($reward->description); ?></p>

                <!-- Cost -->
                <div class="mb-4 p-3 bg-green-50 rounded-lg text-center">
                    <p class="text-xs text-gray-600 mb-1">Cost:</p>
                    <p class="text-2xl font-bold text-green-600">
                        <i class="fas fa-coins text-yellow-500"></i> <?php echo e($reward->pvt_cost); ?> PVT
                    </p>
                </div>

                <!-- Redeem Button -->
                <?php if($user->pvt_balance >= $reward->pvt_cost): ?>
                <form action="<?php echo e(route('shop.redeem', $reward->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg font-medium">
                        <i class="fas fa-shopping-cart mr-2"></i>Redeem
                    </button>
                </form>
                <?php else: ?>
                <button disabled class="w-full bg-gray-400 text-white px-4 py-2 rounded-lg font-medium cursor-not-allowed">
                    <i class="fas fa-lock mr-2"></i>Not Enough PVT
                </button>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="col-span-full text-center py-12">
            <i class="fas fa-gift text-6xl text-gray-300 mb-4 block"></i>
            <p class="text-gray-500 text-lg">No rewards available</p>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\PlantVerse\resources\views/pages/shop/index.blade.php ENDPATH**/ ?>