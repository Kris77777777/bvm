<?php $__env->startSection('extra_css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap-datepicker.min.css')); ?>">
<?php $__env->stopSection(); ?>
<?php $__env->startSection("breadcrumb"); ?>
<li class="breadcrumb-item "><a href="<?php echo e(route("work_order.index")); ?>"> <?php echo app('translator')->getFromJson('fleet.work_orders'); ?> </a></li>
<li class="breadcrumb-item active"><?php echo app('translator')->getFromJson('fleet.edit_workorder'); ?></li>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="row">
        <div class="col-md-12">
            <div class="card card-warning">
                <div class="card-header">
                  <h3 class="card-title"><?php echo app('translator')->getFromJson('fleet.edit_workorder'); ?></h3>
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

<?php echo Form::open(['route' => ['work_order.update',$data->id],'method'=>'PATCH']); ?>

<?php echo Form::hidden('user_id',Auth::user()->id); ?>

<?php echo Form::hidden('id',$data->id); ?>

<?php echo Form::hidden('type','Updated'); ?>


<div class="row">
  <div class="col-md-6">
    <div class="form-group">
     <?php echo Form::label('vehicle_id',__('fleet.vehicle'), ['class' => 'form-label']); ?>

       <select id="vehicle_id" name="vehicle_id" class="form-control" required>
    <option value="">-</option>

    <?php $__currentLoopData = $vehicles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <?php if($vehicle->id===$data->vehicle_id): ?>

  <option value="<?php echo e($vehicle->id); ?>" selected> <?php echo e($vehicle->make); ?> - <?php echo e($vehicle->model); ?> - <?php echo e($vehicle->license_plate); ?></option>
  <?php else: ?>
  <option value="<?php echo e($vehicle->id); ?>" > <?php echo e($vehicle->make); ?> - <?php echo e($vehicle->model); ?> - <?php echo e($vehicle->license_plate); ?></option>
  <?php endif; ?>

  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
   </select>
   </div>

         <div class="form-group">

        <?php echo Form::label('required_by', __('fleet.required_by'), ['class' => 'form-label']); ?>

        <div class="input-group date">
          <div class="input-group-prepend"><span class="input-group-text"><span class="fa fa-calendar"></span></div>
         <?php echo Form::text('required_by',$data->required_by,['class'=>'form-control','required']); ?>

        </div>
      </div>
    <div class="form-group">
           <?php echo Form::label('meter',Hyvikk::get('dis_format')." ".__('fleet.reading'), ['class' => 'form-label']); ?>

          <div class="input-group mb-3">
          <div class="input-group-prepend">
          <span class="input-group-text"><?php echo e(Hyvikk::get('dis_format')); ?></span></div>
           <?php echo Form::number('meter',$data->meter,['class'=>'form-control']); ?>

         </div>
         </div>
         <div class="form-group">
           <?php echo Form::label('note',__('fleet.note'), ['class' => 'form-label']); ?>

           <?php echo Form::textarea('note',$data->note,['class'=>'form-control','size'=>'30x4']); ?>

         </div>

  </div>

  <div class="col-md-6">

          <div class="form-group">
             <?php echo Form::label('vendor_id',__('fleet.vendor'), ['class' => 'form-label']); ?>

               <select id="vendor_id" name="vendor_id" class="form-control" required>
            <option value="">-</option>
            <?php $__currentLoopData = $vendors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vendor): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($vendor->id===$data->vendor_id): ?>
            <option value="<?php echo e($vendor->id); ?>" selected><?php echo e($vendor->name); ?></option>
            <?php else: ?>
            <option value="<?php echo e($vendor->id); ?>"><?php echo e($vendor->name); ?></option>
            <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
             </select>
          </div>

         <div class="form-group">
           <?php echo Form::label('status',__('fleet.status'), ['class' => 'form-label']); ?>

           <?php echo Form::select('status',["Pending"=>"Pending", "Processing"=>"Processing", "Completed"=>"Completed","Hold"=>"Hold"],$data->status,['class' => 'form-control','required']); ?>

         </div>

        <div class="form-group">
           <?php echo Form::label('price',__('fleet.price'), ['class' => 'form-label']); ?>

         <div class="input-group mb-3">
          <div class="input-group-prepend date">
          <span class="input-group-text"><?php echo e(Hyvikk::get('currency')); ?></span>
        </div>
           <?php echo Form::number('price',$data->price,['class'=>'form-control','required']); ?>

         </div>
         </div>

         <div class="form-group">
           <?php echo Form::label('description',__('fleet.description'), ['class' => 'form-label']); ?>

           <?php echo Form::textarea('description',$data->description,['class'=>'form-control','size'=>'30x4']); ?>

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


<?php $__env->startSection("script"); ?>
<script src="<?php echo e(asset('assets/js/moment.js')); ?>"></script>
<!-- bootstrap datepicker -->
<script src="<?php echo e(asset('assets/js/bootstrap-datepicker.min.js')); ?>"></script>
<script type="text/javascript">
    $(document).ready(function() {
      $('#vehicle_id').select2({placeholder: 'Select Vehicle'});
      $('#vendor_id').select2({placeholder: 'Select Vendor'});
  $('#required_by').datepicker({
      autoclose: true,
      format: 'yyyy-mm-dd'
    });
  $('#created_on').datepicker({
      autoclose: true,
      format: 'yyyy-mm-dd'
    });

  //Flat green color scheme for iCheck
    $('input[type="checkbox"].flat-red, input[type="radio"].flat-red').iCheck({
      checkboxClass: 'icheckbox_flat-green',
      radioClass   : 'iradio_flat-green'
    });

});
</script>
<?php $__env->stopSection(); ?>






<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/fleet-demo.codingate.com/framework/resources/views/work_orders/edit.blade.php ENDPATH**/ ?>