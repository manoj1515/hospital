<?php $__env->startSection('content'); ?>
<div class="conatiner-fluid content-inner mt-n5 py-0">
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between">
                    <div class="header-title">
                        <h2><?php echo e(isset($sale) ? 'Edit Sale' : 'New Sale'); ?></h2>
                    </div>
                    <a class="btn btn-primary" href="<?php echo e(route('admin.pharmacy.sales.index')); ?>">Sales List</a>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(isset($sale) ? route('admin.pharmacy.sales.update', $sale->id) : route('admin.pharmacy.sales.store')); ?>" method="POST" id="saleForm">
                        <?php echo csrf_field(); ?>
                        <?php if(isset($sale)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
<div class="row">
    <div class="col-md-6">

                        <div class="mb-3">
                            <label>Select Item(s)</label>
                            <select id="itemSelect" class="form-control" name="medicines[]" multiple>
                                <?php $__currentLoopData = $medicines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option 
                                        value="<?php echo e($item->id); ?>"
                                        data-id="<?php echo e($item->id); ?>"
                                        data-name="<?php echo e($item->name); ?>"
                                        data-price="<?php echo e($item->sale_price); ?>"
                                        data-stock="<?php echo e($item->quantity); ?>"
                                        data-company="<?php echo e($item->company ?? 'N/A'); ?>"
                                    >
                                        <?php echo e($item->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                         <input type="hidden" name="subtotal" id="subtotalInput">
                        <input type="hidden" name="total" id="totalInput">

                        <div class="form-group">
                            <label>Sub Total</label>
                            <input type="text" class="form-control" id="subtotal" readonly>
                        </div>

                        <div class="form-group">
                            <label>Discount</label>
                            <input type="number" class="form-control" name="discount" id="discount" value="<?php echo e($sale->discount ?? 0); ?>">
                        </div>

                        <div class="form-group">
                            <label>Total</label>
                            <input type="text" class="form-control" id="total" readonly>
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>
    </div>

    <div class="col-md-6">
         <div id="itemDetailsWrapper" class="row mb-3"></div>
    </div>
</div>


                       

                       
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
  
     $(document).ready(function () {
     $('#itemSelect').select2({ placeholder: 'Select Medicines', width: '100%' });

    $('#itemSelect').on('change', function () {
        const selectedIds = $(this).val();
        const wrapper = $('#itemDetailsWrapper');
        wrapper.empty();

        selectedIds.forEach(id => {
            const option = $(`#itemSelect option[value="${id}"]`);
            const name = option.data('name');
            const price = option.data('price');
            const stock = option.data('stock');
            const company = option.data('company');

            wrapper.append(`
                <div class="col-md-12 item-box" data-id="${id}">
                    <div class="card mb-2">
                        <div class="card-body">
                            <p><strong>Name:</strong> ${name}</p>
                            <p><strong>Company:</strong> ${company}</p>
                            <p><strong>Price:</strong> ${price}</p>
                            <p><strong>Stock:</strong> ${stock}</p>
                           <input type="hidden" name="items[${id}][item_id]" value="${id}">
                            <input type="hidden" name="items[${id}][item_name]" value="${name}">
                            <input type="hidden" name="items[${id}][price]" value="${price}">
                            <input type="hidden" name="items[${id}][stock]" value="${stock}">
                            <label>Quantity</label>
                            <input type="number" class="form-control quantity" name="items[${id}][quantity]" data-price="${price}" value="1" min="1">
                        </div>
                    </div>
                </div>
            `);
        });

        calculateTotals();
    });

    $(document).on('input', '.quantity', function () {
        calculateTotals();
    });

    $('#discount').on('input', function () {
        calculateTotals();
    });

    function calculateTotals() {
        let subtotal = 0;
        $('.quantity').each(function () {
            const qty = parseInt($(this).val()) || 0;
            const price = parseFloat($(this).data('price')) || 0;
            subtotal += qty * price;
        });
        const discount = parseFloat($('#discount').val()) || 0;
        const total = subtotal - discount;

        $('#subtotal').val(subtotal);
        $('#total').val(total);

        $('#subtotalInput').val(subtotal);
        $('#totalInput').val(total);
    }
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /home3/richcmhu/app.richcarehomeopathy.in/resources/views/admin/pharmacy/sales/create.blade.php ENDPATH**/ ?>