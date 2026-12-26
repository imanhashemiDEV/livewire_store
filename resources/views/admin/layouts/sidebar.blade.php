<div class="side-menu__content h-full box bg-white/[0.95] rounded-none xl:rounded-xl z-20 relative w-[275px] duration-300 transition-[width] group-[.side-menu--collapsed]:xl:w-[91px] group-[.side-menu--collapsed.side-menu--on-hover]:xl:shadow-[6px_0_12px_-4px_#0000000f] group-[.side-menu--collapsed.side-menu--on-hover]:xl:w-[275px] overflow-hidden flex flex-col">
    <div class="flex-none hidden xl:flex items-center z-10 px-5 h-[65px] w-[275px] overflow-hidden relative duration-300 group-[.side-menu--collapsed]:xl:w-[91px] group-[.side-menu--collapsed.side-menu--on-hover]:xl:w-[275px]">
        <a class="flex items-center transition-[margin] duration-300 rtl:group-[.side-menu--collapsed.side-menu--on-hover]:xl:mr-0 ltr:group-[.side-menu--collapsed.side-menu--on-hover]:xl:ml-0 rtl:group-[.side-menu--collapsed]:xl:mr-2 ltr:group-[.side-menu--collapsed]:xl:ml-2" href="">
            <div class="flex h-[34px] w-[34px] items-center justify-center rounded-lg bg-gradient-to-b from-theme-1 to-theme-2/80 transition-transform ease-in-out group-[.side-menu--collapsed.side-menu--on-hover]:xl:-rotate-180">
                <div class="relative h-[16px] w-[16px] -rotate-45 [&_div]:bg-white">
                    <div class="absolute inset-y-0 rtl:right-0 ltr:left-0 my-auto h-[75%] w-[21%] rounded-full opacity-50">
                    </div>
                    <div class="absolute inset-0 m-auto h-[120%] w-[21%] rounded-full"></div>
                    <div class="absolute inset-y-0 rtl:left-0 ltr:right-0 my-auto h-[75%] w-[21%] rounded-full opacity-50">
                    </div>
                </div>
            </div>
            <div class="rtl:mr-3.5 ltr:ml-3.5 font-medium transition-opacity group-[.side-menu--collapsed.side-menu--on-hover]:xl:opacity-100 group-[.side-menu--collapsed]:xl:opacity-0">
                انعکاس
            </div>
        </a>
        <a class="toggle-compact-menu rtl:mr-auto ltr:ml-auto hidden h-[20px] w-[20px] items-center justify-center rounded-full border border-slate-600/40 transition-[opacity,transform] hover:bg-slate-600/5 group-[.side-menu--collapsed]:xl:rotate-180 group-[.side-menu--collapsed.side-menu--on-hover]:xl:opacity-100 group-[.side-menu--collapsed]:xl:opacity-0 3xl:flex" href="">
            <i data-tw-merge="" data-lucide="arrow-left" class="h-3.5 w-3.5 stroke-[1.3] rtl:rotate-180"></i>
        </a>
    </div>
    <div class="scrollable-ref w-full h-full z-20 px-5 overflow-y-auto overflow-x-hidden pb-3 [-webkit-mask-image:-webkit-linear-gradient(top,rgba(0,0,0,0),black_30px)] [&:-webkit-scrollbar]:w-0 [&:-webkit-scrollbar]:bg-transparent [&_.simplebar-content]:p-0 [&_.simplebar-track.simplebar-vertical]:w-[10px] [&_.simplebar-track.simplebar-vertical]:mr-0.5 [&_.simplebar-track.simplebar-vertical_.simplebar-scrollbar]:before:bg-slate-400/30">
        <ul class="scrollable">
            <!-- BEGIN: First Child -->
            <li class="side-menu__divider">
                مدیریت کاربران
            </li>
            <li>
                <a href="{{route('admin.panel.index')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.panel.index')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="gauge-circle" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title">صفحه اصلی</div>
                </a>
            </li>
            @if(auth()->user()->isSuperAdmin() || auth()->user()->isUserAdmin())
            <li>
                <a href="{{route('admin.users.list')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.users.list')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="users" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title">کاربران</div>
                </a>
            </li>
            @endif
            @if(auth()->user()->isSuperAdmin())
            <li>
                <a href="{{route('admin.roles.list')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.roles.list')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="briefcase" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title">نقش ها</div>
                </a>
            </li>
            @endif
        </ul>

        <ul class="scrollable">
            <!-- BEGIN: First Child -->
            <li class="side-menu__divider">
                مدیریت فروشگاه
            </li>
            <li>
                <a href="{{route('admin.categories.list')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.categories.list')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="book-copy" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title">دسته بندی ها</div>
                </a>
            </li>

            <li>
                <a href="{{route('admin.brands.list')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.brands.list')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="layout-dashboard" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title"> برندها</div>
                </a>
            </li>

            <li>
                <a href="{{route('admin.colors.list')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.colors.list')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="paintbrush" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title"> رنگ ها</div>
                </a>
            </li>

            <li>
                <a href="{{route('admin.tags.list')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.tags.list')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="flag" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title"> تگ ها</div>
                </a>
            </li>

            <li>
                <a href="{{route('admin.guarranties.list')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.guarranties.list')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="shield" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title"> گارانتی ها</div>
                </a>
            </li>

            <li>
                <a href="{{route('admin.sellers.list')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.sellers.list')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="store" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title"> فروشندگان </div>
                </a>
            </li>

            <li>
                <a href="{{route('admin.attributes.list')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.attributes.list')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="table-properties" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title"> ویژگی ها </div>
                </a>
            </li>

            <li>
                <a href="{{route('admin.products.list')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.products.list')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="folder-kanban" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title">محصولات</div>
                </a>
            </li>

            <li>
                <a href="{{route('admin.sliders.list')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.sliders.list')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="sliders-horizontal" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title">اسلایدر</div>
                </a>
            </li>
            <li>
                <a href="{{route('admin.send-type.index')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.send-type.index')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="send" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title">نحوه ارسال</div>
                </a>
            </li>
            <li>
                <a href="{{route('admin.payment-type.index')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.payment-type.index')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="dollar-sign" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title">نوع پرداخت</div>
                </a>
            </li>
            <li>
                <a href="{{route('admin.discounts.index')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.discounts.index')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="badge-percent" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title">کدهای تخفیف</div>
                </a>
            </li>
            <li>
                <a href="{{route('admin.orders.index')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.orders.index')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="shopping-basket" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title">سفارشات</div>
                </a>
            </li>
            <li>
                <a href="{{route('admin.comments.index')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.comments.index')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="shopping-basket" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title">دیدگاهها</div>
                </a>
            </li>
            <li>
                <a href="{{route('admin.commission.index')}}" class="side-menu__link @if(\Illuminate\Support\Facades\Route::is('admin.commission.index')) side-menu__link--active  @endif">
                    <i data-tw-merge="" data-lucide="shopping-basket" class="stroke-[1] w-5 h-5 side-menu__link__icon"></i>
                    <div class="side-menu__link__title">کمیسیون</div>
                </a>
            </li>

            <!-- END: First Child -->
        </ul>
    </div>
</div>
