<?php $__env->startSection('extra_css'); ?>
<link rel="stylesheet" href="<?php echo e(asset('assets/css/bootstrap-datepicker.min.css')); ?>">
<?php $__env->stopSection(); ?>
<?php $__env->startSection("breadcrumb"); ?>
<li class="breadcrumb-item active"><?php echo app('translator')->getFromJson('fleet.manage_income'); ?></li>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>

    <div class="row">
        <div class="col-md-12">
               <div class="card card-success">
                 <div class="card-header">
              <h3 class="card-title"><?php echo app('translator')->getFromJson('fleet.addRecord'); ?></div></h3>

                <div class="card-body">
                  <div class="row">
<?php echo Form::open(['route' => 'income.store','method'=>'post','class'=>'form-inline','id'=>'income_form']); ?>


<div class="col-md-2">
  <select id="vehicle_id" name="vehicle_id" class="form-control vehicles" style="width: 150px" required>
  <option value=""><?php echo app('translator')->getFromJson('fleet.selectVehicle'); ?></option>
    <?php $__currentLoopData = $vehicels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $vehicle): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <option value="<?php echo e($vehicle->id); ?>" data-mileage="<?php echo e($vehicle->mileage); ?>"><?php echo e($vehicle->make); ?>-<?php echo e($vehicle->model); ?>-<?php echo e($vehicle->license_plate); ?></option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </select>
</div>
<div class="col-md-2" style=" margin-top: 5px;">
  <select id="income_type" name="income_type" class="form-control vehicles" style="width: 150px;" required>
  <option value=""><?php echo app('translator')->getFromJson('fleet.incomeType'); ?></option>
    <?php $__currentLoopData = $types; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $type): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <option value="<?php echo e($type->id); ?>" data-amount="<?php echo e($type->cost); ?>"><?php echo e($type->name); ?></option>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </select>
</div>
<div class="col-md-2">
    <div class="input-group" style=" margin-top: 5px;">
          <div class="input-group-prepend">
          <span class="input-group-text"><?php echo e(Hyvikk::get('currency')); ?></span></div>
  <input required="required" name="revenue" type="number" step="0.01" id="revenue" class="form-control">
  </div>
</div>
<div class="col-md-2">
      <div class="input-group" style=" margin-top: 5px;">
          <div class="input-group-prepend">
          <span class="input-group-text"><?php echo e(Hyvikk::get('dis_format')); ?></span></div>
  <input required="required" name="mileage" type="number" id="mileage" class="form-control">
  </div>
</div>
<div class="col-md-2">
<div class="input-group" style=" margin-top: 5px;">
          <div class="input-group-prepend">
          <span class="input-group-text"><i class="fa fa-calendar"></i></span></div>
 <input required="required" name="date" type="text" value="<?php echo e(date('Y-m-d')); ?>"  id="date" class="form-control">
</div>
</div>
<div class="col-md-2" style=" margin-top: 5px;">
  <button type="submit" class="btn btn-success"><?php echo app('translator')->getFromJson('fleet.add'); ?></button>
</div>
<?php echo Form::close(); ?>

                  </div>
                </div>
            </div>
        </div>
    </div>

<!--                      TABLE             -->

    <div class="row">
        <div class="col-md-12">
               <div class="card card-success">
                 <div class="card-header">

                <div class="panel-heading">
                  <div class="row">
                  <div class="col-md-4">
                    <h3 class="card-title">
                     <?php echo app('translator')->getFromJson('fleet.todayIncome'); ?>: <strong><span id="total_today"> <?php echo e($total); ?> </span> </strong>
                   </h3>
                  </div>

                  <div class="col-md-8 pull-right">
                  <?php echo Form::open(['url'=>'/income_records','class'=>'form-inline']); ?>

                  <div class="form-group">
                    <?php echo Form::label('date1','From'); ?>

                    <div class="input-group date">
                      <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-calendar"></i></span></div>
                     <?php echo Form::text('date1', $date1,['class' => 'form-control','placeholder'=>__('fleet.start_date'),'required']); ?>

                    </div>

                  </div>


                  <div class="form-group" style="margin-right: 10px">
                    <?php echo Form::label('date2','To'); ?>

                    <div class="input-group date">
                      <div class="input-group-prepend"><span class="input-group-text"><i class="fa fa-calendar"></i></span></div>
                    <?php echo Form::text('date2', $date2,['class' => 'form-control','placeholder'=>__('fleet.end_date'),'required']); ?>

                    </div>

                   </div>

                  <div class="form-group">
                     <button type="submit" class="btn btn-primary">
                       <i class="fa fa-search"></i>
                     </button>
                  </div>
                  <?php echo Form::close(); ?>

                </div>
                </div>
              </div>
            </div>
                <div class="card-body table-responsive" id="income">
<table class="table" id="data_table">
  <thead class="thead-inverse">
    <tr>
      <th><?php echo app('translator')->getFromJson('fleet.make'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.model'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.licensePlate'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.incomeType'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.date'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.amount'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.mileage'); ?> (<?php echo e(Hyvikk::get('dis_format')); ?>)</th>
      <th><?php echo app('translator')->getFromJson('fleet.delete'); ?></th>
    </tr>
  </thead>
  <tbody>
  <?php $__currentLoopData = $today; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
     <tr>
      <td>
        <?php if($row->vehicle_id != null): ?>
        <?php echo e($row->vehicle->make); ?>

        <?php endif; ?>
      </td>
      <td>
        <?php if($row->vehicle_id != null): ?>
        <?php echo e($row->vehicle->model); ?>

        <?php endif; ?>
      </td>
      <td>
        <?php if($row->vehicle_id != null): ?>
        <?php echo e($row->vehicle->license_plate); ?>

        <?php endif; ?>
      </td>
      <td><?php echo e($row->category->name); ?></td>
      <td><?php echo e($row->date); ?></td>
      <td><?php echo e(Hyvikk::get('currency')); ?> <?php echo e($row->amount); ?></td>
      <td><?php echo e($row->mileage); ?></td>
      <td>
        <?php echo Form::open(['url' => 'income/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]); ?>


          <?php echo Form::hidden("id",$row->id); ?>


        <button type="button" class="btn btn-danger delete" data-id="<?php echo e($row->id); ?>" title="<?php echo app('translator')->getFromJson('fleet.delete'); ?>"><span class="fa fa-times" aria-hidden="true"></span></button>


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
                  <button type="button" class="close" data-dismiss="modal">&times;</button>
                  <h4 class="modal-title"><?php echo app('translator')->getFromJson('fleet.delete'); ?></h4>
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


<?php $__env->startSection("script"); ?>
<script src="<?php echo e(asset('assets/js/moment.js')); ?>"></script>
<!-- bootstrap datepicker -->
<script src="<?php echo e(asset('assets/js/bootstrap-datepicker.min.js')); ?>"></script>
<script type="text/javascript">
$(document).ready(function() {
  $('#vehicle_id').select2({placeholder: 'Select Vehicle'});
  $('#income_type').select2({placeholder: 'Income Type'});

  $("#vehicle_id").on("change",function(){
    $("#mileage").val($(this).find(':selected').data("mileage"));
    $("#mileage").attr("min",$(this).find(':selected').data("mileage"));
  });

  $('#date').datepicker({
      autoclose: true,
      format: 'yyyy-mm-dd'
    });
  $('#date1').datepicker({
      autoclose: true,
      format: 'yyyy-mm-dd'
    });
  $('#date2').datepicker({
      autoclose: true,
      format: 'yyyy-mm-dd'
    });
   $('#income_type').change(function() {

    $("#revenue").val($(this).find(':selected').data('amount'));

    });

   $("#del_btn").on("click",function(){
    var id=$(this).data("submit");
    $("#form_"+id).submit();
  });
   $('#myModal').on('show.bs.modal', function(e) {
  var id = e.relatedTarget.dataset.id;
  $("#del_btn").attr("data-submit",id);
    });


   $(document).on("click",".delete",function(e){
    var hvk=confirm("Are you sure?");
    if(hvk==true){
    var id=$(this).data("id");

    var action="<?php echo e(url('income')); ?>"+"/" +id;

        $.ajax({
        type: "POST",
        url: action,
        data: "_method=DELETE&_token="+window.Laravel.csrfToken+"&id="+id,
        success: function(data){
          // alert(data);
          $("#income").empty();
          $("#income").html(data);


        new PNotify({
              title: 'Deleted!',
              text: '<?php echo app('translator')->getFromJson("fleet.deleted"); ?>',
              type: 'wanring'
          })
        }
      ,
      dataType: "HTML"
});
   }
  });

});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/fleet-demo.codingate.com/framework/resources/views/income/index.blade.php ENDPATH**/ ?>