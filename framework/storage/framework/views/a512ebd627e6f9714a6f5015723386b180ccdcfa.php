<?php $__env->startSection("breadcrumb"); ?>
<li class="breadcrumb-item"><?php echo app('translator')->getFromJson('menu.settings'); ?></li>
<li class="breadcrumb-item active"><?php echo app('translator')->getFromJson('fleet.expenseCategories'); ?></li>
<?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
 <div class="row">
        <div class="col-md-12">
            <div class="card card-info">
                 <div class="card-header">
              <h3 class="card-title"><?php echo app('translator')->getFromJson('fleet.expenseCategories'); ?> &nbsp;
                <a href="<?php echo e(route('expensecategories.create')); ?>" class="btn btn-success"><?php echo app('translator')->getFromJson('fleet.addNew'); ?></a></h3>
                </div>

                <div class="card-body table-responsive">
                    <table class="table" id="data_table">
  <thead class="thead-inverse">
    <tr>
      <th>#</th>
      <th><?php echo app('translator')->getFromJson('fleet.name'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.created'); ?></th>
      <th><?php echo app('translator')->getFromJson('fleet.action'); ?></th>

    </tr>
  </thead>
  <tbody>

  <?php $__currentLoopData = $data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
   <tr>
      <td><?php echo e($row->id); ?></td>
      <td><?php echo e($row->name); ?></td>
      <td><?php echo e(substr($row->created_at,0,10)); ?></td>
      <td>
        <div class="btn-group">

          <button type="button" class="btn btn-info dropdown-toggle" data-toggle="dropdown">
            <span class="fa fa-gear"></span>
            <span class="sr-only">Toggle Dropdown</span>
          </button>
          <div class="dropdown-menu custom" role="menu">

            <a class="dropdown-item" href="<?php echo e(url("expensecategories/".$row->id."/edit")); ?>"> <span aria-hidden="true" class="fa fa-edit" style="color: #f0ad4e;"></span> <?php echo app('translator')->getFromJson('fleet.edit'); ?></a>
            <?php echo Form::hidden("id",$row->id); ?>

             <?php if($row->type == 'u'): ?>
            <a class="dropdown-item" data-id="<?php echo e($row->id); ?>" data-toggle="modal" data-target="#myModal"> <span aria-hidden="true" class="fa fa-trash" style="color: #dd4b39"></span> <?php echo app('translator')->getFromJson('fleet.delete'); ?></a>
            <?php endif; ?>

          </div>
        </div>
        <?php echo Form::open(['url' => 'expensecategories/'.$row->id,'method'=>'DELETE','class'=>'form-horizontal','id'=>'form_'.$row->id]); ?>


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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /var/www/fleet-demo.codingate.com/framework/resources/views/expense/cats.blade.php ENDPATH**/ ?>