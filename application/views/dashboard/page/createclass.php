<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>Document</title>
</head>

<body class="bg-gray-50 w-full min-h-screen flex flex-col items-center justify-center">
  <form action="<?php echo base_url('Classes/createClass'); ?>" method="post"
    class="min-w-[300px] flex flex-col  gap-4 bg-white p-5 rounded border border-gray-100">
    <div class="flex flex-col gap-2">
      <label for="classname">Class Name</label>
      <input type="text" id="classname" name="class_name" class="border border-gray-300 p-2 rounded"
        placeholder="Enter class name">
    </div>
    <button type="submit" class="w-full bg-blue-600 p-2 rounded text-white hover:bg-blue-700">
      Create Class
    </button>
  </form>
</body>

</html>