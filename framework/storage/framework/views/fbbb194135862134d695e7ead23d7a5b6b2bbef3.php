<?php $__env->startSection("breadcrumb"); ?>
<li class="breadcrumb-item"><a href="<?php echo e(route("cancel-reason.index")); ?>"><?php echo app('translator')->getFromJson('fleet.cancellation'); ?></a></li>
<li class="breadcrumb-item active"><?php echo app('translator')->getFromJson('fleet.editReason'); ?></li>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <div class="row">
        <div class="col-md-12">
            <div class="card card-warning">
                <div class="card-header">
                  <h3 class="card-title"><?php echo app('translator')->getFromJson('fleet.editReason'); ?></h3>
                </div>

                <div class="card-body">
<?php if(count($errors) > 0): ?>
<div class="alert alert-danger">
<ul>
<?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<li><?php echo e($error); ?></li>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</ul>
</div>
<?php endif; ?>

<?php echo Form::open(['route' => ['cancel-reason.update',$reason->id],'method'=>'PATCH']); ?>


<?php echo Form::hidden('id',$reason->id); ?>

<div class="row">
  <div class="col-md-6">

    <div class="form-group">
     <?php echo Form::label('reason',__('fleet.editReason'), ['class' => 'form-label']); ?>

     <?php echo Form::text('reason',$reason->reason,['class'=>'form-control','required']); ?>


    </div>

  </div>

</div>
<div class="row">
<div class="col-md-12">
<?php echo Form::submit(__('fleet.update'), ['class' => 'btn btn-warning']); ?>

</div>
</div>
</div>
                </div>

            </div>
        </div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/fleet-demo.codingate.com/framework/resources/views/cancel-reasons/edit.blade.php ENDPATH**/ ?>