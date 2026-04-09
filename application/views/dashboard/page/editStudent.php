<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>Edit Student</title>
</head>

<body class="bg-gray-50 w-full min-h-screen flex flex-col items-center justify-center">
  <form action="<?php echo base_url('Student/update/' . $student->{$student_key}); ?>" method="post"
    class="min-w-[300px] flex flex-col gap-4 bg-white p-5 rounded border border-gray-100">
    <div class="flex flex-col gap-2">
      <label for="studentname">Student Name</label>
      <input type="text" id="studentname" name="name" class="border border-gray-300 p-2 rounded"
        value="<?= htmlspecialchars($student->name, ENT_QUOTES, 'UTF-8') ?>" placeholder="Enter student name" required>
    </div>

    <div class="flex flex-col gap-2">
      <label for="studentage">Age</label>
      <input type="number" id="studentage" name="age" class="border border-gray-300 p-2 rounded"
        value="<?= htmlspecialchars((string) $student->age, ENT_QUOTES, 'UTF-8') ?>" placeholder="Enter age" required>
    </div>

    <div class="flex flex-col gap-2">
      <label for="studentcontact">Contact</label>
      <input type="text" id="studentcontact" name="contact" class="border border-gray-300 p-2 rounded"
        value="<?= htmlspecialchars($student->contact, ENT_QUOTES, 'UTF-8') ?>" placeholder="Enter contact number"
        required>
    </div>

    <div class="flex flex-col gap-2">
      <label for="class">Class</label>
      <select class="border border-gray-300 p-2 rounded" name="class_id" id="class">
        <option value="">Select the class</option>
        <?php if (!empty($classes)) { ?>
          <?php foreach ($classes as $class_item) { ?>
            <?php $class_id = isset($class_item->id) ? $class_item->id : (isset($class_item->class_id) ? $class_item->class_id : null); ?>
            <?php if ($class_id !== null && isset($class_item->class_name)) { ?>
              <option value="<?= htmlspecialchars($class_id, ENT_QUOTES, 'UTF-8') ?>" <?= ((string) $class_id === (string) $student->class_id) ? 'selected' : ''; ?>>
                <?= htmlspecialchars($class_item->class_name, ENT_QUOTES, 'UTF-8') ?>
              </option>
            <?php } ?>
          <?php } ?>
        <?php } ?>
      </select>
    </div>

    <div class="flex flex-row gap-2">
      <a href="<?php echo base_url('dashboard/student'); ?>"
        class="w-full bg-gray-200 p-2 rounded text-gray-700 text-center hover:bg-gray-300">Cancel</a>
      <button type="submit" class="w-full bg-blue-600 p-2 rounded text-white hover:bg-blue-700">
        Update Student
      </button>
    </div>
  </form>
</body>

</html>