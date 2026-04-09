<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>Edit Class</title>
</head>

<body class="bg-gray-50 w-full min-h-screen flex flex-col items-center justify-center">
  <form action="<?php echo base_url('dashboard/class/update/' . $class_item->{$class_key}); ?>" method="post"
    class="min-w-[300px] flex flex-col gap-4 bg-white p-5 rounded border border-gray-100">
    <div class="flex flex-col gap-2">
      <label for="classname">Class Name</label>
      <input type="text" id="classname" name="class_name" class="border border-gray-300 p-2 rounded"
        value="<?= htmlspecialchars($class_item->class_name, ENT_QUOTES, 'UTF-8') ?>" placeholder="Enter class name" required>
    </div>
    <div class="flex flex-row gap-2">
      <a href="<?php echo base_url('dashboard/class'); ?>"
        class="w-full bg-gray-200 p-2 rounded text-gray-700 text-center hover:bg-gray-300">Cancel</a>
      <button type="submit" class="w-full bg-blue-600 p-2 rounded text-white hover:bg-blue-700">
        Update Class
      </button>
    </div>
  </form>
</body>

</html>
