<section class="w-full p-5 flex flex-col gap-4 bg-white rounded">
  <h2 class="text-2xl font-semibold text-gray-800">Students</h2>

  <div class="w-full flex items-start justify-between gap-4">
    
    <div class="border flex-1 flex flex-col gap-2 p-4 border-gray-200 rounded">
      <p class="text-[20px] text-gray-600 font-medium">User</p>
      <p class="text-[16px]"><?php echo $user_count ?? 0; ?></p>
    </div>

    <div class="border flex-1 flex flex-col gap-2 p-4 border-gray-200 rounded">
      <p class="text-[20px] text-gray-600 font-medium">Students</p>
      <p class="text-[16px]"><?php echo $student_count ?? 0; ?></p>
    </div>

    <div class="border flex-1 flex flex-col gap-2 p-4 border-gray-200 rounded">
      <p class="text-[20px] text-gray-600 font-medium">Classes</p>
      <p class="text-[16px]"><?php echo $class_count ?? 0; ?></p>
    </div>

  </div>
</section>