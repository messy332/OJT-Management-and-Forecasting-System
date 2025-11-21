<tr>
    <td class="border border-gray-300 p-2"><?php echo e($label); ?></td>
    <?php for($i = 1; $i <= 5; $i++): ?>
    <td class="border border-gray-300 p-2 text-center">
        <input type="radio" 
               name="<?php echo e($name); ?>" 
               value="<?php echo e($i); ?>"
               <?php echo e($disabled ? 'disabled' : ''); ?>

               class="w-4 h-4 text-blue-600 <?php echo e($disabled ? 'cursor-not-allowed' : 'cursor-pointer'); ?>">
    </td>
    <?php endfor; ?>
</tr>
<?php /**PATH C:\xampp\htdocs\ngipa\resources\views/evaluations/partials/rating-row.blade.php ENDPATH**/ ?>