<?php $__env->startSection("breadcrumb"); ?>
<li class="breadcrumb-item"><a href="<?php echo e(route("vehicles.index")); ?>"><?php echo app('translator')->getFromJson('fleet.vehicles'); ?></a></li>
<li class="breadcrumb-item active"><?php echo app('translator')->getFromJson('fleet.driver_logs'); ?></li>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
 <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                 <div class="card-header">
              <h3 class="card-title"><?php echo app('translator')->getFromJson('fleet.driver_logs'); ?></h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table" id="data_table">
                      <thead class="thead-inverse">
                        <tr>
                          <th>#</th>
                          <th><?php echo app('translator')->getFromJson('fleet.vehicle'); ?></th>
                          <th><?php echo app('translator')->getFromJson('fleet.driver'); ?></th>
                          <th><?php echo app('translator')->getFromJson('fleet.assigned_on'); ?></th>
                        </tr>
                      </thead>
                      <tbody>
                      <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                          <td><?php echo e($row->id); ?></td>
                          <td><?php echo e($row->vehicle->make); ?> - <?php echo e($row->vehicle->model); ?> - <?php echo e($row->vehicle->license_plate); ?></td>
                          <td><?php echo e($row->driver->name); ?></td>
                          <td><?php echo e(date('d-m-Y g:i A',strtotime($row->date))); ?></td>
                        </tr>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                      </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/fleet-demo.codingate.com/framework/resources/views/vehicles/driver_logs.blade.php ENDPATH**/ ?>