<?php

use Livewire\Component;

new class extends Component
{
    //
};
?>

<div
    class="lg:sticky mb-8 top-1 h-fit lg:w-1/4 hidden lg:flex flex-col gap-y-4 items-center shadow rounded-lg p-4 dark:bg-gray-800 bg-white">
    <!-- NAME AND AVATAR  -->
    <div class="w-full flex items-center justify-between border-b border-gray-200 dark:border-white/20 py-3">
        <div class="flex items-center gap-x-3">
            <img src="./images/svg/user.png" class="size-10 ring-2 ring-gray-400/20 rounded-full"
                 alt="AVATAR">
            <span class="felx flex-col gap-y-2">
                            <p class="font-DanaMedium text-lg">{{auth()->user()->name}}</p>
                            <p class="text-gray-400">{{auth()->user()->mobile}}</p>
                        </span>
        </div>
        <span>
                        <svg class="w-6 h-6 cursor-pointer text-blue-500">
                            <use href="#edit"></use>
                        </svg>
                    </span>
    </div>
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
        <li class="hover:text-blue-500">
            <svg class="w-6 h-6 ">
                <use href="#cog"></use>
            </svg>
            <a href="{{route('user.profile')}}">اطلاعات حساب </a>
        </li>
        <li class="@if(\Illuminate\Support\Facades\Route::is('user.seller.request')) bg-blue-500/10 text-blue-500 @else hover:text-blue-500 @endif">
            <svg class="w-6 h-6 ">
                <use href="#cog"></use>
            </svg>
            <a href="{{route('user.seller.request')}}">درخواست فروشندگی</a>
        </li>
        <li class="text-red-400 cursor-pointer" onclick="document.getElementById('{{ $logoutFormId ?? 'dashboard-logout' }}').submit()">
            <svg class="w-6 h-6 ">
                <use href="#arrow-left-end"></use>
            </svg>
            <span>خروج</span>
            <form id="{{ $logoutFormId ?? 'dashboard-logout' }}" method="POST" action="{{route('logout')}}" class="hidden">
                @csrf
            </form>
        </li>
    </ul>
</div>
