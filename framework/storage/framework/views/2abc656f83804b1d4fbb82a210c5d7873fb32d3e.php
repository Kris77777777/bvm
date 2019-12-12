<?php $__env->startSection('extra_css'); ?>
<style type="text/css">
  .modal-open {margin-left: -250px}
  .custom_padding{
    padding: .3rem !important;
  }
</style>
<?php $__env->stopSection(); ?>
<?php $__env->startSection("breadcrumb"); ?>
<li class="breadcrumb-item active"><?php echo app('translator')->getFromJson('fleet.vehicles'); ?></li>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

    <div class="row">
        <div class="col-md-12">
          <div class="card card-info">
                 <div class="card-header">
              <h3 class="card-title"><?php echo app('translator')->getFromJson('fleet.manageVehicles'); ?> &nbsp; <a href="<?php echo e(route('vehicles.create')); ?>" class="btn btn-success"><?php echo app('translator')->getFromJson('fleet.addNew'); ?></a> </h3>

                </div>

                <div class="card-body table-responsive">
<table class="table" id="data_table" style="padding-bottom: 25px">
  <thead class="thead-inverse">
    <tr>
      <th><?php echo app('translator')->getFromJson('fleet.vehicleImage'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.make'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.model'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.type'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.color'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.licensePlate'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.group'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.service'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.action'); ?></th>

    </tr>
  </thead>
  <tbody>

  <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
   <tr>
    <td>
        <?php if($row->vehicle_image != null): ?>
        <img src="<?php echo e(url('uploads/'.$row->vehicle_image)); ?>" height="70px" width="70px">
        <?php else: ?>
      <img src="<?php echo e(asset("img/vehicle.jpeg")); ?>" height="70px" width="70px">
      <?php endif; ?>
    </td>
		<td><?php echo e($row->make); ?></td>
		<td><?php echo e($row->model); ?></td>
		<td><?php echo e($row->types->displayname); ?></td>
		<td><?php echo e($row->color); ?></td>
		<td><?php echo e($row->license_plate); ?></td>
    <td>
     <?php echo e($row->group['name']); ?>

    </td>

		<td><?php echo e(($row->in_service)?"YES":"NO"); ?></td>
    <td>
        <div class="btn-group">

          <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown">
            <span class="fa fa-gear"></span>
            <span class="sr-only">Toggle Dropdown</span>
          </button>
          <div class="dropdown-menu custom" role="menu">

            <a class="dropdown-item" href="<?php echo e(url("vehicles/".$row->id."/edit")); ?>"> <span aria-hidden="true" class="fa fa-edit" style="color: #f0ad4e;"></span> <?php echo app('translator')->getFromJson('fleet.edit'); ?></a>
            <?php echo Form::hidden("id",$row->id); ?>


            <a class="dropdown-item" data-id="<?php echo e($row->id); ?>" data-toggle="modal" data-target="#myModal"><span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span> <?php echo app('translator')->getFromJson('fleet.delete'); ?></a>
              <a class="dropdown-item openBtn" data-id="<?php echo e($row->id); ?>" data-toggle="modal" data-target="#myModal2" id="openBtn">
              <span class="fa fa-eye" aria-hidden="true" style="color: #398439"></span> <?php echo app('translator')->getFromJson('fleet.view_vehicle'); ?>
             </a>


          </div>
        </div>
        <?php echo Form::open(['url' => 'vehicles/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]); ?>


        <?php echo Form::hidden("id",$row->id); ?>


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
            <div class="modal-dialog" role="document">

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

<!--model 2 -->

<div id="myModal2" class="modal fade" role="dialog" tabindex="-1">
  <div class="modal-dialog">

    <!-- Modal content-->
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title"><?php echo app('translator')->getFromJson('fleet.vehicle'); ?></h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">


      </div>
    <div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">
      Close
    </button>
  </div>
  </div>
</div>
</div>
<!--model 2 -->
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

   $('.openBtn').click(function(){

    // alert($(this).data("id"));
    var id = $(this).attr("data-id");
    $('#myModal2 .modal-body').load('<?php echo e(url("vehicle/event")); ?>/'+id,function(result){
      $('#myModal2').modal({show:true});
    });
  });
</script>

<?php $__env->stopSection(); ?>

<?php echo $__env->make("layouts.app", \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/fleet-demo.codingate.com/framework/resources/views/vehicles/index.blade.php ENDPATH**/ ?>