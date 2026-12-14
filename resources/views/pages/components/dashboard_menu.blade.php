<ul
    class="w-full relative space-y-2 child:duration-300 child:transition-all child:py-3  child:px-2 child:flex child:gap-x-2 text-lg child:cursor-pointer child:rounded-lg">
    <li class="@if(\Illuminate\Support\Facades\Route::is('user.dashboard')) bg-blue-500/10 text-blue-500 @else hover:text-blue-500  @endif">
        <svg class="w-6 h-6 ">
            <use href="#squares"></use>
        </svg>
        <a href="{{route('user.dashboard')}}">داشبورد</a>
    </li>
    <li class="@if(\Illuminate\Support\Facades\Route::is('user.dashboard_orders')) bg-blue-500/10 text-blue-500 @else hover:text-blue-500  @endif">
        <svg class="w-6 h-6 ">
            <use href="#shopping-bag"></use>
        </svg>
        <a href="{{route('user.dashboard_orders')}}">
            سفارش ها
        </a>
    </li>
    <li class=" hover:text-blue-500">
        <svg class="w-6 h-6 ">
            <use href="#cog"></use>
        </svg>
        <a href="{{route('user.profile')}}">اطلاعات حساب </a>
    </li>
    <li class=" hover:text-blue-500">
        <svg class="w-6 h-6 ">
            <use href="#cog"></use>
        </svg>
        <a href="{{route('user.seller.request')}}">درخواست فروشندگی</a>
    </li>
    <li class="text-red-400 cursor-pointer" onclick="document.getElementById('dashboard-logout').submit()">
        <svg class="w-6 h-6 ">
            <use href="#arrow-left-end"></use>
        </svg>
        <span>خروج</span>
        <form id="dashboard-logout" method="POST" action="{{route('logout')}}" class="hidden">
            @csrf
        </form>
    </li>
</ul>

