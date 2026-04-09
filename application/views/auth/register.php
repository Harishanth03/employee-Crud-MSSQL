<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <title>Document</title>
</head>

<body class="bg-white w-full min-h-screen flex flex-col items-center justify-center">
  <form method="post" action="<?php echo base_url('auth/register_user') ?>"
    class="border border-gray-200 p-5 flex flex-col  gap-3 rounded">
    <div class="flex flex-col gap-1 justify-start items-start">
      <label class="text-[14px] font-normal text-gray-600" for="userName">Username</label>
      <input required name="username"
        class=" w-full text-[14px] font-normal text-gray-600 border px-4 py-1.5 border-gray-300 rounded  " id="userName"
        placeholder="Enter your username" type="text">
    </div>

    <div class="flex flex-col gap-1 justify-start items-start">
      <label class="text-[14px] font-normal text-gray-600" for="password">Password</label>
      <input required name="password"
        class=" w-full text-[14px] font-normal text-gray-600 border px-4 py-1.5 border-gray-300 rounded  " id="password"
        placeholder="Enter your password" type="password">
    </div>

    <div class="flex flex-col gap-1 justify-start items-start">
      <label class="text-[14px] font-normal text-gray-600" for="confirmPassword">Confirm Password</label>
      <input required name="confirmPassword"
        class=" w-full text-[14px] font-normal text-gray-600 border px-4 py-1.5 border-gray-300 rounded  "
        id="confirmPassword" placeholder="Confirm your password" type="password">
    </div>

    <button class="text-[14px] font-normal text-white bg-blue-600 py-2 rounded hover:cursor-pointer"
      type="submit">Register</button>

    <a href="<?php echo base_url('auth/login_page') ?>"
      class="text-[14px] font-normal text-blue-600 py-2 rounded hover:cursor-pointer">Already have an account? Login
      here</a>
  </form>
</body>

</html>