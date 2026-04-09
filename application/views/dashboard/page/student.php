<section class="p-5 w-full bg-white rounded">
  <h2 class="text-2xl font-semibold text-gray-800">Students</h2>
  <?php $visible_columns = array_values(array_filter($colums_name, static function ($column) {
    return !in_array($column, array('user_id', 'class_id'), true);
  })); ?>
  <div class="w-full flex flex-col gap-4  p-4 border border-gray-200 rounded mt-4">
    <div class="flex flex-row items-center justify-end">
      <a class=" py-2 px-4 flex flex-row justify-center items-center bg-blue-500 text-white hover:bg-blue-700 rounded"
        href="<?php echo base_url('Student/index'); ?>">Create Student</a>
    </div>

    <table class="border border-gray-200">
      <thead>
        <tr>
          <?php
          foreach ($visible_columns as $column) {
            ?>
            <th class="border border-gray-200 p-2" scope="col"><?= htmlspecialchars($column, ENT_QUOTES, 'UTF-8') ?></th> <?php
          }
          ?>
          <th class="border border-gray-200 p-2" scope="col">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php if (!empty($students)) { ?>
          <?php foreach ($students as $student) { ?>
            <?php $student_id = isset($student->id) ? $student->id : (isset($student->student_id) ? $student->student_id : null); ?>
            <tr>
              <?php foreach ($visible_columns as $column) { ?>
                <td class="border border-gray-200 p-2">
                  <?= htmlspecialchars(isset($student->{$column}) ? (string) $student->{$column} : '-', ENT_QUOTES, 'UTF-8') ?>
                </td>
              <?php } ?>
              <td class="border border-gray-200 p-2">
                <div class="flex flex-row gap-2">
                  <?php if ($student_id !== null) {
                    ?> <a href="<?php echo base_url('Student/edit/' . $student_id); ?>"
                      class="w-full py-1 px-3 flex flex-row justify-center items-center bg-green-500 text-white hover:bg-green-700 rounded">Edit</a>
                    <a href="<?php echo base_url('Student/delete/' . $student_id); ?>"
                      onclick="return confirm('Are you sure you want to delete this student?');"
                      class="w-full py-1 px-3 flex flex-row justify-center items-center bg-red-500 text-white hover:bg-red-700 rounded">Delete</a>
                    <?php
                  } ?>
                </div>
              </td>
            </tr>
          <?php } ?>
        <?php } else { ?>
          <tr>
            <td class="border border-gray-200 p-2 text-center text-gray-500"
              colspan="<?= count($visible_columns) + 1; ?>">No
              students found.</td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </div>
</section>