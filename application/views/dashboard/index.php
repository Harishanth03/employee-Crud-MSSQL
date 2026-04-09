<?php
$active = isset($active_menu) ? $active_menu : 'dashboard';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-white min-h-screen w-full flex flex-row ">
  <aside class="flex flex-col items-start justify-between border border-r-gray-300 w-[20%] p-4">
    <div class="w-full">
      <h1 class="text-[16px] text-gray-600 font-semibold inline-block">Student Crud</h1>
      <nav class="flex flex-col items-start justify-start w-full">
        <ul class=" w-full flex flex-col gap-4 mt-4">
          <li
            class="text-[14px] p-2 hover:cursor-pointer text-gray-700 hover:text-gray-900 <?php echo ($active == 'dashboard') ? 'rounded bg-gray-50 w-full' : ''; ?>">
            <a href="<?php echo base_url('dashboard'); ?>"
              class="text-[14px] hover:cursor-pointer text-gray-700 hover:text-gray-900">Dashboard</a>
          </li>
          <li
            class="text-[14px] p-2 hover:cursor-pointer text-gray-700 hover:text-gray-900 <?php echo ($active == 'student') ? 'rounded bg-gray-50 w-full' : ''; ?>">
            <a href="<?php echo base_url('dashboard/student'); ?>"
              class="text-[14px] hover:cursor-pointer text-gray-700 hover:text-gray-900">Students</a>
          </li>
          <li
            class="text-[14px] p-2 hover:cursor-pointer text-gray-700 hover:text-gray-900 <?php echo ($active == 'class') ? 'rounded bg-gray-50 w-full' : ''; ?>">
            <a href="<?php echo base_url('dashboard/class'); ?>"
              class="text-[14px] hover:cursor-pointer text-gray-700 hover:text-gray-900">Classes</a>
          </li>
        </ul>
      </nav>
    </div>
    <a  class="w-full flex flex-row items-center justify-center text-[14px] text-white hover:cursor-pointer p-2 bg-red-600 rounded" href="<?php echo base_url('auth/logout'); ?>">
      Logout
    </a>
  </aside>
  <main class="w-full p-4 bg-gray-50">
    <?php $this->load->view(isset($content_view) ? $content_view : 'dashboard/page/index'); ?>
  </main>
</body>

</html>