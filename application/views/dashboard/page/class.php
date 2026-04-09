<section class="p-5 w-full bg-white rounded">
  <h2 class="text-2xl font-semibold text-gray-800">Class</h2>
  <div class="w-full flex flex-col gap-4  p-4 border border-gray-200 rounded mt-4">
    <div class="flex flex-row items-center justify-end">
      <a href="<?php echo base_url('dashboard/class/create'); ?>"
        class=" py-2 px-4 flex flex-row justify-center items-center bg-blue-500 text-white hover:bg-blue-700 rounded">Create
        Class</a>
    </div>
    <table class="border border-gray-200">
      <thead class="">
        <tr>
          <?php foreach ($colums_name as $column) { ?>
            <th class="border border-gray-200 p-2" scope="col"><?= htmlspecialchars($column, ENT_QUOTES, 'UTF-8') ?></th>
          <?php } ?>
          <th class="border border-gray-200 p-2" scope="col">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($class)) { ?>
          <?php foreach ($class as $class_item) { ?>
            <?php $class_id = isset($class_item->id) ? $class_item->id : (isset($class_item->class_id) ? $class_item->class_id : null); ?>
            <tr>
              <?php foreach ($colums_name as $column) { ?>
                <td class="border border-gray-200 p-2">
                  <?= htmlspecialchars(isset($class_item->{$column}) ? (string) $class_item->{$column} : '-', ENT_QUOTES, 'UTF-8') ?>
                </td>
              <?php } ?>
              <td class="border border-gray-200 p-2">
                <div class="flex flex-row gap-2">
                  <?php if ($class_id !== null) { ?>
                    <a href="<?php echo base_url('dashboard/class/edit/' . $class_id); ?>"
                      class="w-full py-1 px-3 flex flex-row justify-center items-center bg-green-500 text-white hover:bg-green-700 rounded">Edit</a>
                    <a href="<?php echo base_url('dashboard/class/delete/' . $class_id); ?>"
                      onclick="return confirm('Are you sure you want to delete this class?');"
                      class="w-full py-1 px-3 flex flex-row justify-center items-center bg-red-500 text-white hover:bg-red-700 rounded">Delete</a>
                  <?php } else { ?>
                    <span class="text-gray-500">N/A</span>
                  <?php } ?>
                </div>
              </td>
            </tr>
          <?php } ?>
        <?php } else { ?>
          <tr>
            <td class="border border-gray-200 p-2 text-center text-gray-500" colspan="<?= count($colums_name) + 1; ?>">No
              classes found.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</section>