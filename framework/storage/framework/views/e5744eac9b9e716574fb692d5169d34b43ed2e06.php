<?php $__env->startSection("breadcrumb"); ?>
<li class="breadcrumb-item active"><?php echo app('translator')->getFromJson('fleet.serviceReminders'); ?></li>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<div class="row">
  <div class="col-md-12">
      <div class="card card-info">
          <div class="card-header">
            <h3 class="card-title">
            <?php echo app('translator')->getFromJson('fleet.serviceReminders'); ?>
            &nbsp;
            <a href="<?php echo e(route('service-reminder.create')); ?>" class="btn btn-success" style="margin-bottom: 5px"><?php echo app('translator')->getFromJson('fleet.add_service_reminder'); ?></a> &nbsp;
            <a href="<?php echo e(route('service-item.create')); ?>" class="btn btn-success" style="margin-bottom: 5px"><?php echo app('translator')->getFromJson('fleet.add_service_item'); ?></a></h3>
          </div>

          <div class="card-body table-responsive">
              <table class="table" id="data_table">
                <thead class="thead-inverse">
                  <tr>
                    <th></th>
                    <th><?php echo app('translator')->getFromJson('fleet.vehicle'); ?></th>
                    <th><?php echo app('translator')->getFromJson('fleet.service_item'); ?></th>
                    <th><?php echo app('translator')->getFromJson('fleet.last_performed'); ?></th>
                    <th><?php echo app('translator')->getFromJson('fleet.next_due'); ?> (<?php echo app('translator')->getFromJson('fleet.date'); ?>)</th>
                    <th><?php echo app('translator')->getFromJson('fleet.next_due'); ?> (<?php echo app('translator')->getFromJson('fleet.meter'); ?>)</th>
                    <th><?php echo app('translator')->getFromJson('fleet.action'); ?></th>
                  </tr>
                </thead>
                <tbody>
                  <?php $__currentLoopData = $service_reminder; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $reminder): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                  <tr>
                    <td>
                       <?php if($reminder->vehicle['vehicle_image'] != null): ?>
                        <img src="<?php echo e(url('uploads/'.$reminder->vehicle['vehicle_image'])); ?>" height="70px" width="70px">
                        <?php else: ?>
                      <img src="<?php echo e(asset("img/vehicle.jpeg")); ?>" height="70px" width="70px">
                      <?php endif; ?>
                    </td>
                    <td>
                      <?php echo app('translator')->getFromJson('fleet.unit'); ?> #: <?php echo e($reminder->vehicle['id']); ?>

                      <br>
                      <?php echo e($reminder->vehicle->year); ?> <?php echo e($reminder->vehicle->make); ?> <?php echo e($reminder->vehicle->model); ?>

                      <br>
                      <?php echo app('translator')->getFromJson('fleet.vin'); ?>:<?php echo e($reminder->vehicle->vin); ?>

                      <br>
                      <?php echo app('translator')->getFromJson('fleet.plate'); ?>:<?php echo e($reminder->vehicle->license_plate); ?>

                    </td>
                    <td>
                      <?php echo e($reminder->services['description']); ?>

                      <br>
                      <?php echo app('translator')->getFromJson('fleet.interval'); ?>: <?php echo e($reminder->services->overdue_time); ?> <?php echo e($reminder->services->overdue_unit); ?>

                      <?php if($reminder->services->overdue_meter != null): ?>
                      <?php echo app('translator')->getFromJson('fleet.or'); ?> <?php echo e($reminder->services->overdue_meter); ?> <?php echo e(Hyvikk::get('dis_format')); ?>

                      <?php endif; ?>


                    </td>
                    <td>
                      <?php echo app('translator')->getFromJson('fleet.date'); ?>: <?php echo e($reminder->last_date); ?>

                      <br>
                      <?php echo app('translator')->getFromJson('fleet.meter'); ?>: <?php echo e($reminder->last_meter); ?>

                    </td>
                    <td>
                      <?php ($interval = substr($reminder->services->overdue_unit,0,-3)); ?>
                      <?php ($int = $reminder->services->overdue_time.$interval); ?>
                      <?php echo e($date = date('Y-m-d', strtotime($int, strtotime(date('Y-m-d'))))); ?>

                      <br>
                      <?php ($to = \Carbon\Carbon::now()); ?>

                      <?php ($from = \Carbon\Carbon::createFromFormat('Y-m-d', $date)); ?>

                      <?php ($diff_in_days = $to->diffInDays($from)); ?>
                      <?php echo app('translator')->getFromJson('fleet.after'); ?> <?php echo e($diff_in_days); ?> <?php echo app('translator')->getFromJson('fleet.days'); ?>
                    </td>
                    <td>
                      <?php if($reminder->last_meter == 0): ?>
                        <?php echo e($reminder->vehicle->int_mileage + $reminder->services->overdue_meter); ?> <?php echo e(Hyvikk::get('dis_format')); ?>

                      <?php else: ?>
                        <?php echo e($reminder->last_meter + $reminder->services->overdue_meter); ?> <?php echo e(Hyvikk::get('dis_format')); ?>

                      <?php endif; ?>
                    </td>
                    <td>
                      <?php echo Form::open(['url' => 'service-reminder/'.$reminder->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$reminder->id]); ?>


                      <?php echo Form::hidden("id",$reminder->id); ?>

                        <button type="button" class="btn btn-danger" data-id="<?php echo e($reminder->id); ?>" data-toggle="modal" data-target="#myModal" title="<?php echo app('translator')->getFromJson('fleet.delete'); ?>">
                        <span class="fa fa-times" aria-hidden="true"></span>
                        </button>
                      <?php echo Form::close(); ?>

                    </td>
                  </tr>
                  <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
              </table>

          </div>
      </div>
  </div>
</div>

<!-- Modal -->
  <div id="myModal" class="modal fade" role="dialog">
    <div class="modal-dialog">

      <!-- Modal content-->
      <div class="modal-content">
        <div class="modal-header">
          <h4 class="modal-title"><?php echo app('translator')->getFromJson('fleet.delete'); ?></h4>
          <button type="button" class="close" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <p><?php echo app('translator')->getFromJson('fleet.confirm_delete'); ?></p>
        </div>
        <div class="modal-footer">



          <button id="del_btn" class="btn btn-danger" type="button" data-submit=""><?php echo app('translator')->getFromJson('fleet.delete'); ?></button>
          <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>

        </div>
      </div>

    </div>
  </div>

<!-- Modal -->

<?php $__env->stopSection(); ?>


<?php $__env->startSection('script'); ?>
<script type="text/javascript">
  $("#del_btn").on("click",function(){
    var id=$(this).data("submit");
    $("#form_"+id).submit();
  });
   $('#myModal').on('show.bs.modal', function(e) {
  var id = e.relatedTarget.dataset.id;
  $("#del_btn").attr("data-submit",id);
    });
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/fleet-demo.codingate.com/framework/resources/views/service_reminder/index.blade.php ENDPATH**/ ?>