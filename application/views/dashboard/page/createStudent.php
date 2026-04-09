<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>Document</title>
</head>

<body class="bg-gray-50 w-full min-h-screen flex flex-col items-center justify-center">
  <form action="<?php echo base_url('Student/saveStudent') ?>" method="post"
    class="min-w-[300px] flex flex-col  gap-4 bg-white p-5 rounded border border-gray-100">
    <div class="flex flex-col gap-2">
      <label for="classname">Student Name</label>
      <input type="text" id="classname" name="name" class="border border-gray-300 p-2 rounded"
        placeholder="Enter class name">
    </div>

    <div class="flex flex-col gap-2">
      <label for="classname">Age</label>
      <input type="number" id="classname" name="age" class="border border-gray-300 p-2 rounded" placeholder="Enter Age">
    </div>

    <div class="flex flex-col gap-2">
      <label for="classname">Contact</label>
      <input type="text" id="classname" name="contact" class="border border-gray-300 p-2 rounded"
        placeholder="Enter Contact number">
    </div>
    <div class="flex flex-col gap-2">
      <label for="class">Class</label>
      <select class="border border-gray-300 p-2 rounded" name="class_id" id="class">
        <option value="">Select the class</option>
        <?php if (!empty($classes)) { ?>
          <?php foreach ($classes as $class_item) { ?>
            <?php $class_id = isset($class_item->id) ? $class_item->id : (isset($class_item->class_id) ? $class_item->class_id : null); ?>
            <?php if ($class_id !== null && isset($class_item->class_name)) { ?>
              <option value="<?= htmlspecialchars($class_id, ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($class_item->class_name, ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php } ?>
          <?php } ?>
        <?php } ?>
      </select>
    </div>
    <button type="submit" class="w-full bg-blue-600 p-2 rounded text-white hover:bg-blue-700">
      Create Student
    </button>
  </form>
</body>

</html>