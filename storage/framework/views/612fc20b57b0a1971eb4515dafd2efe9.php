<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
   <?php $__env->slot('header', null, []); ?> 
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
        <?php echo e(__('Dashboard')); ?>

    </h2>
   <?php $__env->endSlot(); ?>

  <div class="p-6 max-w-7xl mx-auto">

    
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
      <div class="bg-blue-600 text-white p-4 rounded-2xl shadow">
        <h2 class="text-lg">Total Personnel</h2>
        <p class="text-3xl font-bold mt-2"><?php echo e($totalPersonnel); ?></p>
      </div>
      <div class="bg-green-600 text-white p-4 rounded-2xl shadow">
        <h2 class="text-lg">Units</h2>
        <p class="text-3xl font-bold mt-2"><?php echo e($totalUnits); ?></p>
      </div>
      <div class="bg-yellow-500 text-white p-4 rounded-2xl shadow">
        <h2 class="text-lg">Today's Uploads</h2>
        <p class="text-3xl font-bold mt-2"><?php echo e($recentUploads); ?></p>
      </div>
      <div class="bg-red-600 text-white p-4 rounded-2xl shadow">
        <h2 class="text-lg">Pending Updates</h2>
        <p class="text-3xl font-bold mt-2"><?php echo e($pendingUpdates); ?></p>
      </div>
    </div>

    
    <div class="bg-white shadow rounded-lg overflow-hidden">
      <div class="px-6 py-4 border-b bg-gray-100 text-lg font-semibold">Recent Entries</div>
      <table class="min-w-full">
        <thead class="bg-gray-200 text-gray-600">
          <tr>
            <th class="py-2 px-4 text-left">Name</th>
            <th class="py-2 px-4 text-left">Rank</th>
            <th class="py-2 px-4 text-left">Date Assigned</th>
          </tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $recentPersonnel; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $person): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr class="border-t">
            <td class="py-2 px-4"><?php echo e($person->name); ?></td>
            <td class="py-2 px-4"><?php echo e($person->rank); ?></td>
            <td class="py-2 px-4"><?php echo e($person->date_of_assignment); ?></td>
          </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>

  </div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH C:\Users\Ronaldo V Bermejo\personnel-system\personnel-system\resources\views/dashboard.blade.php ENDPATH**/ ?>