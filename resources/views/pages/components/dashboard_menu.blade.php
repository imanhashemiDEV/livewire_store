<ul
    class="w-full relative space-y-2 child:duration-300 child:transition-all child:py-3  child:px-2 child:flex child:gap-x-2 text-lg child:cursor-pointer child:rounded-lg">
    <li class="bg-blue-500/10 text-blue-500">
        <svg class="w-6 h-6 ">
            <use href="#squares"></use>
        </svg>
        <a href="{{route('user.dashboard')}}">داشبورد</a>
    </li>
    <li class="hover:text-blue-500">
        <svg class="w-6 h-6 ">
            <use href="#shopping-bag"></use>
        </svg>
        <a href="{{route('user.dashboard_orders')}}">
            سفارش ها
        </a>
    </li>
    <li class="hover:text-blue-500">
        <svg class="w-6 h-6 ">
            <use href="#heart"></use>
        </svg>
        <a href="dashboard-favorite.html">علاقه‌مندی ها</a>
    </li>
    <li class="hover:text-blue-500">
        <svg class="w-6 h-6 ">
            <use href="#map"></use>
        </svg>
        <a href="dashboard-address.html">آدرس ها</a>
    </li>
    <li class="hover:text-blue-500">
        <svg class="w-6 h-6 ">
            <use href="#bell"></use>
        </svg>
        <a href="dashboard-messages.html">پیام ها</a>
    </li>
    <li class="hover:text-blue-500">
        <svg class="w-6 h-6 ">
            <use href="#cog"></use>
        </svg>
        <a href="dashboard-account.html">اطلاعات حساب </a>
    </li>
    <li class="text-red-400">
        <svg class="w-6 h-6 ">
            <use href="#arrow-left-end"></use>
        </svg>
        <a href="index.html">خروج</a>
    </li>
</ul>
